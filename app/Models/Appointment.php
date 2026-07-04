<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Appointment
 *
 * @property int $id
 * @property int $user_id
 * @property int $fish_farm_id
 * @property int $collector_id
 * @property \Illuminate\Support\Carbon $tanggal_janji
 * @property string $status
 * @property string|null $catatan
 * @property string|null $appointment_type
 * @property float|null $estimated_weight
 * @property float|null $price_per_kg
 * @property float|null $estimasi_berat
 * @property float|null $harga_per_kg
 * @property string|null $whatsapp_summary
 * @property \Illuminate\Support\Carbon|null $whatsapp_sent_at
 * @property string|null $waktu_janji
 * @property string|null $tujuan
 * @property string|null $pesan_pemilik
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $pemilikTambak
 * @property-read \App\Models\User $seller
 * @property-read \App\Models\SellerLocation $sellerLocation
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Notification[] $notifications
 * @property-read int|null $notifications_count
 * @property-read string $status_label
 * @property-read string $formatted_date
 * @property-read string $formatted_time_range
 */


class Appointment extends Model
{
    use HasFactory;

    /**
     * Tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'appointments';

    /**
     * Atribut yang dapat diisi.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'fish_farm_id',
        'collector_id',
        'tanggal_janji',
        'waktu_janji',
        'status',
        'tujuan',
        'catatan',
        'catatan_collector',
        'pesan_pemilik',
        'estimated_weight',
        'price_per_kg',
        'harga_final',
        'total_final',
        'berat_aktual',
        'total_aktual',
        'kualitas_ikan',
        'catatan_selesai',
        'tanggal_selesai',
        'appointment_type',
        'whatsapp_summary',
        'whatsapp_sent_at',
        'dp_status',
        'rating',
        'ulasan',
    ];

    /**
     * Atribut yang dikonversi ke tipe native.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_janji' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'whatsapp_sent_at' => 'datetime',
        'estimated_weight' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
        'harga_final' => 'decimal:2',
        'total_final' => 'decimal:2',
        'berat_aktual' => 'decimal:2',
        'total_aktual' => 'decimal:2',
        'user_id' => 'integer',
        'toko_id' => 'integer',
    ];

    /**
    * Status janji penjemputan yang tersedia.
     *
     * @var array
     */
    public static $statuses = [
        'menunggu' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /**
    * Mendapatkan fish farm yang terkait dengan janji penjemputan ini.
     */
    public function fishFarm(): BelongsTo
    {
        return $this->belongsTo(FishFarm::class, 'fish_farm_id');
    }

    /**
    * Mendapatkan collector yang terkait dengan janji penjemputan ini.
     */
    public function collector(): BelongsTo
    {
        return $this->belongsTo(Collector::class, 'collector_id');
    }

    /**
    * Mendapatkan user yang membuat janji penjemputan ini (pemilik tambak).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
    * Mendapatkan pemilik tambak yang membuat janji penjemputan.
     */
    public function pemilikTambak(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
    * Mendapatkan pengepul yang dituju untuk janji penjemputan.
     * Access via collector.user relationship instead
     */
    public function pengepul()
    {
        // Use collector.user instead for cleaner access
        return $this->hasOneThrough(User::class, Collector::class, 'id', 'id', 'collector_id', 'user_id');
    }

    /**
    * Mendapatkan pesan-pesan yang terkait dengan janji penjemputan ini.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'janji_temu_id');
    }

    /**
    * Mendapatkan notifikasi yang terkait dengan janji penjemputan ini.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'janji_temu_id');
    }

    /**
     * Scope untuk filter berdasarkan status.
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
    * Scope untuk filter janji penjemputan yang akan datang.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_janji', '>=', now())
            ->whereIn('status', ['menunggu', 'dikonfirmasi']);
    }

    /**
    * Scope untuk filter janji penjemputan yang sudah lewat.
     */
    public function scopePast($query)
    {
        return $query->where('tanggal_janji', '<', now())
            ->orWhereIn('status', ['selesai', 'dibatalkan']);
    }

    /**
    * Mendapatkan deskripsi status janji penjemputan.
     */
    public function getStatusTextAttribute()
    {
        return self::$statuses[$this->status] ?? $this->status;
    }

    /**
    * Mendapatkan format tanggal untuk janji penjemputan.
     */
    public function getFormattedDateAttribute()
    {
        return $this->tanggal_janji->translatedFormat('l, d F Y');
    }

    /**
    * Mendapatkan format waktu untuk janji penjemputan.
     */
    public function getFormattedTimeAttribute()
    {
        return $this->tanggal_janji->format('H:i');
    }

    /**
    * Memeriksa apakah janji penjemputan sudah lewat.
     */
    public function isPast()
    {
        return $this->tanggal_janji < now();
    }

    /**
    * Memperbarui status janji penjemputan dan membuat notifikasi.
     */
    public function updateStatus($newStatus)
    {
        $this->status = $newStatus;
        $this->save();

        // Notifikasi untuk pemilik tambak
        if ($this->user) {
            $this->user->notifications()->create([
                'judul' => 'Status Janji Penjemputan Diperbarui',
                'isi' => "Status janji penjemputan diperbarui menjadi {$this->status_text}.",
                'jenis' => 'janji_temu',
                'janji_temu_id' => $this->id,
                'tautan' => '/janji-temu/' . $this->id,
            ]);
        }

        // Notifikasi untuk pengepul
        if ($this->collector && $this->collector->user) {
            $this->collector->user->notifications()->create([
                'judul' => 'Status Janji Penjemputan Diperbarui',
                'isi' => "Status janji penjemputan diperbarui menjadi {$this->status_text}.",
                'jenis' => 'janji_temu',
                'janji_temu_id' => $this->id,
                'tautan' => '/janji-temu/' . $this->id,
            ]);
        }

        return $this;
    }
}
