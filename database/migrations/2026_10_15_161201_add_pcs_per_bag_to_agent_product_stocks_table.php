<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            $table->unsignedInteger('pcs_per_bag')
                ->default(10);
        });
    }

    public function down(): void
    {
        Schema::table('agent_product_stocks', function (Blueprint $table) {
            $table->dropColumn('pcs_per_bag');
        });
    }
};