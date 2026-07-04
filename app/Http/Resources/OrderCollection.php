<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class OrderCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function ($order) {
                return [
                    'id' => $order->id,
                    'nomor_pesanan' => $order->nomor_pesanan,
                    'status' => $order->status,
                    'status_label' => $this->getStatusLabel($order->status),
                    'metode_pembayaran' => $order->metode_pembayaran,
                    'metode_pembayaran_label' => $order->metode_pembayaran_label,
                    'status_pembayaran' => $order->status_pembayaran,
                    'total' => $order->total,
                    'total_formatted' => 'Rp ' . number_format($order->total, 0, ',', '.'),
                    'tanggal_pesan' => $order->created_at->format('Y-m-d H:i:s'),
                    'tanggal_pesan_formatted' => $order->created_at->translatedFormat('d F Y H:i'),
                    'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                    'items_count' => $order->orderItems->count(),
                    'can_contact_courier' => $order->status_pembayaran === 'dibayar',
                    'order_items' => $order->orderItems->map(function($item) {
                        return [
                            'id' => $item->id,
                            'produk_id' => $item->produk_id,
                            'nama_produk' => $item->nama_produk,
                            'nama_varian' => $item->nama_varian,
                            'jumlah' => $item->jumlah,
                            'subtotal' => $item->subtotal,
                            'has_review' => \App\Models\Review::where('item_pesanan_id', $item->id)->exists(),
                            'product' => $item->relationLoaded('product') && $item->product ? [
                                'id' => $item->product->id,
                                'nama' => $item->product->nama,
                                'gambar' => $item->product->gambar
                            ] : null
                        ];
                    }),
                    'has_more_items' => $order->orderItems->count() > 2
                ];
            }),
            'pagination' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage(),
                'links' => [
                    'next' => $this->nextPageUrl(),
                    'prev' => $this->previousPageUrl(),
                    'first' => $this->url(1),
                    'last' => $this->url($this->lastPage())
                ]
            ]
        ];
    }

    /**
     * Get human-readable status label.
     *
     * @param string $status
     * @return string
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
}
