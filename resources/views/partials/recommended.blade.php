@php
$recommendedProducts = [
    [
        'image' => 'images/recommended/rekomendasi1.png',
        'brand' => 'IBEX RAINWEAR',
        'name'  => 'Jaket Celana Modern',
        'price' => 'Rp350.000',
    ],
    [
        'image' => 'images/recommended/rekomendasi2.png',
        'brand' => 'IBEX RAINWEAR',
        'name'  => 'Recommended Product 2',
        'price' => 'Rp275.000',
    ],
    [
        'image' => 'images/recommended/rekomendasi3.png',
        'brand' => 'IBEX RAINWEAR',
        'name'  => 'Jaket Celana Tribal',
        'price' => 'Rp320.000',
    ],
    [
        'image' => 'images/recommended/rekomendasi4.png',
        'brand' => 'IBEX RAINWEAR',
        'name'  => 'Jaket Celana Kombinasi',
        'price' => 'Rp390.000',
    ],
    [
        'image' => 'images/recommended/rekomendasi5.png',
        'brand' => 'IBEX RAINWEAR',
        'name'  => 'Jaket Celana Ori',
        'price' => 'Rp420.000',
    ],
    
];
@endphp


{{-- ==================================================
     RECOMMENDED FOR YOU
================================================== --}}

<section class="recommended-section">

    {{-- JUDUL --}}
    <h2 class="recommended-title">
        RECOMMENDED FOR YOU
    </h2>


    {{-- SLIDER WRAPPER --}}
    <div class="slider-wrapper">

        {{-- PANAH KIRI --}}
        <button
            class="slider-arrow left"
            type="button"
            aria-label="Produk sebelumnya"
        >
            <i class="fa-solid fa-chevron-left"></i>
        </button>


        {{-- PRODUCT SLIDER --}}
        <div class="product-slider">

            @foreach ($recommendedProducts as $product)

                <div class="product-card">

                    <img
                        src="{{ asset($product['image']) }}"
                        alt="{{ $product['name'] }}"
                    >

                    <h6>
                        {{ $product['brand'] }}
                    </h6>

                    <p>
                        {{ $product['name'] }}
                    </p>

                    <span>
                        {{ $product['price'] }}
                    </span>

                </div>

            @endforeach

        </div>


        {{-- PANAH KANAN --}}
        <button
            class="slider-arrow right"
            type="button"
            aria-label="Produk berikutnya"
        >
            <i class="fa-solid fa-chevron-right"></i>
        </button>

    </div>

</section>