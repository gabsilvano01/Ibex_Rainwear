<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentProductStock extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi secara mass assignment.
     */
    protected $fillable = [
        'product_id',
        'stock_bags',
        'pcs_per_bag',
    ];

    /**
     * Tipe data atribut model.
     */
    protected $casts = [
        'product_id'  => 'integer',
        'stock_bags'  => 'integer',
        'pcs_per_bag' => 'integer',
    ];

    /**
     * Relasi ke produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Menghitung total stok pcs berdasarkan jumlah karung
     * dan jumlah pcs per karung.
     *
     * Rumus: stock_bags × pcs_per_bag.
     */
    public function getTotalStockAttribute(): int
    {
        return (int) $this->stock_bags
            * (int) $this->pcs_per_bag;
    }
}