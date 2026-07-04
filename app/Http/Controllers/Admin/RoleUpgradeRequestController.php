<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoleUpgradeRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class RoleUpgradeRequestController extends Controller
{
    private const PAGINATION_SIZE = 15;

    /**
     * Daftar semua pengajuan upgrade role.
     */
    public function index(Request $request): View
    {
        $query = RoleUpgradeRequest::with('user', 'reviewer')->latest();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('requested_role', $request->role);
        }

        // Pencarian berdasarkan nama user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $requests = $query->paginate(self::PAGINATION_SIZE)->withQueryString();

        // Hitung statistik
        $stats = [
            'pending'  => RoleUpgradeRequest::pending()->count(),
            'approved' => RoleUpgradeRequest::approved()->count(),
            'rejected' => RoleUpgradeRequest::rejected()->count(),
            'total'    => RoleUpgradeRequest::count(),
        ];

        return view('admin.role-requests.index', compact('requests', 'stats'));
    }

    /**
     * Detail pengajuan upgrade role.
     */
    public function show(RoleUpgradeRequest $roleRequest): View
    {
        $roleRequest->load('user', 'reviewer');

        return view('admin.role-requests.show', compact('roleRequest'));
    }

    /**
     * Menyetujui pengajuan upgrade role.
     */
    public function approve(Request $request, RoleUpgradeRequest $roleRequest): RedirectResponse
    {
        if (!$roleRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $catatan = $request->input('catatan_admin', 'Pengajuan disetujui oleh admin.');

        // Update status pengajuan
        $roleRequest->update([
            'status'       => RoleUpgradeRequest::STATUS_APPROVED,
            'catatan_admin' => $catatan,
            'reviewed_by'  => Auth::id(),
            'reviewed_at'  => now(),
        ]);

        // Berikan role ke user
        $user = $roleRequest->user;
        if (!$user->hasRole($roleRequest->requested_role)) {
            $user->assignRole($roleRequest->requested_role);

            // Update informasi toko jika ada
            $updateData = [];
            if ($roleRequest->nama_toko) {
                $updateData['nama_toko'] = $roleRequest->nama_toko;
            }
            if ($roleRequest->alamat) {
                $updateData['alamat'] = $roleRequest->alamat;
            }
            if ($roleRequest->kota) {
                $updateData['kota'] = $roleRequest->kota;
            }
            if ($roleRequest->provinsi) {
                $updateData['provinsi'] = $roleRequest->provinsi;
            }
            if ($roleRequest->no_telepon) {
                $updateData['phone'] = $roleRequest->no_telepon;
            }

            if (!empty($updateData)) {
                $user->update($updateData);
            }
        }

        $roleDisplay = RoleUpgradeRequest::ROLE_DISPLAY_NAMES[$roleRequest->requested_role] ?? $roleRequest->requested_role;

        Log::info('Role upgrade request approved', [
            'request_id'     => $roleRequest->id,
            'user_id'        => $user->id,
            'requested_role' => $roleRequest->requested_role,
            'approved_by'    => Auth::id(),
        ]);

        return redirect()
            ->route('admin.role-requests.index')
            ->with('success', "Pengajuan role {$roleDisplay} untuk {$user->name} berhasil disetujui.");
    }

    /**
     * Menolak pengajuan upgrade role.
     */
    public function reject(Request $request, RoleUpgradeRequest $roleRequest): RedirectResponse
    {
        if (!$roleRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar user mengetahui alasannya.',
        ]);

        $roleRequest->update([
            'status'       => RoleUpgradeRequest::STATUS_REJECTED,
            'catatan_admin' => $request->catatan_admin,
            'reviewed_by'  => Auth::id(),
            'reviewed_at'  => now(),
        ]);

        $roleDisplay = RoleUpgradeRequest::ROLE_DISPLAY_NAMES[$roleRequest->requested_role] ?? $roleRequest->requested_role;

        Log::info('Role upgrade request rejected', [
            'request_id'     => $roleRequest->id,
            'user_id'        => $roleRequest->user_id,
            'requested_role' => $roleRequest->requested_role,
            'rejected_by'    => Auth::id(),
        ]);

        return redirect()
            ->route('admin.role-requests.index')
            ->with('success', "Pengajuan role {$roleDisplay} untuk {$roleRequest->user->name} telah ditolak.");
    }
}
