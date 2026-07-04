<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Collector;
use App\Models\FishFarm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AppointmentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['pembeli', 'pemilik_tambak', 'pengepul'] as $roleName) {
            Role::findOrCreate($roleName, 'web');
        }
    }

    public function test_pemilik_tambak_can_get_their_collector_appointments(): void
    {
        [$owner, $collector, $appointment] = $this->seedAppointmentDomainData();

        $response = $this->actingAs($owner, 'sanctum')->getJson('/api/appointments/collector');

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $response->assertJsonPath('user_role', 'pemilik_tambak');
        $response->assertJsonPath('data.total', 1);
        $response->assertJsonPath('data.data.0.id', $appointment->id);
    }

    public function test_pemilik_tambak_can_update_appointment_without_legacy_relations(): void
    {
        [$owner, $collector, $appointment] = $this->seedAppointmentDomainData();

        $payload = [
            'tujuan' => 'Update tujuan test',
            'catatan' => 'Update catatan test',
        ];

        $response = $this->actingAs($owner, 'sanctum')
            ->putJson('/api/appointments/' . $appointment->id, $payload);

        $response->assertOk();
        $response->assertJsonPath('success', true);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'tujuan' => 'Update tujuan test',
            'catatan' => 'Update catatan test',
        ]);
    }

    public function test_pengepul_can_respond_and_complete_appointment(): void
    {
        [$owner, $collectorOwnerUser, $appointment] = $this->seedAppointmentDomainData();

        $confirmResponse = $this->actingAs($collectorOwnerUser, 'sanctum')
            ->putJson('/api/appointments/collector/' . $appointment->id . '/respond', [
                'status' => 'dikonfirmasi',
                'catatan' => 'Siap diproses',
            ]);

        $confirmResponse->assertOk();
        $confirmResponse->assertJsonPath('success', true);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'dikonfirmasi',
        ]);

        $completeResponse = $this->actingAs($collectorOwnerUser, 'sanctum')
            ->putJson('/api/appointments/collector/' . $appointment->id . '/complete', [
                'berat_aktual' => 480,
                'kualitas_ikan' => 'Bagus',
                'catatan_selesai' => 'Selesai dipungut',
            ]);

        $completeResponse->assertOk();
        $completeResponse->assertJsonPath('success', true);

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => 'selesai',
        ]);
    }

    /**
     * @return array{0: User, 1: User, 2: Appointment}
     */
    private function seedAppointmentDomainData(): array
    {
        $owner = User::factory()->create();
        $owner->assignRole(['pembeli', 'pemilik_tambak']);

        $collectorOwnerUser = User::factory()->create();
        $collectorOwnerUser->assignRole(['pembeli', 'pengepul']);

        $fishFarm = FishFarm::create([
            'user_id' => $owner->id,
            'nama' => 'Tambak Test',
            'banyak_bibit' => 5000,
            'lokasi_koordinat' => ['lat' => -7.25, 'lng' => 112.75],
            'alamat' => 'Alamat Tambak Test',
            'jenis_ikan' => 'Lele',
            'luas_tambak' => 1200,
            'no_telepon' => '081234567890',
            'status' => 'aktif',
        ]);

        $collector = Collector::create([
            'user_id' => $collectorOwnerUser->id,
            'nama' => 'Pengepul Test',
            'deskripsi' => 'Deskripsi pengepul test',
            'lokasi_koordinat' => ['lat' => -7.24, 'lng' => 112.74],
            'rate_harga_per_kg' => 25000,
            'no_telepon' => '081298765432',
            'alamat' => 'Alamat Pengepul Test',
            'status' => 'aktif',
            'kapasitas_maksimal' => 1000,
            'jenis_ikan_diterima' => ['Lele', 'Nila'],
            'jam_operasional_mulai' => '06:00',
            'jam_operasional_selesai' => '18:00',
        ]);

        $appointment = Appointment::create([
            'user_id' => $owner->id,
            'fish_farm_id' => $fishFarm->id,
            'collector_id' => $collector->id,
            'tanggal_janji' => now()->addDay()->format('Y-m-d H:i:s'),
            'waktu_janji' => '08:00-10:00',
            'estimated_weight' => 500,
            'price_per_kg' => 25000,
            'catatan' => 'Catatan test',
            'tujuan' => 'Tujuan test',
            'pesan_pemilik' => 'Pesan test',
            'status' => 'menunggu',
            'appointment_type' => 'pengepulan_ikan',
        ]);

        return [$owner, $collectorOwnerUser, $appointment];
    }
}
