<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CollectorController extends Controller
{
    /**
     * Normalize fish types input from text/array into a clean array for storage.
     */
    private function normalizeJenisIkanDiterima(mixed $value): ?array
    {
        if (is_null($value) || $value === '') {
            return null;
        }

        if (is_array($value)) {
            $items = $value;
        } else {
            $items = explode(',', (string) $value);
        }

        $items = array_values(array_filter(array_map(function ($item) {
            return trim((string) $item);
        }, $items), function ($item) {
            return $item !== '';
        }));

        return count($items) ? $items : null;
    }

    /**
     * Normalize legacy/non-db status values to collectors table enum values.
     */
    private function normalizeStatus(?string $status): string
    {
        if ($status === 'nonaktif') {
            return 'tidak_aktif';
        }

        return in_array($status, ['aktif', 'tidak_aktif'], true) ? $status : 'aktif';
    }

    /**
     * Normalize latitude/longitude input into lokasi_koordinat payload.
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
        $query = Collector::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $this->normalizeStatus($request->status));
        }

        $collectors = $query->latest()->paginate(15);
        $statuses = ['aktif', 'tidak_aktif'];

        return view('admin.collectors.index', compact('collectors', 'statuses'));
    }

    public function create()
    {
        $users = User::role('pengepul')->get();
        return view('admin.collectors.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => 'required|string|max:255|unique:collectors,nama',
            'no_telepon' => 'required|string|max:20',
            'jenis_ikan_diterima' => 'nullable|string',
            'rate_harga_per_kg' => 'required|numeric|min:0',
            'kapasitas_maksimal' => 'nullable|numeric|min:0',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:aktif,tidak_aktif,nonaktif',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $payload = [
            'user_id' => $validated['user_id'],
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_ikan_diterima' => $this->normalizeJenisIkanDiterima($validated['jenis_ikan_diterima'] ?? null),
            'rate_harga_per_kg' => $validated['rate_harga_per_kg'],
            'kapasitas_maksimal' => $validated['kapasitas_maksimal'] ?? null,
            'alamat' => $validated['alamat'],
            'status' => $this->normalizeStatus($validated['status']),
            'deskripsi' => $validated['deskripsi'],
        ];

        $payload['lokasi_koordinat'] = $this->buildLokasiKoordinatPayload(
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        if ($request->hasFile('foto')) {
            $payload['foto'] = $request->file('foto')->store('collectors', 'public');
        }

        Collector::create($payload);

        return redirect()->route('admin.collectors.index')->with('success', 'Pengepul berhasil ditambahkan.');
    }

    public function edit(Collector $collector)
    {
        $users = User::role('pengepul')->get();
        return view('admin.collectors.edit', compact('collector', 'users'));
    }

    public function update(Request $request, Collector $collector)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama' => ['required', 'string', 'max:255', Rule::unique('collectors')->ignore($collector->id)],
            'no_telepon' => 'required|string|max:20',
            'jenis_ikan_diterima' => 'nullable|string',
            'rate_harga_per_kg' => 'required|numeric|min:0',
            'kapasitas_maksimal' => 'nullable|numeric|min:0',
            'alamat' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'status' => 'required|in:aktif,tidak_aktif,nonaktif',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $payload = [
            'user_id' => $validated['user_id'],
            'nama' => $validated['nama'],
            'no_telepon' => $validated['no_telepon'],
            'jenis_ikan_diterima' => $this->normalizeJenisIkanDiterima($validated['jenis_ikan_diterima'] ?? null),
            'rate_harga_per_kg' => $validated['rate_harga_per_kg'],
            'kapasitas_maksimal' => $validated['kapasitas_maksimal'] ?? null,
            'alamat' => $validated['alamat'],
            'status' => $this->normalizeStatus($validated['status']),
            'deskripsi' => $validated['deskripsi'],
        ];

        $payload['lokasi_koordinat'] = $this->buildLokasiKoordinatPayload(
            isset($validated['latitude']) ? (float) $validated['latitude'] : null,
            isset($validated['longitude']) ? (float) $validated['longitude'] : null
        );

        if ($request->hasFile('foto')) {
            if ($collector->foto) {
                Storage::disk('public')->delete($collector->foto);
            }
            $payload['foto'] = $request->file('foto')->store('collectors', 'public');
        }

        $collector->update($payload);

        return redirect()->route('admin.collectors.index')->with('success', 'Pengepul berhasil diperbarui.');
    }

    public function destroy(Collector $collector)
    {
        if ($collector->foto) {
            Storage::disk('public')->delete($collector->foto);
        }

        $collector->delete();
        return redirect()->route('admin.collectors.index')->with('success', 'Pengepul berhasil dihapus.');
    }
}
