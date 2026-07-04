<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data to avoid duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Get seller user (harus ada seller untuk buat products)
        $seller = User::where('email', 'seller@example.com')->first();
        if (!$seller) {
            // Fallback ke seller@iwakmart.com
            $seller = User::where('email', 'seller@iwakmart.com')->first();
        }
        if (!$seller) {
            // Fallback ke user dengan role penjual_biasa
            $seller = User::role('penjual_biasa')->first();
        }
        if (!$seller) {
            $this->command->error('❌ Seller user not found! Please run DatabaseSeeder first.');
            return;
        }

        // Create Categories
        $categories = [
            [
                'nama' => 'Ikan Segar',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ikan Olahan',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Seafood',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Frozen',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        $categoryIds = Category::whereIn('nama', collect($categories)->pluck('nama')->all())
            ->pluck('id', 'nama');

        // Create Sample Products
        $products = [
            // Ikan Segar
            [
                'nama' => 'Ikan Nila Segar',
                'slug' => 'ikan-nila-segar',
                'deskripsi' => 'Ikan nila segar hasil budidaya organik, sangat cocok untuk digoreng atau dibakar',
                'harga' => 25000,
                'stok' => 100,
                'kategori_nama' => 'Ikan Segar',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Ikan+Nila']),
                'berat' => 0.5, // 500 gram = 0.5 kg
                'jenis_ikan' => 'ikan air tawar',
                'spesies_ikan' => 'Nila',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ikan Gurame Segar',
                'slug' => 'ikan-gurame-segar',
                'deskripsi' => 'Ikan gurame segar pilihan, daging tebal dan tidak amis',
                'harga' => 45000,
                'stok' => 50,
                'kategori_nama' => 'Ikan Segar',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Ikan+Gurame']),
                'berat' => 0.8,
                'jenis_ikan' => 'ikan air tawar',
                'spesies_ikan' => 'Gurame',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Ikan Lele Segar',
                'slug' => 'ikan-lele-segar',
                'deskripsi' => 'Ikan lele segar dari kolam sendiri, bebas dari bahan kimia',
                'harga' => 18000,
                'stok' => 150,
                'kategori_nama' => 'Ikan Segar',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Ikan+Lele']),
                'berat' => 0.3,
                'jenis_ikan' => 'ikan air tawar',
                'spesies_ikan' => 'Lele',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Ikan Olahan
            [
                'nama' => 'Ikan Asin Jambal',
                'slug' => 'ikan-asin-jambal',
                'deskripsi' => 'Ikan asin jambal kualitas premium, cocok untuk lauk sehari-hari',
                'harga' => 35000,
                'stok' => 80,
                'kategori_nama' => 'Ikan Olahan',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Ikan+Asin']),
                'berat' => 0.25,
                'jenis_ikan' => 'ikan air laut',
                'spesies_ikan' => 'Jambal',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Kerupuk Ikan',
                'slug' => 'kerupuk-ikan',
                'deskripsi' => 'Kerupuk ikan buatan rumahan, renyah dan gurih',
                'harga' => 15000,
                'stok' => 200,
                'kategori_nama' => 'Ikan Olahan',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Kerupuk+Ikan']),
                'berat' => 0.1,
                'jenis_ikan' => 'ikan air tawar',
                'spesies_ikan' => 'Mixed',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Seafood
            [
                'nama' => 'Udang Segar',
                'slug' => 'udang-segar',
                'deskripsi' => 'Udang segar hasil tangkapan nelayan lokal, ukuran besar',
                'harga' => 75000,
                'stok' => 30,
                'kategori_nama' => 'Seafood',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Udang+Segar']),
                'berat' => 0.5,
                'jenis_ikan' => 'ikan air laut',
                'spesies_ikan' => 'Udang',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Cumi Segar',
                'slug' => 'cumi-segar',
                'deskripsi' => 'Cumi-cumi segar, daging kenyal dan manis',
                'harga' => 60000,
                'stok' => 25,
                'kategori_nama' => 'Seafood',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Cumi+Segar']),
                'berat' => 0.4,
                'jenis_ikan' => 'ikan air laut',
                'spesies_ikan' => 'Cumi',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Frozen
            [
                'nama' => 'Ikan Salmon Fillet Frozen',
                'slug' => 'ikan-salmon-fillet-frozen',
                'deskripsi' => 'Fillet salmon premium beku, kaya omega-3',
                'harga' => 150000,
                'stok' => 20,
                'kategori_nama' => 'Frozen',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Salmon+Fillet']),
                'berat' => 0.3,
                'jenis_ikan' => 'ikan air laut',
                'spesies_ikan' => 'Salmon',
                'aktif' => true,
                'unggulan' => true, // produk unggulan
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Nugget Ikan Frozen',
                'slug' => 'nugget-ikan-frozen',
                'deskripsi' => 'Nugget ikan siap goreng, praktis dan lezat',
                'harga' => 25000,
                'stok' => 100,
                'kategori_nama' => 'Frozen',
                'penjual_id' => $seller->id,
                'gambar' => json_encode(['https://via.placeholder.com/300x200?text=Nugget+Ikan']),
                'berat' => 0.25,
                'jenis_ikan' => 'ikan air tawar',
                'spesies_ikan' => 'Mixed',
                'aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $productData) {
            $categoryName = $productData['kategori_nama'] ?? null;
            if (!$categoryName || !isset($categoryIds[$categoryName])) {
                $this->command->warn("⚠️ Skipping product '{$productData['nama']}' because category '{$categoryName}' is missing.");
                continue;
            }

            $productData['kategori_id'] = $categoryIds[$categoryName];

            unset($productData['slug'], $productData['spesies_ikan'], $productData['unggulan']);
            unset($productData['kategori_nama']);
            Product::create($productData);
        }

        $this->command->info('✅ Categories and Products seeded successfully!');
        $this->command->info('📦 Created 4 categories and 10 products');
        $this->command->info('🐟 All products assigned to seller: ' . $seller->name);
    }
}
