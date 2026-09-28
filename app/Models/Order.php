<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'payment_method',
        'payment_status',
        'status',
        'shipping_address',
    ];

    /**
     * Konversi tipe data.
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    /**
     * Relasi ke User.
     *
     * Satu order dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke OrderItem.
     *
     * Satu order dapat memiliki banyak produk.
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Mengecek apakah pembayaran sudah dibayar.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    /**
     * Mengecek apakah order sudah selesai.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Mengecek apakah order dibatalkan.
     */
    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }
}