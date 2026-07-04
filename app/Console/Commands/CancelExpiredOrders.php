<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Services\OrderExpirationService;

class CancelExpiredOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cancel orders that have passed their payment deadline';

    /**
     * Execute the console command.
     */
    public function handle(OrderExpirationService $orderExpirationService)
    {
        $this->info('Checking for expired orders...');

        try {
            $result = $orderExpirationService->cancelExpiredManualOrders();

            foreach ($result['cancelled_orders'] as $cancelledOrder) {
                $this->info(
                    "Cancelling order #{$cancelledOrder['nomor_pesanan']} (expired at {$cancelledOrder['payment_deadline']})"
                );
            }

            if ($result['cancelled_count'] > 0) {
                $this->info("Successfully cancelled {$result['cancelled_count']} expired orders.");
                Log::info("Auto-cancelled {$result['cancelled_count']} expired orders");
            } else {
                $this->info("No expired orders found.");
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Error checking expired orders: " . $e->getMessage());
            Log::error('Error in orders:cancel-expired command: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
