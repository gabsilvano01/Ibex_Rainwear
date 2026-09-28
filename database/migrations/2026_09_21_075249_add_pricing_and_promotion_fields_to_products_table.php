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
        Schema::table('products', function (Blueprint $table) {

            // ==================================================
            // HARGA KHUSUS MEMBER
            // ==================================================

            // Harga khusus Premium
            $table->decimal('premium_price', 12, 2)
                ->nullable()
                ->after('price');

            // Harga khusus Agen
            $table->decimal('agent_price', 12, 2)
                ->nullable()
                ->after('premium_price');


            // ==================================================
            // CUCI GUDANG
            // ==================================================

            // Apakah produk sedang masuk program Cuci Gudang
            $table->boolean('clearance_active')
                ->default(false)
                ->after('agent_price');

            // Harga khusus Cuci Gudang
            $table->decimal('clearance_price', 12, 2)
                ->nullable()
                ->after('clearance_active');


            // ==================================================
            // FLASH SALE
            // ==================================================

            // Apakah Flash Sale aktif
            $table->boolean('flash_sale_active')
                ->default(false)
                ->after('clearance_price');

            // Harga Flash Sale
            $table->decimal('flash_sale_price', 12, 2)
                ->nullable()
                ->after('flash_sale_active');

            // Waktu mulai Flash Sale
            $table->dateTime('flash_sale_start')
                ->nullable()
                ->after('flash_sale_price');

            // Waktu berakhir Flash Sale
            $table->dateTime('flash_sale_end')
                ->nullable()
                ->after('flash_sale_start');

            // Stok khusus Flash Sale
            $table->integer('flash_sale_stock')
                ->nullable()
                ->after('flash_sale_end');

        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            // Hapus field Flash Sale
            $table->dropColumn([
                'flash_sale_stock',
                'flash_sale_end',
                'flash_sale_start',
                'flash_sale_price',
                'flash_sale_active',
            ]);

            // Hapus field Cuci Gudang
            $table->dropColumn([
                'clearance_price',
                'clearance_active',
            ]);

            // Hapus field harga khusus
            $table->dropColumn([
                'agent_price',
                'premium_price',
            ]);
        });
    }
};