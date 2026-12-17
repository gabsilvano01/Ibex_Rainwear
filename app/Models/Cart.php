<?php

namespace App\Models;

use App\Services\ProductPurchaseService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'items',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'items' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Menghitung subtotal keranjang.
     */
    public function getSubtotal($user = null): float
    {
        $user ??= $this->user;

        if (!$this->product) {
            return 0.0;
        }

        $price = method_exists(
            $this->product,
            'getFinalPrice'
        )
            ? $this->product->getFinalPrice($user)
            : ($this->product->price ?? 0);

        $quantityPcs = (
            new ProductPurchaseService()
        )->quantityInPieces(
            $user,
            (int) $this->quantity
        );

        return (float) $price * $quantityPcs;
    }

    public function getTotalAttribute(): float
    {
        return $this->getSubtotal($this->user);
    }
}