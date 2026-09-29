<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'is_new',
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
        'is_new'            => 'boolean',
        'clearance_active'  => 'boolean',
        'flash_sale_active' => 'boolean',
        'featured'          => 'boolean',
        'status'            => 'boolean',

        // Decimal
        'price'             => 'decimal:2',
        'discount_price'    => 'decimal:2',
        'premium_price'     => 'decimal:2',
        'agent_price'       => 'decimal:2',
        'clearance_price'   => 'decimal:2',
        'flash_sale_price'  => 'decimal:2',

        // Integer
        'premium_max_qty'   => 'integer',
        'agent_max_qty'     => 'integer',
        'clearance_stock'   => 'integer',
        'flash_sale_stock'  => 'integer',
        'stock'             => 'integer',
        'sold_count'        => 'integer',

        // Date
        'flash_sale_start'  => 'datetime',
        'flash_sale_end'    => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | ROUTE MODEL BINDING
    |--------------------------------------------------------------------------
    */

    public function getRouteKeyName()
    {
        return 'slug';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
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
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Produk aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Produk baru.
     */
    public function scopeNew($query)
    {
        return $query
            ->where('status', true)
            ->where('is_new', true);
    }

    /**
     * Produk yang masih tersedia.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Produk yang stoknya habis.
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | FLASH SALE
    |--------------------------------------------------------------------------
    */

    /**
     * Mengecek apakah Flash Sale sedang aktif.
     */
    public function isFlashSaleActive(): bool
    {
        if (!$this->flash_sale_active) {
            return false;
        }

        if ($this->flash_sale_price === null) {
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

    /**
     * Mengecek apakah Flash Sale belum dimulai.
     */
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

    /**
     * Mengecek apakah Flash Sale sudah berakhir.
     */
    public function isFlashSaleEnded(): bool
    {
        if (!$this->flash_sale_end) {
            return false;
        }

        return now()->gt($this->flash_sale_end);
    }

    /**
     * Mengecek stok Flash Sale.
     */
    public function hasFlashSaleStock(): bool
    {
        if ($this->flash_sale_stock === null) {
            return $this->stock > 0;
        }

        return $this->flash_sale_stock > 0;
    }

    /**
     * Mengecek apakah Flash Sale bisa digunakan.
     */
    public function isFlashSaleAvailable(): bool
    {
        return $this->isFlashSaleActive()
            && $this->hasFlashSaleStock();
    }

    /**
     * Alias agar kode lama yang menggunakan
     * canUseFlashSale() tetap berjalan.
     */
    public function canUseFlashSale(): bool
    {
        return $this->isFlashSaleAvailable();
    }

    /**
     * Harga normal.
     */
    public function getNormalPrice(): float
    {
        return (float) $this->price;
    }

    /**
     * Harga Flash Sale.
     */
    public function getFlashSalePrice(): ?float
    {
        if ($this->flash_sale_price === null) {
            return null;
        }

        return (float) $this->flash_sale_price;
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

        if ($this->clearance_price === null) {
            return false;
        }

        return true;
    }

    public function hasClearanceStock(): bool
    {
        if ($this->clearance_stock === null) {
            return $this->stock > 0;
        }

        return $this->clearance_stock > 0;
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
        $isAgent   = $this->isAgentUser($user);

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
        $finalPrice  = (float) $this->getFinalPrice($user);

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
        $isAgent   = $this->isAgentUser($user);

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
    | STOCK
    |--------------------------------------------------------------------------
    */

    /**
     * Mengecek apakah stok mencukupi.
     */
    public function hasStock(int $quantity = 1): bool
    {
        return $quantity > 0
            && $this->stock >= $quantity;
    }

    /**
     * Mengurangi stok produk.
     */
    public function decreaseStock(int $quantity): bool
    {
        if ($quantity <= 0 || $this->stock < $quantity) {
            return false;
        }

        $this->decrement('stock', $quantity);

        return true;
    }

    /**
     * Menambah stok produk.
     */
    public function increaseStock(int $quantity): bool
    {
        if ($quantity <= 0) {
            return false;
        }

        $this->increment('stock', $quantity);

        return true;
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