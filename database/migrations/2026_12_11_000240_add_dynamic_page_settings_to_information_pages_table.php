<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('information_pages', function (Blueprint $table) {
            if (!Schema::hasColumn('information_pages', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('information_pages', 'page_type')) {
                $table->string('page_type', 30)->default('custom');
            }

            if (!Schema::hasColumn('information_pages', 'show_in_nav')) {
                $table->boolean('show_in_nav')->default(false);
            }

            if (!Schema::hasColumn('information_pages', 'banner_mobile')) {
                $table->string('banner_mobile')->nullable();
            }

            if (!Schema::hasColumn('information_pages', 'banner_height_desktop')) {
                $table->unsignedSmallInteger('banner_height_desktop')
                    ->default(400);
            }

            if (!Schema::hasColumn('information_pages', 'banner_height_mobile')) {
                $table->unsignedSmallInteger('banner_height_mobile')
                    ->default(220);
            }

            if (!Schema::hasColumn('information_pages', 'banner_fit')) {
                $table->string('banner_fit', 20)->default('cover');
            }

            if (!Schema::hasColumn('information_pages', 'banner_position')) {
                $table->string('banner_position', 30)->default('center');
            }
        });

        // Tandai halaman lama sebagai halaman khusus.
        $specialSlugs = [
            'about',
            'size-guide',
            'shipping',
            'refund-policy',
            'privacy',
            'terms',
        ];

        DB::table('information_pages')
            ->whereIn('slug', $specialSlugs)
            ->update([
                'page_type' => 'special',
                'show_in_nav' => true,
            ]);
    }

    public function down(): void
    {
        Schema::table('information_pages', function (Blueprint $table) {
            $columns = [
                'description',
                'page_type',
                'show_in_nav',
                'banner_mobile',
                'banner_height_desktop',
                'banner_height_mobile',
                'banner_fit',
                'banner_position',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('information_pages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
