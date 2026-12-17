@extends('layouts.app')

@section('title', 'Hasil Pencarian - IBEX Rainwear')

@push('styles')
<style>
    .ibex-search-page {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
        padding: 55px 24px 80px;
        font-family: 'Montserrat', sans-serif;
        color: #171717;
        box-sizing: border-box;
    }

    .ibex-search-page * {
        box-sizing: border-box;
    }

    /* Heading */
    .ibex-search-heading {
        margin-bottom: 35px;
    }

    .ibex-search-heading h1 {
        margin: 0 0 10px;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.3;
    }

    .ibex-search-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
        line-height: 1.6;
    }

    .ibex-search-heading strong {
        color: #d71920;
        font-weight: 700;
    }

    /* Product Grid */
    .ibex-search-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 30px 18px;
    }

    .ibex-search-card {
        display: block;
        min-width: 0;
        color: inherit;
        text-decoration: none;
        transition: transform .2s ease;
    }

    .ibex-search-card:hover {
        transform: translateY(-4px);
    }

    /* Product Image */
    .ibex-search-image {
        width: 100%;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        background: #f4f4f4;
        border-radius: 5px;
    }

    .ibex-search-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .3s ease;
    }

    .ibex-search-card:hover .ibex-search-image img {
        transform: scale(1.04);
    }

    /* Product Information */
    .ibex-search-info {
        padding-top: 13px;
    }

    .ibex-search-name {
        display: -webkit-box;
        overflow: hidden;
        margin: 0 0 8px;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
    }

    .ibex-search-price {
        color: #d71920;
        font-size: 14px;
        font-weight: 800;
    }

    /* Empty State */
    .ibex-search-empty {
        padding: 80px 20px;
        text-align: center;
        background: #f8f8f8;
        border-radius: 8px;
    }

    .ibex-search-empty i {
        display: block;
        margin-bottom: 18px;
        color: #aaa;
        font-size: 45px;
    }

    .ibex-search-empty h2 {
        margin: 0 0 10px;
        font-size: 20px;
        font-weight: 800;
    }

    .ibex-search-empty p {
        margin: 0;
        color: #777;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Pagination */
    .ibex-search-pagination {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .ibex-search-pagination nav {
        width: 100%;
    }

    /* Tablet */
    @media (max-width: 900px) {
        .ibex-search-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* Mobile */
    @media (max-width: 600px) {
        .ibex-search-page {
            padding: 35px 15px 55px;
        }

        .ibex-search-heading {
            margin-bottom: 25px;
        }

        .ibex-search-heading h1 {
            font-size: 22px;
        }

        .ibex-search-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px 12px;
        }

        .ibex-search-name {
            font-size: 11px;
        }

        .ibex-search-price {
            font-size: 12px;
        }

        .ibex-search-empty {
            padding: 55px 15px;
        }

        .ibex-search-empty h2 {
            font-size: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="ibex-search-page">

    {{-- Search Heading --}}
    <div class="ibex-search-heading">
        <h1>Hasil Pencarian</h1>

        @if($keyword !== '')
            <p>
                Hasil pencarian untuk:
                <strong>{{ $keyword }}</strong>
                — {{ $products->total() }} produk ditemukan
            </p>
        @else
            <p>Masukkan nama produk atau SKU pada kolom pencarian.</p>
        @endif
    </div>

    {{-- Product Results --}}
    @if($products->count() > 0)

        <div class="ibex-search-grid">

            @foreach($products as $product)

                @php
                    $image = trim((string) ($product->image ?? ''));

                    if ($image === '') {
                        $imageUrl = asset('images/product/jaket1.png');
                    } elseif (
                        str_starts_with($image, 'http://') ||
                        str_starts_with($image, 'https://')
                    ) {
                        $imageUrl = $image;
                    } elseif (str_starts_with($image, 'images/')) {
                        $imageUrl = asset($image);
                    } else {
                        $imageUrl = asset('storage/' . ltrim($image, '/'));
                    }

                    $finalPrice = $product->getFinalPrice(auth()->user());
                @endphp

                <a
                    href="{{ route('product.detail', $product->slug) }}"
                    class="ibex-search-card"
                >
                    <div class="ibex-search-image">
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >
                    </div>

                    <div class="ibex-search-info">
                        <h3 class="ibex-search-name">
                            {{ $product->name }}
                        </h3>

                        <div class="ibex-search-price">
                            Rp{{ number_format($finalPrice, 0, ',', '.') }}
                        </div>
                    </div>
                </a>

            @endforeach

        </div>

        {{-- Pagination --}}
        <div class="ibex-search-pagination">
            {{ $products->appends(request()->query())->links() }}
        </div>

    @elseif($keyword !== '')

        {{-- No Results --}}
        <div class="ibex-search-empty">
            <i class="fa-solid fa-magnifying-glass"></i>

            <h2>Produk Tidak Ditemukan</h2>

            <p>
                Maaf, produk dengan kata kunci
                "{{ $keyword }}"
                belum tersedia.
            </p>
        </div>

    @endif

</div>

@endsection
