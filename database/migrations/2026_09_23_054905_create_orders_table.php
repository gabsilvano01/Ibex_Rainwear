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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // User yang melakukan pemesanan
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nomor order unik
            $table->string('order_number')
                ->unique();

            // Total harga pesanan
            $table->decimal('total_amount', 15, 2)
                ->default(0);

            // Metode pembayaran
            $table->string('payment_method')
                ->nullable();

            // Status pembayaran
            $table->string('payment_status')
                ->default('pending');

            // Status pesanan
            $table->string('status')
                ->default('pending');

            // Alamat pengiriman
            $table->text('shipping_address')
                ->nullable();

            $table->timestamps();

            // Index
            $table->index('user_id');
            $table->index('payment_status');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};