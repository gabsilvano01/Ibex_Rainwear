<?php

namespace Database\Seeders;

use App\Models\InformationPage;
use Illuminate\Database\Seeder;

class InformationPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Shipping Information',
                'slug' => 'shipping-information',
                'content' => 'Informasi mengenai pengiriman produk IBEX Rainwear.',
                'status' => true,
                'sort_order' => 1,
            ],

            [
                'title' => 'Size Guide',
                'slug' => 'size-guide',
                'content' => 'Informasi panduan ukuran produk IBEX Rainwear.',
                'status' => true,
                'sort_order' => 2,
            ],

            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'content' => 'Syarat dan ketentuan penggunaan layanan IBEX Rainwear.',
                'status' => true,
                'sort_order' => 3,
            ],

            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => 'Kebijakan privasi IBEX Rainwear.',
                'status' => true,
                'sort_order' => 4,
            ],

            [
                'title' => 'Cancellation / Return',
                'slug' => 'cancellation-return',
                'content' => 'Informasi mengenai pembatalan pesanan dan pengembalian produk.',
                'status' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($pages as $page) {
            InformationPage::updateOrCreate(
                [
                    'slug' => $page['slug'],
                ],
                $page
            );
        }
    }
}