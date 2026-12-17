<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('navigation_menus', function (Blueprint $table) {
            if (!Schema::hasColumn('navigation_menus', 'display_style')) {
                $table->string('display_style', 20)
                    ->default('normal');
            }

            if (!Schema::hasColumn('navigation_menus', 'text_color')) {
                $table->string('text_color', 7)
                    ->default('#222222');
            }

            if (!Schema::hasColumn('navigation_menus', 'background_color')) {
                $table->string('background_color', 7)
                    ->default('#ffffff');
            }
        });
    }

    public function down(): void
    {
        Schema::table('navigation_menus', function (Blueprint $table) {
            if (Schema::hasColumn('navigation_menus', 'background_color')) {
                $table->dropColumn('background_color');
            }

            if (Schema::hasColumn('navigation_menus', 'text_color')) {
                $table->dropColumn('text_color');
            }

            if (Schema::hasColumn('navigation_menus', 'display_style')) {
                $table->dropColumn('display_style');
            }
        });
    }
};
