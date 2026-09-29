<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BannerController extends Controller
{
    /**
     * Daftar semua banner.
     */
    public function index()
    {
        $banners = Banner::orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('admin.banners.index', compact('banners'));
    }

    /**
     * Form tambah banner.
     */
    public function create()
    {
        return view('admin.banners.create');
    }

    /**
     * Menentukan informasi banner berdasarkan tipe.
     */
    private function getBannerSettings(string $type): array
    {
        return match ($type) {
            'hero' => [
                'recommended_size' => '1920 × 650 px',
                'placement' => 'Homepage - Bagian Atas',
            ],

            'promo' => [
                'recommended_size' => '600 × 300 px',
                'placement' => 'Homepage - Bagian Tengah',
            ],

            'full_width' => [
                'recommended_size' => '1920 × 450 px',
                'placement' => 'Homepage - Bagian Bawah',
            ],

            default => [
                'recommended_size' => '1920 × 650 px',
                'placement' => 'Homepage - Bagian Atas',
            ],
        };
    }

    /**
     * Menentukan urutan banner berikutnya.
     */
    private function getNextSortOrder(): int
    {
        return ((int) Banner::max('sort_order')) + 1;
    }

    /**
     * Menyimpan banner baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'subtitle' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'type' => [
                'required',
                Rule::in([
                    'hero',
                    'promo',
                    'full_width',
                ]),
            ],

            'link' => [
                'nullable',
                'string',
                'max:255',
            ],

            'button_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'button_link' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Upload gambar
        |--------------------------------------------------------------------------
        */

        $image = $request->file('image')
            ->store('banners', 'public');

        /*
        |--------------------------------------------------------------------------
        | Tipe & ukuran banner
        |--------------------------------------------------------------------------
        */

        $type = $request->input('type', 'hero');

        $settings = $this->getBannerSettings($type);

        /*
        |--------------------------------------------------------------------------
        | Urutan
        |--------------------------------------------------------------------------
        */

        $sortOrder = $request->filled('sort_order')
            ? (int) $request->input('sort_order')
            : $this->getNextSortOrder();

        /*
        |--------------------------------------------------------------------------
        | Simpan banner
        |--------------------------------------------------------------------------
        */

        Banner::create([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'description' => $request->input('description'),

            'image' => $image,

            'type' => $type,

            'sort_order' => $sortOrder,

            'recommended_size' => $settings['recommended_size'],

            'placement' => $settings['placement'],

            'link' => $request->input('link'),

            'button_text' => $request->input('button_text'),

            'button_link' => $request->input('button_link'),

            'status' => $request->boolean('status'),
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    /**
     * Form edit banner.
     */
    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    /**
     * Update banner.
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'subtitle' => [
                'nullable',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'type' => [
                'required',
                Rule::in([
                    'hero',
                    'promo',
                    'full_width',
                ]),
            ],

            'link' => [
                'nullable',
                'string',
                'max:255',
            ],

            'button_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'button_link' => [
                'nullable',
                'string',
                'max:255',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Gambar lama
        |--------------------------------------------------------------------------
        */

        $image = $banner->image;

        /*
        |--------------------------------------------------------------------------
        | Jika upload gambar baru
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            if (
                $banner->image &&
                Storage::disk('public')->exists($banner->image)
            ) {
                Storage::disk('public')->delete($banner->image);
            }

            $image = $request->file('image')
                ->store('banners', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | Tipe & ukuran banner
        |--------------------------------------------------------------------------
        */

        $type = $request->input('type', $banner->type);

        $settings = $this->getBannerSettings($type);

        /*
        |--------------------------------------------------------------------------
        | Update banner
        |--------------------------------------------------------------------------
        */

        $banner->update([
            'title' => $request->input('title'),

            'subtitle' => $request->input('subtitle'),

            'description' => $request->input('description'),

            'image' => $image,

            'type' => $type,

            'sort_order' => $request->filled('sort_order')
                ? (int) $request->input('sort_order')
                : $banner->sort_order,

            'recommended_size' => $settings['recommended_size'],

            'placement' => $settings['placement'],

            'link' => $request->input('link'),

            'button_text' => $request->input('button_text'),

            'button_link' => $request->input('button_link'),

            'status' => $request->boolean('status'),
        ]);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    /**
     * Hapus banner.
     */
    public function destroy(Banner $banner)
    {
        /*
        |--------------------------------------------------------------------------
        | Hapus file gambar
        |--------------------------------------------------------------------------
        */

        if (
            $banner->image &&
            Storage::disk('public')->exists($banner->image)
        ) {
            Storage::disk('public')->delete($banner->image);
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus database
        |--------------------------------------------------------------------------
        */

        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }
}