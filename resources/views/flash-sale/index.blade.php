@extends('layouts.app')

@section('title', 'Flash Sale - IBEX Rainwear')

@push('styles')
    @vite('resources/css/flash-sale.css')
@endpush

@section('content')
    @php
        use Illuminate\Support\Carbon;
        use Illuminate\Support\Facades\Storage;

        /*
        |--------------------------------------------------------------------------
        | COUNTDOWN GLOBAL
        |--------------------------------------------------------------------------
        | Menggunakan jadwal akhir promo aktif yang paling dekat.
        */
        $activeProducts = $products->filter(function ($product) {
            return !empty($product->flash_sale_active)
                && !empty($product->flash_sale_end)
                && (float) ($product->flash_sale_price ?? 0) > 0
                && (int) ($product->flash_sale_stock ?? 0) > 0;
        });

        $nearestEnd = $activeProducts
            ->map(fn ($product) => Carbon::parse($product->flash_sale_end))
            ->sort()
            ->first();

        $globalEnd = $nearestEnd?->timestamp;
    @endphp

    <main class="ibex-flashsale">

        {{-- HERO FLASH SALE --}}
        <section class="flashsale-hero">
            <div class="flashsale-hero-copy">
                <p class="flashsale-eyebrow">PROMO TERBATAS</p>

                <h1>
                    <span>ϟ</span> FLASH <em>SALE</em>
                </h1>

                <p>Eksklusif untuk Member Premium</p>
            </div>

            <div class="flashsale-countdown-panel">
                <p class="countdown-title">Berakhir dalam:</p>

                <div
                    class="countdown-grid"
                    data-countdown
                    @if ($globalEnd)
                        data-end="{{ $globalEnd }}"
                    @endif
                >
                    <div class="countdown-unit">
                        <strong data-days>00</strong>
                        <span>Hari</span>
                    </div>

                    <div class="countdown-unit">
                        <strong data-hours>00</strong>
                        <span>Jam</span>
                    </div>

                    <div class="countdown-unit">
                        <strong data-minutes>00</strong>
                        <span>Menit</span>
                    </div>

                    <div class="countdown-unit">
                        <strong data-seconds>00</strong>
                        <span>Detik</span>
                    </div>
                </div>

                <p class="countdown-message" data-countdown-message></p>
            </div>
        </section>

        {{-- DAFTAR PRODUK --}}
        <section class="flashsale-products-section">

            <div class="flashsale-section-heading">
                <div>
                    <p class="flashsale-eyebrow">PENAWARAN SPESIAL</p>
                    <h2>Produk Flash Sale</h2>
                </div>

                <span class="flashsale-product-count">
                    {{ $products->count() }} produk
                </span>
            </div>

            {{-- NOTIFIKASI SUKSES --}}
            @if (session('success'))
                <div class="flashsale-alert">
                    {{ session('success') }}
                </div>
            @endif

            {{-- PRODUK KOSONG --}}
            @if ($products->isEmpty())
                <div class="flashsale-empty">
                    <div class="flashsale-empty-icon">ϟ</div>

                    <h3>Belum ada Flash Sale aktif</h3>

                    <p>
                        Produk akan ditampilkan di sini saat admin
                        mengaktifkan promo Flash Sale.
                    </p>

                    <a href="{{ route('home') }}" class="flashsale-button">
                        Kembali ke Beranda
                    </a>
                </div>
            @else

                {{-- GRID PRODUK --}}
                <div class="flashsale-product-grid">

                    @foreach ($products as $product)

                        @php
                            /*
                            |--------------------------------------------------------------------------
                            | STOK FLASH SALE
                            |--------------------------------------------------------------------------
                            | Stok promo berdiri sendiri dan tidak menggunakan
                            | stok reguler sebagai fallback.
                            */
                            $promoStock = max(
                                0,
                                (int) ($product->flash_sale_stock ?? 0)
                            );

                            $stockPercent = $promoStock > 0 ? 100 : 0;

                            /*
                            |--------------------------------------------------------------------------
                            | WAKTU AKHIR FLASH SALE
                            |--------------------------------------------------------------------------
                            */
                            $endTimestamp = $product->flash_sale_end
                                ? Carbon::parse($product->flash_sale_end)->timestamp
                                : null;

                            /*
                            |--------------------------------------------------------------------------
                            | HARGA FLASH SALE
                            |--------------------------------------------------------------------------
                            | Harga promo wajib berasal dari flash_sale_price.
                            | Harga pembanding menggunakan premium_price jika tersedia.
                            */
                            $flashPrice = (float) ($product->flash_sale_price ?? 0);

                            $comparisonPrice = (float) (
                                ($product->premium_price ?? 0) > 0
                                    ? $product->premium_price
                                    : ($product->price ?? 0)
                            );

                            /*
                            |--------------------------------------------------------------------------
                            | PERSENTASE DISKON
                            |--------------------------------------------------------------------------
                            */
                            $discountPercent = (
                                $comparisonPrice > 0 && $flashPrice > 0
                            )
                                ? max(
                                    0,
                                    (int) round(
                                        (
                                            ($comparisonPrice - $flashPrice)
                                            / $comparisonPrice
                                        ) * 100
                                    )
                                )
                                : 0;

                            /*
                            |--------------------------------------------------------------------------
                            | KETERSEDIAAN FLASH SALE
                            |--------------------------------------------------------------------------
                            */
                            $isFlashSaleAvailable = $flashPrice > 0
                                && $promoStock > 0
                                && !empty($product->flash_sale_active);

                            /*
                            |--------------------------------------------------------------------------
                            | GAMBAR PRODUK
                            |--------------------------------------------------------------------------
                            */
                            $imageExists = $product->image
                                && Storage::disk('public')->exists($product->image);
                        @endphp

                        <article class="flashsale-card">

                            {{-- GAMBAR PRODUK --}}
                            <div class="flashsale-image-wrap">

                                @if ($imageExists)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="flashsale-product-image"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flashsale-image-fallback">
                                        <span>IBEX</span>
                                        <small>Gambar belum tersedia</small>
                                    </div>
                                @endif

                                {{-- BADGE --}}
                                <span class="flashsale-badge">
                                    ϟ Flash Sale
                                </span>

                                <span class="flashsale-discount-badge">
                                    -{{ $discountPercent }}%
                                </span>

                                <span class="flashsale-premium-badge">
                                    ★ Premium
                                </span>

                            </div>

                            {{-- INFORMASI PRODUK --}}
                            <div class="flashsale-card-body">

                                <h3 class="flashsale-product-name">
                                    {{ $product->name }}
                                </h3>

                                {{-- HARGA --}}
                                <div class="flashsale-price-row">
                                    <strong>
                                        Rp {{ number_format($flashPrice, 0, ',', '.') }}
                                    </strong>

                                    @if (
                                        $comparisonPrice > $flashPrice
                                        && $comparisonPrice > 0
                                    )
                                        <del>
                                            Rp {{ number_format($comparisonPrice, 0, ',', '.') }}
                                        </del>
                                    @endif
                                </div>

                                {{-- COUNTDOWN PRODUK --}}
                                <div
                                    class="flashsale-card-countdown"
                                    data-countdown
                                    @if ($endTimestamp)
                                        data-end="{{ $endTimestamp }}"
                                    @endif
                                >
                                    <span>Berakhir dalam</span>

                                    <strong>
                                        <span data-days>00</span>d
                                        <span data-hours>00</span>j
                                        <span data-minutes>00</span>m
                                        <span data-seconds>00</span>dtk
                                    </strong>
                                </div>

                                {{-- STOK FLASH SALE --}}
                                <div class="flashsale-stock-row">
                                    <span>
                                        <i aria-hidden="true">▣</i>
                                        Stok Flash Sale
                                    </span>

                                    <strong>
                                        {{ $promoStock }} pcs
                                    </strong>
                                </div>

                                {{-- INDIKATOR STOK --}}
                                <div class="flashsale-stock-track">
                                    <span style="width: {{ $stockPercent }}%"></span>
                                </div>

                                {{-- TOMBOL DETAIL PRODUK --}}
                                @if (!$isFlashSaleAvailable)
                                    <button
                                        type="button"
                                        class="flashsale-button"
                                        disabled
                                    >
                                        {{ $flashPrice <= 0
                                            ? 'Harga Tidak Tersedia'
                                            : 'Stok Habis' }}
                                    </button>
                                @else
                                    <a
                                        href="{{ route('product.detail', [
                                            'product' => $product->slug,
                                            'purchase_type' => 'flash_sale',
                                        ]) }}"
                                        class="flashsale-button"
                                    >
                                        Lihat Produk <span>→</span>
                                    </a>
                                @endif

                            </div>
                        </article>

                    @endforeach

                </div>
            @endif

        </section>
    </main>

    {{-- COUNTDOWN JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countdowns = document.querySelectorAll('[data-countdown]');

            function pad(value) {
                return String(value).padStart(2, '0');
            }

            function updateCountdown(element) {
                const endTimestamp = Number(element.dataset.end);

                const message = element.querySelector(
                    '[data-countdown-message]'
                );

                if (!endTimestamp || Number.isNaN(endTimestamp)) {
                    element.classList.add('is-ended');

                    if (message) {
                        message.textContent = 'Jadwal berakhir belum tersedia.';
                    }

                    return;
                }

                const now = Math.floor(Date.now() / 1000);

                let remaining = Math.max(0, endTimestamp - now);

                const days = Math.floor(remaining / 86400);
                remaining %= 86400;

                const hours = Math.floor(remaining / 3600);
                remaining %= 3600;

                const minutes = Math.floor(remaining / 60);
                const seconds = remaining % 60;

                const values = {
                    days: pad(days),
                    hours: pad(hours),
                    minutes: pad(minutes),
                    seconds: pad(seconds),
                };

                Object.entries(values).forEach(function ([key, value]) {
                    const target = element.querySelector(
                        '[data-' + key + ']'
                    );

                    if (target) {
                        target.textContent = value;
                    }
                });

                if (endTimestamp <= now) {
                    element.classList.add('is-ended');

                    if (message) {
                        message.textContent = 'Flash Sale telah berakhir.';
                    }
                } else if (message) {
                    message.textContent = '';
                }
            }

            function tick() {
                countdowns.forEach(updateCountdown);
            }

            tick();

            window.setInterval(tick, 1000);
        });
    </script>
@endsection
