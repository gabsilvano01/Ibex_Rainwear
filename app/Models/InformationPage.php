<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InformationPage extends Model
{
    use HasFactory;

    protected $table = 'information_pages';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'page_type',
        'show_in_nav',
        'banner_image',
        'banner_mobile',
        'banner_height_desktop',
        'banner_height_mobile',
        'banner_fit',
        'banner_position',
        'about_content',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'show_in_nav' => 'boolean',
            'sort_order' => 'integer',
            'banner_height_desktop' => 'integer',
            'banner_height_mobile' => 'integer',
            'about_content' => 'array',
        ];
    }

    /**
     * Scope untuk halaman yang aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    /**
     * Scope untuk halaman yang ditampilkan di navigasi.
     */
    public function scopeVisibleInNavigation(Builder $query): Builder
    {
        return $query
            ->where('status', true)
            ->where('show_in_nav', true);
    }

    /**
     * Scope pengurutan halaman.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
