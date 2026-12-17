<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PremiumPageSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PremiumPageSettingController extends Controller
{
    /**
     * Nilai default halaman Premium.
     */
    private function defaults(): array
    {
        return [
            'eyebrow' => 'IBEX RAINWEAR',
            'title' => 'IBEX PREMIUM',
            'description' => 'Upgrade akun kamu dan nikmati berbagai keuntungan eksklusif Premium IBEX Rainwear.',

            'membership_label' => 'PREMIUM MEMBERSHIP',
            'membership_name' => 'IBEX Premium',

            'price' => 10000,
            'duration_months' => 8,

            'benefits' => [
                [
                    'icon' => 'bi-box-seam-fill',
                    'title' => 'Akses Cuci Gudang',
                    'description' => 'Dapat mengakses koleksi dan harga khusus Cuci Gudang IBEX Rainwear.',
                ],
                [
                    'icon' => 'bi-percent',
                    'title' => 'Diskon Premium',
                    'description' => 'Dapatkan keuntungan diskon khusus untuk member Premium.',
                ],
                [
                    'icon' => 'bi-award-fill',
                    'title' => 'Premium Member',
                    'description' => 'Dapatkan status Premium dan akses ke fitur eksklusif IBEX.',
                ],
                [
                    'icon' => 'bi-calendar-check-fill',
                    'title' => 'Masa Aktif Premium',
                    'description' => 'Membership aktif sesuai masa berlangganan yang dipilih.',
                ],
            ],

            'button_text' => 'Upgrade Sekarang',
            'is_active' => true,

            'primary_color' => '#d71920',
            'secondary_color' => '#000000',
            'text_color' => '#222222',
            'background_color' => '#ffffff',
        ];
    }

    /**
     * Ambil atau buat satu pengaturan Premium.
     */
    private function setting(): PremiumPageSetting
    {
        return PremiumPageSetting::firstOrCreate(
            [],
            $this->defaults()
        );
    }

    /**
     * Tampilkan halaman pengaturan Premium.
     */
    public function edit()
    {
        $setting = $this->setting();

        return view(
            'admin.premium-settings.edit',
            compact('setting')
        );
    }

    /**
     * Simpan perubahan pengaturan Premium.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'remove_banner' => [
                'nullable',
                'boolean',
            ],

            'eyebrow' => [
                'required',
                'string',
                'max:100',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'membership_label' => [
                'required',
                'string',
                'max:100',
            ],

            'membership_name' => [
                'required',
                'string',
                'max:255',
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
                'max:1000000000',
            ],

            'duration_months' => [
                'required',
                'integer',
                'min:1',
                'max:120',
            ],

            'benefits' => [
                'nullable',
                'array',
                'max:20',
            ],

            'benefits.*.icon' => [
                'nullable',
                'string',
                'max:100',
            ],

            'benefits.*.title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'benefits.*.description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'button_text' => [
                'required',
                'string',
                'max:100',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'primary_color' => [
                'required',
                'regex:/^#[0-9a-fA-F]{6}$/',
            ],

            'secondary_color' => [
                'required',
                'regex:/^#[0-9a-fA-F]{6}$/',
            ],

            'text_color' => [
                'required',
                'regex:/^#[0-9a-fA-F]{6}$/',
            ],

            'background_color' => [
                'required',
                'regex:/^#[0-9a-fA-F]{6}$/',
            ],
        ]);

        $setting = $this->setting();

        /*
         * Bersihkan daftar keuntungan Premium.
         */
        $benefits = [];

        foreach ($validated['benefits'] ?? [] as $benefit) {
            if (!is_array($benefit)) {
                continue;
            }

            $title = trim($benefit['title'] ?? '');
            $description = trim($benefit['description'] ?? '');
            $icon = trim($benefit['icon'] ?? '');

            if ($title === '' && $description === '') {
                continue;
            }

            $benefits[] = [
                'icon' => $icon !== ''
                    ? $icon
                    : 'bi-check-circle-fill',

                'title' => $title,
                'description' => $description,
            ];
        }

        /*
         * Siapkan data pengaturan.
         */
        $data = [
            'eyebrow' => $validated['eyebrow'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',

            'membership_label' => $validated['membership_label'],
            'membership_name' => $validated['membership_name'],

            'price' => $validated['price'],
            'duration_months' => $validated['duration_months'],

            'benefits' => $benefits,

            'button_text' => $validated['button_text'],
            'is_active' => $validated['is_active'],

            'primary_color' => $validated['primary_color'],
            'secondary_color' => $validated['secondary_color'],
            'text_color' => $validated['text_color'],
            'background_color' => $validated['background_color'],
        ];

        /*
         * Simpan referensi gambar lama.
         */
        $oldImage = $setting->banner_image;
        $newImage = null;

        try {
            /*
             * Jika ada gambar baru, simpan ke storage/public/premium.
             * Upload baru diprioritaskan daripada penghapusan banner.
             */
            if ($request->hasFile('banner_image')) {
                $newImage = $request->file('banner_image')
                    ->store('premium', 'public');

                $data['banner_image'] = $newImage;
            } elseif (!empty($validated['remove_banner'])) {
                /*
                 * Hapus banner jika diminta dan tidak ada upload baru.
                 */
                $data['banner_image'] = null;
            }

            /*
             * Perbarui dan simpan pengaturan.
             */
            $setting->fill($data);
            $setting->save();

        } catch (Throwable $exception) {
            /*
             * Jika penyimpanan gagal, bersihkan file baru
             * agar tidak meninggalkan file yang tidak terpakai.
             */
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $exception;
        }

        /*
         * Hapus gambar lama hanya setelah penyimpanan berhasil.
         */
        if (
            $oldImage &&
            $oldImage !== $setting->banner_image
        ) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.premium-settings.edit')
            ->with(
                'success',
                'Pengaturan halaman Premium berhasil disimpan.'
            );
    }
}
