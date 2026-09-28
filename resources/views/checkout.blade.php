@extends('layouts.app')

@section('content')

<style>
    .checkout-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 50px 30px 100px;
        font-family: Arial, sans-serif;
    }

    .checkout-title {
        text-align: center;
        margin-bottom: 45px;
    }

    .checkout-title h1 {
        margin: 0 0 10px;
        font-size: 32px;
        font-weight: 500;
        letter-spacing: 1px;
    }

    .checkout-title p {
        margin: 0;
        color: #777;
        font-size: 15px;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 40px;
        align-items: start;
    }

    .checkout-box {
        background: #fff;
        border: 1px solid #e5e5e5;
        padding: 30px;
    }

    .checkout-box h2 {
        margin: 0 0 25px;
        font-size: 20px;
        font-weight: 500;
    }

    .product-checkout {
        display: flex;
        gap: 25px;
        padding-bottom: 25px;
        border-bottom: 1px solid #eee;
    }

    .product-checkout-image {
        width: 180px;
        height: 180px;
        background: #f7f7f7;
        overflow: hidden;
        flex-shrink: 0;
    }

    .product-checkout-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .product-checkout-info {
        flex: 1;
    }

    .product-checkout-brand {
        color: #999;
        font-size: 13px;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .product-checkout-name {
        font-size: 22px;
        margin-bottom: 12px;
        color: #222;
    }

    .product-checkout-price {
        color: #ee4d2d;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .checkout-quantity {
        display: flex;
        align-items: center;
        gap: 15px;
        color: #555;
    }

    .checkout-quantity input {
        width: 65px;
        height: 38px;
        text-align: center;
        border: 1px solid #ddd;
        font-size: 15px;
    }

    .checkout-summary {
        position: sticky;
        top: 100px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
        color: #555;
        font-size: 15px;
    }

    .summary-row.total {
        border-top: 1px solid #eee;
        padding-top: 20px;
        margin-top: 25px;
        color: #222;
        font-size: 20px;
        font-weight: 600;
    }

    .summary-total-price {
        color: #ee4d2d;
    }

    .payment-section {
        margin-top: 35px;
        padding-top: 25px;
        border-top: 1px solid #eee;
    }

    .payment-section h3 {
        margin: 0 0 18px;
        font-size: 17px;
        font-weight: 500;
    }

    .payment-option {
        border: 1px solid #ddd;
        padding: 15px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: .2s;
    }

    .payment-option:hover {
        border-color: #ee4d2d;
    }

    .payment-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .payment-option input {
        accent-color: #ee4d2d;
    }

    .btn-payment {
        width: 100%;
        height: 52px;
        margin-top: 25px;
        border: none;
        background: #ee4d2d;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        transition: .2s;
    }

    .btn-payment:hover {
        background: #d93f21;
    }

    .secure-payment {
        text-align: center;
        margin-top: 15px;
        color: #888;
        font-size: 12px;
    }

    .alert-error {
        margin-bottom: 25px;
        padding: 15px;
        background: #fff1f1;
        border: 1px solid #f2b8b8;
        color: #c62828;
    }

    @media (max-width: 850px) {

        .checkout-layout {
            grid-template-columns: 1fr;
        }

        .checkout-summary {
            position: static;
        }

        .product-checkout {
            flex-direction: column;
        }

        .product-checkout-image {
            width: 100%;
            height: 300px;
        }
    }
</style>


@php

    /*
    |--------------------------------------------------------------------------
    | DATA PRODUK
    |--------------------------------------------------------------------------
    |
    | Produk yang datang dari Product Detail.
    |
    | Karena Product Detail sudah menggunakan data New Arrival,
    | maka data di checkout juga mengikuti produk yang sama.
    |
    */

    $productImage = $product->image
        ?: 'images/product/jaket1.png';

    $productImageUrl = asset($productImage);

    $productName = $product->name;

    $productPrice = (float) $product->price;

    $productQuantity = max(
        1,
        (int) ($quantity ?? request('quantity', 1))
    );

    $subtotal = $productPrice * $productQuantity;

@endphp


<div class="checkout-page">

    {{-- ==========================================================
         HEADER
    =========================================================== --}}

    <div class="checkout-title">

        <h1>
            CHECKOUT
        </h1>

        <p>
            Periksa pesanan Anda sebelum melakukan pembayaran.
        </p>

    </div>


    {{-- ==========================================================
         ERROR MESSAGE
    =========================================================== --}}

    @if(session('error'))

        <div class="alert-error">
            {{ session('error') }}
        </div>

    @endif


    <div class="checkout-layout">

        {{-- ======================================================
             LEFT
        ======================================================= --}}

        <div class="checkout-box">

            <h2>
                PRODUK YANG DIPESAN
            </h2>


            <div class="product-checkout">

                {{-- GAMBAR --}}

                <div class="product-checkout-image">

                    <img
                        src="{{ $productImageUrl }}"
                        alt="{{ $productName }}"
                        onerror="this.onerror=null; this.src='{{ asset('images/product/jaket1.png') }}';"
                    >

                </div>


                {{-- INFO --}}

                <div class="product-checkout-info">

                    <div class="product-checkout-brand">
                        IBEX RAINWEAR
                    </div>

                    <div class="product-checkout-name">
                        {{ strtoupper($productName) }}
                    </div>

                    <div class="product-checkout-price">
                        Rp {{ number_format($productPrice, 0, ',', '.') }}
                    </div>


                    <div class="checkout-quantity">

                        <span>
                            Jumlah
                        </span>

                        <input
                            type="number"
                            value="{{ $productQuantity }}"
                            readonly
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- ======================================================
             RIGHT - SUMMARY
        ======================================================= --}}

        <div class="checkout-box checkout-summary">

            <h2>
                RINGKASAN PESANAN
            </h2>


            {{-- PRODUK --}}

            <div class="summary-row">

                <span>
                    {{ $productName }}
                </span>

                <span>
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </span>

            </div>


            {{-- JUMLAH --}}

            <div class="summary-row">

                <span>
                    Jumlah
                </span>

                <span>
                    {{ $productQuantity }}
                </span>

            </div>


            {{-- PENGIRIMAN --}}

            <div class="summary-row">

                <span>
                    Pengiriman
                </span>

                <span>
                    Dihitung saat pembayaran
                </span>

            </div>


            {{-- TOTAL --}}

            <div class="summary-row total">

                <span>
                    Total
                </span>

                <span class="summary-total-price">
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </span>

            </div>


            {{-- ==================================================
                 PAYMENT
            =================================================== --}}

            <div class="payment-section">

                <h3>
                    METODE PEMBAYARAN
                </h3>


                <div class="payment-option">

                    <label>

                        <input
                            type="radio"
                            name="payment_method"
                            value="qris"
                            checked
                        >

                        <span>
                            QRIS
                        </span>

                    </label>

                </div>


                <div class="payment-option">

                    <label>

                        <input
                            type="radio"
                            name="payment_method"
                            value="bank_transfer"
                        >

                        <span>
                            Virtual Account / Bank Transfer
                        </span>

                    </label>

                </div>


                <div class="payment-option">

                    <label>

                        <input
                            type="radio"
                            name="payment_method"
                            value="ewallet"
                        >

                        <span>
                            E-Wallet
                        </span>

                    </label>

                </div>


                {{-- PAYMENT BUTTON --}}

                <button
                    type="button"
                    class="btn-payment"
                    onclick="processPayment()"
                >
                    Bayar Sekarang
                </button>


                <div class="secure-payment">
                    🔒 Pembayaran aman dan terlindungi
                </div>

            </div>

        </div>

    </div>

</div>


<script>

function processPayment() {

    const paymentMethod =
        document.querySelector(
            'input[name="payment_method"]:checked'
        );

    if (!paymentMethod) {

        alert('Silakan pilih metode pembayaran.');

        return;
    }


    /*
    |--------------------------------------------------------------------------
    | SEMENTARA
    |--------------------------------------------------------------------------
    |
    | Tombol ini belum memproses pembayaran asli.
    |
    | Setelah route/controller payment produk dibuat,
    | bagian ini akan diarahkan ke payment gateway.
    |
    */

    alert(
        'Metode pembayaran yang dipilih: ' +
        paymentMethod.value.toUpperCase() +
        '\n\nSistem pembayaran produk akan diproses pada tahap berikutnya.'
    );

}

</script>

@endsection