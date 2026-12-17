<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $table = 'footer_settings';

    protected $fillable = ['data'];

    protected $casts = [
        'data' => 'array',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            ['data' => static::defaults()]
        );
    }

    public static function defaults(): array
    {
        return [
            'store_label' => 'OFFICIAL STORE',
            'store_name' => 'IBEX RAINWEAR INDONESIA',
            'store_address' => 'Jl. Solo - Purwodadi No.KM. 4, RW.5, Jetak, Wonorejo, Kec. Gondangrejo, Kabupaten Karanganyar, Jawa Tengah 57188',
            'store_button_text' => 'FIND A STORE',
            'store_button_url' => '',
            'support_title' => 'SUPPORT',
            'support_links' => [
                ['label' => 'My Account', 'url' => '/dashboard'],
                ['label' => 'Contact Us', 'url' => '/contact'],
                ['label' => 'Store Address', 'url' => ''],
                ['label' => 'Order Tracking', 'url' => ''],
                ['label' => 'Size Guide', 'url' => '/size-guide'],
                ['label' => 'Shipping', 'url' => '/shipping'],
                ['label' => 'Return Policy', 'url' => '/refund-policy'],
                ['label' => 'FAQ', 'url' => '/faq'],
            ],
            'shop_title' => 'SHOP',
            'shop_links' => [
                ['label' => 'Poncho', 'url' => '/kategori/ponchos'],
                ['label' => 'Rain Jacket', 'url' => '/kategori/ponco-lengan-celana'],
            ],
            'about_title' => 'ABOUT',
            'about_links' => [
                ['label' => 'About IBEX', 'url' => '/about'],
                ['label' => 'Privacy Policy', 'url' => '/privacy'],
                ['label' => 'Terms & Conditions', 'url' => '/terms'],
                ['label' => 'Cancellation / Return', 'url' => '/refund-policy'],
                ['label' => 'Cookie Policy', 'url' => ''],
            ],
            'social_title' => 'FOLLOW US',
            'social_links' => [
                [
                    'label' => 'Instagram',
                    'url' => 'https://www.instagram.com/ibexrainwear/',
                    'icon' => 'instagram',
                ],
                [
                    'label' => 'Facebook',
                    'url' => '',
                    'icon' => 'facebook-f',
                ],
                [
                    'label' => 'TikTok',
                    'url' => 'https://www.tiktok.com/@tokojashujan.ibex',
                    'icon' => 'tiktok',
                ],
            ],
            'newsletter_title' => 'NEWSLETTER',
            'newsletter_placeholder' => 'E-mail Address',
            'newsletter_button' => 'SUBSCRIBE',
            'copyright' => 'Â© 2026 IBEX Rainwear. All rights reserved.',
        ];
    }

    public function getFooterData(): array
    {
        return array_replace_recursive(
            static::defaults(),
            $this->data ?? []
        );
    }
}
