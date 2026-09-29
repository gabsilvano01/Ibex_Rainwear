<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // ==================================================
            // CATEGORY
            // ==================================================
            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();

            // ==================================================
            // PRODUCT INFORMATION
            // ==================================================
            $table->string('name');

            // SKU / KODE PRODUK
            $table->string('sku', 50)
                ->unique();

            $table->string('slug')
                ->unique();

            $table->text('description')
                ->nullable();

            // ==================================================
            // PRICE
            // ==================================================
            // Harga normal
            $table->decimal('price', 12, 2);

            // ==================================================
            // STOCK & VARIANT
            // ==================================================
            $table->integer('stock')
                ->default(0);

            $table->string('size')
                ->nullable();

            $table->string('color')
                ->nullable();

            // ==================================================
            // IMAGE
            // ==================================================
            $table->string('image')
                ->nullable();

            // ==================================================
            // PRODUCT SETTINGS
            // ==================================================
            $table->boolean('featured')
                ->default(false);

            $table->boolean('status')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};