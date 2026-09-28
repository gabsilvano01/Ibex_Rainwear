<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Untuk gratis ongkir (khusus agent)
            $table->boolean('is_free_shipping')->default(false)->after('photo');
            
            // Untuk diskon khusus (khusus agent)
            $table->boolean('has_agen_discount')->default(false)->after('is_free_shipping');
            
            // Untuk nandain agent ini dibuat oleh admin
            $table->timestamp('registered_by_admin_at')->nullable()->after('has_agen_discount');
            
            // Untuk agent yang sudah ganti password
            $table->timestamp('password_changed_at')->nullable()->after('registered_by_admin_at');
            
            // Untuk nandain member individu yang sudah verifikasi
            $table->boolean('is_verified')->default(false)->after('password_changed_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_free_shipping',
                'has_agen_discount',
                'registered_by_admin_at',
                'password_changed_at',
                'is_verified',
            ]);
        });
    }
};