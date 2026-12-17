<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'premium_min_qty')) {
                $table->unsignedInteger('premium_min_qty')->nullable()->after('premium_price');
            }

            if (!Schema::hasColumn('products', 'agent_min_qty')) {
                $table->unsignedInteger('agent_min_qty')->nullable()->after('agent_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('products', 'premium_min_qty')) {
                $columns[] = 'premium_min_qty';
            }

            if (Schema::hasColumn('products', 'agent_min_qty')) {
                $columns[] = 'agent_min_qty';
            }

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
