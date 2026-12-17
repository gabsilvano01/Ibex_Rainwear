<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberSliderImage extends Model
{
    protected $fillable = [
        'member_slider_id',
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function slider(): BelongsTo
    {
        return $this->belongsTo(MemberSlider::class, 'member_slider_id');
    }
}