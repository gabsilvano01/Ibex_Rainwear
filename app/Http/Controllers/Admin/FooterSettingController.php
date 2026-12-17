<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FooterSetting;
use Illuminate\Http\Request;

class FooterSettingController extends Controller
{
    public function edit()
    {
        $setting = FooterSetting::current();
        $footer = $setting->getFooterData();

        return view(
            'admin.footer-settings.edit',
            compact('footer')
        );
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_label' => ['nullable', 'string', 'max:100'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_address' => ['nullable', 'string', 'max:2000'],
            'store_button_text' => ['nullable', 'string', 'max:100'],
            'store_button_url' => ['nullable', 'string', 'max:2048'],

            'support_title' => ['required', 'string', 'max:100'],
            'support_links' => ['nullable', 'array', 'max:20'],
            'support_links.*.label' => ['nullable', 'string', 'max:100'],
            'support_links.*.url' => ['nullable', 'string', 'max:2048'],

            'shop_title' => ['required', 'string', 'max:100'],
            'shop_links' => ['nullable', 'array', 'max:20'],
            'shop_links.*.label' => ['nullable', 'string', 'max:100'],
            'shop_links.*.url' => ['nullable', 'string', 'max:2048'],

            'about_title' => ['required', 'string', 'max:100'],
            'about_links' => ['nullable', 'array', 'max:20'],
            'about_links.*.label' => ['nullable', 'string', 'max:100'],
            'about_links.*.url' => ['nullable', 'string', 'max:2048'],

            'social_title' => ['required', 'string', 'max:100'],
            'social_links' => ['nullable', 'array', 'max:10'],
            'social_links.*.label' => ['nullable', 'string', 'max:100'],
            'social_links.*.url' => ['nullable', 'string', 'max:2048'],
            'social_links.*.icon' => ['nullable', 'string', 'max:50'],

            'newsletter_title' => ['nullable', 'string', 'max:100'],
            'newsletter_placeholder' => ['nullable', 'string', 'max:100'],
            'newsletter_button' => ['nullable', 'string', 'max:100'],
            'copyright' => ['nullable', 'string', 'max:255'],
        ]);

        $cleanLinks = static function (
            ?array $items,
            bool $social = false
        ): array {
            $result = [];

            foreach ($items ?? [] as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $label = trim((string) ($item['label'] ?? ''));

                if ($label === '') {
                    continue;
                }

                $link = [
                    'label' => $label,
                    'url' => trim((string) ($item['url'] ?? '')),
                ];

                if ($social) {
                    $link['icon'] = trim(
                        (string) ($item['icon'] ?? '')
                    );
                }

                $result[] = $link;
            }

            return $result;
        };

        $data = [
            'store_label' => $validated['store_label'] ?? '',
            'store_name' => $validated['store_name'],
            'store_address' => $validated['store_address'] ?? '',
            'store_button_text' => $validated['store_button_text'] ?? '',
            'store_button_url' => $validated['store_button_url'] ?? '',

            'support_title' => $validated['support_title'],
            'support_links' => $cleanLinks(
                $validated['support_links'] ?? []
            ),

            'shop_title' => $validated['shop_title'],
            'shop_links' => $cleanLinks(
                $validated['shop_links'] ?? []
            ),

            'about_title' => $validated['about_title'],
            'about_links' => $cleanLinks(
                $validated['about_links'] ?? []
            ),

            'social_title' => $validated['social_title'],
            'social_links' => $cleanLinks(
                $validated['social_links'] ?? [],
                true
            ),

            'newsletter_title' => $validated['newsletter_title'] ?? '',
            'newsletter_placeholder' => $validated['newsletter_placeholder'] ?? '',
            'newsletter_button' => $validated['newsletter_button'] ?? '',
            'copyright' => $validated['copyright'] ?? '',
        ];

        FooterSetting::current()->update([
            'data' => $data,
        ]);

        return redirect()
            ->route('admin.footer-settings.edit')
            ->with('success', 'Pengaturan footer berhasil disimpan.');
    }
}