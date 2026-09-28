<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {

            // ==================================================
            // DISKON UMUM
            // ==================================================
            if (!Schema::hasColumn('products', 'discount_price')) {
                $table->decimal('discount_price', 12, 2)
                    ->nullable()
                    ->after('price');
            }

            // ==================================================
            // HARGA KHUSUS AGENT
            // ==================================================
            if (!Schema::hasColumn('products', 'agent_discount_price')) {
                $table->decimal('agent_discount_price', 12, 2)
                    ->nullable()
                    ->after('discount_price');
            }

            // ==================================================
            // STATUS DISKON AGENT
            // ==================================================
            if (!Schema::hasColumn('products', 'is_agent_discount_active')) {
                $table->boolean('is_agent_discount_active')
                    ->default(false)
                    ->after('agent_discount_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $columns = [];

            if (Schema::hasColumn('products', 'discount_price')) {
                $columns[] = 'discount_price';
            }

            if (Schema::hasColumn('products', 'agent_discount_price')) {
                $columns[] = 'agent_discount_price';
            }

            if (Schema::hasColumn('products', 'is_agent_discount_active')) {
                $columns[] = 'is_agent_discount_active';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};