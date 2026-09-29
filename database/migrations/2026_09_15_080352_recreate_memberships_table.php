<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();

            // Relasi ke user
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Jenis membership berbayar
            // premium = Rp10.000 / 8 bulan
            // agent   = Rp10.000.000 / lifetime
            $table->enum('plan', [
                'premium',
                'agent',
            ])->default('premium');

            // Harga membership
            $table->decimal('price', 15, 2)->default(0);

            // Status membership
            $table->enum('status', [
                'pending',
                'active',
                'expired',
                'cancelled',
            ])->default('pending');

            // Status pembayaran
            $table->enum('payment_status', [
                'pending',
                'paid',
                'failed',
                'refunded',
            ])->default('pending');

            // Data transaksi Midtrans
            $table->string('midtrans_order_id')->nullable();
            $table->string('midtrans_transaction_id')->nullable();

            // Masa berlaku membership
            $table->dateTime('started_at')->nullable();
            $table->dateTime('expired_at')->nullable();

            $table->timestamps();

            // Index untuk mempercepat pencarian
            $table->index(['user_id', 'plan']);
            $table->index(['status', 'payment_status']);
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('memberships');
    }
};