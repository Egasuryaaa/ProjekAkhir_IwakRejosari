<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Address;
use App\Models\Payment;
use App\Services\OrderExpirationService;
use App\Services\DokuService;
use App\Services\WhatsAppService;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderCollection;

class OrderController extends Controller
{
    protected $dokuService;
    protected $whatsappService;

    public function __construct(DokuService $dokuService, WhatsAppService $whatsappService)
    {
        $this->dokuService = $dokuService;
        $this->whatsappService = $whatsappService;
    }
    /**
     * Mendapatkan statistik pesanan pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function statistics(Request $request)
    {
        try {
            // Cancel expired orders before fetching stats
            app(\App\Services\OrderExpirationService::class)->cancelExpiredManualOrders();

            $user = $request->user();

            // Hitung statistik pesanan berdasarkan status
            $stats = [
                'total_pesanan' => Order::where('user_id', $user->id)->count(),
                'menunggu' => Order::where('user_id', $user->id)->where('status', 'menunggu')->count(),
                'dibayar' => Order::where('user_id', $user->id)->where('status', 'dibayar')->count(),
                'selesai' => Order::where('user_id', $user->id)->where('status', 'selesai')->count(),
                'dibatalkan' => Order::where('user_id', $user->id)->where('status', 'dibatalkan')->count(),

                // Total pembayaran yang sudah selesai
                'total_belanja' => Order::where('user_id', $user->id)
                                       ->where('status', 'selesai')
                                       ->sum('total'),

                // Pesanan terbaru
                'pesanan_terbaru' => Order::where('user_id', $user->id)
                                          ->latest()
                                          ->first(),
            ];

            // Format total belanja
            $stats['total_belanja_formatted'] = 'Rp ' . number_format((float)$stats['total_belanja'], 0, ',', '.');

            // Format pesanan terbaru
            if ($stats['pesanan_terbaru']) {
                $stats['pesanan_terbaru'] = [
                    'id' => $stats['pesanan_terbaru']->id,
                    'nomor_pesanan' => $stats['pesanan_terbaru']->nomor_pesanan,
                    'status' => $stats['pesanan_terbaru']->status,
                    'status_label' => $this->getStatusLabel($stats['pesanan_terbaru']->status),
                    'total' => $stats['pesanan_terbaru']->total,
                    'total_formatted' => 'Rp ' . number_format((float)$stats['pesanan_terbaru']->total, 0, ',', '.'),
                    'created_at' => $stats['pesanan_terbaru']->created_at->format('Y-m-d H:i:s'),
                    'created_at_formatted' => $stats['pesanan_terbaru']->created_at->translatedFormat('d F Y H:i'),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get order statistics: ' . $e->getMessage(), [
                'user_id' => $request->user()->id ?? null,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat statistik pesanan'
            ], 500);
        }
    }

    /**
     * Mendapatkan daftar pesanan pengguna.
     * PERBAIKAN: Eager loading yang konsisten
     */
    public function index(Request $request)
    {
        // Cancel expired orders before fetching list
        app(\App\Services\OrderExpirationService::class)->cancelExpiredManualOrders();

        $user = $request->user();

        $query = Order::where('user_id', $user->id);

        if ($request->has('status') && !empty($request->status)) {
            $reqStatus = $request->status;
            
            if ($reqStatus === 'menunggu') {
                $query->where('status', 'menunggu');
            } elseif ($reqStatus === 'dibayar') {
                $query->where(function ($q) {
                    $q->where('status', 'dibayar')
                      ->whereHas('orderItems', function ($itemQ) {
                          $itemQ->whereDoesntHave('review');
                      })
                      ->orWhere(function ($subQ) {
                          $subQ->where('status', 'selesai')
                               ->whereHas('orderItems', function ($itemQ) {
                                   $itemQ->whereDoesntHave('review');
                               });
                      })
                      ->orWhere(function ($subQ) {
                          // Fallback if somehow there are no items or something weird, but status is dibayar
                          $subQ->where('status', 'dibayar')
                               ->doesntHave('orderItems');
                      });
                });
            } elseif ($reqStatus === 'selesai') {
                $query->where(function ($q) {
                    $q->where('status', 'selesai')
                      ->whereDoesntHave('orderItems', function ($itemQ) {
                          $itemQ->whereDoesntHave('review');
                      })
                      ->orWhere(function ($subQ) {
                          // Also include any order that is fully reviewed, regardless of its raw DB status
                          $subQ->whereIn('status', ['dibayar', 'selesai'])
                               ->whereHas('orderItems')
                               ->whereDoesntHave('orderItems', function ($itemQ) {
                                   $itemQ->whereDoesntHave('review');
                               });
                      });
                });
            } elseif ($reqStatus === 'dibatalkan') {
                $query->whereIn('status', ['dibatalkan', 'cancelled']);
            } else {
                $query->where('status', $reqStatus);
            }
        }

        $sortField = $request->sort_by ?? 'created_at';
        $sortDirection = $request->sort_direction ?? 'desc';

        $allowedSortFields = ['nomor_pesanan', 'total', 'status', 'created_at'];

        if (in_array($sortField, $allowedSortFields)) {
            $query->orderBy($sortField, $sortDirection);
        }

        // PERBAIKAN: Eager loading yang benar
        $orders = $query->with([
            'orderItems:id,pesanan_id,produk_id,product_variant_id,nama_produk,nama_varian,jumlah,harga,subtotal',
            'orderItems.product:id,nama,gambar,jenis_ikan',
            'address:id,nama_penerima,telepon,alamat_lengkap,provinsi,kota,kecamatan,kode_pos',
            'payment:id,order_id,status,payment_method,payment_channel,payment_url,expired_at'
        ])->paginate($request->per_page ?? 10);

        return response()->json([
            'success' => true,
            'data' => new OrderCollection($orders)
        ]);
    }

    /**
     * Menampilkan detail pesanan.
     * PERBAIKAN: Use ID parameter instead of model binding for better error handling
     */
    public function show(Request $request, $orderId)
    {
        // Cancel expired orders before fetching details
        app(\App\Services\OrderExpirationService::class)->cancelExpiredManualOrders();

        $user = $request->user();

        // Find order with proper authorization check
        $order = Order::where('id', $orderId)
                     ->where(function($query) use ($user) {
                         $query->where('user_id', $user->id)
                               ->orWhereHas('orderItems', function($q) use ($user) {
                                   $q->where('penjual_id', $user->id);
                               });
                     })
                     ->with([
                         'address:id,nama_penerima,telepon,alamat_lengkap,provinsi,kota,kecamatan,kode_pos',
                         'orderItems.product:id,nama,gambar,deskripsi',
                         'orderItems.seller:id,name,email,phone,alamat,nama_toko',
                         'payments'
                     ])
                     ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }

        try {
            // Simple data structure without complex resource
            $orderData = [
                'id' => $order->id,
                'nomor_pesanan' => $order->nomor_pesanan,
                'status' => $order->status,
                'status_label' => $this->getStatusLabel($order->status),
                'metode_pembayaran' => $order->metode_pembayaran,
                'metode_pembayaran_label' => $this->getPaymentMethodLabel($order),
                'status_pembayaran' => $order->status_pembayaran,
                'status_pembayaran_label' => $this->getPaymentStatusLabel($order->status_pembayaran),
                'metode_pengiriman' => $order->metode_pengiriman,
                'subtotal' => (float) $order->subtotal,
                'subtotal_formatted' => 'Rp ' . number_format((float) $order->subtotal, 0, ',', '.'),
                'biaya_kirim' => (float) $order->biaya_kirim,
                'biaya_kirim_formatted' => 'Rp ' . number_format((float) $order->biaya_kirim, 0, ',', '.'),
                'pajak' => (float) $order->pajak,
                'pajak_formatted' => 'Rp ' . number_format((float) $order->pajak, 0, ',', '.'),
                'total' => (float) $order->total,
                'total_formatted' => 'Rp ' . number_format((float) $order->total, 0, ',', '.'),
                'catatan' => $order->catatan,
                'tanggal_pesan' => $order->created_at->format('Y-m-d H:i:s'),
                'tanggal_pesan_formatted' => $order->created_at->translatedFormat('d F Y H:i'),
                'can_cancel' => $order->status === 'menunggu',
                'can_complete' => $order->status === 'dibayar',
                'can_review' => $order->status === 'selesai',
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
                'payment_proof' => $order->payment_proof,
                'payment_proof_uploaded_at' => $order->payment_proof_uploaded_at ? $order->payment_proof_uploaded_at->format('Y-m-d H:i:s') : null,
                'payment_deadline' => $order->payment_deadline ? $order->payment_deadline->format('Y-m-d H:i:s') : null,
            // Provide link to items endpoint for detailed items
            'items_url' => "/api/orders/{$order->id}/items",
            'items_count' => $order->orderItems->count()
        ];

        // Include payments data
        if ($order->relationLoaded('payments') && $order->payments->isNotEmpty()) {
            $orderData['payments'] = $order->payments->map(function($payment) {
                $extraData = [];
                if (!empty($payment->xendit_response)) {
                    $decoded = json_decode($payment->xendit_response, true);
                    if (is_array($decoded)) {
                        if (isset($decoded['virtual_account'])) $extraData['virtual_account'] = $decoded['virtual_account'];
                        if (isset($decoded['payment_code'])) $extraData['payment_code'] = $decoded['payment_code'];
                        if (isset($decoded['how_to_pay'])) $extraData['how_to_pay'] = $decoded['how_to_pay'];
                        if (isset($decoded['payment_url'])) $extraData['payment_url'] = $decoded['payment_url'];
                    }
                }
                return array_merge([
                    'id' => $payment->id,
                    'amount' => $payment->amount,
                    'amount_formatted' => 'Rp ' . number_format($payment->amount, 0, ',', '.'),
                    'status' => $payment->status,
                    'payment_method' => $payment->payment_method,
                    'payment_channel' => $payment->payment_channel,
                    'payment_date' => $payment->payment_date ? $payment->payment_date->format('Y-m-d H:i:s') : null,
                    'payment_proof' => $payment->payment_proof,
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                    'expired_at' => $payment->expired_at ? $payment->expired_at->format('Y-m-d H:i:s') : null,
                ], $extraData);
            })->toArray();
        }

        // Add bank account info if manual payment
        if ($order->metode_pembayaran === 'manual') {
            $bankAccount = $order->getSellerBankAccount();
            $orderData['bank_account'] = $bankAccount;
        }

        // Cek apakah user bisa menghubungi kurir
        $canContactCourier = $this->canContactCourier($order, (int) $user->id);

        if ($canContactCourier) {
            try {
                $orderData['courier_chat_template'] = $this->whatsappService->generateCourierChatTemplate($order);
                $orderData['can_contact_courier'] = true;
            } catch (\Exception $e) {
                    // Fallback: create basic template manually
                    try {
                        $orderData['courier_chat_template'] = $this->generateBasicCourierTemplate($order);
                        $orderData['can_contact_courier'] = true;
                    } catch (\Exception $fallbackError) {
                        $orderData['can_contact_courier'] = false;
                    }
                }
            } else {
                $orderData['can_contact_courier'] = false;
            }

            // Load address if available
            if ($order->address) {
                $orderData['address'] = [
                    'id' => $order->address->id,
                    'nama_penerima' => $order->address->nama_penerima,
                    'telepon' => $order->address->telepon,
                    'alamat_lengkap' => $order->address->alamat_lengkap,
                    'provinsi' => $order->address->provinsi,
                    'kota' => $order->address->kota,
                    'kecamatan' => $order->address->kecamatan,
                    'kode_pos' => $order->address->kode_pos
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $orderData
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate basic courier template as fallback
     */
    private function generateBasicCourierTemplate($order)
    {
        $order->loadMissing(['user', 'address', 'orderItems.seller.sellerLocation']);

        $customer = $order->user;
        $address = $order->address;
        $recipientName = $address->nama_penerima ?? $customer->name ?? 'Pelanggan';
        $recipientPhone = $address->telepon ?? $customer->phone ?? '-';

        $addressParts = array_filter([
            $address->alamat_lengkap ?? null,
            $address->kecamatan ?? null,
            $address->kota ?? null,
            $address->provinsi ?? null,
            $address->kode_pos ?? null,
        ]);
        $deliveryAddress = !empty($addressParts) ? implode(', ', $addressParts) : 'Alamat tidak tersedia';

        $sellerInfos = [];
        foreach ($order->orderItems as $item) {
            $seller = $item->seller;
            if (!$seller) {
                continue;
            }

            $sellerLocation = $seller->sellerLocation;

            $sellerLabel = $seller->nama_toko
                ?: ($sellerLocation->nama_usaha ?? null)
                ?: $seller->name;

            $sellerAddressParts = array_filter([
                $seller->alamat ?: null,
                $sellerLocation->alamat_lengkap ?? null,
                $sellerLocation->kecamatan ?? null,
                $sellerLocation->kota ?? null,
                $sellerLocation->provinsi ?? null,
                $sellerLocation->kode_pos ?? null,
            ]);
            $sellerAddress = !empty($sellerAddressParts)
                ? implode(', ', $sellerAddressParts)
                : 'Alamat toko tidak tersedia';

            $sellerPhone = $seller->phone
                ?: ($sellerLocation->telepon ?? null)
                ?: '-';
            $sellerInfos[$seller->id] = "- {$sellerLabel} ({$sellerPhone}) | {$sellerAddress}";
        }

        if (empty($sellerInfos)) {
            $sellerInfos[] = '- Informasi toko tidak tersedia';
        }

        $template = "CAK ED DELIVERY\n\n";
        $template .= "•Nama Pelanggan : {$recipientName}\n";
        $template .= "•No. WA : {$recipientPhone}\n";
        $template .= "•Alamat Pengantaran (Lengkap) : {$deliveryAddress}\n\n";
        $template .= "•Alamat dan Nama tempat pembelian :\n" . implode("\n", $sellerInfos) . "\n";
        $template .= "•Detail pesanan (Nama Pesanan+Jumlah) :\n";
        $template .= $this->buildCourierOrderDetailLines($order->orderItems) . "\n";
        $template .= "Ket. Khusus (optional): " . ($order->catatan ?: '-');

        return $template;
    }

    private function buildCourierOrderDetailLines($orderItems): string
    {
        $lines = [];

        foreach ($orderItems as $item) {
            $variantLabel = $item->nama_varian ? " - varian {$item->nama_varian}" : '';
            $lines[] = "• {$item->nama_produk}{$variantLabel} | qty {$item->jumlah} | harga Rp " . number_format((float) $item->harga, 0, ',', '.') . " | subtotal Rp " . number_format((float) $item->subtotal, 0, ',', '.');
        }

        if (empty($lines)) {
            return "• Detail item tidak tersedia";
        }

        return implode("\n", $lines);
    }

    private function canContactCourier(Order $order, int $userId): bool
    {
        $isOrderOwner = (int) $order->user_id === $userId;
        if (!$isOrderOwner) {
            return false;
        }

        if ($order->status_pembayaran === 'dibayar') {
            return true;
        }

        return false;
    }

    /**
     * Helper methods for status labels
     */
    private function getStatusLabel($status)
    {
        $labels = [
            'menunggu' => 'Menunggu Pembayaran',
            'dibayar' => 'Dibayar',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
        ];

        return $labels[$status] ?? $status;
    }

    private function getPaymentStatusLabel($status)
    {
        $labels = [
            'menunggu' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'dibayar' => 'Pembayaran Diterima',
            'gagal' => 'Pembayaran Gagal',
            'dibatalkan' => 'Pembayaran Dibatalkan',
        ];

        return $labels[$status] ?? $status;
    }

    private function getPaymentMethodLabel($orderOrMethod)
    {
        $method = is_string($orderOrMethod) ? $orderOrMethod : $orderOrMethod->metode_pembayaran;

        if (!is_string($orderOrMethod) && in_array($method, ['doku'])) {
            $payment = $orderOrMethod->payments ? $orderOrMethod->payments->last() : null;
            if (!$payment && $orderOrMethod->payment) {
                $payment = $orderOrMethod->payment;
            }

            if ($payment) {
                $channel = strtoupper($payment->payment_channel ?? '');
                if ($payment->payment_method === 'bank_transfer') {
                    return "Virtual Account" . ($channel ? " ($channel)" : "");
                } elseif ($payment->payment_method === 'retail') {
                    return "Gerai Retail" . ($channel ? " ($channel)" : "");
                } elseif ($payment->payment_method === 'e_wallet') {
                    return "E-Wallet" . ($channel ? " ($channel)" : "");
                } elseif ($payment->payment_method === 'qris') {
                    return "QRIS";
                }
            }
        }

        $labels = [
            'transfer_bank' => 'Transfer Bank',
            'e_wallet' => 'E-Wallet',
            'virtual_account' => 'Virtual Account',
            'doku' => 'Virtual Account / E-Wallet'
        ];

        return $labels[$method] ?? $method;
    }

    /**
     * PERBAIKAN: Method untuk mengambil items pesanan secara terpisah
     */
    public function items($orderId)
    {
        try {
            $user = request()->user();

            $order = Order::where('id', $orderId)
                         ->where(function($query) use ($user) {
                             $query->where('user_id', $user->id)
                                   ->orWhereHas('orderItems', function($q) use ($user) {
                                       $q->where('penjual_id', $user->id);
                                   });
                         })
                         ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan'
                ], 404);
            }

            $orderItems = OrderItem::where('pesanan_id', $order->id)
                                  ->with([
                                      'product:id,nama,deskripsi,gambar,jenis_ikan',
                                      'variant:id,nama',
                                      'review:id,item_pesanan_id'
                                  ])
                                  ->get();

            $formattedItems = $orderItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'produk_id' => $item->produk_id,
                    'product_variant_id' => $item->product_variant_id,
                    'nama_produk' => $item->nama_produk,
                    'nama_varian' => $item->nama_varian,
                    'jumlah' => $item->jumlah,
                    'harga' => $item->harga,
                    'subtotal' => $item->subtotal,
                    'harga_formatted' => 'Rp ' . number_format($item->harga, 0, ',', '.'),
                    'subtotal_formatted' => 'Rp ' . number_format($item->subtotal, 0, ',', '.'),
                    'has_review' => $item->review !== null,
                    'produk' => $item->product ? [
                        'id' => $item->product->id,
                        'nama' => $item->product->nama,
                        'deskripsi' => $item->product->deskripsi,
                        'gambar' => $item->product->gambar,
                        'jenis_ikan' => $item->product->jenis_ikan,
                    ] : null,
                    'variant' => $item->variant ? [
                        'id' => $item->variant->id,
                        'nama' => $item->variant->nama,
                    ] : null
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedItems
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Proses checkout dari keranjang.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alamat_id' => 'required|integer|exists:addresses,id',
            'metode_pengiriman' => 'required|string',
            'biaya_kirim' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
            'payment_method' => 'nullable|string|in:bank_transfer,e_wallet,retail,qris,credit_card',
            'payment_channel' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Debug logging untuk checkout
        Log::info('Checkout attempt', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'alamat_id' => $request->alamat_id,
            'request_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'all_request_data' => $request->all()
        ]);

        // Verifikasi alamat milik pengguna dengan query yang lebih eksplisit
        $address = Address::where('id', $request->alamat_id)
                          ->where('user_id', $user->id)
                          ->first();

        if (!$address) {
            // Log detail untuk debugging jika alamat tidak ditemukan
            $userAddresses = Address::where('user_id', $user->id)->get(['id', 'nama_penerima', 'alamat_lengkap'])->toArray();
            $addressExists = Address::where('id', $request->alamat_id)->exists();
            $addressDetails = Address::find($request->alamat_id);

            Log::error('Address validation failed', [
                'requested_alamat_id' => $request->alamat_id,
                'alamat_id_type' => gettype($request->alamat_id),
                'user_id' => $user->id,
                'user_addresses' => $userAddresses,
                'address_exists_globally' => $addressExists,
                'address_details' => $addressDetails ? [
                    'id' => $addressDetails->id,
                    'user_id' => $addressDetails->user_id,
                    'nama_penerima' => $addressDetails->nama_penerima
                ] : null
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Alamat tidak valid atau tidak ditemukan',
                'debug_info' => [
                    'user_id' => $user->id,
                    'requested_address_id' => $request->alamat_id,
                    'user_addresses_count' => count($userAddresses),
                    'available_addresses' => $userAddresses,
                    'address_exists' => $addressExists,
                    'environment' => config('app.env')
                ]
            ], 400);
        }
        $requestedItems = collect($request->items);
        if ($requestedItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada item yang dipilih untuk checkout'
            ], 400);
        }

        try {
            DB::beginTransaction();

            $productIds = $requestedItems->pluck('product_id')->unique()->values();
            $products = Product::whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $variantIds = $requestedItems->pluck('product_variant_id')->filter()->unique()->values();
            $variants = collect();
            if ($variantIds->isNotEmpty()) {
                $variants = ProductVariant::whereIn('id', $variantIds)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');
            }

            // Validasi item keranjang (stok, dll)
            $subtotal = 0;
            $invalidItems = [];

            // Konversi format request items menjadi object mirip CartItem agar logic di bawah tetap berjalan
            $cartItems = $requestedItems->map(function ($item) use ($products, $variants) {
                $product = $products->get($item['product_id']);
                $variantId = $item['product_variant_id'] ?? null;
                $variant = $variantId ? $variants->get($variantId) : null;
                
                return (object) [
                    'produk_id' => $item['product_id'],
                    'product_variant_id' => $variantId,
                    'jumlah' => $item['jumlah'] ?? 1,
                    'product' => $product,
                    'variant' => $variant
                ];
            });

            foreach ($cartItems as $item) {
                /** @var Product|null $product */
                $product = $products->get($item->produk_id);
                /** @var ProductVariant|null $variant */
                $variant = $item->product_variant_id ? $variants->get($item->product_variant_id) : null;

                // Cek ketersediaan produk
                if (!$product || !$product->aktif) {
                    $invalidItems[] = [
                        'product_id' => $item->produk_id,
                        'reason' => 'Produk tidak tersedia'
                    ];
                    continue;
                }

                // Mencegah penjual membeli produknya sendiri
                if ((int) $product->penjual_id === (int) $user->id) {
                    $invalidItems[] = [
                        'product_id' => $item->produk_id,
                        'product_name' => $product->nama,
                        'reason' => 'Anda tidak dapat checkout produk dari toko Anda sendiri'
                    ];
                    continue;
                }

                if ($item->product_variant_id) {
                    if (!$variant || (int) $variant->product_id !== (int) $product->id || !$variant->aktif) {
                        $invalidItems[] = [
                            'product_id' => $item->produk_id,
                            'variant_id' => $item->product_variant_id,
                            'product_name' => $product->nama,
                            'reason' => 'Varian tidak tersedia'
                        ];
                        continue;
                    }

                    if ($variant->stok < $item->jumlah) {
                        $invalidItems[] = [
                            'product_id' => $item->produk_id,
                            'variant_id' => $item->product_variant_id,
                            'product_name' => $product->nama,
                            'variant_name' => $variant->nama,
                            'reason' => 'Stok varian tidak mencukupi',
                            'available' => $variant->stok,
                            'requested' => $item->jumlah
                        ];
                        continue;
                    }

                    $subtotal += $variant->harga * $item->jumlah;
                    continue;
                }

                $productHasActiveVariants = $product->variants()->where('aktif', true)->exists();
                if ($productHasActiveVariants) {
                    $invalidItems[] = [
                        'product_id' => $item->produk_id,
                        'product_name' => $product->nama,
                        'reason' => 'Produk ini memiliki varian aktif. Silakan pilih varian terlebih dahulu.'
                    ];
                    continue;
                }

                // Cek stok produk non-varian
                if ($product->stok < $item->jumlah) {
                    $invalidItems[] = [
                        'product_id' => $item->produk_id,
                        'product_name' => $product->nama,
                        'reason' => 'Stok tidak mencukupi',
                        'available' => $product->stok,
                        'requested' => $item->jumlah
                    ];
                    continue;
                }

                // Hitung subtotal
                $subtotal += $product->harga * $item->jumlah;
            }

            // Jika ada item tidak valid
            if (count($invalidItems) > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Beberapa item tidak valid',
                    'data' => [
                        'invalid_items' => $invalidItems
                    ]
                ], 400);
            }
            // Hitung biaya
            $biayaKirim = $request->biaya_kirim;
            $pajak = 0; // Sesuaikan jika ada pajak
            $total = $subtotal + $biayaKirim + $pajak;
            // Buat pesanan
            $order = Order::create([
                'user_id' => $user->id,
                'nomor_pesanan' => Order::generateOrderNumber(),
                'status' => 'menunggu',
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'menunggu',
                'alamat_id' => $address->id,
                'metode_pengiriman' => $request->metode_pengiriman,
                'biaya_kirim' => $biayaKirim,
                'subtotal' => $subtotal,
                'pajak' => $pajak,
                'total' => $total,
                'catatan' => $request->catatan
            ]);

            // Buat item pesanan
            foreach ($cartItems as $item) {
                /** @var Product $product */
                $product = $products->get($item->produk_id);
                /** @var ProductVariant|null $variant */
                $variant = $item->product_variant_id ? $variants->get($item->product_variant_id) : null;

                $unitPrice = $variant ? $variant->harga : $product->harga;

                // Buat item pesanan
                OrderItem::create([
                    'pesanan_id' => $order->id,
                    'produk_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'penjual_id' => $product->penjual_id,
                    'nama_produk' => $product->nama,
                    'nama_varian' => $variant?->nama,
                    'jumlah' => $item->jumlah,
                    'harga' => $unitPrice,
                    'subtotal' => $unitPrice * $item->jumlah
                ]);

                // PENGURANGAN STOK: varian diprioritaskan, fallback ke produk induk.
                if ($variant) {
                    $variant->stok -= $item->jumlah;
                    $variant->save();

                    $product->stok = max(0, $product->stok - $item->jumlah);
                    $product->save();
                    continue;
                }

                $product->stok -= $item->jumlah;
                $product->save();
            }

            // Hapus hanya item yang berhasil di-checkout dari keranjang
            $cart = Cart::where('user_id', $user->id)->first();
            if ($cart) {
                $cart->items()->where(function($query) use ($cartItems) {
                    foreach ($cartItems as $item) {
                        $query->orWhere(function($q) use ($item) {
                            $q->where('produk_id', $item->produk_id);
                            if ($item->product_variant_id) {
                                $q->where('product_variant_id', $item->product_variant_id);
                            } else {
                                $q->whereNull('product_variant_id');
                            }
                        });
                    }
                })->delete();
            }

            // Hapus cache keranjang
            Cache::forget('cart_' . $user->id);

            // Notifikasi untuk pelanggan
            $user->notifications()->create([
                'judul' => 'Pesanan Baru',
                'isi' => "Pesanan #{$order->nomor_pesanan} telah dibuat. Silakan lakukan pembayaran.",
                'jenis' => 'pesanan',
                'pesanan_id' => $order->id,
                'tautan' => '/pesanan/' . $order->id,
            ]);
            // Notifikasi untuk setiap penjual
            $sellerGroups = $cartItems->groupBy(function($item) {
                return $item->product ? $item->product->penjual_id : null;
            });
            foreach ($sellerGroups as $sellerId => $items) {
                $firstItem = $items instanceof \Illuminate\Support\Collection ? $items->first() : null;
                $seller = $firstItem?->product?->seller;
                if ($seller) {
                    $seller->notifications()->create([
                        'judul' => 'Pesanan Baru',
                        'isi' => "Pesanan baru #{$order->nomor_pesanan} dari {$user->name}.",
                        'jenis' => 'pesanan',
                        'pesanan_id' => $order->id,
                        'tautan' => '/pesanan/' . $order->id,
                    ]);
                }
            }

            // Send WhatsApp notification to sellers
            try {
                $this->whatsappService->sendOrderNotificationToSeller($order, 'new_order');
            } catch (\Exception $e) {
                Log::warning('Failed to send WhatsApp notification to seller', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
                // Don't fail the checkout if WhatsApp fails
            }

            // Buat pembayaran DOKU
            $paymentUrl = null;
            $paymentId = null;

            if ($request->has('payment_method')) {
                try {
                    // Data untuk DOKU
                    $paymentData = [
                        'external_id' => 'ORDER_' . $order->id . '_' . time(),
                        'amount' => $order->total,
                        'description' => 'Pembayaran untuk Pesanan #' . $order->nomor_pesanan,
                        'customer_name' => $user->name,
                        'customer_email' => $user->email,
                        'customer_phone' => $user->phone ?? '',
                        'payment_method' => $request->payment_method,
                        'payment_channel' => $request->payment_channel,
                        'success_redirect_url' => config('app.url') . '/payment/success?order_id=' . $order->id,
                        'failure_redirect_url' => config('app.url') . '/payment/failed?order_id=' . $order->id,
                    ];

                    // Buat checkout di DOKU
                    $dokuResponse = $this->dokuService->createPayment($paymentData);

                    if ($dokuResponse['success']) {
                        // Simpan payment ke database
                        $payment = Payment::create([
                            'payment_id' => 'PAY_' . time() . '_' . Str::random(6),
                            'order_id' => $order->id,
                            'invoice_id' => $dokuResponse['data']['invoice_id'],
                            'external_id' => $dokuResponse['data']['external_id'],
                            'payment_method' => $request->payment_method ?? 'mixed',
                            'payment_channel' => $request->payment_channel ?? '',
                            'amount' => $order->total,
                            'status' => Payment::STATUS_PENDING,
                            'invoice_url' => $dokuResponse['data']['payment_url'],
                            'expired_at' => $dokuResponse['data']['expired_at'],
                        ]);

                        $paymentUrl = $payment->invoice_url;
                        $paymentId = $payment->uuid;

                        Log::info('Payment created for order', [
                            'order_id' => $order->id,
                            'payment_id' => $payment->uuid,
                            'invoice_url' => $paymentUrl
                        ]);
                    } else {
                        Log::error('Failed to create DOKU payment', [
                            'order_id' => $order->id,
                            'error' => $dokuResponse['error']
                        ]);
                        // Tetap lanjutkan checkout meskipun payment gagal dibuat
                        // User bisa membuat payment manual nanti
                    }
                } catch (\Exception $paymentError) {
                    Log::error('Payment creation error during checkout', [
                        'order_id' => $order->id,
                        'error' => $paymentError->getMessage()
                    ]);
                    // Tetap lanjutkan checkout
                }
            }

            DB::commit();

            $order->load(['address', 'orderItems', 'orderItems.product', 'orderItems.seller']);

            // Prepare response data
            $responseData = [
                'order' => new OrderResource($order),
                'payment_url' => $paymentUrl,
                'payment_id' => $paymentId,
                'requires_payment' => true
            ];

            return response()->json([
                'success' => true,
                'message' => 'Checkout berhasil',
                'data' => $responseData
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            // Log error untuk debugging
            Log::error('Checkout failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'cart_id' => $cart->id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Checkout gagal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Membatalkan pesanan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $orderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelOrder(Request $request, $orderId)
    {
        $user = $request->user();

        // Find order that belongs to user
        $order = Order::where('id', $orderId)
                     ->where('user_id', $user->id)
                     ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }
        // Cek status pesanan
        if ($order->status !== 'menunggu') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dapat dibatalkan dengan status saat ini'
            ], 400);
        }

        try {
            DB::beginTransaction();

                        // Refund if already paid
            if ($order->status_pembayaran === 'dibayar') {
                $user->saldo += $order->total;
                $user->save();
                
                $user->notifications()->create([
                    'judul' => 'Dana Dikembalikan (Refund)',
                    'isi' => "Pesanan #{$order->nomor_pesanan} dibatalkan. Dana sebesar Rp " . number_format($order->total, 0, ',', '.') . " telah dikembalikan ke saldo Anda.",
                    'jenis' => 'wallet',
                    'tautan' => '/wallet'
                ]);
            }

            // Update status
            $order->status = 'dibatalkan';
            $order->status_pembayaran = 'dibatalkan';
            $order->save();

            // Kembalikan stok produk - PENTING: stok dikembalikan saat pesanan dibatalkan
            foreach ($order->orderItems as $item) {
                $product = Product::find($item->produk_id);
                if ($product) {
                    if ($item->product_variant_id) {
                        $variant = \App\Models\ProductVariant::find($item->product_variant_id);
                        if ($variant) {
                            $variant->stok += $item->jumlah;
                            $variant->save();
                        }
                    }
                    $product->stok += $item->jumlah;
                    $product->save();
                }
            }
            // Notifikasi untuk pelanggan
            $user->notifications()->create([
                'judul' => 'Pesanan Dibatalkan',
                'isi' => "Pesanan #{$order->nomor_pesanan} telah dibatalkan.",
                'jenis' => 'pesanan',
                'pesanan_id' => $order->id,
                'tautan' => '/pesanan/' . $order->id,
            ]);
            // Notifikasi untuk penjual
            $sellerIds = $order->orderItems->pluck('penjual_id')->unique();
            foreach ($sellerIds as $sellerId) {
                $seller = \App\Models\User::find($sellerId);
                if ($seller) {
                    $seller->notifications()->create([
                        'judul' => 'Pesanan Dibatalkan',
                        'isi' => "Pesanan #{$order->nomor_pesanan} telah dibatalkan oleh pembeli.",
                        'jenis' => 'pesanan',
                        'pesanan_id' => $order->id,
                        'tautan' => '/pesanan/' . $order->id,
                    ]);
                }
            }

            // Send WhatsApp cancellation notification to sellers
            try {
                $this->whatsappService->sendOrderCancellationToSeller($order);
            } catch (\Exception $e) {
                Log::warning('Failed to send WhatsApp cancellation notification to seller', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
            }

            DB::commit();

            $order->load(['address', 'orderItems', 'orderItems.product', 'orderItems.seller']);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibatalkan',
                'data' => new OrderResource($order)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Cancel order failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengubah status pesanan (untuk penjual).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $orderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|string|in:menunggu,dibayar,selesai,dibatalkan'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Find order
        $order = Order::with('orderItems')
                     ->where('id', $orderId)
                     ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }

        // Pastikan pengguna adalah penjual yang terkait dengan pesanan
        $isSellerInvolved = $order->orderItems->contains('penjual_id', $user->id);

        // Check admin role using relationships
        $hasAdminRole = $user->roles()->where('name', 'admin')->exists();

        if (!$isSellerInvolved && !$hasAdminRole) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengubah status pesanan ini'
            ], 403);
        }

        // Validasi perubahan status
        $currentStatus = $order->status;
        $newStatus = $request->status;

        $validTransitions = [
            'menunggu' => ['dibayar', 'dibatalkan'],
            'dibayar' => ['selesai', 'dibatalkan'],
            'selesai' => [],
            'dibatalkan' => []
        ];

        // Jika status saat ini tidak ada dalam array transisi, buat array kosong
        $allowedTransitions = $validTransitions[$currentStatus] ?? [];

        if (!in_array($newStatus, $allowedTransitions)) {
            return response()->json([
                'success' => false,
                'message' => "Perubahan status dari '$currentStatus' ke '$newStatus' tidak valid"
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Update status
            $order->status = $newStatus;

            // Jika status dibayar, update status pembayaran
            if ($newStatus === 'dibayar') {
                $order->status_pembayaran = 'dibayar';
            }

            // Jika dibatalkan, kembalikan stok & refund
            if ($newStatus === 'dibatalkan') {
                // Refund if already paid
                if ($order->status_pembayaran === 'dibayar') {
                    $buyer = $order->user;
                    if ($buyer) {
                        $buyer->saldo += $order->total;
                        $buyer->save();
                        
                        $buyer->notifications()->create([
                            'judul' => 'Dana Dikembalikan (Refund)',
                            'isi' => "Pesanan #{$order->nomor_pesanan} dibatalkan oleh penjual. Dana sebesar Rp " . number_format($order->total, 0, ',', '.') . " telah dikembalikan ke saldo Anda.",
                            'jenis' => 'wallet',
                            'tautan' => '/wallet'
                        ]);
                    }
                }
                $order->status_pembayaran = 'dibatalkan';

                // Kembalikan stok produk
                foreach ($order->orderItems as $item) {
                    if ($item->penjual_id === $user->id || $hasAdminRole) {
                        $product = Product::find($item->produk_id);
                        if ($product) {
                            if ($item->product_variant_id) {
                                $variant = \App\Models\ProductVariant::find($item->product_variant_id);
                                if ($variant) {
                                    $variant->stok += $item->jumlah;
                                    $variant->save();
                                }
                            }
                            $product->stok += $item->jumlah;
                            $product->save();
                        }
                    }
                }
            }

            $order->save();

            // Notifikasi untuk pembeli
            $buyer = $order->user;
            if ($buyer) {
                $statusLabels = [
                    'menunggu' => 'menunggu pembayaran',
                    'dibayar' => 'telah dibayar dan dikonfirmasi',
                    'selesai' => 'telah selesai',
                    'dibatalkan' => 'telah dibatalkan oleh penjual'
                ];

                // Pastikan status ada di array sebelum mengakses
                $statusMessage = isset($statusLabels[$newStatus]) ? $statusLabels[$newStatus] : $newStatus;

                $buyer->notifications()->create([
                    'judul' => 'Status Pesanan Berubah',
                    'isi' => "Pesanan #{$order->nomor_pesanan} {$statusMessage}.",
                    'jenis' => 'pesanan',
                    'pesanan_id' => $order->id,
                    'tautan' => '/pesanan/' . $order->id,
                ]);
            }

            DB::commit();

            $order->load(['address', 'orderItems', 'orderItems.product', 'orderItems.seller']);

            return response()->json([
                'success' => true,
                'message' => 'Status pesanan berhasil diperbarui',
                'data' => new OrderResource($order)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Update order status failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menandai pesanan sebagai selesai (untuk pembeli).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $orderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function completeOrder(Request $request, $orderId)
    {
        $user = $request->user();

        // Find order that belongs to user
        $order = Order::where('id', $orderId)
                     ->where('user_id', $user->id)
                     ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan'
            ], 404);
        }
        // Cek status pesanan
        if ($order->status !== 'dibayar') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya pesanan dengan status dibayar yang dapat ditandai selesai'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Update status
            $order->status = 'selesai';
            $order->tanggal_selesai = now();
            $order->save();

            // RELEASE ESCROW FUNDS TO SELLERS
            $sellerSubtotals = [];
            foreach ($order->orderItems as $item) {
                if (!isset($sellerSubtotals[$item->penjual_id])) {
                    $sellerSubtotals[$item->penjual_id] = 0;
                }
                $sellerSubtotals[$item->penjual_id] += $item->subtotal;
            }

            foreach ($sellerSubtotals as $sellerId => $amount) {
                $seller = \App\Models\User::find($sellerId);
                if ($seller) {
                    $seller->saldo += $amount;
                    $seller->save();

                    $seller->notifications()->create([
                        'judul' => 'Dana Penjualan Masuk',
                        'isi' => "Dana sebesar Rp " . number_format($amount, 0, ',', '.') . " dari pesanan #{$order->nomor_pesanan} telah masuk ke saldo Anda.",
                        'jenis' => 'wallet',
                        'tautan' => '/wallet'
                    ]);
                }
            }

            // Notifikasi untuk pembeli
            $user->notifications()->create([
                'judul' => 'Pesanan Selesai',
                'isi' => "Terima kasih telah berbelanja! Pesanan #{$order->nomor_pesanan} telah selesai.",
                'jenis' => 'pesanan',
                'pesanan_id' => $order->id,
                'tautan' => '/pesanan/' . $order->id,
            ]);
            // Notifikasi untuk penjual
            $sellerIds = $order->orderItems->pluck('penjual_id')->unique();
            foreach ($sellerIds as $sellerId) {
                $seller = \App\Models\User::find($sellerId);
                if ($seller) {
                    $seller->notifications()->create([
                        'judul' => 'Pesanan Selesai',
                        'isi' => "Pembeli telah menerima dan menyelesaikan pesanan #{$order->nomor_pesanan}.",
                        'jenis' => 'pesanan',
                        'pesanan_id' => $order->id,
                        'tautan' => '/pesanan/' . $order->id,
                    ]);
                }
            }

            // Send WhatsApp completion notification to sellers
            try {
                $this->whatsappService->sendOrderCompletionToSeller($order);
            } catch (\Exception $e) {
                Log::warning('Failed to send WhatsApp completion notification to seller', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage()
                ]);
            }

            DB::commit();

            $order->load(['address', 'orderItems', 'orderItems.product', 'orderItems.seller']);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil ditandai selesai',
                'data' => new OrderResource($order)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Complete order failed: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyelesaikan pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan daftar pesanan untuk penjual.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sellerOrders(Request $request)
    {
        try {
            // Cancel expired orders before fetching list for seller
            app(\App\Services\OrderExpirationService::class)->cancelExpiredManualOrders();

            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Check if user has seller role
            if (!$user->isSeller()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Access denied. Only sellers can view orders.',
                    'user_role' => $user->getPrimaryRole(),
                    'user_roles' => $user->roles()->pluck('name')->toArray()
                ], 403);
            }

            // Optimized query: Get orders with seller's items only
            // Select only needed columns to keep payload small
            $query = Order::select([
                           'id', 'user_id', 'nomor_pesanan', 'status',
                           'metode_pembayaran', 'status_pembayaran',
                           'alamat_id', 'metode_pengiriman', 'biaya_kirim',
                           'subtotal', 'pajak', 'total', 'catatan',
                           'created_at', 'updated_at'
                       ])
                       ->whereHas('orderItems', function($q) use ($user) {
                           $q->where('penjual_id', $user->id);
                       })
                       ->with([
                           'user:id,name,email',
                           'address:id,nama_penerima,telepon,alamat_lengkap,kecamatan,kota,provinsi,kode_pos',
                           'orderItems' => function($q) use ($user) {
                               // Only load items belonging to this seller
                               $q->where('penjual_id', $user->id)
                                 ->select('id','pesanan_id','produk_id','product_variant_id','penjual_id','nama_produk','nama_varian','jumlah','harga','subtotal')
                                 ->with('product:id,nama,gambar,harga');
                           },
                           // Only load latest payment with minimal columns (no xendit_response blob)
                           'payment' => function($q) {
                               $q->select('id','order_id','status','payment_method','payment_channel','expired_at');
                           }
                       ]);

            // Filter berdasarkan status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan status pembayaran
            if ($request->has('status_pembayaran')) {
                $query->where('status_pembayaran', $request->status_pembayaran);
            }

            // Filter berdasarkan tanggal
            if ($request->has('tanggal_dari') && $request->has('tanggal_sampai')) {
                $query->whereBetween('created_at', [
                    $request->tanggal_dari . ' 00:00:00',
                    $request->tanggal_sampai . ' 23:59:59'
                ]);
            }

            // Pengurutan
            $sortField = $request->sort_by ?? 'created_at';
            $sortDirection = $request->sort_direction ?? 'desc';

            $allowedSortFields = ['created_at', 'total', 'status'];

            if (in_array($sortField, $allowedSortFields)) {
                $query->orderBy($sortField, $sortDirection);
            }

            // Paginasi - default 5 per page to keep response lightweight
            $perPage = min((int) ($request->per_page ?? 5), 20);
            $orders = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Internal server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**


    /**
     * Check and cancel expired orders.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkExpiredOrders(OrderExpirationService $orderExpirationService)
    {
        try {
            $result = $orderExpirationService->cancelExpiredManualOrders();

            return response()->json([
                'success' => true,
                'message' => "Cancelled {$result['cancelled_count']} expired orders",
                'cancelled_count' => $result['cancelled_count']
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking expired orders: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to check expired orders',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify payment proof and update payment status to 'dibayar'
     *
     * @param Request $request
     * @param int $orderId
     * @return \Illuminate\Http\JsonResponse
     */


    /**
     * Generate courier chat template for buyer
     *
     * @param Request $request
     * @param int $orderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCourierChatTemplate(Request $request, $orderId)
    {
        try {
            $user = $request->user();

            // Find order that belongs to user
            $order = Order::where('id', $orderId)
                         ->where('user_id', $user->id)
                         ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan'
                ], 404);
            }

            if (!$this->canContactCourier($order, (int) $user->id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Template chat kurir tersedia setelah bukti pembayaran valid atau pembayaran terverifikasi.'
                ], 400);
            }

            // Generate courier chat template
            $courierChatTemplate = $this->whatsappService->generateCourierChatTemplate($order);

            return response()->json([
                'success' => true,
                'message' => 'Template chat kurir berhasil dibuat',
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->nomor_pesanan,
                    'courier_chat_template' => $courierChatTemplate,
                    'instructions' => 'Copy template di atas dan kirim ke kurir untuk proses pengiriman'
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat template chat kurir: ' . $e->getMessage()
            ], 500);
        }
    }
}


