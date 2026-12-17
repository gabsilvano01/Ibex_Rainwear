@extends('admin.layouts.app')

@section('title', 'Detail Produk')

@section('content')

<style>

    /* =========================================================
       PRODUCT DETAIL
    ========================================================= */

    .product-detail-page {
        color: #111;
        max-width: 1200px;
        margin: 0 auto;
    }


    /* =========================================================
       CARD
    ========================================================= */

    .detail-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }


    .detail-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }


    .detail-body {
        padding: 22px;
    }


    .section-title {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }


    .section-subtitle {
        color: #999;
        font-size: 11px;
        margin-top: 3px;
    }


    /* =========================================================
       HEADER
    ========================================================= */

    .detail-page-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }


    .detail-page-subtitle {
        color: #999;
        font-size: 12px;
        margin-top: 4px;
    }


    /* =========================================================
       PRODUCT IMAGE
    ========================================================= */

    .product-main-image {
        width: 100%;
        max-width: 360px;
        height: 360px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid #eee;
        background: #f8f8f8;
    }


    .image-placeholder {
        width: 100%;
        max-width: 360px;
        height: 360px;
        border-radius: 12px;
        border: 1px solid #eee;
        background: #f8f8f8;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #bbb;
    }


    /* =========================================================
       PRODUCT INFO
    ========================================================= */

    .product-name {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 4px;
    }


    .product-sku {
        color: #999;
        font-size: 12px;
        font-family: monospace;
    }


    .category-text {
        color: #777;
        font-size: 13px;
        margin-top: 12px;
    }


    /* =========================================================
       PRICE
    ========================================================= */

    .main-price {
        margin-top: 20px;
    }


    .normal-price {
        color: #999;
        font-size: 15px;
        text-decoration: line-through;
    }


    .current-price {
        font-size: 25px;
        font-weight: 700;
        color: #b00000;
    }


    .discount-badge {
        display: inline-block;
        margin-left: 6px;
        padding: 4px 7px;
        border-radius: 5px;
        background: #b00000;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
    }


    /* =========================================================
       BADGES
    ========================================================= */

    .badge-ibex {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
    }


    .badge-active {
        background: #b00000;
        color: #fff;
    }


    .badge-inactive {
        background: #eee;
        color: #777;
    }


    .badge-dark {
        background: #111;
        color: #fff;
    }


    /* =========================================================
       PRICE BOX
    ========================================================= */

    .price-box {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 16px;
        height: 100%;
    }


    .price-box-title {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }


    .price-normal {
        color: #999;
        font-size: 13px;
        text-decoration: line-through;
        margin-bottom: 3px;
    }


    .price-value {
        font-size: 18px;
        font-weight: 700;
        color: #b00000;
    }


    .price-value.normal {
        color: #111;
    }


    .price-discount {
        display: inline-block;
        margin-left: 4px;
        padding: 3px 5px;
        border-radius: 4px;
        background: #b00000;
        color: #fff;
        font-size: 9px;
        font-weight: 700;
    }


    .price-limit {
        color: #999;
        font-size: 11px;
        margin-top: 6px;
    }


    /* =========================================================
       PROMO
    ========================================================= */

    .promo-box {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 18px;
        height: 100%;
    }


    .promo-box.flash {
        border-left: 4px solid #111;
    }


    .promo-box.clearance {
        border-left: 4px solid #b00000;
    }


    .promo-label {
        display: inline-block;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 10px;
    }


    .promo-label.flash {
        background: #111;
        color: #fff;
    }


    .promo-label.clearance {
        background: #b00000;
        color: #fff;
    }


    .promo-price {
        font-size: 20px;
        font-weight: 700;
        color: #b00000;
    }


    .promo-meta {
        color: #777;
        font-size: 12px;
        margin-top: 8px;
    }


    /* =========================================================
       INFO
    ========================================================= */

    .info-label {
        color: #999;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .05em;
        font-weight: 700;
        margin-bottom: 4px;
    }


    .description-box {
        color: #555;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-line;
    }


    .meta-table {
        width: 100%;
    }


    .meta-table tr {
        border-bottom: 1px solid #f0f0f0;
    }


    .meta-table tr:last-child {
        border-bottom: none;
    }


    .meta-table td {
        padding: 10px 0;
        font-size: 13px;
    }


    .meta-table td:first-child {
        color: #999;
        width: 42%;
    }


    .meta-table td:last-child {
        color: #333;
        font-weight: 600;
    }


    /* =========================================================
       BUTTON
    ========================================================= */

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }


    .btn-ibex:hover {
        background: #8f0000;
        color: #fff;
    }


    .btn-light-ibex {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }


    .btn-light-ibex:hover {
        background: #f7f7f7;
        color: #333;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 768px) {

        .product-detail-page {
            max-width: 100%;
        }

        .detail-body {
            padding: 16px;
        }

        .detail-header {
            padding: 16px;
        }

        .product-name {
            font-size: 20px;
        }

        .product-main-image,
        .image-placeholder {
            height: 280px;
        }

    }

</style>


<div class="product-detail-page">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="detail-page-title">
                Detail Produk
            </h4>

            <p class="detail-page-subtitle">
                Informasi lengkap produk IBEX Rainwear
            </p>

        </div>


        <div class="d-flex gap-2">

            <a
                href="{{ route('admin.products.index') }}"
                class="btn btn-light-ibex"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Kembali

            </a>


            <a
                href="{{ route('admin.products.edit', $product->id) }}"
                class="btn btn-ibex"
            >

                <i class="bi bi-pencil me-1"></i>

                Edit

            </a>

        </div>

    </div>



    {{-- =========================================================
         PRODUCT OVERVIEW
    ========================================================== --}}

    <div class="detail-card">

        <div class="detail-body">

            <div class="row g-4 align-items-center">


                {{-- IMAGE --}}

                <div class="col-md-4 text-center">

                    @if($product->image)

                        <img
                            src="{{ asset('storage/'.$product->image) }}"
                            alt="{{ $product->name }}"
                            class="product-main-image"
                        >

                    @else

                        <div class="image-placeholder">

                            <i class="bi bi-image fs-1"></i>

                        </div>

                    @endif

                </div>



                {{-- INFORMATION --}}

                <div class="col-md-8">

                    <div class="product-name">
                        {{ $product->name }}
                    </div>


                    <div class="product-sku">
                        SKU: {{ $product->sku ?? '-' }}
                    </div>


                    <div class="category-text">

                        <i class="bi bi-tag me-1"></i>

                        {{ $product->category->name ?? 'Tanpa kategori' }}

                    </div>



                    {{-- MAIN PRICE --}}

                    <div class="main-price">

                        @php

                            $normalPrice = (float) $product->price;

                            $generalPrice = $product->discount_price
                                ? (float) $product->discount_price
                                : $normalPrice;

                            $generalDiscount = $normalPrice > 0
                                ? round((($normalPrice - $generalPrice) / $normalPrice) * 100)
                                : 0;

                        @endphp


                        @if($generalPrice < $normalPrice)

                            <div class="normal-price">

                                Rp {{ number_format($normalPrice, 0, ',', '.') }}

                            </div>


                            <div>

                                <span class="current-price">

                                    Rp {{ number_format($generalPrice, 0, ',', '.') }}

                                </span>


                                @if($generalDiscount > 0)

                                    <span class="discount-badge">

                                        -{{ $generalDiscount }}%

                                    </span>

                                @endif

                            </div>

                        @else

                            <div class="current-price">

                                Rp {{ number_format($normalPrice, 0, ',', '.') }}

                            </div>

                        @endif

                    </div>



                    {{-- STATUS --}}

                    <div class="mt-3">

                        @if($product->status)

                            <span class="badge-ibex badge-active">
                                Aktif
                            </span>

                        @else

                            <span class="badge-ibex badge-inactive">
                                Nonaktif
                            </span>

                        @endif


                        @if($product->featured)

                            <span class="badge-ibex badge-dark ms-1">
                                Featured
                            </span>

                        @endif


                        @if($product->isFlashSaleAvailable())

                            <span class="badge-ibex badge-dark ms-1">
                                Flash Sale
                            </span>

                        @elseif($product->isClearanceAvailable())

                            <span class="badge-ibex badge-active ms-1">
                                Cuci Gudang
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         PRICE
    ========================================================== --}}

    <div class="detail-card">

        <div class="detail-header">

            <h5 class="section-title">
                Harga Produk
            </h5>

            <p class="section-subtitle">
                Harga berdasarkan tipe pelanggan.
            </p>

        </div>


        <div class="detail-body">

            @php

                $normalPrice = (float) $product->price;

                $agentPrice = (float) ($product->agent_price ?? 0);
                $premiumPrice = (float) ($product->premium_price ?? 0);
                $discountPrice = (float) ($product->discount_price ?? 0);

                $agentStockRecord = $product->agentStocks->first();
                $agentStockBags = max(0, (int) ($agentStockRecord?->stock_bags ?? 0));
                $agentPcsPerBag = max(1, (int) ($agentStockRecord?->pcs_per_bag ?? 1));
                $agentStockPcs = $agentStockBags * $agentPcsPerBag;

            @endphp


            <div class="row g-3">


                {{-- NORMAL --}}

                <div class="col-md-3">

                    <div class="price-box">

                        <div class="price-box-title">
                            Harga Normal
                        </div>


                        <div class="price-value normal">

                            Rp {{ number_format($normalPrice, 0, ',', '.') }}

                        </div>


                    </div>

                </div>



                {{-- GENERAL --}}

                <div class="col-md-3">

                    <div class="price-box">

                        <div class="price-box-title">
                            Harga Diskon Umum
                        </div>


                        @if($discountPrice > 0 && $normalPrice > 0 && $discountPrice < $normalPrice)

                            @php

                                $discountPercent = round(
                                    (($normalPrice - $discountPrice) / $normalPrice) * 100
                                );

                            @endphp


                            <div class="price-normal">

                                Rp {{ number_format($normalPrice, 0, ',', '.') }}

                            </div>


                            <div>

                                <span class="price-value">

                                    Rp {{ number_format($discountPrice, 0, ',', '.') }}

                                </span>


                                @if($discountPercent > 0)

                                    <span class="price-discount">

                                        -{{ $discountPercent }}%

                                    </span>

                                @endif

                            </div>

                        @else

                            <div class="text-muted" style="font-size:13px;">

                                Tidak ada diskon

                            </div>

                        @endif

                    </div>

                </div>



                {{-- PREMIUM --}}

                <div class="col-md-3">

                    <div class="price-box">

                        <div class="price-box-title">
                            Harga Premium
                        </div>


                        @if($premiumPrice > 0)

                            @if($premiumPrice < $normalPrice && $normalPrice > 0)

                                @php

                                    $premiumDiscount = round(
                                        (($normalPrice - $premiumPrice) / $normalPrice) * 100
                                    );

                                @endphp


                                <div class="price-normal">

                                    Rp {{ number_format($normalPrice, 0, ',', '.') }}

                                </div>

                            @else

                                @php
                                    $premiumDiscount = 0;
                                @endphp

                            @endif


                            <div>

                                <span class="price-value">

                                    Rp {{ number_format($premiumPrice, 0, ',', '.') }}

                                </span>


                                @if($premiumDiscount > 0)

                                    <span class="price-discount">

                                        -{{ $premiumDiscount }}%

                                    </span>

                                @endif

                            </div>


                            @if($product->premium_max_qty)

                                <div class="price-limit">

                                    Maksimal
                                    {{ $product->premium_max_qty }}
                                    pcs / transaksi

                                </div>

                            @else

                                <div class="price-limit">

                                    Tidak ada batas khusus

                                </div>

                            @endif

                        @else

                            <div class="text-muted" style="font-size:13px;">

                                Tidak diatur

                            </div>

                        @endif

                    </div>

                </div>



                {{-- AGENT --}}

                <div class="col-md-3">

                    <div class="price-box">

                        <div class="price-box-title">
                            Harga Agen (per PCS)
                        </div>


                        @if($agentPrice > 0)

                            @if($agentPrice < $normalPrice && $normalPrice > 0)

                                @php

                                    $agentDiscount = round(
                                        (($normalPrice - $agentPrice) / $normalPrice) * 100
                                    );

                                @endphp


                                <div class="price-normal">

                                    Rp {{ number_format($normalPrice, 0, ',', '.') }}

                                </div>

                            @else

                                @php
                                    $agentDiscount = 0;
                                @endphp

                            @endif


                            <div>

                                <span class="price-value">

                                    Rp {{ number_format($agentPrice, 0, ',', '.') }}

                                </span>


                                @if($agentDiscount > 0)

                                    <span class="price-discount">

                                        -{{ $agentDiscount }}%

                                    </span>

                                @endif

                            </div>


                            <div class="price-limit">
                                Isi per karung: {{ number_format($agentPcsPerBag, 0, ',', '.') }} pcs
                            </div>

                            <div class="price-limit">
                                Harga per karung:
                                Rp {{ number_format($agentPrice * $agentPcsPerBag, 0, ',', '.') }}
                            </div>

                            @if($product->agent_max_qty)

                                <div class="price-limit">

                                    Maksimal
                                    {{ $product->agent_max_qty }}
                                    karung / transaksi

                                </div>

                            @else

                                <div class="price-limit">

                                    Tidak ada batas khusus

                                </div>

                            @endif

                        @else

                            <div class="text-muted" style="font-size:13px;">

                                Tidak diatur

                            </div>

                        @endif

                    </div>

                </div>


            </div>

        </div>

    </div>



    {{-- =========================================================
         PROMO
    ========================================================== --}}

    <div class="detail-card">

        <div class="detail-header">

            <h5 class="section-title">
                Promo
            </h5>

            <p class="section-subtitle">
                Informasi promo khusus pengguna Premium.
            </p>

        </div>


        <div class="detail-body">

            <div class="row g-3">


                {{-- CUCI GUDANG --}}

                <div class="col-md-6">

                    <div class="promo-box clearance">

                        <span class="promo-label clearance">
                            CUCI GUDANG
                        </span>


                        @if($product->clearance_active)

                            <div class="promo-price">

                                @if($product->clearance_price)

                                    Rp {{ number_format($product->clearance_price, 0, ',', '.') }}

                                @else

                                    -

                                @endif

                            </div>


                            <div class="promo-meta">
                                Status:
                                <strong>{{ $product->isClearanceAvailable() ? 'Tersedia' : 'Tidak tersedia (harga/stok habis)' }}</strong>
                            </div>


                            <div class="promo-meta">

                                Stok Promo:

                                <strong>

                                    {{ number_format((int) ($product->clearance_stock ?? 0), 0, ',', '.') }} pcs

                                </strong>

                            </div>


                            <div class="promo-meta">

                                Berlaku untuk:

                                <strong>
                                    Premium
                                </strong>

                            </div>

                        @else

                            <div class="text-muted" style="font-size:13px;">

                                Promo Cuci Gudang tidak aktif.

                            </div>

                        @endif

                    </div>

                </div>



                {{-- FLASH SALE --}}

                <div class="col-md-6">

                    <div class="promo-box flash">

                        <span class="promo-label flash">
                            FLASH SALE
                        </span>


                        @if($product->flash_sale_active)

                            <div class="promo-price">

                                @if($product->flash_sale_price)

                                    Rp {{ number_format($product->flash_sale_price, 0, ',', '.') }}

                                @else

                                    -

                                @endif

                            </div>


                            <div class="promo-meta">

                                Status:

                                @if($product->isFlashSaleAvailable())

                                    <strong>
                                        Sedang aktif
                                    </strong>

                                @elseif($product->isFlashSaleUpcoming())

                                    <strong>
                                        Belum dimulai
                                    </strong>

                                @elseif($product->isFlashSaleEnded())

                                    <strong>
                                        Sudah berakhir
                                    </strong>

                                @elseif((float) ($product->flash_sale_price ?? 0) <= 0 || (int) ($product->flash_sale_stock ?? 0) <= 0)

                                    <strong>
                                        Tidak tersedia (harga/stok habis)
                                    </strong>

                                @else

                                    <strong>
                                        Tidak aktif
                                    </strong>

                                @endif

                            </div>


                            <div class="promo-meta">

                                Stok Promo:

                                <strong>

                                    {{ number_format((int) ($product->flash_sale_stock ?? 0), 0, ',', '.') }} pcs

                                </strong>

                            </div>


                            <div class="promo-meta">

                                Berlaku untuk:

                                <strong>
                                    Premium
                                </strong>

                            </div>


                            @if($product->flash_sale_start)

                                <div class="promo-meta">

                                    Mulai:

                                    <strong>

                                        {{ $product->flash_sale_start->format('d M Y, H:i') }}

                                    </strong>

                                </div>

                            @endif


                            @if($product->flash_sale_end)

                                <div class="promo-meta">

                                    Berakhir:

                                    <strong>

                                        {{ $product->flash_sale_end->format('d M Y, H:i') }}

                                    </strong>

                                </div>

                            @endif

                        @else

                            <div class="text-muted" style="font-size:13px;">

                                Flash Sale tidak aktif.

                            </div>

                        @endif

                    </div>

                </div>


            </div>

        </div>

    </div>



    {{-- =========================================================
         STOCK & PRODUCT INFORMATION
    ========================================================== --}}

    <div class="detail-card">

        <div class="detail-header">

            <h5 class="section-title">
                Informasi Produk
            </h5>

            <p class="section-subtitle">
                Stok, penjualan dan detail produk.
            </p>

        </div>


        <div class="detail-body">

            <div class="row g-4">


                {{-- DESCRIPTION --}}

                <div class="col-md-7">

                    <div class="info-label">
                        Deskripsi
                    </div>


                    <div class="description-box">

                        {{ $product->description ?: 'Belum ada deskripsi produk.' }}

                    </div>

                </div>



                {{-- META --}}

                <div class="col-md-5">

                    <table class="meta-table">


                        {{-- STOCK --}}

                        <tr>

                            <td>
                                Stok
                            </td>

                            <td>

                                {{ $product->stock }}

                                pcs

                            </td>

                        </tr>

                        <tr>
                            <td>Stok Agen</td>
                            <td>
                                {{ number_format($agentStockBags, 0, ',', '.') }} karung
                                ({{ number_format($agentStockPcs, 0, ',', '.') }} pcs)
                            </td>
                        </tr>

                        <tr>
                            <td>Stok Cuci Gudang</td>
                            <td>{{ number_format((int) ($product->clearance_stock ?? 0), 0, ',', '.') }} pcs</td>
                        </tr>

                        <tr>
                            <td>Stok Flash Sale</td>
                            <td>{{ number_format((int) ($product->flash_sale_stock ?? 0), 0, ',', '.') }} pcs</td>
                        </tr>


                        {{-- SOLD --}}

                        <tr>

                            <td>
                                Jumlah Terjual
                            </td>

                            <td>

                                {{ number_format($product->sold_count ?? 0, 0, ',', '.') }}

                                pcs

                            </td>

                        </tr>



                        {{-- SIZE --}}

                        <tr>

                            <td>
                                Ukuran
                            </td>

                            <td>

                                {{ $product->size ?: '-' }}

                            </td>

                        </tr>



                        {{-- COLOR --}}

                        <tr>

                            <td>
                                Warna
                            </td>

                            <td>

                                {{ $product->color ?: '-' }}

                            </td>

                        </tr>



                        {{-- CATEGORY --}}

                        <tr>

                            <td>
                                Kategori
                            </td>

                            <td>

                                {{ $product->category->name ?? '-' }}

                            </td>

                        </tr>



                        {{-- SKU --}}

                        <tr>

                            <td>
                                SKU
                            </td>

                            <td>

                                {{ $product->sku ?: '-' }}

                            </td>

                        </tr>



                        {{-- SLUG --}}

                        <tr>

                            <td>
                                Slug
                            </td>

                            <td>

                                {{ $product->slug ?: '-' }}

                            </td>

                        </tr>



                        {{-- CREATED --}}

                        <tr>

                            <td>
                                Dibuat
                            </td>

                            <td>

                                {{ $product->created_at?->format('d M Y, H:i') ?? '-' }}

                            </td>

                        </tr>



                        {{-- UPDATED --}}

                        <tr>

                            <td>
                                Diperbarui
                            </td>

                            <td>

                                {{ $product->updated_at?->format('d M Y, H:i') ?? '-' }}

                            </td>

                        </tr>


                    </table>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         BOTTOM ACTION
    ========================================================== --}}

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a
            href="{{ route('admin.products.index') }}"
            class="btn btn-light-ibex"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Kembali

        </a>


        <a
            href="{{ route('admin.products.edit', $product->id) }}"
            class="btn btn-ibex"
        >

            <i class="bi bi-pencil me-1"></i>

            Edit Produk

        </a>

    </div>


</div>

@endsection