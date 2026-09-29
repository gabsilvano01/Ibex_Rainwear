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
        /*
        |--------------------------------------------------------------------------
        | USERS
        |--------------------------------------------------------------------------
        */

        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Nama lengkap / fallback nama lama
            $table->string('name');

            // Nama terpisah
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();

            // Email
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            // Data pribadi
            $table->date('date_of_birth')->nullable();
            $table->string('cell_phone', 20)->nullable();

            // Data tambahan e-commerce
            $table->string('phone')->nullable();
            $table->string('photo')->nullable();

            // Password
            $table->string('password');

            // Persetujuan menerima promo
            $table->boolean('advertisement_agreement')->default(false);

            // Role akun
            $table->string('role')->default('customer');

            // Total belanja untuk perhitungan agen
            $table->decimal('total_spent', 15, 2)->default(0);

            // Tanggal mulai menjadi agen
            $table->timestamp('agen_since')->nullable();

            // Remember token + timestamps
            $table->rememberToken();
            $table->timestamps();

            // Index
            $table->index('role');
        });

        /*
        |--------------------------------------------------------------------------
        | PASSWORD RESET TOKENS
        |--------------------------------------------------------------------------
        */

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        /*
        |--------------------------------------------------------------------------
        | SESSIONS
        |--------------------------------------------------------------------------
        */

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();

            $table->foreignId('user_id')
                ->nullable()
                ->index();

            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};