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

    protected $casts = [
        'price' => 'decimal:2',
        'started_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    /**
     * Membership dimiliki oleh satu User.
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

    /**
     * Apakah Premium?
     */
    public function isPremium(): bool
    {
        return $this->plan === 'premium';
    }

    /**
     * Apakah Agen?
     */
    public function isAgent(): bool
    {
        return $this->plan === 'agent';
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS CHECK
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah membership aktif?
     */
    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        // Agen berlaku lifetime
        if ($this->isAgent() && $this->expired_at === null) {
            return true;
        }

        // Premium harus memiliki tanggal expired
        if ($this->expired_at === null) {
            return false;
        }

        return $this->expired_at->isFuture();
    }

    /**
     * Apakah membership sudah expired?
     */
    public function isExpired(): bool
    {
        if ($this->isAgent() && $this->expired_at === null) {
            return false;
        }

        return $this->expired_at !== null
            && $this->expired_at->isPast();
    }

    /**
     * Apakah membership lifetime?
     */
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

    /**
     * Menghitung sisa hari membership.
     */
    public function remainingDays(): ?int
    {
        // Agen lifetime
        if ($this->isLifetime()) {
            return null;
        }

        // Tidak ada tanggal expired
        if (!$this->expired_at) {
            return null;
        }

        if ($this->expired_at->isPast()) {
            return 0;
        }

        return now()->diffInDays($this->expired_at);
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL
    |--------------------------------------------------------------------------
    */

    /**
     * Nama plan yang tampil di halaman.
     */
    public function getPlanLabelAttribute(): string
    {
        return match ($this->plan) {
            'premium' => 'Premium',
            'agent' => 'Agen',
            default => ucfirst($this->plan),
        };
    }

    /**
     * Harga plan.
     */
    public function getPlanPriceAttribute(): string
    {
        return match ($this->plan) {
            'premium' => 'Rp10.000',
            'agent' => 'Rp10.000.000',
            default => 'Rp0',
        };
    }

    /**
     * Durasi plan.
     */
    public function getDurationLabelAttribute(): string
    {
        return match ($this->plan) {
            'premium' => '8 Bulan',
            'agent' => 'Lifetime',
            default => '-',
        };
    }

    /**
     * Harga dalam format Rupiah.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format(
            (float) $this->price,
            0,
            ',',
            '.'
        );
    }

    /**
     * Label status membership.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Pembayaran',
            'active' => 'Aktif',
            'expired' => 'Expired',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    /**
     * Label status pembayaran.
     */
    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Lunas',
            'failed' => 'Gagal',
            'refunded' => 'Refund',
            default => ucfirst($this->payment_status),
        };
    }

    /**
     * Tanggal mulai.
     */
    public function getStartedDateLabelAttribute(): string
    {
        if (!$this->started_at) {
            return '-';
        }

        return $this->started_at->format('d M Y');
    }

    /**
     * Tanggal berakhir.
     */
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