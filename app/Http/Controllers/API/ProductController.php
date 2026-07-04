<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\QueryException;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    /** Field yang diizinkan untuk sorting */
    private const ALLOWED_SORT_FIELDS = ['nama', 'harga', 'created_at', 'rating_rata', 'stok'];

    /** Arah sorting yang diizinkan */
    private const ALLOWED_SORT_DIRECTIONS = ['asc', 'desc'];

    /** Jumlah item per halaman default */
    private const DEFAULT_PER_PAGE = 10;

    /** Jumlah produk yang ditampilkan pada endpoint featured */
    private const FEATURED_LIMIT = 10;

    /** Jumlah produk terkait yang ditampilkan */
    private const RELATED_PRODUCTS_LIMIT = 4;

    /*
    |--------------------------------------------------------------------------
    | Public Methods - Read Operations
    |--------------------------------------------------------------------------
    */

    /**
     * Mendapatkan daftar produk.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category', 'seller', 'variants'])
                        ->where('aktif', true)
                        ->where(function ($subQuery) {
                            $subQuery->where('stok', '>', 0)
                                ->orWhereHas('variants', function ($variantQuery) {
                                    $variantQuery->where('aktif', true)
                                        ->where('stok', '>', 0);
                                });
                        });

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $products = $query->paginate($request->per_page ?? self::DEFAULT_PER_PAGE);

        return $this->paginatedSuccessResponse($products);
    }

    /**
     * Mendapatkan daftar produk untuk section featured.
     */
    public function featured(): JsonResponse
    {
        $products = Product::with(['category', 'seller', 'variants'])
                          ->where('aktif', true)
                          ->where(function ($subQuery) {
                              $subQuery->where('stok', '>', 0)
                                  ->orWhereHas('variants', function ($variantQuery) {
                                      $variantQuery->where('aktif', true)
                                          ->where('stok', '>', 0);
                                  });
                          })
                          ->orderBy('created_at', 'desc')
                          ->take(self::FEATURED_LIMIT)
                          ->get();

        return $this->successResponse($products);
    }

    /**
     * Mendapatkan detail produk.
     */
    public function show(Product $product): JsonResponse
    {
        if (!$product->aktif) {
            return $this->errorResponse('Produk tidak ditemukan', 404);
        }

        $relations = [
            'category',
            'seller',
            'variants',
            'reviews' => function ($query) {
                $query->with(['user', 'reviewReply', 'reviewReply.user'])
                      ->orderBy('created_at', 'desc')
                      ->take(5);
            }
        ];

        if (Schema::hasTable('seller_locations')) {
            $relations[] = 'seller.sellerLocations';
        }

        $product->load($relations);

        // Dapatkan produk terkait (dari toko/penjual yang sama)
        $relatedProducts = Product::where('penjual_id', $product->penjual_id)
                                 ->where('id', '!=', $product->id)
                                 ->where('aktif', true)
                                 ->where(function ($subQuery) {
                                     $subQuery->where('stok', '>', 0)
                                         ->orWhereHas('variants', function ($variantQuery) {
                                             $variantQuery->where('aktif', true)
                                                 ->where('stok', '>', 0);
                                         });
                                 })
                                 ->take(15)
                                 ->get();

        // Transform seller data for better display
        $sellerLocations = [];
        if ($product->seller && Schema::hasTable('seller_locations')) {
            $sellerLocations = $product->seller->sellerLocations->where('aktif', true)->map(function ($location) {
                return [
                    'id' => $location->id,
                    'name' => $location->nama_usaha,
                    'store_address' => [
                        'full_address' => $location->alamat_lengkap,
                        'city' => $location->kota,
                        'province' => $location->provinsi,
                        'note' => 'Alamat cabang toko'
                    ],
                    'phone' => $location->telepon,
                    'type' => $location->jenis_penjual
                ];
            })->values();
        }

        $sellerData = $product->seller ? [
            'id' => $product->seller->id,
            'name' => $product->seller->name,
            'store_name' => $product->seller->nama_toko ?? $product->seller->name,
            'avatar' => $product->seller->avatar ?? null,
            'description' => $product->seller->deskripsi ?? 'Belum ada deskripsi toko',
            'phone' => $product->seller->phone,
            'store_address' => [
                'full_address' => $product->seller->alamat,
                'city' => $product->seller->kota,
                'province' => $product->seller->provinsi,
                'note' => 'Alamat toko yang dapat dikunjungi'
            ],
            'opening_hours' => [
                'open' => $product->seller->jam_buka,
                'close' => $product->seller->jam_tutup
            ],
            'is_active' => $product->seller->active,
            'joined_date' => $product->seller->created_at->format('d M Y'),
            'locations' => $sellerLocations
        ] : null;

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product,
                'seller' => $sellerData,
                'related_products' => $relatedProducts
            ]
        ]);
    }

    /**
     * Mendapatkan produk berdasarkan kategori.
     */
    public function byCategory(Category $category, Request $request): JsonResponse
    {
        $query = Product::with(['category', 'seller', 'variants'])
                        ->where('kategori_id', $category->id)
                        ->where('aktif', true)
                        ->where(function ($subQuery) {
                            $subQuery->where('stok', '>', 0)
                                ->orWhereHas('variants', function ($variantQuery) {
                                    $variantQuery->where('aktif', true)
                                        ->where('stok', '>', 0);
                                });
                        });

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $products = $query->paginate($request->per_page ?? self::DEFAULT_PER_PAGE);

        return $this->successResponse([
            'category' => $category,
            'products' => $products
        ]);
    }

    /**
     * Mencari produk berdasarkan kata kunci.
     */
    public function search($keyword, Request $request): JsonResponse
    {
        $query = Product::with(['category', 'seller', 'variants'])
                        ->where(function($q) use ($keyword) {
                            $q->where('nama', 'like', "%{$keyword}%");
                            
                            // Hanya cari di deskripsi jika kata kunci cukup panjang (minimal 3 huruf)
                            // untuk menghindari hasil pencarian yang tidak relevan hanya karena 1 huruf cocok di deskripsi.
                            if (strlen(trim($keyword)) >= 3) {
                                $q->orWhere('deskripsi', 'like', "%{$keyword}%");
                            }
                        })
                        ->where('aktif', true)
                        ->where(function ($subQuery) {
                            $subQuery->where('stok', '>', 0)
                                ->orWhereHas('variants', function ($variantQuery) {
                                    $variantQuery->where('aktif', true)
                                        ->where('stok', '>', 0);
                                });
                        });

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $products = $query->paginate($request->per_page ?? self::DEFAULT_PER_PAGE);

        return $this->successResponse([
            'keyword' => $keyword,
            'products' => $products
        ]);
    }

    /**
     * Mendapatkan daftar produk penjual.
     */
    public function sellerProducts(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->isSeller()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $query = Product::with(['category', 'variants'])
                        ->where('penjual_id', $user->id);

        $this->applyFilters($query, $request);
        $this->applySorting($query, $request);

        $products = $query->paginate($request->per_page ?? self::DEFAULT_PER_PAGE);

        return $this->paginatedSuccessResponse($products);
    }

    /*
    |--------------------------------------------------------------------------
    | Public Methods - Write Operations
    |--------------------------------------------------------------------------
    */

    /**
     * Menyimpan produk baru.
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->isSeller()) {
            return $this->errorResponse('Unauthorized', 403);
        }

        $validator = Validator::make($request->all(), [
            'nama'         => 'required|string|max:255',
            'kategori_id'  => 'required|exists:categories,id',
            'deskripsi'    => 'required|string',
            'harga'        => 'required_without:variants|numeric|min:0',
            'stok'         => 'required_without:variants|integer|min:0',
            'berat'        => 'required|numeric|min:0',
            'jenis_ikan'   => 'required|string|max:100',
            'aktif'        => 'boolean',
            'use_variants' => 'sometimes|boolean',
            'variants'     => 'sometimes|array|min:1',
            'variants.*.nama' => 'required_with:variants|string|in:besar,sedang,kecil|distinct',
            'variants.*.harga' => 'required_with:variants|numeric|min:0',
            'variants.*.stok' => 'required_with:variants|integer|min:0',
            'variants.*.aktif' => 'sometimes|boolean',
            'gambar.*'     => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        if ($request->boolean('use_variants', false) && empty($request->input('variants', []))) {
            return $this->errorResponse('Mode varian aktif, minimal 1 varian wajib diisi.', 422);
        }

        // Upload gambar
        $imageNames = $this->uploadImages($request);

        try {
            $product = DB::transaction(function () use ($request, $user, $imageNames) {
                $createdProduct = Product::create([
                    'nama'        => $request->nama,
                    'kategori_id' => $request->kategori_id,
                    'penjual_id'  => $user->id,
                    'deskripsi'   => $request->deskripsi,
                    'harga'       => $request->input('harga', 0),
                    'stok'        => $request->input('stok', 0),
                    'berat'       => $request->berat,
                    'jenis_ikan'  => $request->jenis_ikan,
                    'aktif'       => $request->boolean('aktif', true),
                    'gambar'      => $imageNames,
                ]);

                $useVariants = $request->boolean('use_variants', $request->has('variants'));
                if ($useVariants && $request->has('variants')) {
                    $variantsPayload = $request->input('variants', []);
                    $this->syncProductVariants($createdProduct, $variantsPayload);

                    if (!empty($variantsPayload)) {
                        $this->syncProductStockAndPriceFromVariants($createdProduct);
                    }
                }

                return $createdProduct;
            });
        } catch (QueryException $e) {
            if ($this->isInvalidFishTypeError($e)) {
                return $this->errorResponse('Jenis ikan tidak valid. Gunakan nilai enum yang tersedia di sistem.', 422);
            }

            throw $e;
        }

        $product->load(['category', 'variants']);

        return $this->createdResponse($product, 'Produk berhasil ditambahkan');
    }

    /**
     * Memperbarui produk.
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $user = $request->user();

        // Validasi: hanya penjual pemilik produk yang bisa update
        if (!$user->isSeller() || $product->penjual_id !== $user->id) {
            return $this->errorResponse('Anda tidak memiliki akses untuk mengubah produk ini', 403);
        }

        $validator = Validator::make($request->all(), [
            'nama'          => 'sometimes|string|max:255',
            'kategori_id'   => 'sometimes|exists:categories,id',
            'deskripsi'     => 'sometimes|string',
            'harga'         => 'sometimes|numeric|min:0',
            'stok'          => 'sometimes|integer|min:0',
            'berat'         => 'sometimes|numeric|min:0',
            'jenis_ikan'    => 'sometimes|string|max:100',
            'aktif'         => 'sometimes|boolean',
            'use_variants'  => 'sometimes|boolean',
            'variants'      => 'sometimes|array',
            'variants.*.id' => 'sometimes|integer|exists:product_variants,id',
            'variants.*.nama' => 'required_with:variants|string|in:besar,sedang,kecil|distinct',
            'variants.*.harga' => 'required_with:variants|numeric|min:0',
            'variants.*.stok' => 'required_with:variants|integer|min:0',
            'variants.*.aktif' => 'sometimes|boolean',
            'gambar_baru.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'hapus_gambar'  => 'nullable|array',
            'hapus_gambar.*'=> 'string',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        if ($request->boolean('use_variants', false) && empty($request->input('variants', []))) {
            return $this->errorResponse('Mode varian aktif, minimal 1 varian wajib diisi.', 422);
        }

        // Kelola gambar
        $imageNames = $this->manageProductImages($request, $product);

        // Update data produk
        $productData = $request->only([
            'nama', 'kategori_id', 'deskripsi', 'harga',
            'stok', 'berat', 'jenis_ikan', 'aktif'
        ]);

        $productData['gambar'] = $imageNames;

        try {
            DB::transaction(function () use ($request, $product, $productData) {
                $product->update($productData);

                $useVariants = $request->boolean('use_variants', $request->has('variants'));

                if (!$useVariants) {
                    $product->variants()->delete();
                    return;
                }

                if ($request->has('variants')) {
                    $variantsPayload = $request->input('variants', []);
                    $this->syncProductVariants($product, $variantsPayload);

                    if (!empty($variantsPayload)) {
                        $this->syncProductStockAndPriceFromVariants($product);
                    }
                }
            });
        } catch (QueryException $e) {
            if ($this->isInvalidFishTypeError($e)) {
                return $this->errorResponse('Jenis ikan tidak valid. Gunakan nilai enum yang tersedia di sistem.', 422);
            }

            throw $e;
        }

        $product->load(['category', 'variants']);

        return $this->successResponse($product, 'Produk berhasil diperbarui');
    }

    /**
     * Menghapus produk.
     */
    public function destroy(Request $request, Product $product): JsonResponse
    {
        $user = $request->user();

        // Validasi: hanya penjual pemilik produk yang bisa hapus
        if (!$user->isSeller() || $product->penjual_id !== $user->id) {
            return $this->errorResponse('Anda tidak memiliki akses untuk menghapus produk ini', 403);
        }

        $orderLinkedMessage = 'Produk tidak dapat dihapus karena sudah pernah masuk pesanan. Nonaktifkan produk agar tidak tampil di marketplace.';

        // Riwayat pesanan harus tetap utuh, jadi produk yang pernah dipesan tidak boleh dihapus.
        if ($product->orderItems()->exists()) {
            return $this->errorResponse($orderLinkedMessage, 422);
        }

        $imagePaths = $this->extractImagePaths($product->gambar);

        try {
            DB::transaction(function () use ($product) {
                // Bersihkan relasi non-historis terlebih dahulu untuk kompatibilitas data lama.
                $product->variants()->delete();
                $product->cartItems()->delete();
                $product->reviews()->delete();
                $product->delete();
            });
        } catch (QueryException $exception) {
            if ($this->isOrderItemDeleteConstraintError($exception)) {
                return $this->errorResponse($orderLinkedMessage, 422);
            }

            throw $exception;
        }

        $this->deleteLocalProductImages($imagePaths);

        return $this->successResponse(null, 'Produk berhasil dihapus');
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Terapkan filter ke query produk
     */
    private function applyFilters($query, Request $request): void
    {
        $categoryId = $request->input('kategori_id', $request->input('category'));
        if (!empty($categoryId)) {
            $query->where('kategori_id', $categoryId);
        }

        if ($request->has('penjual_id')) {
            $query->where('penjual_id', $request->input('penjual_id'));
        }

        if ($request->has('jenis_ikan')) {
            $query->where('jenis_ikan', $request->jenis_ikan);
        }

        if ($request->has('min_price')) {
            $minPrice = $request->min_price;
            $query->where(function ($subQuery) use ($minPrice) {
                $subQuery->where('harga', '>=', $minPrice)
                    ->orWhereHas('variants', function ($variantQuery) use ($minPrice) {
                        $variantQuery->where('aktif', true)
                            ->where('harga', '>=', $minPrice);
                    });
            });
        }

        if ($request->has('max_price')) {
            $maxPrice = $request->max_price;
            $query->where(function ($subQuery) use ($maxPrice) {
                $subQuery->where('harga', '<=', $maxPrice)
                    ->orWhereHas('variants', function ($variantQuery) use ($maxPrice) {
                        $variantQuery->where('aktif', true)
                            ->where('harga', '<=', $maxPrice);
                    });
            });
        }

        if ($request->has('stok_habis')) {
            if ($request->boolean('stok_habis')) {
                $query->where('stok', 0)
                    ->whereDoesntHave('variants', function ($variantQuery) {
                        $variantQuery->where('aktif', true)
                            ->where('stok', '>', 0);
                    });
            } else {
                $query->where(function ($subQuery) {
                    $subQuery->where('stok', '>', 0)
                        ->orWhereHas('variants', function ($variantQuery) {
                            $variantQuery->where('aktif', true)
                                ->where('stok', '>', 0);
                        });
                });
            }
        }

        if ($request->has('aktif')) {
            $query->where('aktif', $request->boolean('aktif'));
        }
    }

    /**
     * Terapkan sorting ke query
     */
    private function applySorting($query, Request $request): void
    {
        $sortField = $request->sort_by ?? 'created_at';
        $sortDirection = strtolower($request->sort_direction ?? 'desc');

        if (!in_array($sortDirection, self::ALLOWED_SORT_DIRECTIONS, true)) {
            $sortDirection = 'desc';
        }

        if (in_array($sortField, self::ALLOWED_SORT_FIELDS, true)) {
            $query->orderBy($sortField, $sortDirection);
        }
    }

    /**
     * Upload gambar produk baru
     */
    private function uploadImages(Request $request): array
    {
        $imageNames = [];

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $image) {
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('products', $imageName, 'public');
                $imageNames[] = $path;
            }
        }

        return $imageNames;
    }

    /**
     * Kelola gambar produk (hapus lama, tambah baru)
     */
    private function manageProductImages(Request $request, Product $product): array
    {
        $imageNames = $product->gambar ?? [];

        // Legacy rows may store gambar as a plain string/JSON string.
        if (is_string($imageNames)) {
            $decoded = json_decode($imageNames, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $imageNames = array_values(array_filter($decoded));
            } elseif ($imageNames !== '') {
                $imageNames = [$imageNames];
            } else {
                $imageNames = [];
            }
        }

        if (!is_array($imageNames)) {
            $imageNames = [];
        }

        // Remove legacy external placeholder URLs from old seeded data.
        $imageNames = array_values(array_filter($imageNames, function ($path) {
            if (!is_string($path)) {
                return false;
            }

            return !Str::contains($path, ['via.placeholder.com', 'placeholder.com', 'placehold.co']);
        }));

        // Hapus gambar yang ditandai
        if ($request->has('hapus_gambar') && is_array($request->hapus_gambar)) {
            foreach ($request->hapus_gambar as $imageToDelete) {
                $key = array_search($imageToDelete, $imageNames);
                if ($key !== false) {
                    Storage::disk('public')->delete($imageToDelete);
                    unset($imageNames[$key]);
                }
            }
            $imageNames = array_values($imageNames);
        }

        // Tambahkan gambar baru
        if ($request->hasFile('gambar_baru')) {
            $newImageNames = [];

            foreach ($request->file('gambar_baru') as $image) {
                $imageName = time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('products', $imageName, 'public');
                $newImageNames[] = $path;
            }

            // Tambahkan gambar baru ke akhir array
            $imageNames = array_values(array_unique([...$imageNames, ...$newImageNames]));
        }

        return $imageNames;
    }

    /**
     * Sinkronisasi varian produk dari request seller.
     */
    private function syncProductVariants(Product $product, array $variants): void
    {
        $existingVariants = $product->variants()->get()->keyBy('id');
        $keptVariantIds = [];

        foreach ($variants as $variantData) {
            $payload = [
                'nama' => $variantData['nama'],
                'harga' => $variantData['harga'],
                'stok' => $variantData['stok'],
                'aktif' => array_key_exists('aktif', $variantData) ? (bool) $variantData['aktif'] : true,
            ];

            if (!empty($variantData['id']) && $existingVariants->has((int) $variantData['id'])) {
                $variant = $existingVariants[(int) $variantData['id']];
                $variant->update($payload);
                $keptVariantIds[] = $variant->id;
                continue;
            }

            $created = $product->variants()->create($payload);
            $keptVariantIds[] = $created->id;
        }

        if (!empty($keptVariantIds)) {
            $product->variants()->whereNotIn('id', $keptVariantIds)->delete();
            return;
        }

        $product->variants()->delete();
    }

    /**
     * Menyamakan harga/stok produk induk berdasarkan varian aktif.
     */
    private function syncProductStockAndPriceFromVariants(Product $product): void
    {
        $activeVariants = $product->variants()->where('aktif', true)->get();

        if ($activeVariants->isEmpty()) {
            $product->update([
                'stok' => 0,
                'harga' => 0,
            ]);

            return;
        }

        $product->update([
            'stok' => (int) $activeVariants->sum('stok'),
            'harga' => (float) $activeVariants->min('harga'),
        ]);
    }

    /**
     * Normalisasi field gambar menjadi array path.
     */
    private function extractImagePaths($value): array
    {
        if (empty($value)) {
            return [];
        }

        if (is_array($value)) {
            return array_values(array_filter($value, fn($path) => is_string($path) && trim($path) !== ''));
        }

        if (!is_string($value)) {
            return [];
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return [];
        }

        if (Str::startsWith($trimmed, '[') || Str::startsWith($trimmed, '{')) {
            $decoded = json_decode($trimmed, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_values(array_filter($decoded, fn($path) => is_string($path) && trim($path) !== ''));
            }
        }

        return [$trimmed];
    }

    /**
     * Hapus file gambar lokal setelah penghapusan data produk berhasil.
     */
    private function deleteLocalProductImages(array $imagePaths): void
    {
        $localPaths = array_values(array_filter($imagePaths, function ($path) {
            return is_string($path)
                && !Str::startsWith($path, ['http://', 'https://']);
        }));

        if (!empty($localPaths)) {
            Storage::disk('public')->delete($localPaths);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Response Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Response sukses standar
     */
    private function successResponse($data, ?string $message = null, ?array $meta = null): JsonResponse
    {
        $response = ['success' => true];

        if ($message) {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        if ($meta !== null) {
            $response['meta'] = $meta;
        }

        return response()->json($response);
    }

    /**
     * Response sukses untuk data paginasi yang konsisten
     */
    private function paginatedSuccessResponse(LengthAwarePaginator $paginator, ?string $message = null): JsonResponse
    {
        return $this->successResponse($paginator->items(), $message, [
            'current_page' => $paginator->currentPage(),
            'last_page'    => $paginator->lastPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'from'         => $paginator->firstItem(),
            'to'           => $paginator->lastItem(),
        ]);
    }

    /**
     * Response sukses dengan HTTP code khusus
     */
    private function createdResponse($data, string $message): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], 201);
    }

    /**
     * Response error standar
     */
    private function errorResponse(string $message, int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }

    /**
     * Response validasi error
     */
    private function validationError($validator): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors()
        ], 422);
    }

    /**
     * Deteksi error database untuk nilai enum jenis_ikan yang tidak valid.
     */
    private function isInvalidFishTypeError(QueryException $exception): bool
    {
        $message = strtolower($exception->getMessage());

        return str_contains($message, 'jenis_ikan')
            && (str_contains($message, 'incorrect enum value')
                || str_contains($message, 'data truncated')
                || str_contains($message, 'invalid input value for enum'));
    }

    /**
     * Deteksi constraint relasi order item ketika menghapus produk.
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

