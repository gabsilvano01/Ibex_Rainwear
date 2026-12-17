<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'password',
        'date_of_birth',
        'cell_phone',
        'shipping_recipient_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_province',
        'shipping_postal_code',
        'advertisement_agreement',
        'role',
        'total_spent',
        'agen_since',
        'photo',
        'is_free_shipping',
        'has_agen_discount',
        'registered_by_admin_at',
        'password_changed_at',
        'is_verified',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'advertisement_agreement' => 'boolean',
            'total_spent' => 'decimal:2',
            'agen_since' => 'datetime',
            'is_free_shipping' => 'boolean',
            'has_agen_discount' => 'boolean',
            'registered_by_admin_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'is_verified' => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    /**
 * Satu User mempunyai satu data Member.
 */
public function member()
{
    return $this->hasOne(Member::class);
}

/**
 * Satu User mempunyai satu data Agent.
 */
public function agent()
{
    return $this->hasOne(Agent::class, 'user_id', 'id');
}

    /**
     * Satu User mempunyai banyak Membership.
     */
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * Satu User mempunyai satu Cart.
     */
    public function cart()
    {
        return $this->hasOne(\App\Models\Cart::class);
    }

    /**
     * Satu User mempunyai banyak Wishlist.
     */
    public function wishlists()
    {
        return $this->hasMany(\App\Models\Wishlist::class);
    }

    /**
     * Satu User mempunyai banyak Order.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVE MEMBERSHIP
    |--------------------------------------------------------------------------
    |
    | PENTING:
    | Jangan membuat method activeMembership() yang mengembalikan
    | ->first(), karena Laravel akan menganggapnya sebagai Relationship.
    |
    | Kita gunakan Accessor:
    |
    | $user->activeMembership
    |
    */

    public function getActiveMembershipAttribute()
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

    /*
    |--------------------------------------------------------------------------
    | ROLE
    |--------------------------------------------------------------------------
    */

    /**
     * Apakah user Agent?
     */
    public function isAgen(): bool
    {
        return in_array($this->role, [
            'agen',
            'agent',
        ], true);
    }

    /**
     * Apakah user Customer?
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Apakah user Member biasa?
     *
     * Customer yang belum mempunyai Premium aktif.
     */
    public function isMember(): bool
    {
        return $this->role === 'customer'
            && !$this->isPremium();
    }

    /**
     * Apakah user Premium?
     *
     * Premium harus:
     * - role customer
     * - membership aktif
     * - pembayaran sudah paid
     * - belum expired
     */
    public function isPremium(): bool
    {
        if (!$this->isCustomer()) {
            return false;
        }

        return $this->memberships()
            ->whereIn('plan', [
                'premium',
                'IBEX Premium',
            ])
            ->where('status', 'active')
            ->where('payment_status', 'paid')
            ->where(function ($query) {
                $query->whereNull('expired_at')
                    ->orWhere('expired_at', '>', now());
            })
            ->exists();
    }

    /**
     * Apakah Member atau Premium?
     */
    public function isMemberOrPremium(): bool
    {
        return $this->isMember() || $this->isPremium();
    }

    /*
    |--------------------------------------------------------------------------
    | CUSTOMER CATEGORY
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil kategori customer.
     *
     * Hasil:
     * - agent
     * - premium
     * - member
     */
    public function getCustomerCategory(): string
    {
        if ($this->isAgen()) {
            return 'agent';
        }

        if ($this->isPremium()) {
            return 'premium';
        }

        return 'member';
    }

    /**
     * Label kategori customer.
     */
    public function getRoleLabel(): string
    {
        return match ($this->getCustomerCategory()) {
            'agent' => '🤝 Agen',
            'premium' => '⭐ Premium',
            default => '👤 Member',
        };
    }

    /**
     * Label membership.
     */
    public function getMembershipLabel(): string
    {
        return match ($this->getCustomerCategory()) {
            'agent' => '🤝 AGEN',
            'premium' => '⭐ PREMIUM',
            default => '👤 MEMBER',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | DISCOUNT
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | SPECIAL ACCESS
    |--------------------------------------------------------------------------
    */

    public function canAccessCuciGudang(): bool
    {
        return $this->isAgen() || $this->isPremium();
    }

    /*
    |--------------------------------------------------------------------------
    | PREMIUM INFORMATION
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil tanggal expired Premium aktif.
     */
    public function getPremiumExpiredAt()
    {
        $membership = $this->activeMembership;

        if (!$membership) {
            return null;
        }

        return $membership->expired_at;
    }

    /**
     * Mengambil sisa hari Premium.
     */
    public function getPremiumRemainingDays(): int
    {
        $expiredAt = $this->getPremiumExpiredAt();

        if (!$expiredAt) {
            return 0;
        }

        return max(
            0,
            (int) now()->diffInDays(
                $expiredAt,
                false
            )
        );
    }

    /**
     * Apakah mempunyai membership aktif?
     */
    public function hasActiveMembership(): bool
    {
        return $this->activeMembership !== null;
    }

    /*
    |--------------------------------------------------------------------------
    | AGENT
    |--------------------------------------------------------------------------
    */

    /**
     * Upgrade user menjadi Agent.
     */
    public function upgradeToAgen()
    {
        $this->update([
            'role' => 'agen',
            'agen_since' => now(),
        ]);
    }

    /**
     * Apakah memenuhi syarat Agent?
     */
    public function canUpgradeToAgen(): bool
    {
        return (float) $this->total_spent >= 15000000;
    }

    /**
     * Sisa belanja untuk menjadi Agent.
     */
    public function getRemainingToAgen(): float
    {
        return max(
            0,
            15000000 - (float) $this->total_spent
        );
    }

    /*
    |--------------------------------------------------------------------------
    | NAME
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        $firstName = trim(
            $this->first_name ?? ''
        );

        $lastName = trim(
            $this->last_name ?? ''
        );

        $fullName = trim(
            $firstName . ' ' . $lastName
        );

        if ($fullName === '') {
            return $this->name ?? '';
        }

        return $fullName;
    }

    /*
    |--------------------------------------------------------------------------
    | FREE SHIPPING
    |--------------------------------------------------------------------------
    */

    public function hasFreeShipping(): bool
    {
        return $this->isAgen()
            || (bool) $this->is_free_shipping;
    }

    /*
    |--------------------------------------------------------------------------
    | AGENT DISCOUNT
    |--------------------------------------------------------------------------
    */

    public function hasAgenDiscount(): bool
    {
        return $this->isAgen()
            || (bool) $this->has_agen_discount;
    }
}