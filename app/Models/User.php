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

        'advertisement_agreement',

        'role',

        'total_spent',
        'agen_since',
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

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }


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
    }
}