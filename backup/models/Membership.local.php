<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'price',
        'status',
        'payment_status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'started_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'started_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | CEK AKTIF
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        return $this->status === 'active'
            && $this->expired_at
            && $this->expired_at->isFuture();
    }
}