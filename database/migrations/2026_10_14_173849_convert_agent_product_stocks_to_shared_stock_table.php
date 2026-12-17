<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            // Hapus foreign key agent terlebih dahulu.
            $table->dropForeign(['agent_id']);

            // Setelah foreign key dilepas, index gabungan bisa dihapus.
            $table->dropUnique('agent_product_stocks_agent_id_product_id_unique');

            // Hapus kolom yang tidak lagi diperlukan.
            $table->dropColumn('agent_id');
            $table->dropColumn('stock_pcs');

            // Satu produk hanya memiliki satu stok bersama.
            $table->unique('product_id');
        });
    }

    public function down(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            $table->dropUnique(['product_id']);

            $table->unsignedInteger('stock_pcs')->default(0);

            $table->foreignId('agent_id')
                ->nullable()
                ->constrained('agents')
                ->cascadeOnDelete();

            $table->unique(['agent_id', 'product_id']);
        });
    }
};