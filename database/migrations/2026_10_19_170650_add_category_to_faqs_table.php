
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->string('category', 50)
                    ->default('others')
                    ->after('answer');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
