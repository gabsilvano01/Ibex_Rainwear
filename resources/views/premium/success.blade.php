@extends('layouts.app')

@section('content')

<section class="premium-payment-page">

    <div class="premium-payment-container">

        <div class="premium-payment-card"
             style="text-align:center;max-width:600px;margin:0 auto;">

            {{-- ICON SUCCESS --}}
            <div style="
                width:80px;
                height:80px;
                margin:0 auto 20px;
                display:flex;
                align-items:center;
                justify-content:center;
                border-radius:50%;
                background:#111;
                color:#fff;
                font-size:34px;
            ">
                <i class="fa-solid fa-check"></i>
            </div>

            {{-- TITLE --}}
            <h1 style="
                margin-bottom:10px;
                font-size:28px;
            ">
                Pembayaran Berhasil!
            </h1>

            <p style="
                color:#666;
                line-height:1.6;
                margin-bottom:25px;
            ">
                Selamat! Akun kamu sekarang telah menjadi
                <strong>IBEX Premium</strong>.
            </p>

            {{-- DEMO BADGE --}}
            <div style="
                display:inline-block;
                padding:7px 14px;
                margin-bottom:25px;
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

            {{-- DETAIL PEMBAYARAN --}}
            <div style="
                text-align:left;
                border-top:1px solid #eee;
                border-bottom:1px solid #eee;
                padding:18px 0;
                margin-bottom:25px;
            ">

                <div style="
                    display:flex;
                    justify-content:space-between;
                    gap:20px;
                    margin-bottom:14px;
                ">
                    <span>Membership</span>
                    <strong>IBEX Premium</strong>
                </div>

                <div style="
                    display:flex;
                    justify-content:space-between;
                    gap:20px;
                    margin-bottom:14px;
                ">
                    <span>Order ID</span>
                    <strong>
                        {{ $membership->midtrans_order_id }}
                    </strong>
                </div>

                <div style="
                    display:flex;
                    justify-content:space-between;
                    gap:20px;
                    margin-bottom:14px;
                ">
                    <span>Total Pembayaran</span>
                    <strong>
                        Rp{{ number_format($membership->price, 0, ',', '.') }}
                    </strong>
                </div>

                <div style="
                    display:flex;
                    justify-content:space-between;
                    gap:20px;
                    margin-bottom:14px;
                ">
                    <span>Masa Aktif</span>
                    <strong>8 Bulan</strong>
                </div>

                <div style="
                    display:flex;
                    justify-content:space-between;
                    gap:20px;
                ">
                    <span>Berlaku Sampai</span>
                    <strong>
                        {{ $membership->expired_at?->format('d M Y') }}
                    </strong>
                </div>

            </div>

            {{-- STATUS --}}
            <div style="
                display:flex;
                align-items:center;
                justify-content:center;
                gap:8px;
                margin-bottom:25px;
                font-size:14px;
                font-weight:700;
            ">
                <i class="fa-solid fa-circle-check"></i>
                PREMIUM ACTIVE
            </div>

            {{-- BUTTON --}}
            <a
                href="{{ route('dashboard.member') }}"
                class="pay-button"
                style="
                    display:block;
                    text-decoration:none;
                    text-align:center;
                "
            >
                <i class="fa-solid fa-crown"></i>
                MASUK KE DASHBOARD MEMBER
            </a>

            {{-- NOTE --}}
            <p class="payment-note" style="margin-top:18px;">
                <i class="fa-solid fa-circle-info"></i>
                Pembayaran ini masih berupa simulasi/demo.
            </p>

        </div>

    </div>

</section>

@endsection