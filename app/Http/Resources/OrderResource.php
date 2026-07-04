<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'nomor_pesanan' => $this->nomor_pesanan,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel(),
            'metode_pembayaran' => $this->metode_pembayaran,
            'metode_pembayaran_label' => $this->getPaymentMethodLabel(),
            'status_pembayaran' => $this->status_pembayaran,
            'status_pembayaran_label' => $this->getPaymentStatusLabel(),
            'metode_pengiriman' => $this->metode_pengiriman,
            'subtotal' => $this->subtotal,
            'subtotal_formatted' => 'Rp ' . number_format($this->subtotal, 0, ',', '.'),
            'biaya_kirim' => $this->biaya_kirim,
            'biaya_kirim_formatted' => 'Rp ' . number_format($this->biaya_kirim, 0, ',', '.'),
            'pajak' => $this->pajak,
            'pajak_formatted' => 'Rp ' . number_format($this->pajak, 0, ',', '.'),
            'total' => $this->total,
            'total_formatted' => 'Rp ' . number_format($this->total, 0, ',', '.'),
            'catatan' => $this->catatan,
            'tanggal_pesan' => $this->created_at->format('Y-m-d H:i:s'),
            'tanggal_pesan_formatted' => $this->created_at->translatedFormat('d F Y H:i'),
            'tanggal_selesai' => $this->tanggal_selesai ? $this->tanggal_selesai->format('Y-m-d H:i:s') : null,
            'tanggal_selesai_formatted' => $this->tanggal_selesai ? $this->tanggal_selesai->translatedFormat('d F Y H:i') : null,
            'payment_deadline' => $this->payment_deadline ? $this->payment_deadline->format('Y-m-d H:i:s') : null,
            'payment_deadline_formatted' => $this->payment_deadline ? $this->payment_deadline->translatedFormat('d F Y H:i') : null,

            // User/Pembeli
            'user' => $this->whenLoaded('user', function() {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                    'phone' => $this->user->phone
                ];
            }),

            // Alamat pengiriman
            'address' => $this->whenLoaded('address', function() {
                return [
                    'id' => $this->address->id,
                    'nama_penerima' => $this->address->nama_penerima,
                    'telepon' => $this->address->telepon,
                    'alamat_lengkap' => $this->address->alamat_lengkap,
                    'provinsi' => $this->address->provinsi,
                    'kota' => $this->address->kota,
                    'kecamatan' => $this->address->kecamatan,
                    'kelurahan' => $this->address->kelurahan,
                    'kode_pos' => $this->address->kode_pos,
                    'alamat_utama' => (bool) $this->address->alamat_utama,
                    'catatan_alamat' => $this->address->catatan_alamat
                ];
            }),

            // Order items
            'items' => $this->whenLoaded('orderItems', function() {
                return $this->orderItems->map(function($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->produk_id,
                        'product_variant_id' => $item->product_variant_id,
                        'seller_id' => $item->penjual_id,
                        'nama_produk' => $item->nama_produk,
                        'nama_varian' => $item->nama_varian,
                        'jumlah' => $item->jumlah,
                        'harga' => $item->harga,
                        'harga_formatted' => 'Rp ' . number_format($item->harga, 0, ',', '.'),
                        'subtotal' => $item->subtotal,
                        'subtotal_formatted' => 'Rp ' . number_format($item->subtotal, 0, ',', '.'),
                        'product' => $item->product ? [
                            'id' => $item->product->id,
                            'nama' => $item->product->nama,
                            'gambar' => $item->product->gambar,
                            'jenis_ikan' => $item->product->jenis_ikan
                        ] : null,
                        'seller' => $item->seller ? [
                            'id' => $item->seller->id,
                            'name' => $item->seller->name
                        ] : null
                    ];
                });
            }),

            // Informasi pembayaran
            'payments' => $this->whenLoaded('payments', function() {
                return $this->payments->map(function($payment) {
                    $extraData = [];
                    if (!empty($payment->xendit_response)) {
                        $decoded = json_decode($payment->xendit_response, true);
                        if (is_array($decoded)) {
                            if (isset($decoded['virtual_account'])) {
                                $extraData['virtual_account'] = $decoded['virtual_account'];
                            }
                            if (isset($decoded['payment_code'])) {
                                $extraData['payment_code'] = $decoded['payment_code'];
                            }
                            if (isset($decoded['how_to_pay'])) {
                                $extraData['how_to_pay'] = $decoded['how_to_pay'];
                            }
                            if (isset($decoded['payment_url'])) {
                                $extraData['payment_url'] = $decoded['payment_url'];
                            }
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
                });
            }),

            'can_cancel' => in_array($this->status, ['menunggu']),
            'can_complete' => $this->status === 'dibayar',
            'can_review' => $this->status === 'selesai' && !$this->hasReviewed(),

            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s')
        ];
    }

    /**
     * Get human-readable status label.
     *
     * @return string
     */
    private function getStatusLabel()
    {
        $labels = [
            'menunggu' => 'Menunggu Pembayaran',
            'dibayar' => 'Dibayar',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    /**
     * Get human-readable payment status label.
     *
     * @return string
     */
    private function getPaymentStatusLabel()
    {
        $labels = [
            'menunggu' => 'Menunggu Pembayaran',
            'diverifikasi' => 'Pembayaran Diverifikasi',
            'ditolak' => 'Pembayaran Ditolak',
            'dibatalkan' => 'Dibatalkan'
        ];

        return $labels[$this->status_pembayaran] ?? $this->status_pembayaran;
    }

    /**
     * Get human-readable payment method label.
     *
     * @return string
     */
    private function getPaymentMethodLabel()
    {
        if ($this->metode_pembayaran === 'xendit') {
            $payment = null;
            if ($this->relationLoaded('payments') && $this->payments->isNotEmpty()) {
                $payment = $this->payments->last();
            } elseif ($this->relationLoaded('payment') && $this->payment) {
                $payment = $this->payment;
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
            'cod' => 'Bayar di Tempat (COD)',
            'virtual_account' => 'Virtual Account',
            'manual' => 'Transfer Manual',
            'xendit' => 'Virtual Account / Retail'
        ];

        return $labels[$this->metode_pembayaran] ?? $this->metode_pembayaran;
    }

    /**
     * Check if user has reviewed this order.
     *
     * @return bool
     */
    private function hasReviewed()
    {
        if (!$this->orderItems->first()) {
            return false;
        }

        // Mencari apakah ada review dari user untuk produk dalam pesanan ini
        $userId = $this->user_id;
        $productIds = $this->orderItems->pluck('produk_id')->toArray();

        // Note: This assumes you have a Review model with user_id and product_id columns
        $hasReview = \App\Models\Review::where('user_id', $userId)
                                       ->whereIn('produk_id', $productIds)
                                       ->exists();

        return $hasReview;
    }
}
