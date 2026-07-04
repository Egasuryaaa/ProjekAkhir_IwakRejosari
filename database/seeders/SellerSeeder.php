<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // Buat user seller test
        $seller = User::firstOrCreate(
            ['email' => 'seller@iwakmart.com'],
            [
                'name' => 'Seller Test',
                'password' => Hash::make('seller123'),
                'phone' => '081234567890',
            ]
        );

        // Keep password in sync even if seller already existed.
        $seller->update([
            'password' => Hash::make('seller123'),
        ]);

        // Role valid backend: seller flow uses penjual_biasa (+ pembeli).
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $this->command->info('📧 Seller Login: seller@iwakmart.com / seller123');
    }
}
