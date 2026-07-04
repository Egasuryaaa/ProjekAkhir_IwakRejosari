<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\DokuService;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PaymentController extends Controller
{
    protected $dokuService;

    public function __construct(DokuService $dokuService)
    {
        $this->dokuService = $dokuService;
    }

    /**
     * Get available payment methods
     */
    public function getPaymentMethods(): JsonResponse
    {
        try {
            $paymentMethods = [
                [
                    'id' => 'bank_transfer',
                    'name' => 'Virtual Account',
                    'description' => 'Transfer melalui bank dengan virtual account',
                    'icon' => 'bank',
                    'type' => 'bank_transfer',
                    'is_active' => true,
                    'channels' => [
                        ['code' => 'BRI', 'name' => 'Bank BRI', 'icon' => 'bri_logo.png'],
                        ['code' => 'BNI', 'name' => 'Bank BNI', 'icon' => 'bni_logo.png'],
                        ['code' => 'CIMB', 'name' => 'Bank CIMB Niaga', 'icon' => 'cimb_logo.png'],
                    ]
                ],
                [
                    'id' => 'retail',
                    'name' => 'Gerai Retail',
                    'description' => 'Bayar tunai di kasir gerai retail',
                    'icon' => 'store',
                    'type' => 'retail',
                    'is_active' => true,
                    'channels' => [
                        ['code' => 'ALFAMART', 'name' => 'Alfamart', 'icon' => 'alfamart_logo.png'],
                        ['code' => 'INDOMARET', 'name' => 'Indomaret', 'icon' => 'indomaret_logo.png'],
                    ]
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $paymentMethods
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get payment methods', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get payment methods',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create payment for an order
     */
    public function createPayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string',
            'payment_method' => 'required|in:bank_transfer,e_wallet,retail,credit_card,qris',
            'payment_channel' => 'required|string',
            'amount' => 'required|numeric|min:1000',
            'metadata.customer_name' => 'nullable|string',
            'metadata.customer_email' => 'nullable|email',
            'metadata.customer_phone' => 'nullable|string',
            'metadata.order_number' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $orderId = $request->input('order_id');
            $amount = $request->input('amount');
            $paymentMethod = $request->input('payment_method');
            $paymentChannel = $request->input('payment_channel');
            $metadata = $request->input('metadata', []);

            // Generate unique external ID
            $externalId = $orderId . '_' . time() . '_' . rand(1000, 9999);

            // Prepare payment data for DOKU
            $paymentData = [
                'external_id' => $externalId,
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'payment_channel' => $paymentChannel,
                'customer_name' => $metadata['customer_name'] ?? 'Customer',
                'customer_email' => $metadata['customer_email'] ?? 'customer@example.com',
                'customer_phone' => $metadata['customer_phone'] ?? '081234567890',
                'description' => 'Payment for Order ' . ($metadata['order_number'] ?? $orderId),
                'success_redirect_url' => config('app.frontend_url') . '/payment/success',
                'failure_redirect_url' => config('app.frontend_url') . '/payment/failed',
            ];

            Log::info('Creating payment via DOKU', [
                'external_id' => $externalId,
                'order_id' => $orderId,
                'amount' => $amount,
                'payment_method' => $paymentMethod,
                'payment_channel' => $paymentChannel
            ]);

            // Create payment using DOKU service
            $result = $this->dokuService->createPayment($paymentData);

            if ($result['success']) {
                $dokuData = $result['data'];

                // Store payment record in database
                $paymentRecord = [
                    'payment_id' => $dokuData['payment_id'],
                    'invoice_id' => $dokuData['invoice_id'] ?? null,
                    'external_id' => $externalId,
                    'order_id' => $orderId,
                    'amount' => $amount,
                    'status' => 'pending',
                    'payment_method' => $paymentMethod,
                    'payment_channel' => $paymentChannel,
                    'invoice_url' => $dokuData['invoice_url'] ?? $dokuData['payment_url'] ?? null,
                    'payment_url' => $dokuData['payment_url'] ?? $dokuData['invoice_url'] ?? null,
                    'customer_name' => $paymentData['customer_name'],
                    'customer_email' => $paymentData['customer_email'],
                    'customer_phone' => $paymentData['customer_phone'],
                    'description' => $paymentData['description'],
                    'xendit_response' => json_encode($dokuData), // reuse column name for backwards compat
                    'expired_at' => isset($dokuData['expired_at']) ?
                        Carbon::parse($dokuData['expired_at']) :
                        now()->addHours(24),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Insert to database
                DB::table('payments')->insert($paymentRecord);

                // Update appointment dp_status to pending
                if (str_starts_with($orderId, 'APPT_')) {
                    $appointmentId = str_replace('APPT_', '', $orderId);
                    \App\Models\Appointment::where('id', $appointmentId)
                        ->update(['dp_status' => 'pending']);
                }

                // Prepare response data
                $responseData = [
                    'payment_id' => $paymentRecord['payment_id'],
                    'invoice_id' => $paymentRecord['invoice_id'],
                    'external_id' => $externalId,
                    'order_id' => $orderId,
                    'amount' => $amount,
                    'status' => 'pending',
                    'payment_method' => $paymentMethod,
                    'payment_channel' => $paymentChannel,
                    'created_at' => now()->toISOString(),
                    'expires_at' => $paymentRecord['expired_at']->toISOString(),
                ];

                // Include payment_url (only if from Checkout fallback)
                if (!empty($dokuData['payment_url'])) {
                    $responseData['payment_url'] = $dokuData['payment_url'];
                    $responseData['invoice_url'] = $dokuData['payment_url'];
                }

                // Include Direct API data (VA number / payment code)
                if (!empty($dokuData['virtual_account'])) {
                    $responseData['virtual_account'] = $dokuData['virtual_account'];
                }
                if (!empty($dokuData['payment_code'])) {
                    $responseData['payment_code'] = $dokuData['payment_code'];
                }
                if (!empty($dokuData['qr_code'])) {
                    $responseData['qr_code'] = $dokuData['qr_code'];
                }
                if (!empty($dokuData['how_to_pay'])) {
                    $responseData['how_to_pay'] = $dokuData['how_to_pay'];
                }
                if (!empty($dokuData['channel'])) {
                    $responseData['channel'] = $dokuData['channel'];
                }

                // Add payment-specific instructions
                $this->addPaymentInstructions($responseData, $paymentMethod, $dokuData);

                DB::commit();

                Log::info('Payment created successfully', [
                    'payment_id' => $responseData['payment_id'],
                    'external_id' => $externalId,
                    'order_id' => $orderId,
                    'has_va' => !empty($dokuData['virtual_account']),
                    'has_payment_code' => !empty($dokuData['payment_code']),
                    'has_payment_url' => !empty($dokuData['payment_url']),
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Payment created successfully',
                    'data' => $responseData
                ]);

            } else {
                DB::rollback();

                Log::error('DOKU payment creation failed', [
                    'external_id' => $externalId,
                    'error' => $result['error']
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Payment creation failed',
                    'error' => $result['error']
                ], 500);
            }

        } catch (\Exception $e) {
            DB::rollback();

            Log::error('Payment creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Payment creation failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add payment instructions to response data
     */
    private function addPaymentInstructions(&$responseData, $paymentMethod, $dokuData)
    {
        switch ($paymentMethod) {
            case 'bank_transfer':
                $responseData['payment_instructions'] = 'Klik link pembayaran untuk melakukan transfer melalui Virtual Account';
                break;

            case 'qris':
                $responseData['payment_instructions'] = 'Scan QR code dengan aplikasi pembayaran yang mendukung QRIS';
                break;

            case 'e_wallet':
                $responseData['payment_instructions'] = 'Klik tombol bayar untuk diarahkan ke aplikasi e-wallet';
                break;

            case 'retail':
                $responseData['payment_instructions'] = 'Tunjukkan kode bayar ke kasir gerai retail (Alfamart/Indomaret)';
                break;
                
            case 'credit_card':
                $responseData['payment_instructions'] = 'Klik tombol bayar untuk memasukkan data kartu kredit';
                break;
        }
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus(Request $request, $paymentId): JsonResponse
    {
        try {
            // Get payment record from database
            $paymentRecord = DB::table('payments')
                ->where('payment_id', $paymentId)
                ->first();

            if (!$paymentRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found'
                ], 404);
            }

            // Check if payment is expired
            if ($paymentRecord->expired_at) {
                $expiredAt = Carbon::parse($paymentRecord->expired_at);
                if (now()->gt($expiredAt) && $paymentRecord->status === 'pending') {
                    // Auto-expire the payment
                    DB::table('payments')
                        ->where('payment_id', $paymentId)
                        ->update([
                            'status' => 'expired',
                            'updated_at' => now()
                        ]);

                    $paymentRecord->status = 'expired';

                    // Cancel the associated order and restore stock
                    if (!str_starts_with($paymentRecord->order_id, 'APPT_')) {
                        $order = Order::with('orderItems')->find($paymentRecord->order_id);
                        if ($order && $order->status === 'menunggu') {
                            $order->cancelDueToTimeout();
                            
                            Log::info('Order cancelled automatically on status check due to expiration', [
                                'order_id' => $order->id,
                                'payment_id' => $paymentId
                            ]);
                        }
                    }
                }
            }

            $latestStatus = $paymentRecord->status;

            // Prepare response data
            $responseData = [
                'payment_id' => $paymentId,
                'external_id' => $paymentRecord->external_id,
                'order_id' => $paymentRecord->order_id,
                'amount' => (float) $paymentRecord->amount,
                'status' => strtoupper($latestStatus),
                'payment_method' => $paymentRecord->payment_method,
                'payment_channel' => $paymentRecord->payment_channel,
                'created_at' => $paymentRecord->created_at,
                'updated_at' => $paymentRecord->updated_at,
                'expires_at' => $paymentRecord->expired_at,
                'paid_at' => $paymentRecord->paid_at ?? null,
                'failure_reason' => null,
            ];

            // Add failure reason for failed payments
            if ($latestStatus === 'failed' || $latestStatus === 'expired') {
                $responseData['failure_reason'] = $latestStatus === 'expired'
                    ? 'Payment expired'
                    : 'Payment failed';
            }

            Log::info('Payment status checked', [
                'payment_id' => $paymentId,
                'status' => $latestStatus
            ]);

            return response()->json([
                'success' => true,
                'data' => $responseData
            ]);

        } catch (\Exception $e) {
            Log::error('Get payment status failed', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get payment status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Map DOKU status to our internal status
     */
    private function mapDokuStatus($dokuStatus)
    {
        $statusMap = [
            'SUCCESS' => 'paid',
            'FAILED' => 'failed',
            'EXPIRED' => 'expired',
            'PENDING' => 'pending',
            'VOIDED' => 'failed',
            'REFUNDED' => 'refunded',
        ];

        return $statusMap[strtoupper($dokuStatus)] ?? 'pending';
    }

    /**
     * Update order status when payment is successful
     */
    private function updateOrderStatusOnPaymentSuccess($externalId, $webhookData)
    {
        try {
            // Get payment record to find order ID
            $paymentRecord = DB::table('payments')
                ->where('external_id', $externalId)
                ->first();

            if (!$paymentRecord) {
                Log::warning('Payment record not found for order status update', [
                    'external_id' => $externalId
                ]);
                return;
            }

            // Check if this is an Appointment DP payment
            if (str_starts_with($paymentRecord->order_id, 'APPT_')) {
                $appointmentId = str_replace('APPT_', '', $paymentRecord->order_id);
                $appointment = \App\Models\Appointment::find($appointmentId);
                
                if ($appointment) {
                    if ($appointment->status === 'dibatalkan') {
                        // Edge case: Petani cancelled the appointment while Pengepul was paying the DP (e.g., at ATM)
                        // We must refund the money directly to the Pengepul's saldo so they don't lose it.
                        $pengepulUser = $appointment->collector->user ?? null;
                        
                        $appointment->dp_status = 'refunded';
                        $appointment->save();

                        if ($pengepulUser) {
                            $pengepulUser->saldo += $paymentRecord->amount;
                            $pengepulUser->save();
                            
                            $pengepulUser->notifications()->create([
                                'judul' => 'DP Dikembalikan (Janji Dibatalkan)',
                                'isi' => "Pembayaran DP Anda (Rp " . number_format($paymentRecord->amount, 0, ',', '.') . ") berhasil, namun janji temu telah dibatalkan oleh Petani. Dana otomatis dikembalikan ke saldo dompet Anda.",
                                'type' => 'janji_temu',
                                'tautan' => '/janji-temu',
                            ]);
                        }
                        
                        Log::info('Appointment DP paid late, auto-refunded to Pengepul', [
                            'appointment_id' => $appointment->id,
                            'amount' => $paymentRecord->amount
                        ]);
                    } else {
                        // Normal flow
                        $appointment->status = 'dikonfirmasi';
                        $appointment->dp_status = 'paid';
                        $appointment->save();

                        // Add saldo to Petani Tambak (Appointment Creator)
                        $pemilikTambak = $appointment->pemilikTambak;
                        if ($pemilikTambak) {
                            $pemilikTambak->saldo += $paymentRecord->amount;
                            $pemilikTambak->save();

                            $pemilikTambak->notifications()->create([
                                'judul' => 'Uang Muka (DP) Diterima',
                                'isi' => "Pengepul telah membayar DP sebesar Rp " . number_format($paymentRecord->amount, 0, ',', '.') . " untuk janji temu Anda. Dana telah ditambahkan ke saldo Anda.",
                                'type' => 'janji_temu',
                                'tautan' => '/janji-temu',
                            ]);
                        }

                        Log::info('Appointment DP paid successfully', [
                            'appointment_id' => $appointment->id,
                            'amount' => $paymentRecord->amount
                        ]);
                    }
                }
                return;
            }

            // Find order by ID from payment record
            $order = Order::find($paymentRecord->order_id);

            if (!$order) {
                Log::warning('Order not found for payment success update', [
                    'external_id' => $externalId,
                    'order_id' => $paymentRecord->order_id
                ]);
                return;
            }

            // Update order status to paid
            $order->status = 'dibayar';
            $order->status_pembayaran = 'dibayar';
            $order->save();

            // Create notification for buyer
            if ($order->user) {
                $order->user->notifications()->create([
                    'judul' => 'Pembayaran Berhasil',
                    'isi' => "Pembayaran untuk pesanan #{$order->nomor_pesanan} telah berhasil. Pesanan Anda akan segera diproses oleh penjual.",
                    'jenis' => 'pesanan',
                    'pesanan_id' => $order->id,
                    'tautan' => '/pesanan/' . $order->id,
                ]);
            }

            // Create notification for seller
            $order->loadMissing('orderItems.product.seller');
            $notifiedSellers = [];
            foreach ($order->orderItems as $item) {
                $seller = $item->product ? $item->product->seller : null;
                if ($seller && !in_array($seller->id, $notifiedSellers)) {
                    $seller->notifications()->create([
                        'judul' => 'Pesanan Baru Dibayar',
                        'isi' => "Pesanan #{$order->nomor_pesanan} telah dibayar oleh pembeli. Silakan segera proses",
                        'jenis' => 'pesanan',
                        'pesanan_id' => $order->id,
                        'tautan' => '/seller/orders/' . $order->id,
                    ]);
                    $notifiedSellers[] = $seller->id;
                }
            }

            Log::info('Order status updated after successful payment', [
                'order_id' => $order->id,
                'order_number' => $order->nomor_pesanan,
                'external_id' => $externalId,
                'payment_method' => $paymentRecord->payment_method,
                'amount' => $paymentRecord->amount
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update order status after payment success', [
                'external_id' => $externalId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Cancel payment
     */
    public function cancelPayment(Request $request, $paymentId): JsonResponse
    {
        try {
            $paymentRecord = DB::table('payments')
                ->where('payment_id', $paymentId)
                ->first();

            if (!$paymentRecord) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found'
                ], 404);
            }

            if ($paymentRecord->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment cannot be cancelled'
                ], 400);
            }

            // Update payment status to cancelled
            DB::table('payments')
                ->where('payment_id', $paymentId)
                ->update([
                    'status' => 'cancelled',
                    'updated_at' => now()
                ]);

            Log::info('Payment cancelled', [
                'payment_id' => $paymentId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment cancelled successfully',
                'data' => [
                    'payment_id' => $paymentId,
                    'status' => 'CANCELLED',
                    'cancelled_at' => now()->toISOString()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Payment cancellation failed', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel payment',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook handler for payment notifications from DOKU
     *
     * DOKU sends a POST with JSON body containing:
     *   transaction.status  → SUCCESS | FAILED | EXPIRED
     *   order.invoice_number → our external_id
     *   order.amount
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        try {
            $rawBody = $request->getContent();

            Log::info('DOKU webhook received', [
                'headers' => $request->headers->all(),
                'body' => $request->all(),
                'method' => $request->method(),
                'url' => $request->fullUrl()
            ]);

            // Verify signature in production
            if (config('app.env') === 'production') {
                $receivedSignature = $request->header('X-Signature')
                    ?? $request->header('x-signature')
                    ?? $request->header('Signature')
                    ?? '';

                $headers = [
                    'Client-Id' => $request->header('Client-Id') ?? $request->header('client-id') ?? '',
                    'Request-Id' => $request->header('Request-Id') ?? $request->header('request-id') ?? '',
                    'Request-Timestamp' => $request->header('Request-Timestamp') ?? $request->header('request-timestamp') ?? '',
                ];

                if (!empty($receivedSignature) && !$this->dokuService->verifyWebhookSignature($receivedSignature, $rawBody, $headers)) {
                    Log::warning('Invalid DOKU webhook signature', [
                        'received_signature' => substr($receivedSignature, 0, 20) . '...',
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Unauthorized'
                    ], 401);
                }
            }

            $data = $request->all();

            if (empty($data)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Empty webhook data'
                ], 400);
            }

            // DOKU notification structure
            $transactionStatus = $data['transaction']['status'] ?? $data['status'] ?? 'unknown';
            
            // For Direct API (Virtual Account & Retail), DOKU only sends notification when paid,
            // but they often do not include a 'status' field in the payload.
            if ($transactionStatus === 'unknown') {
                if (isset($data['virtual_account_payment']) || isset($data['virtual_account_info']) || isset($data['online_to_offline_info'])) {
                    $transactionStatus = 'SUCCESS';
                }
            }
            
            $invoiceNumber = $data['order']['invoice_number'] ?? $data['external_id'] ?? null;
            $amount = $data['order']['amount'] ?? $data['amount'] ?? 0;

            if ($invoiceNumber) {
                $internalStatus = $this->mapDokuStatus($transactionStatus);

                $updateData = [
                    'status' => $internalStatus,
                    'updated_at' => now(),
                    'xendit_response' => json_encode($data), // reuse column
                ];

                if ($internalStatus === 'paid') {
                    $updateData['paid_at'] = now();
                }

                $updated = DB::table('payments')
                    ->where('external_id', $invoiceNumber)
                    ->update($updateData);

                if ($updated) {
                    // Update order status when payment is successful
                    if ($internalStatus === 'paid') {
                        $this->updateOrderStatusOnPaymentSuccess($invoiceNumber, $data);
                    } elseif ($internalStatus === 'failed' || $internalStatus === 'expired') {
                        // Cancel the order and restore stock when payment fails or expires
                        $paymentRecord = DB::table('payments')->where('external_id', $invoiceNumber)->first();
                        if ($paymentRecord && !str_starts_with($paymentRecord->order_id, 'APPT_')) {
                            $order = Order::with('orderItems')->find($paymentRecord->order_id);
                            if ($order && $order->status === 'menunggu') {
                                // Instead of creating a new function, we just use the existing one
                                // that we already updated to handle stock restoration.
                                $order->cancelDueToTimeout();
                                
                                Log::info('Order cancelled due to DOKU webhook expiration/failure', [
                                    'order_id' => $order->id,
                                    'external_id' => $invoiceNumber
                                ]);
                            }
                        }
                    }

                    Log::info('Payment status updated via DOKU webhook', [
                        'external_id' => $invoiceNumber,
                        'new_status' => $internalStatus,
                        'amount' => $amount
                    ]);
                } else {
                    Log::warning('Payment not found for DOKU webhook update', [
                        'external_id' => $invoiceNumber,
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Webhook processed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('DOKU webhook processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Webhook processing failed'
            ], 500);
        }
    }

    /**
     * Get payment configuration for frontend
     */
    public function getPaymentConfig(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'client_id' => config('doku.client_id'),
                'environment' => config('app.env'),
                'currency' => 'IDR',
                'webhook_url' => config('doku.notification_url'),
                'supported_methods' => [
                    'bank_transfer',
                    'e_wallet',
                    'qris',
                    'credit_card'
                ],
                'payment_timeout_minutes' => config('doku.payment_due_date', 1440),
                'minimum_amount' => 1000
            ]
        ]);
    }
}
