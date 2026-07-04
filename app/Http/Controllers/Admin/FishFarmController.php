<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FishFarm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FishFarmController extends Controller
{
    /**
     * Normalize legacy/non-db status values to fish_farms table enum values.
     */
    private function normalizeStatus(?string $status): string
    {
        if (in_array($status, ['nonaktif', 'maintenance'], true)) {
            return 'tidak_aktif';
        }

        return in_array($status, ['aktif', 'tidak_aktif'], true) ? $status : 'aktif';
    }

    /**
     * Normalize latitude/longitude into lokasi_koordinat JSON payload.
     */
    private function buildLokasiKoordinatPayload(?float $lat, ?float $lng): ?array
    {
        if ($lat === null || $lng === null) {
            return null;
        }

        return [
            'lat' => $lat,
            'lng' => $lng,
        ];
    }

    public function index(Request $request)
    {
        $query = FishFarm::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('jenis_ikan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $this->normalizeStatus($request->status));
        }

        $fishFarms = $query->latest()->paginate(15);
        $statuses = ['aktif', 'tidak_aktif'];

        return view('admin.fish-farms.index', compact('fishFarms', 'statuses'));
    }

    public function create()
    {
        $users = User::role('pemilik_tambak')->get();
        return view('admin.fish-farms.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'jenis_ikan' => 'required|string|max:255',
            'banyak_bibit' => 'required|integer|min:1',
            'luas_tambak' => 'required|numeric|min:0.01',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:aktif,tidak_aktif,nonaktif,maintenance',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $payload = [
            'user_id' => $validated['user_id'],
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_ikan' => $validated['jenis_ikan'],
            'banyak_bibit' => $validated['banyak_bibit'],
            'luas_tambak' => $validated['luas_tambak'],
            'alamat' => $validated['alamat'],
            'status' => $this->normalizeStatus($validated['status']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        $payload['lokasi_koordinat'] = $this->buildLokasiKoordinatPayload(
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        if ($request->hasFile('foto')) {
            $payload['foto'] = $request->file('foto')->store('fish-farms', 'public');
        }

        FishFarm::create($payload);

        return redirect()->route('admin.fish-farms.index')->with('success', 'Tambak ikan berhasil ditambahkan.');
    }

    public function edit(FishFarm $fishFarm)
    {
        $users = User::role('pemilik_tambak')->get();
        return view('admin.fish-farms.edit', compact('fishFarm', 'users'));
    }

    public function update(Request $request, FishFarm $fishFarm)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'jenis_ikan' => 'required|string|max:255',
            'banyak_bibit' => 'required|integer|min:1',
            'luas_tambak' => 'required|numeric|min:0.01',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:aktif,tidak_aktif,nonaktif,maintenance',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $payload = [
            'user_id' => $validated['user_id'],
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_ikan' => $validated['jenis_ikan'],
            'banyak_bibit' => $validated['banyak_bibit'],
            'luas_tambak' => $validated['luas_tambak'],
            'alamat' => $validated['alamat'],
            'status' => $this->normalizeStatus($validated['status']),
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        $payload['lokasi_koordinat'] = $this->buildLokasiKoordinatPayload(
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        if ($request->hasFile('foto')) {
            if ($fishFarm->foto) {
                Storage::disk('public')->delete($fishFarm->foto);
            }
            $payload['foto'] = $request->file('foto')->store('fish-farms', 'public');
        }

        $fishFarm->update($payload);

        return redirect()->route('admin.fish-farms.index')->with('success', 'Tambak ikan berhasil diperbarui.');
    }

    public function destroy(FishFarm $fishFarm)
    {
        if ($fishFarm->foto) {
            Storage::disk('public')->delete($fishFarm->foto);
        }

        $fishFarm->delete();
        return redirect()->route('admin.fish-farms.index')->with('success', 'Tambak ikan berhasil dihapus.');
    }
}
