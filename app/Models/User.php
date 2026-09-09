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
    | CEK ROLE
    |--------------------------------------------------------------------------
    */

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
        return $this->role === 'premium';
    }


    /*
    |--------------------------------------------------------------------------
    | ROLE LABEL
    |--------------------------------------------------------------------------
    */

    public function getRoleLabel(): string
    {
        return match ($this->role) {

            'member' => '👤 Member',

            'premium' => '⭐ Premium',

            'agen' => '🤝 Agen',

            default => '👤 Member',
        };
    }


    /*
    |--------------------------------------------------------------------------
    | DISKON
    |--------------------------------------------------------------------------
    */

    public function getDiscount(): int
    {
        return match ($this->role) {

            'member' => 0,

            'premium' => 10,

            'agen' => 25,

            default => 0,
        };
    }


    /*
    |--------------------------------------------------------------------------
    | AKSES CUCI GUDANG
    |--------------------------------------------------------------------------
    */

    public function canAccessCuciGudang(): bool
    {
        return $this->isPremium() || $this->isAgen();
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
            15000000 - $this->total_spent
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FULL NAME
    |--------------------------------------------------------------------------
    */

    public function getFullNameAttribute(): string
    {
        return trim(
            $this->first_name . ' ' . $this->last_name
        );
    }
}