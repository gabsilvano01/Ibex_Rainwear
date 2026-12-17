<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentOwnedProductStock extends Model
{
    use HasFactory;

    protected $table = 'agent_owned_product_stocks';

    protected $fillable = [
        'agent_id',
        'product_id',
        'stock_bags',
        'pcs_per_bag',
    ];

    protected $casts = [
        'agent_id' => 'integer',
        'product_id' => 'integer',
        'stock_bags' => 'integer',
        'pcs_per_bag' => 'integer',
    ];

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getTotalStockAttribute(): int
    {
        return (int) $this->stock_bags
            * (int) $this->pcs_per_bag;
    }
}
