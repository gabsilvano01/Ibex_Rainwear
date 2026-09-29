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
        'email',
        'password',
        'role',
        'phone',
        'photo',
        'is_free_shipping',
        'has_agen_discount',
        'registered_by_admin_at',
        'password_changed_at',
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

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_free_shipping' => 'boolean',
        'has_agen_discount' => 'boolean',
        'registered_by_admin_at' => 'datetime',
        'password_changed_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | HELPER METHODS
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    /**
     * Cek apakah user adalah agent.
     *
     * Catatan:
     * Role agent tetap didukung jika sistem lama kamu masih
     * menggunakan role = agent.
     */
    public function isAgent(): bool
    {
        return $this->role === 'agent';
    }

    /**
     * Cek apakah user mendapatkan free shipping.
     */
    public function hasFreeShipping(): bool
    {
        return $this->isAgent() || $this->is_free_shipping;
    }

    /**
     * Cek apakah user mendapatkan diskon agen.
     */
    public function hasAgenDiscount(): bool
    {
        return $this->isAgent() || $this->has_agen_discount;
    }

    /**
     * Cek apakah user didaftarkan oleh admin.
     */
    public function isRegisteredByAdmin(): bool
    {
        return !is_null($this->registered_by_admin_at);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI MEMBER
    |--------------------------------------------------------------------------
    */

    /**
     * User mempunyai satu data member.
     *
     * users
     *   ↓
     * members
     */
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI AGENT
    |--------------------------------------------------------------------------
    */

    /**
     * User mempunyai satu data agent.
     *
     * users
     *   ↓
     * agents
     */
    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI MEMBERSHIP
    |--------------------------------------------------------------------------
    */

    /**
     * User mempunyai banyak riwayat membership.
     *
     * Contoh:
     *
     * User
     * ├── Premium 2026
     * ├── Premium 2027
     * └── Agen
     */
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    /**
     * Mengambil membership aktif terbaru.
     *
     * Ini yang nanti bisa digunakan pada halaman
     * Customer Detail untuk menampilkan:
     *
     * MEMBER
     * PREMIUM
     * atau AGEN.
     */
    public function activeMembership()
    {
        return $this->hasOne(Membership::class)
            ->where('status', 'active')
            ->latestOfMany();
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI ORDERS
    |--------------------------------------------------------------------------
    */

    /**
     * User mempunyai banyak order.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP HELPER
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah user mempunyai membership aktif.
     */
    public function hasActiveMembership(): bool
    {
        $membership = $this->activeMembership;

        if (!$membership) {
            return false;
        }

        return $membership->isActive();
    }

    /**
     * Ambil membership aktif.
     */
    public function getCurrentMembershipAttribute()
    {
        return $this->activeMembership;
    }

    /**
     * Cek apakah user Premium aktif.
     */
    public function isPremium(): bool
    {
        $membership = $this->activeMembership;

        return $membership
            && $membership->isPremium()
            && $membership->isActive();
    }

    /**
     * Cek apakah user Agen berdasarkan membership.
     *
     * Tetap mendukung role = agent dari sistem lama.
     */
    public function isMembershipAgent(): bool
    {
        if ($this->isAgent()) {
            return true;
        }

        $membership = $this->activeMembership;

        return $membership
            && $membership->isAgent()
            && $membership->isActive();
    }

    /**
     * Mendapatkan label membership user.
     */
    public function getMembershipLabelAttribute(): string
    {
        // Jika role masih agent dari sistem lama
        if ($this->isAgent()) {
            return 'Agen';
        }

        $membership = $this->activeMembership;

        // Tidak ada membership berbayar
        if (!$membership || !$membership->isActive()) {
            return 'Member';
        }

        if ($membership->isAgent()) {
            return 'Agen';
        }

        if ($membership->isPremium()) {
            return 'Premium';
        }

        return 'Member';
    }
}