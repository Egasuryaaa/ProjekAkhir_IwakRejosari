<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestFarmOwnerSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // Create or update test farm owner
        $farmOwner = User::updateOrCreate(
            ['email' => 'pemilik@iwakmart.com'],
            [
                'name' => 'Pemilik Tambak Test',
                'password' => Hash::make('password123'),
                'phone' => '08123456789',
            ]
        );

        // Role valid backend: farm owner also acts as pembeli.
        $farmOwner->syncRoles(['pembeli', 'pemilik_tambak']);

        $this->command->info('✅ Test farm owner created/updated!');
        $this->command->info('📧 Email: pemilik@iwakmart.com');
        $this->command->info('🔑 Password: password123');
        $this->command->info('👤 Roles: pembeli, pemilik_tambak');
    }
}
