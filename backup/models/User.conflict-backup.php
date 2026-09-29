<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

<<<<<<< HEAD

=======
>>>>>>> 448134df1daa6ba775993a1a118613577395a1f9
    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
<<<<<<< HEAD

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


=======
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

>>>>>>> 448134df1daa6ba775993a1a118613577395a1f9
    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */

    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD

=======
>>>>>>> 448134df1daa6ba775993a1a118613577395a1f9
    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

<<<<<<< HEAD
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


    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP MEMBERSHIP
    |--------------------------------------------------------------------------
    |
    | Satu user dapat memiliki beberapa riwayat membership.
    |
    */

=======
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
>>>>>>> 448134df1daa6ba775993a1a118613577395a1f9
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

<<<<<<< HEAD

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP PREMIUM AKTIF
    |--------------------------------------------------------------------------
    |
    | Premium ditentukan dari:
    |
    | - status = active
    | - payment_status = paid
    | - expired_at masih lebih besar dari sekarang
    |
    */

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


    /*
    |--------------------------------------------------------------------------
    | CEK ROLE AGEN
    |--------------------------------------------------------------------------
    */

    public function isAgen(): bool
    {
        return $this->role === 'agen';
    }


    /*
    |--------------------------------------------------------------------------
    | CEK MEMBER
    |--------------------------------------------------------------------------
    |
    | Premium tetap merupakan member.
    | Jadi Premium juga akan mengembalikan true.
    |
    */

    public function isMember(): bool
    {
        return $this->role === 'member';
    }


    /*
    |--------------------------------------------------------------------------
    | CEK PREMIUM
    |--------------------------------------------------------------------------
    |
    | Premium TIDAK ditentukan dari role.
    |
    | Premium ditentukan dari membership yang:
    |
    | - active
    | - paid
    | - belum expired
    |
    */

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


    /*
    |--------------------------------------------------------------------------
    | CEK MEMBER ATAU PREMIUM
    |--------------------------------------------------------------------------
    |
    | Berguna untuk halaman dashboard member.
    |
    */

    public function isMemberOrPremium(): bool
    {
        return $this->isMember() || $this->isPremium();
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE LABEL
    |--------------------------------------------------------------------------
    */

    public function getRoleLabel(): string
    {
        /*
        |--------------------------------------------------------------------------
        | AGEN
        |--------------------------------------------------------------------------
        */

        if ($this->isAgen()) {
            return '🤝 Agen';
        }


        /*
        |--------------------------------------------------------------------------
        | PREMIUM
        |--------------------------------------------------------------------------
        */

        if ($this->isPremium()) {
            return '⭐ Premium';
        }


        /*
        |--------------------------------------------------------------------------
        | MEMBER
        |--------------------------------------------------------------------------
        */

        return '👤 Member';
    }


    /*
    |--------------------------------------------------------------------------
    | STATUS LABEL
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk menampilkan status akun di navbar/dashboard.
    |
    */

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


    /*
    |--------------------------------------------------------------------------
    | DISKON
    |--------------------------------------------------------------------------
    */

    public function getDiscount(): int
    {
        /*
        |--------------------------------------------------------------------------
        | AGEN
        |--------------------------------------------------------------------------
        */

        if ($this->isAgen()) {
            return 25;
        }


        /*
        |--------------------------------------------------------------------------
        | PREMIUM
        |--------------------------------------------------------------------------
        */

        if ($this->isPremium()) {
            return 10;
        }


        /*
        |--------------------------------------------------------------------------
        | MEMBER
        |--------------------------------------------------------------------------
        */

        return 0;
    }


    /*
    |--------------------------------------------------------------------------
    | AKSES CUCI GUDANG
    |--------------------------------------------------------------------------
    |
    | Premium = boleh
    | Agen    = boleh
    | Member  = tidak boleh
    |
    */

    public function canAccessCuciGudang(): bool
    {
        return $this->isAgen() || $this->isPremium();
    }


    /*
    |--------------------------------------------------------------------------
    | CEK SISA MASA PREMIUM
    |--------------------------------------------------------------------------
    */

    public function getPremiumExpiredAt()
    {
        $membership = $this->activeMembership();

        if (!$membership) {
            return null;
        }

        return $membership->expired_at;
    }


    /*
    |--------------------------------------------------------------------------
    | CEK JUMLAH HARI PREMIUM
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | UPGRADE KE AGEN
    |--------------------------------------------------------------------------
    */

    public function upgradeToAgen()
    {
        $this->update([
            'role' => 'agen',
            'agen_since' => now(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | CEK BISA UPGRADE KE AGEN
    |--------------------------------------------------------------------------
    */

    public function canUpgradeToAgen(): bool
    {
        return $this->total_spent >= 15000000;
    }


    /*
    |--------------------------------------------------------------------------
    | SISA BELANJA UNTUK AGEN
    |--------------------------------------------------------------------------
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
    | FULL NAME
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        $firstName = trim($this->first_name ?? '');
        $lastName = trim($this->last_name ?? '');

        $fullName = trim(
            $firstName . ' ' . $lastName
        );


        /*
        |--------------------------------------------------------------------------
        | Jika first_name dan last_name kosong
        |--------------------------------------------------------------------------
        */

        if ($fullName === '') {
            return $this->name ?? '';
        }

        return $fullName;
    }


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    public function cart()
    {
        return $this->hasOne(
            \App\Models\Cart::class
        );
    }


    /*
    |--------------------------------------------------------------------------
    | WISHLIST
    |--------------------------------------------------------------------------
    |
    | Satu user dapat memiliki banyak produk wishlist.
    |
    */

    public function wishlists()
    {
        return $this->hasMany(
            \App\Models\Wishlist::class
        );
=======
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
>>>>>>> 448134df1daa6ba775993a1a118613577395a1f9
    }
}