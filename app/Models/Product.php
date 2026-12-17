<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'slug',
        'description',

        // Harga
        'price',
        'discount_price',
        'premium_price',
        'premium_min_qty',
        'premium_max_qty',
        'agent_price',
        'agent_min_qty',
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

        // Stok umum
        'stock',
        'sold_count',

        // Varian
        'size',
        'color',

        // Gambar
        'image',

        // Pengaturan
        'is_new',
        'featured',
        'is_bestseller',
        'status',
        'archived_at',
    ];

    protected $casts = [
        'is_new'            => 'boolean',
        'clearance_active'  => 'boolean',
        'flash_sale_active' => 'boolean',
        'featured'          => 'boolean',
        'is_bestseller'     => 'boolean',
        'status'            => 'boolean',
        'archived_at'       => 'datetime',

        'price'             => 'decimal:2',
        'discount_price'    => 'decimal:2',
        'premium_price'     => 'decimal:2',
        'agent_price'       => 'decimal:2',
        'clearance_price'   => 'decimal:2',
        'flash_sale_price'  => 'decimal:2',

        'premium_min_qty'   => 'integer',
        'premium_max_qty'   => 'integer',
        'agent_min_qty'     => 'integer',
        'agent_max_qty'     => 'integer',
        'clearance_stock'   => 'integer',
        'flash_sale_stock'  => 'integer',
        'stock'             => 'integer',
        'sold_count'        => 'integer',

        'flash_sale_start'  => 'datetime',
        'flash_sale_end'    => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | ROUTE MODEL BINDING
    |--------------------------------------------------------------------------
    */

    public function resolveRouteBinding($value, $field = null)
    {
        $query = $this->where(
            $field ?? $this->getRouteKeyName(),
            $value
        );

        // Produk arsip tidak dapat dibuka melalui route frontend.
        // Route admin tetap dapat mengaksesnya untuk proses pemulihan.
        if (!request()->routeIs('admin.products.*')) {
            $query->whereNull('archived_at');
        }

        return $query->first();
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

    /**
     * Varian warna produk.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    /**
     * Stok khusus Agen.
     */
    public function agentStocks(): HasMany
    {
        return $this->hasMany(AgentProductStock::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', true)->whereNull('archived_at');
    }

    public function scopeNew($query)
    {
        return $query
            ->where('status', true)
            ->whereNull('archived_at')
            ->where('is_new', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock', '<=', 0);
    }

    /*
    |--------------------------------------------------------------------------
    | FLASH SALE
    |--------------------------------------------------------------------------
    */

    public function isFlashSaleActive(): bool
    {
        if (
            !$this->flash_sale_active
            || $this->flash_sale_price === null
            || (float) $this->flash_sale_price <= 0
            || !$this->flash_sale_start
            || !$this->flash_sale_end
        ) {
            return false;
        }

        return now()->between(
            $this->flash_sale_start,
            $this->flash_sale_end
        );
    }

    public function isFlashSaleUpcoming(): bool
    {
        return (bool) $this->flash_sale_active
            && $this->flash_sale_start !== null
            && now()->lt($this->flash_sale_start);
    }

    public function isFlashSaleEnded(): bool
    {
        return $this->flash_sale_end !== null
            && now()->gt($this->flash_sale_end);
    }

    /**
     * Flash Sale hanya boleh menggunakan flash_sale_stock.
     * Tidak boleh fallback ke products.stock.
     */
    public function hasFlashSaleStock(): bool
    {
        return $this->flash_sale_stock !== null
            && (int) $this->flash_sale_stock > 0;
    }

    public function isFlashSaleAvailable(): bool
    {
        return $this->isFlashSaleActive()
            && $this->hasFlashSaleStock();
    }

    public function canUseFlashSale(): bool
    {
        return $this->isFlashSaleAvailable();
    }

    /*
    |--------------------------------------------------------------------------
    | CUCI GUDANG
    |--------------------------------------------------------------------------
    */

    public function isClearanceActive(): bool
    {
        return (bool) $this->clearance_active
            && $this->clearance_price !== null
            && (float) $this->clearance_price > 0;
    }

    /**
     * Cuci Gudang hanya menggunakan clearance_stock.
     */
    public function hasClearanceStock(): bool
    {
        return $this->clearance_stock !== null
            && (int) $this->clearance_stock > 0;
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
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'isPremium')) {
            return (bool) $user->isPremium();
        }

        return strtolower((string) ($user->role ?? '')) === 'premium';
    }

    protected function isAgentUser($user): bool
    {
        if (!$user) {
            return false;
        }

        foreach ([
            'isAgen',
            'isAgent',
            'isMembershipAgent',
        ] as $method) {
            if (
                method_exists($user, $method)
                && $user->{$method}()
            ) {
                return true;
            }
        }

        return in_array(
            strtolower((string) ($user->role ?? '')),
            ['agen', 'agent'],
            true
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FINAL PRICE
    |--------------------------------------------------------------------------
    */

    /**
     * Harga berdasarkan role dan jenis pembelian.
     *
     * Customer/Member:
     * - Hanya menggunakan price.
     *
     * Premium reguler:
     * - Hanya menggunakan premium_price.
     * - Harga kosong atau nol berarti tidak tersedia.
     *
     * Premium Flash Sale:
     * - Hanya flash_sale_price.
     *
     * Premium Cuci Gudang:
     * - Hanya clearance_price.
     *
     * Agen:
     * - Hanya menggunakan agent_price per pcs.
     * - Diskon pribadi dipotong setelah total subtotal pesanan dihitung.
     */
    public function getFinalPrice(
        $user = null,
        string $purchaseType = 'regular'
    ): float {
        $user = $user ?? auth()->user();

        $purchaseType = strtolower(trim($purchaseType));

        $isPremium = $this->isPremiumUser($user);
        $isAgent = $this->isAgentUser($user);

        // Agen hanya boleh menggunakan pembelian reguler.
        if ($isAgent) {
            if ($purchaseType !== 'regular') {
                return 0.0;
            }

            $basePrice = (float) ($this->agent_price ?? 0);

            if ($basePrice <= 0) {
                return 0.0;
            }

            // Harga satuan Agen tetap harga dasar.
            // Diskon dipotong setelah subtotal seluruh pesanan dihitung.
            return round($basePrice, 2);
        }

        // Flash Sale hanya untuk Premium.
        if ($purchaseType === 'flash_sale') {
            if (
                !$isPremium
                || !$this->isFlashSaleAvailable()
            ) {
                return 0.0;
            }

            return round(
                (float) $this->flash_sale_price,
                2
            );
        }

        // Cuci Gudang hanya untuk Premium.
        if ($purchaseType === 'clearance') {
            if (
                !$isPremium
                || !$this->isClearanceAvailable()
            ) {
                return 0.0;
            }

            return round(
                (float) $this->clearance_price,
                2
            );
        }

        // Premium reguler: wajib memiliki premium_price.
        // Tidak fallback ke harga reguler atau discount_price.
        if ($isPremium) {
            if (
                $this->premium_price === null
                || (float) $this->premium_price <= 0
            ) {
                return 0.0;
            }

            return round((float) $this->premium_price, 2);
        }

        // Customer/Member reguler hanya menggunakan harga reguler.
        // discount_price tidak digunakan sebagai diskon otomatis.
        if ($this->price === null || (float) $this->price <= 0) {
            return 0.0;
        }

        return round((float) $this->price, 2);
    }

    /*
    |--------------------------------------------------------------------------
    | DISCOUNT
    |--------------------------------------------------------------------------
    */

    /**
     * Harga dasar Agen sebelum diskon pribadi.
     */
    public function getAgentOriginalPrice(): float
    {
        return (float) ($this->agent_price ?? 0);
    }

    public function getDiscountPercentage($user = null): int
    {
        $user = $user ?? auth()->user();

        if (!$this->isAgentUser($user)) {
            return 0;
        }

        $percentage = (float) ($user?->agent?->discount_percentage ?? 0);

        return (int) round(max(0, min(100, $percentage)));
    }

    /*
    |--------------------------------------------------------------------------
    | PURCHASE LIMIT
    |--------------------------------------------------------------------------
    */

    /**
     * Batas pembelian:
     *
     * Agen:
     * - agent_max_qty dalam karung.
     *
     * Premium reguler:
     * - products.stock.
     * - premium_max_qty.
     *
     * Premium Flash Sale:
     * - flash_sale_stock.
     * - premium_max_qty.
     *
     * Premium Cuci Gudang:
     * - clearance_stock.
     * - premium_max_qty.
     */
    public function getPurchaseLimit(
        $user = null,
        string $purchaseType = 'regular'
    ): ?int {
        $user = $user ?? auth()->user();

        $isPremium = $this->isPremiumUser($user);
        $isAgent = $this->isAgentUser($user);

        $purchaseType = strtolower(trim($purchaseType));

        // Agen: hanya reguler, satuan karung.
        if ($isAgent) {
            if ($purchaseType !== 'regular') {
                return 0;
            }

            // Nilai kosong atau 0 berarti tidak ada batas maksimal khusus.
            // Batas aktual tetap mengikuti stok karung bersama yang tersedia.
            $agentMaximum = (int) ($this->agent_max_qty ?? 0);

            return $agentMaximum > 0
                ? $agentMaximum
                : null;
        }

        // Flash Sale: stok promo tersendiri.
        if ($purchaseType === 'flash_sale') {
            if (
                !$isPremium
                || !$this->isFlashSaleAvailable()
            ) {
                return 0;
            }

            $limits = [
                (int) $this->flash_sale_stock,
            ];

            if ($this->premium_max_qty !== null) {
                $limits[] = (int) $this->premium_max_qty;
            }

            return max(0, min($limits));
        }

        // Cuci Gudang: stok clearance tersendiri.
        if ($purchaseType === 'clearance') {
            if (
                !$isPremium
                || !$this->isClearanceAvailable()
            ) {
                return 0;
            }

            $limits = [
                (int) $this->clearance_stock,
            ];

            if ($this->premium_max_qty !== null) {
                $limits[] = (int) $this->premium_max_qty;
            }

            return max(0, min($limits));
        }

        // Premium reguler: stok umum, bukan stok promo.
        if ($isPremium) {
            $limits = [
                max(0, (int) $this->stock),
            ];

            if ($this->premium_max_qty !== null) {
                $limits[] = (int) $this->premium_max_qty;
            }

            return max(0, min($limits));
        }

        // Customer/Member: tidak memiliki batas khusus.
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
    | GENERAL STOCK
    |--------------------------------------------------------------------------
    */

    /**
     * Stok umum untuk pembelian reguler.
     * Tidak termasuk stok Flash Sale, Clearance, atau Agen.
     */
    public function hasStock(int $quantity = 1): bool
    {
        return $quantity > 0
            && $this->stock >= $quantity;
    }

    public function decreaseStock(int $quantity): bool
    {
        if (
            $quantity <= 0
            || $this->stock < $quantity
        ) {
            return false;
        }

        $this->decrement('stock', $quantity);

        return true;
    }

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
            (float) $this->price,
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
            (float) $this->discount_price,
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
            (float) $this->premium_price,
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
            (float) $this->agent_price,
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