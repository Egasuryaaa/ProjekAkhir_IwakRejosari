<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\RoleUpgradeRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RoleUpgradeRequestController extends Controller
{
    /**
     * Mengajukan upgrade role baru.
     * User mengirim data formulir + foto KTP.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            // Validasi: tidak boleh ada pengajuan pending untuk role yang sama
            $existingPending = RoleUpgradeRequest::where('user_id', $user->id)
                ->where('status', RoleUpgradeRequest::STATUS_PENDING)
                ->first();

            if ($existingPending) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda masih memiliki pengajuan yang sedang diproses untuk role ' 
                        . ($existingPending->requested_role_display) . '. Silakan tunggu hingga pengajuan sebelumnya selesai diproses.',
                ], 400);
            }

            $validator = Validator::make($request->all(), [
                'requested_role'    => ['required', 'string', Rule::in(RoleUpgradeRequest::REQUESTABLE_ROLES)],
                'nama_toko'         => [
                    'required', 
                    'string', 
                    'max:255',
                    Rule::when($request->requested_role === 'pengepul', ['unique:collectors,nama'])
                ],
                'alamat'            => 'required|string|max:500',
                'kota'              => 'required|string|max:100',
                'provinsi'          => 'required|string|max:100',
                'no_telepon'        => 'required|string|max:20',
                'nama_lengkap'      => 'required|string|max:255',
                'nik'               => 'nullable|string|max:20',
                'foto_ktp'          => 'required|image|mimes:jpeg,jpg,png|max:5120', // Max 5MB
                'foto_wajah'        => 'required|image|mimes:jpeg,jpg,png|max:5120', // Max 5MB
                'alasan_pengajuan'  => 'nullable|string|max:1000',
            ], [
                'requested_role.required' => 'Role yang diajukan wajib diisi.',
                'requested_role.in'       => 'Role tidak valid. Role yang tersedia: Penjual Biasa, Pengepul, Pemilik Tambak.',
                'nama_toko.unique'        => 'Nama usaha pengepul ini sudah terdaftar. Silakan gunakan nama lain.',
                'alamat.required'         => 'Alamat wajib diisi.',
                'kota.required'           => 'Kota wajib diisi.',
                'provinsi.required'       => 'Provinsi wajib diisi.',
                'no_telepon.required'     => 'Nomor telepon wajib diisi.',
                'nama_lengkap.required'   => 'Nama lengkap wajib diisi.',
                'foto_ktp.required'       => 'Foto KTP wajib diupload.',
                'foto_ktp.image'          => 'File harus berupa gambar (JPEG/PNG).',
                'foto_ktp.max'            => 'Ukuran foto KTP maksimal 5MB.',
                'foto_wajah.required'     => 'Foto Wajah (Selfie) wajib diupload.',
                'foto_wajah.image'        => 'File foto wajah harus berupa gambar.',
                'foto_wajah.max'          => 'Ukuran foto wajah maksimal 5MB.',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $requestedRole = $request->requested_role;

            // Cek apakah user sudah memiliki role tersebut
            if ($user->hasRole($requestedRole)) {
                $roleDisplay = RoleUpgradeRequest::ROLE_DISPLAY_NAMES[$requestedRole] ?? $requestedRole;
                return response()->json([
                    'success' => false,
                    'message' => "Anda sudah memiliki role {$roleDisplay}.",
                ], 400);
            }

            // Upload foto KTP
            $fotoKtpPath = null;
            if ($request->hasFile('foto_ktp')) {
                $file = $request->file('foto_ktp');
                $filename = 'ktp_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $fotoKtpPath = $file->storeAs('role_requests', $filename, 'public');
            }

            // Upload foto Wajah
            $fotoWajahPath = null;
            if ($request->hasFile('foto_wajah')) {
                $fileWajah = $request->file('foto_wajah');
                $filenameWajah = 'wajah_' . $user->id . '_' . time() . '.' . $fileWajah->getClientOriginalExtension();
                $fotoWajahPath = $fileWajah->storeAs('role_requests', $filenameWajah, 'public');
            }

            // Simpan pengajuan
            $upgradeRequest = RoleUpgradeRequest::create([
                'user_id'           => $user->id,
                'requested_role'    => $requestedRole,
                'status'            => RoleUpgradeRequest::STATUS_PENDING,
                'nama_toko'         => $request->nama_toko,
                'alamat'            => $request->alamat,
                'kota'              => $request->kota,
                'provinsi'          => $request->provinsi,
                'no_telepon'        => $request->no_telepon,
                'nama_lengkap'      => $request->nama_lengkap,
                'nik'               => $request->nik,
                'foto_ktp'          => $fotoKtpPath,
                'foto_wajah'        => $fotoWajahPath,
                'alasan_pengajuan'  => $request->alasan_pengajuan,
            ]);

            Log::info('Role upgrade request created', [
                'user_id'        => $user->id,
                'requested_role' => $requestedRole,
                'request_id'     => $upgradeRequest->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan upgrade role berhasil dikirim. Silakan tunggu persetujuan admin.',
                'data'    => [
                    'id'              => $upgradeRequest->id,
                    'requested_role'  => $upgradeRequest->requested_role,
                    'role_display'    => $upgradeRequest->requested_role_display,
                    'status'          => $upgradeRequest->status,
                    'status_display'  => $upgradeRequest->status_display,
                    'created_at'      => $upgradeRequest->created_at->format('d M Y H:i'),
                ],
            ], 201);

        } catch (\Exception $e) {
            Log::error('Error creating role upgrade request: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat pengajuan.',
            ], 500);
        }
    }

    /**
     * Melihat daftar riwayat pengajuan user yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            $requests = RoleUpgradeRequest::where('user_id', $user->id)
                ->latest()
                ->get()
                ->map(function ($req) {
                    return [
                        'id'               => $req->id,
                        'requested_role'   => $req->requested_role,
                        'role_display'     => $req->requested_role_display,
                        'status'           => $req->status,
                        'status_display'   => $req->status_display,
                        'nama_toko'        => $req->nama_toko,
                        'catatan_admin'    => $req->catatan_admin,
                        'created_at'       => $req->created_at->format('d M Y H:i'),
                        'reviewed_at'      => $req->reviewed_at?->format('d M Y H:i'),
                    ];
                });

            return response()->json([
                'success' => true,
                'data'    => $requests,
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching role upgrade requests: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan.',
            ], 500);
        }
    }

    /**
     * Cek apakah user memiliki pengajuan aktif (pending).
     */
    public function activeStatus(Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            $pending = RoleUpgradeRequest::where('user_id', $user->id)
                ->where('status', RoleUpgradeRequest::STATUS_PENDING)
                ->first();

            return response()->json([
                'success'        => true,
                'has_pending'    => $pending !== null,
                'pending_request' => $pending ? [
                    'id'             => $pending->id,
                    'requested_role' => $pending->requested_role,
                    'role_display'   => $pending->requested_role_display,
                    'status'         => $pending->status,
                    'status_display' => $pending->status_display,
                    'created_at'     => $pending->created_at->format('d M Y H:i'),
                ] : null,
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking active role request: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan.',
            ], 500);
        }
    }
}
