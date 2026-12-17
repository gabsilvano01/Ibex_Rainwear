@php

    // Halaman New Collection dan Bestseller menggunakan kartu produk yang sama.

    $isBestseller = (bool) ($isBestseller ?? false);

    // Konten judul dan deskripsi halaman diatur melalui Admin > Homepage.

    $pageContentSection = \App\Models\HomepageSection::query()

        ->where('section_key', $isBestseller ? 'bestseller_page' : 'new_collection_page')

        ->first();

    $pageTitle = trim((string) ($pageContentSection?->title ?? ''))

        ?: ($isBestseller ? 'Bestseller' : 'New Collection');

    $pageSubtitle = trim((string) ($pageContentSection?->subtitle ?? ''))

        ?: ($isBestseller

            ? 'Temukan produk terlaris pilihan pelanggan IBEX Rainwear.'

            : 'Temukan koleksi terbaru IBEX Rainwear.');

$newCollectionBanners = $isBestseller

    // Banner Bestseller dibungkus sebagai satu objek model.

    ? (($banner ?? null) instanceof \App\Models\Banner ? collect([$banner]) : collect())

    // Banner New Collection tetap diambil dari database.

    : \App\Models\Banner::query()

        ->active()

        ->where('target_page', 'new')

        ->ordered()

        ->get();

@endphp

@extends('layouts.app')

@section('title', $pageTitle . ' - IBEX Rainwear')

{{-- =========================================================

     DATA NEW COLLECTION

========================================================== --}}

@php

    /*

    |--------------------------------------------------------------------------

    | DATA PRODUK

    |--------------------------------------------------------------------------

    */

    if ($isBestseller) {

        // Bestseller menggunakan data otomatis dari route.

        // Jangan mengambil ulang berdasarkan is_bestseller.

        $products = collect($products ?? [])

            ->map(fn ($product) => [

                'slug' => $product->slug,

                'name' => $product->name,

                'brand' => 'IBEX Rainwear',

                'price' => $product->price,

                'image' => $product->image,

                'stock' => $product->stock,

                'product_id' => $product->id,

                'total_sold' => (int) ($product->total_sold ?? 0),

            ])

            // Pastikan urutan tetap dari penjualan terbanyak ke paling sedikit.

            ->sortByDesc('total_sold')

            ->values();

    } else {

        // New Collection tetap menggunakan pengaturan is_new.

        $products = \App\Models\Product::query()

            ->whereNull('archived_at')

            ->where('status', true)

            ->where('is_new', true)

            ->latest('id')

            ->get()

            ->map(fn (\App\Models\Product $product) => [

                'slug' => $product->slug,

                'name' => $product->name,

                'brand' => 'IBEX Rainwear',

                'price' => $product->price,

                'image' => $product->image,

                'stock' => $product->stock,

                'product_id' => $product->id,

            ]);

    }

    /*

    |--------------------------------------------------------------------------

    | WISHLIST USER

    |--------------------------------------------------------------------------

    |

    | Ambil product_id yang sudah masuk wishlist user.

    | Digunakan untuk menentukan icon hati aktif/tidak.

    */

    $wishlistProductIds = [];

    if (auth()->check()) {

        $wishlistProductIds = \App\Models\Wishlist::query()

            ->where('user_id', auth()->id())

            ->pluck('product_id')

            ->map(fn ($id) => (int) $id)

            ->toArray();

    }

    /*

    |--------------------------------------------------------------------------

    | PRODUCT DATABASE

    |--------------------------------------------------------------------------

    |

    | Config tetap menjadi sumber daftar New Collection.

    | Database digunakan untuk mencocokkan:

    | - ID produk

    | - harga terbaru

    | - stok

    | - gambar

    |

    */

    $productSlugs = $products

        ->pluck('slug')

        ->filter()

        ->values();

    $databaseProducts = \App\Models\Product::query()

        ->whereIn('slug', $productSlugs)

        ->whereNull('archived_at')

        ->where('status', true)

        ->get()

        ->keyBy('slug');

    // Pengurutan hanya berlaku untuk New Collection; Bestseller tetap berdasarkan penjualan.

    $sort = $isBestseller ? 'latest' : request()->query('sort', 'latest');

    if (!in_array($sort, ['latest', 'name_asc', 'price_low', 'price_high'], true)) {

        $sort = 'latest';

    }

    if (!$isBestseller && $sort !== 'latest') {

        $sortCallback = match ($sort) {

            'name_asc' => fn ($item) => mb_strtolower((string) ($item['name'] ?? '')),

            'price_low', 'price_high' => function ($item) use ($databaseProducts) {

                $product = $databaseProducts->get($item['slug'] ?? '');

                return $product

                    ? (float) $product->getFinalPrice(auth()->user())

                    : (float) ($item['price'] ?? 0);

            },

        };

        $products = $sort === 'price_high'

            ? $products->sortByDesc($sortCallback)->values()

            : $products->sortBy($sortCallback)->values();

    }

@endphp

{{-- =========================================================

     NEW COLLECTION CSS

========================================================== --}}

@vite('resources/css/new-collection.css')

@section('content')

<div class="ibex-new-page">

    {{-- Tampilkan alasan jika penambahan produk ditolak oleh validasi Laravel. --}}
    @if (session('error') || $errors->any())
        <div class="ibex-new-feedback ibex-new-feedback-error" role="alert" aria-live="assertive">
            <strong>Produk belum berhasil diproses.</strong>
            @if (session('error'))
                <p>{{ session('error') }}</p>
            @endif
            @if ($errors->any())
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    @if (session('success'))
        <div class="ibex-new-feedback ibex-new-feedback-success" role="status" aria-live="polite">
            {{ session('success') }}
        </div>
    @endif

    {{-- BANNER DARI ADMIN: seluruh informasi banner digunakan di frontend. --}}

    @if ($newCollectionBanners->isNotEmpty())

        <section

            class="ibex-new-admin-banners"

            aria-label="{{ $isBestseller ? 'Banner Bestseller' : 'Banner New Collection' }}"

        >

            @foreach ($newCollectionBanners as $banner)

                @php

                    $rawBannerImage = trim((string) ($banner->image ?? ''));

                    $bannerImage = $rawBannerImage === ''

                        ? null

                        : (\Illuminate\Support\Str::startsWith($rawBannerImage, ['http://', 'https://'])

                            ? $rawBannerImage

                            : asset('storage/' . ltrim(str_replace('\\', '/', $rawBannerImage), '/')));

                    $bannerTitle = trim((string) ($banner->title ?? ''));

                    $bannerSubtitle = trim((string) ($banner->subtitle ?? ''));

                    $bannerDescription = trim((string) ($banner->description ?? ''));

                    $bannerLink = trim((string) ($banner->link ?? ''));

                    $bannerButtonText = trim((string) ($banner->button_text ?? ''));

                    $bannerButtonLink = trim((string) ($banner->button_link ?: $bannerLink));

                    $bannerPageSettings = \App\Models\Banner::pageSettings()[$banner->target_page ?? ''] ?? null;

                    $bannerAspectRatio = $bannerPageSettings

                        ? $bannerPageSettings['width'] . ' / ' . $bannerPageSettings['height']

                        : '1920 / 450';

                    $hasBannerCopy = $bannerTitle !== ''

                        || $bannerSubtitle !== ''

                        || $bannerDescription !== ''

                        || $bannerButtonText !== '';

                @endphp

                @if ($bannerImage)

                    <article

                        class="ibex-new-admin-banner"

                        style="--banner-ratio: {{ $bannerAspectRatio }};"

                    >

                        @if ($bannerLink !== '')

                            <a

                                class="ibex-new-admin-banner-image-link"

                                href="{{ $bannerLink }}"

                                aria-label="{{ $bannerTitle !== '' ? $bannerTitle : 'Lihat banner' }}"

                            >

                                <img

                                    src="{{ $bannerImage }}"

                                    alt="{{ $bannerTitle !== '' ? $bannerTitle : 'Banner IBEX Rainwear' }}"

                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"

                                    decoding="async"

                                >

                            </a>

                        @else

                            <img

                                src="{{ $bannerImage }}"

                                alt="{{ $bannerTitle !== '' ? $bannerTitle : 'Banner IBEX Rainwear' }}"

                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"

                                decoding="async"

                            >

                        @endif

                        @if ($hasBannerCopy)

                            <div class="ibex-new-admin-banner-content">

                                @if ($bannerTitle !== '')

                                    <h2>{{ $bannerTitle }}</h2>

                                @endif

                                @if ($bannerSubtitle !== '')

                                    <p class="ibex-new-admin-banner-subtitle">{{ $bannerSubtitle }}</p>

                                @endif

                                @if ($bannerDescription !== '')

                                    <p class="ibex-new-admin-banner-description">{{ $bannerDescription }}</p>

                                @endif

                                @if ($bannerButtonText !== '')

                                    @if ($bannerButtonLink !== '')

                                        <a class="ibex-new-admin-banner-button" href="{{ $bannerButtonLink }}">

                                            {{ $bannerButtonText }}

                                        </a>

                                    @else

                                        <span class="ibex-new-admin-banner-button">

                                            {{ $bannerButtonText }}

                                        </span>

                                    @endif

                                @endif

                            </div>

                        @endif

                    </article>

                @endif

            @endforeach

        </section>

    @endif

    {{-- =========================================================

         PAGE HEADER

    ========================================================== --}}

    {{-- =========================================================

         PRODUCT SECTION

    ========================================================== --}}

    <section class="ibex-new-products">

        <div class="ibex-new-products-container">

            {{-- =================================================

                 EMPTY STATE

            ================================================== --}}

            @if ($products->isEmpty())

                <div class="ibex-new-empty">

                    <div class="ibex-new-empty-icon">

                        <i class="fa-regular fa-face-frown"></i>

                    </div>

                    <h2>

                        Produk belum tersedia

                    </h2>

                    <p>

                        {{ $isBestseller

                            ? 'Produk terlaris akan muncul otomatis berdasarkan transaksi yang berhasil dibayar.'

                            : 'Koleksi terbaru sedang dipersiapkan.' }}

                    </p>

                </div>

            @else

                @if (!$isBestseller)

                    <div class="ibex-new-sortbar">

                        <span class="ibex-new-product-count">

                            {{ $products->count() }} produk dalam koleksi ini

                        </span>

                        <form method="GET" action="{{ url()->current() }}" class="ibex-new-sort-form">

                            <label for="ibexNewSort">Urutkan:</label>

                            <select name="sort" id="ibexNewSort" onchange="this.form.submit()">

                                <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Terbaru</option>

                                <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Nama A–Z</option>

                                <option value="price_low" {{ $sort === 'price_low' ? 'selected' : '' }}>Harga Terendah</option>

                                <option value="price_high" {{ $sort === 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>

                            </select>

                        </form>

                    </div>

                @endif

                {{-- =================================================

                     PRODUCT GRID

                ================================================== --}}

                <div class="ibex-new-grid">

                    @foreach ($products as $configProduct)

                        @php

                            /*

                            |--------------------------------------------------------------------------

                            | CONFIG DATA

                            |--------------------------------------------------------------------------

                            */

                            $slug = trim(

                                (string) (

                                    $configProduct['slug'] ?? ''

                                )

                            );

                            $configName = trim(

                                (string) (

                                    $configProduct['name']

                                    ?? 'Produk IBEX Rainwear'

                                )

                            );

                            $brand = trim(

                                (string) (

                                    $configProduct['brand']

                                    ?? 'IBEX Rainwear'

                                )

                            );

                            $configPrice = (float) (

                                $configProduct['price'] ?? 0

                            );

                            $configImage = trim(

                                (string) ($configProduct['image'] ?? '')

                            );

                            $configStock = (int) (

                                $configProduct['stock'] ?? 100

                            );

                            $badge = $isBestseller ? 'BESTSELLER' : ($configProduct['badge'] ?? null);

                            $totalSold = (int) ($configProduct['total_sold'] ?? 0);

                            /*

                            |--------------------------------------------------------------------------

                            | DATABASE PRODUCT

                            |--------------------------------------------------------------------------

                            */

                            $dbProduct = $databaseProducts->get(

                                $slug

                            );

                            /*

                            |--------------------------------------------------------------------------

                            | FINAL PRODUCT DATA

                            |--------------------------------------------------------------------------

                            */

                            $productId = $dbProduct?->id;

                            $name = $dbProduct?->name

                                ?: $configName;

                            // Harga mengikuti jenis akun yang sedang login.

                            // Gunakan method model agar harga Premium, promo,

                            // diskon umum, dan diskon Agen tidak dihitung dua kali.

                            $viewer = auth()->user();

                            $price = $dbProduct

                                ? (float) $dbProduct->getFinalPrice($viewer)

                                : $configPrice;

                            $viewerIsAgent = $viewer && (

                                in_array(strtolower((string) ($viewer->role ?? '')), ['agent', 'agen'], true)

                                || (method_exists($viewer, 'isAgen') && $viewer->isAgen())

                                || (method_exists($viewer, 'isAgent') && $viewer->isAgent())

                                || (method_exists($viewer, 'isMembershipAgent') && $viewer->isMembershipAgent())

                            );

                            $viewerIsPremium = $viewer

                                && method_exists($viewer, 'isPremium')

                                && $viewer->isPremium();

                            $priceLabel = $viewerIsAgent

                                ? 'Harga Agen'

                                : ($viewerIsPremium ? 'Harga Premium' : 'Harga Member');

                            // Agen melihat stok karung miliknya sendiri.
                            // Role lain tetap melihat stok satuan produk.
                            $agentStockRecord = ($viewerIsAgent && $dbProduct)
                                ? $dbProduct->agentStocks()->first()
                                : null;

                            $stock = $dbProduct
                                ? ($viewerIsAgent
                                    ? (int) ($agentStockRecord?->stock_bags ?? 0)
                                    : (int) $dbProduct->stock)
                                : $configStock;

                            // Satuan stok mengikuti jenis akun yang sedang login.
                            $stockUnitLabel = $viewerIsAgent ? 'karung' : 'pcs';

                            /*

                            |--------------------------------------------------------------------------

                            | WISHLIST STATUS

                            |--------------------------------------------------------------------------

                            */

                            $isWishlisted = $productId

                                ? in_array(

                                    (int) $productId,

                                    $wishlistProductIds,

                                    true

                                )

                                : false;

                            /*

                            |--------------------------------------------------------------------------

                            | PREMIUM PRICE

                            |--------------------------------------------------------------------------

                            */

                            // Harga Premium wajib berasal dari input admin.

                            // Jangan membuat diskon/persentase otomatis di halaman.

                            $premiumPrice = null;

                            if ($dbProduct && $dbProduct->premium_price !== null) {

                                $configuredPremiumPrice = (float) $dbProduct->premium_price;

                                if ($configuredPremiumPrice > 0) {

                                    $premiumPrice = $configuredPremiumPrice;

                                }

                            }

                            $premiumPriceFormatted = $premiumPrice !== null

                                ? number_format($premiumPrice, 0, ',', '.')

                                : null;

                            $premiumPriceMasked = $premiumPriceFormatted !== null

                                ? preg_replace('/(?<=\d)\d/', 'x', $premiumPriceFormatted)

                                : null;

                            /*

                            |--------------------------------------------------------------------------

                            | IMAGE URL

                            |--------------------------------------------------------------------------

                            */

                            $imageCandidates = array_values(array_filter([

                                $dbProduct?->image,

                                $configImage,

                            ]));

                            $imageUrl = null;

                            foreach ($imageCandidates as $imagePath) {

                                $imagePath = trim((string) $imagePath);

                                if ($imagePath === '') {

                                    continue;

                                }

                                if (

                                    str_starts_with($imagePath, 'http\://')

                                    || str_starts_with($imagePath, 'https\://')

                                ) {

                                    $imageUrl = $imagePath;

                                    break;

                                }

                                $normalizedPath = ltrim(

                                    str_replace('\\', '/', $imagePath),

                                    '/'

                                );

                                if (str_starts_with($normalizedPath, 'public/')) {

                                    $normalizedPath = substr($normalizedPath, 7);

                                }

                                if (str_starts_with($normalizedPath, 'storage/')) {

                                    $normalizedPath = substr($normalizedPath, 8);

                                }

                                if (str_starts_with($normalizedPath, 'images/')) {

                                    if (is_file(public_path($normalizedPath))) {

                                        $imageUrl = asset($normalizedPath);

                                        break;

                                    }

                                } else {

                                    $storagePath = public_path('storage/' . $normalizedPath);

                                    if (is_file($storagePath)) {

                                        $imageUrl = asset('storage/' . $normalizedPath);

                                        break;

                                    }

                                }

                            }

                            @endphp

                        {{-- =================================================

                             PRODUCT CARD

                        ================================================== --}}

                        <article

                            class="ibex-product-card"

                            data-product-slug="{{ $slug }}"

                        >

                            {{-- =================================================

                                 PRODUCT IMAGE

                            ================================================== --}}

                            <div class="ibex-product-image-wrap">

                                @if ($slug)

                                    <a

                                        href="{{ route(

                                            'product.detail',

                                            $slug

                                        ) }}"

                                        class="ibex-product-image-link"

                                    >

                                        @if ($imageUrl)

                                        <img

                                            src="{{ $imageUrl }}"

                                            alt="{{ $name }}"

                                            class="ibex-product-image"

                                            loading="{{ $loop->first

                                                ? 'eager'

                                                : 'lazy'

                                            }}"

                                            decoding="async"

                                            onerror="this.style.display='none';"

                                        >

                                        @else

                                            <div class="ibex-product-image-placeholder" aria-label="Gambar produk belum tersedia"></div>

                                        @endif

                                    </a>

                                @else

                                    <div

                                        class="ibex-product-image-link"

                                    >

                                        @if ($imageUrl)

                                        <img

                                            src="{{ $imageUrl }}"

                                            alt="{{ $name }}"

                                            class="ibex-product-image"

                                            loading="lazy"

                                            decoding="async"

                                            onerror="this.style.display='none';"

                                        >

                                        @else

                                            <div class="ibex-product-image-placeholder" aria-label="Gambar produk belum tersedia"></div>

                                        @endif

                                    </div>

                                @endif

                                {{-- =================================================

                                     PRODUCT BADGE

                                ================================================== --}}

                                @if ($badge)

                                    <span

                                        class="

                                            ibex-product-badge

                                            {{ strtolower($badge) === 'bestseller'

                                                ? 'bestseller'

                                                : 'new'

                                            }}

                                        "

                                    >

                                        {{ $badge }}

                                    </span>

                                @elseif ($loop->first)

                                    <span

                                        class="ibex-product-badge new"

                                    >

                                        NEW

                                    </span>

                                @endif

                                {{-- =================================================

                                     WISHLIST

                                ================================================== --}}

                                @auth

                                    @if ($slug && $productId)

                                        <form

                                            action="{{ route(

                                                'wishlist.toggle',

                                                $slug

                                            ) }}"

                                            method="POST"

                                            class="ibex-wishlist-form"

                                        >

                                            @csrf

                                            <button

                                                type="submit"

                                                class="

                                                    ibex-product-wishlist

                                                    {{ $isWishlisted

                                                        ? 'is-wishlisted'

                                                        : ''

                                                    }}

                                                "

                                                title="{{ $isWishlisted

                                                    ? 'Hapus dari Wishlist'

                                                    : 'Tambah ke Wishlist'

                                                }}"

                                                aria-label="{{ $isWishlisted

                                                    ? 'Hapus dari Wishlist'

                                                    : 'Tambah ke Wishlist'

                                                }}"

                                            >

                                                <i

                                                    class="{{ $isWishlisted

                                                        ? 'fa-solid'

                                                        : 'fa-regular'

                                                    }} fa-heart"

                                                ></i>

                                            </button>

                                        </form>

                                    @endif

                                @else

                                    <a

                                        href="{{ route('login', [

                                            'redirect' => url()->current()

                                        ]) }}"

                                        class="ibex-product-wishlist"

                                        title="Login untuk wishlist"

                                        aria-label="Login untuk wishlist"

                                    >

                                        <i

                                            class="fa-regular fa-heart"

                                        ></i>

                                    </a>

                                @endauth

                            </div>

                            {{-- =================================================

                                 PRODUCT INFORMATION

                            ================================================== --}}

                            <div class="ibex-product-content">

                                {{-- =================================================

                                     BRAND

                                ================================================== --}}

                                <div class="ibex-product-brand">

                                    {{ $brand }}

                                </div>

                                {{-- =================================================

                                     PRODUCT NAME

                                ================================================== --}}

                                @if ($slug)

                                    <a

                                        href="{{ route(

                                            'product.detail',

                                            $slug

                                        ) }}"

                                        class="ibex-product-name"

                                    >

                                        {{ $name }}

                                    </a>

                                @else

                                    <div class="ibex-product-name">

                                        {{ $name }}

                                    </div>

                                @endif

                                {{-- =================================================

                                     NORMAL PRICE

                                ================================================== --}}

                                <div class="ibex-product-price">

                                    <small class="ibex-current-price-label">{{ $priceLabel }}</small>

                                    Rp {{ number_format($price, 0, ',', '.') }}

                                </div>

                                @if ($isBestseller)

                                    <div class="ibex-product-sold-count">

                                        <i class="fa-solid fa-chart-line" aria-hidden="true"></i>

                                        Terjual {{ number_format($totalSold, 0, ',', '.') }} pcs

                                    </div>

                                @endif

                                {{-- Info harga Premium hanya untuk akun non-Premium dan non-Agen. --}}

                                @if (!$viewerIsPremium && !$viewerIsAgent && $premiumPriceMasked !== null)

                                <div class="ibex-premium-note">

                                    <div class="ibex-premium-note-top">

                                        <span class="ibex-premium-crown">

                                            <i

                                                class="fa-solid fa-crown"

                                            ></i>

                                        </span>

                                        <strong>

                                            Lebih murah untuk Member Premium

                                        </strong>

                                    </div>

                                    <div class="ibex-premium-note-bottom">

                                        <span>

                                            Harga Premium mulai

                                        </span>

                                        <strong>

                                            Rp {{ $premiumPriceMasked }}

                                        </strong>

                                    </div>

                                </div>

                                @endif

                                {{-- =================================================

                                     PRODUCT META

                                ================================================== --}}

                                <div class="ibex-product-meta">
                                    <span>
                                        <i class="fa-solid fa-box" aria-hidden="true"></i>
                                        {{ $stock > 0 ? 'Tersedia' : 'Habis' }}
                                    </span>
                                    <span>
                                        <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
                                        Original Product
                                    </span>
                                </div>

                                {{-- =================================================

                                     PRODUCT ACTIONS

                                ================================================== --}}

                                <div class="ibex-product-actions">

                                    {{-- =================================================

                                         DETAIL

                                    ================================================== --}}

                                    @if ($slug)

                                        <a

                                            href="{{ route(

                                                'product.detail',

                                                $slug

                                            ) }}"

                                            class="ibex-detail-button"

                                        >

                                            Lihat Detail

                                        </a>

                                    @else

                                        <span

                                            class="ibex-detail-button"

                                        >

                                            Lihat Detail

                                        </span>

                                    @endif

                                    {{-- =================================================

                                         CART

                                    ================================================== --}}

                                    @auth

                                        @if ($slug && $stock > 0)

                                            <form

                                                action="{{ route(

                                                    'cart.add',

                                                    $slug

                                                ) }}"

                                                method="POST"

                                                class="ibex-cart-form"

                                            >

                                                @csrf

                                                <input

                                                    type="hidden"

                                                    name="quantity"

                                                    value="1"

                                                >

                                                <button

                                                    type="submit"

                                                    class="ibex-cart-button"

                                                    title="Tambah ke Keranjang"

                                                    aria-label="Tambah ke Keranjang"

                                                >

                                                    <i

                                                        class="fa-solid fa-cart-shopping"

                                                    ></i>

                                                </button>

                                            </form>

                                        @else

                                            <button

                                                type="button"

                                                class="

                                                    ibex-cart-button

                                                    disabled

                                                "

                                                disabled

                                                title="Stok Habis"

                                                aria-label="Stok Habis"

                                            >

                                                <i

                                                    class="fa-solid fa-cart-shopping"

                                                ></i>

                                            </button>

                                        @endif

                                    @else

                                        <a

                                            href="{{ route('login', [

                                                'redirect' => url()->current()

                                            ]) }}"

                                            class="ibex-cart-button"

                                            title="Login untuk membeli"

                                            aria-label="Login untuk membeli"

                                        >

                                            <i

                                                class="fa-solid fa-cart-shopping"

                                            ></i>

                                        </a>

                                    @endauth

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>

    </section>

    {{-- =========================================================

         PREMIUM CTA

    ========================================================== --}}

    <section class="ibex-premium-banner">

        <div class="ibex-premium-banner-inner">

            {{-- =================================================

                 ICON

            ================================================== --}}

            <div class="ibex-premium-banner-icon">

                <i class="fa-solid fa-crown"></i>

            </div>

            {{-- =================================================

                 CONTENT

            ================================================== --}}

            <div class="ibex-premium-banner-content">

                <strong>

                    Jadi Member Premium sekarang

                </strong>

                <span>

                    Dapatkan harga lebih murah, akses Cuci Gudang,

                    dan berbagai keuntungan lainnya.

                </span>

            </div>

            {{-- =================================================

                 ACTION

            ================================================== --}}

            @auth

                @if (

                    !Auth::user()->isPremium()

                    &&

                    !Auth::user()->isAgen()

                )

                    <a

                        href="{{ route('premium.upgrade') }}"

                        class="ibex-premium-banner-button"

                    >

                        Upgrade Sekarang

                        <i

                            class="fa-solid fa-arrow-right"

                        ></i>

                    </a>

                @else

                    <span class="ibex-premium-active">

                        <i

                            class="fa-solid fa-circle-check"

                        ></i>

                        {{ Auth::user()->isAgen()

                            ? 'Agen Aktif'

                            : 'Premium Aktif'

                        }}

                    </span>

                @endif

            @else

                <a

                    href="{{ route('register') }}"

                    class="ibex-premium-banner-button"

                >

                    Jadi Member Premium

                    <i

                        class="fa-solid fa-arrow-right"

                    ></i>

                </a>

            @endauth

        </div>

    </section>

</div>

{{-- =========================================================

     WISHLIST BUTTON STYLE

========================================================== --}}

<style>

    /*

    |--------------------------------------------------------------------------

    | WISHLIST FORM

    |--------------------------------------------------------------------------

    */

    .ibex-wishlist-form {

        position: absolute;

        top: 12px;

        right: 12px;

        z-index: 20;

        margin: 0;

        padding: 0;

    }

    /*

    |--------------------------------------------------------------------------

    | WISHLIST BUTTON

    |--------------------------------------------------------------------------

    */

    .ibex-wishlist-form .ibex-product-wishlist {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 42px;

        height: 42px;

        margin: 0;

        padding: 0;

        border: 0;

        border-radius: 50%;

        background: #ffffff;

        color: #111111;

        box-shadow:

            0 4px 14px rgba(0, 0, 0, 0.08);

        cursor: pointer;

        transition:

            color 0.2s ease,

            background 0.2s ease,

            transform 0.2s ease,

            box-shadow 0.2s ease;

    }

    /*

    |--------------------------------------------------------------------------

    | HOVER

    |--------------------------------------------------------------------------

    */

    .ibex-wishlist-form

    .ibex-product-wishlist:hover {

        color: #e30613;

        transform: translateY(-2px);

        box-shadow:

            0 7px 18px rgba(0, 0, 0, 0.12);

    }

    /*

    |--------------------------------------------------------------------------

    | ACTIVE / WISHLISTED

    |--------------------------------------------------------------------------

    */

    .ibex-wishlist-form

    .ibex-product-wishlist.is-wishlisted {

        color: #e30613;

    }

    /*

    |--------------------------------------------------------------------------

    | ICON

    |--------------------------------------------------------------------------

    */

    .ibex-wishlist-form

    .ibex-product-wishlist i {

        font-size: 18px;

        line-height: 1;

    }

    /*

    |--------------------------------------------------------------------------

    | MOBILE

    |--------------------------------------------------------------------------

    */

    @media (max-width: 576px) {

        .ibex-wishlist-form {

            top: 10px;

            right: 10px;

        }

        .ibex-wishlist-form

        .ibex-product-wishlist {

            width: 38px;

            height: 38px;

        }

        .ibex-wishlist-form

        .ibex-product-wishlist i {

            font-size: 16px;

        }

    }

    .ibex-product-sold-count {

        display: flex;

        align-items: center;

        gap: 5px;

        margin-top: 7px;

        color: #777777;

        font-size: 11px;

        font-weight: 500;

        line-height: 1.4;

    }

    .ibex-product-sold-count i {

        color: #e30613;

        font-size: 10px;

    }

    .ibex-product-image-placeholder {

        width: 100%;

        height: 100%;

        min-height: 220px;

        background: #f3f3f3;

    }

    /* Banner admin: ukuran mengikuti halaman tujuan dan informasi banner ditampilkan. */

    .ibex-new-admin-banners {

        width: 100%;

        display: flex;

        flex-direction: column;

        gap: 0;

        margin: 0 0 32px;

    }

    .ibex-new-admin-banner {

        position: relative;

        width: 100%;

        overflow: hidden;

        background: #f3f3f3;

    }

    .ibex-new-admin-banner > img,

    .ibex-new-admin-banner-image-link,

    .ibex-new-admin-banner-image-link img {

        display: block;

        width: 100%;

        height: 100%;

    }

    .ibex-new-admin-banner > img,

    .ibex-new-admin-banner-image-link img {

        object-fit: cover;

        object-position: center;

    }

    .ibex-new-admin-banner-content {

        position: absolute;

        z-index: 2;

        left: clamp(20px, 6vw, 90px);

        bottom: clamp(18px, 5vw, 64px);

        max-width: min(620px, 82%);

        color: #fff;

        text-shadow: 0 2px 12px rgba(0, 0, 0, .45);

        pointer-events: none;

    }

    .ibex-new-admin-banner-content h2 {

        margin: 0 0 8px;

        color: inherit;

        font-size: clamp(24px, 3.2vw, 48px);

        line-height: 1.08;

        font-weight: 800;

    }

    .ibex-new-admin-banner-content p {

        margin: 0 0 8px;

        color: inherit;

        font-size: clamp(13px, 1.2vw, 18px);

        line-height: 1.45;

    }

    .ibex-new-admin-banner-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        margin-top: 8px;

        padding: 11px 22px;

        border-radius: 999px;

        background: #e30613;

        color: #fff;

        font-size: 13px;

        font-weight: 700;

        text-decoration: none;

        text-shadow: none;

        pointer-events: auto;

    }

    a.ibex-new-admin-banner-button:hover {

        background: #b9000a;

        color: #fff;

    }

    @media (max-width: 768px) {

        .ibex-new-admin-banner-content {

            left: 16px;

            bottom: 14px;

            max-width: 88%;

        }

        .ibex-new-admin-banner-content h2 {

            font-size: clamp(18px, 5vw, 28px);

        }

        .ibex-new-admin-banner-content p {

            font-size: 12px;

        }

        .ibex-new-admin-banner-button {

            padding: 8px 16px;

            font-size: 11px;

        }

    }

    /* Banner caption berada di bawah gambar, bukan menimpa gambar. */

    .ibex-new-admin-banners {

        width: 100%;

        margin: 0 0 36px;

    }

    .ibex-new-admin-banner {

        display: flex;

        flex-direction: column;

        width: 100%;

        overflow: hidden;

        background: #fff;

        aspect-ratio: auto !important;

    }

    .ibex-new-admin-banner > img,

    .ibex-new-admin-banner-image-link,

    .ibex-new-admin-banner-image-link img {

        display: block;

        width: 100%;

        height: auto;

    }

    .ibex-new-admin-banner > img,

    .ibex-new-admin-banner-image-link img {

        height: auto;

        aspect-ratio: var(--banner-ratio, 1920 / 450);

        object-fit: cover;

        object-position: center;

    }

    .ibex-new-admin-banner-content {

        position: static;

        z-index: auto;

        width: min(100% - 40px, 1200px);

        max-width: 1200px;

        margin: 0 auto;

        padding: 24px 0 28px;

        color: #171717;

        text-align: left;

        text-shadow: none;

        pointer-events: auto;

    }

    .ibex-new-admin-banner-content h2 {

        margin: 0 0 8px;

        color: #171717;

        font-size: clamp(24px, 2.5vw, 36px);

        line-height: 1.2;

        font-weight: 800;

        letter-spacing: -0.5px;

    }

    .ibex-new-admin-banner-content p {

        margin: 0 0 8px;

        color: #666;

        font-size: 15px;

        line-height: 1.65;

    }

    .ibex-new-admin-banner-button {

        display: inline-flex;

        margin-top: 10px;

        pointer-events: auto;

    }

    @media (max-width: 768px) {

        .ibex-new-admin-banners {

            margin-bottom: 24px;

        }

        .ibex-new-admin-banner-content {

            width: calc(100% - 32px);

            padding: 18px 0 22px;

        }

        .ibex-new-admin-banner-content h2 {

            font-size: 23px;

        }

        .ibex-new-admin-banner-content p {

            font-size: 13px;

        }

    }

    /* Toolbar pengurutan New Collection */

    .ibex-new-sortbar {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 16px;

        padding: 0 0 16px;

        margin: 0 0 24px;

        border-bottom: 1px solid #e5e5e5;

    }

    .ibex-new-product-count {

        color: #555;

        font-size: 13px;

    }

    .ibex-new-sort-form {

        display: flex;

        align-items: center;

        gap: 10px;

        margin: 0;

    }

    .ibex-new-sort-form label {

        color: #555;

        font-size: 13px;

        white-space: nowrap;

    }

    .ibex-new-sort-form select {

        min-width: 155px;

        min-height: 40px;

        padding: 8px 32px 8px 12px;

        border: 1px solid #dedede;

        border-radius: 5px;

        background: #fff;

        color: #222;

        font-size: 13px;

        cursor: pointer;

    }

    @media (max-width: 576px) {

        .ibex-new-sortbar {

            align-items: flex-start;

            flex-direction: column;

            gap: 12px;

        }

        .ibex-new-sort-form {

            width: 100%;

            justify-content: space-between;

        }

        .ibex-new-sort-form select {

            flex: 1;

            min-width: 0;

        }

    }

    .ibex-new-feedback {
        width: min(100% - 32px, 1200px);
        margin: 18px auto 24px;
        padding: 14px 18px;
        border-radius: 8px;
        font-size: 14px;
        line-height: 1.6;
    }

    .ibex-new-feedback p {
        margin: 6px 0 0;
    }

    .ibex-new-feedback ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .ibex-new-feedback-error {
        border: 1px solid #f1b7bb;
        background: #fff3f3;
        color: #8f1720;
    }

    .ibex-new-feedback-success {
        border: 1px solid #a9d8b4;
        background: #f1fbf3;
        color: #17652b;
    }

</style>

@endsection
