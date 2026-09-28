@extends('layouts.app')

@section('title', 'Wishlist - IBEX Rainwear')

@push('styles')
    @vite('resources/css/wishlist.css')
@endpush

@section('content')

<div class="ibex-wishlist-page">

    <div class="ibex-wishlist-container">

        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <div class="ibex-wishlist-header">

            <div class="ibex-wishlist-heading">

                <h1>
                    Wishlist
                </h1>

                <p>
                    Produk yang kamu simpan
                </p>

            </div>


            {{-- =====================================================
                 BACK BUTTON
            ====================================================== --}}

            <button
                type="button"
                class="ibex-wishlist-back"
                onclick="ibexWishlistBack()"
            >
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali</span>
            </button>

        </div>


        {{-- =========================================================
             SUCCESS ALERT
        ========================================================== --}}

        @if (session('wishlist_added'))

            <div
                class="ibex-wishlist-alert success"
                role="alert"
            >
                {{ session('wishlist_added') }}
            </div>

        @endif


        {{-- =========================================================
             REMOVE ALERT
        ========================================================== --}}

        @if (session('wishlist_removed'))

            <div
                class="ibex-wishlist-alert removed"
                role="alert"
            >
                {{ session('wishlist_removed') }}
            </div>

        @endif


        {{-- =========================================================
             EMPTY WISHLIST
        ========================================================== --}}

        @if ($wishlists->isEmpty())

            <div class="ibex-wishlist-empty">

                <div class="ibex-wishlist-empty-icon">
                    ♡
                </div>


                <h2>
                    Wishlist kamu masih kosong
                </h2>


                <p>
                    Simpan produk yang kamu suka agar lebih mudah
                    ditemukan kembali.
                </p>


                <a
                    href="{{ route('new') }}"
                    class="ibex-wishlist-shop-button"
                >
                    Lihat Produk
                </a>

            </div>


        @else


            {{-- =====================================================
                 WISHLIST GRID
            ====================================================== --}}

            <div class="ibex-wishlist-grid">

                @foreach ($wishlists as $wishlist)

                    @php
                        $product = $wishlist->product;
                    @endphp


                    {{-- =================================================
                         CEK PRODUCT
                    ================================================== --}}

                    @if ($product)

                        <article
                            class="ibex-wishlist-card"
                        >


                            {{-- =================================================
                                 PRODUCT IMAGE
                            ================================================== --}}

                            <div class="ibex-wishlist-image">

                                <a
                                    href="{{ route(
                                        'product.detail',
                                        $product->slug
                                    ) }}"
                                    class="ibex-wishlist-image-link"
                                >

                                    @if ($product->image)

                                        <img
                                            src="{{ asset($product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            decoding="async"
                                            onerror="
                                                this.onerror=null;
                                                this.style.display='none';
                                            "
                                        >

                                    @else

                                        <div
                                            class="ibex-wishlist-no-image"
                                        >
                                            IBEX
                                        </div>

                                    @endif

                                </a>


                                {{-- =================================================
                                     REMOVE WISHLIST
                                ================================================== --}}

                                <form
                                    action="{{ route(
                                        'wishlist.destroy',
                                        $product->slug
                                    ) }}"
                                    method="POST"
                                    class="ibex-wishlist-remove-form"
                                    onsubmit="
                                        return confirm(
                                            'Hapus produk ini dari wishlist?'
                                        );
                                    "
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="ibex-wishlist-remove"
                                        title="Hapus dari wishlist"
                                        aria-label="Hapus dari wishlist"
                                    >

                                        <i
                                            class="fa-solid fa-heart"
                                        ></i>

                                    </button>

                                </form>

                            </div>


                            {{-- =================================================
                                 PRODUCT INFORMATION
                            ================================================== --}}

                            <div class="ibex-wishlist-info">


                                {{-- =================================================
                                     PRODUCT NAME
                                ================================================== --}}

                                <a
                                    href="{{ route(
                                        'product.detail',
                                        $product->slug
                                    ) }}"
                                    class="ibex-wishlist-name"
                                >
                                    {{ $product->name }}
                                </a>


                                {{-- =================================================
                                     PRODUCT PRICE
                                ================================================== --}}

                                <div class="ibex-wishlist-price">

                                    Rp
                                    {{ number_format(
                                        $product->price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </div>


                                {{-- =================================================
                                     STOCK
                                ================================================== --}}

                                <div class="ibex-wishlist-stock">

                                    @if ($product->stock > 0)

                                        <i
                                            class="fa-solid fa-circle-check"
                                        ></i>

                                        Stok tersedia

                                    @else

                                        <i
                                            class="fa-solid fa-circle-xmark"
                                        ></i>

                                        Stok habis

                                    @endif

                                </div>


                                {{-- =================================================
                                     VIEW PRODUCT
                                ================================================== --}}

                                <a
                                    href="{{ route(
                                        'product.detail',
                                        $product->slug
                                    ) }}"
                                    class="ibex-wishlist-view"
                                >
                                    Lihat Produk
                                </a>

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>

        @endif

    </div>

</div>


{{-- =========================================================
     BACK BUTTON SCRIPT
========================================================= --}}

<script>
(function () {

    window.ibexWishlistBack = function () {

        /*
        |--------------------------------------------------------------------------
        | CEK HISTORY BROWSER
        |--------------------------------------------------------------------------
        */

        if (window.history.length > 1) {

            window.history.back();

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | FALLBACK
        |--------------------------------------------------------------------------
        |
        | Jika halaman Wishlist dibuka langsung dan tidak ada history,
        | arahkan ke halaman New Collection.
        |
        */

        window.location.href = @json(route('new'));

    };

})();
</script>


{{-- =========================================================
     BACK BUTTON STYLE
========================================================= --}}

<style>

    /*
    |--------------------------------------------------------------------------
    | WISHLIST BACK BUTTON
    |--------------------------------------------------------------------------
    */

    .ibex-wishlist-back {

        display: inline-flex;

        align-items: center;
        justify-content: center;

        gap: 8px;

        min-width: 100px;
        min-height: 42px;

        padding: 10px 18px;

        border: 0;
        border-radius: 0;

        background: #222;
        color: #fff;

        font-family: inherit;
        font-size: 13px;
        font-weight: 600;

        line-height: 1;

        cursor: pointer;

        transition:
            background 0.2s ease,
            transform 0.2s ease;
    }


    /*
    |--------------------------------------------------------------------------
    | HOVER
    |--------------------------------------------------------------------------
    */

    .ibex-wishlist-back:hover {

        background: #000;

        transform: translateY(-1px);
    }


    /*
    |--------------------------------------------------------------------------
    | ICON
    |--------------------------------------------------------------------------
    */

    .ibex-wishlist-back i {

        font-size: 11px;

        line-height: 1;
    }


    /*
    |--------------------------------------------------------------------------
    | FOCUS
    |--------------------------------------------------------------------------
    */

    .ibex-wishlist-back:focus-visible {

        outline: 2px solid #111;

        outline-offset: 3px;
    }


    /*
    |--------------------------------------------------------------------------
    | WISHLIST STOCK
    |--------------------------------------------------------------------------
    */

    .ibex-wishlist-stock {

        display: flex;

        align-items: center;

        gap: 6px;

        margin-top: 8px;

        color: #666;

        font-size: 12px;

        line-height: 1.4;
    }


    .ibex-wishlist-stock i {

        font-size: 10px;
    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 576px) {

        .ibex-wishlist-header {

            align-items: flex-start;

            gap: 18px;
        }


        .ibex-wishlist-back {

            min-width: auto;

            min-height: 38px;

            padding: 9px 13px;

            font-size: 12px;
        }


        .ibex-wishlist-back i {

            font-size: 10px;
        }

    }

</style>

@endsection