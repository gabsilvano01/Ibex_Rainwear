<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom yang diperlukan
            if (!Schema::hasColumn('users', 'first_name')) {
                $table->string('first_name')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'last_name')) {
                $table->string('last_name')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable();
            }
            
            if (!Schema::hasColumn('users', 'cell_phone')) {
                $table->string('cell_phone', 20)->nullable();
            }
            
            if (!Schema::hasColumn('users', 'advertisement_agreement')) {
                $table->string('advertisement_agreement', 3)->default('no');
            }
            
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('member');
            }
            
            if (!Schema::hasColumn('users', 'total_spent')) {
                $table->decimal('total_spent', 15, 2)->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'date_of_birth',
                'cell_phone',
                'advertisement_agreement',
                'role',
                'total_spent'
            ]);
        });
    }
};