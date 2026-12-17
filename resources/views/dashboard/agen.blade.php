
@extends('layouts.app')

@section('title', 'Dashboard Agen - IBEX Rainwear')

@section('content')
<div class="agent-dashboard">

    {{-- HEADER --}}
    <div class="agent-dashboard-header">
        <div>
            <span class="agent-eyebrow">IBEX RAINWEAR / AGENT AREA</span>
            <h1>Dashboard Agen</h1>
            <p>Kelola stok dan pembelian produk Anda dengan mudah.</p>
        </div>

        <div class="agent-header-badge">
            <span class="agent-status-dot"></span>
            Akun Agen
        </div>
    </div>

    {{-- WELCOME BANNER --}}
    <section class="agent-welcome">
        <div class="agent-welcome-content">
            <span class="agent-welcome-label">SELAMAT DATANG KEMBALI</span>

            <h2>
                Halo,
                {{ auth()->user()->first_name ?: auth()->user()->name }}!
            </h2>

            <p>
                Selamat datang di pusat pengelolaan Agen IBEX Rainwear.
                Kelola stok, lakukan pembelian, dan pantau transaksi Anda
                bersama IBEX.
            </p>

            <div class="agent-welcome-note">
                <span class="agent-welcome-line"></span>
                <span>Your Business, Your Way.</span>
            </div>
        </div>

        <div class="agent-welcome-decoration">
            <span>IBEX</span>
            <small>RAINWEAR</small>
        </div>
    </section>

    {{-- MENU UTAMA AGEN --}}
    <section class="agent-section">
        <div class="agent-section-heading">
            <div>
                <span class="agent-section-label">AGENT CENTER</span>
                <h3>Fitur Agen</h3>
                <p>Semua kebutuhan pengelolaan keagenan Anda dalam satu tempat.</p>
            </div>
        </div>

        <div class="agent-menu-grid">

            {{-- STOK SAYA --}}
            <a href="{{ route('agent.stocks.index') }}"
               class="agent-menu-card agent-menu-card-link"
               aria-label="Buka Stok Saya">

                <div class="agent-menu-icon">
                    <i class="bi bi-boxes"></i>
                </div>

                <div class="agent-menu-content">
                    <h4>Stok Saya</h4>
                    <p>
                        Lihat stok produk yang sudah menjadi milik Anda
                        setelah pembayaran berhasil.
                    </p>
                </div>

                <span class="agent-menu-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </a>

            {{-- BELANJA PRODUK --}}
            <a href="{{ route('new') }}"
               class="agent-menu-card agent-menu-card-link"
               aria-label="Belanja Produk">

                <div class="agent-menu-icon">
                    <i class="bi bi-bag-check"></i>
                </div>

                <div class="agent-menu-content">
                    <h4>Belanja Produk</h4>
                    <p>
                        Temukan produk IBEX dan lakukan pembelian
                        dengan harga khusus Agen.
                    </p>
                </div>

                <span class="agent-menu-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </a>

            {{-- RIWAYAT PEMBELIAN --}}
            <a href="{{ route('orders.index') }}"
               class="agent-menu-card agent-menu-card-link"
               aria-label="Riwayat Pembelian">

                <div class="agent-menu-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="agent-menu-content">
                    <h4>Riwayat Pembelian</h4>
                    <p>
                        Periksa daftar pesanan, pembayaran,
                        dan status transaksi Anda dengan IBEX.
                    </p>
                </div>

                <span class="agent-menu-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </a>

            {{-- PROFIL TOKO --}}
            <a href="{{ route('profile.edit') }}"
               class="agent-menu-card agent-menu-card-link"
               aria-label="Profil Toko">

                <div class="agent-menu-icon">
                    <i class="bi bi-shop-window"></i>
                </div>

                <div class="agent-menu-content">
                    <h4>Profil Toko</h4>
                    <p>
                        Lihat dan kelola informasi profil
                        serta identitas akun keagenan Anda.
                    </p>
                </div>

                <span class="agent-menu-arrow">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </a>

        </div>
    </section>

    {{-- KALKULATOR KEUNTUNGAN PRIBADI --}}
    <section class="agent-section agent-calculator-section">

        <div class="agent-section-heading">
            <div>
                <span class="agent-section-label">PERSONAL TOOL</span>
                <h3>Kalkulator Keuntungan</h3>
                <p>
                    Hitung sendiri estimasi selisih harga berdasarkan
                    rencana penjualan Anda.
                </p>
            </div>
        </div>

        <div class="agent-calculator">

            <div class="agent-calculator-info">
                <div class="agent-calculator-icon">
                    <i class="bi bi-calculator"></i>
                </div>

                <h4>Simulasi Bisnis Anda</h4>

                <p>
                    Masukkan harga beli dan perkiraan harga jual.
                    Hasil perhitungan ini hanya untuk referensi pribadi
                    dan tidak dikirim atau disimpan oleh IBEX.
                </p>

                <div class="agent-calculator-privacy">
                    <i class="bi bi-shield-check"></i>
                    Perhitungan pribadi Agen
                </div>
            </div>

            <div class="agent-calculator-form">

                <div class="agent-calc-field">
                    <label for="agent-buy-price">
                        Harga Beli per Pcs (Rp)
                    </label>

                    <input
                        type="number"
                        id="agent-buy-price"
                        min="0"
                        step="100"
                        placeholder="Contoh: 100000"
                        inputmode="numeric"
                    >
                </div>

                <div class="agent-calc-field">
                    <label for="agent-sell-price">
                        Rencana Harga Jual per Pcs (Rp)
                    </label>

                    <input
                        type="number"
                        id="agent-sell-price"
                        min="0"
                        step="100"
                        placeholder="Contoh: 150000"
                        inputmode="numeric"
                    >
                </div>

                <div class="agent-calc-field">
                    <label for="agent-quantity">
                        Jumlah Produk (Pcs)
                    </label>

                    <input
                        type="number"
                        id="agent-quantity"
                        min="1"
                        step="1"
                        value="1"
                        inputmode="numeric"
                    >
                </div>

                <button
                    type="button"
                    class="agent-calc-button"
                    id="agent-calculate-button"
                >
                    <i class="bi bi-calculator"></i>
                    Hitung Estimasi
                </button>

                <div
                    class="agent-calc-result"
                    id="agent-calc-result"
                    aria-live="polite"
                    hidden
                >
                    <span class="agent-calc-result-label">
                        ESTIMASI SELISIH TOTAL
                    </span>

                    <strong id="agent-calc-total">Rp0</strong>

                    <div class="agent-calc-result-detail">
                        <span>Selisih per pcs</span>
                        <strong id="agent-calc-per-piece">Rp0</strong>
                    </div>

                    <p id="agent-calc-description"></p>
                </div>

            </div>
        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="agent-information">
        <div class="agent-information-icon">
            <i class="bi bi-info-circle"></i>
        </div>

        <div>
            <h4>Informasi Keagenan IBEX</h4>

            <p>
                IBEX Rainwear mencatat transaksi pembelian dan stok
                produk yang dimiliki Agen. Penjualan kembali, penentuan
                harga jual, pelanggan, omzet, serta keuntungan merupakan
                hak dan tanggung jawab masing-masing Agen.
            </p>
        </div>
    </section>

</div>
@endsection

@push('styles')
<link
    rel="stylesheet"
    href="{{ asset('css/dashboard-agen.css') }}?v={{ filemtime(public_path('css/dashboard-agen.css')) }}"
>

<style>
    .agent-menu-card-link {
        display: flex;
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        position: relative;
        -webkit-tap-highlight-color: transparent;
    }

    .agent-menu-card-link:hover {
        color: inherit;
        text-decoration: none;
    }

    .agent-menu-card-link:focus-visible {
        outline: 2px solid #d71920;
        outline-offset: 4px;
    }

    .agent-menu-card-link .agent-menu-arrow {
        transition: transform .2s ease;
    }

    .agent-menu-card-link:hover .agent-menu-arrow {
        transform: translate(3px, -3px);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buyInput = document.getElementById('agent-buy-price');
    const sellInput = document.getElementById('agent-sell-price');
    const quantityInput = document.getElementById('agent-quantity');
    const calculateButton = document.getElementById('agent-calculate-button');

    const resultBox = document.getElementById('agent-calc-result');
    const totalOutput = document.getElementById('agent-calc-total');
    const perPieceOutput = document.getElementById('agent-calc-per-piece');
    const descriptionOutput = document.getElementById('agent-calc-description');

    if (!buyInput || !sellInput || !quantityInput || !calculateButton) {
        return;
    }

    const rupiah = function (value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(value);
    };

    calculateButton.addEventListener('click', function () {
        const buyPrice = Number(buyInput.value);
        const sellPrice = Number(sellInput.value);
        const quantity = Number(quantityInput.value);

        if (
            buyInput.value === '' ||
            sellInput.value === '' ||
            buyPrice < 0 ||
            sellPrice < 0 ||
            !Number.isInteger(quantity) ||
            quantity < 1
        ) {
            alert('Mohon isi harga beli, harga jual, dan jumlah produk dengan benar.');
            return;
        }

        const difference = sellPrice - buyPrice;
        const total = difference * quantity;

        totalOutput.textContent = rupiah(total);
        perPieceOutput.textContent = rupiah(difference);

        if (difference > 0) {
            descriptionOutput.textContent =
                'Simulasi menunjukkan selisih positif. Ini bukan keuntungan aktual.';
        } else if (difference < 0) {
            descriptionOutput.textContent =
                'Harga jual yang direncanakan lebih rendah dari harga beli.';
        } else {
            descriptionOutput.textContent =
                'Harga jual sama dengan harga beli.';
        }

        resultBox.hidden = false;
        resultBox.classList.toggle('is-negative', total < 0);
    });
});
</script>
@endpush
