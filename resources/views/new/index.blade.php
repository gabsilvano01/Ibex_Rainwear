@extends('layouts.app')

@section('content')

<section class="new-page">

    {{-- HEADER --}}
    <div class="new-page-header">
        <p class="new-page-subtitle">IBEX RAINWEAR</p>
        <h1>NEW COLLECTION</h1>
        <p class="new-page-description">
            Discover our latest rainwear collection.
        </p>
    </div>


    {{-- KATALOG PRODUK --}}
    <div class="new-product-grid">

        {{-- PRODUK 1 --}}
        <a href="{{ route('product.detail', 'jaket-kirpto') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk1.jpg') }}"
                    alt="Jaket Kirpto"
                >
            </div>

            <div class="new-product-info">
                <h3>JAKET KIRPTO</h3>
                <p>Rp 299.000</p>
            </div>

        </a>


        {{-- PRODUK 2 --}}
        <a href="{{ route('product.detail', 'explorer') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk2.jpg') }}"
                    alt="Explorer"
                >
            </div>

            <div class="new-product-info">
                <h3>EXPLORER</h3>
                <p>Rp 429.000</p>
            </div>

        </a>


        {{-- PRODUK 3 --}}
        <a href="{{ route('product.detail', 'rain-poncho') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk3.jpg') }}"
                    alt="Rain Poncho"
                >
            </div>

            <div class="new-product-info">
                <h3>RAIN PONCHO</h3>
                <p>Rp 249.000</p>
            </div>

        </a>


        {{-- PRODUK 4 --}}
        <a href="{{ route('product.detail', 'rain-jacket') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk4.jpg') }}"
                    alt="Rain Jacket"
                >
            </div>

            <div class="new-product-info">
                <h3>RAIN JACKET</h3>
                <p>Rp 349.000</p>
            </div>

        </a>


        {{-- PRODUK 5 --}}
        <a href="{{ route('product.detail', 'daily-raincoat') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk5.jpg') }}"
                    alt="Daily Raincoat"
                >
            </div>

            <div class="new-product-info">
                <h3>DAILY RAINCOAT</h3>
                <p>Rp 389.000</p>
            </div>

        </a>


        {{-- PRODUK 6 --}}
        <a href="{{ route('product.detail', 'travel-raincoat') }}"
           class="new-product-card">

            <div class="new-product-image">
                <img
                    src="{{ asset('images/products/produk6.jpg') }}"
                    alt="Travel Raincoat"
                >
            </div>

            <div class="new-product-info">
                <h3>TRAVEL RAINCOAT</h3>
                <p>Rp 399.000</p>
            </div>

        </a>

    </div>

</section>

@endsection