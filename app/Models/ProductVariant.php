<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'name',
        'sku',
        'stock',
        'flash_sale_stock',
        'clearance_stock',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'product_id' => 'integer',
        'stock' => 'integer',
        'flash_sale_stock' => 'integer',
        'clearance_stock' => 'integer',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(
            ProductVariantImage::class,
            'product_variant_id'
        )
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_variant_id');
    }

    public function availableStock(string $purchaseType = 'regular'): int
    {
        return match ($purchaseType) {
            'flash_sale' => max(0, (int) ($this->flash_sale_stock ?? 0)),
            'clearance' => max(0, (int) ($this->clearance_stock ?? 0)),
            default => max(0, (int) ($this->stock ?? 0)),
        };
    }

    public function decreaseStock(
        int $quantity,
        string $purchaseType = 'regular'
    ): bool {
        if ($quantity <= 0) {
            return false;
        }

        $column = match ($purchaseType) {
            'flash_sale' => 'flash_sale_stock',
            'clearance' => 'clearance_stock',
            default => 'stock',
        };

        $available = (int) ($this->{$column} ?? 0);

        if ($available < $quantity) {
            return false;
        }

        $this->decrement($column, $quantity);

        return true;
    }
}