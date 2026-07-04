<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\FishFarm;
use App\Models\Collector;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send WhatsApp notification for fish farm appointment
     */
    public function sendFishFarmAppointmentSummary(Appointment $appointment)
    {
        try {
            if (!$appointment->fishFarm || !$appointment->collector) {
                Log::warning('Missing fish farm or collector data for appointment', ['appointment_id' => $appointment->id]);
                return false;
            }

            $fishFarm = $appointment->fishFarm;
            $collector = $appointment->collector;
            $farmer = $fishFarm->user;
            $collectorOwner = $collector->user;

            // Send to farmer
            $farmerMessage = $this->buildFarmerAppointmentMessage($appointment, $fishFarm, $collector);
            $this->sendMessage($farmer->phone ?? $fishFarm->no_telepon, $farmerMessage);
            if ($farmer && $farmer->fcm_token) {
                app(\App\Services\FcmService::class)->sendNotification($farmer->fcm_token, '?? Janji Penjemputan Ikan', 'Janji penjemputan baru telah dibuat.', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            }

            // Send to collector
            $collectorMessage = $this->buildCollectorAppointmentMessage($appointment, $fishFarm, $collector);
            $this->sendMessage($collectorOwner->phone ?? $collector->no_telepon, $collectorMessage);
            if ($collectorOwner && $collectorOwner->fcm_token) {
                app(\App\Services\FcmService::class)->sendNotification($collectorOwner->fcm_token, '?? Permintaan Penjemputan Baru', 'Ada permintaan penjemputan ikan baru.', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            }

            // Mark as sent
            $appointment->update(['whatsapp_sent' => true]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp appointment summary', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send appointment status update notification
     */
    public function sendAppointmentStatusUpdate(Appointment $appointment, $oldStatus, $newStatus)
    {
        try {
            if (!$appointment->fishFarm || !$appointment->collector) {
                return false;
            }

            $fishFarm = $appointment->fishFarm;
            $collector = $appointment->collector;
            $farmer = $fishFarm->user;
            $collectorOwner = $collector->user;

            $message = $this->buildStatusUpdateMessage($appointment, $oldStatus, $newStatus);

            // Send to both parties
            $this->sendMessage($farmer->phone ?? $fishFarm->no_telepon, $message);
            $this->sendMessage($collectorOwner->phone ?? $collector->no_telepon, $message);
            
            if ($farmer && $farmer->fcm_token) app(\App\Services\FcmService::class)->sendNotification($farmer->fcm_token, '? Penjemputan Selesai', 'Penjemputan ikan telah selesai. Terima kasih!', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            if ($collectorOwner && $collectorOwner->fcm_token) app(\App\Services\FcmService::class)->sendNotification($collectorOwner->fcm_token, '? Penjemputan Selesai', 'Transaki penjemputan ikan berhasil diselesaikan.', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            
            $title = $newStatus === 'dikonfirmasi' ? '? Penjemputan Dikonfirmasi' : '?? Update Status Penjemputan';
            $body = $newStatus === 'dikonfirmasi' ? 'Janji penjemputan ikan telah dikonfirmasi.' : "Status penjemputan berubah menjadi: {$newStatus}";
            
            if ($farmer && $farmer->fcm_token) app(\App\Services\FcmService::class)->sendNotification($farmer->fcm_token, $title, $body, ['type' => 'appointment', 'id' => (string)$appointment->id]);
            if ($collectorOwner && $collectorOwner->fcm_token) app(\App\Services\FcmService::class)->sendNotification($collectorOwner->fcm_token, $title, $body, ['type' => 'appointment', 'id' => (string)$appointment->id]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp status update', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send appointment completion notification
     */
    public function sendAppointmentCompletion(Appointment $appointment)
    {
        try {
            if (!$appointment->fishFarm || !$appointment->collector) {
                return false;
            }

            $fishFarm = $appointment->fishFarm;
            $collector = $appointment->collector;
            $farmer = $fishFarm->user;
            $collectorOwner = $collector->user;

            $message = $this->buildCompletionMessage($appointment);

            // Send to both parties
            $this->sendMessage($farmer->phone ?? $fishFarm->no_telepon, $message);
            $this->sendMessage($collectorOwner->phone ?? $collector->no_telepon, $message);
            
            if ($farmer && $farmer->fcm_token) app(\App\Services\FcmService::class)->sendNotification($farmer->fcm_token, '? Penjemputan Selesai', 'Penjemputan ikan telah selesai. Terima kasih!', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            if ($collectorOwner && $collectorOwner->fcm_token) app(\App\Services\FcmService::class)->sendNotification($collectorOwner->fcm_token, '? Penjemputan Selesai', 'Transaki penjemputan ikan berhasil diselesaikan.', ['type' => 'appointment', 'id' => (string)$appointment->id]);
            
            $title = $newStatus === 'dikonfirmasi' ? '? Penjemputan Dikonfirmasi' : '?? Update Status Penjemputan';
            $body = $newStatus === 'dikonfirmasi' ? 'Janji penjemputan ikan telah dikonfirmasi.' : "Status penjemputan berubah menjadi: {$newStatus}";
            
            if ($farmer && $farmer->fcm_token) app(\App\Services\FcmService::class)->sendNotification($farmer->fcm_token, $title, $body, ['type' => 'appointment', 'id' => (string)$appointment->id]);
            if ($collectorOwner && $collectorOwner->fcm_token) app(\App\Services\FcmService::class)->sendNotification($collectorOwner->fcm_token, $title, $body, ['type' => 'appointment', 'id' => (string)$appointment->id]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp completion notification', [
                'appointment_id' => $appointment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Build farmer appointment message
     */
    private function buildFarmerAppointmentMessage(Appointment $appointment, FishFarm $fishFarm, Collector $collector)
    {
        $farmOwnerName = $fishFarm->user->name ?? 'Pemilik Tambak';
        $farmName = $fishFarm->nama_tambak ?? $fishFarm->nama ?? 'Tambak';
        $fishType = $fishFarm->jenis_ikan ?? '-';
        $estimatedWeight = $appointment->estimasi_berat ?? $appointment->estimated_weight ?? 0;
        $pricePerKg = $appointment->price_per_kg ?? $appointment->harga_per_kg ?? 0;
        $totalEstimate = $estimatedWeight * $pricePerKg;
        $collectorName = $collector->nama_bisnis ?? $collector->nama_usaha ?? 'Pengepul';
        $collectorPhone = $collector->no_telepon ?? $collector->user->no_telepon ?? '-';
        $collectorAddress = $collector->alamat ?? '-';

        // Format date and time
        $appointmentDate = \Carbon\Carbon::parse($appointment->tanggal_janji)->format('d/m/Y');
        $appointmentTime = $appointment->waktu_janji ?? '09:00';

        $message = "🐟 *IWAKMART - Janji Penjemputan Ikan*\n\n";
        $message .= "Halo *{$farmOwnerName}*,\n\n";
        $message .= "Janji penjemputan ikan Anda telah dibuat!\n\n";
        $message .= "📋 *Detail Penjemputan:*\n";
        $message .= "• Tambak: {$farmName}\n";
        $message .= "• Jenis Ikan: {$fishType}\n";
        $message .= "• Perkiraan Berat: {$estimatedWeight} kg\n";
        $message .= "• Harga per KG: Rp " . number_format($pricePerKg, 0, ',', '.') . "\n";
        $message .= "• Total Estimasi: Rp " . number_format($totalEstimate, 0, ',', '.') . "\n\n";
        $message .= "🏢 *Pengepul:*\n";
        $message .= "• Nama: {$collectorName}\n";
        $message .= "• Telepon: {$collectorPhone}\n";
        $message .= "• Alamat: {$collectorAddress}\n\n";
        $message .= "📅 *Tanggal:* {$appointmentDate}\n";
        $message .= "🕐 *Waktu:* {$appointmentTime}\n\n";

        if ($appointment->pesan_pemilik ?? $appointment->catatan) {
            $message .= "📝 *Catatan:* " . ($appointment->pesan_pemilik ?? $appointment->catatan) . "\n\n";
        }

        $message .= "Status saat ini: *{$appointment->status}*\n\n";
        $message .= "Terima kasih telah menggunakan IwakMart! 🐠";

        return $message;
    }

    /**
     * Build collector appointment message
     */
    private function buildCollectorAppointmentMessage(Appointment $appointment, FishFarm $fishFarm, Collector $collector)
    {
        $collectorOwnerName = $collector->user->name ?? 'Pengepul';
        $farmName = $fishFarm->nama_tambak ?? $fishFarm->nama ?? 'Tambak';
        $farmOwnerName = $fishFarm->user->name ?? 'Pemilik Tambak';
        $farmPhone = $fishFarm->no_telepon ?? $fishFarm->user->phone ?? '-';
        $farmAddress = $fishFarm->alamat ?? '-';
        $fishType = $fishFarm->jenis_ikan ?? '-';
        $estimatedWeight = $appointment->estimasi_berat ?? $appointment->estimated_weight ?? 0;
        $pricePerKg = $appointment->price_per_kg ?? $appointment->harga_per_kg ?? 0;
        $totalEstimate = $estimatedWeight * $pricePerKg;

        // Format date and time
        $appointmentDate = \Carbon\Carbon::parse($appointment->tanggal_janji)->format('d/m/Y');
        $appointmentTime = $appointment->waktu_janji ?? '09:00';

        $message = "🐟 *IWAKMART - Janji Penjemputan Baru*\n\n";
        $message .= "Halo *{$collectorOwnerName}*,\n\n";
        $message .= "Ada permintaan penjemputan ikan baru!\n\n";
        $message .= "🏊 *Detail Tambak:*\n";
        $message .= "• Nama Tambak: {$farmName}\n";
        $message .= "• Pemilik: {$farmOwnerName}\n";
        $message .= "• Telepon: {$farmPhone}\n";
        $message .= "• Alamat: {$farmAddress}\n\n";
        $message .= "🐠 *Detail Ikan:*\n";
        $message .= "• Jenis: {$fishType}\n";
        $message .= "• Perkiraan Berat: {$estimatedWeight} kg\n";
        $message .= "• Harga per KG: Rp " . number_format($pricePerKg, 0, ',', '.') . "\n";
        $message .= "• Total Estimasi: Rp " . number_format($totalEstimate, 0, ',', '.') . "\n\n";
        $message .= "📅 *Tanggal:* {$appointmentDate}\n";
        $message .= "🕐 *Waktu:* {$appointmentTime}\n\n";

        if ($appointment->pesan_pemilik ?? $appointment->catatan) {
            $message .= "📝 *Catatan Pemilik Tambak:* " . ($appointment->pesan_pemilik ?? $appointment->catatan) . "\n\n";
        }

        $message .= "Status: *{$appointment->status}*\n";
        $message .= "Silakan buka aplikasi IwakMart untuk merespons janji penjemputan ini.\n\n";
        $message .= "Terima kasih! 🐠";

        return $message;
    }

    /**
     * Build status update message
     */
    private function buildStatusUpdateMessage(Appointment $appointment, $oldStatus, $newStatus)
    {
        // Special message for confirmation status
        if ($newStatus === 'dikonfirmasi') {
            return $this->buildConfirmationMessage($appointment);
        }

        $message = "🔄 *IWAKMART - Update Status Penjemputan*\n\n";
        $message .= "Status penjemputan telah diperbarui:\n\n";
        $message .= "📋 *Detail:*\n";
        $message .= "• *Tambak:* {$appointment->fishFarm->nama}\n";
        $message .= "• *Pengepul:* {$appointment->collector->nama_usaha}\n";

        $tanggalJanji = $appointment->tanggal_janji ?
            \Carbon\Carbon::parse($appointment->tanggal_janji)->format('d/m/Y H:i') :
            'Belum ditentukan';
        $message .= "• *Tanggal:* {$tanggalJanji}\n\n";

        $message .= "• *Status Lama:* {$oldStatus}\n";
        $message .= "• *Status Baru:* {$newStatus}\n\n";

        if ($appointment->catatan) {
            $message .= "📝 *Catatan:* {$appointment->catatan}\n\n";
        }

        $message .= "Cek aplikasi IwakMart untuk detail lengkap! 🐠";

        return $message;
    }

    /**
     * Build confirmation message for confirmed appointments
     */
    private function buildConfirmationMessage(Appointment $appointment)
    {
        $fishFarmName = $appointment->fishFarm->nama ?? 'Tambak';
        $collectorName = $appointment->collector->nama_usaha ?? 'Pengepul';
        $fishType = $appointment->fishFarm->jenis_ikan ?? 'Ikan';
        $pricePerKg = $appointment->price_per_kg ?? 0;
        $estimatedWeight = $appointment->estimasi_berat ?? $appointment->estimated_weight ?? 0;

        $message = "✅ *IWAKMART - Penjemputan Dikonfirmasi*\n\n";
        $message .= "Penjemputan ikan Anda telah dikonfirmasi!\n\n";

        $message .= "📋 *Detail Penjemputan:*\n";
        $message .= "• *Tambak:* {$fishFarmName}\n";
        $message .= "• *Pengepul:* {$collectorName}\n";

        // Format tanggal janji
        $tanggalJanji = $appointment->tanggal_janji ?
            \Carbon\Carbon::parse($appointment->tanggal_janji)->format('d/m/Y H:i') :
            'Belum ditentukan';
        $message .= "• *Tanggal Penjemputan:* {$tanggalJanji}\n\n";

        $message .= "🐠 *Detail Ikan:*\n";
        $message .= "• *Jenis:* {$fishType}\n";
        $message .= "• *Perkiraan Berat:* {$estimatedWeight} kg\n";
        $message .= "• *Harga:* Rp " . number_format($pricePerKg, 0, ',', '.') . "/kg\n\n";

        $message .= "Pengepul akan segera datang sesuai jadwal. Terima kasih! 🐠🙏";

        return $message;
    }

    /**
     * Build completion message
     */
    private function buildCompletionMessage(Appointment $appointment)
    {
        $farmName = $appointment->fishFarm->nama_tambak ?? $appointment->fishFarm->nama ?? 'Tambak';
        $collectorName = $appointment->collector->nama_bisnis ?? $appointment->collector->nama_usaha ?? 'Pengepul';
        $fishType = $appointment->fishFarm->jenis_ikan ?? 'Ikan';
        $finalPrice = $appointment->price_per_kg ?? $appointment->harga_per_kg ?? 0;
        $completionDate = $appointment->tanggal_selesai ? \Carbon\Carbon::parse($appointment->tanggal_selesai)->format('d/m/Y H:i') : \Carbon\Carbon::now()->format('d/m/Y H:i');

        $message = "✅ *IWAKMART - Penjemputan Selesai*\n\n";
        $message .= "Penjemputan ikan telah selesai!\n\n";

        $message .= "📋 *Ringkasan Transaksi:*\n";
        $message .= "• *Tambak:* {$farmName}\n";
        $message .= "• *Pengepul:* {$collectorName}\n";
        $message .= "• *Tanggal Selesai:* {$completionDate}\n\n";

        $message .= "🐠 *Detail Ikan:*\n";
        $message .= "• *Jenis:* {$fishType}\n";
        $message .= "• *Harga Final:* Rp " . number_format($finalPrice, 0, ',', '.') . "/kg\n\n";

        $message .= "Terima kasih telah menggunakan IwakMart! 🐠\n";
        $message .= "Sampai jumpa di transaksi berikutnya! 🙏";

        return $message;
    }

    /**
     * Send order notification to seller via WhatsApp
     */
    public function sendOrderNotificationToSeller($order, $type = 'new_order')
    {
        try {
            // Get unique sellers from order items
            $sellerGroups = $order->orderItems->groupBy('penjual_id');

            foreach ($sellerGroups as $sellerId => $items) {
                $seller = \App\Models\User::find($sellerId);
                if (!$seller || !$seller->phone) {
                    continue;
                }

                $message = $this->buildSellerOrderMessage($order, $seller, $items, $type);
                $this->sendMessage($seller->phone, $message);
                
                if ($seller->fcm_token) {
                    $titles = [
                        'new_order' => '?? Pesanan Baru Masuk!',
                        'payment_confirmed' => '?? Pembayaran Diterima',
                        'order_cancelled' => '? Pesanan Dibatalkan',
                        'order_completed' => '? Pesanan Selesai'
                    ];
                    $title = $titles[$type] ?? 'Notifikasi Pesanan';
                    $body = "Ada update untuk pesanan " . $order->nomor_pesanan;
                    
                    if ($type === 'new_order') $body = "Pesanan baru " . $order->nomor_pesanan . " senilai Rp " . number_format($items->sum('subtotal'), 0, ',', '.');
                    elseif ($type === 'order_cancelled') $body = "Pesanan " . $order->nomor_pesanan . " telah dibatalkan.";
                    elseif ($type === 'order_completed') $body = "Pesanan " . $order->nomor_pesanan . " telah selesai.";

                    app(\App\Services\FcmService::class)->sendNotification(
                        $seller->fcm_token,
                        $title,
                        $body,
                        ['type' => 'order', 'order_id' => (string)$order->id]
                    );
                }

                Log::info('WhatsApp order notification sent to seller', [
                    'order_id' => $order->id,
                    'seller_id' => $seller->id,
                    'type' => $type
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp order notification to seller', [
                'order_id' => $order->id,
                'type' => $type,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send payment confirmation notification to seller
     */
    public function sendPaymentConfirmationToSeller($order)
    {
        return $this->sendOrderNotificationToSeller($order, 'payment_confirmed');
    }

    /**
     * Send order cancellation notification to seller
     */
    public function sendOrderCancellationToSeller($order)
    {
        return $this->sendOrderNotificationToSeller($order, 'order_cancelled');
    }

    /**
     * Send order completion notification to seller
     */
    public function sendOrderCompletionToSeller($order)
    {
        return $this->sendOrderNotificationToSeller($order, 'order_completed');
    }

    /**
     * Build seller order notification message
     */
    private function buildSellerOrderMessage($order, $seller, $items, $type)
    {
        $customer = $order->user;
        $customerName = $customer->name ?? 'Pembeli';
        $customerPhone = $customer->phone ?? '-';
        $orderNumber = $order->nomor_pesanan;
        $orderDate = $order->created_at->format('d/m/Y H:i');
        $sellerName = $seller->name ?? $seller->nama_toko ?? 'Penjual';

        // Calculate seller's total from items
        $sellerTotal = $items->sum('subtotal');
        $itemCount = $items->count();

        // Get delivery address
        $address = $order->address;
        $deliveryAddress = $address ?
            $address->alamat_lengkap . ', ' . $address->kota . ', ' . $address->provinsi :
            'Alamat tidak tersedia';

        switch ($type) {
            case 'new_order':
                $message = "🛒 *IWAKMART - Pesanan Baru Masuk!*\n\n";
                $message .= "Halo *{$sellerName}*,\n\n";
                $message .= "Anda mendapat pesanan baru! 🎉\n\n";
                $message .= "📋 *Detail Pesanan:*\n";
                $message .= "• No. Pesanan: {$orderNumber}\n";
                $message .= "• Tanggal: {$orderDate}\n";
                $message .= "• Jumlah Item: {$itemCount} produk\n";
                $message .= "• Total Nilai: Rp " . number_format($sellerTotal, 0, ',', '.') . "\n\n";

                $message .= "👤 *Detail Pembeli:*\n";
                $message .= "• Nama: {$customerName}\n";
                $message .= "• Telepon: {$customerPhone}\n\n";

                $message .= "📦 *Produk Dipesan:*\n";
                foreach ($items as $item) {
                    $varianText = $item->nama_varian ? " - {$item->nama_varian}" : "";
                    $message .= "• {$item->nama_produk}{$varianText}\n";
                    $message .= "  {$item->jumlah} pcs × Rp " . number_format($item->harga, 0, ',', '.') . "\n";
                    $message .= "  Subtotal: Rp " . number_format($item->subtotal, 0, ',', '.') . "\n\n";
                }

                $message .= "📍 *Alamat Pengiriman:*\n";
                $message .= "{$deliveryAddress}\n\n";

                $metodePembayaran = $order->metode_pembayaran;
                if ($order->payment && $order->payment->payment_channel) {
                    $metodePembayaran = strtoupper($order->payment->payment_channel) . " ({$metodePembayaran})";
                }
                $message .= "💳 *Metode Pembayaran:* {$metodePembayaran}\n";
                $message .= "🚚 *Metode Pengiriman:* Cak-Ed Delivery\n\n";

                if ($order->catatan) {
                    $message .= "📝 *Catatan:* {$order->catatan}\n\n";
                }

                $message .= "Segera buka aplikasi IwakMart untuk memproses pesanan ini!\n\n";
                $message .= "Terima kasih telah menjual di IwakMart! 🐠";
                break;

            case 'payment_confirmed':
                $message = "💰 *IWAKMART - Pembayaran Diterima*\n\n";
                $message .= "Halo *{$sellerName}*,\n\n";
                $message .= "Pembayaran untuk pesanan telah diterima! ✅\n\n";
                $message .= "📋 *Detail:*\n";
                $message .= "• No. Pesanan: {$orderNumber}\n";
                $message .= "• Pembeli: {$customerName}\n";
                $message .= "• Total: Rp " . number_format($sellerTotal, 0, ',', '.') . "\n";
                $message .= "• Status: Pembayaran Verified\n\n";
                $message .= "Sekarang Anda bisa memproses dan mengirim pesanan!\n\n";
                $message .= "Buka aplikasi IwakMart untuk update status pesanan. 📱";
                break;

            case 'order_cancelled':
                $message = "❌ *IWAKMART - Pesanan Dibatalkan*\n\n";
                $message .= "Halo *{$sellerName}*,\n\n";
                $message .= "Pesanan telah dibatalkan oleh pembeli.\n\n";
                $message .= "📋 *Detail:*\n";
                $message .= "• No. Pesanan: {$orderNumber}\n";
                $message .= "• Pembeli: {$customerName}\n";
                $message .= "• Total: Rp " . number_format($sellerTotal, 0, ',', '.') . "\n\n";
                $message .= "Stok produk telah dikembalikan secara otomatis.\n\n";
                $message .= "Terima kasih! 🙏";
                break;

            case 'order_completed':
                $message = "✅ *IWAKMART - Pesanan Selesai*\n\n";
                $message .= "Halo *{$sellerName}*,\n\n";
                $message .= "Pesanan telah diselesaikan oleh pembeli! 🎉\n\n";
                $message .= "📋 *Detail:*\n";
                $message .= "• No. Pesanan: {$orderNumber}\n";
                $message .= "• Pembeli: {$customerName}\n";
                $message .= "• Total: Rp " . number_format($sellerTotal, 0, ',', '.') . "\n\n";
                $message .= "Transaksi berhasil! Terima kasih telah menjual di IwakMart.\n";
                $message .= "Sampai jumpa di pesanan berikutnya! 🐠";
                break;

            default:
                $message = "📱 *IWAKMART - Notifikasi Pesanan*\n\n";
                $message .= "Ada update untuk pesanan {$orderNumber}\n";
                $message .= "Silakan buka aplikasi untuk detail lengkap.";
        }

        return $message;
    }

    /**
     * Generate courier chat template for buyer
     */
    public function generateCourierChatTemplate($order)
    {
        $order->loadMissing(['user', 'address', 'orderItems.seller.sellerLocation']);

        $customer = $order->user;
        $address = $order->address;

        $recipientName = $address->nama_penerima ?? $customer->name ?? 'Pelanggan';
        $recipientPhone = $address->telepon ?? $customer->phone ?? '-';
        $deliveryAddress = $this->formatDeliveryAddress($address);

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

            $sellerAddress = $seller->alamat
                ?: $this->formatSellerLocationAddress($sellerLocation)
                ?: 'Alamat toko tidak tersedia';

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
            $lines[] = "• {$item->nama_produk}{$variantLabel} | qty {$item->jumlah} | harga {$this->formatRupiah($item->harga)} | subtotal {$this->formatRupiah($item->subtotal)}";
        }

        if (empty($lines)) {
            return "• Detail item tidak tersedia";
        }

        return implode("\n", $lines);
    }

    private function formatRupiah($amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    private function formatDeliveryAddress($address): string
    {
        if (!$address) {
            return 'Alamat tidak tersedia';
        }

        $parts = array_filter([
            $address->alamat_lengkap ?? null,
            $address->kecamatan ?? null,
            $address->kota ?? null,
            $address->provinsi ?? null,
            $address->kode_pos ?? null,
        ]);

        return !empty($parts) ? implode(', ', $parts) : 'Alamat tidak tersedia';
    }

    private function formatSellerLocationAddress($sellerLocation): ?string
    {
        if (!$sellerLocation) {
            return null;
        }

        $parts = array_filter([
            $sellerLocation->alamat_lengkap ?? null,
            $sellerLocation->kecamatan ?? null,
            $sellerLocation->kota ?? null,
            $sellerLocation->provinsi ?? null,
            $sellerLocation->kode_pos ?? null,
        ]);

        return !empty($parts) ? implode(', ', $parts) : null;
    }

    /**
     * Send WhatsApp message via Fonnte API
     */
    private function sendMessage($phoneNumber, $message)
    {
        try {
            // Skip if no phone number
            if (empty($phoneNumber)) {
                Log::warning('WhatsApp: Empty phone number provided');
                return false;
            }

            // Clean phone number - keep local format without 62 prefix
            $cleanPhone = preg_replace('/[^0-9]/', '', $phoneNumber);

            // Ensure phone starts with 0 for Indonesian local format
            if (!str_starts_with($cleanPhone, '0')) {
                // If it starts with 62, remove it and add 0
                if (str_starts_with($cleanPhone, '62')) {
                    $cleanPhone = '0' . substr($cleanPhone, 2);
                } else {
                    // If it doesn't start with 0 or 62, assume it needs 0 prefix
                    $cleanPhone = '0' . $cleanPhone;
                }
            }

            // Log the message attempt (for debugging if needed)
            Log::info('WhatsApp: Sending message', [
                'phone' => $cleanPhone,
                'message_length' => strlen($message)
            ]);

            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => config('services.whatsapp.api_url'),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => array(
                    'target' => $cleanPhone, // Now using local format like 082257108680
                    'message' => $message,
                    'countryCode' => '62', // Country code as separate parameter
                ),
                CURLOPT_HTTPHEADER => array(
                    'Authorization: ' . config('services.whatsapp.token')
                ),
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $error = curl_error($curl);
            curl_close($curl);

            if ($error) {
                Log::error('WhatsApp: cURL Error', [
                    'error' => $error,
                    'phone' => $cleanPhone
                ]);
                return false;
            }

            $responseData = json_decode($response, true);

            Log::info('WhatsApp: Message sent', [
                'http_code' => $httpCode,
                'success' => $httpCode === 200,
                'phone' => $cleanPhone
            ]);

            // Consider it successful if HTTP code is 200
            return $httpCode === 200;

        } catch (\Exception $e) {
            Log::error('WhatsApp: Failed to send message', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return false;
        }
    }
}




