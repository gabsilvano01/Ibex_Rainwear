<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PremiumPageSetting extends Model
{
    /**
     * Nama tabel pengaturan Premium.
     */
    protected $table = 'premium_page_settings';

    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'banner_image',

        'eyebrow',
        'title',
        'description',

        'membership_label',
        'membership_name',

        'price',
        'duration_months',

        'benefits',

        'button_text',
        'is_active',

        'primary_color',
        'secondary_color',
        'text_color',
        'background_color',
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected $casts = [
        'price' => 'integer',
        'duration_months' => 'integer',
        'benefits' => 'array',
        'is_active' => 'boolean',
    ];
}
