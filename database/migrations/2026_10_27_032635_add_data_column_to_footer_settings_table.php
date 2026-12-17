<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('footer_settings', 'data')) {
            Schema::table('footer_settings', function (Blueprint $table) {
                $table->json('data')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('footer_settings', 'data')) {
            Schema::table('footer_settings', function (Blueprint $table) {
                $table->dropColumn('data');
            });
        }
    }
};