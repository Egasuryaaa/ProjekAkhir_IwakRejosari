<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * Tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * Atribut yang dapat diisi.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'stok',
        'kategori_id',
        'penjual_id',
        'gambar',
        'berat',
        'jenis_ikan',
        //'tanggal_tangkap',
        //'asal_ikan',
        'rating_rata',
        'jumlah_ulasan',
        'aktif',
    ];

    /**
     * Atribut yang dikonversi ke tipe native.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
        'gambar' => 'array',
        'berat' => 'decimal:2',
        'rating_rata' => 'decimal:1',
        'jumlah_ulasan' => 'integer',
        'aktif' => 'boolean',
        'tanggal_tangkap' => 'date',
        'penjual_id' => 'integer',
        'kategori_id' => 'integer',
    ];

    /**
     * Atribut accessor yang ditambahkan ke array/JSON output.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'main_image_url',
        'image_urls',
        'formatted_price',
        'stock_status',
        'status',
        'has_variants',
    ];

    /**
     * Mendapatkan kategori dari produk.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    /**
     * Mendapatkan penjual (user) dari produk.
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }

    /**
     * Alias relasi untuk kompatibilitas kode lama/admin view.
     */
    public function penjual(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }

    /**
     * Mendapatkan detail lokasi penjual dari produk.
     */
    public function sellerLocation()
    {
        return $this->seller->sellerLocations()->first();
    }

    /**
     * Mendapatkan ulasan-ulasan untuk produk ini.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'produk_id');
    }

    /**
     * Mendapatkan item-item keranjang yang terkait dengan produk ini.
     */
    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'produk_id');
    }

    /**
     * Mendapatkan item-item pesanan yang terkait dengan produk ini.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'produk_id');
    }

    /**
     * Mendapatkan varian-varian untuk produk ini.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id');
    }

    /**
     * Mendapatkan pesan-pesan yang terkait dengan produk ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'produk_id');
    }

    /**
     * Scope untuk filter produk aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Scope untuk urutan produk featured.
     */
    public function scopeFeatured($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Scope untuk mencari produk berdasarkan nama.
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}%")
            ->orWhere('deskripsi', 'like', "%{$keyword}%");
    }

    /**
     * Scope untuk produk dengan stok tersedia.
     */
    public function scopeInStock($query)
    {
        return $query->where(function ($subQuery) {
            $subQuery->where('stok', '>', 0)
                ->orWhereHas('variants', function ($variantQuery) {
                    $variantQuery->where('aktif', true)
                        ->where('stok', '>', 0);
                });
        });
    }

    /**
     * Menandai apakah produk ini punya varian aktif.
     */
    public function getHasVariantsAttribute(): bool
    {
        if ($this->relationLoaded('variants')) {
            return $this->variants->where('aktif', true)->isNotEmpty();
        }

        return $this->variants()->where('aktif', true)->exists();
    }

    /**
     * Mendapatkan URL gambar utama produk.
     */
    public function getMainImageUrlAttribute()
    {
        $images = $this->normalizeImagePaths();

        if (empty($images)) {
            return null;
        }

        return $this->buildImageUrl($images[0]);
    }

    /**
     * Mendapatkan semua URL gambar produk.
     */
    public function getImageUrlsAttribute()
    {
        $images = $this->normalizeImagePaths();

        if (empty($images)) {
            return [];
        }

        return array_map(fn($image) => $this->buildImageUrl($image), $images);
    }

    /**
     * Normalisasi field gambar menjadi array path.
     */
    private function normalizeImagePaths(): array
    {
        if (empty($this->gambar)) {
            return [];
        }

        if (is_array($this->gambar)) {
            return array_values(array_unique(array_filter($this->gambar)));
        }

        if (is_string($this->gambar)) {
            $raw = trim((string) $this->gambar);

            // Beberapa data lama tersimpan sebagai JSON string literal
            if (Str::startsWith($raw, '[') || Str::startsWith($raw, '{')) {
                $decoded = json_decode($raw, true);

                if (json_last_error() === JSON_ERROR_NONE) {
                    if (is_array($decoded)) {
                        return array_values(array_unique(array_filter($decoded)));
                    }

                    if (is_string($decoded) && $decoded !== '') {
                        return [$decoded];
                    }
                }
            }

            return [$raw];
        }

        return [];
    }

    /**
     * Build URL gambar: dukung URL eksternal dan path storage lokal.
     */
    private function buildImageUrl(string $image): string
    {
        if (Str::startsWith($image, ['http://', 'https://'])) {
            $host = strtolower((string) parse_url($image, PHP_URL_HOST));

            // Avoid third-party placeholder hosts that can fail in restricted networks.
            if (in_array($host, ['via.placeholder.com', 'placeholder.com', 'placehold.co'], true)) {
                return $this->getFallbackImageUrl();
            }

            return $image;
        }

        $relativePath = ltrim($image, '/');

        if (!Storage::disk('public')->exists($relativePath)) {
            return $this->getFallbackImageUrl();
        }

        return asset('storage/' . $relativePath);
    }

    /**
     * URL fallback jika gambar tidak tersedia.
     */
    private function getFallbackImageUrl(): string
    {
        return asset('images/product-placeholder.svg');
    }

    /**
     * Mendapatkan format harga produk dalam Rupiah.
     */
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    /**
     * Mendapatkan status stok produk.
     */
    public function getStockStatusAttribute()
    {
        if ($this->stok <= 0) {
            return 'Habis';
        }
        if ($this->stok <= 5) {
            return 'Hampir Habis';
        }
        return 'Tersedia';
    }

    /**
     * Kompatibilitas status admin: map dari kolom boolean `aktif`.
     */
    public function getStatusAttribute(): string
    {
        return $this->aktif ? 'aktif' : 'nonaktif';
    }

    /**
     * Menghitung dan memperbarui rating rata-rata produk.
     */
    public function updateRating()
    {
        $summary = $this->reviews()
            ->selectRaw('COUNT(*) as total_reviews, AVG(rating) as average_rating')
            ->first();

        $totalReviews = (int) ($summary->total_reviews ?? 0);
        $averageRating = $totalReviews > 0
            ? round((float) ($summary->average_rating ?? 0), 1)
            : 0.0;

        $this->update([
            'rating_rata' => $averageRating,
            'jumlah_ulasan' => $totalReviews,
        ]);
    }
}
