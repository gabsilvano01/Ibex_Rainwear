
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_type')) {
                $table->string('payment_type')
                    ->default('legacy')
                    ->after('payment_method');
            }

            if (!Schema::hasColumn('orders', 'payment_expires_at')) {
                $table->timestamp('payment_expires_at')
                    ->nullable()
                    ->after('paid_at');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'stock_source')) {
                $table->string('stock_source')
                    ->nullable()
                    ->after('purchase_type');
            }

            if (!Schema::hasColumn('order_items', 'stock_quantity')) {
                $table->unsignedInteger('stock_quantity')
                    ->nullable()
                    ->after('stock_source');
            }

            if (!Schema::hasColumn('order_items', 'pcs_per_bag')) {
                $table->unsignedInteger('pcs_per_bag')
                    ->default(1)
                    ->after('stock_quantity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            foreach (['stock_source', 'stock_quantity', 'pcs_per_bag'] as $column) {
                if (Schema::hasColumn('order_items', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            foreach (['payment_type', 'payment_expires_at'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
