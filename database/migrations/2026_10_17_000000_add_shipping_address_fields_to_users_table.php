<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'shipping_recipient_name')) {
                $table->string('shipping_recipient_name', 150)->nullable();
            }
            if (!Schema::hasColumn('users', 'shipping_phone')) {
                $table->string('shipping_phone', 30)->nullable();
            }
            if (!Schema::hasColumn('users', 'shipping_address')) {
                $table->text('shipping_address')->nullable();
            }
            if (!Schema::hasColumn('users', 'shipping_city')) {
                $table->string('shipping_city', 150)->nullable();
            }
            if (!Schema::hasColumn('users', 'shipping_province')) {
                $table->string('shipping_province', 100)->nullable();
            }
            if (!Schema::hasColumn('users', 'shipping_postal_code')) {
                $table->string('shipping_postal_code', 10)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'shipping_recipient_name',
                'shipping_phone',
                'shipping_address',
                'shipping_city',
                'shipping_province',
                'shipping_postal_code',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
