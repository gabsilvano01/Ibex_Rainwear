<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BannerController extends Controller
{
    private const TYPES = [
        'hero' => 'Hero Banner',
        'promo' => 'Promo Banner',
        'full_width' => 'Full Width Banner',
    ];

    public function index(): View
    {
        $banners = Banner::query()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(12);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        $pageOptions = $this->buildPageOptions();

        return view('admin.banners.create', compact('pageOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBanner($request, true);

        $validated['image'] = $request->file('image')->store('banners', 'public');
        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated = $this->applyPageRecommendation($validated);

        Banner::create($validated);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil ditambahkan.');
    }

    public function edit(Banner $banner): View
    {
        $pageOptions = $this->buildPageOptions();

        return view('admin.banners.edit', compact('banner', 'pageOptions'));
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $this->validateBanner($request, false);

        $validated['status'] = $request->boolean('status');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated = $this->applyPageRecommendation($validated);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('banners', 'public');

            if ($banner->image && Storage::disk('public')->exists($banner->image)) {
                Storage::disk('public')->delete($banner->image);
            }

            $validated['image'] = $newImage;
        }

        $banner->update($validated);

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil diperbarui.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        if ($banner->image && Storage::disk('public')->exists($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }

        $banner->delete();

        return redirect()
            ->route('admin.banners.index')
            ->with('success', 'Banner berhasil dihapus.');
    }

    /**
     * Mengambil tujuan banner dari menu navbar yang aktif.
     * Tidak menambahkan halaman yang tidak tersedia di navbar.
     */
    private function buildPageOptions(): array
    {
        return Banner::pageOptions();
    }

    private function validateBanner(
        Request $request,
        bool $imageRequired
    ): array {
        $pageOptions = $this->buildPageOptions();

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => [
                $imageRequired ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'type' => ['required', Rule::in(array_keys(self::TYPES))],
            'target_page' => [
                'required',
                Rule::in(array_keys($pageOptions)),
            ],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'link' => ['nullable', 'string', 'max:2048'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:2048'],
            'status' => ['nullable', 'boolean'],
        ], [
            'target_page.in' => 'Pilih halaman tujuan yang tersedia pada navbar.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);
    }

    private function applyPageRecommendation(array $validated): array
    {
        $settings = Banner::pageSettingsFor($validated['target_page']);

        if ($settings) {
            $validated['recommended_size'] = $settings['size'];
            $validated['placement'] = $settings['placement'];
        }

        return $validated;
    }
}
