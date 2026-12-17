@extends('layouts.app')

@section('content')

<style>
    .checkout-page {
        --checkout-red: #ee4d2d;
        --checkout-text: #242424;
        --checkout-muted: #777b82;
        --checkout-border: #e8e8eb;
        max-width: 1240px;
        margin: 0 auto;
        padding: 38px 28px 80px;
        color: var(--checkout-text);
        font-family: Arial, Helvetica, sans-serif;
    }

    .checkout-page *,
    .checkout-page *::before,
    .checkout-page *::after {
        box-sizing: border-box;
    }

    .checkout-title {
        text-align: left;
        margin-bottom: 28px;
        padding-bottom: 24px;
        border-bottom: 1px solid var(--checkout-border);
    }

    .checkout-eyebrow {
        margin: 0 0 8px;
        color: var(--checkout-red);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .checkout-title h1 {
        margin: 0 0 8px;
        font-size: clamp(27px, 3vw, 34px);
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .checkout-title p {
        margin: 0;
        color: var(--checkout-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 390px;
        gap: 24px;
        align-items: start;
    }

    .checkout-box {
        min-width: 0;
        background: #fff;
        border: 1px solid var(--checkout-border);
        border-radius: 12px;
        padding: 26px;
        box-shadow: 0 4px 18px rgba(25, 28, 35, .035);
    }

    .checkout-box h2 {
        margin: 0 0 22px;
        font-size: 17px;
        line-height: 1.4;
        font-weight: 750;
    }

    .product-checkout {
        display: flex;
        align-items: flex-start;
        gap: 22px;
        padding-bottom: 24px;
        border-bottom: 1px solid #f0f0f2;
    }

    .product-checkout-image {
        width: 180px;
        height: 200px;
        background: #f8f8f9;
        border: 1px solid #eeeeef;
        border-radius: 8px;
        overflow: hidden;
        flex: 0 0 180px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-checkout-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }

    .product-checkout-info {
        flex: 1;
        min-width: 0;
        padding-top: 3px;
    }

    .product-checkout-brand {
        color: #92959b;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }

    .product-checkout-name {
        font-size: 21px;
        line-height: 1.4;
        margin-bottom: 12px;
        color: #222;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .product-checkout-price {
        color: var(--checkout-red);
        font-size: 23px;
        font-weight: 750;
        margin-bottom: 22px;
    }

    .checkout-quantity {
        display: flex;
        align-items: center;
        gap: 14px;
        color: #686b72;
        font-size: 13px;
    }

    .checkout-quantity input {
        width: 60px;
        height: 37px;
        text-align: center;
        border: 1px solid #dedfe3;
        border-radius: 5px;
        background: #fafafa;
        color: #333;
        font-size: 14px;
    }

    .checkout-summary {
        position: sticky;
        top: 100px;
    }

    .checkout-summary h2 {
        padding-bottom: 18px;
        border-bottom: 1px solid #f0f0f2;
        margin-bottom: 20px;
    }

    .summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 17px;
        color: #656971;
        font-size: 13px;
        line-height: 1.5;
    }

    .summary-row > span:first-child {
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .summary-row > span:last-child {
        text-align: right;
        flex-shrink: 0;
        color: #303136;
    }

    .summary-row.total {
        border-top: 1px dashed #dedfe3;
        padding-top: 20px;
        margin-top: 22px;
        margin-bottom: 0;
        color: #222;
        font-size: 15px;
        font-weight: 700;
    }

    .summary-total-price {
        color: var(--checkout-red) !important;
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .payment-section {
        margin-top: 27px;
        padding-top: 23px;
        border-top: 1px solid #eee;
    }

    .payment-section h3 {
        margin: 0 0 16px;
        font-size: 15px;
        font-weight: 750;
    }

    .payment-option {
        border: 1px solid #e1e2e6;
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }

    .payment-option:hover,
    .payment-option:focus-within {
        border-color: var(--checkout-red);
    }

    .payment-option:has(input:checked) {
        border-color: var(--checkout-red);
        background: #fff8f6;
    }

    .payment-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        font-size: 13px;
        line-height: 1.4;
    }

    .payment-option input {
        accent-color: var(--checkout-red);
        flex: 0 0 auto;
    }

    .btn-payment {
        width: 100%;
        min-height: 50px;
        margin-top: 14px;
        border: none;
        border-radius: 7px;
        background: var(--checkout-red);
        color: #fff;
        padding: 13px 16px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s, transform .2s;
    }

    .btn-payment:hover {
        background: #d93f21;
        transform: translateY(-1px);
    }

    .btn-payment:focus-visible {
        outline: 3px solid rgba(238, 77, 45, .25);
        outline-offset: 2px;
    }

    .secure-payment {
        text-align: center;
        margin-top: 14px;
        color: #858991;
        font-size: 11px;
        line-height: 1.6;
    }

    .alert-error {
        margin-bottom: 20px;
        padding: 14px 16px;
        background: #fff4f2;
        border: 1px solid #f3c4bc;
        border-radius: 8px;
        color: #b52d19;
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .checkout-page {
            padding: 30px 20px 60px;
        }

        .checkout-layout {
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 16px;
        }

        .checkout-box {
            padding: 21px;
        }

        .product-checkout {
            gap: 16px;
        }

        .product-checkout-image {
            width: 140px;
            height: 170px;
            flex-basis: 140px;
        }

        .product-checkout-name {
            font-size: 18px;
        }
    }

    @media (max-width: 720px) {
        .checkout-page {
            padding: 24px 14px 45px;
        }

        .checkout-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .checkout-summary {
            position: static;
            grid-row: 1;
        }

        .checkout-layout > .checkout-box:first-child {
            grid-row: 2;
        }

        .product-checkout-image {
            width: 125px;
            height: 150px;
            flex-basis: 125px;
        }
    }

    @media (max-width: 460px) {
        .checkout-box {
            padding: 17px;
            border-radius: 9px;
        }

        .product-checkout {
            gap: 13px;
        }

        .product-checkout-image {
            width: 105px;
            height: 130px;
            flex-basis: 105px;
        }

        .product-checkout-name {
            font-size: 15px;
        }

        .product-checkout-price {
            font-size: 19px;
            margin-bottom: 15px;
        }

        .checkout-quantity {
            gap: 8px;
            font-size: 12px;
        }

        .summary-total-price {
            font-size: 19px;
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

    $productImageUrl = $productImage;

    if (!\Illuminate\Support\Str::startsWith($productImage, ['http://', 'https://'])) {
        if (\Illuminate\Support\Str::startsWith($productImage, 'products/')) {
            $productImageUrl = asset('storage/' . $productImage);
        } else {
            $productImageUrl = asset(ltrim($productImage, '/'));
        }
    }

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

        <p class="checkout-eyebrow">IBEX RAINWEAR</p>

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