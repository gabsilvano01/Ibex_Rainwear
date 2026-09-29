<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke order
            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();
            
            // Relasi ke product
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();
            
            // Detail item
            $table->integer('quantity');
            $table->decimal('price', 12, 2);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2);
            
            // Apakah dapat diskon agent?
            $table->boolean('is_agent_discount')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};