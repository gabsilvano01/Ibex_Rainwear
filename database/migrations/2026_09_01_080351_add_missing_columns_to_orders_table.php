<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            // grand_total TIDAK dibuat di sini
            // karena sudah dibuat oleh:
            // 2026_09_01_080320_add_grand_total_to_orders_table


            // ==================================================
            // AGENT
            // ==================================================
            if (!Schema::hasColumn('orders', 'agent_id')) {
                $table->foreignId('agent_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }


            // ==================================================
            // ONGKIR
            // ==================================================
            if (!Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 15, 2)
                    ->default(0)
                    ->after('total_amount');
            }

            if (!Schema::hasColumn('orders', 'is_free_shipping')) {
                $table->boolean('is_free_shipping')
                    ->default(false)
                    ->after('shipping_cost');
            }


            // ==================================================
            // DISKON
            // ==================================================
            if (!Schema::hasColumn('orders', 'discount_amount')) {
                $table->decimal('discount_amount', 15, 2)
                    ->default(0)
                    ->after('is_free_shipping');
            }


            // ==================================================
            // TRACKING
            // ==================================================
            if (!Schema::hasColumn('orders', 'tracking_number')) {
                $table->string('tracking_number')
                    ->nullable()
                    ->after('shipping_address');
            }


            // ==================================================
            // TIMESTAMP STATUS
            // ==================================================
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')
                    ->nullable()
                    ->after('payment_status');
            }

            if (!Schema::hasColumn('orders', 'shipped_at')) {
                $table->timestamp('shipped_at')
                    ->nullable()
                    ->after('paid_at');
            }

            if (!Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')
                    ->nullable()
                    ->after('shipped_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $columns = [];

            if (Schema::hasColumn('orders', 'agent_id')) {
                $columns[] = 'agent_id';
            }

            if (Schema::hasColumn('orders', 'shipping_cost')) {
                $columns[] = 'shipping_cost';
            }

            if (Schema::hasColumn('orders', 'is_free_shipping')) {
                $columns[] = 'is_free_shipping';
            }

            if (Schema::hasColumn('orders', 'discount_amount')) {
                $columns[] = 'discount_amount';
            }

            if (Schema::hasColumn('orders', 'tracking_number')) {
                $columns[] = 'tracking_number';
            }

            if (Schema::hasColumn('orders', 'paid_at')) {
                $columns[] = 'paid_at';
            }

            if (Schema::hasColumn('orders', 'shipped_at')) {
                $columns[] = 'shipped_at';
            }

            if (Schema::hasColumn('orders', 'delivered_at')) {
                $columns[] = 'delivered_at';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};