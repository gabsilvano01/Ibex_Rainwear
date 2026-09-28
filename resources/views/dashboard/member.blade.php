@extends('layouts.app')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA USER
    |--------------------------------------------------------------------------
    */

    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | CEK STATUS AKUN
    |--------------------------------------------------------------------------
    |
    | Premium tidak ditentukan dari role.
    | Premium ditentukan dari membership aktif.
    |
    */

    $isPremium = $user->isPremium();
    $isAgen = $user->isAgen();

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP PREMIUM AKTIF
    |--------------------------------------------------------------------------
    */

    $activeMembership = $isPremium
        ? $user->activeMembership()
        : null;

    /*
    |--------------------------------------------------------------------------
    | TANGGAL PREMIUM
    |--------------------------------------------------------------------------
    */

    $premiumExpiredAt = $activeMembership?->expired_at;

    /*
    |--------------------------------------------------------------------------
    | SISA HARI PREMIUM
    |--------------------------------------------------------------------------
    */

    $premiumRemainingDays = $premiumExpiredAt
        ? max(0, now()->diffInDays($premiumExpiredAt, false))
        : 0;

    /*
    |--------------------------------------------------------------------------
    | NAMA USER
    |--------------------------------------------------------------------------
    */

    $displayName = $user->full_name ?: $user->name;

@endphp


<style>

/* =========================================================
   DASHBOARD MEMBER / PREMIUM
========================================================= */

.member-dashboard-page {
    width: 100%;
    min-height: calc(100vh - 120px);
    padding: 45px 20px 80px;
    background: #f7f7f7;
}

.member-dashboard-container {
    width: 100%;
    max-width: 1050px;
    margin: 0 auto;
}


/* =========================================================
   HEADER
========================================================= */

.member-dashboard-header {
    background: #111;
    color: #fff;
    border-radius: 14px 14px 0 0;
    padding: 22px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.member-dashboard-title {
    margin: 0;
    font-size: 25px;
    font-weight: 700;
}

.member-dashboard-subtitle {
    margin: 5px 0 0;
    font-size: 13px;
    color: #d0d0d0;
}


/* =========================================================
   STATUS BADGE
========================================================= */

.account-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 16px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: .4px;
    white-space: nowrap;
}

.account-status-premium {
    background: #e31b23;
    color: #fff;
    box-shadow: 0 5px 18px rgba(227, 27, 35, .25);
}

.account-status-member {
    background: #fff;
    color: #111;
    border: 1px solid #ddd;
}

.account-status-agen {
    background: #fff;
    color: #111;
    border: 1px solid #ddd;
}


/* =========================================================
   MAIN CARD
========================================================= */

.member-dashboard-card {
    background: #fff;
    border: 1px solid #e2e2e2;
    border-top: 0;
    border-radius: 0 0 14px 14px;
    overflow: hidden;
}


/* =========================================================
   WELCOME
========================================================= */

.member-welcome {
    margin: 24px;
    padding: 25px 28px;
    border-radius: 12px;
    border: 1px solid #ddd;
    background: #fafafa;
}

.member-welcome.premium-welcome {
    background: #fff5f5;
    border-color: #f0b8bb;
}

.member-welcome-title {
    margin: 0 0 8px;
    font-size: 23px;
    font-weight: 700;
    color: #111;
}

.member-welcome-text {
    margin: 0;
    color: #555;
    font-size: 15px;
    line-height: 1.7;
}

.premium-highlight {
    color: #e31b23;
    font-weight: 800;
}


/* =========================================================
   PREMIUM STATUS
========================================================= */

.premium-status-card {
    margin: 0 24px 24px;
    padding: 24px;
    border-radius: 12px;
    background: #111;
    color: #fff;
}

.premium-status-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}

.premium-status-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
}

.premium-status-description {
    margin: 7px 0 0;
    color: #ccc;
    font-size: 14px;
}

.premium-star {
    font-size: 36px;
    line-height: 1;
}

.premium-status-info {
    margin-top: 22px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.premium-info-box {
    padding: 15px;
    background: #1d1d1d;
    border: 1px solid #333;
    border-radius: 10px;
}

.premium-info-label {
    display: block;
    color: #aaa;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    margin-bottom: 5px;
}

.premium-info-value {
    display: block;
    color: #fff;
    font-size: 14px;
    font-weight: 700;
}


/* =========================================================
   BENEFITS
========================================================= */

.premium-benefits {
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.premium-benefit {
    padding: 8px 12px;
    border-radius: 7px;
    background: #fff;
    color: #111;
    font-size: 12px;
    font-weight: 700;
}


/* =========================================================
   CONTENT GRID
========================================================= */

.member-dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    padding: 0 24px 24px;
}


/* =========================================================
   BOX
========================================================= */

.member-box {
    border: 1px solid #ddd;
    border-radius: 12px;
    background: #fff;
    padding: 22px;
}

.member-box-title {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #111;
}

.member-box hr {
    border: 0;
    border-top: 1px solid #e5e5e5;
    margin: 15px 0;
}


/* =========================================================
   ACCOUNT INFO
========================================================= */

.account-info-row {
    display: flex;
    justify-content: space-between;
    gap: 20px;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.account-info-row:last-child {
    border-bottom: 0;
}

.account-info-label {
    color: #666;
}

.account-info-value {
    color: #111;
    font-weight: 700;
    text-align: right;
}


/* =========================================================
   MENU
========================================================= */

.member-menu {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.member-menu-button {
    width: 100%;
    min-height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border-radius: 7px;
    border: 1px solid #ddd;
    background: #fff;
    color: #111;
    font-size: 13px;
    font-weight: 700;
    transition: .2s ease;
}

.member-menu-button:hover {
    background: #111;
    border-color: #111;
    color: #fff;
}

.member-menu-button.premium-button {
    background: #e31b23;
    border-color: #e31b23;
    color: #fff;
}

.member-menu-button.premium-button:hover {
    background: #c9141c;
    border-color: #c9141c;
}


/* =========================================================
   UPGRADE BOX MEMBER BIASA
========================================================= */

.upgrade-box {
    margin: 0 24px 24px;
    padding: 22px;
    border: 1px solid #ddd;
    border-radius: 12px;
    background: #fafafa;
}

.upgrade-box-title {
    margin: 0 0 7px;
    font-size: 18px;
    font-weight: 800;
}

.upgrade-box-text {
    margin: 0 0 16px;
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}

.upgrade-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 22px;
    background: #e31b23;
    color: #fff;
    text-decoration: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 800;
    transition: .2s ease;
}

.upgrade-button:hover {
    background: #c9141c;
    color: #fff;
}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 768px) {

    .member-dashboard-page {
        padding: 25px 14px 60px;
    }

    .member-dashboard-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .member-dashboard-title {
        font-size: 21px;
    }

    .premium-status-top {
        flex-direction: column;
    }

    .premium-status-info {
        grid-template-columns: 1fr;
    }

    .member-dashboard-grid {
        grid-template-columns: 1fr;
    }

}

@media (max-width: 480px) {

    .member-dashboard-page {
        padding-left: 10px;
        padding-right: 10px;
    }

    .member-dashboard-header {
        padding: 18px;
    }

    .member-welcome {
        margin: 15px;
        padding: 20px;
    }

    .premium-status-card {
        margin: 0 15px 15px;
        padding: 20px;
    }

    .member-dashboard-grid {
        padding: 0 15px 15px;
    }

    .upgrade-box {
        margin: 0 15px 15px;
    }

    .account-info-row {
        flex-direction: column;
        gap: 4px;
    }

    .account-info-value {
        text-align: left;
    }

}

</style>


<div class="member-dashboard-page">

    <div class="member-dashboard-container">


        {{-- ==================================================
             HEADER
        ================================================== --}}

        <div class="member-dashboard-header">

            <div>

                <h1 class="member-dashboard-title">
                    @if($isPremium)
                        ⭐ Dashboard Premium
                    @elseif($isAgen)
                        🤝 Dashboard Agen
                    @else
                        👤 Dashboard Member
                    @endif
                </h1>

                <p class="member-dashboard-subtitle">
                    IBEX RAINWEAR
                </p>

            </div>


            {{-- STATUS AKUN --}}

            @if($isPremium)

                <div class="account-status-badge account-status-premium">
                    ⭐ PREMIUM MEMBER
                </div>

            @elseif($isAgen)

                <div class="account-status-badge account-status-agen">
                    🤝 AGEN
                </div>

            @else

                <div class="account-status-badge account-status-member">
                    👤 MEMBER
                </div>

            @endif

        </div>


        {{-- ==================================================
             MAIN CARD
        ================================================== --}}

        <div class="member-dashboard-card">


            {{-- ==================================================
                 WELCOME
            ================================================== --}}

            <div class="member-welcome {{ $isPremium ? 'premium-welcome' : '' }}">

                @if($isPremium)

                    <h2 class="member-welcome-title">
                        ⭐ Selamat datang kembali, {{ $displayName }}!
                    </h2>

                    <p class="member-welcome-text">
                        Akun kamu sekarang adalah
                        <span class="premium-highlight">
                            IBEX PREMIUM
                        </span>.
                        Nikmati berbagai keuntungan eksklusif untuk Premium Member.
                    </p>

                @elseif($isAgen)

                    <h2 class="member-welcome-title">
                        🤝 Selamat datang, {{ $displayName }}!
                    </h2>

                    <p class="member-welcome-text">
                        Kamu login sebagai
                        <strong>Agen IBEX Rainwear</strong>.
                    </p>

                @else

                    <h2 class="member-welcome-title">
                        Selamat datang, {{ $displayName }}!
                    </h2>

                    <p class="member-welcome-text">
                        Kamu login sebagai
                        <strong>Member IBEX Rainwear</strong>.
                    </p>

                @endif

            </div>


            {{-- ==================================================
                 PREMIUM STATUS
            ================================================== --}}

            @if($isPremium && $activeMembership)

                <div class="premium-status-card">

                    <div class="premium-status-top">

                        <div>

                            <h2 class="premium-status-title">
                                ⭐ IBEX PREMIUM
                            </h2>

                            <p class="premium-status-description">
                                Membership Premium kamu sedang aktif.
                            </p>

                        </div>

                        <div class="premium-star">
                            ⭐
                        </div>

                    </div>


                    <div class="premium-status-info">

                        <div class="premium-info-box">

                            <span class="premium-info-label">
                                Paket
                            </span>

                            <span class="premium-info-value">
                                {{ $activeMembership->plan }}
                            </span>

                        </div>


                        <div class="premium-info-box">

                            <span class="premium-info-label">
                                Aktif Sampai
                            </span>

                            <span class="premium-info-value">
                                {{ $premiumExpiredAt?->format('d M Y') ?? '-' }}
                            </span>

                        </div>


                        <div class="premium-info-box">

                            <span class="premium-info-label">
                                Sisa Masa Aktif
                            </span>

                            <span class="premium-info-value">
                                {{ $premiumRemainingDays }} Hari
                            </span>

                        </div>

                    </div>


                    {{-- ==================================================
                         BENEFITS
                    ================================================== --}}

                    <div class="premium-benefits">

                        <span class="premium-benefit">
                            ✓ Diskon 10%
                        </span>

                        <span class="premium-benefit">
                            ✓ Akses Cuci Gudang
                        </span>

                        <span class="premium-benefit">
                            ✓ Premium Member
                        </span>

                        <span class="premium-benefit">
                            ✓ Membership Aktif
                        </span>

                    </div>

                </div>

            @endif


            {{-- ==================================================
                 CONTENT GRID
            ================================================== --}}

            <div class="member-dashboard-grid">


                {{-- ==================================================
                     INFORMASI AKUN
                ================================================== --}}

                <div class="member-box">

                    <h2 class="member-box-title">
                        📊 Informasi Akun
                    </h2>

                    <hr>


                    <div class="account-info-row">

                        <span class="account-info-label">
                            Nama
                        </span>

                        <span class="account-info-value">
                            {{ $displayName }}
                        </span>

                    </div>


                    <div class="account-info-row">

                        <span class="account-info-label">
                            Email
                        </span>

                        <span class="account-info-value">
                            {{ $user->email }}
                        </span>

                    </div>


                    <div class="account-info-row">

                        <span class="account-info-label">
                            Status
                        </span>

                        <span class="account-info-value">

                            @if($isPremium)

                                ⭐ Premium

                            @elseif($isAgen)

                                🤝 Agen

                            @else

                                👤 Member

                            @endif

                        </span>

                    </div>


                    <div class="account-info-row">

                        <span class="account-info-label">
                            Total Belanja
                        </span>

                        <span class="account-info-value">
                            Rp {{ number_format((float) $user->total_spent, 0, ',', '.') }}
                        </span>

                    </div>


                    <div class="account-info-row">

                        <span class="account-info-label">
                            Diskon
                        </span>

                        <span class="account-info-value">
                            {{ $user->getDiscount() }}%
                        </span>

                    </div>


                    @if($isPremium)

                        <div class="account-info-row">

                            <span class="account-info-label">
                                Premium Sampai
                            </span>

                            <span class="account-info-value">
                                {{ $premiumExpiredAt?->format('d M Y') ?? '-' }}
                            </span>

                        </div>

                    @endif

                </div>


                {{-- ==================================================
                     MENU
                ================================================== --}}

                <div class="member-box">

                    <h2 class="member-box-title">
                        🛍️ Menu Member
                    </h2>

                    <hr>


                    <div class="member-menu">


                        {{-- PRODUK --}}

                        <a
                            href="{{ route('new') }}"
                            class="member-menu-button"
                        >
                            🛍️ Lihat Produk
                        </a>


                        {{-- CUCI GUDANG PREMIUM / AGEN --}}

                        @if($user->canAccessCuciGudang())

                            <a
                                href="{{ route('cuci-gudang') }}"
                                class="member-menu-button premium-button"
                            >
                                ⭐ Cuci Gudang
                            </a>

                        @endif


                        {{-- UPGRADE UNTUK MEMBER --}}

                        @if(!$isPremium && !$isAgen)

                            <a
                                href="{{ route('premium.upgrade') }}"
                                class="member-menu-button premium-button"
                            >
                                ⭐ Upgrade ke Premium
                            </a>

                        @endif


                        {{-- DASHBOARD UTAMA --}}

                        <a
                            href="{{ route('home') }}"
                            class="member-menu-button"
                        >
                            🏠 Kembali ke Home
                        </a>

                    </div>

                </div>

            </div>


            {{-- ==================================================
                 UPGRADE MEMBER BIASA
            ================================================== --}}

            @if(!$isPremium && !$isAgen)

                <div class="upgrade-box">

                    <h2 class="upgrade-box-title">
                        ⭐ Dapatkan IBEX Premium
                    </h2>

                    <p class="upgrade-box-text">
                        Upgrade ke Premium dengan harga
                        <strong>Rp10.000</strong>
                        dan dapatkan akses eksklusif selama
                        <strong>8 bulan</strong>.
                    </p>

                    <a
                        href="{{ route('premium.upgrade') }}"
                        class="upgrade-button"
                    >
                        UPGRADE TO PREMIUM
                    </a>

                </div>

            @endif


        </div>

    </div>

</div>

@endsection