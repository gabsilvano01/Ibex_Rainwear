
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_owned_product_stocks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agent_id')
                ->constrained('agents')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete();

            $table->unsignedInteger('stock_bags')->default(0);

            $table->unsignedInteger('pcs_per_bag')->default(1);

            $table->timestamps();

            // Satu Agen hanya memiliki satu catatan stok
            // untuk setiap produk.
            $table->unique(
                ['agent_id', 'product_id'],
                'agent_owned_stock_agent_product_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_owned_product_stocks');
    }
};
