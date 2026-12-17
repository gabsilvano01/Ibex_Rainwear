@php
    use App\Models\Banner;

    $currentPageKey = $pageKey ?? 'home';

    $bannerQuery = Banner::query()
        ->active()
        ->ordered();

    if (str_starts_with($currentPageKey, 'category:')) {
        $categorySlug = substr($currentPageKey, strlen('category:'));

        $banner = (clone $bannerQuery)
            ->where('target_page', $currentPageKey)
            ->first();

        // Jika tidak ada banner khusus kategori, gunakan banner umum kategori.
        if (!$banner) {
            $banner = (clone $bannerQuery)
                ->where('target_page', 'category')
                ->first();
        }
    } else {
        $banner = (clone $bannerQuery)
            ->where('target_page', $currentPageKey)
            ->first();
    }
@endphp

@if ($banner)
    <section class="ibex-page-banner" aria-label="Banner halaman">
        @php
            $imageUrl = \Illuminate\Support\Str::startsWith(
                $banner->image,
                ['http://', 'https://']
            )
                ? $banner->image
                : asset('storage/' . ltrim($banner->image, '/'));

            $bannerLink = $banner->button_link
                ?: $banner->link;
        @endphp

        @if ($bannerLink)
            <a
                href="{{ $bannerLink }}"
                class="ibex-page-banner__link"
                aria-label="{{ $banner->title }}"
            >
        @endif

        <img
            src="{{ $imageUrl }}"
            alt="{{ $banner->title }}"
            class="ibex-page-banner__image"
        >

        @if ($bannerLink)
            </a>
        @endif

        @if (
            $banner->title ||
            $banner->subtitle ||
            $banner->description ||
            ($banner->button_text && $banner->button_link)
        )
            <div class="ibex-page-banner__content">
                @if ($banner->title)
                    <h2>{{ $banner->title }}</h2>
                @endif

                @if ($banner->subtitle)
                    <p class="ibex-page-banner__subtitle">
                        {{ $banner->subtitle }}
                    </p>
                @endif

                @if ($banner->description)
                    <p class="ibex-page-banner__description">
                        {{ $banner->description }}
                    </p>
                @endif

                @if ($banner->button_text && $banner->button_link)
                    <a
                        href="{{ $banner->button_link }}"
                        class="ibex-page-banner__button"
                    >
                        {{ $banner->button_text }}
                    </a>
                @endif
            </div>
        @endif
    </section>

    <style>
        .ibex-page-banner {
            position: relative;
            width: 100%;
            overflow: hidden;
            background: #f5f5f5;
        }

        .ibex-page-banner__link {
            display: block;
            line-height: 0;
        }

        .ibex-page-banner__image {
            display: block;
            width: 100%;
            height: auto;
            max-height: 650px;
            object-fit: cover;
            object-position: center;
        }

        .ibex-page-banner__content {
            padding: 20px 24px;
            text-align: center;
            background: #fff;
        }

        .ibex-page-banner__content h2 {
            margin: 0 0 8px;
            color: #171717;
            font-size: clamp(22px, 3vw, 36px);
            font-weight: 700;
        }

        .ibex-page-banner__subtitle {
            margin: 0 0 8px;
            color: #444;
            font-size: 16px;
        }

        .ibex-page-banner__description {
            max-width: 760px;
            margin: 0 auto 16px;
            color: #555;
        }

        .ibex-page-banner__button {
            display: inline-block;
            padding: 11px 24px;
            border-radius: 4px;
            background: #ef233c;
            color: #fff;
            font-weight: 600;
            text-decoration: none;
        }

        .ibex-page-banner__button:hover {
            background: #c91830;
            color: #fff;
        }

        @media (max-width: 768px) {
            .ibex-page-banner__image {
                max-height: 360px;
            }

            .ibex-page-banner__content {
                padding: 16px;
            }
        }
    </style>
@endif
