<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_follow_ups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('contact_status', [
                'not_contacted',
                'contacted',
                'no_response',
                'follow_up',
            ])->default('not_contacted');

            $table->enum('contact_result', [
                'received',
                'not_received',
                'checking',
                'unreachable',
                'other',
            ])->nullable();

            $table->text('notes')->nullable();

            $table->timestamp('contacted_at')->nullable();

            $table->timestamps();

            $table->index('contact_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_follow_ups');
    }
};
