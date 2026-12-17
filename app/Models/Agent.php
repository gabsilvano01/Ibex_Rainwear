<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_id',
        'agent_code',
        'store_name',
        'store_address',
        'status',
        'registered_date',
        'discount_percentage',
    ];

    protected $casts = [
        'status' => 'boolean',
        'registered_date' => 'datetime',
        'discount_percentage' => 'decimal:2',
    ];

    /**
     * Akun pengguna pemilik Agen.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
