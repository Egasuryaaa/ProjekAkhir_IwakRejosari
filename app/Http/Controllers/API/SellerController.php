<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Appointment;
use App\Models\Review;
use App\Models\Withdrawal;
use Carbon\Carbon;

class SellerController extends Controller
{
    /**
     * Mendapatkan data dashboard untuk penjual.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function dashboard(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user->isSeller()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }

            // Hitung pendapatan kotor (hanya cair jika sudah > 3 hari sejak dibayar ATAU sudah direview pembeli)
            $orderRevenue = OrderItem::where('penjual_id', $user->id)
                                   ->whereHas('order', function($q) {
                                       $q->where('status_pembayaran', 'dibayar');
                                   })
                                   ->where(function($q) {
                                       $q->whereHas('order', function($q2) {
                                           $q2->where('updated_at', '<=', now()->subDays(3));
                                       })
                                       ->orWhereHas('review');
                                   })
                                   ->sum('subtotal');
            $dpRevenue = Appointment::where('user_id', $user->id)
                                   ->where('dp_status', 'paid')
                                   ->sum('dp_amount');

            $totalRevenue = $orderRevenue + $dpRevenue;

            $withdrawnAmount = Withdrawal::where('penjual_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->sum('amount');

            $availableBalance = max(0, $totalRevenue - $withdrawnAmount);

            // Sinkronisasi saldo user agar balance saat checkout sinkron dengan dana seller
            if ($user->saldo != $availableBalance) {
                $user->saldo = $availableBalance;
                $user->save();
            }

            // Hitung jumlah pesanan
            $orderCount = Order::whereHas('orderItems', function($q) use ($user) {
                $q->where('penjual_id', $user->id);
            })->count();

            // Hitung jumlah produk
            $productCount = Product::where('penjual_id', $user->id)->count();

            // Hitung jumlah produk stok habis
            $outOfStockCount = Product::where('penjual_id', $user->id)
                                    ->where('stok', 0)
                                    ->count();

            // Hitung rating rata-rata
            $avgRating = Review::whereHas('product', function($q) use ($user) {
                               $q->where('penjual_id', $user->id);
                           })
                           ->avg('rating');

            $avgRating = round($avgRating ?: 0, 1);

            // Hitung jumlah ulasan yang belum dibalas
            $unrepliedReviews = Review::whereHas('product', function($q) use ($user) {
                                     $q->where('penjual_id', $user->id);
                                 })
                                 ->doesntHave('reviewReply')
                                 ->count();



            Log::info('Unreplied reviews calculated: ' . $unrepliedReviews);

            // Hitung jumlah pesanan berdasarkan status
            $orderStats = Order::whereHas('orderItems', function($q) use ($user) {
                $q->where('penjual_id', $user->id);
            })
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();
            Log::info('Order stats calculated');

            // Lengkapi dengan status yang kosong
            foreach (['menunggu', 'dibayar', 'selesai', 'dibatalkan'] as $status) {
                if (!isset($orderStats[$status])) {
                    $orderStats[$status] = 0;
                }
            }

            // Dapatkan data penjualan 7 hari terakhir
            $salesData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i)->format('Y-m-d');
                $dailySales = OrderItem::where('penjual_id', $user->id)
                                     ->whereHas('order', function($q) use ($date) {
                                         $q->where('status_pembayaran', 'dibayar')
                                           ->whereDate('created_at', $date);
                                     })
                                     ->sum('subtotal');

                $salesData[] = [
                    'date' => Carbon::now()->subDays($i)->format('d M'),
                    'sales' => $dailySales
                ];
            }
            Log::info('Sales data calculated');

            // Dapatkan pesanan terbaru - Gunakan struktur yang persis sama dengan tab Pesanan
            // Ditambah properti custom agar tidak merusak aplikasi Flutter yang lama
            $latestOrders = Order::select([
                               'id', 'user_id', 'nomor_pesanan', 'status',
                               'metode_pembayaran', 'status_pembayaran',
                               'alamat_id', 'total', 'created_at', 'updated_at'
                           ])
                           ->whereHas('orderItems', function($q) use ($user) {
                               $q->where('penjual_id', $user->id);
                           })
                           ->with([
                               'user:id,name,email',
                               'address:id,nama_penerima,alamat_lengkap,provinsi,kota',
                               'orderItems' => function($q) use ($user) {
                                   $q->where('penjual_id', $user->id)
                                     ->select('id','pesanan_id','produk_id','penjual_id','nama_produk','jumlah','harga','subtotal')
                                     ->with('product:id,nama,gambar,harga');
                               },
                               'payment' => function($q) {
                                   $q->select('id','order_id','status','payment_method','payment_channel');
                               }
                           ])
                           ->latest('created_at')
                           ->take(5)
                           ->get()
                       ->map(function($order) {
                           $array = $order->toArray();
                           
                           // Fallback properties for Flutter compatibility
                           $firstItem = $order->orderItems->first();
                           $array['order_id'] = $order->id;
                           $array['order_number'] = $order->nomor_pesanan;
                           $array['product_name'] = $firstItem ? $firstItem->nama_produk : 'Produk';
                           $array['customer_name'] = $order->user ? $order->user->name : 'Pembeli';
                           $array['status_text'] = \App\Models\Order::$statuses[$order->status] ?? $order->status;
                           $array['quantity'] = $firstItem ? $firstItem->jumlah : 1;
                           $array['price'] = $firstItem ? $firstItem->harga : 0;
                           $array['subtotal'] = $order->total_amount ?? $order->total ?? 0;
                           $array['formatted_subtotal'] = 'Rp ' . number_format($array['subtotal'], 0, ',', '.');
                           
                           return $array;
                       });
            Log::info('Latest orders calculated');

            // Dapatkan informasi toko untuk seller (second instance)
            // Note: Ini adalah informasi toko (alamat fisik), bukan alamat pengiriman
            $storeInfo = [
                'store_name' => $user->nama_toko ?? 'Belum diatur',
                'store_address' => [
                    'full_address' => $user->alamat ?? 'Belum diatur',
                    'city' => $user->kota ?? 'Belum diatur',
                    'province' => $user->provinsi ?? 'Belum diatur',
                    'note' => 'Alamat fisik toko yang dapat dikunjungi pembeli'
                ],
                'phone' => $user->phone ?? 'Belum diatur',
                'description' => $user->deskripsi ?? 'Belum ada deskripsi',
                'opening_hours' => [
                    'open' => $user->jam_buka ?? 'Belum diatur',
                    'close' => $user->jam_tutup ?? 'Belum diatur'
                ],
                'bank_name' => $user->bank_name ?? '',
                'account_number' => $user->account_number ?? '',
                'account_holder_name' => $user->account_holder_name ?? '',
                'is_active' => $user->active ?? true,
                'profile_complete' => !empty($user->nama_toko) && !empty($user->alamat) && !empty($user->phone)
            ];
            Log::info('Store info prepared for seller (second instance)');

            Log::info('Seller dashboard data prepared successfully');

            return response()->json([
                'success' => true,
                'data' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'nama_toko' => $user->nama_toko,
                    'avatar' => $user->avatar,
                    'total_revenue' => $totalRevenue,
                    'available_balance' => $availableBalance,
                    'formatted_total_revenue' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
                    'formatted_available_balance' => 'Rp ' . number_format($availableBalance, 0, ',', '.'),
                    'order_count' => $orderCount,
                    'product_count' => $productCount,
                    'out_of_stock_count' => $outOfStockCount,
                    'avg_rating' => $avgRating,
                    'unreplied_reviews' => $unrepliedReviews,
                    'order_stats' => $orderStats,
                    'sales_data' => $salesData,
                    'latest_orders' => $latestOrders,
                    'withdrawals_history' => Withdrawal::where('penjual_id', $user->id)->orderBy('created_at', 'desc')->get(),
                    'store_info' => array_merge($storeInfo, ['avatar' => $user->avatar])
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error in seller dashboard: ' . $e->getMessage());
            Log::error('File: ' . $e->getFile() . ' Line: ' . $e->getLine());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get store information for the authenticated seller.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getStoreInfo(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user->isSeller()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only sellers can access store information.'
                ], 403);
            }

            // Get seller store information - same format as SellerInfoController
            $storeInfo = [
                'nama_toko' => $user->nama_toko ?: $user->name,
                'telepon' => $user->telepon ?: $user->phone,
                'alamat' => $user->alamat,
                'kota' => $user->kota,
                'provinsi' => $user->provinsi,
                'deskripsi' => $user->deskripsi,
                'jam_buka' => $user->jam_buka,
                'jam_tutup' => $user->jam_tutup,
                'active' => (bool) $user->active,
                'avatar' => $user->avatar,
                'bank_account' => [
                    'bank_name' => $user->bank_name,
                    'account_number' => $user->account_number,
                    'account_holder_name' => $user->account_holder_name,
                ],
                'created_at' => $user->created_at
            ];

            return response()->json([
                'success' => true,
                'message' => 'Store information retrieved successfully',
                'data' => $storeInfo,
                'meta' => [
                    'type' => 'store_info',
                    'context' => 'seller_store_address',
                    'description' => 'Alamat toko untuk kunjungan langsung dan informasi lokasi toko'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting seller store info: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve store information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update seller bank account information.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateBankAccount(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user->isSeller()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Only sellers can update bank account information.'
                ], 403);
            }

            $request->validate([
                'bank_name' => 'required|string|max:100',
                'account_number' => 'required|string|max:50',
                'account_holder_name' => 'required|string|max:100',
            ]);

            $user->update([
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'account_holder_name' => $request->account_holder_name,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Bank account information updated successfully',
                'data' => [
                    'bank_name' => $user->bank_name,
                    'account_number' => $user->account_number,
                    'account_holder_name' => $user->account_holder_name,
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating seller bank account: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update bank account information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Request withdrawal for seller
     */
    public function withdraw(Request $request)
    {
        $user = $request->user();

        if (!$user->isSeller()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'bank_name' => 'required|string',
            'account_number' => 'required|string',
            'account_name' => 'required|string',
        ]);

        // Get KTP name from RoleUpgradeRequest
        $upgradeRequest = \App\Models\RoleUpgradeRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->first();

        $ktpName = $upgradeRequest ? $upgradeRequest->nama_lengkap : $user->name;

        if (strtolower(trim($request->account_name)) !== strtolower(trim($ktpName))) {
            return response()->json([
                'success' => false,
                'message' => "Nama rekening harus sama dengan nama KTP yang didaftarkan ({$ktpName})."
            ], 400);
        }

        $orderRevenue = OrderItem::where('penjual_id', $user->id)
                               ->whereHas('order', function($q) {
                                   $q->where('status_pembayaran', 'dibayar');
                               })
                               ->where(function($q) {
                                   $q->whereHas('order', function($q2) {
                                       $q2->where('updated_at', '<=', now()->subDays(3));
                                   })
                                   ->orWhereHas('review');
                               })
                               ->sum('subtotal');

        $dpRevenue = Appointment::where('user_id', $user->id)
                               ->where('dp_status', 'paid')
                               ->sum('dp_amount');

        $totalRevenue = $orderRevenue + $dpRevenue;

        $withdrawnAmount = Withdrawal::where('penjual_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->sum('amount');

        $availableBalance = max(0, $totalRevenue - $withdrawnAmount);

        if ($request->amount > $availableBalance) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi untuk penarikan ini.'
            ], 400);
        }

        // Update saldo column to reflect the withdrawal
        $user->saldo = $availableBalance - $request->amount;
        $user->save();

        $withdrawal = Withdrawal::create([
            'penjual_id' => $user->id,
            'amount' => $request->amount,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan penarikan saldo berhasil dikirim.',
            'data' => $withdrawal
        ]);
    }
}


