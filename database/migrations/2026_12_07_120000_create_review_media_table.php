<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_media', function (Blueprint $table) {
            $table->id();

            $table->foreignId('review_id')
                ->constrained('reviews')
                ->cascadeOnDelete();

            $table->enum('type', ['photo', 'video']);

            $table->string('path');

            $table->string('mime_type', 100)->nullable();

            $table->unsignedBigInteger('file_size')->default(0);

            $table->timestamps();

            $table->index(['review_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_media');
    }
};
