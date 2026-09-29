<?php

// database/migrations/2026_08_31_000000_create_members_table.php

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
        Schema::create('members', function (Blueprint $table) {
            $table->id();

            /*
            |--------------------------------------------------------------------------
            | RELASI USER
            |--------------------------------------------------------------------------
            */
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | DATA KONTAK MEMBER
            |--------------------------------------------------------------------------
            */
            $table->string('phone', 30)->nullable();

            $table->text('address')->nullable();

            $table->string('city', 100)->nullable();

            $table->string('province', 100)->nullable();

            $table->string('postal_code', 10)->nullable();

            /*
            |--------------------------------------------------------------------------
            | STATUS MEMBER
            |--------------------------------------------------------------------------
            | aktif     = member masih aktif
            | nonaktif  = akun membership tidak aktif
            | suspend   = ditangguhkan oleh admin
            */
            $table->enum('status', [
                'aktif',
                'nonaktif',
                'suspend',
            ])->default('aktif');

            /*
            |--------------------------------------------------------------------------
            | TANGGAL BERGABUNG
            |--------------------------------------------------------------------------
            */
            $table->date('joined_date')->nullable();

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};