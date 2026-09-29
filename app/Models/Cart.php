<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    protected $table = 'carts';

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'items',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'quantity' => 'integer',
        'items' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | USER RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | PRODUCT RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SUBTOTAL
    |--------------------------------------------------------------------------
    */

    public function getSubtotal($user = null): float
    {
        $user ??= $this->user;

        if (!$this->product) {
            return 0;
        }

        if (method_exists($this->product, 'getFinalPrice')) {
            $price = $this->product->getFinalPrice($user);
        } else {
            $price = $this->product->price ?? 0;
        }

        return (float) $price * (int) $this->quantity;
    }

    /*
    |--------------------------------------------------------------------------
    | TOTAL
    |--------------------------------------------------------------------------
    */

    public function getTotalAttribute(): float
    {
        return $this->getSubtotal($this->user);
    }
}