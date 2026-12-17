<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_variants', function (Blueprint $table) {
            $table->foreignId('product_id')->after('id')->constrained('products')->cascadeOnDelete();
            $table->string('name')->after('product_id');
            $table->string('sku')->nullable()->unique();
            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('clearance_stock')->default(0);
            $table->unsignedInteger('flash_sale_stock')->default(0);
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->index(['product_id', 'status']);
        });

        Schema::create('product_variant_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_variant_id')->constrained('product_variants')->cascadeOnDelete();
            $table->string('image');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variant_images');

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropIndex(['product_id', 'status']);
            $table->dropUnique(['sku']);
            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn([
                'name',
                'sku',
                'stock',
                'clearance_stock',
                'flash_sale_stock',
                'status',
                'sort_order',
            ]);
        });
    }
};
