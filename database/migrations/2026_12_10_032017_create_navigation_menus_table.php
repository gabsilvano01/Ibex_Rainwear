<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('navigation_menus', function (Blueprint $table) {
            $table->id();

            $table->string('menu_key')->unique();
            $table->string('menu_type', 30)->default('system');

            $table->string('label', 100);

            $table->string('destination_type', 30);
            $table->string('destination_key', 255);

            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->cascadeOnDelete();

            $table->string('image')->nullable();

            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        /*
         * Menu bawaan IBEX Rainwear.
         * menu_key dipakai sebagai identitas tetap agar
         * aturan akses Guest, Member, Premium, dan Agen
         * tetap dapat dikenali oleh sistem.
         */
        $defaultMenus = [
            [
                'menu_key' => 'new',
                'menu_type' => 'system',
                'label' => 'Produk Baru',
                'destination_type' => 'system',
                'destination_key' => 'new',
                'sort_order' => 10,
            ],
            [
                'menu_key' => 'bestseller',
                'menu_type' => 'system',
                'label' => 'Bestseller',
                'destination_type' => 'system',
                'destination_key' => 'bestseller',
                'sort_order' => 900,
            ],
            [
                'menu_key' => 'clearance',
                'menu_type' => 'system',
                'label' => 'Cuci Gudang',
                'destination_type' => 'system',
                'destination_key' => 'cuci-gudang',
                'sort_order' => 910,
            ],
            [
                'menu_key' => 'flash_sale',
                'menu_type' => 'system',
                'label' => 'Flash Sale',
                'destination_type' => 'system',
                'destination_key' => 'flash-sale',
                'sort_order' => 920,
            ],
        ];

        $now = now();

        foreach ($defaultMenus as $menu) {
            DB::table('navigation_menus')->insert([
                ...$menu,
                'category_id' => null,
                'image' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        /*
         * Salin kategori yang sudah ada menjadi item navbar.
         * Data asli kategori tidak diubah.
         */
        $categories = DB::table('categories')
            ->orderBy('name')
            ->get();

        $categoryOrder = 100;

        foreach ($categories as $category) {
            DB::table('navigation_menus')->insert([
                'menu_key' => 'category:' . $category->id,
                'menu_type' => 'category',
                'label' => $category->name,
                'destination_type' => 'category',
                'destination_key' => $category->slug,
                'category_id' => $category->id,
                'image' => null,
                'sort_order' => $categoryOrder,
                'is_active' => (bool) $category->status,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $categoryOrder += 10;
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_menus');
    }
};
