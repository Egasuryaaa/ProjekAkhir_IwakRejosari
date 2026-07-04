<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectorPricing extends Model
{
    use HasFactory;

    public const UKURAN = ['kecil', 'sedang', 'besar', 'jumbo'];

    protected $fillable = [
        'collector_id',
        'jenis_ikan',
        'ukuran',
        'harga_per_kg',
        'keterangan',
    ];

    protected $casts = [
        'harga_per_kg' => 'decimal:2',
    ];

    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class);
    }
}
