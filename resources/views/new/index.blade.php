@extends('layouts.app')

@section('title', 'New Collection - IBEX Rainwear')


{{-- =========================================================
     DATA NEW COLLECTION
========================================================= --}}

@php

    use App\Models\Product;
    use App\Models\Wishlist;

    /*
    |--------------------------------------------------------------------------
    | DATA DARI CONFIG
    |--------------------------------------------------------------------------
    */

    $products = collect(
        config('new_arrivals', [])
    );

    $premiumDiscount = 10;


    /*
    |--------------------------------------------------------------------------
    | WISHLIST USER
    |--------------------------------------------------------------------------
    |
    | Ambil product_id yang sudah masuk wishlist user.
    | Digunakan untuk menentukan icon hati aktif/tidak.
    |
    */

    $wishlistProductIds = [];

    if (auth()->check()) {

        $wishlistProductIds = Wishlist::query()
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

    $databaseProducts = Product::query()
        ->whereIn('slug', $productSlugs)
        ->where('status', true)
        ->get()
        ->keyBy('slug');

@endphp


{{-- =========================================================
     NEW COLLECTION CSS
========================================================= --}}

@vite('resources/css/new-collection.css')


@section('content')

<div class="ibex-new-page">


    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <section class="ibex-new-header">

        <div class="ibex-new-header-inner">

            <span class="ibex-new-eyebrow">
                IBEX RAINWEAR
            </span>

            <h1>
                New Collection
            </h1>

            <p>
                Temukan koleksi terbaru IBEX Rainwear.
            </p>

        </div>

    </section>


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
                        Koleksi terbaru sedang dipersiapkan.
                    </p>

                </div>


            @else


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
                                (string) (
                                    $configProduct['image']
                                    ?? 'images/product/jaket1.png'
                                )
                            );

                            $configStock = (int) (
                                $configProduct['stock'] ?? 100
                            );

                            $badge = $configProduct['badge']
                                ?? null;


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

                            $price = $dbProduct
                                ? (float) $dbProduct->price
                                : $configPrice;

                            $stock = $dbProduct
                                ? (int) $dbProduct->stock
                                : $configStock;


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

                            $premiumPrice = max(
                                0,
                                $price -
                                (
                                    $price *
                                    $premiumDiscount /
                                    100
                                )
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | FORMAT PREMIUM PRICE
                            |--------------------------------------------------------------------------
                            */

                            $premiumPriceFormatted = number_format(
                                $premiumPrice,
                                0,
                                ',',
                                '.'
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | MASK PREMIUM PRICE
                            |--------------------------------------------------------------------------
                            |
                            | 30.000  → 3x.xxx
                            | 59.000  → 5x.xxx
                            | 123.000 → 1xx.xxx
                            |
                            */

                            $premiumPriceMasked = preg_replace(
                                '/(?<=\d)\d/',
                                'x',
                                $premiumPriceFormatted
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | IMAGE URL
                            |--------------------------------------------------------------------------
                            */

                            $imageCandidates = array_values(
                                array_filter([
                                    $dbProduct?->image,
                                    $configImage,
                                ])
                            );

                            $imageUrl = asset(
                                'images/product/jaket1.png'
                            );


                            foreach ($imageCandidates as $imagePath) {

                                $imagePath = trim(
                                    (string) $imagePath
                                );


                                /*
                                |--------------------------------------------------------------
                                | EXTERNAL IMAGE
                                |--------------------------------------------------------------
                                */

                                if (
                                    str_starts_with(
                                        $imagePath,
                                        'http://'
                                    )
                                    ||
                                    str_starts_with(
                                        $imagePath,
                                        'https://'
                                    )
                                ) {

                                    $imageUrl = $imagePath;

                                    break;
                                }


                                /*
                                |--------------------------------------------------------------
                                | NORMALIZE PATH
                                |--------------------------------------------------------------
                                */

                                $normalizedPath = str_replace(
                                    '\\',
                                    '/',
                                    $imagePath
                                );

                                $normalizedPath = ltrim(
                                    $normalizedPath,
                                    '/'
                                );


                                /*
                                |--------------------------------------------------------------
                                | REMOVE public/
                                |--------------------------------------------------------------
                                */

                                if (
                                    str_starts_with(
                                        $normalizedPath,
                                        'public/'
                                    )
                                ) {

                                    $normalizedPath = substr(
                                        $normalizedPath,
                                        7
                                    );
                                }


                                /*
                                |--------------------------------------------------------------
                                | IMAGES PATH
                                |--------------------------------------------------------------
                                */

                                if (
                                    str_starts_with(
                                        $normalizedPath,
                                        'images/'
                                    )
                                ) {

                                    $assetPath =
                                        $normalizedPath;

                                } else {

                                    $assetPath =
                                        'images/product/' .
                                        $normalizedPath;
                                }


                                /*
                                |--------------------------------------------------------------
                                | CHECK FILE
                                |--------------------------------------------------------------
                                */

                                if (
                                    is_file(
                                        public_path($assetPath)
                                    )
                                ) {

                                    $imageUrl = asset(
                                        $assetPath
                                    );

                                    break;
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

                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $name }}"
                                            class="ibex-product-image"
                                            loading="{{ $loop->first
                                                ? 'eager'
                                                : 'lazy'
                                            }}"
                                            decoding="async"
                                            onerror="
                                                this.onerror=null;
                                                this.src='{{ asset(
                                                    'images/product/jaket1.png'
                                                ) }}';
                                            "
                                        >

                                    </a>

                                @else

                                    <div
                                        class="ibex-product-image-link"
                                    >

                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $name }}"
                                            class="ibex-product-image"
                                            loading="lazy"
                                            decoding="async"
                                        >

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

                                    Rp
                                    {{ number_format(
                                        $price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </div>


                                {{-- =================================================
                                     PREMIUM PRICE
                                ================================================== --}}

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


                                {{-- =================================================
                                     PRODUCT META
                                ================================================== --}}

                                <div class="ibex-product-meta">

                                    <span>

                                        <i
                                            class="fa-solid fa-truck"
                                        ></i>

                                        {{ $stock > 0
                                            ? 'Stok Tersedia'
                                            : 'Stok Habis'
                                        }}

                                    </span>


                                    <span>

                                        <i
                                            class="fa-regular fa-circle-check"
                                        ></i>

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
========================================================= --}}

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

</style>

@endsection