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
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 15, 2)->default(0);

            $table->integer('stock')->default(0);

            $table->string('size')->nullable();

            $table->string('color')->nullable();

            $table->string('image')->nullable();

            /*
             * TRUE  = produk masuk NEW dan NEW ARRIVALS
             * FALSE = produk biasa
             */
            $table->boolean('is_new')->default(false);

            /*
             * TRUE  = tampil di website
             * FALSE = tidak tampil
             */
            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index('is_new');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};