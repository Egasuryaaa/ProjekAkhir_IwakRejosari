<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\FishFarm;
use App\Models\Collector;
use App\Models\User;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['pemilikTambak', 'fishFarm', 'collector']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('tujuan', 'like', "%{$search}%")
                  ->orWhereHas('pemilikTambak', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('fishFarm', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('appointment_type', $request->type);
        }

        $appointments = $query->latest()->paginate(15);
        $statuses = Appointment::$statuses ?? ['pending', 'confirmed', 'completed', 'cancelled'];
        $types = ['penjualan_produk' => 'Penjualan Produk', 'pengepulan_ikan' => 'Pengepulan Ikan'];

        return view('admin.appointments.index', compact('appointments', 'statuses', 'types'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['pemilikTambak', 'fishFarm', 'collector', 'pengepul']);
        return view('admin.appointments.show', compact('appointment'));
    }



    public function edit(Appointment $appointment)
    {
        $pemilikTambaks = User::role('pemilik_tambak')->get();
        $fishFarms = FishFarm::all();
        $collectors = Collector::all();
        $statuses = Appointment::$statuses ?? ['pending', 'confirmed', 'completed', 'cancelled'];
        $types = ['penjualan_produk' => 'Penjualan Produk', 'pengepulan_ikan' => 'Pengepulan Ikan'];

        return view('admin.appointments.edit', compact('appointment', 'pemilikTambaks', 'fishFarms', 'collectors', 'statuses', 'types'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'fish_farm_id' => 'required|exists:fish_farms,id',
            'collector_id' => 'required|exists:collectors,id',
            'tanggal_janji' => 'required|date',
            'waktu_janji' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'catatan' => 'nullable|string',
            'status' => 'required|string',
            'appointment_type' => 'required|in:penjualan_produk,pengepulan_ikan',
            'estimasi_berat' => 'nullable|numeric',
            'harga_per_kg' => 'nullable|numeric',
        ]);

        $appointment->update($validated);

        return redirect()->route('admin.appointments.index')->with('success', 'Janji penjemputan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        $appointment->update(['status' => $validated['status']]);

        return back()->with('success', 'Status janji penjemputan berhasil diperbarui.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('admin.appointments.index')->with('success', 'Janji penjemputan berhasil dihapus.');
    }
}
