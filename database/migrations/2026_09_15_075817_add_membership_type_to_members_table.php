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
        Schema::table('members', function (Blueprint $table) {
            /*
            |--------------------------------------------------------------------------
            | TIPE MEMBERSHIP
            |--------------------------------------------------------------------------
            | member  = Member biasa
            | premium = Premium 8 bulan
            | agent   = Agen Lifetime
            */
            $table->enum('membership_type', [
                'member',
                'premium',
                'agent',
            ])
            ->default('member')
            ->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('membership_type');
        });
    }
};