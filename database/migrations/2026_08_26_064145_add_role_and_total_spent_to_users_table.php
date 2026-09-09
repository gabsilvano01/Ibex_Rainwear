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
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom role (member atau agen)
            $table->enum('role', ['member', 'agen'])->default('member')->after('email');
            
            // Tambah kolom total belanja
            $table->decimal('total_spent', 15, 2)->default(0)->after('role');
            
            // Tambah kolom tanggal menjadi agen
            $table->timestamp('agen_since')->nullable()->after('total_spent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'total_spent', 'agen_since']);
        });
    }
};