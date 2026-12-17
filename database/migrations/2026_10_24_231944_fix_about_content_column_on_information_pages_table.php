<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('information_pages', 'about_content')) {
            Schema::table('information_pages', function (Blueprint $table) {
                $table->json('about_content')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('information_pages', 'about_content')) {
            Schema::table('information_pages', function (Blueprint $table) {
                $table->dropColumn('about_content');
            });
        }
    }
};
