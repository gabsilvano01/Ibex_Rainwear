<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $table = 'banners';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'type',
        'sort_order',
        'recommended_size',
        'placement',
        'link',
        'button_text',
        'button_link',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Label tipe banner.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'hero' => 'Hero Banner',
            'promo' => 'Promo / Home Banner',
            'full_width' => 'Full Width Banner',
            default => 'Banner',
        };
    }

    /**
     * Ukuran banner berdasarkan tipe.
     */
    public function getRecommendedSizeLabelAttribute(): string
    {
        return match ($this->type) {
            'hero' => '1920 × 650 px',
            'promo' => '600 × 300 px',
            'full_width' => '1920 × 450 px',
            default => '-',
        };
    }

    /**
     * Posisi banner berdasarkan tipe.
     */
    public function getPlacementLabelAttribute(): string
    {
        return match ($this->type) {
            'hero' => 'Homepage - Bagian Atas',
            'promo' => 'Homepage - Bagian Tengah',
            'full_width' => 'Homepage - Bagian Bawah',
            default => '-',
        };
    }

    /**
     * Status banner.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status ? 'Aktif' : 'Nonaktif';
    }

    /**
     * Class badge status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return $this->status
            ? 'active'
            : 'inactive';
    }

    /**
     * Scope banner aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope berdasarkan tipe banner.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Urutkan banner berdasarkan sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc');
    }
}