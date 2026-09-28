<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Customer
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Order
            $table->string('order_number')->unique();

            // Total pesanan
            $table->decimal('total_amount', 12, 2)->default(0);

            // Pembayaran
            $table->string('payment_method')->nullable();
            $table->string('payment_status')->default('pending');

            // Status pesanan
            $table->enum('status', [
                'pending',
                'processing',
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending');

            // Alamat pengiriman
            $table->text('shipping_address')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};