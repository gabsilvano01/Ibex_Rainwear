
@extends('layouts.app')

@section('title', $setting->title ?? 'IBEX Premium')

@section('content')
@php
    $benefits = is_array($setting->benefits ?? null) ? $setting->benefits : [];

    $price = (int) ($setting->price ?? 10000);
    $durationMonths = max(1, (int) ($setting->duration_months ?? 8));

    $primaryColor = $setting->primary_color ?? '#d71920';
    $secondaryColor = $setting->secondary_color ?? '#000000';
    $textColor = $setting->text_color ?? '#222222';
    $backgroundColor = $setting->background_color ?? '#ffffff';
@endphp

<section class="premium-page"
    style="
        --premium-primary: {{ $primaryColor }};
        --premium-secondary: {{ $secondaryColor }};
        --premium-text: {{ $textColor }};
        --premium-background: {{ $backgroundColor }};
    ">

    <div class="premium-container">

        {{-- HEADER HALAMAN --}}
        <div class="premium-header">
            <p class="premium-eyebrow">
                {{ $setting->eyebrow ?? 'IBEX RAINWEAR' }}
            </p>

            <h1>{{ $setting->title ?? 'IBEX PREMIUM' }}</h1>

            <p class="premium-description">
                {{ $setting->description ?? 'Upgrade akun kamu dan nikmati berbagai keuntungan eksklusif Premium IBEX Rainwear.' }}
            </p>
        </div>

        {{-- KARTU PREMIUM --}}
        <div class="premium-card">

            {{-- HEADER KARTU HITAM --}}
            <div class="premium-card-header">

                {{-- BANNER DI DALAM KARTU HITAM --}}
                @if (!empty($setting->banner_image))
                    <div class="premium-card-banner">
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::url($setting->banner_image) }}"
                            alt="{{ $setting->title ?? 'IBEX Premium' }}">
                    </div>
                @endif

                {{-- IKON BINTANG --}}
                <div class="premium-star">
                    <i class="bi bi-star-fill"></i>
                </div>

                <p class="premium-card-label">
                    {{ $setting->membership_label ?? 'PREMIUM MEMBERSHIP' }}
                </p>

                <h2>
                    {{ $setting->membership_name ?? 'IBEX Premium' }}
                </h2>

                {{-- HARGA --}}
                <div class="premium-price">
                    <span>Rp</span>
                    <strong>{{ number_format($price, 0, ',', '.') }}</strong>
                </div>

                {{-- DURASI --}}
                <p class="premium-duration">
                    Membership aktif selama
                    <strong>{{ $durationMonths }} bulan</strong>
                </p>

            </div>

            {{-- DAFTAR KEUNTUNGAN --}}
            <div class="premium-benefits">

                <h3>KEUNTUNGAN PREMIUM</h3>

                @forelse ($benefits as $benefit)
                    @php
                        $icon = $benefit['icon'] ?? 'bi-check-circle-fill';

                        $iconClass = str_starts_with($icon, 'bi ')
                            ? $icon
                            : 'bi ' . $icon;
                    @endphp

                    <div class="premium-benefit">

                        <div class="premium-benefit-icon">
                            <i class="{{ $iconClass }}"></i>
                        </div>

                        <div class="premium-benefit-text">
                            <strong>
                                {{ $benefit['title'] ?? 'Keuntungan Premium' }}
                            </strong>

                            <span>
                                {{ $benefit['description'] ?? '' }}
                            </span>
                        </div>

                    </div>
                @empty
                    <div class="premium-empty-benefits">
                        Informasi keuntungan Premium akan segera tersedia.
                    </div>
                @endforelse

            </div>

            {{-- RINGKASAN PEMBAYARAN --}}
            <div class="premium-summary">

                <div class="premium-summary-row">
                    <span>
                        {{ $setting->membership_name ?? 'Premium Membership' }}
                    </span>

                    <strong>
                        Rp{{ number_format($price, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="premium-summary-row">
                    <span>Masa aktif</span>

                    <strong>{{ $durationMonths }} Bulan</strong>
                </div>

            </div>

            {{-- TOMBOL UPGRADE --}}
            <div class="premium-action">

                <form action="{{ route('premium.upgrade.payment') }}" method="POST">
                    @csrf

                    <button type="submit" class="premium-button">
                        <i class="bi bi-credit-card-fill"></i>

                        {{ $setting->button_text ?? 'UPGRADE SEKARANG' }}
                    </button>
                </form>

                <p class="premium-secure">
                    <i class="bi bi-lock-fill"></i>
                    Pembayaran diproses melalui halaman pembayaran IBEX.
                </p>

            </div>

        </div>

        {{-- KEMBALI KE HOME --}}
        <div class="premium-back">
            <a href="{{ route('home') }}">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Home
            </a>
        </div>

    </div>
</section>
@endsection


@push('styles')
<style>
    /* =========================================
       PREMIUM PAGE
    ========================================= */

    .premium-page {
        width: 100%;
        min-height: calc(100vh - 100px);
        padding: 60px 20px 80px;
        background: var(--premium-background, #fff);
        color: var(--premium-text, #222);
        font-family: 'Montserrat', sans-serif;
    }

    .premium-container {
        width: 100%;
        max-width: 720px;
        margin: 0 auto;
    }


    /* =========================================
       HEADER HALAMAN
    ========================================= */

    .premium-header {
        margin-bottom: 32px;
        text-align: center;
    }

    .premium-eyebrow {
        margin: 0 0 10px;
        color: var(--premium-primary, #e31b23);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .premium-header h1 {
        margin: 0 0 12px;
        color: var(--premium-text, #111);
        font-size: 32px;
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.5px;
    }

    .premium-description {
        max-width: 560px;
        margin: 0 auto;
        color: #666;
        font-size: 14px;
        line-height: 1.7;
    }


    /* =========================================
       KARTU PREMIUM
    ========================================= */

    .premium-card {
        width: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 4px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
    }

    .premium-card-header {
        padding: 34px 30px 30px;
        text-align: center;
        background: var(--premium-secondary, #111);
        color: #fff;
        overflow: hidden;
    }


    /* =========================================
       BANNER DI DALAM KARTU PREMIUM
    ========================================= */

    .premium-card-banner {
        width: calc(100% + 60px);
        margin: -34px -30px 25px;
        overflow: hidden;
        background: var(--premium-secondary, #111);
    }

    .premium-card-banner img {
        display: block;
        width: 100%;
        max-height: 230px;
        object-fit: cover;
        object-position: center;
    }


    /* =========================================
       IKON BINTANG
    ========================================= */

    .premium-star {
        width: 54px;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .premium-star i {
        color: #fff;
        font-size: 22px;
    }


    /* =========================================
       INFORMASI MEMBERSHIP
    ========================================= */

    .premium-card-label {
        margin: 0 0 8px;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .premium-card-header h2 {
        margin: 0 0 12px;
        color: #fff;
        font-size: 25px;
        font-weight: 700;
    }

    .premium-price {
        display: flex;
        align-items: baseline;
        justify-content: center;
        gap: 5px;
        margin-bottom: 8px;
    }

    .premium-price span {
        color: #fff;
        font-size: 15px;
        font-weight: 700;
    }

    .premium-price strong {
        color: #fff;
        font-size: 42px;
        line-height: 1;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .premium-duration {
        margin: 0;
        color: rgba(255, 255, 255, .78);
        font-size: 12px;
    }

    .premium-duration strong {
        color: #fff;
        font-weight: 700;
    }


    /* =========================================
       KEUNTUNGAN PREMIUM
    ========================================= */

    .premium-benefits {
        padding: 30px;
    }

    .premium-benefits h3 {
        margin: 0 0 20px;
        color: #111;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .premium-benefit {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .premium-benefit:first-of-type {
        padding-top: 5px;
    }

    .premium-benefit:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .premium-benefit-icon {
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        background: var(--premium-secondary, #111);
    }

    .premium-benefit-icon i {
        color: #fff;
        font-size: 15px;
    }

    .premium-benefit-text {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding-top: 1px;
    }

    .premium-benefit-text strong {
        color: #111;
        font-size: 12px;
        font-weight: 700;
    }

    .premium-benefit-text span {
        color: #777;
        font-size: 11px;
        line-height: 1.5;
    }

    .premium-empty-benefits {
        color: #777;
        font-size: 12px;
    }


    /* =========================================
       RINGKASAN PEMBAYARAN
    ========================================= */

    .premium-summary {
        padding: 22px 30px;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        background: #fafafa;
    }

    .premium-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 6px 0;
    }

    .premium-summary-row span {
        color: #666;
        font-size: 11px;
    }

    .premium-summary-row strong {
        color: #111;
        font-size: 12px;
        font-weight: 700;
    }


    /* =========================================
       TOMBOL PEMBAYARAN
    ========================================= */

    .premium-action {
        padding: 24px 30px 28px;
        text-align: center;
    }

    .premium-action form {
        width: 100%;
        margin: 0;
    }

    .premium-button {
        width: 100%;
        min-height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 14px 20px;
        border: 0;
        border-radius: 0;
        background: var(--premium-primary, #e31b23);
        color: #fff;
        font-family: 'Montserrat', sans-serif;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .premium-button:hover {
        filter: brightness(.9);
        transform: translateY(-1px);
    }

    .premium-button i {
        font-size: 14px;
    }

    .premium-secure {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 13px 0 0;
        color: #888;
        font-size: 10px;
    }

    .premium-secure i {
        font-size: 11px;
    }


    /* =========================================
       KEMBALI KE HOME
    ========================================= */

    .premium-back {
        padding-top: 25px;
        text-align: center;
    }

    .premium-back a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #555;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: color .2s ease;
    }

    .premium-back a:hover {
        color: var(--premium-primary, #e31b23);
    }


    /* =========================================
       RESPONSIVE MOBILE
    ========================================= */

    @media (max-width: 767px) {

        .premium-page {
            padding: 40px 15px 60px;
        }

        .premium-header h1 {
            font-size: 26px;
        }

        .premium-description {
            font-size: 13px;
        }

        .premium-card-header {
            padding: 28px 20px;
        }

        .premium-card-banner {
            width: calc(100% + 40px);
            margin: -28px -20px 22px;
        }

        .premium-card-banner img {
            max-height: 180px;
        }

        .premium-price strong {
            font-size: 36px;
        }

        .premium-benefits {
            padding: 24px 20px;
        }

        .premium-summary {
            padding: 20px;
        }

        .premium-action {
            padding: 22px 20px 24px;
        }
    }
</style>
@endpush
