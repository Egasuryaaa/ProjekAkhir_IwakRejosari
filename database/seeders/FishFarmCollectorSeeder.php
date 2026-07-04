<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\FishFarm;
use App\Models\Collector;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class FishFarmCollectorSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // Create test users for farmers and collectors
        $farmers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.farmer@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08123456789'
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti.farmer@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08234567890'
            ],
            [
                'name' => 'Ahmad Wijaya',
                'email' => 'ahmad.farmer@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08345678901'
            ]
        ];

        $collectors = [
            [
                'name' => 'Ibu Lastri',
                'email' => 'lastri.collector@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08456789012'
            ],
            [
                'name' => 'Pak Agus',
                'email' => 'agus.collector@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08567890123'
            ],
            [
                'name' => 'Sari Dewi',
                'email' => 'sari.collector@iwakmart.com',
                'password' => Hash::make('password123'),
                'phone' => '08678901234'
            ]
        ];

        // Create farmer users (or get existing ones)
        $farmerUsers = [];
        foreach ($farmers as $farmer) {
            $existingUser = User::where('email', $farmer['email'])->first();
            if ($existingUser) {
                // Ensure existing user has required base + domain roles.
                $existingUser->assignRole(['pembeli', 'pemilik_tambak']);
                $farmerUsers[] = $existingUser;
            } else {
                // Create new user and assign role
                $newUser = User::create($farmer);
                $newUser->assignRole(['pembeli', 'pemilik_tambak']);
                $farmerUsers[] = $newUser;
            }
        }

        // Create collector users (or get existing ones)
        $collectorUsers = [];
        foreach ($collectors as $collector) {
            $existingUser = User::where('email', $collector['email'])->first();
            if ($existingUser) {
                // Ensure existing user has required base + domain roles.
                $existingUser->assignRole(['pembeli', 'pengepul']);
                $collectorUsers[] = $existingUser;
            } else {
                // Create new user and assign role
                $newUser = User::create($collector);
                $newUser->assignRole(['pembeli', 'pengepul']);
                $collectorUsers[] = $newUser;
            }
        }

        // Create test fish farms
        $fishFarms = [
            [
                'user_id' => $farmerUsers[0]->id,
                'nama' => 'Tambak Lele Budi',
                'banyak_bibit' => 10000,
                'lokasi_koordinat' => ['lat' => -7.1450, 'lng' => 112.6330],
                'alamat' => 'Jl. Raya Tambak No. 123, Manyar, Gresik, Jawa Timur 61151',
                'jenis_ikan' => 'Lele',
                'luas_tambak' => 2000,
                'no_telepon' => '08123456789',
                'status' => 'aktif',
                'foto' => null
            ],
            [
                'user_id' => $farmerUsers[0]->id,
                'nama' => 'Tambak Nila Berkah',
                'banyak_bibit' => 8000,
                'lokasi_koordinat' => ['lat' => -7.0925, 'lng' => 112.5515],
                'alamat' => 'Jl. Tambak Indah No. 45, Kebomas, Gresik, Jawa Timur 61124',
                'jenis_ikan' => 'Nila',
                'luas_tambak' => 1500,
                'no_telepon' => '08123456789',
                'status' => 'aktif',
                'foto' => null
            ],
            [
                'user_id' => $farmerUsers[1]->id,
                'nama' => 'Tambak Gurame Siti',
                'banyak_bibit' => 5000,
                'lokasi_koordinat' => ['lat' => -7.2491, 'lng' => 112.7344],
                'alamat' => 'Jl. Kolam Indah No. 67, Rungkut, Surabaya, Jawa Timur 60293',
                'jenis_ikan' => 'Gurame',
                'luas_tambak' => 1200,
                'no_telepon' => '08234567890',
                'status' => 'aktif',
                'foto' => null
            ],
            [
                'user_id' => $farmerUsers[1]->id,
                'nama' => 'Tambak Patin Modern',
                'banyak_bibit' => 12000,
                'lokasi_koordinat' => ['lat' => -7.3568, 'lng' => 112.7307],
                'alamat' => 'Jl. Aquaculture No. 89, Buduran, Sidoarjo, Jawa Timur 61252',
                'jenis_ikan' => 'Patin',
                'luas_tambak' => 2500,
                'no_telepon' => '08234567890',
                'status' => 'aktif',
                'foto' => null
            ],
            [
                'user_id' => $farmerUsers[2]->id,
                'nama' => 'Tambak Mujair Ahmad',
                'banyak_bibit' => 7000,
                'lokasi_koordinat' => ['lat' => -7.1214, 'lng' => 112.4245],
                'alamat' => 'Jl. Ikan Segar No. 12, Cerme, Gresik, Jawa Timur 61171',
                'jenis_ikan' => 'Mujair',
                'luas_tambak' => 1800,
                'no_telepon' => '08345678901',
                'status' => 'aktif',
                'foto' => null
            ]
        ];

        $createdFishFarms = [];
        foreach ($fishFarms as $fishFarm) {
            $createdFishFarms[] = FishFarm::create($fishFarm);
        }

        // Create test collectors
        $collectorsData = [
            [
                'user_id' => $collectorUsers[0]->id,
                'nama' => 'Pengepul Ikan Lastri',
                'deskripsi' => 'Pengepul ikan segar dengan kualitas terjamin. Melayani pembelian ikan lele, nila, dan mujair dengan harga terbaik.',
                'lokasi_koordinat' => ['lat' => -7.1021, 'lng' => 112.4889],
                'alamat' => 'Jl. Pasar Ikan No. 34, Driyorejo, Gresik, Jawa Timur 61177',
                'rate_harga_per_kg' => 25000,
                'no_telepon' => '08456789012',
                'status' => 'aktif',
                'kapasitas_maksimal' => 1000,
                'jam_operasional_mulai' => '06:00',
                'jam_operasional_selesai' => '18:00',
                'jenis_ikan_diterima' => ['Lele', 'Nila', 'Mujair'],
                'foto' => null
            ],
            [
                'user_id' => $collectorUsers[1]->id,
                'nama' => 'CV Ikan Segar Agus',
                'deskripsi' => 'Perusahaan pengepul ikan dengan jaringan distribusi luas. Menerima semua jenis ikan air tawar dengan sistem pembayaran cepat.',
                'lokasi_koordinat' => ['lat' => -7.2575, 'lng' => 112.7521],
                'alamat' => 'Jl. Industri Perikanan No. 78, Wonokromo, Surabaya, Jawa Timur 60243',
                'rate_harga_per_kg' => 28000,
                'no_telepon' => '08567890123',
                'status' => 'aktif',
                'kapasitas_maksimal' => 2000,
                'jam_operasional_mulai' => '05:00',
                'jam_operasional_selesai' => '19:00',
                'jenis_ikan_diterima' => ['Lele', 'Nila', 'Gurame', 'Patin'],
                'foto' => null
            ],
            [
                'user_id' => $collectorUsers[2]->id,
                'nama' => 'Sari Ikan Premium',
                'deskripsi' => 'Spesialis pengepul ikan premium untuk restoran dan hotel. Mengutamakan kualitas dan kesegaran ikan.',
                'lokasi_koordinat' => ['lat' => -7.4469, 'lng' => 112.7183],
                'alamat' => 'Jl. Premium Food No. 56, Waru, Sidoarjo, Jawa Timur 61256',
                'rate_harga_per_kg' => 32000,
                'no_telepon' => '08678901234',
                'status' => 'aktif',
                'kapasitas_maksimal' => 800,
                'jam_operasional_mulai' => '07:00',
                'jam_operasional_selesai' => '17:00',
                'jenis_ikan_diterima' => ['Gurame', 'Patin', 'Nila'],
                'foto' => null
            ]
        ];

        $createdCollectors = [];
        foreach ($collectorsData as $collectorData) {
            $createdCollectors[] = Collector::create($collectorData);
        }

        // Create sample appointments (using new structure without penjual_id, pembeli_id, lokasi_penjual_id)
        $appointments = [
            [
                'user_id' => $createdFishFarms[0]->user_id, // ID pemilik tambak
                'fish_farm_id' => $createdFishFarms[0]->id,
                'collector_id' => $createdCollectors[0]->id,
                'tanggal_janji' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'waktu_janji' => '08:00-10:00',
                'estimated_weight' => 500,
                'price_per_kg' => 25000,
                'catatan' => 'Lele sudah siap panen, kualitas bagus',
                'tujuan' => 'Penjemputan lele untuk distribusi',
                'pesan_pemilik' => 'Harap datang tepat waktu',
                'status' => 'menunggu',
                'appointment_type' => 'pengepulan_ikan'
            ],
            [
                'user_id' => $createdFishFarms[1]->user_id, // ID pemilik tambak
                'fish_farm_id' => $createdFishFarms[1]->id,
                'collector_id' => $createdCollectors[1]->id,
                'tanggal_janji' => now()->addDays(1)->format('Y-m-d H:i:s'),
                'waktu_janji' => '09:00-11:00',
                'estimated_weight' => 400,
                'price_per_kg' => 28000,
                'catatan' => 'Nila ukuran konsumsi, siap dijemput',
                'tujuan' => 'Pengepulan nila untuk pasar',
                'pesan_pemilik' => 'Sudah dikelompokkan berdasarkan ukuran',
                'status' => 'dikonfirmasi',
                'appointment_type' => 'pengepulan_ikan'
            ],
            [
                'user_id' => $createdFishFarms[2]->user_id, // ID pemilik tambak
                'fish_farm_id' => $createdFishFarms[2]->id,
                'collector_id' => $createdCollectors[2]->id,
                'tanggal_janji' => now()->subDays(1)->format('Y-m-d H:i:s'),
                'waktu_janji' => '07:00-09:00',
                'estimated_weight' => 300,
                'price_per_kg' => 32000,
                'catatan' => 'Gurame premium untuk restoran',
                'tujuan' => 'Pengepulan gurame premium',
                'pesan_pemilik' => 'Ikan sudah dipuasakan 1 hari',
                'status' => 'selesai',
                'appointment_type' => 'pengepulan_ikan',
                'whatsapp_summary' => json_encode([
                    'tanggal' => now()->subDays(1)->format('Y-m-d'),
                    'berat_aktual' => 285,
                    'total_harga' => 9120000,
                    'status' => 'selesai'
                ])
            ]
        ];

        foreach ($appointments as $appointment) {
            Appointment::create($appointment);
        }

        $this->command->info('✅ Test data created successfully!');
        $this->command->info('👨‍🌾 Farmers created: ' . count($farmerUsers));
        $this->command->info('🐟 Fish farms created: ' . count($createdFishFarms));
        $this->command->info('🚛 Collectors created: ' . count($createdCollectors));
        $this->command->info('📅 Appointments created: ' . count($appointments));
        $this->command->info('');
        $this->command->info('🔐 Login credentials:');
        $this->command->info('Farmers:');
        foreach ($farmers as $farmer) {
            $this->command->info("  📧 {$farmer['email']} | 🔑 password123");
        }
        $this->command->info('');
        $this->command->info('Collectors:');
        foreach ($collectors as $collector) {
            $this->command->info("  📧 {$collector['email']} | 🔑 password123");
        }
    }
}
