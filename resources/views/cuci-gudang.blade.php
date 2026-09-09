@extends('layouts.app')

@section('content')

<section class="cuci-gudang-page">

    <div class="cuci-gudang-container">

        <div class="cuci-gudang-header">

            <p class="cuci-gudang-subtitle">
                IBEX RAINWEAR
            </p>

            <h1>
                CUCI GUDANG
            </h1>

            <p class="cuci-gudang-description">
                Special clearance collection khusus untuk
                member Premium dan Agen IBEX Rainwear.
            </p>

        </div>


        {{-- ==================================================
             PREMIUM ACCESS
        ================================================== --}}

        <div class="cuci-gudang-badge">
            ⭐ PREMIUM ACCESS
        </div>


        {{-- ==================================================
             PRODUCT GRID
        ================================================== --}}

        <div class="cuci-gudang-grid">

            <div class="cuci-gudang-card">

                <div class="cuci-gudang-image">
                    <img
                        src="{{ asset('images/products/produk1.jpg') }}"
                        alt="Jaket Kirpto">
                </div>

                <div class="cuci-gudang-info">

                    <p class="cuci-gudang-label">
                        CLEARANCE
                    </p>

                    <h2>
                        JAKET KIRPTO
                    </h2>

                    <p class="cuci-gudang-price">
                        SPECIAL PRICE
                    </p>

                </div>

            </div>


            <div class="cuci-gudang-card">

                <div class="cuci-gudang-image">
                    <img
                        src="{{ asset('images/products/produk2.jpg') }}"
                        alt="Explorer">
                </div>

                <div class="cuci-gudang-info">

                    <p class="cuci-gudang-label">
                        CLEARANCE
                    </p>

                    <h2>
                        EXPLORER
                    </h2>

                    <p class="cuci-gudang-price">
                        SPECIAL PRICE
                    </p>

                </div>

            </div>


            <div class="cuci-gudang-card">

                <div class="cuci-gudang-image">
                    <img
                        src="{{ asset('images/products/produk3.jpg') }}"
                        alt="Rain Poncho">
                </div>

                <div class="cuci-gudang-info">

                    <p class="cuci-gudang-label">
                        CLEARANCE
                    </p>

                    <h2>
                        RAIN PONCHO
                    </h2>

                    <p class="cuci-gudang-price">
                        SPECIAL PRICE
                    </p>

                </div>

            </div>


            <div class="cuci-gudang-card">

                <div class="cuci-gudang-image">
                    <img
                        src="{{ asset('images/products/produk4.jpg') }}"
                        alt="Rain Jacket">
                </div>

                <div class="cuci-gudang-info">

                    <p class="cuci-gudang-label">
                        CLEARANCE
                    </p>

                    <h2>
                        RAIN JACKET
                    </h2>

                    <p class="cuci-gudang-price">
                        SPECIAL PRICE
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection