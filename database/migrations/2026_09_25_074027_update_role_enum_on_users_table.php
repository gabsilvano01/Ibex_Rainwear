<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM(
                'member',
                'agen',
                'admin',
                'super_admin'
            )
            NOT NULL
            DEFAULT 'member'
        ");
    }

    public function down(): void
    {
        /*
        |----------------------------------------------------------------------
        | Pastikan tidak ada user admin/super_admin
        | sebelum kembali ke enum lama.
        |----------------------------------------------------------------------
        */

        DB::table('users')
            ->whereIn('role', [
                'admin',
                'super_admin',
            ])
            ->update([
                'role' => 'member',
            ]);

        DB::statement("
            ALTER TABLE users
            MODIFY role ENUM(
                'member',
                'agen'
            )
            NOT NULL
            DEFAULT 'member'
        ");
    }
};