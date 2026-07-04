<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\Appointment;
use Carbon\Carbon;
use App\Services\WhatsAppService;

class AppointmentController extends Controller
{
    /**
    * Mendapatkan daftar janji penjemputan untuk pengguna yang login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        // Use new field names based on user role
        $query = Appointment::with(['pemilikTambak', 'fishFarm', 'collector.user']);

        if ($user->isPemilikTambak()) {
            // Pemilik tambak sees appointments they created
            $query->where('user_id', $user->id);
        } elseif ($user->isPengepul()) {
            // Pengepul sees appointments directed to their collectors
            $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');
            $query->whereIn('collector_id', $collectorIds);
        }

        // Filter berdasarkan status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal (akan datang atau sudah lewat)
        if ($request->has('upcoming') && $request->boolean('upcoming')) {
            $query->where('tanggal_janji', '>=', Carbon::now())
                  ->whereIn('status', ['menunggu', 'dikonfirmasi']);
        } elseif ($request->has('past') && $request->boolean('past')) {
            $query->where(function($q) {
                $q->where('tanggal_janji', '<', Carbon::now())
                  ->orWhereIn('status', ['selesai', 'dibatalkan']);
            });
        }

        // Pengurutan
        $sortBy = $request->sort_by ?? 'created_at';
        $sortDir = $request->sort_dir ?? 'desc'; // Changed to desc for newer first

        $query->orderBy($sortBy, $sortDir);

        // Paginasi
        $perPage = $request->per_page ?? 10;
        $appointments = $query->paginate($perPage);

        // Format untuk tampilan
        $appointments->getCollection()->transform(function ($item) {
            if ($item->tanggal_janji) {
                $item->formatted_date = Carbon::parse($item->tanggal_janji)->format('d M Y');
                $item->formatted_time = Carbon::parse($item->tanggal_janji)->format('H:i');
            }
            $item->status_text = Appointment::$statuses[$item->status] ?? $item->status;

            // Clean the data by removing unused fields
            return (object) $this->cleanAppointmentData($item);
        });

        return response()->json([
            'success' => true,
            'data' => $appointments,
            'user_role' => $user->isPemilikTambak() ? 'pemilik_tambak' : ($user->isPengepul() ? 'pengepul' : 'other')
        ]);
    }

    /**
     * DEPRECATED: Legacy store method
     * Use createCollectorAppointment instead
     */
    public function store(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'This endpoint is deprecated. Use /api/appointments/collector instead.'
        ], 410);
    }

    /**
    * Menampilkan detail janji penjemputan.
     *
     * @param  \App\Models\Appointment  $appointment
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function show(Appointment $appointment, Request $request): JsonResponse
    {
        $user = $request->user();

        // Check authorization using new field structure
        $isAuthorized = false;

        if ($user->isPemilikTambak() && $appointment->user_id === $user->id) {
            $isAuthorized = true;
        } elseif ($user->isPengepul()) {
            $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');
            if ($collectorIds->contains($appointment->collector_id)) {
                $isAuthorized = true;
            }
        }

        if (!$isAuthorized) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $appointment->load(['pemilikTambak', 'fishFarm', 'collector.user', 'messages']);

        // Prepare clean response data with formatted values
        $responseData = $this->cleanAppointmentData($appointment);
        if ($appointment->tanggal_janji) {
            $responseData['formatted_date'] = Carbon::parse($appointment->tanggal_janji)->format('d M Y');
            $responseData['formatted_time'] = Carbon::parse($appointment->tanggal_janji)->format('H:i');
        }
        $responseData['status_text'] = Appointment::$statuses[$appointment->status] ?? $appointment->status;

        return response()->json([
            'success' => true,
            'data' => $responseData
        ]);
    }

    /**
    * Memperbarui janji penjemputan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $user = $request->user();

        // Only appointment creator (pemilik tambak) can update appointment
        if ($appointment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Periksa apakah janji penjemputan masih bisa diubah
        if (in_array($appointment->status, ['selesai', 'dibatalkan'])) {
            return response()->json([
                'success' => false,
                'message' => 'Janji penjemputan tidak dapat diubah'
            ], 400);
        }

        $validator = Validator::make($request->all(), [
            'tanggal_janji' => 'sometimes|date|after:now',
            'tujuan' => 'nullable|string|max:255',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        // Jika ada perubahan tanggal, reset status agar menunggu konfirmasi ulang.
        if ($request->has('tanggal_janji')) {
            $appointment->status = 'menunggu';
        }

        // Update data janji penjemputan
        $appointment->fill($request->only(['tanggal_janji', 'tujuan', 'catatan']));
        $appointment->save();

        // Buat notifikasi untuk user pengepul jika tersedia.
        $collectorUser = optional($appointment->collector)->user;
        if ($collectorUser) {
            $collectorUser->notifications()->create([
                'judul' => 'Janji Penjemputan Diperbarui',
                'isi' => "{$user->name} telah memperbarui janji penjemputan.",
                'type' => 'janji_temu',
                'janji_temu_id' => $appointment->id,
                'tautan' => '/janji-temu/' . $appointment->id,
            ]);
        }

        $appointment->load(['pemilikTambak', 'fishFarm', 'collector.user']);

        // Prepare response data with formatted values
        $responseData = $appointment->toArray();
        if ($appointment->tanggal_janji) {
            $responseData['formatted_date'] = Carbon::parse($appointment->tanggal_janji)->format('d M Y');
            $responseData['formatted_time'] = Carbon::parse($appointment->tanggal_janji)->format('H:i');
        }
        $responseData['status_text'] = Appointment::$statuses[$appointment->status] ?? $appointment->status;

        return response()->json([
            'success' => true,
            'message' => 'Janji penjemputan berhasil diperbarui',
            'data' => $responseData
        ]);
    }

    /**
    * Menghapus janji penjemputan.
     *
     * @param  \App\Models\Appointment  $appointment
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Appointment $appointment, Request $request): JsonResponse
    {
        $user = $request->user();

        // Only appointment creator (pemilik tambak) can delete appointment
        if ($appointment->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Periksa apakah janji penjemputan masih bisa dihapus (hanya yang masih menunggu)
        if ($appointment->status !== 'menunggu') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya janji penjemputan dengan status menunggu yang dapat dihapus'
            ], 400);
        }

        // Ambil user pengepul untuk notifikasi
        $collectorUser = optional($appointment->collector)->user;

        // Hapus janji penjemputan
        $appointment->delete();

        // Buat notifikasi untuk pengepul
        if ($collectorUser) {
            $collectorUser->notifications()->create([
                'judul' => 'Janji Penjemputan Dibatalkan',
                'isi' => "{$user->name} telah membatalkan janji penjemputan.",
                'type' => 'janji_temu',
                'tautan' => '/janji-temu',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Janji penjemputan berhasil dihapus'
        ]);
    }

    /**
    * Memperbarui status janji penjemputan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Appointment  $appointment
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, Appointment $appointment): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,dikonfirmasi,selesai,dibatalkan'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $newStatus = $request->status;

        // Validasi otorisasi berdasarkan role baru
        $isPemilikTambak = $user->isPemilikTambak() && $appointment->user_id === $user->id;
        $isPengepul = $user->isPengepul() && \App\Models\Collector::where('user_id', $user->id)
                                                  ->where('id', $appointment->collector_id)
                                                  ->exists();

        if ($isPemilikTambak) {
            // Pemilik tambak dapat mengubah status menjadi: dibatalkan
            if (!in_array($newStatus, ['dibatalkan'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pemilik tambak hanya dapat membatalkan appointment'
                ], 400);
            }
        } elseif ($isPengepul) {
            // Pengepul dapat mengubah status menjadi: dikonfirmasi, selesai, dibatalkan
                        if (!in_array($newStatus, ['selesai', 'dibatalkan'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengepul hanya dapat mengubah status menjadi selesai atau dibatalkan (dikonfirmasi hanya via pembayaran DP)'
                ], 400);
            }

            // Pengepul hanya dapat menyelesaikan janji penjemputan yang sudah dikonfirmasi
            if ($newStatus === 'selesai' && $appointment->status !== 'dikonfirmasi') {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya janji penjemputan yang sudah dikonfirmasi yang dapat diselesaikan'
                ], 400);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Update status
        $oldStatus = $appointment->status;
        $appointment->status = $newStatus;
        $appointment->save();

        return response()->json([
            'success' => true,
            'message' => 'Status janji penjemputan berhasil diperbarui',
            'data' => [
                'appointment' => $appointment,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'status_text' => Appointment::$statuses[$newStatus] ?? $newStatus
            ]
        ]);
    }

    /**
    * Mendapatkan daftar janji penjemputan untuk pengepul.
     */
    public function collectorAppointments(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user->isPengepul()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');
        $query = Appointment::with(['pemilikTambak', 'collector'])
                           ->whereIn('collector_id', $collectorIds);

        // Filter berdasarkan status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal (akan datang atau sudah lewat)
        if ($request->has('upcoming') && $request->boolean('upcoming')) {
            $query->where('tanggal_janji', '>=', Carbon::now())
                  ->whereIn('status', ['menunggu', 'dikonfirmasi']);
        } elseif ($request->has('past') && $request->boolean('past')) {
            $query->where(function($q) {
                $q->where('tanggal_janji', '<', Carbon::now())
                  ->orWhereIn('status', ['selesai', 'dibatalkan']);
            });
        }

        // Filter berdasarkan rentang tanggal
        if ($request->has('start_date') && $request->has('end_date')) {
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();

            $query->whereBetween('tanggal_janji', [$startDate, $endDate]);
        }

        // Pengurutan
        $sortBy = $request->sort_by ?? 'created_at';
        $sortDir = $request->sort_dir ?? 'desc';

        $query->orderBy($sortBy, $sortDir);

        // Paginasi
        $perPage = $request->per_page ?? 10;
        $appointments = $query->paginate($perPage);

        // Format untuk tampilan
        $appointments->getCollection()->transform(function ($item) {
            if ($item->tanggal_janji) {
                $item->formatted_date = Carbon::parse($item->tanggal_janji)->format('d M Y');
                $item->formatted_time = Carbon::parse($item->tanggal_janji)->format('H:i');
            }
            $item->status_text = Appointment::$statuses[$item->status] ?? $item->status;
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $appointments
        ]);
    }

    /**
     * Backward-compatible alias untuk endpoint lama.
     */
    public function sellerAppointments(Request $request): JsonResponse
    {
        return $this->collectorAppointments($request);
    }

    /**
     * Create appointment request to collector
     */
    public function createCollectorAppointment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'fish_farm_id' => 'required|exists:fish_farms,id',
            'collector_id' => 'required|exists:collectors,id',
            'tanggal_janji' => 'required|date|after:today',
            'waktu_janji' => 'nullable|string',
            'perkiraan_berat' => 'required|numeric|min:1', // Keep this for validation (maps to estimated_weight)
            'pesan_pemilik' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();

            if ($user->is_suspended) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hak transaksi Anda sedang ditangguhkan. Silakan hubungi Customer Service.'
                ], 403);
            }

            // Validate user is pemilik tambak
            if (!$user->isPemilikTambak()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only fish farm owners (pemilik tambak) can create appointments with collectors'
                ], 403);
            }

            // Check if fish farm belongs to user
            $fishFarm = \App\Models\FishFarm::where('id', $request->fish_farm_id)
                ->where('user_id', $user->id)
                ->first();

            if (!$fishFarm) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fish farm not found or unauthorized'
                ], 404);
            }

            // Get collector and validate it belongs to a pengepul user
            $collector = \App\Models\Collector::with('user')->findOrFail($request->collector_id);

            if (!$collector->user || !$collector->user->isPengepul()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected collector is not associated with a valid pengepul user'
                ], 400);
            }

            if ($collector->user_id === $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak dapat membuat janji temu dengan usaha pengepul milik Anda sendiri.'
                ], 400);
            }

            // Prevent double booking: Check if this fish farm already has an active appointment
            $activeAppointment = \App\Models\Appointment::where('fish_farm_id', $request->fish_farm_id)
                ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                ->first();

            if ($activeAppointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tambak ini masih memiliki janji temu yang sedang berjalan (Menunggu/Dikonfirmasi). Selesaikan atau batalkan janji sebelumnya terlebih dahulu.'
                ], 400);
            }

            $appointmentData = [
                'user_id' => $user->id, // Use user_id for pemilik tambak
                'fish_farm_id' => $request->fish_farm_id,
                'collector_id' => $request->collector_id,
                'tanggal_janji' => $request->tanggal_janji,
                'waktu_janji' => $request->waktu_janji,
                                'estimated_weight' => $request->perkiraan_berat, // Map to correct field
                'price_per_kg' => \DB::table('collector_pricings')
                                    ->where('collector_id', $collector->id)
                                    ->where('jenis_ikan', 'like', '%' . $fishFarm->jenis_ikan . '%')
                                    ->value('harga_per_kg') ?? ($collector->rate_harga_per_kg ?? 0), // Specific pricing or fallback
                'pesan_pemilik' => $request->pesan_pemilik,
                'catatan' => $request->catatan ?? $request->pesan_pemilik,
                'tujuan' => $request->tujuan ?? 'Pengepulan Ikan',
                'status' => 'menunggu', // Use correct enum value
                'appointment_type' => 'pengepulan_ikan' // Use correct field and enum value
            ];

            Log::info('Creating appointment with data:', $appointmentData);

            $appointment = Appointment::create($appointmentData);

            // Load relationships for response
            $appointment->load(['fishFarm', 'collector.user', 'pemilikTambak']);

            // Send WhatsApp notification to collector
            try {
                $whatsAppService = new WhatsAppService();
                $notificationResult = $whatsAppService->sendFishFarmAppointmentSummary($appointment);

                Log::info('WhatsApp notification sent for appointment', [
                    'appointment_id' => $appointment->id,
                    'result' => $notificationResult
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send WhatsApp notification for appointment', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);
                // Don't fail the appointment creation if WhatsApp fails
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment request sent successfully to collector',
                'data' => [
                    'appointment' => $this->cleanAppointmentData($appointment),
                    'fish_farm' => $appointment->fishFarm,
                    'collector' => $appointment->collector,
                    'collector_user' => $appointment->collector->user,
                    'pemilik_tambak' => $appointment->pemilikTambak
                ]
            ], 201);

        } catch (\Exception $e) {
            Log::error('Appointment creation error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create appointment',
                'error' => $e->getMessage(),
                'debug' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }

    /**
     * Get appointments based on user role (pemilik_tambak or pengepul)
     */
    public function getCollectorAppointments(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $roleContext = strtolower((string) $request->query('role_context', ''));
            $canAsFarmer = $user->isPemilikTambak();
            $canAsCollector = $user->isPengepul();

            // Allow clients to force context for multi-role users.
            if (in_array($roleContext, ['collector', 'pengepul'], true)) {
                if (!$canAsCollector) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Only pengepul can access collector appointments in collector context'
                    ], 403);
                }
                $effectiveRole = 'pengepul';
            } elseif (in_array($roleContext, ['farmer', 'pemilik_tambak'], true)) {
                if (!$canAsFarmer) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Only pemilik tambak can access collector appointments in farmer context'
                    ], 403);
                }
                $effectiveRole = 'pemilik_tambak';
            } else {
                // Default behavior for this endpoint: prioritize collector context.
                if ($canAsCollector) {
                    $effectiveRole = 'pengepul';
                } elseif ($canAsFarmer) {
                    $effectiveRole = 'pemilik_tambak';
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Only pemilik tambak and pengepul can access collector appointments'
                    ], 403);
                }
            }

            if ($effectiveRole === 'pemilik_tambak') {
                // Pemilik tambak melihat appointments yang mereka buat
                $query = Appointment::with([
                    'fishFarm:id,nama,alamat,luas_tambak,jenis_ikan,foto,user_id',
                    'fishFarm.user:id,name,phone,email',
                    'collector.user'
                ])
                    ->where('user_id', $user->id)
                    ->where(function ($q) {
                        $q->where('appointment_type', 'pengepulan_ikan')
                          ->orWhereNull('appointment_type');
                    });
            } else {
                // Pengepul melihat appointments yang ditujukan untuk mereka
                $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');

                // If user has no collector businesses, return empty result instead of error
                if ($collectorIds->isEmpty()) {
                    return response()->json([
                        'success' => true,
                        'data' => [
                            'data' => [],
                            'current_page' => 1,
                            'last_page' => 1,
                            'per_page' => 15,
                            'total' => 0
                        ],
                        'user_role' => 'pengepul',
                        'message' => 'No collector businesses found. Please register a collector business first.'
                    ]);
                }

                $query = Appointment::with([
                    'fishFarm:id,nama,alamat,luas_tambak,jenis_ikan,foto,user_id',
                    'fishFarm.user:id,name,phone,email',
                    'collector.user',
                    'pemilikTambak:id,name,phone,email'
                ])
                    ->whereIn('collector_id', $collectorIds)
                    ->where(function ($q) {
                        $q->where('appointment_type', 'pengepulan_ikan')
                          ->orWhereNull('appointment_type');
                    });
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('date_from')) {
                $query->whereDate('tanggal_janji', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('tanggal_janji', '<=', $request->date_to);
            }

            $appointments = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            // Clean appointment data in pagination results
            $appointments->getCollection()->transform(function ($appointment) {
                $cleanData = $this->cleanAppointmentData($appointment);
                if ($appointment->tanggal_janji) {
                    $cleanData['formatted_date'] = Carbon::parse($appointment->tanggal_janji)->format('d M Y');
                    $cleanData['formatted_time'] = Carbon::parse($appointment->tanggal_janji)->format('H:i');
                }
                $cleanData['status_text'] = Appointment::$statuses[$appointment->status] ?? $appointment->status;
                return (object) $cleanData;
            });

            return response()->json([
                'success' => true,
                'data' => $appointments,
                'user_role' => $effectiveRole
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve appointments',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel collector appointment
     */
    public function cancelCollectorAppointment($id, Request $request): JsonResponse
    {
        try {
            $user = $request->user();

            $appointment = Appointment::where('id', $id)
                ->where('user_id', $user->id)
                ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                ->first();

            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found or cannot be cancelled'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'alasan_pembatalan' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

                                    if ($appointment->status === 'dikonfirmasi' && $appointment->dp_status === 'paid') {
                $pemilikTambak = $user;
                $pengepulUser = $appointment->collector->user ?? null;
                
                // Deduct from Petani
                if ($pemilikTambak->saldo >= $appointment->dp_amount) {
                    $pemilikTambak->saldo -= $appointment->dp_amount;
                    $pemilikTambak->save();
                    
                    // Add to Pengepul
                    if ($pengepulUser) {
                        $pengepulUser->saldo += $appointment->dp_amount;
                        $pengepulUser->save();
                    }
                    
                    $appointment->dp_status = 'refunded';
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Saldo Anda tidak mencukupi untuk mengembalikan DP kepada Pengepul.'
                    ], 400);
                }
            }

            $isMendadak = false;
            $appointmentDateTimeStr = $appointment->tanggal_janji . ' ' . ($appointment->waktu_janji ?? '00:00:00');
            try {
                $appointmentDate = \Carbon\Carbon::parse($appointmentDateTimeStr);
                $hoursLeft = now()->diffInHours($appointmentDate, false);
                
                if ($hoursLeft < 5 && now()->isBefore($appointmentDate)) {
                    $isMendadak = true;
                }
            } catch (\Exception $e) {
                // ignore parsing error
            }

            if ($isMendadak) {
                $user->increment('sudden_cancellation_count');
                $count = $user->sudden_cancellation_count;
                
                if ($count == 1) {
                    $request->merge(['warning_message' => 'Peringatan: Anda membatalkan janji secara mendadak (kurang dari 5 jam).']);
                } elseif ($count == 2) {
                    $request->merge(['warning_message' => 'Peringatan Keras: Anda telah membatalkan janji secara mendadak 2 kali. Pembatalan berikutnya akan mengakibatkan hak transaksi Anda ditangguhkan sementara.']);
                } elseif ($count >= 3) {
                    $user->is_suspended = true;
                    $user->save();
                    $request->merge(['warning_message' => 'Hak transaksi Anda telah ditangguhkan sementara karena membatalkan janji secara mendadak sebanyak 3 kali. Silakan hubungi Admin.']);
                }
            }

            $oldStatus = $appointment->status;

            $appointment->update([
                'status' => 'dibatalkan',
                'catatan' => $request->alasan_pembatalan
            ]);

            // Load relationships for response and WhatsApp notification
            $appointment->load(['fishFarm', 'collector.user', 'pemilikTambak']);

            // Send WhatsApp notification about cancellation
            try {
                $whatsAppService = new \App\Services\WhatsAppService();
                $notificationResult = $whatsAppService->sendAppointmentStatusUpdate($appointment, $oldStatus, 'dibatalkan');

                Log::info('WhatsApp cancellation notification sent', [
                    'appointment_id' => $appointment->id,
                    'result' => $notificationResult
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send WhatsApp cancellation notification', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);
            }

            $responseData = [
                'success' => true,
                'message' => 'Appointment cancelled successfully',
                'data' => $appointment
            ];

            if ($request->has('warning_message')) {
                $responseData['warning'] = $request->warning_message;
            }
            return response()->json($responseData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel appointment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Pengepul responds to appointment (accept/reject)
     */
    public function respondToAppointment($id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:dikonfirmasi,dibatalkan',
            'catatan' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();

            // Validate user is pengepul
            if (!$user->isPengepul()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pengepul can respond to appointments'
                ], 403);
            }

            // Get user's collector IDs
            $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');

            // First check if appointment exists at all
            $appointmentExists = Appointment::where('id', $id)->first();
            if (!$appointmentExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found'
                ], 404);
            }

            // Check if appointment belongs to user's collectors
            if (!$collectorIds->contains($appointmentExists->collector_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This appointment does not belong to your collectors'
                ], 403);
            }

            // Check if appointment status is correct for the action
            if ($request->status === 'dikonfirmasi') {
                return response()->json([
                    'success' => false,
                    'message' => "Penerimaan janji temu (dikonfirmasi) tidak dapat dilakukan secara manual. Anda wajib membayar DP terlebih dahulu melalui sistem."
                ], 422);
            }

                        if ($request->status === 'dibatalkan') {
                if (!in_array($appointmentExists->status, ['menunggu', 'dikonfirmasi'])) {
                    return response()->json([
                        'success' => false,
                        'message' => "Cannot cancel appointment with status '{$appointmentExists->status}', can only cancel 'menunggu' or 'dikonfirmasi' appointments"
                    ], 422);
                }

                $isMendadak = false;
                $appointmentDateTimeStr = $appointmentExists->tanggal_janji . ' ' . ($appointmentExists->waktu_janji ?? '00:00:00');
                try {
                    $appointmentDate = \Carbon\Carbon::parse($appointmentDateTimeStr);
                    $hoursLeft = now()->diffInHours($appointmentDate, false);
                    
                    if ($hoursLeft < 5 && now()->isBefore($appointmentDate)) {
                        $isMendadak = true;
                    }
                } catch (\Exception $e) {
                    // ignore parsing error
                }

                // If appointment is already dikonfirmasi (meaning DP paid)
                if ($appointmentExists->status === 'dikonfirmasi') {
                    if ($isMendadak) {
                        // Mendadak (< 5 hours): DP hangus untuk pengepul (masuk ke petani)
                        $appointmentExists->dp_status = 'forfeited'; // Tetap masuk ke pendapatan petani
                    } else {
                        // Tidak mendadak (>= 5 hours): DP dikembalikan ke pengepul
                        // Deduct from Petani and refund to Pengepul
                        $pemilikTambak = $appointmentExists->pemilikTambak;
                        $pengepulUser = $user;
                        
                        if ($pemilikTambak && $pemilikTambak->saldo >= $appointmentExists->dp_amount) {
                            $pemilikTambak->saldo -= $appointmentExists->dp_amount;
                            $pemilikTambak->save();
                            
                            $pengepulUser->saldo += $appointmentExists->dp_amount;
                            $pengepulUser->save();
                            
                            $appointmentExists->dp_status = 'refunded';
                        } else {
                            // If Petani doesn't have enough saldo, we can't properly refund right now
                            // but we still mark it as refunded, or we can block the cancellation.
                            // Let's block it to ensure fairness.
                            return response()->json([
                                'success' => false,
                                'message' => 'Gagal membatalkan. Saldo Petani tidak cukup untuk mengembalikan DP Anda. Silakan hubungi admin.'
                            ], 400);
                        }
                    }
                    $appointmentExists->save();
                }

                if ($isMendadak) {
                    $collectorModel = \App\Models\Collector::find($appointmentExists->collector_id);
                    if ($collectorModel) {
                        $collectorModel->increment('sudden_cancellation_count');
                        $count = $collectorModel->sudden_cancellation_count;
                        
                        if ($count == 1) {
                            $request->merge(['warning_message' => 'Peringatan: Anda membatalkan janji secara mendadak (kurang dari 5 jam).']);
                        } elseif ($count == 2) {
                            $request->merge(['warning_message' => 'Peringatan Keras: Anda telah membatalkan janji secara mendadak 2 kali. Pembatalan berikutnya akan mengakibatkan hak transaksi Anda ditangguhkan sementara.']);
                        } elseif ($count >= 3) {
                            $userToBan = $collectorModel->user;
                            if ($userToBan) {
                                $userToBan->is_suspended = true;
                                $userToBan->save();
                            }
                            $request->merge(['warning_message' => 'Hak transaksi Anda telah ditangguhkan sementara karena membatalkan janji secara mendadak sebanyak 3 kali. Silakan hubungi Admin.']);
                        }
                    }
                }
            }

            $appointment = $appointmentExists;

            $oldStatus = $appointment->status;

            $appointment->update([
                'status' => $request->status,
                'catatan' => $request->catatan
            ]);

            // Load relationships for response
            $appointment->load(['fishFarm', 'collector.user', 'pemilikTambak']);

            // Send WhatsApp notification about status update
            try {
                $whatsAppService = new WhatsAppService();
                $notificationResult = $whatsAppService->sendAppointmentStatusUpdate($appointment, $oldStatus, $request->status);

                Log::info('WhatsApp status update notification sent', [
                    'appointment_id' => $appointment->id,
                    'old_status' => $oldStatus,
                    'new_status' => $request->status,
                    'result' => $notificationResult
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send WhatsApp status update notification', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);
                // Don't fail the status update if WhatsApp fails
            }

                        $responseData = [
                'success' => true,
                'message' => $request->status === 'dikonfirmasi' ? 'Appointment confirmed successfully' : 'Appointment rejected',
                'data' => $appointment
            ];

            if ($request->has('warning_message')) {
                $responseData['warning'] = $request->warning_message;
            }

            return response()->json($responseData);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to respond to appointment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete appointment (for pengepul)
     */
    public function completeAppointment($id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'berat_aktual' => 'required|numeric|min:0.1',
            'kualitas_ikan' => 'nullable|string|max:255',
            'catatan_selesai' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();

            // Validate user is pengepul
            if (!$user->isPengepul()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pengepul can complete appointments'
                ], 403);
            }

            // Get user's collector IDs
            $collectorIds = \App\Models\Collector::where('user_id', $user->id)->pluck('id');

            // First check if appointment exists at all
            $appointmentExists = Appointment::where('id', $id)->first();
            if (!$appointmentExists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Appointment not found'
                ], 404);
            }

            // Check if appointment belongs to user's collectors
            if (!$collectorIds->contains($appointmentExists->collector_id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This appointment does not belong to your collectors'
                ], 403);
            }

            // Check if appointment status is correct
            if ($appointmentExists->status !== 'dikonfirmasi') {
                return response()->json([
                    'success' => false,
                    'message' => "Appointment status is '{$appointmentExists->status}', can only complete 'dikonfirmasi' appointments"
                ], 422);
            }

            $appointment = $appointmentExists;

            // Calculate final totals
            $totalAktual = $request->berat_aktual * ($appointment->price_per_kg ?? 0);

            $appointment->update([
                'status' => 'selesai',
                'berat_aktual' => $request->berat_aktual,
                'total_aktual' => $totalAktual,
                'kualitas_ikan' => $request->kualitas_ikan,
                'catatan_selesai' => $request->catatan_selesai,
                'tanggal_selesai' => now()
            ]);

            // Load relationships for response
            $appointment->load(['fishFarm', 'collector.user', 'pemilikTambak']);

            // Send WhatsApp notification about completion
            try {
                $whatsAppService = new WhatsAppService();
                $notificationResult = $whatsAppService->sendAppointmentCompletion($appointment);

                Log::info('WhatsApp completion notification sent', [
                    'appointment_id' => $appointment->id,
                    'result' => $notificationResult
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to send WhatsApp completion notification', [
                    'appointment_id' => $appointment->id,
                    'error' => $e->getMessage()
                ]);
                // Don't fail the completion if WhatsApp fails
            }

            return response()->json([
                'success' => true,
                'message' => 'Appointment completed successfully',
                'data' => $appointment
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete appointment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send WhatsApp summary for completed appointment
     */
    public function sendWhatsAppSummary($id): JsonResponse
    {
        try {
            $user = request()->user();

            $appointment = Appointment::with(['fishFarm', 'collector.user', 'pemilikTambak'])
                ->where('id', $id)
                ->where('user_id', $user->id)
                ->where('status', 'selesai')
                ->first();

            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Completed appointment not found'
                ], 404);
            }

            // Use WhatsApp service to send completion message
            $whatsAppService = new WhatsAppService();
            $result = $whatsAppService->sendAppointmentCompletion($appointment);

            return response()->json([
                'success' => $result,
                'message' => $result ? 'WhatsApp completion summary sent successfully' : 'Failed to send WhatsApp summary'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send WhatsApp summary',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit rating and review for a completed appointment
     */
    public function rateAppointment($id, Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();

            $appointment = Appointment::where('id', $id)
                ->where('user_id', $user->id)
                ->where('status', 'selesai')
                ->first();

            if (!$appointment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Completed appointment not found or you are not authorized'
                ], 404);
            }

            if ($appointment->rating !== null) {
                return response()->json([
                    'success' => false,
                    'message' => 'This appointment has already been rated'
                ], 400);
            }

            $appointment->update([
                'rating' => $request->rating
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rating submitted successfully',
                'data' => $appointment
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit rating',
                'error' => $e->getMessage()
            ], 500);
        }
    }





    /**
     * Clean appointment data by removing empty optional fields
     */
    private function cleanAppointmentData($appointment)
    {
        $cleanData = $appointment->toArray();

        // Only include these if they have values (optional cleanup)
        if (empty($cleanData['whatsapp_summary'])) {
            unset($cleanData['whatsapp_summary']);
        }
        if (empty($cleanData['whatsapp_sent_at'])) {
            unset($cleanData['whatsapp_sent_at']);
        }

        return $cleanData;
    }
}




