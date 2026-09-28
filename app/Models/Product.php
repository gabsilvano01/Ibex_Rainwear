<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'size',
        'color',
        'image',
        'is_new',
        'status',

        // Flash Sale
        'flash_sale_active',
        'flash_sale_price',
        'flash_sale_start',
        'flash_sale_end',
        'flash_sale_stock',
    ];

    /**
     * Konversi tipe data dari database.
     */
    protected $casts = [
        'price'            => 'decimal:2',
        'stock'            => 'integer',
        'is_new'           => 'boolean',
        'status'           => 'boolean',

        // Flash Sale
        'flash_sale_active' => 'boolean',
        'flash_sale_price'  => 'decimal:2',
        'flash_sale_start'  => 'datetime',
        'flash_sale_end'    => 'datetime',
        'flash_sale_stock'  => 'integer',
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
    | SCOPES
    |--------------------------------------------------------------------------
    */

    /**
     * Mengambil produk yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Mengambil produk NEW yang aktif.
     */
    public function scopeNew($query)
    {
        return $query
            ->where('status', true)
            ->where('is_new', true);
    }

    /**
     * Mengambil produk yang masih memiliki stok.
     */
    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Mengambil produk yang stoknya habis.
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
     * Mengecek apakah Flash Sale sedang aktif berdasarkan:
     *
     * 1. Flash Sale diaktifkan
     * 2. Harga Flash Sale tersedia
     * 3. Waktu mulai tersedia
     * 4. Waktu berakhir tersedia
     * 5. Waktu sekarang berada di dalam periode Flash Sale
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
     * Mengecek apakah produk masih memiliki stok Flash Sale.
     */
    public function hasFlashSaleStock(): bool
    {
        /*
         * Jika flash_sale_stock NULL,
         * berarti mengikuti stok produk biasa.
         */
        if ($this->flash_sale_stock === null) {
            return $this->stock > 0;
        }

        return $this->flash_sale_stock > 0;
    }

    /**
     * Mengecek apakah Flash Sale benar-benar
     * bisa digunakan saat ini.
     */
    public function canUseFlashSale(): bool
    {
        return $this->isFlashSaleActive()
            && $this->hasFlashSaleStock();
    }

    /**
     * Mengambil harga normal produk.
     */
    public function getNormalPrice(): float
    {
        return (float) $this->price;
    }

    /**
     * Mengambil harga Flash Sale.
     */
    public function getFlashSalePrice(): ?float
    {
        if (!$this->flash_sale_price) {
            return null;
        }

        return (float) $this->flash_sale_price;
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
        return $quantity > 0 && $this->stock >= $quantity;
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
}