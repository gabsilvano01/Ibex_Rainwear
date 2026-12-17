<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('agents', 'discount_percentage')) {
            Schema::table('agents', function (Blueprint $table) {
                $table->decimal('discount_percentage', 5, 2)
                    ->default(0)
                    ->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('agents', 'discount_percentage')) {
            Schema::table('agents', function (Blueprint $table) {
                $table->dropColumn('discount_percentage');
            });
        }
    }
};