<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->enum('type', [
                'hero',
                'promo',
                'full_width',
            ])
                ->default('hero')
                ->after('image');

            $table->unsignedInteger('sort_order')
                ->default(0)
                ->after('type');

            $table->string('recommended_size')
                ->nullable()
                ->after('sort_order');

            $table->string('placement')
                ->nullable()
                ->after('recommended_size');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn([
                'type',
                'sort_order',
                'recommended_size',
                'placement',
            ]);
        });
    }
};