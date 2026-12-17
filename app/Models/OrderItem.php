<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'color',
        'quantity',
        'price',
        'discount',
        'is_agent_discount',
        'purchase_type',
        'subtotal',

        // Metadata pengembalian stok
        'stock_source',
        'stock_quantity',
        'pcs_per_bag',
    ];

    protected $attributes = [
        'purchase_type' => 'regular',
    ];

    protected $casts = [
        'order_id' => 'integer',
        'product_id' => 'integer',
        'product_variant_id' => 'integer',
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'is_agent_discount' => 'boolean',
        'subtotal' => 'decimal:2',
        'color' => 'string',

        // Metadata stok
        'stock_source' => 'string',
        'stock_quantity' => 'integer',
        'pcs_per_bag' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(
            ProductVariant::class,
            'product_variant_id'
        );
    }
}
