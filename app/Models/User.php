<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'date_of_birth',
        'cell_phone',
        'advertisement_agreement',
        'role',
        'total_spent',
        'agen_since',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'advertisement_agreement' => 'boolean',
            'total_spent' => 'decimal:2',
            'agen_since' => 'datetime',
        ];
    }

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMembership()
    {
        return $this->memberships()
            ->where('status', 'active')
            ->where('payment_status', 'paid')
            ->where(function ($query) {
                $query->whereNull('expired_at')
                    ->orWhere('expired_at', '>', now());
            })
            ->latest('id')
            ->first();
    }

    public function isAgen(): bool
    {
        return $this->role === 'agen';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function isPremium(): bool
    {
        if ($this->isAgen()) {
            return false;
        }

        return $this->memberships()
            ->where('status', 'active')
            ->where('payment_status', 'paid')
            ->where(function ($query) {
                $query->whereNull('expired_at')
                    ->orWhere('expired_at', '>', now());
            })
            ->exists();
    }

    public function isMemberOrPremium(): bool
    {
        return $this->isMember() || $this->isPremium();
    }

    public function getRoleLabel(): string
    {
        if ($this->isAgen()) {
            return '🤝 Agen';
        }

        if ($this->isPremium()) {
            return '⭐ Premium';
        }

        return '👤 Member';
    }

    public function getMembershipLabel(): string
    {
        if ($this->isAgen()) {
            return '🤝 AGEN';
        }

        if ($this->isPremium()) {
            return '⭐ PREMIUM';
        }

        return '👤 MEMBER';
    }

    public function getDiscount(): int
    {
        if ($this->isAgen()) {
            return 25;
        }

        if ($this->isPremium()) {
            return 10;
        }

        return 0;
    }

    public function canAccessCuciGudang(): bool
    {
        return $this->isAgen() || $this->isPremium();
    }

    public function getPremiumExpiredAt()
    {
        $membership = $this->activeMembership();

        if (!$membership) {
            return null;
        }

        return $membership->expired_at;
    }

    public function getPremiumRemainingDays(): int
    {
        $expiredAt = $this->getPremiumExpiredAt();

        if (!$expiredAt) {
            return 0;
        }

        return max(
            0,
            now()->diffInDays($expiredAt, false)
        );
    }

    public function upgradeToAgen()
    {
        $this->update([
            'role' => 'agen',
            'agen_since' => now(),
        ]);
    }

    public function canUpgradeToAgen(): bool
    {
        return $this->total_spent >= 15000000;
    }

    public function getRemainingToAgen(): float
    {
        return max(
            0,
            15000000 - (float) $this->total_spent
        );
    }

    public function getFullNameAttribute(): string
    {
        $firstName = trim($this->first_name ?? '');
        $lastName = trim($this->last_name ?? '');

        $fullName = trim($firstName . ' ' . $lastName);

        if ($fullName === '') {
            return $this->name ?? '';
        }

        return $fullName;
    }

    public function cart()
    {
        return $this->hasOne(\App\Models\Cart::class);
    }

    public function wishlists()
    {
        return $this->hasMany(\App\Models\Wishlist::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}