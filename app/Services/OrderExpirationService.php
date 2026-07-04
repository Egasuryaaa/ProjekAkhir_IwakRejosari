<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Collection;

class OrderExpirationService
{
    /**
     * Ambil daftar order manual yang melewati batas pembayaran.
     */
    public function getExpiredManualOrders(): Collection
    {
        return Order::where('status', 'menunggu')
            ->where('metode_pembayaran', 'manual')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->get();
    }

    /**
     * Batalkan semua order yang sudah expired (Manual maupun Gateway DOKU).
     *
     * @return array{cancelled_count:int,cancelled_orders:array<int,array{order_id:int,nomor_pesanan:string,payment_deadline:mixed}>}
     */
    public function cancelExpiredManualOrders(): array
    {
        // 1. Get manual expired orders
        $expiredManualOrders = $this->getExpiredManualOrders();

        // 2. Get DOKU expired orders (from payments table)
        $expiredDokuOrders = Order::where('status', 'menunggu')
            ->whereHas('payment', function($q) {
                $q->whereNotNull('expired_at')
                  ->where('expired_at', '<', now());
            })
            ->get();

        $expiredOrders = $expiredManualOrders->concat($expiredDokuOrders)->unique('id');

        $cancelledCount = 0;
        $cancelledOrders = [];

        foreach ($expiredOrders as $order) {
            $order->cancelDueToTimeout();
            
            // If it's a DOKU order, we should also mark the payment as expired
            $payment = $order->payment;
            if ($payment && $payment->status === 'pending') {
                $payment->status = 'expired';
                $payment->save();
            }

            $cancelledCount++;

            $cancelledOrders[] = [
                'order_id' => $order->id,
                'nomor_pesanan' => $order->nomor_pesanan,
                'payment_deadline' => $order->payment_deadline ?? ($payment ? $payment->expired_at : null),
            ];
        }

        return [
            'cancelled_count' => $cancelledCount,
            'cancelled_orders' => $cancelledOrders,
        ];
    }
}
