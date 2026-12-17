<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('banners', 'target_page')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->string('target_page')
                    ->default('home')
                    ->after('type');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('banners', 'target_page')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('target_page');
            });
        }
    }
};