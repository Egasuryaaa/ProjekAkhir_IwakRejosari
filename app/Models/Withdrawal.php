<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'penjual_id',
        'amount',
        'bank_name',
        'account_number',
        'account_name',
        'status',
        'notes',
    ];

    public function penjual()
    {
        return $this->belongsTo(User::class, 'penjual_id');
    }
}
