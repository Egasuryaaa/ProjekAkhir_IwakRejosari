<?php

namespace Database\Seeders;

use App\Models\Collector;
use App\Models\CollectorPricing;
use Illuminate\Database\Seeder;

class CollectorPricingSeeder extends Seeder
{
    /**
     * Seed sample tier pricing data for collectors.
     */
    public function run(): void
    {
        $ukuranConfigs = [
            'kecil' => ['multiplier' => 0.85, 'keterangan' => '< 3 ons'],
            'sedang' => ['multiplier' => 1.00, 'keterangan' => '3-5 ons'],
            'besar' => ['multiplier' => 1.15, 'keterangan' => '5-8 ons'],
            'jumbo' => ['multiplier' => 1.30, 'keterangan' => '> 8 ons'],
        ];

        $collectors = Collector::query()->get();

        if ($collectors->isEmpty()) {
            $this->command?->warn('Tidak ada data collector. Seeder collector_pricings dilewati.');
            return;
        }

        $seededRows = 0;

        foreach ($collectors as $collector) {
            $fishTypes = is_array($collector->jenis_ikan_diterima) && count($collector->jenis_ikan_diterima) > 0
                ? $collector->jenis_ikan_diterima
                : ['nila', 'lele'];

            foreach ($fishTypes as $fishTypeRaw) {
                $fishType = strtolower(trim((string) $fishTypeRaw));
                if ($fishType === '') {
                    continue;
                }

                foreach ($ukuranConfigs as $ukuran => $config) {
                    $baseRate = (float) ($collector->rate_harga_per_kg ?? 10000);
                    $tierPrice = round(($baseRate * $config['multiplier']) / 100) * 100;

                    CollectorPricing::updateOrCreate(
                        [
                            'collector_id' => $collector->id,
                            'jenis_ikan' => $fishType,
                            'ukuran' => $ukuran,
                        ],
                        [
                            'harga_per_kg' => max($tierPrice, 0),
                            'keterangan' => $config['keterangan'],
                        ]
                    );

                    $seededRows++;
                }
            }
        }

        $this->command?->info("Seeder collector_pricings selesai. Total baris di-upsert: {$seededRows}");
    }
}
