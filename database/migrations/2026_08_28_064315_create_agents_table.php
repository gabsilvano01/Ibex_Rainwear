<?php
// database/migrations/2026_08_31_000001_create_agents_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke user
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            
            // Relasi ke member (jika upgrade dari member)
            $table->foreignId('member_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            
            // Data agent
            $table->string('agent_code')->unique();
            $table->string('store_name')->nullable();
            $table->text('store_address')->nullable();
            
            // Syarat
            $table->decimal('min_purchase', 12, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(0);
            
            // Status
            $table->enum('status', ['aktif', 'nonaktif', 'pending'])->default('pending');
            
            // Tanggal daftar
            $table->date('registered_date');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
}; 