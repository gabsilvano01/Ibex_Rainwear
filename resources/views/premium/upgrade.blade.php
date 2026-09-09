@extends('layouts.app')

@section('content')

<section class="premium-page">

    <div class="premium-container">

        {{-- ==========================================
             HEADER
        =========================================== --}}

        <div class="premium-header">

            <p class="premium-eyebrow">
                IBEX RAINWEAR
            </p>

            <h1>
                IBEX PREMIUM
            </h1>

            <p class="premium-description">
                Upgrade akun kamu dan nikmati berbagai
                keuntungan eksklusif Premium IBEX Rainwear.
            </p>

        </div>


        {{-- ==========================================
             PREMIUM CARD
        =========================================== --}}

        <div class="premium-card">


            {{-- ==========================================
                 CARD HEADER
            =========================================== --}}

            <div class="premium-card-header">

                <div class="premium-star">
                    <i class="fa-solid fa-star"></i>
                </div>

                <p class="premium-card-label">
                    PREMIUM MEMBERSHIP
                </p>

                <h2>
                    IBEX Premium
                </h2>

                <div class="premium-price">

                    <span>
                        Rp
                    </span>

                    <strong>
                        10.000
                    </strong>

                </div>

                <p class="premium-duration">
                    Membership aktif selama
                    <strong>8 bulan</strong>
                </p>

            </div>


            {{-- ==========================================
                 BENEFITS
            =========================================== --}}

            <div class="premium-benefits">

                <h3>
                    KEUNTUNGAN PREMIUM
                </h3>


                {{-- BENEFIT 1 --}}

                <div class="premium-benefit">

                    <div class="premium-benefit-icon">
                        <i class="fa-solid fa-box-open"></i>
                    </div>

                    <div class="premium-benefit-text">

                        <strong>
                            Akses Cuci Gudang
                        </strong>

                        <span>
                            Dapat mengakses koleksi dan harga
                            khusus Cuci Gudang IBEX Rainwear.
                        </span>

                    </div>

                </div>


                {{-- BENEFIT 2 --}}

                <div class="premium-benefit">

                    <div class="premium-benefit-icon">
                        <i class="fa-solid fa-percent"></i>
                    </div>

                    <div class="premium-benefit-text">

                        <strong>
                            Diskon Premium
                        </strong>

                        <span>
                            Dapatkan keuntungan diskon khusus
                            untuk member Premium.
                        </span>

                    </div>

                </div>


                {{-- BENEFIT 3 --}}

                <div class="premium-benefit">

                    <div class="premium-benefit-icon">
                        <i class="fa-solid fa-crown"></i>
                    </div>

                    <div class="premium-benefit-text">

                        <strong>
                            Premium Member
                        </strong>

                        <span>
                            Dapatkan status Premium dan akses
                            ke fitur eksklusif IBEX.
                        </span>

                    </div>

                </div>


                {{-- BENEFIT 4 --}}

                <div class="premium-benefit">

                    <div class="premium-benefit-icon">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>

                    <div class="premium-benefit-text">

                        <strong>
                            Masa Aktif 8 Bulan
                        </strong>

                        <span>
                            Membership aktif selama 8 bulan
                            setelah pembayaran berhasil.
                        </span>

                    </div>

                </div>

            </div>


            {{-- ==========================================
                 PAYMENT SUMMARY
            =========================================== --}}

            <div class="premium-summary">

                <div class="premium-summary-row">

                    <span>
                        Premium Membership
                    </span>

                    <strong>
                        Rp10.000
                    </strong>

                </div>

                <div class="premium-summary-row">

                    <span>
                        Masa aktif
                    </span>

                    <strong>
                        8 Bulan
                    </strong>

                </div>

            </div>


            {{-- ==========================================
                 PAYMENT BUTTON
            =========================================== --}}

            <div class="premium-action">

                <form
                    action="{{ route('premium.upgrade.payment') }}"
                    method="POST"
                >

                    @csrf

                    <button
                        type="submit"
                        class="premium-button"
                    >

                        <i class="fa-solid fa-credit-card"></i>

                        UPGRADE SEKARANG

                    </button>

                </form>


                <p class="premium-secure">

                    <i class="fa-solid fa-lock"></i>

                    Pembayaran aman melalui Midtrans

                </p>

            </div>

        </div>


        {{-- ==========================================
             BACK TO HOME
        =========================================== --}}

        <div class="premium-back">

            <a href="{{ route('home') }}">

                <i class="fa-solid fa-arrow-left"></i>

                Kembali ke Home

            </a>

        </div>

    </div>

</section>

@endsection