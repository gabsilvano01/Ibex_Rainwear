<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // Order yang memiliki item ini
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            // Produk yang dibeli
            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            // Jumlah produk yang dibeli
            $table->unsignedInteger('quantity')
                ->default(1);

            // Harga produk saat transaksi
            $table->decimal('price', 15, 2)
                ->default(0);

            // Total harga item
            $table->decimal('subtotal', 15, 2)
                ->default(0);

            $table->timestamps();

            // Index
            $table->index('order_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};