<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformationPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InformationPageController extends Controller
{
    /**
     * Halaman khusus yang sudah memiliki route dan template sendiri.
     * Identitas halaman ini tidak boleh dibuat ulang sebagai halaman custom.
     */
    private function frontendPageOptions(): array
    {
        return [
            'about' => [
                'title' => 'Tentang Kami',
                'description' => 'Cerita, profil, dan informasi tentang IBEX Rainwear.',
            ],

            'size-guide' => [
                'title' => 'Panduan Ukuran',
                'description' => 'Panduan ukuran produk IBEX Rainwear.',
            ],

            'shipping' => [
                'title' => 'Informasi Pengiriman',
                'description' => 'Informasi pengiriman dan estimasi penerimaan pesanan.',
            ],

            'refund-policy' => [
                'title' => 'Kebijakan Pengembalian',
                'description' => 'Ketentuan pengembalian barang dan refund.',
            ],

            'privacy' => [
                'title' => 'Kebijakan Privasi',
                'description' => 'Informasi pengelolaan dan perlindungan data pengguna.',
            ],

            'terms' => [
                'title' => 'Syarat dan Ketentuan',
                'description' => 'Syarat penggunaan website dan layanan IBEX Rainwear.',
            ],
        ];
    }

    /**
     * Slug yang tidak boleh digunakan halaman custom.
     */
    private function reservedSlugs(): array
    {
        return [
            'about',
            'size-guide',
            'shipping',
            'refund-policy',
            'privacy',
            'terms',
            'faq',
            'contact',
            'login',
            'register',
            'logout',
            'search',
            'new',
            'bestseller',
            'cuci-gudang',
            'kategori',
            'category',
            'product',
            'cart',
            'checkout',
            'orders',
            'pesanan-saya',
            'wishlist',
            'profile',
            'dashboard',
            'admin',
            'payment',
            'midtrans',
            'agent',
            'premium',
        ];
    }

    /**
     * Daftar seluruh halaman informasi.
     */
    public function index()
    {
        $pages = InformationPage::query()
            ->ordered()
            ->get();

        return view('admin.information.index', compact('pages'));
    }

    /**
     * Form tambah halaman informasi.
     */
    public function create()
    {
        $pageOptions = $this->frontendPageOptions();

        $existingSlugs = InformationPage::query()
            ->pluck('slug')
            ->all();

        $availablePages = collect($pageOptions)
            ->reject(function ($page, $slug) use ($existingSlugs) {
                return in_array($slug, $existingSlugs, true);
            })
            ->all();

        return view(
            'admin.information.create',
            compact('availablePages')
        );
    }

    /**
     * Simpan halaman informasi baru.
     *
     * Mendukung:
     * 1. Pilihan halaman khusus yang sudah tersedia.
     * 2. Halaman custom dengan judul dan slug buatan Admin.
     */
    public function store(Request $request)
    {
        $pageOptions = $this->frontendPageOptions();

        $isSpecialPage = $request->filled('page_key');

        if ($isSpecialPage) {
            $validated = $request->validate([
                'page_key' => [
                    'required',
                    'string',
                    Rule::in(array_keys($pageOptions)),
                    Rule::unique('information_pages', 'slug'),
                ],
            ], [
                'page_key.required' => 'Pilih halaman yang ingin dikelola.',
                'page_key.in' => 'Pilihan halaman tidak valid.',
                'page_key.unique' => 'Halaman tersebut sudah terdaftar.',
            ]);

            $pageDefinition = $pageOptions[$validated['page_key']];

            $title = $pageDefinition['title'];
            $slug = $validated['page_key'];
            $description = $pageDefinition['description'];
            $pageType = 'special';
        } else {
            $validated = $request->validate([
                'title' => [
                    'required',
                    'string',
                    'max:255',
                ],

                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    'alpha_dash',
                    Rule::notIn($this->reservedSlugs()),
                    Rule::unique('information_pages', 'slug'),
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ], [
                'title.required' => 'Judul halaman wajib diisi.',
                'slug.required' => 'URL halaman wajib diisi.',
                'slug.alpha_dash' => 'URL hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
                'slug.not_in' => 'URL tersebut sudah digunakan oleh halaman sistem.',
                'slug.unique' => 'URL tersebut sudah digunakan.',
            ]);

            $title = $validated['title'];
            $slug = $validated['slug'];
            $description = $validated['description'] ?? null;
            $pageType = 'custom';
        }

        $contentValidated = $request->validate([
            'content' => [
                'nullable',
                'string',
            ],

            'about_content' => [
                'nullable',
                'array',
            ],

            'about_content.*' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'banner_mobile' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'banner_height_desktop' => [
                'nullable',
                'integer',
                'min:100',
                'max:1200',
            ],

            'banner_height_mobile' => [
                'nullable',
                'integer',
                'min:100',
                'max:1200',
            ],

            'banner_fit' => [
                'nullable',
                Rule::in(['cover', 'contain']),
            ],

            'banner_position' => [
                'nullable',
                Rule::in([
                    'center',
                    'left',
                    'right',
                    'top',
                    'bottom',
                ]),
            ],

            'show_in_nav' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $data = [
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'page_type' => $pageType,
            'content' => $contentValidated['content'] ?? null,
            'status' => $contentValidated['status'],
            'sort_order' => $contentValidated['sort_order'],
            'show_in_nav' => $isSpecialPage
                ? true
                : (bool) ($contentValidated['show_in_nav'] ?? false),
            'banner_height_desktop' =>
                $contentValidated['banner_height_desktop'] ?? 400,
            'banner_height_mobile' =>
                $contentValidated['banner_height_mobile'] ?? 220,
            'banner_fit' => $contentValidated['banner_fit'] ?? 'cover',
            'banner_position' =>
                $contentValidated['banner_position'] ?? 'center',
        ];

        if (array_key_exists('about_content', $contentValidated)) {
            $data['about_content'] = $contentValidated['about_content'];
        }

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request
                ->file('banner_image')
                ->store('information-pages', 'public');
        }

        if ($request->hasFile('banner_mobile')) {
            $data['banner_mobile'] = $request
                ->file('banner_mobile')
                ->store('information-pages', 'public');
        }

        InformationPage::create($data);

        return redirect()
            ->route('admin.information-pages.index')
            ->with('success', 'Halaman informasi berhasil ditambahkan.');
    }

    /**
     * Arahkan detail ke halaman edit.
     */
    public function show(InformationPage $information_page)
    {
        return redirect()->route(
            'admin.information-pages.edit',
            $information_page
        );
    }

    /**
     * Form edit halaman informasi.
     */
    public function edit(InformationPage $information_page)
    {
        return view('admin.information.edit', [
            'information' => $information_page,
        ]);
    }

    /**
     * Perbarui halaman informasi.
     */
    public function update(
        Request $request,
        InformationPage $information_page
    ) {
        $validated = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'content' => [
                'nullable',
                'string',
            ],

            'about_content' => [
                'nullable',
                'array',
            ],

            'about_content.*' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'banner_mobile' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'remove_banner' => [
                'nullable',
                'boolean',
            ],

            'remove_banner_mobile' => [
                'nullable',
                'boolean',
            ],

            'banner_height_desktop' => [
                'nullable',
                'integer',
                'min:100',
                'max:1200',
            ],

            'banner_height_mobile' => [
                'nullable',
                'integer',
                'min:100',
                'max:1200',
            ],

            'banner_fit' => [
                'nullable',
                Rule::in(['cover', 'contain']),
            ],

            'banner_position' => [
                'nullable',
                Rule::in([
                    'center',
                    'left',
                    'right',
                    'top',
                    'bottom',
                ]),
            ],

            'show_in_nav' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $data = [
            'title' => $validated['title'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'],
        ];

        /*
         * Simpan field hanya jika dikirim oleh form.
         * Ini menjaga kompatibilitas dengan form edit lama.
         */
        $optionalFields = [
            'description',
            'content',
            'about_content',
            'banner_height_desktop',
            'banner_height_mobile',
            'banner_fit',
            'banner_position',
            'show_in_nav',
        ];

        foreach ($optionalFields as $field) {
            if (array_key_exists($field, $validated)) {
                $data[$field] = $validated[$field];
            }
        }

        /*
         * Slug dan page_type tidak diubah melalui form edit.
         * Identitas halaman khusus tetap terlindungi.
         */

        /*
         * Upload banner desktop baru.
         */
        if ($request->hasFile('banner_image')) {
            $newBanner = $request
                ->file('banner_image')
                ->store('information-pages', 'public');

            if ($newBanner) {
                if ($information_page->banner_image) {
                    Storage::disk('public')->delete(
                        $information_page->banner_image
                    );
                }

                $data['banner_image'] = $newBanner;
            }
        } elseif (
            $request->boolean('remove_banner')
            && $information_page->banner_image
        ) {
            Storage::disk('public')->delete(
                $information_page->banner_image
            );

            $data['banner_image'] = null;
        }

        /*
         * Upload banner mobile baru.
         */
        if ($request->hasFile('banner_mobile')) {
            $newMobileBanner = $request
                ->file('banner_mobile')
                ->store('information-pages', 'public');

            if ($newMobileBanner) {
                if ($information_page->banner_mobile) {
                    Storage::disk('public')->delete(
                        $information_page->banner_mobile
                    );
                }

                $data['banner_mobile'] = $newMobileBanner;
            }
        } elseif (
            $request->boolean('remove_banner_mobile')
            && $information_page->banner_mobile
        ) {
            Storage::disk('public')->delete(
                $information_page->banner_mobile
            );

            $data['banner_mobile'] = null;
        }

        $information_page->update($data);

        return redirect()
            ->route('admin.information-pages.index')
            ->with('success', 'Halaman informasi berhasil diperbarui.');
    }

    /**
     * Hapus halaman informasi.
     */
    public function destroy(InformationPage $information_page)
    {
        if ($information_page->banner_image) {
            Storage::disk('public')->delete(
                $information_page->banner_image
            );
        }

        if ($information_page->banner_mobile) {
            Storage::disk('public')->delete(
                $information_page->banner_mobile
            );
        }

        $information_page->delete();

        return redirect()
            ->route('admin.information-pages.index')
            ->with('success', 'Halaman informasi berhasil dihapus.');
    }
}
