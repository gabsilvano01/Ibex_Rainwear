<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'type',
        'sort_order',
        'recommended_size',
        'placement',
        'target_page',
        'link',
        'button_text',
        'button_link',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Ukuran standar seluruh banner IBEX Rainwear.
     */
    private const BANNER_WIDTH = 1920;

    private const BANNER_HEIGHT = 650;

    private const BANNER_SIZE = '1920 × 650 px';

    /**
     * Daftar tujuan banner selalu mengikuti menu navbar aktif.
     * Kategori menggunakan format category:{slug}.
     */
    public static function pageOptions(): array
    {
        $menus = NavigationMenu::query()
            ->with('category')
            ->active()
            ->ordered()
            ->get();

        $pageOptions = [];

        foreach ($menus as $menu) {
            if ($menu->destination_type === 'category') {
                if (!$menu->category || !(bool) $menu->category->status) {
                    continue;
                }

                $key = 'category:' . $menu->category->slug;
            } else {
                $key = $menu->destination_key;
            }

            if (!is_string($key) || trim($key) === '') {
                continue;
            }

            $label = trim((string) $menu->label);

            if ($label === '') {
                continue;
            }

            $pageOptions[$key] = $label;
        }

        return $pageOptions;
    }

    /**
     * Pengaturan ukuran dan posisi banner.
     * Semua halaman menggunakan ukuran standar 1920 × 650 px.
     */
    public static function pageSettings(): array
    {
        $standardSettings = [
            'size' => self::BANNER_SIZE,
            'width' => self::BANNER_WIDTH,
            'height' => self::BANNER_HEIGHT,
        ];

        return [
            'new' => array_merge($standardSettings, [
                'placement' => 'Halaman Produk Baru',
            ]),

            'bestseller' => array_merge($standardSettings, [
                'placement' => 'Halaman Bestseller',
            ]),

            'cuci-gudang' => array_merge($standardSettings, [
                'placement' => 'Halaman Cuci Gudang',
            ]),

            'flash-sale' => array_merge($standardSettings, [
                'placement' => 'Halaman Flash Sale',
            ]),

            'category' => array_merge($standardSettings, [
                'placement' => 'Halaman Kategori',
            ]),

            'about' => array_merge($standardSettings, [
                'placement' => 'Halaman Tentang Kami',
            ]),
        ];
    }

    /**
     * Mengambil pengaturan berdasarkan halaman tujuan.
     * Tujuan navbar lain yang belum memiliki pengaturan khusus
     * tetap menggunakan ukuran standar banner.
     */
    public static function pageSettingsFor(?string $targetPage): ?array
    {
        if (!is_string($targetPage) || $targetPage === '') {
            return null;
        }

        $settings = self::pageSettings();

        if (isset($settings[$targetPage])) {
            return $settings[$targetPage];
        }

        if (str_starts_with($targetPage, 'category:')) {
            return $settings['category'];
        }

        $label = self::pageOptions()[$targetPage] ?? $targetPage;

        return [
            'size' => self::BANNER_SIZE,
            'width' => self::BANNER_WIDTH,
            'height' => self::BANNER_HEIGHT,
            'placement' => 'Halaman ' . $label,
        ];
    }

    /**
     * Label jenis banner.
     */
    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'hero' => 'Hero Banner',
            'promo' => 'Promo Banner',
            'full_width' => 'Full Width Banner',
            'member_slider' => 'Member Slider',
            default => ucfirst(
                str_replace('_', ' ', (string) $this->type)
            ),
        };
    }

    /**
     * Label rekomendasi ukuran banner.
     */
    public function getRecommendedSizeLabelAttribute(): string
    {
        $settings = self::pageSettingsFor($this->target_page);

        return $settings['size']
            ?? $this->recommended_size
            ?? '-';
    }

    /**
     * Label posisi penempatan banner.
     */
    public function getPlacementLabelAttribute(): string
    {
        $settings = self::pageSettingsFor($this->target_page);

        if ($settings) {
            return $settings['placement'];
        }

        return $this->placement
            ?? (self::pageOptions()[$this->target_page] ?? '-');
    }

    /**
     * Label status banner.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status ? 'Aktif' : 'Nonaktif';
    }

    /**
     * Scope untuk mengambil banner aktif.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    /**
     * Scope untuk mengambil banner berdasarkan jenis.
     */
    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    /**
     * Scope untuk mengurutkan banner.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
