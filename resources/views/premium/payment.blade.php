@extends('layouts.app')

@section('content')

<section class="premium-payment-page">

    <div class="premium-payment-container">

        {{-- HEADER --}}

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


        {{-- PAYMENT CARD --}}

        <div class="premium-payment-card">

            <div class="premium-payment-icon">

                <i class="fa-solid fa-star"></i>

            </div>


            <h2>
                IBEX Premium
            </h2>


            {{-- ORDER ID --}}

            <div class="payment-row">

                <span>
                    Order ID
                </span>

                <strong>
                    {{ $membership->midtrans_order_id }}
                </strong>

            </div>


            {{-- MEMBERSHIP --}}

            <div class="payment-row">

                <span>
                    Membership
                </span>

                <strong>
                    8 Bulan
                </strong>

            </div>


            {{-- TOTAL --}}

            <div class="payment-total">

                <span>
                    Total Pembayaran
                </span>

                <strong>
                    Rp{{ number_format($membership->price, 0, ',', '.') }}
                </strong>

            </div>


            {{-- PAYMENT BUTTON --}}

            <button
                type="button"
                id="pay-button"
                class="pay-button"
            >

                <i class="fa-solid fa-credit-card"></i>

                BAYAR SEKARANG

            </button>


            <p class="payment-note">

                <i class="fa-solid fa-lock"></i>

                Pembayaran aman melalui Midtrans

            </p>

        </div>

    </div>

</section>


{{-- ==================================================
     MIDTRANS SNAP
================================================== --}}

@if(config('midtrans.is_production'))

    <script
        src="https://app.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>

@else

    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"
    ></script>

@endif


<script>

document.addEventListener('DOMContentLoaded', function () {

    const payButton = document.getElementById('pay-button');

    if (!payButton) {
        return;
    }

    payButton.addEventListener('click', function () {

        if (
            typeof window.snap === 'undefined'
        ) {

            alert(
                'Midtrans belum siap. Silakan refresh halaman.'
            );

            return;
        }


        payButton.disabled = true;

        payButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> MEMBUKA PEMBAYARAN...';


        window.snap.pay(
            @json($snapToken),
            {

                onSuccess: function () {

                    alert(
                        'Pembayaran berhasil. Membership Premium sedang diproses.'
                    );

                    window.location.href =
                        "{{ route('dashboard.member') }}";

                },


                onPending: function () {

                    alert(
                        'Pembayaran masih menunggu konfirmasi.'
                    );

                    payButton.disabled = false;

                    payButton.innerHTML =
                        '<i class="fa-solid fa-credit-card"></i> BAYAR SEKARANG';

                },


                onError: function () {

                    alert(
                        'Pembayaran gagal. Silakan coba lagi.'
                    );

                    payButton.disabled = false;

                    payButton.innerHTML =
                        '<i class="fa-solid fa-credit-card"></i> BAYAR SEKARANG';

                },


                onClose: function () {

                    payButton.disabled = false;

                    payButton.innerHTML =
                        '<i class="fa-solid fa-credit-card"></i> BAYAR SEKARANG';

                }

            }
        );

    });

});

</script>

@endsection