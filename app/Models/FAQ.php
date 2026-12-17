<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    protected $table = 'faqs';

    protected $fillable = [
        'question',
        'answer',
        'category',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Mengambil FAQ aktif berdasarkan urutan tampilan.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Memfilter FAQ berdasarkan kategori.
     */
    public function scopeByCategory(
        Builder $query,
        string $category
    ): Builder {
        return $query->where('category', $category);
    }
}
