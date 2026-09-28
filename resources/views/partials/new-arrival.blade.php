{{-- =========================================================
     IBEX RAINWEAR
     NEW ARRIVALS - HOME
     ========================================================= --}}

@php
    use App\Models\Product;

    /*
    |--------------------------------------------------------------------------
    | CONFIG NEW ARRIVALS
    |--------------------------------------------------------------------------
    | Config menjadi sumber daftar produk.
    | Database digunakan untuk mengambil data terbaru:
    | - nama
    | - harga
    | - stok
    | - gambar
    |--------------------------------------------------------------------------
    */

    $newArrivals = collect(
        config('new_arrivals', [])
    );

    /*
    |--------------------------------------------------------------------------
    | PREMIUM DISCOUNT
    |--------------------------------------------------------------------------
    */

    $premiumDiscount = 10;

    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA PRODUCT DARI DATABASE SEKALIGUS
    |--------------------------------------------------------------------------
    */

    $productSlugs = $newArrivals
        ->pluck('slug')
        ->filter()
        ->values();

    $databaseProducts = Product::query()
        ->whereIn('slug', $productSlugs)
        ->where('status', true)
        ->get()
        ->keyBy('slug');
@endphp


<section class="new-arrivals-section">

    {{-- =========================================================
         TITLE
    ========================================================== --}}

    <h2 class="new-arrivals-title">
        NEW ARRIVALS
    </h2>


    {{-- =========================================================
         SLIDER WRAPPER
    ========================================================== --}}

    <div class="new-arrivals-wrapper">


        {{-- =====================================================
             LEFT ARROW
        ====================================================== --}}

        <button
            type="button"
            class="new-arrival-arrow new-arrival-arrow-left"
            onclick="scrollIbexNewArrivals(-1)"
            aria-label="Produk sebelumnya"
        >
            <span>‹</span>
        </button>


        {{-- =====================================================
             PRODUCT SLIDER
        ====================================================== --}}

        <div
            class="new-arrivals-slider"
            id="ibexNewArrivalsSlider"
        >

            @forelse ($newArrivals as $configProduct)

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

                    $configBrand = trim(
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
                            $configProduct['image'] ?? ''
                        )
                    );

                    $configStock = (int) (
                        $configProduct['stock'] ?? 100
                    );

                    $badge = $configProduct['badge']
                        ?? null;


                    /*
                    |--------------------------------------------------------------------------
                    | DATABASE DATA
                    |--------------------------------------------------------------------------
                    */

                    $dbProduct = $databaseProducts->get($slug);


                    /*
                    |--------------------------------------------------------------------------
                    | FINAL PRODUCT DATA
                    |--------------------------------------------------------------------------
                    */

                    $name = $dbProduct?->name
                        ?: $configName;

                    $brand = $configBrand
                        ?: 'IBEX Rainwear';

                    $price = $dbProduct
                        ? (float) $dbProduct->price
                        : $configPrice;

                    $stock = $dbProduct
                        ? (int) $dbProduct->stock
                        : $configStock;


                    /*
                    |--------------------------------------------------------------------------
                    | PRODUCT IMAGE
                    |--------------------------------------------------------------------------
                    */

                    $dbImage = $dbProduct?->image
                        ? trim((string) $dbProduct->image)
                        : '';

                    $imageCandidates = array_values(
                        array_filter([
                            $dbImage,
                            $configImage,
                            'images/product/jaket1.png',
                        ])
                    );

                    $imageUrl = asset(
                        'images/product/jaket1.png'
                    );

                    foreach ($imageCandidates as $imagePath) {

                        /*
                        |--------------------------------------------------------------
                        | External URL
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
                        | Normalize path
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
                        | Remove public/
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
                        | Determine public asset path
                        |--------------------------------------------------------------
                        */

                        if (
                            str_starts_with(
                                $normalizedPath,
                                'images/'
                            )
                        ) {
                            $assetPath = $normalizedPath;
                        } else {
                            $assetPath =
                                'images/product/' .
                                $normalizedPath;
                        }


                        /*
                        |--------------------------------------------------------------
                        | Check physical file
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
                    */

                    $premiumPriceMasked = preg_replace(
                        '/(?<=\d)\d/',
                        'x',
                        $premiumPriceFormatted
                    );

                @endphp


                {{-- =====================================================
                     PRODUCT CARD
                ====================================================== --}}

                <article
                    class="home-new-product-card"
                    data-product-slug="{{ $slug }}"
                >


                    {{-- =================================================
                         IMAGE
                    ================================================== --}}

                    <div class="ibex-product-image-wrap">


                        @if ($slug)

                            <a
                                href="{{ route('product.detail', $slug) }}"
                                class="ibex-product-image-link"
                            >

                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $name }}"
                                    class="ibex-product-image"
                                    loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                    decoding="async"
                                    onerror="
                                        this.onerror=null;
                                        this.src='{{ asset('images/product/jaket1.png') }}';
                                    "
                                >

                            </a>

                        @else

                            <div class="ibex-product-image-link">

                                <img
                                    src="{{ $imageUrl }}"
                                    alt="{{ $name }}"
                                    class="ibex-product-image"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="
                                        this.onerror=null;
                                        this.src='{{ asset('images/product/jaket1.png') }}';
                                    "
                                >

                            </div>

                        @endif


                        {{-- =================================================
                             BADGE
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

                            <span class="ibex-product-badge new">
                                NEW
                            </span>

                        @endif


                        {{-- =================================================
                             WISHLIST
                        ================================================== --}}

                        @auth

                            @if ($slug)

                                <form
                                    action="{{ route('wishlist.toggle', $slug) }}"
                                    method="POST"
                                    class="ibex-wishlist-form"
                                >

                                    @csrf

                                    <button
                                        type="submit"
                                        class="ibex-product-wishlist"
                                        title="Tambah ke Wishlist"
                                        aria-label="Tambah ke Wishlist"
                                    >

                                        <i class="fa-regular fa-heart"></i>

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

                                <i class="fa-regular fa-heart"></i>

                            </a>

                        @endauth

                    </div>


                    {{-- =================================================
                         PRODUCT CONTENT
                    ================================================== --}}

                    <div class="ibex-product-content">


                        {{-- =================================================
                             BRAND
                        ================================================== --}}

                        <div class="ibex-product-brand">
                            {{ $brand }}
                        </div>


                        {{-- =================================================
                             NAME
                        ================================================== --}}

                        @if ($slug)

                            <a
                                href="{{ route('product.detail', $slug) }}"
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
                             PRICE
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
                             PREMIUM NOTE
                        ================================================== --}}

                        <div class="ibex-premium-note">

                            <div class="ibex-premium-note-top">

                                <span class="ibex-premium-crown">
                                    <i class="fa-solid fa-crown"></i>
                                </span>

                                <strong>
                                    Lebih murah untuk Member Premium
                                </strong>

                            </div>


                            <div class="ibex-premium-note-bottom">

                                Harga Premium mulai

                                <strong>
                                    Rp {{ $premiumPriceMasked }}
                                </strong>

                            </div>

                        </div>


                        {{-- =================================================
                             META
                        ================================================== --}}

                        <div class="ibex-product-meta">

                            <span>

                                <i class="fa-solid fa-truck"></i>

                                {{ $stock > 0
                                    ? 'Stok Tersedia'
                                    : 'Stok Habis'
                                }}

                            </span>


                            <span>

                                <i class="fa-regular fa-circle-check"></i>

                                Original

                            </span>

                        </div>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="ibex-product-actions">


                            {{-- =================================================
                                 DETAIL BUTTON
                            ================================================== --}}

                            @if ($slug)

                                <a
                                    href="{{ route('product.detail', $slug) }}"
                                    class="ibex-detail-button"
                                >
                                    Lihat Detail
                                </a>

                            @else

                                <span class="ibex-detail-button">
                                    Lihat Detail
                                </span>

                            @endif


                            {{-- =================================================
                                 CART BUTTON
                            ================================================== --}}

                            @auth

                                @if ($slug && $stock > 0)

                                    <form
                                        action="{{ route('cart.add', $slug) }}"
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

                                            <i class="fa-solid fa-cart-shopping"></i>

                                        </button>

                                    </form>

                                @else

                                    <button
                                        type="button"
                                        class="ibex-cart-button disabled"
                                        disabled
                                        title="Stok Habis"
                                        aria-label="Stok Habis"
                                    >

                                        <i class="fa-solid fa-cart-shopping"></i>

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

                                    <i class="fa-solid fa-cart-shopping"></i>

                                </a>

                            @endauth

                        </div>

                    </div>

                </article>

            @empty


                {{-- =====================================================
                     EMPTY STATE
                ====================================================== --}}

                <div class="ibex-new-arrival-empty">

                    <div class="ibex-new-arrival-empty-icon">

                        <i class="fa-regular fa-face-frown"></i>

                    </div>

                    <h3>
                        Produk belum tersedia
                    </h3>

                    <p>
                        Koleksi terbaru sedang dipersiapkan.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- =====================================================
             RIGHT ARROW
        ====================================================== --}}

        <button
            type="button"
            class="new-arrival-arrow new-arrival-arrow-right"
            onclick="scrollIbexNewArrivals(1)"
            aria-label="Produk berikutnya"
        >

            <span>›</span>

        </button>

    </div>

</section>


{{-- =========================================================
     NEW ARRIVALS SLIDER SCRIPT
========================================================= --}}

<script>

    function scrollIbexNewArrivals(direction) {

        const slider = document.getElementById(
            'ibexNewArrivalsSlider'
        );

        if (!slider) {
            return;
        }


        const card = slider.querySelector(
            '.home-new-product-card'
        );

        if (!card) {
            return;
        }


        const cardWidth =
            card.getBoundingClientRect().width;


        const styles =
            window.getComputedStyle(slider);


        const gap =
            parseFloat(
                styles.columnGap ||
                styles.gap ||
                24
            );


        slider.scrollBy({
            left: (cardWidth + gap) * direction,
            behavior: 'smooth'
        });

    }

</script>