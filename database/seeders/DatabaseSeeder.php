<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan RoleSeeder terlebih dahulu
        $this->call([
            RoleSeeder::class,
        ]);

        // Buat user test (pembeli biasa)
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567892',
        ]);
        $user->assignRole('pembeli');
        Cart::create(['user_id' => $user->id]);

        // Buat user admin
        $admin = User::create([
            'name' => 'Admin IwakMart',
            'email' => 'admin@iwakmart.com',
            'password' => Hash::make('admin123'),
        ]);
        $admin->assignRole('admin');

        // Buat user penjual biasa
        $seller = User::create([
            'name' => 'Seller User',
            'email' => 'seller@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567893',
        ]);
        $seller->assignRole(['pembeli', 'penjual_biasa']); // Multi-role: pembeli + penjual
        Cart::create(['user_id' => $seller->id]);

        // Buat user pengepul
        $pengepul = User::create([
            'name' => 'Pengepul User',
            'email' => 'pengepul@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'latitude' => -7.2575,
            'longitude' => 112.7521,
        ]);
        $pengepul->assignRole(['pembeli', 'pengepul']); // Multi-role: pembeli + pengepul
        Cart::create(['user_id' => $pengepul->id]);

        // Buat user pemilik tambak
        $pemilikTambak = User::create([
            'name' => 'Pemilik Tambak User',
            'email' => 'pemilik.tambak@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567891',
            'latitude' => -7.2800,
            'longitude' => 112.7800,
        ]);
        $pemilikTambak->assignRole(['pembeli', 'pemilik_tambak']); // Multi-role: pembeli + pemilik tambak
        Cart::create(['user_id' => $pemilikTambak->id]);

        // Buat user dengan semua role (contoh multi-role lengkap)
        $multiRoleUser = User::create([
            'name' => 'Multi Role User',
            'email' => 'multirole@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567899',
            'nama_toko' => 'Toko Ikan Lengkap',
            'alamat' => 'Jl. Contoh No. 123',
            'kota' => 'Surabaya',
            'provinsi' => 'Jawa Timur',
            'latitude' => -7.2600,
            'longitude' => 112.7600,
        ]);
        // User ini bisa: belanja, jual, jadi pengepul, dan punya tambak
        $multiRoleUser->assignRole(['pembeli', 'penjual_biasa', 'pengepul', 'pemilik_tambak']);
        Cart::create(['user_id' => $multiRoleUser->id]);

        // Jalankan seeder tambahan untuk data lengkap
        $this->call([
            FishFarmCollectorSeeder::class,  // Data tambak dan pengepul dengan appointments
            ProductSeeder::class,             // Data produk untuk penjual
            CollectorPricingSeeder::class,    // Data contoh tier pricing collector
        ]);

        $this->command->info('🔐 Default non-admin password: password123');
        $this->command->info('📧 Admin Login: admin@iwakmart.com / admin123');
        $this->command->info('📧 Seller Login: seller@example.com / password123');
        $this->command->info('📧 Buyer Login: test@example.com / password123');
    }
}
