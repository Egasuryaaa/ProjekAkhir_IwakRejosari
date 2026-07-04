<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * Tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'categories';

    /**
     * Atribut yang dapat diisi.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'aktif',
    ];

    /**
     * Atribut yang dikonversi ke tipe native.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'aktif' => 'boolean',
    ];

    /**
     * Mendapatkan produk-produk yang terkait dengan kategori ini.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'kategori_id');
    }

    /**
     * Scope untuk filter kategori aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Mendapatkan jumlah produk dalam kategori.
     */
    public function getProductCountAttribute()
    {
        return $this->products()->count();
    }

}
