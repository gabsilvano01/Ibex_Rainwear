@php

    /*
    |--------------------------------------------------------------------------
    | NEW ARRIVALS
    |--------------------------------------------------------------------------
    | Tinggal tambah produk di sini.
    |
    | image = lokasi gambar di folder public
    | name  = nama produk
    | price = harga produk
    |
    */

    $newArrivals = [

        [
            'image' => 'images/product/jaket1.png',
            'brand' => 'IBEX Rainwear',
            'name'  => 'Jaket KRIPTO',
            'price' => 'Rp 299.000',
        ],

        [
            'image' => 'images/product/jaket2.png',
            'brand' => 'IBEX Rainwear',
            'name'  => 'Jaket Rainwear Orange',
            'price' => 'Rp 349.000',
        ],

        [
            'image' => 'images/product/jaket3.png',
            'brand' => 'IBEX Rainwear',
            'name'  => 'Rain Suit Pro',
            'price' => 'Rp 399.000',
        ],

        [
            'image' => 'images/product/jaket4.png',
            'brand' => 'IBEX Rainwear',
            'name'  => 'Explorer',
            'price' => 'Rp 429.000',
        ],

        [
            'image' => 'images/product/jaket5.png',
            'brand' => 'IBEX Rainwear',
            'name'  => 'Mountair',
            'price' => 'Rp 379.000',
        ],

    ];

@endphp


<section class="new-arrivals-section">

    <!-- TITLE -->
    <h2 class="new-arrivals-title">
        NEW ARRIVALS
    </h2>


    <!-- SLIDER -->
    <div class="new-arrivals-wrapper">

        <button
            type="button"
            class="new-arrival-arrow new-arrival-arrow-left"
            onclick="scrollNewArrivals(-1)">
            ‹
        </button>


        <div
            class="new-arrivals-slider"
            id="newArrivalsSlider">

            @foreach ($newArrivals as $product)

                {{-- CEK GAMBAR ADA ATAU TIDAK --}}
                @if (
                    !empty($product['image']) &&
                    file_exists(public_path($product['image']))
                )

                    <div class="new-arrival-card">

                        <!-- LABEL NEW -->
                        <div class="new-label">
                            NEW
                        </div>


                        <!-- GAMBAR -->
                        <div class="new-arrival-image">

                            <img
                                src="{{ asset($product['image']) }}"
                                alt="{{ $product['name'] }}"
                            >

                        </div>


                        <!-- INFORMASI -->
                        <div class="new-arrival-info">

                            <div class="new-arrival-brand">
                                {{ $product['brand'] }}
                            </div>

                            <div class="new-arrival-name">
                                {{ $product['name'] }}
                            </div>

                            <div class="new-arrival-price">
                                {{ $product['price'] }}
                            </div>

                        </div>

                    </div>

                @endif

            @endforeach

        </div>


        <button
            type="button"
            class="new-arrival-arrow new-arrival-arrow-right"
            onclick="scrollNewArrivals(1)">
            ›
        </button>

    </div>

</section>


<script>

function scrollNewArrivals(direction) {

    const slider = document.getElementById('newArrivalsSlider');

    if (!slider) {
        return;
    }

    const card = slider.querySelector('.new-arrival-card');

    if (!card) {
        return;
    }

    const gap = 28;

    const scrollAmount = card.offsetWidth + gap;

    slider.scrollBy({
        left: scrollAmount * direction,
        behavior: 'smooth'
    });

}

</script>