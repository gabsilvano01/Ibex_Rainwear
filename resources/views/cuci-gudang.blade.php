@extends('layouts.app')

@section('content')

<style>

    .clearance-page {

        --clearance-red: #e51b23;

        --clearance-black: #111111;

        --clearance-muted: #6b7280;

        --clearance-border: #e8e8e8;

        background: #fff;

        color: var(--clearance-black);

        padding: 54px 0 80px;

        min-height: 60vh;

    }

    .clearance-container {

        width: min(1320px, calc(100% - 48px));

        margin: 0 auto;

    }

    /* HERO */

    .clearance-hero {

        position: relative;

        display: grid;

        grid-template-columns: minmax(0, 1fr) auto;

        align-items: center;

        gap: 32px;

        min-height: 230px;

        padding: 42px 56px;

        overflow: hidden;

        background: #f6f6f6;

        border-radius: 8px;

    }

    /* Banner dari Admin Banner khusus halaman Cuci Gudang */

    .clearance-hero-banner {

        position: relative;

        isolation: isolate;

        min-height: 260px;

        background-color: #171717;

        background-image: var(--clearance-banner-image);

        background-size: cover;

        background-position: center;

        background-repeat: no-repeat;

        border-bottom: 5px solid var(--clearance-red);

    }

    .clearance-hero-banner .clearance-hero-overlay {

        position: absolute;

        inset: 0;

        z-index: 0;

        background: linear-gradient(

            90deg,

            rgba(0, 0, 0, .78) 0%,

            rgba(0, 0, 0, .56) 48%,

            rgba(0, 0, 0, .14) 100%

        );

        pointer-events: none;

    }

    .clearance-hero-banner .clearance-hero-content,

    .clearance-hero-banner .clearance-access {

        z-index: 1;

    }

    .clearance-hero-banner .clearance-eyebrow,

    .clearance-hero-banner .clearance-title,

    .clearance-hero-banner .clearance-description {

        color: #fff;

    }

    .clearance-hero::after {

        content: "";

        position: absolute;

        right: -65px;

        bottom: -130px;

        width: 300px;

        height: 300px;

        border: 1px solid rgba(229, 27, 35, .08);

        border-radius: 50%;

        pointer-events: none;

    }

    .clearance-hero-content {

        position: relative;

        z-index: 1;

    }

    .clearance-eyebrow {

        margin: 0 0 10px;

        color: #686868;

        font-size: 12px;

        font-weight: 600;

        letter-spacing: 5px;

        text-transform: uppercase;

    }

    .clearance-title {

        margin: 0;

        color: var(--clearance-black);

        font-size: clamp(32px, 4vw, 44px);

        font-weight: 800;

        line-height: 1.15;

        letter-spacing: 1px;

    }

    .clearance-description {

        max-width: 680px;

        margin: 18px 0 0;

        color: #626262;

        font-size: 15px;

        line-height: 1.8;

    }

    .clearance-access {

        position: relative;

        z-index: 1;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 9px;

        padding: 14px 22px;

        background: var(--clearance-black);

        color: #fff;

        border-radius: 4px;

        font-size: 11px;

        font-weight: 700;

        letter-spacing: 2px;

        white-space: nowrap;

    }

    .clearance-access-star {

        color: #f4c542;

        font-size: 15px;

    }

    /* SECTION HEADER */

    .clearance-section {

        margin-top: 32px;

    }

    .clearance-section-heading {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 16px;

        margin-bottom: 20px;

    }

    .clearance-section-title {

        margin: 0;

        font-size: 23px;

        font-weight: 750;

        letter-spacing: -.4px;

    }

    .clearance-count {

        margin: 0;

        color: var(--clearance-muted);

        font-size: 13px;

        white-space: nowrap;

    }

    .clearance-count strong {

        color: var(--clearance-black);

    }

    /* PRODUCT GRID */

    .clearance-grid {

        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 24px;

    }

    .clearance-card {
        min-width: 0;
        overflow: hidden;
        background: var(--ibex-card-bg, #fff);
        border: 1px solid var(--ibex-card-border, var(--clearance-border));
        border-radius: var(--ibex-card-radius, 5px);
        box-shadow: var(--ibex-card-shadow, none);
        transition:
            border-color var(--ibex-card-motion, .2s ease),
            box-shadow var(--ibex-card-motion, .2s ease),
            transform var(--ibex-card-motion, .2s ease);
    }

    .clearance-card:hover {
        border-color: #d8d8d8;
        transform: translateY(-4px);
        box-shadow: var(--ibex-card-shadow-hover, 0 10px 28px rgba(0, 0, 0, .07));
    }

    .clearance-card-image-wrap {

    position: relative;

    display: block;

    aspect-ratio: 4 / 5;

    overflow: hidden;

    background: #f5f5f5;

}

.clearance-card-image {

    display: block;

    width: 100%;

    height: 100%;

    object-fit: contain;

    object-position: center;

    padding: 12px;

    transition: transform .35s ease;

}

.clearance-card:hover .clearance-card-image {

    transform: scale(1.03);

}

    .clearance-product-tag {

        position: absolute;

        top: 12px;

        left: 12px;

        padding: 7px 10px;

        background: var(--clearance-red);

        color: #fff;

        font-size: 10px;

        font-weight: 700;

        letter-spacing: .8px;

        text-transform: uppercase;

    }

    .clearance-card-content {

        padding: 17px 16px 19px;

    }

    .clearance-product-name {

        display: -webkit-box;

        overflow: hidden;

        min-height: 44px;

        margin: 0 0 12px;

        color: #202020;

        font-size: 14px;

        font-weight: 600;

        line-height: 1.6;

        text-decoration: none;

        -webkit-box-orient: vertical;

        -webkit-line-clamp: 2;

    }

    .clearance-product-name:hover {

        color: var(--clearance-red);

    }

    .clearance-price-label {

        display: block;

        margin-bottom: 5px;

        color: var(--clearance-muted);

        font-size: 10px;

        font-weight: 600;

        letter-spacing: 1.5px;

        text-transform: uppercase;

    }

    .clearance-price {

        margin: 0;

        color: var(--clearance-red);

        font-size: 19px;

        font-weight: 800;

    }

    .clearance-stock {

        margin: 10px 0 0;

        color: var(--clearance-muted);

        font-size: 12px;

    }

    .clearance-detail-link {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 100%;

        min-height: 42px;

        margin-top: 16px;

        padding: 10px 12px;

        border: 1px solid var(--clearance-black);

        border-radius: 3px;

        color: var(--clearance-black);

        font-size: 12px;

        font-weight: 700;

        text-decoration: none;

        transition: background .2s ease, color .2s ease;

    }

    .clearance-detail-link:hover {

        background: var(--clearance-black);

        color: #fff;

    }

    /* EMPTY STATE */

    .clearance-empty {

        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        min-height: 280px;

        padding: 40px 24px;

        border: 1px solid var(--clearance-border);

        border-radius: 4px;

        text-align: center;

    }

    .clearance-empty-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 58px;

        height: 58px;

        margin-bottom: 18px;

        color: #a3a3a3;

    }

    .clearance-empty-icon svg {

        width: 48px;

        height: 48px;

        stroke: currentColor;

        stroke-width: 1.5;

        fill: none;

        stroke-linecap: round;

        stroke-linejoin: round;

    }

    .clearance-empty-title {

        margin: 0 0 9px;

        color: var(--clearance-black);

        font-size: 21px;

        font-weight: 750;

    }

    .clearance-empty-description {

        max-width: 680px;

        margin: 0;

        color: var(--clearance-muted);

        font-size: 13px;

        line-height: 1.8;

    }

    /* RESPONSIVE */

    @media (max-width: 1000px) {

        .clearance-grid {

            grid-template-columns: repeat(3, minmax(0, 1fr));

            gap: 18px;

        }

        .clearance-hero {

            padding: 36px;

        }

    }

    @media (max-width: 700px) {

        .clearance-page {

            padding: 28px 0 50px;

        }

        .clearance-container {

            width: calc(100% - 30px);

        }

        .clearance-hero {

            grid-template-columns: 1fr;

            gap: 22px;

            min-height: auto;

            padding: 30px 24px;

        }

        .clearance-eyebrow {

            font-size: 10px;

            letter-spacing: 3px;

        }

        .clearance-title {

            font-size: 32px;

        }

        .clearance-description {

            margin-top: 13px;

            font-size: 13px;

        }

        .clearance-access {

            justify-self: start;

            padding: 12px 16px;

            font-size: 10px;

        }

        .clearance-section {

            margin-top: 26px;

        }

        .clearance-section-title {

            font-size: 19px;

        }

        .clearance-grid {

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 12px;

        }

        .clearance-card-content {

            padding: 13px 11px 14px;

        }

        .clearance-product-name {

            min-height: 40px;

            font-size: 12px;

        }

        .clearance-price {

            font-size: 16px;

        }

        .clearance-detail-link {

            min-height: 38px;

            font-size: 11px;

        }

        .clearance-empty {

            min-height: 240px;

            padding: 28px 18px;

        }

        .clearance-empty-title {

            font-size: 18px;

        }

        .clearance-empty-description {

            font-size: 12px;

        }

    }

    @media (max-width: 380px) {

        .clearance-section-heading {

            align-items: flex-start;

            flex-direction: column;

            gap: 6px;

        }

        .clearance-grid {

            gap: 10px;

        }

    }

    @media (prefers-reduced-motion: reduce) {

        .clearance-card,

        .clearance-card-image,

        .clearance-detail-link {

            transition: none;

        }

    }

</style>

<main class="clearance-page">

    <div class="clearance-container">

        {{-- HERO: banner Cuci Gudang dari Admin Banner, fallback tetap tersedia --}}

        @if(isset($banner) && $banner && $banner->image)

            <section

                class="clearance-hero clearance-hero-banner"

                aria-labelledby="clearance-heading"

                style="--clearance-banner-image: url('{{ asset('storage/' . ltrim($banner->image, '/')) }}');"

            >

                <div class="clearance-hero-overlay" aria-hidden="true"></div>

                <div class="clearance-hero-content">

                    <p class="clearance-eyebrow">

                        {{ $banner->subtitle ?: 'IBEX Rainwear Â· Special Collection' }}

                    </p>

                    <h1 class="clearance-title" id="clearance-heading">

                        {{ $banner->title ?: 'CUCI GUDANG' }}

                    </h1>

                    <p class="clearance-description">

                        {{ $banner->description ?: 'Khusus Member Premium. Nikmati produk pilihan dengan harga spesial dan persediaan terbatas' }}

                    </p>

                </div>

                <div class="clearance-access">

                    <span class="clearance-access-star" aria-hidden="true">&#9733;</span>

                    <span>PREMIUM ACCESS</span>

                </div>

            </section>

        @else

            <section class="clearance-hero" aria-labelledby="clearance-heading">

                <div class="clearance-hero-content">

                    <p class="clearance-eyebrow">

                        IBEX Rainwear Â· Special Collection

                    </p>

                    <h1 class="clearance-title" id="clearance-heading">

                        CUCI GUDANG

                    </h1>

                    <p class="clearance-description">

                        Temukan produk pilihan IBEX Rainwear dengan harga

                        clearance yang ditetapkan oleh admin.

                    </p>

                </div>

                <div class="clearance-access">

                    <span class="clearance-access-star" aria-hidden="true">&#9733;</span>

                    <span>PREMIUM ACCESS</span>

                </div>

            </section>

        @endif

        {{-- PRODUK CLEARANCE --}}

        <section class="clearance-section" aria-labelledby="clearance-products-heading">

            <div class="clearance-section-heading">

                <h2 class="clearance-section-title" id="clearance-products-heading">

                    Produk Clearance

                </h2>

                <p class="clearance-count">

                    <strong>{{ $products->count() }}</strong>

                    {{ $products->count() === 1 ? 'produk tersedia' : 'produk tersedia' }}

                </p>

            </div>

            @if ($products->isNotEmpty())

                <div class="clearance-grid">

                    @foreach ($products as $product)

                        <article class="clearance-card">

                            <a

                                class="clearance-card-image-wrap"

                                href="{{ route('product.detail', [
    'product' => $product->slug,
    'purchase_type' => 'clearance'
]) }}"

                                aria-label="Lihat {{ $product->name }}"

                            >

                                @if ($product->image)

                                    <img

                                        class="clearance-card-image"

                                        src="{{ \Illuminate\Support\Str::startsWith($product->image, ['http://', 'https://']) ? $product->image : asset(\Illuminate\Support\Str::startsWith($product->image, 'storage/') ? $product->image : 'storage/' . ltrim($product->image, '/')) }}"

                                        alt="{{ $product->name }}"

                                        loading="lazy"

                                    >

                                @else

                                    <div class="clearance-empty-icon" style="width:100%;height:100%;margin:0;">

                                        <svg viewBox="0 0 48 48" aria-hidden="true">

                                            <rect x="7" y="9" width="34" height="30" rx="3"></rect>

                                            <circle cx="18" cy="19" r="3"></circle>

                                            <path d="M8 33l11-10 7 7 5-5 9 9"></path>

                                        </svg>

                                    </div>

                                @endif

                                <span class="clearance-product-tag">

                                    Clearance

                                </span>

                            </a>

                            <div class="clearance-card-content">

                                <a

                                    class="clearance-product-name"

                                    href="{{ route('product.detail', [
    'product' => $product->slug,
    'purchase_type' => 'clearance'
]) }}"

                                >

                                    {{ $product->name }}

                                </a>

                                <span class="clearance-price-label">

                                    Special Price

                                </span>

                                <p class="clearance-price">

                                    Rp{{ number_format((float) $product->clearance_price, 0, ',', '.') }}

                                </p>

                                <p class="clearance-stock">

                                    Stok promo: {{ (int) $product->clearance_stock }}

                                </p>

                                <a

                                    class="clearance-detail-link"

                                    href="{{ route('product.detail', [
    'product' => $product->slug,
    'purchase_type' => 'clearance'
]) }}"

                                >

                                    Lihat Detail

                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="clearance-empty">

                    <div class="clearance-empty-icon" aria-hidden="true">

                        <svg viewBox="0 0 48 48">

                            <path d="M10 16h28l3 25H7l3-25z"></path>

                            <path d="M16 18v-5a8 8 0 0 1 16 0v5"></path>

                        </svg>

                    </div>

                    <h3 class="clearance-empty-title">

                        Belum Ada Produk Clearance

                    </h3>

                    <p class="clearance-empty-description">

                        Produk akan muncul di halaman ini setelah admin

                        mengaktifkan Cuci Gudang dan mengisi harga serta stok promo.

                    </p>

                </div>

            @endif

        </section>

    </div>

</main>

@endsection
