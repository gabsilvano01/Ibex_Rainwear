<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Product extends Model
{
    use HasFactory;

    /*
    |--------------------------------------------------------------------------
    | FILLABLE
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        // Product
        'category_id',
        'name',
        'sku',
        'slug',
        'description',

        // Harga
        'price',
        'discount_price',
        'premium_price',
        'premium_max_qty',
        'agent_price',
        'agent_max_qty',

        // Cuci Gudang
        'clearance_active',
        'clearance_price',
        'clearance_stock',

        // Flash Sale
        'flash_sale_active',
        'flash_sale_price',
        'flash_sale_start',
        'flash_sale_end',
        'flash_sale_stock',

        // Stock
        'stock',
        'sold_count',

        // Variant
        'size',
        'color',

        // Image
        'image',

        // Settings
        'featured',
        'status',
    ];


    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        // Boolean
        'clearance_active' => 'boolean',
        'flash_sale_active' => 'boolean',
        'featured' => 'boolean',
        'status' => 'boolean',

        // Decimal
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'premium_price' => 'decimal:2',
        'agent_price' => 'decimal:2',
        'clearance_price' => 'decimal:2',
        'flash_sale_price' => 'decimal:2',

        // Integer
        'premium_max_qty' => 'integer',
        'agent_max_qty' => 'integer',
        'clearance_stock' => 'integer',
        'flash_sale_stock' => 'integer',
        'stock' => 'integer',
        'sold_count' => 'integer',

        // Date
        'flash_sale_start' => 'datetime',
        'flash_sale_end' => 'datetime',
    ];


    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIP
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }


    /*
    |--------------------------------------------------------------------------
    | FLASH SALE
    |--------------------------------------------------------------------------
    */

    public function isFlashSaleActive(): bool
    {
        if (!$this->flash_sale_active) {
            return false;
        }

        if (!$this->flash_sale_price) {
            return false;
        }

        if (!$this->flash_sale_start || !$this->flash_sale_end) {
            return false;
        }

        return now()->between(
            $this->flash_sale_start,
            $this->flash_sale_end
        );
    }


    public function isFlashSaleUpcoming(): bool
    {
        if (!$this->flash_sale_active) {
            return false;
        }

        if (!$this->flash_sale_start) {
            return false;
        }

        return now()->lt($this->flash_sale_start);
    }


    public function isFlashSaleEnded(): bool
    {
        if (!$this->flash_sale_end) {
            return false;
        }

        return now()->gt($this->flash_sale_end);
    }


    public function hasFlashSaleStock(): bool
    {
        return is_null($this->flash_sale_stock)
            || $this->flash_sale_stock > 0;
    }


    public function isFlashSaleAvailable(): bool
    {
        return $this->isFlashSaleActive()
            && $this->hasFlashSaleStock();
    }


    /*
    |--------------------------------------------------------------------------
    | CUCI GUDANG
    |--------------------------------------------------------------------------
    */

    public function isClearanceActive(): bool
    {
        if (!$this->clearance_active) {
            return false;
        }

        if (!$this->clearance_price) {
            return false;
        }

        return true;
    }


    public function hasClearanceStock(): bool
    {
        return is_null($this->clearance_stock)
            || $this->clearance_stock > 0;
    }


    public function isClearanceAvailable(): bool
    {
        return $this->isClearanceActive()
            && $this->hasClearanceStock();
    }


    /*
    |--------------------------------------------------------------------------
    | USER TYPE
    |--------------------------------------------------------------------------
    */

    protected function isPremiumUser($user): bool
    {
        return $user
            && method_exists($user, 'isPremium')
            && $user->isPremium();
    }


    protected function isAgentUser($user): bool
    {
        if (!$user) {
            return false;
        }

        if (
            method_exists($user, 'isAgen')
            && $user->isAgen()
        ) {
            return true;
        }

        if (
            method_exists($user, 'isAgent')
            && $user->isAgent()
        ) {
            return true;
        }

        if (
            method_exists($user, 'isMembershipAgent')
            && $user->isMembershipAgent()
        ) {
            return true;
        }

        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | FINAL PRICE
    |--------------------------------------------------------------------------
    |
    | Urutan:
    |
    | 1. Flash Sale - Premium/Agen
    | 2. Cuci Gudang - Premium/Agen
    | 3. Premium
    | 4. Agen
    | 5. Diskon Umum
    | 6. Normal
    |
    */

    public function getFinalPrice($user = null)
    {
        $isPremium = $this->isPremiumUser($user);
        $isAgent = $this->isAgentUser($user);

        /*
        |--------------------------------------------------------------------------
        | FLASH SALE
        |--------------------------------------------------------------------------
        */

        if (
            ($isPremium || $isAgent)
            && $this->isFlashSaleAvailable()
        ) {
            return $this->flash_sale_price;
        }


        /*
        |--------------------------------------------------------------------------
        | CUCI GUDANG
        |--------------------------------------------------------------------------
        */

        if (
            ($isPremium || $isAgent)
            && $this->isClearanceAvailable()
        ) {
            return $this->clearance_price;
        }


        /*
        |--------------------------------------------------------------------------
        | PREMIUM
        |--------------------------------------------------------------------------
        */

        if (
            $isPremium
            && !is_null($this->premium_price)
        ) {
            return $this->premium_price;
        }


        /*
        |--------------------------------------------------------------------------
        | AGEN
        |--------------------------------------------------------------------------
        */

        if (
            $isAgent
            && !is_null($this->agent_price)
        ) {
            return $this->agent_price;
        }


        /*
        |--------------------------------------------------------------------------
        | DISKON UMUM
        |--------------------------------------------------------------------------
        */

        if (!is_null($this->discount_price)) {
            return $this->discount_price;
        }


        /*
        |--------------------------------------------------------------------------
        | NORMAL
        |--------------------------------------------------------------------------
        */

        return $this->price;
    }


    /*
    |--------------------------------------------------------------------------
    | DISCOUNT PERCENTAGE
    |--------------------------------------------------------------------------
    */

    public function getDiscountPercentage($user = null): int
    {
        $normalPrice = (float) $this->price;
        $finalPrice = (float) $this->getFinalPrice($user);

        if ($normalPrice <= 0) {
            return 0;
        }

        if ($finalPrice >= $normalPrice) {
            return 0;
        }

        return (int) round(
            (($normalPrice - $finalPrice) / $normalPrice) * 100
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PURCHASE LIMIT
    |--------------------------------------------------------------------------
    */

    public function getPurchaseLimit($user = null): ?int
    {
        $isPremium = $this->isPremiumUser($user);
        $isAgent = $this->isAgentUser($user);


        /*
        |--------------------------------------------------------------------------
        | FLASH SALE
        |--------------------------------------------------------------------------
        */

        if (
            ($isPremium || $isAgent)
            && $this->isFlashSaleAvailable()
            && !is_null($this->flash_sale_stock)
        ) {
            return (int) $this->flash_sale_stock;
        }


        /*
        |--------------------------------------------------------------------------
        | CUCI GUDANG
        |--------------------------------------------------------------------------
        */

        if (
            ($isPremium || $isAgent)
            && $this->isClearanceAvailable()
            && !is_null($this->clearance_stock)
        ) {
            return (int) $this->clearance_stock;
        }


        /*
        |--------------------------------------------------------------------------
        | PREMIUM
        |--------------------------------------------------------------------------
        */

        if (
            $isPremium
            && !is_null($this->premium_max_qty)
        ) {
            return (int) $this->premium_max_qty;
        }


        /*
        |--------------------------------------------------------------------------
        | AGEN
        |--------------------------------------------------------------------------
        */

        if (
            $isAgent
            && !is_null($this->agent_max_qty)
        ) {
            return (int) $this->agent_max_qty;
        }


        return null;
    }


    /*
    |--------------------------------------------------------------------------
    | PRICE HELPERS
    |--------------------------------------------------------------------------
    */

    public function hasPremiumPrice(): bool
    {
        return !is_null($this->premium_price);
    }


    public function hasAgentPrice(): bool
    {
        return !is_null($this->agent_price);
    }


    public function hasDiscountPrice(): bool
    {
        return !is_null($this->discount_price);
    }


    /*
    |--------------------------------------------------------------------------
    | FORMATTED PRICE
    |--------------------------------------------------------------------------
    */

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp' . number_format(
            $this->price,
            0,
            ',',
            '.'
        );
    }


    public function getFormattedDiscountPriceAttribute(): ?string
    {
        if (is_null($this->discount_price)) {
            return null;
        }

        return 'Rp' . number_format(
            $this->discount_price,
            0,
            ',',
            '.'
        );
    }


    public function getFormattedPremiumPriceAttribute(): ?string
    {
        if (is_null($this->premium_price)) {
            return null;
        }

        return 'Rp' . number_format(
            $this->premium_price,
            0,
            ',',
            '.'
        );
    }


    public function getFormattedAgentPriceAttribute(): ?string
    {
        if (is_null($this->agent_price)) {
            return null;
        }

        return 'Rp' . number_format(
            $this->agent_price,
            0,
            ',',
            '.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SOLD
    |--------------------------------------------------------------------------
    */

    public function getFormattedSoldCountAttribute(): string
    {
        return number_format(
            $this->sold_count ?? 0,
            0,
            ',',
            '.'
        );
    }
}