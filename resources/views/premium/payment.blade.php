@extends('layouts.app')

@section('content')

<section class="premium-payment-page">

    <div class="premium-payment-container">

        {{-- ==================================================
             HEADER
        ================================================== --}}

        <div class="premium-payment-header">

            <p>
                IBEX RAINWEAR
            </p>

            <h1>
                PAYMENT
            </h1>

            <span>
                Selesaikan pembayaran Premium Membership kamu.
            </span>

        </div>


        {{-- ==================================================
             PAYMENT CARD
        ================================================== --}}

        <div class="premium-payment-card">


            {{-- ==================================================
                 DEMO BADGE
            ================================================== --}}

            <div style="
                display:inline-flex;
                align-items:center;
                gap:8px;
                padding:7px 14px;
                margin-bottom:20px;
                border-radius:20px;
                background:#fff3f3;
                color:#d60000;
                font-size:12px;
                font-weight:700;
                letter-spacing:.5px;
            ">

                <i class="fa-solid fa-flask"></i>

                DEMO PAYMENT

            </div>


            {{-- ==================================================
                 ICON
            ================================================== --}}

            <div class="premium-payment-icon">

                <i class="fa-solid fa-star"></i>

            </div>


            <h2>
                IBEX Premium
            </h2>


            {{-- ==================================================
                 ORDER ID
            ================================================== --}}

            <div class="payment-row">

                <span>
                    Order ID
                </span>

                <strong>
                    {{ $membership->midtrans_order_id }}
                </strong>

            </div>


            {{-- ==================================================
                 MEMBERSHIP
            ================================================== --}}

            <div class="payment-row">

                <span>
                    Membership
                </span>

                <strong>
                    8 Bulan
                </strong>

            </div>


            {{-- ==================================================
                 TOTAL
            ================================================== --}}

            <div class="payment-total">

                <span>
                    Total Pembayaran
                </span>

                <strong>
                    Rp{{ number_format($membership->price, 0, ',', '.') }}
                </strong>

            </div>


            {{-- ==================================================
                 PAYMENT METHOD
            ================================================== --}}

            <div
                class="demo-payment-methods"
                style="
                    margin-top:28px;
                    text-align:left;
                "
            >

                <p style="
                    margin-bottom:12px;
                    font-size:13px;
                    font-weight:700;
                    color:#111;
                ">
                    PILIH METODE PEMBAYARAN
                </p>


                {{-- QRIS --}}

                <label
                    class="demo-payment-method"
                    style="
                        display:flex;
                        align-items:center;
                        gap:12px;
                        padding:14px 16px;
                        margin-bottom:10px;
                        border:1px solid #ddd;
                        border-radius:10px;
                        cursor:pointer;
                        transition:.2s;
                    "
                >

                    <input
                        type="radio"
                        name="payment_method"
                        value="qris"
                        checked
                    >

                    <i class="fa-solid fa-qrcode"></i>

                    <span>
                        QRIS
                    </span>

                </label>


                {{-- VIRTUAL ACCOUNT --}}

                <label
                    class="demo-payment-method"
                    style="
                        display:flex;
                        align-items:center;
                        gap:12px;
                        padding:14px 16px;
                        margin-bottom:10px;
                        border:1px solid #ddd;
                        border-radius:10px;
                        cursor:pointer;
                        transition:.2s;
                    "
                >

                    <input
                        type="radio"
                        name="payment_method"
                        value="va"
                    >

                    <i class="fa-solid fa-building-columns"></i>

                    <span>
                        Virtual Account
                    </span>

                </label>


                {{-- E-WALLET --}}

                <label
                    class="demo-payment-method"
                    style="
                        display:flex;
                        align-items:center;
                        gap:12px;
                        padding:14px 16px;
                        margin-bottom:10px;
                        border:1px solid #ddd;
                        border-radius:10px;
                        cursor:pointer;
                        transition:.2s;
                    "
                >

                    <input
                        type="radio"
                        name="payment_method"
                        value="ewallet"
                    >

                    <i class="fa-solid fa-wallet"></i>

                    <span>
                        E-Wallet
                    </span>

                </label>


                {{-- CARD --}}

                <label
                    class="demo-payment-method"
                    style="
                        display:flex;
                        align-items:center;
                        gap:12px;
                        padding:14px 16px;
                        margin-bottom:10px;
                        border:1px solid #ddd;
                        border-radius:10px;
                        cursor:pointer;
                        transition:.2s;
                    "
                >

                    <input
                        type="radio"
                        name="payment_method"
                        value="card"
                    >

                    <i class="fa-solid fa-credit-card"></i>

                    <span>
                        Kartu Debit / Kredit
                    </span>

                </label>

            </div>


            {{-- ==================================================
                 PAYMENT FORM
            ================================================== --}}

            <form
                id="demo-payment-form"
                action="{{ route('premium.payment.process') }}"
                method="POST"
            >

                @csrf


                <input
                    type="hidden"
                    name="membership_id"
                    value="{{ $membership->id }}"
                >


                <input
                    type="hidden"
                    name="payment_method"
                    id="selected-payment-method"
                    value="qris"
                >


                <button
                    type="submit"
                    id="pay-button"
                    class="pay-button"
                >

                    <i class="fa-solid fa-lock"></i>

                    BAYAR SEKARANG

                </button>

            </form>


            {{-- ==================================================
                 SECURITY NOTE
            ================================================== --}}

            <p class="payment-note">

                <i class="fa-solid fa-shield-halved"></i>

                Pembayaran aman dan terenkripsi.

            </p>


            {{-- ==================================================
                 DEMO NOTE
            ================================================== --}}

            <div style="
                margin-top:14px;
                padding:12px;
                border-radius:8px;
                background:#f7f7f7;
                color:#666;
                font-size:12px;
                line-height:1.6;
            ">

                <i class="fa-solid fa-circle-info"></i>

                <strong>Demo Payment</strong><br>

                Ini merupakan simulasi pembayaran.
                Belum terhubung dengan Midtrans.

            </div>

        </div>

    </div>

</section>


{{-- ==================================================
     DEMO PAYMENT SCRIPT
================================================== --}}

<script>

document.addEventListener('DOMContentLoaded', function () {

    const paymentMethods =
        document.querySelectorAll(
            'input[name="payment_method"]'
        );

    const selectedPaymentMethod =
        document.getElementById(
            'selected-payment-method'
        );

    const paymentForm =
        document.getElementById(
            'demo-payment-form'
        );

    const payButton =
        document.getElementById(
            'pay-button'
        );


    /*
    |--------------------------------------------------------------------------
    | PILIH METODE PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    paymentMethods.forEach(function (method) {

        method.addEventListener(
            'change',
            function () {

                selectedPaymentMethod.value =
                    this.value;

            }
        );

    });


    /*
    |--------------------------------------------------------------------------
    | SUBMIT PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    paymentForm.addEventListener(
        'submit',
        function () {

            payButton.disabled = true;

            payButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin"></i> MEMPROSES PEMBAYARAN...';

        }
    );

});

</script>

@endsection