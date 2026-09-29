<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'members';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
        'status',
        'membership_type',
        'joined_date',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'joined_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    /**
     * Member dimiliki oleh satu User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah member aktif.
     */
    public function isActive(): bool
    {
        return $this->status === 'aktif';
    }

    /**
     * Cek apakah member nonaktif.
     */
    public function isInactive(): bool
    {
        return $this->status === 'nonaktif';
    }

    /**
     * Cek apakah member sedang suspend.
     */
    public function isSuspended(): bool
    {
        return $this->status === 'suspend';
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP TYPE
    |--------------------------------------------------------------------------
    */

    /**
     * Cek apakah tipe membership Member biasa.
     */
    public function isMember(): bool
    {
        return $this->membership_type === 'member';
    }

    /**
     * Cek apakah tipe membership Premium.
     */
    public function isPremium(): bool
    {
        return $this->membership_type === 'premium';
    }

    /**
     * Cek apakah tipe membership Agen.
     */
    public function isAgent(): bool
    {
        return $this->membership_type === 'agent';
    }

    /*
    |--------------------------------------------------------------------------
    | LABEL
    |--------------------------------------------------------------------------
    */

    /**
     * Label status untuk tampilan admin.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
            'suspend' => 'Suspend',
            default => ucfirst($this->status ?? '-'),
        };
    }

    /**
     * Label tipe membership.
     */
    public function getMembershipTypeLabelAttribute(): string
    {
        return match ($this->membership_type) {
            'member' => 'Member',
            'premium' => 'Premium',
            'agent' => 'Agen',
            default => 'Member',
        };
    }

    /**
     * Format tanggal bergabung.
     */
    public function getJoinedDateLabelAttribute(): string
    {
        if (!$this->joined_date) {
            return '-';
        }

        return $this->joined_date->format('d M Y');
    }
}