<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\NavigationMenu;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NavigationMenuController extends Controller
{
    /**
     * Daftar halaman internal yang boleh dipilih
     * sebagai tujuan menu custom.
     *
     * Tidak menerima URL bebas dari input pengguna.
     */
    private function destinationOptions(): array
    {
        $options = [];

        $routes = [
            'home' => [
                'label' => 'Beranda',
                'route' => 'home',
            ],
            'new' => [
                'label' => 'Produk Baru',
                'route' => 'new',
            ],
            'bestseller' => [
                'label' => 'Bestseller',
                'route' => 'bestseller',
            ],
            'about' => [
                'label' => 'Tentang Kami',
                'route' => 'about',
            ],
            'size-guide' => [
                'label' => 'Panduan Ukuran',
                'route' => 'size-guide',
            ],
            'shipping' => [
                'label' => 'Informasi Pengiriman',
                'route' => 'shipping',
            ],
            'privacy' => [
                'label' => 'Kebijakan Privasi',
                'route' => 'privacy',
            ],
            'terms' => [
                'label' => 'Syarat dan Ketentuan',
                'route' => 'terms',
            ],
            'refund-policy' => [
                'label' => 'Kebijakan Pengembalian',
                'route' => 'refund-policy',
            ],
            'faq' => [
                'label' => 'FAQ',
                'route' => 'faq',
            ],
            'contact' => [
                'label' => 'Kontak',
                'route' => 'contact',
            ],
        ];

        foreach ($routes as $key => $item) {
            if (Route::has($item['route'])) {
                $options[$key] = $item['label'];
            }
        }

        return $options;
    }

    /**
     * Validasi pengaturan tampilan menu.
     */
    private function appearanceRules(): array
    {
        return [
            'display_style' => [
                'required',
                Rule::in(['normal', 'button', 'highlight']),
            ],
            'text_color' => [
                'required',
                'string',
                'regex:/\A#[0-9A-Fa-f]{6}\z/',
            ],
            'background_color' => [
                'required',
                'string',
                'regex:/\A#[0-9A-Fa-f]{6}\z/',
            ],
        ];
    }

    /**
     * INDEX
     */
    public function index(): View
    {
        $menus = NavigationMenu::with('category')
            ->ordered()
            ->paginate(15);

        return view(
            'admin.navigation-menus.index',
            compact('menus')
        );
    }

    /**
     * CREATE
     *
     * Membuat menu custom.
     */
    public function create(): View
    {
        $destinationOptions = $this->destinationOptions();

        $categories = Category::query()
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        return view(
            'admin.navigation-menus.create',
            compact('destinationOptions', 'categories')
        );
    }

    /**
     * STORE
     */
    public function store(Request $request): RedirectResponse
    {
        $destinationOptions = $this->destinationOptions();

        $validated = $request->validate(array_merge([
            'label' => [
                'required',
                'string',
                'max:100',
            ],
            'destination_type' => [
                'required',
                Rule::in(['page', 'category']),
            ],
            'destination_key' => [
                'nullable',
                'string',
                'max:255',
            ],
            'category_id' => [
                'nullable',
                'required_if:destination_type,category',
                'integer',
                Rule::exists('categories', 'id')
                    ->where('status', true),
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], $this->appearanceRules()));

        if ($validated['destination_type'] === 'page') {
            $request->validate([
                'destination_key' => [
                    'required',
                    Rule::in(array_keys($destinationOptions)),
                ],
            ]);

            $categoryId = null;
            $destinationKey = $validated['destination_key'];
        } else {
            $category = Category::query()
                ->where('status', true)
                ->findOrFail($validated['category_id']);

            $categoryId = $category->id;
            $destinationKey = $category->slug;
        }

        $image = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image')
                ->store('navigation-menus', 'public');
        }

        NavigationMenu::create([
            'menu_key' => 'custom:' . Str::uuid(),
            'menu_type' => 'custom',
            'label' => $validated['label'],
            'destination_type' => $validated['destination_type'],
            'destination_key' => $destinationKey,
            'category_id' => $categoryId,
            'image' => $image,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),

            // Pengaturan tampilan
            'display_style' => $validated['display_style'],
            'text_color' => $validated['text_color'],
            'background_color' => $validated['background_color'],
        ]);

        return redirect()
            ->route('admin.navigation-menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * EDIT
     */
    public function edit(NavigationMenu $navigation_menu): View
    {
        $menu = $navigation_menu;

        $destinationOptions = $this->destinationOptions();

        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'status']);

        return view(
            'admin.navigation-menus.edit',
            compact('menu', 'destinationOptions', 'categories')
        );
    }

    /**
     * UPDATE
     */
    public function update(
        Request $request,
        NavigationMenu $navigation_menu
    ): RedirectResponse {
        $menu = $navigation_menu;

        $validated = $request->validate(array_merge([
            'label' => [
                'required',
                'string',
                'max:100',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], $this->appearanceRules()));

        /*
         * Identitas dan tujuan menu sistem tidak boleh
         * diubah melalui form edit.
         */
        $updateData = [
            'label' => $validated['label'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),

            // Pengaturan tampilan
            'display_style' => $validated['display_style'],
            'text_color' => $validated['text_color'],
            'background_color' => $validated['background_color'],
        ];

        /*
         * Menu kategori tetap menggunakan kategori asal.
         * Nama tujuan dan slug mengikuti data kategori.
         */
        if ($menu->menu_type === 'category') {
            $category = $menu->category;

            if ($category) {
                $updateData['destination_key'] = $category->slug;
                $updateData['category_id'] = $category->id;
            }
        }

        /*
         * Tujuan hanya dapat diubah untuk menu custom.
         */
        if ($menu->menu_type === 'custom') {
            $customValidated = $request->validate([
                'destination_type' => [
                    'required',
                    Rule::in(['page', 'category']),
                ],
                'destination_key' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                'category_id' => [
                    'nullable',
                    'required_if:destination_type,category',
                    'integer',
                    Rule::exists('categories', 'id')
                        ->where('status', true),
                ],
            ]);

            if ($customValidated['destination_type'] === 'page') {
                $destinationOptions = $this->destinationOptions();

                if (! array_key_exists(
                    $customValidated['destination_key'] ?? '',
                    $destinationOptions
                )) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'destination_key' =>
                                'Tujuan halaman tidak tersedia.',
                        ]);
                }

                $updateData['destination_type'] = 'page';
                $updateData['destination_key'] =
                    $customValidated['destination_key'];
                $updateData['category_id'] = null;
            } else {
                $category = Category::query()
                    ->where('status', true)
                    ->findOrFail($customValidated['category_id']);

                $updateData['destination_type'] = 'category';
                $updateData['destination_key'] = $category->slug;
                $updateData['category_id'] = $category->id;
            }
        }

        /*
         * Upload gambar baru dan hapus gambar lama
         * hanya setelah gambar baru berhasil disimpan.
         */
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('navigation-menus', 'public');

            if (
                $menu->image &&
                Storage::disk('public')->exists($menu->image)
            ) {
                Storage::disk('public')->delete($menu->image);
            }

            $updateData['image'] = $newImage;
        }

        $menu->update($updateData);

        return redirect()
            ->route('admin.navigation-menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * DESTROY
     *
     * Menu sistem dan menu kategori tidak boleh
     * dihapus melalui halaman ini.
     */
    public function destroy(
        NavigationMenu $navigation_menu
    ): RedirectResponse {
        $menu = $navigation_menu;

        if ($menu->menu_type !== 'custom') {
            return redirect()
                ->route('admin.navigation-menus.index')
                ->with(
                    'error',
                    'Menu sistem dan kategori tidak dapat dihapus dari sini.'
                );
        }

        if (
            $menu->image &&
            Storage::disk('public')->exists($menu->image)
        ) {
            Storage::disk('public')->delete($menu->image);
        }

        $menu->delete();

        return redirect()
            ->route('admin.navigation-menus.index')
            ->with('success', 'Menu custom berhasil dihapus.');
    }
}
