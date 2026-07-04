<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure base roles exist before assigning roles to users.
        $this->call([
            RoleSeeder::class,
        ]);

        // Clear existing data to avoid duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Create Admin User
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@iwakmart.com',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Admin panel access is restricted to admin role.
        $admin->syncRoles(['admin']);

        // Create Default Users
        $users = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '081234567891',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '081234567892',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Test User',
                'email' => 'test@iwakmart.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '081234567893',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $userData) {
            $user = User::create($userData);

            // Regular app user should be mapped to pembeli role.
            $user->syncRoles(['pembeli']);
        }

        // Create Seller User
        $seller = User::create([
            'name' => 'Seller Demo',
            'email' => 'seller@iwakmart.com',
            'email_verified_at' => now(),
            'password' => Hash::make('seller123'),
            'phone' => '081234567894',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Seller can also buy, so keep pembeli + penjual_biasa as in core auth logic.
        $seller->syncRoles(['pembeli', 'penjual_biasa']);

        $this->command->info('✅ Admin and Users seeded successfully!');
        $this->command->info('📧 Admin Login: admin@iwakmart.com / admin123');
        $this->command->info('📧 Seller Login: seller@iwakmart.com / seller123');
        $this->command->info('📧 Test User: test@iwakmart.com / password123');
        $this->command->info('📧 John User: john@example.com / password123');
        $this->command->info('👥 Roles: admin, pembeli, penjual_biasa');
    }
}
