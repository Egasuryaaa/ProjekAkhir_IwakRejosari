<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collector extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'lokasi_koordinat',
        'alamat',
        'no_telepon',
        'jenis_ikan_diterima',
        'rate_harga_per_kg',
        'kapasitas_maksimal',
        'jam_operasional_mulai',
        'jam_operasional_selesai',
        'foto',
        'status',
        'deskripsi'
    ];

    protected $casts = [
        'lokasi_koordinat' => 'array',
        'jenis_ikan_diterima' => 'array',
        'rate_harga_per_kg' => 'decimal:2',
        'kapasitas_maksimal' => 'decimal:2'
    ];

    /**
     * Get the user that owns the collector business
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get appointments for this collector
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'collector_id');
    }

    /**
     * Get all tiered pricing entries for this collector
     */
    public function pricings(): HasMany
    {
        return $this->hasMany(CollectorPricing::class);
    }

    /**
     * Get price per kg by fish type and size with fallback to default rate
     */
    public function getHargaByIkanDanUkuran(string $jenis_ikan, string $ukuran)
    {
        $normalizedJenisIkan = strtolower(trim($jenis_ikan));
        $normalizedUkuran = strtolower(trim($ukuran));

        $pricing = $this->relationLoaded('pricings')
            ? $this->pricings->first(function ($item) use ($normalizedJenisIkan, $normalizedUkuran) {
                return strtolower((string) $item->jenis_ikan) === $normalizedJenisIkan
                    && strtolower((string) $item->ukuran) === $normalizedUkuran;
            })
            : $this->pricings()
                ->whereRaw('LOWER(jenis_ikan) = ?', [$normalizedJenisIkan])
                ->whereRaw('LOWER(ukuran) = ?', [$normalizedUkuran])
                ->first();

        if ($pricing) {
            return (float) $pricing->harga_per_kg;
        }

        return (float) $this->rate_harga_per_kg;
    }

    /**
     * Get nearby fish farms within specified distance
     */
    public function getNearbyFishFarms($maxDistance = 50)
    {
        if (!$this->lokasi_koordinat) {
            return collect([]);
        }

        return FishFarm::where('status', 'aktif')
            ->get()
            ->filter(function ($fishFarm) use ($maxDistance) {
                if (!$fishFarm->lokasi_koordinat) {
                    return false;
                }

                $distance = $this->calculateDistance(
                    $this->lokasi_koordinat['lat'],
                    $this->lokasi_koordinat['lng'],
                    $fishFarm->lokasi_koordinat['lat'],
                    $fishFarm->lokasi_koordinat['lng']
                );

                return $distance <= $maxDistance;
            })
            ->map(function ($fishFarm) {
                $distance = $this->calculateDistance(
                    $this->lokasi_koordinat['lat'],
                    $this->lokasi_koordinat['lng'],
                    $fishFarm->lokasi_koordinat['lat'],
                    $fishFarm->lokasi_koordinat['lng']
                );
                
                $fishFarm->distance = round($distance, 2);
                return $fishFarm;
            })
            ->sortBy('distance');
    }

    /**
     * Calculate distance between coordinates using Haversine formula
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // kilometers
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        return $earthRadius * $c;
    }

    /**
     * Check if collector accepts specific fish type
     */
    public function acceptsFishType($fishType)
    {
        $normalizedFishType = strtolower(trim((string) $fishType));

        $acceptsFromArray = false;
        if (!empty($this->jenis_ikan_diterima) && is_array($this->jenis_ikan_diterima)) {
            $acceptsFromArray = in_array(
                $normalizedFishType,
                array_map(fn ($item) => strtolower((string) $item), $this->jenis_ikan_diterima),
                true
            );
        }

        $acceptsFromPricing = $this->relationLoaded('pricings')
            ? $this->pricings->contains(function ($pricing) use ($normalizedFishType) {
                return strtolower((string) $pricing->jenis_ikan) === $normalizedFishType;
            })
            : $this->pricings()
                ->whereRaw('LOWER(jenis_ikan) = ?', [$normalizedFishType])
                ->exists();

        return $acceptsFromArray || $acceptsFromPricing;
    }

    /**
     * Get potential earnings from a fish farm
     */
    public function calculateEarnings($fishFarm)
    {
        if (!$this->acceptsFishType($fishFarm->jenis_ikan)) {
            return 0;
        }

        $estimatedProduction = (float) ($fishFarm->estimated_production ?? 0);
        $ukuranIkan = data_get($fishFarm, 'ukuran_ikan');

        if (!empty($ukuranIkan)) {
            $hargaPerKg = $this->getHargaByIkanDanUkuran((string) $fishFarm->jenis_ikan, (string) $ukuranIkan);
            return $estimatedProduction * $hargaPerKg;
        }

        return $estimatedProduction * (float) $this->rate_harga_per_kg;
    }
}
