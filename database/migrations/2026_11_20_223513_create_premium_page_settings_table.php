<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('premium_page_settings', function (Blueprint $table) {
            $table->id();

            // Banner dan konten halaman
            $table->string('banner_image')->nullable();
            $table->string('eyebrow')->default('IBEX RAINWEAR');
            $table->string('title')->default('IBEX PREMIUM');
            $table->text('description')->nullable();

            // Informasi membership
            $table->string('membership_label')->default('PREMIUM MEMBERSHIP');
            $table->string('membership_name')->default('IBEX Premium');
            $table->unsignedInteger('price')->default(10000);
            $table->unsignedInteger('duration_months')->default(8);

            // Daftar keuntungan
            $table->json('benefits')->nullable();

            // Tombol upgrade
            $table->string('button_text')->default('Upgrade Sekarang');

            // Status dan warna tampilan
            $table->boolean('is_active')->default(true);
            $table->string('primary_color', 20)->default('#d71920');
            $table->string('secondary_color', 20)->default('#000000');
            $table->string('text_color', 20)->default('#222222');
            $table->string('background_color', 20)->default('#ffffff');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('premium_page_settings');
    }
};
