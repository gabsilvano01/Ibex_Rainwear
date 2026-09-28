@extends('layouts.app')

@section('title', 'Flash Sale - IBEX Rainwear')

@push('styles')
    @vite('resources/css/flash-sale.css')
@endpush

@section('content')

<div class="ibex-flash-sale-page">

    <div class="ibex-flash-sale-container">

        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <header class="ibex-flash-sale-heading">

            <span class="ibex-flash-sale-label">
                IBEX PREMIUM
            </span>

            <h1>
                <i class="fa-solid fa-bolt"></i>
                Flash Sale
            </h1>

            <p>
                Harga spesial Premium dalam waktu terbatas.
            </p>

        </header>


        {{-- =====================================================
             FLASH SALE CONTENT
        ====================================================== --}}

        @if ($products->isEmpty())

            {{-- EMPTY STATE --}}

            <div class="ibex-flash-sale-empty">

                <div class="ibex-flash-sale-empty-icon">
                    <i class="fa-solid fa-bolt"></i>
                </div>

                <h2>
                    Flash Sale belum tersedia
                </h2>

                <p>
                    Saat ini belum ada produk yang sedang mengikuti
                    Flash Sale. Silakan cek kembali beberapa saat lagi.
                </p>

                <a
                    href="{{ route('new') }}"
                    class="ibex-flash-sale-back"
                >
                    Lihat Produk
                </a>

            </div>

        @else

            {{-- PRODUCT GRID --}}

            <div class="ibex-flash-sale-grid">

                @foreach ($products as $product)

                    <article class="ibex-flash-sale-card">

                        {{-- PRODUCT IMAGE --}}

                        <div class="ibex-flash-sale-image">

                            <span class="ibex-flash-sale-badge">

                                <i class="fa-solid fa-bolt"></i>

                                Flash Sale

                            </span>

                            <span class="ibex-flash-sale-premium">

                                <i class="fa-solid fa-star"></i>

                                Premium

                            </span>

                            <a
                                href="{{ route('product.detail', $product->slug) }}"
                            >

                                @if ($product->image)

                                    <img
                                        src="{{ asset($product->image) }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    <img
                                        src="{{ asset('images/product/jaket1.png') }}"
                                        alt="{{ $product->name }}"
                                        loading="lazy"
                                    >

                                @endif

                            </a>

                        </div>


                        {{-- PRODUCT INFORMATION --}}

                        <div class="ibex-flash-sale-info">

                            <a
                                href="{{ route('product.detail', $product->slug) }}"
                                class="ibex-flash-sale-name"
                            >
                                {{ $product->name }}
                            </a>


                            {{-- FLASH SALE PRICE --}}

                            <div class="ibex-flash-sale-price">

                                Rp
                                {{ number_format(
                                    $product->flash_sale_price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>


                            {{-- NORMAL PRICE --}}

                            <div class="ibex-flash-sale-normal">

                                Rp
                                {{ number_format(
                                    $product->price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>


                            {{-- STOCK --}}

                            <div class="ibex-flash-sale-stock">

                                <i class="fa-solid fa-box"></i>

                                <span>
                                    Stok Flash Sale:
                                </span>

                                <strong>

                                    @if ($product->flash_sale_stock !== null)

                                        {{ $product->flash_sale_stock }}

                                    @else

                                        {{ $product->stock }}

                                    @endif

                                </strong>

                                <span>
                                    pcs
                                </span>

                            </div>


                            {{-- PERIOD --}}

                            <div class="ibex-flash-sale-period">

                                <i class="fa-regular fa-clock"></i>

                                <span>
                                    Berakhir:
                                </span>

                                <strong>
                                    {{ $product->flash_sale_end
                                        ? $product->flash_sale_end->format('d M Y, H:i')
                                        : '-' }}
                                </strong>

                            </div>


                            {{-- DETAIL BUTTON --}}

                            <a
                                href="{{ route('product.detail', $product->slug) }}"
                                class="ibex-flash-sale-button"
                            >

                                <span>
                                    Lihat Produk
                                </span>

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        @endif

    </div>

</div>

@endsection