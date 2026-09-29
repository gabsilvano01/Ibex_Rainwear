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
        Schema::table('products', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | PREMIUM
            |--------------------------------------------------------------------------
            |
            | Maksimal jumlah produk Premium yang dapat dibeli
            | dalam satu transaksi.
            |
            */

            $table->unsignedInteger('premium_max_qty')
                ->nullable()
                ->after('premium_price');


            /*
            |--------------------------------------------------------------------------
            | AGEN
            |--------------------------------------------------------------------------
            |
            | Maksimal jumlah produk Agen yang dapat dibeli
            | dalam satu transaksi.
            |
            */

            $table->unsignedInteger('agent_max_qty')
                ->nullable()
                ->after('agent_price');


            /*
            |--------------------------------------------------------------------------
            | CUCI GUDANG
            |--------------------------------------------------------------------------
            |
            | Stok khusus yang dialokasikan untuk promo
            | Cuci Gudang.
            |
            */

            $table->unsignedInteger('clearance_stock')
                ->nullable()
                ->after('clearance_price');

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropColumn([
                'premium_max_qty',
                'agent_max_qty',
                'clearance_stock',
            ]);

        });
    }
}; 