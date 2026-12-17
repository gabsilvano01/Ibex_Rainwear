<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | TIPE BANNER
            |--------------------------------------------------------------------------
            |
            | hero       = banner utama / bagian atas homepage
            | promo      = banner promo / bagian tengah homepage
            | full_width = banner lebar / bagian bawah homepage
            |
            */

            $table->enum('type', [
                'hero',
                'promo',
                'full_width',
            ])
                ->default('hero')
                ->after('image');

            /*
            |--------------------------------------------------------------------------
            | URUTAN BANNER
            |--------------------------------------------------------------------------
            |
            | Semakin kecil angka, semakin dahulu banner ditampilkan.
            |
            */

            $table->unsignedInteger('sort_order')
                ->default(0)
                ->after('type');

            /*
            |--------------------------------------------------------------------------
            | INFORMASI UKURAN
            |--------------------------------------------------------------------------
            |
            | Contoh:
            | 1920 × 650 px
            |
            */

            $table->string('recommended_size')
                ->nullable()
                ->after('sort_order');

            /*
            |--------------------------------------------------------------------------
            | POSISI BANNER
            |--------------------------------------------------------------------------
            |
            | Contoh:
            | Homepage - Bagian Atas
            |
            */

            $table->string('placement')
                ->nullable()
                ->after('recommended_size');
        });
    }

    /**
     * Batalkan migration.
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