<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'penjual', 'variants']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('jenis_ikan', 'like', "%{$search}%")
                  ->orWhereHas('penjual', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                         ->orWhere('nama_toko', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('kategori_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('aktif', $request->status === 'aktif');
        }



        $products = $query->orderBy('penjual_id')->latest()->paginate(15);
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required_without:variants|numeric|min:0',
            'stok' => 'required_without:variants|integer|min:0',
            'kategori_id' => 'required|exists:categories,id',
            'jenis_ikan' => 'required|string|max:100',
            'berat' => 'required|numeric|min:0',
            'variants' => 'sometimes|array',
            'variants.*.nama' => 'nullable|string|in:kecil,sedang,besar',
            'variants.*.harga' => 'nullable|numeric|min:0',
            'variants.*.stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|array|max:5',
            'gambar.*' => 'image|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $variantsPayload = $this->extractVariantsFromRequest($request);

        // Jika tidak ada varian valid, harga dan stok wajib tetap diisi.
        if (empty($variantsPayload) && (!array_key_exists('harga', $validated) || !array_key_exists('stok', $validated))) {
            throw ValidationException::withMessages([
                'harga' => 'Harga wajib diisi jika tidak menggunakan varian yang valid.',
                'stok' => 'Stok wajib diisi jika tidak menggunakan varian yang valid.',
            ]);
        }

        // Handle multiple image uploads (max 5)
        // Always unset raw validated 'gambar' first (it may contain UploadedFile objects)
        unset($validated['gambar']);
        if ($request->hasFile('gambar')) {
            $imagePaths = [];
            foreach ($request->file('gambar') as $file) {
                $imagePaths[] = $file->store('products', 'public');
            }
            $validated['gambar'] = $imagePaths;
        }

        $validated['aktif'] = ($validated['status'] ?? 'aktif') === 'aktif';
        unset($validated['status']);

        // Pastikan kolom non-nullable selalu punya nilai saat insert pertama kali.
        $validated['harga'] = array_key_exists('harga', $validated) ? (float) $validated['harga'] : 0;
        $validated['stok'] = array_key_exists('stok', $validated) ? (int) $validated['stok'] : 0;

        $validated['penjual_id'] = Auth::id();

        DB::transaction(function () use ($validated, $variantsPayload) {
            $product = Product::create($validated);

            $this->syncProductVariants($product, $variantsPayload);
            if (!empty($variantsPayload)) {
                $this->syncProductStockAndPriceFromVariants($product);
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dibuat.');
    }

    public function edit(Product $product)
    {
        $product->load('variants');
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'penjual', 'variants']);

        return view('admin.products.show', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required_without:variants|numeric|min:0',
            'stok' => 'required_without:variants|integer|min:0',
            'kategori_id' => 'required|exists:categories,id',
            'jenis_ikan' => 'required|string|max:100',
            'berat' => 'required|numeric|min:0',
            'variants' => 'sometimes|array',
            'variants.*.nama' => 'nullable|string|in:kecil,sedang,besar',
            'variants.*.harga' => 'nullable|numeric|min:0',
            'variants.*.stok' => 'nullable|integer|min:0',
            'gambar' => 'nullable|array|max:5',
            'gambar.*' => 'image|max:2048',
            'existing_gambar' => 'nullable|array',
            'existing_gambar.*' => 'string',
            'hapus_gambar' => 'nullable|array',
            'hapus_gambar.*' => 'string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $variantsPayload = $this->extractVariantsFromRequest($request);

        if (empty($variantsPayload) && (!array_key_exists('harga', $validated) || !array_key_exists('stok', $validated))) {
            throw ValidationException::withMessages([
                'harga' => 'Harga wajib diisi jika tidak menggunakan varian yang valid.',
                'stok' => 'Stok wajib diisi jika tidak menggunakan varian yang valid.',
            ]);
        }

        // Always unset raw validated 'gambar' first (it may contain UploadedFile objects)
        unset($validated['gambar']);
        // Handle multi-image: keep existing, remove deleted, add new
        $keepImages = $request->input('existing_gambar', []);
        $removeImages = $request->input('hapus_gambar', []);

        // Delete removed images from storage
        if (!empty($removeImages)) {
            $localRemove = array_filter($removeImages, fn($path) => !Str::startsWith((string) $path, ['http://', 'https://']));
            Storage::disk('public')->delete($localRemove);
            Log::info('Admin product images removed', ['product_id' => $product->id, 'removed' => $removeImages]);
        }

        // Filter out removed images from kept images
        $finalImages = array_values(array_unique(array_filter($keepImages, fn($img) => !in_array($img, $removeImages))));

        // Add newly uploaded images
        if ($request->hasFile('gambar')) {
            \Log::info('Gambar received count: ' . count($request->file('gambar')));
            foreach ($request->file('gambar') as $file) {
                if (count($finalImages) >= 5) break;
                $newPath = $file->store('products', 'public');
                $finalImages[] = $newPath;
                Log::info('Admin product image added', ['product_id' => $product->id, 'new_image' => $newPath]);
            }
        }

        $validated['gambar'] = array_slice($finalImages, 0, 5);
        unset($validated['existing_gambar'], $validated['hapus_gambar']);

        $validated['aktif'] = ($validated['status'] ?? 'aktif') === 'aktif';
        unset($validated['status']);

        if (!empty($variantsPayload)) {
            $validated['harga'] = array_key_exists('harga', $validated) ? (float) $validated['harga'] : 0;
            $validated['stok'] = array_key_exists('stok', $validated) ? (int) $validated['stok'] : 0;
        }

        DB::transaction(function () use ($product, $validated, $variantsPayload) {
            // Assignment eksplisit agar nilai gambar selalu terganti saat upload file baru
            $product->fill($validated);
            if (array_key_exists('gambar', $validated)) {
                $product->gambar = $validated['gambar'];
            }
            $product->save();

            $this->syncProductVariants($product, $variantsPayload);
            if (!empty($variantsPayload)) {
                $this->syncProductStockAndPriceFromVariants($product);
            }
        });

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $orderLinkedMessage = 'Produk tidak dapat dihapus karena sudah pernah masuk pesanan. Nonaktifkan produk agar tidak tampil di marketplace.';

        // Riwayat transaksi harus dipertahankan, jadi produk berelasi order_items tidak boleh dihapus.
        if ($product->orderItems()->exists()) {
            return redirect()->route('admin.products.index')
                ->with('error', $orderLinkedMessage);
        }

        $images = $this->extractImagePaths($product->gambar);
        $localImages = array_values(array_filter($images, fn($path) => is_string($path) && !Str::startsWith((string) $path, ['http://', 'https://'])));

        try {
            DB::transaction(function () use ($product) {
                // Bersihkan relasi non-historis agar kompatibel untuk data lama.
                $product->variants()->delete();
                $product->cartItems()->delete();
                $product->reviews()->delete();
                $product->delete();
            });
        } catch (QueryException $exception) {
            if ($this->isOrderItemDeleteConstraintError($exception)) {
                return redirect()->route('admin.products.index')
                    ->with('error', $orderLinkedMessage);
            }

            throw $exception;
        }

        if (!empty($localImages)) {
            Storage::disk('public')->delete($localImages);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Normalisasi nilai gambar dari DB menjadi array path.
     */
    private function extractImagePaths($value): array
    {
        if (empty($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter($value));
        }

        if (is_string($value)) {
            $trimmed = trim($value);

            if (Str::startsWith($trimmed, '[') || Str::startsWith($trimmed, '{')) {
                $decoded = json_decode($trimmed, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return array_values(array_filter($decoded));
                }
            }

            return [$trimmed];
        }

        return [];
    }

    /**
     * Ambil payload varian valid dari request admin.
     *
     * @throws ValidationException
     */
    private function extractVariantsFromRequest(Request $request): array
    {
        $variants = $request->input('variants', []);

        if (!is_array($variants)) {
            return [];
        }

        $prepared = [];
        $allowedNames = ['kecil', 'sedang', 'besar'];
        $usedNames = [];
        foreach ($variants as $index => $variant) {
            $name = strtolower(trim((string) data_get($variant, 'nama', '')));
            $hasHarga = data_get($variant, 'harga') !== null && data_get($variant, 'harga') !== '';
            $hasStok = data_get($variant, 'stok') !== null && data_get($variant, 'stok') !== '';

            if ($name === '' && !$hasHarga && !$hasStok) {
                continue;
            }

            if (!$hasHarga || !$hasStok) {
                throw ValidationException::withMessages([
                    "variants.{$index}" => 'Varian harus memiliki harga dan stok sekaligus.',
                ]);
            }

            if (!in_array($name, $allowedNames, true)) {
                throw ValidationException::withMessages([
                    "variants.{$index}.nama" => 'Nama varian hanya boleh kecil, sedang, atau besar.',
                ]);
            }

            if (in_array($name, $usedNames, true)) {
                throw ValidationException::withMessages([
                    "variants.{$index}.nama" => 'Nama varian tidak boleh duplikat.',
                ]);
            }

            $usedNames[] = $name;

            $prepared[] = [
                'nama' => $name,
                'harga' => (float) data_get($variant, 'harga'),
                'stok' => (int) data_get($variant, 'stok'),
                'aktif' => true,
            ];
        }

        return $prepared;
    }

    /**
     * Sinkronisasi varian produk dari payload admin.
     */
    private function syncProductVariants(Product $product, array $variants): void
    {
        $product->variants()->delete();

        if (empty($variants)) {
            return;
        }

        foreach ($variants as $variant) {
            $product->variants()->create($variant);
        }
    }

    /**
     * Samakan harga/stok produk induk berdasarkan varian aktif.
     */
    private function syncProductStockAndPriceFromVariants(Product $product): void
    {
        $activeVariants = $product->variants()->where('aktif', true)->get();

        if ($activeVariants->isEmpty()) {
            return;
        }

        $product->update([
            'stok' => (int) $activeVariants->sum('stok'),
            'harga' => (float) $activeVariants->min('harga'),
        ]);
    }

    /**
     * Deteksi constraint relasi order item saat menghapus produk.
     */
    private function isOrderItemDeleteConstraintError(QueryException $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains($message, 'order_items')
            && (str_contains($message, 'order_items_produk_id_foreign')
                || str_contains($message, 'foreign key constraint fails')
                || str_contains($message, 'cannot delete or update a parent row'));
    }
}
