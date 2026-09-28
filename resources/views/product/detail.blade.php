@extends('layouts.app')

@section('content')

{{-- =========================================================
     PRODUCT DETAIL CSS
     File berada di resources/css/product-detail.css
========================================================= --}}

@vite('resources/css/product-detail.css')


@php

    /*
    |--------------------------------------------------------------------------
    | PRODUCT IMAGE
    |--------------------------------------------------------------------------
    */

    $productImage = $product->image
        ?: 'images/product/jaket1.png';

    $productImageUrl = asset($productImage);


    /*
    |--------------------------------------------------------------------------
    | PRODUCT STOCK
    |--------------------------------------------------------------------------
    */

    $stock = max(
        0,
        (int) ($product->stock ?? 0)
    );


    /*
    |--------------------------------------------------------------------------
    | PRODUCT COLORS
    |--------------------------------------------------------------------------
    */

    $colors = collect(
        explode(
            ',',
            (string) ($product->color ?? '')
        )
    )
    ->map(function ($color) {
        return trim($color);
    })
    ->filter()
    ->values();


    /*
    |--------------------------------------------------------------------------
    | PRODUCT PRICE
    |--------------------------------------------------------------------------
    */

    $productPrice = (float) (
        $product->price ?? 0
    );

@endphp


<div class="product-detail-page">

    {{-- =========================================================
         BACK TO PRODUCT LIST
    ========================================================== --}}

    <div class="product-back-wrapper">

        <a
            href="{{ route('new') }}"
            class="product-back-button"
        >
            <span class="product-back-arrow">←</span>
            <span>Kembali ke Produk</span>
        </a>

    </div>


    {{-- =========================================================
         MAIN PRODUCT
    ========================================================== --}}

    <div class="product-detail">


        {{-- =====================================================
             LEFT SIDE : PRODUCT IMAGE
        ====================================================== --}}

        <div class="product-gallery">


            {{-- THUMBNAIL --}}

            <div class="product-thumbnails">

                <div
                    class="product-thumb active"
                    onclick="changeImage(
                        @js($productImageUrl),
                        this
                    )"
                >

                    <img
                        src="{{ $productImageUrl }}"
                        alt="{{ $product->name }}"
                        onerror="
                            this.onerror=null;
                            this.src='{{ asset('images/product/jaket1.png') }}';
                        "
                    >

                </div>

            </div>


            {{-- MAIN IMAGE --}}

            <div class="product-main-image">

                <img
                    id="mainProductImage"
                    src="{{ $productImageUrl }}"
                    alt="{{ $product->name }}"
                    onerror="
                        this.onerror=null;
                        this.src='{{ asset('images/product/jaket1.png') }}';
                    "
                >

            </div>

        </div>


        {{-- =====================================================
             RIGHT SIDE : PRODUCT INFORMATION
        ====================================================== --}}

        <div class="product-info">


            {{-- PRODUCT NAME --}}

            <h1 class="product-title">
                {{ $product->name }}
            </h1>


            {{-- RATING --}}

            <div class="product-rating">

                <strong>
                    5.0
                </strong>

                <span class="stars">
                    ★★★★★
                </span>

                <span>
                    0 Penilaian
                </span>

            </div>


            {{-- PRICE --}}

            <div class="product-price">

                <h2>
                    Rp{{ number_format(
                        $productPrice,
                        0,
                        ',',
                        '.'
                    ) }}
                </h2>

            </div>


            {{-- =================================================
                 SHIPPING
            ================================================== --}}

            <div class="product-row">

                <div class="product-label">
                    Pengiriman
                </div>

                <div class="product-value">

                    🚚 Garansi pengiriman aman

                    <br>

                    <small>
                        Estimasi pengiriman 2 - 5 hari
                    </small>

                </div>

            </div>


            {{-- =================================================
                 GUARANTEE
            ================================================== --}}

            <div class="product-row">

                <div class="product-label">
                    Jaminan
                </div>

                <div class="product-value">

                    🛡️ Perlindungan Produk

                </div>

            </div>


            {{-- =================================================
                 COLOR
            ================================================== --}}

            <div class="product-option">

                <span class="option-title">
                    WARNA
                </span>


                <div class="color-buttons">

                    @forelse(
                        $colors
                        as $index => $color
                    )

                        <button
                            type="button"
                            class="
                                color-button
                                {{ $index === 0 ? 'active' : '' }}
                            "
                            onclick="selectColor(this)"
                        >
                            {{ $color }}
                        </button>

                    @empty

                        <span class="no-color">
                            Tidak tersedia
                        </span>

                    @endforelse

                </div>

            </div>


            {{-- =================================================
                 STOCK
            ================================================== --}}

            <div class="product-row">

                <div class="product-label">
                    Stok
                </div>

                <div class="product-value">

                    @if($stock > 0)

                        {{ number_format(
                            $stock,
                            0,
                            ',',
                            '.'
                        ) }}

                        tersedia

                    @else

                        <span class="stock-empty">
                            Stok habis
                        </span>

                    @endif

                </div>

            </div>


            {{-- =================================================
                 QUANTITY
            ================================================== --}}

            <div class="quantity-area">

                <div class="quantity-title">
                    Kuantitas
                </div>


                <div class="quantity-box">


                    {{-- MINUS --}}

                    <button
                        type="button"
                        onclick="decreaseQuantity()"
                        aria-label="Kurangi jumlah"
                        {{ $stock <= 0 ? 'disabled' : '' }}
                    >
                        −
                    </button>


                    {{-- QUANTITY INPUT --}}

                    <input
                        type="number"
                        id="quantity"

                        value="{{ $stock > 0 ? 1 : 0 }}"

                        min="{{ $stock > 0 ? 1 : 0 }}"

                        max="{{ $stock }}"

                        readonly
                    >


                    {{-- PLUS --}}

                    <button
                        type="button"
                        onclick="increaseQuantity()"
                        aria-label="Tambah jumlah"
                        {{ $stock <= 0 ? 'disabled' : '' }}
                    >
                        +
                    </button>

                </div>

            </div>


            {{-- =================================================
                 PRODUCT BUTTONS
            ================================================== --}}

            <div class="product-actions">


                {{-- =================================================
                     ADD TO CART
                ================================================== --}}

                @auth

                    <form
                        action="{{ route(
                            'cart.add',
                            $product->slug
                        ) }}"
                        method="POST"
                        id="cartForm"
                    >

                        @csrf


                        {{-- QUANTITY YANG DIKIRIM KE CART --}}

                        <input
                            type="hidden"
                            name="quantity"
                            id="cartQuantity"
                            value="{{ $stock > 0 ? 1 : 0 }}"
                        >


                        <button
                            type="submit"
                            class="btn-cart"
                            {{ $stock <= 0 ? 'disabled' : '' }}
                        >

                            🛒 Masukkan Keranjang

                        </button>

                    </form>

                @else

                    {{-- BELUM LOGIN --}}

                    <a
                        href="{{ route('login') }}"
                        class="btn-cart btn-login-cart"
                    >

                        🛒 Masuk untuk Keranjang

                    </a>

                @endauth


                {{-- =================================================
                     BUY NOW
                ================================================== --}}

                @if($stock > 0)

                    <button
                        type="button"
                        class="btn-buy"
                        onclick="buyNow()"
                    >

                        Beli Sekarang

                    </button>

                @else

                    <button
                        type="button"
                        class="btn-buy"
                        disabled
                    >

                        Stok Habis

                    </button>

                @endif

            </div>


            {{-- =================================================
                 GUARANTEE
            ================================================== --}}

            <div class="product-guarantee">

                <span>
                    ✓ Produk Original
                </span>

                <span>
                    ✓ Pengiriman Aman
                </span>

                <span>
                    ✓ Customer Support
                </span>

            </div>

        </div>

    </div>


    {{-- =========================================================
         PRODUCT DESCRIPTION
    ========================================================== --}}

    <div class="product-description">

        <h2>
            DESKRIPSI PRODUK
        </h2>


        <p>
            {{ $product->description
                ?: 'Belum ada deskripsi produk.'
            }}
        </p>

    </div>

</div>


{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>


/*
|--------------------------------------------------------------------------
| CHANGE PRODUCT IMAGE
|--------------------------------------------------------------------------
*/

function changeImage(image, element)
{

    const mainImage =
        document.getElementById(
            'mainProductImage'
        );


    if (mainImage)
    {
        mainImage.src = image;
    }


    document
        .querySelectorAll('.product-thumb')
        .forEach(function(item)
        {
            item.classList.remove('active');
        });


    if (element)
    {
        element.classList.add('active');
    }

}


/*
|--------------------------------------------------------------------------
| SELECT COLOR
|--------------------------------------------------------------------------
*/

function selectColor(button)
{

    document
        .querySelectorAll('.color-button')
        .forEach(function(item)
        {
            item.classList.remove('active');
        });


    button.classList.add('active');

}


/*
|--------------------------------------------------------------------------
| INCREASE QUANTITY
|--------------------------------------------------------------------------
*/

function increaseQuantity()
{

    const input =
        document.getElementById(
            'quantity'
        );


    const cartQuantity =
        document.getElementById(
            'cartQuantity'
        );


    if (!input)
    {
        return;
    }


    const maxStock =
        parseInt(
            input.getAttribute('max')
        ) || 0;


    const currentValue =
        parseInt(
            input.value
        ) || 0;


    if (currentValue < maxStock)
    {

        const newValue =
            currentValue + 1;


        input.value =
            newValue;


        if (cartQuantity)
        {
            cartQuantity.value =
                newValue;
        }

    }

}


/*
|--------------------------------------------------------------------------
| DECREASE QUANTITY
|--------------------------------------------------------------------------
*/

function decreaseQuantity()
{

    const input =
        document.getElementById(
            'quantity'
        );


    const cartQuantity =
        document.getElementById(
            'cartQuantity'
        );


    if (!input)
    {
        return;
    }


    const minQuantity =
        parseInt(
            input.getAttribute('min')
        ) || 1;


    const currentValue =
        parseInt(
            input.value
        ) || minQuantity;


    if (currentValue > minQuantity)
    {

        const newValue =
            currentValue - 1;


        input.value =
            newValue;


        if (cartQuantity)
        {
            cartQuantity.value =
                newValue;
        }

    }

}


/*
|--------------------------------------------------------------------------
| BUY NOW
|--------------------------------------------------------------------------
*/

function buyNow()
{

    const input =
        document.getElementById(
            'quantity'
        );


    if (!input)
    {
        return;
    }


    const quantity =
        parseInt(
            input.value
        ) || 0;


    if (quantity < 1)
    {

        alert(
            'Produk sedang tidak tersedia.'
        );

        return;

    }


    const checkoutUrl =
        @json(
            route(
                'checkout',
                [
                    'product' =>
                        $product->slug
                ]
            )
        );


    window.location.href =
        checkoutUrl +
        '?quantity=' +
        quantity;

}


/*
|--------------------------------------------------------------------------
| SYNC QUANTITY
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'DOMContentLoaded',
    function()
    {

        const quantityInput =
            document.getElementById(
                'quantity'
            );


        const cartQuantity =
            document.getElementById(
                'cartQuantity'
            );


        if (
            quantityInput &&
            cartQuantity
        )
        {

            cartQuantity.value =
                quantityInput.value;

        }

    }
);

</script>

@endsection