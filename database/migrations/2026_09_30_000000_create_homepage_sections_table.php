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
        Schema::create('homepage_sections', function (Blueprint $table) {

            $table->id();

            $table->string('section_key')->unique();

            $table->string('title')->nullable();

            $table->string('subtitle')->nullable();

            $table->text('description')->nullable();

            $table->string('image')->nullable();

            $table->string('video')->nullable();

            $table->string('button_text')->nullable();

            $table->string('button_link')->nullable();

            $table->json('settings')->nullable();

            $table->boolean('is_active')->default(true);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index('is_active');

            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_sections');
    }
};