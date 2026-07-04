<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'orderItems.seller', 'address']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pesanan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('status_pembayaran', $request->payment_status);
        }

        // Filter by store (penjual_id)
        if ($request->filled('seller_id')) {
            $query->whereHas('orderItems', function ($q) use ($request) {
                $q->where('penjual_id', $request->seller_id);
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(15);

        $statuses = ['menunggu', 'dibayar', 'selesai', 'dibatalkan'];
        $paymentStatuses = ['pending', 'paid', 'expired', 'failed'];
        
        // Ambil daftar penjual yang memiliki pesanan
        $sellers = \App\Models\User::whereIn('id', \App\Models\OrderItem::select('penjual_id')->distinct())->get();

        return view('admin.orders.index', compact('orders', 'statuses', 'paymentStatuses', 'sellers'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'orderItems.product', 'orderItems.seller', 'address', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,dibayar,selesai,dibatalkan',
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status_pembayaran' => 'required|in:menunggu,menunggu_verifikasi,dibayar,gagal,dibatalkan',
        ]);

        $order->update(['status_pembayaran' => $validated['status_pembayaran']]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}

