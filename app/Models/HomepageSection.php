<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $table = 'homepage_sections';

    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'description',
        'image',
        'video',
        'button_text',
        'button_link',
        'settings',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope hanya section yang aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope berdasarkan key section.
     */
    public function scopeKey(
        Builder $query,
        string $key
    ): Builder {
        return $query->where('section_key', $key);
    }

    /**
     * Scope mengurutkan section.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc');
    }

    /**
     * Ambil setting tertentu.
     */
    public function getSetting(
        string $key,
        $default = null
    ) {
        return data_get(
            $this->settings ?? [],
            $key,
            $default
        );
    }

    /**
     * Simpan setting tertentu.
     */
    public function setSetting(
        string $key,
        $value
    ): void {
        $settings = $this->settings ?? [];

        data_set(
            $settings,
            $key,
            $value
        );

        $this->settings = $settings;
    }
}