
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            $table->foreignId('agent_id')
                ->constrained('agents')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->unsignedInteger('stock_bags')->default(0);
            $table->unsignedInteger('stock_pcs')->default(0);

            $table->unique(['agent_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            $table->dropUnique(['agent_id', 'product_id']);
            $table->dropConstrainedForeignId('agent_id');
            $table->dropConstrainedForeignId('product_id');
            $table->dropColumn(['stock_bags', 'stock_pcs']);
        });
    }
};
