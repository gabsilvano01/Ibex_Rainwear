<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'price',
        'duration_months',
        'status',
        'payment_status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'started_at',
        'expired_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_months' => 'integer',
        'started_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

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
    | PLAN CHECK
    |--------------------------------------------------------------------------
    */

    public function isPremium(): bool
    {
        return $this->plan === 'premium';
    }

    public function isAgent(): bool
    {
        return $this->plan === 'agent';
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS CHECK
    |--------------------------------------------------------------------------
    */

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        // Agen berlaku lifetime.
        if ($this->isAgent() && $this->expired_at === null) {
            return true;
        }

        // Premium wajib memiliki tanggal kedaluwarsa.
        if ($this->expired_at === null) {
            return false;
        }

        return $this->expired_at->isFuture();
    }

    public function isExpired(): bool
    {
        if ($this->isAgent() && $this->expired_at === null) {
            return false;
        }

        return $this->expired_at !== null
            && $this->expired_at->isPast();
    }

    public function isLifetime(): bool
    {
        return $this->isAgent()
            && $this->expired_at === null;
    }

    /*
    |--------------------------------------------------------------------------
    | REMAINING DAYS
    |--------------------------------------------------------------------------
    */

    public function remainingDays(): ?int
    {
        if ($this->isLifetime()) {
            return null;
        }

        if (!$this->expired_at) {
            return null;
        }

        if ($this->expired_at->isPast()) {
            return 0;
        }

        return (int) now()->diffInDays($this->expired_at);
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL
    |--------------------------------------------------------------------------
    */

    public function getPlanLabelAttribute(): string
    {
        return match ($this->plan) {
            'premium' => 'Premium',
            'agent' => 'Agen',
            default => ucfirst((string) $this->plan),
        };
    }

    public function getPlanPriceAttribute(): string
    {
        return $this->formatted_price;
    }

    public function getDurationLabelAttribute(): string
    {
        if ($this->isAgent()) {
            return 'Lifetime';
        }

        if ($this->isPremium()) {
            return max(1, (int) ($this->duration_months ?: 8)) . ' Bulan';
        }

        return '-';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format(
            (float) $this->price,
            0,
            ',',
            '.'
        );
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'active' => 'Aktif',
            'expired' => 'Expired',
            'cancelled' => 'Dibatalkan',
            default => ucfirst((string) $this->status),
        };
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'refunded' => 'Refund',
            default => ucfirst((string) $this->payment_status),
        };
    }

    public function getStartedDateLabelAttribute(): string
    {
        if (!$this->started_at) {
            return '-';
        }

        return $this->started_at->format('d M Y');
    }

    public function getExpiredDateLabelAttribute(): string
    {
        if ($this->isLifetime()) {
            return 'Lifetime';
        }

        if (!$this->expired_at) {
            return '-';
        }

        return $this->expired_at->format('d M Y');
    }
}
