@extends('layouts.app')

@section('content')

@php

    use Illuminate\Support\Str;

    $checkoutItems = $checkoutItems ?? collect();

    $subtotal = (float) ($subtotal ?? 0);

    $checkoutMode = $checkoutMode ?? 'direct';

    $selectedSlugs = $selectedSlugs ?? [];

    $provinces = $provinces ?? [];

    $checkoutUser = auth()->user();

    // Nilai lama dari form diprioritaskan; jika tidak ada, gunakan alamat profil.
    $selectedProvince = old(
        'destination_province',
        $checkoutUser->shipping_province ?? ''
    );

    $selectedCity = old(
        'destination_city',
        $checkoutUser->shipping_city ?? ''
    );

    $isAgent = false;

    if ($checkoutUser) {

        if (method_exists($checkoutUser, 'isAgen')) {

            $isAgent = (bool) $checkoutUser->isAgen();

        } elseif (method_exists($checkoutUser, 'isAgent')) {

            $isAgent = (bool) $checkoutUser->isAgent();

        } else {

            $isAgent = in_array(strtolower((string) ($checkoutUser->role ?? '')), ['agent', 'agen'], true);

        }

    }



    $pcsPerBagService = app(\App\Services\ProductPurchaseService::class);

    $totalUnits = (int) $checkoutItems->sum(fn ($item) => (int) ($item['quantity'] ?? 0));

    $totalPieces = (int) $checkoutItems->sum(function ($item) use ($isAgent, $pcsPerBagService) {

        $qty = (int) ($item['quantity'] ?? 0);

        return $isAgent ? $qty * $pcsPerBagService->getPcsPerBag($item['product']) : $qty;

    });

    // Diskon berlaku untuk semua Agen berdasarkan persentase yang
    // ditetapkan pada data masing-masing Agen, tanpa memeriksa flag lama.
    $agentDiscountPercentage = $isAgent
        ? $pcsPerBagService->getAgentDiscountPercentage($checkoutUser)
        : 0.0;

    // Gunakan harga dasar agent_price untuk subtotal sebelum diskon.
    // Diskon dihitung satu kali dari total seluruh item, sama seperti store().
    $agentSubtotalBeforeDiscount = $isAgent
        ? (float) $checkoutItems->sum(function ($item) {
            $product = $item['product'];
            $quantityPcs = (int) ($item['quantity_pcs'] ?? 0);

            return (float) $product->getAgentOriginalPrice() * $quantityPcs;
        })
        : $subtotal;

    $agentDiscountAmount = $isAgent
        ? round($agentSubtotalBeforeDiscount * ($agentDiscountPercentage / 100), 2)
        : 0.0;

    $agentSubtotalAfterDiscount = $isAgent
        ? max(0, $agentSubtotalBeforeDiscount - $agentDiscountAmount)
        : $subtotal;

@endphp



<style>

    .ibex-checkout {

        --ibex-red: #e52421;

        --ibex-red-dark: #c91d1a;

        --ibex-ink: #17191f;

        --ibex-muted: #667085;

        --ibex-border: #e5e7eb;

        --ibex-soft: #f8fafc;

        max-width: 1320px;

        margin: 0 auto;

        padding: 28px 24px 64px;

        color: var(--ibex-ink);

        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;

    }

    .ibex-checkout *, .ibex-checkout *::before, .ibex-checkout *::after { box-sizing: border-box; }

    .ibex-checkout a { color: inherit; }

    .ibex-back-top {

        display:inline-flex;

        align-items:center;

        gap:9px;

        margin:0 0 10px;

        padding:8px 12px;

        border:1px solid #d9dee7;

        border-radius:9px;

        background:#fff;

        color:#303642;

        font-size:13px;

        font-weight:700;

        text-decoration:none;

        transition:background .15s, border-color .15s, transform .15s;

    }

    .ibex-back-top:hover {

        background:#f8fafc;

        border-color:#b8c0cc;

        transform:translateX(-2px);

    }

    .ibex-back-top .ibex-back-arrow {

        color:var(--ibex-red);

        font-size:17px;

        line-height:1;

    }

    .ibex-breadcrumb { display:flex; flex-wrap:wrap; gap:9px; align-items:center; color:var(--ibex-muted); font-size:13px; margin-bottom:10px; }

    .ibex-breadcrumb span:last-child { color:var(--ibex-red); font-weight:700; }

    .ibex-checkout-top { display:grid; grid-template-columns:minmax(0,1fr) auto; align-items:start; gap:28px; padding-bottom:14px; margin-bottom:16px; border-bottom:1px solid var(--ibex-border); }

    .ibex-checkout-title { min-width:0; padding-top:17px; }

    .ibex-checkout-navigation { display:flex; flex-direction:column; align-items:flex-end; gap:18px; min-width:0; }

    .ibex-checkout-navigation .ibex-breadcrumb { margin:0; justify-content:flex-end; }

    .ibex-checkout-navigation .ibex-steps { padding:0; }

    .ibex-eyebrow { color:var(--ibex-red); font-size:11px; font-weight:800; letter-spacing:1.8px; text-transform:uppercase; }

    .ibex-checkout h1 { margin:5px 0 7px; font-size:clamp(28px, 3vw, 36px); letter-spacing:-1px; line-height:1.15; }

    .ibex-checkout-intro { margin:0; color:var(--ibex-muted); font-size:14px; line-height:1.6; }

    .ibex-steps { display:flex; align-items:center; gap:10px; flex-shrink:0; padding-bottom:3px; color:var(--ibex-muted); font-size:12px; }

    .ibex-step { display:flex; align-items:center; gap:7px; white-space:nowrap; }

    .ibex-step-number { display:grid; place-items:center; width:28px; height:28px; border:1px solid #cbd5e1; border-radius:50%; font-weight:700; }

    .ibex-step.active { color:var(--ibex-ink); font-weight:700; }

    .ibex-step.active .ibex-step-number { color:white; background:var(--ibex-red); border-color:var(--ibex-red); }

    .ibex-step-line { width:26px; height:1px; background:#d7dce3; }

    .ibex-alert { padding:13px 16px; margin-bottom:18px; border-radius:10px; font-size:13px; line-height:1.6; }

    .ibex-alert.error { background:#fff1f0; border:1px solid #fecaca; color:#991b1b; }

    .ibex-alert.success { background:#ecfdf3; border:1px solid #bbf7d0; color:#166534; }

    .ibex-layout { display:grid; grid-template-columns:minmax(0, 1fr) 390px; gap:24px; align-items:start; }

    .ibex-main { display:grid; gap:16px; min-width:0; }

    .ibex-card { min-width:0; padding:22px 24px; border:1px solid var(--ibex-border); border-radius:14px; background:#fff; box-shadow:0 4px 18px rgba(15,23,42,.035); }

    .ibex-card-heading { display:flex; align-items:center; gap:11px; padding-bottom:16px; margin-bottom:16px; border-bottom:1px solid #edf0f3; }

    .ibex-heading-icon { display:grid; place-items:center; flex:0 0 32px; width:32px; height:32px; color:var(--ibex-red); background:#fff1f1; border-radius:9px; font-size:17px; font-weight:800; }

    .ibex-card-heading h2 { margin:0; font-size:18px; letter-spacing:-.3px; }

    .ibex-card-heading p { margin:4px 0 0; color:var(--ibex-muted); font-size:12px; }

    .ibex-product { display:grid; grid-template-columns:118px minmax(0,1fr) auto; gap:18px; align-items:center; }

    .ibex-product-image { width:118px; height:132px; display:grid; place-items:center; overflow:hidden; background:#f8fafc; border:1px solid #edf0f3; border-radius:10px; }

    .ibex-product-image img { width:100%; height:100%; object-fit:contain; }

    .ibex-product-name { margin:0 0 7px; font-size:15px; line-height:1.45; font-weight:750; }

    .ibex-role-tag { display:inline-flex; align-items:center; margin-left:7px; padding:4px 8px; color:#b91c1c; background:#fff0f0; border-radius:999px; font-size:10px; font-weight:800; vertical-align:middle; }

    .ibex-product-price { margin-bottom:7px; color:var(--ibex-red); font-size:18px; font-weight:800; }

    .ibex-product-meta { display:grid; gap:4px; color:var(--ibex-muted); font-size:12px; line-height:1.5; }

    .ibex-line-total { text-align:right; white-space:nowrap; font-size:16px; font-weight:800; }

    .ibex-line-total small { display:block; margin-top:5px; color:var(--ibex-muted); font-size:11px; font-weight:500; }

    .ibex-field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; }

    .ibex-field { min-width:0; margin-bottom:16px; }

    .ibex-field:last-child { margin-bottom:0; }

    .ibex-field.full { grid-column:1/-1; }

    .ibex-field label { display:block; margin-bottom:7px; font-size:12px; font-weight:750; color:#303642; }

    .ibex-field input, .ibex-field textarea, .ibex-field select { display:block; width:100%; min-height:44px; padding:11px 12px; border:1px solid #d7dce3; border-radius:8px; background:#fff; color:var(--ibex-ink); font:inherit; font-size:13px; outline:none; transition:border-color .15s, box-shadow .15s; }

    .ibex-field textarea { min-height:86px; resize:vertical; }

    .ibex-field input:focus, .ibex-field textarea:focus, .ibex-field select:focus { border-color:var(--ibex-red); box-shadow:0 0 0 3px rgba(229,36,33,.09); }

    .ibex-field input::placeholder, .ibex-field textarea::placeholder { color:#98a2b3; }

    .ibex-field-error { display:block; margin-top:5px; color:#b91c1c; font-size:11px; }

    .ibex-shipping-banner { display:flex; align-items:center; gap:13px; padding:15px; border:1px solid #bbf7d0; border-radius:10px; background:#f0fdf4; }

    .ibex-shipping-icon { display:grid; place-items:center; flex:0 0 36px; width:36px; height:36px; color:#15803d; background:#dcfce7; border-radius:10px; font-size:18px; }

    .ibex-shipping-copy { flex:1; min-width:0; }

    .ibex-shipping-copy strong { display:block; margin-bottom:3px; color:#166534; font-size:13px; }

    .ibex-shipping-copy span { display:block; color:#4b6354; font-size:12px; line-height:1.5; }

    .ibex-shipping-price { text-align:right; white-space:nowrap; color:#166534; font-size:16px; font-weight:800; }

    .ibex-shipping-price small { display:block; font-size:10px; font-weight:600; }

    .ibex-shipping-estimate { margin-top:12px; padding:12px 14px; border:1px solid #e8edf3; border-radius:9px; background:#fafbfc; color:var(--ibex-muted); font-size:12px; line-height:1.6; }

    .ibex-summary-column { position:sticky; top:100px; display:grid; gap:14px; min-width:0; }

    .ibex-summary-column .ibex-card { padding:20px; }

    .ibex-summary-column .ibex-card-heading { margin-bottom:15px; }

    .ibex-summary-column .ibex-summary-total { margin:17px 0 0; }

    .ibex-edit-cart { margin-left:auto; color:#303642; border:1px solid #d8dee7; border-radius:8px; padding:8px 10px; text-decoration:none; font-size:11px; font-weight:750; white-space:nowrap; }

    .ibex-edit-cart:hover { background:#f8fafc; border-color:#b8c0cc; }

    .ibex-payment-option + .ibex-payment-option { margin-top:9px; }

    .ibex-summary-column .ibex-submit { margin-top:15px; }

    .ibex-summary-row { display:flex; justify-content:space-between; gap:18px; margin:0 0 15px; color:#5e6675; font-size:13px; line-height:1.45; }

    .ibex-summary-row strong { color:#252a34; text-align:right; font-weight:750; }

    .ibex-free-pill { display:inline-flex; padding:4px 9px; color:#166534; background:#dcfce7; border-radius:999px; font-size:11px; font-weight:800; }

    .ibex-summary-total { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:15px 13px; margin:18px 0 22px; border:1px solid #fee2e2; border-radius:10px; background:#fff5f5; font-size:13px; font-weight:800; }

    .ibex-summary-total strong { color:var(--ibex-red); text-align:right; font-size:24px; letter-spacing:-.6px; }

    .ibex-payment-title { display:flex; align-items:center; gap:10px; margin:0 0 13px; font-size:17px; }

    .ibex-payment-option { display:flex; align-items:center; gap:12px; padding:13px; border:1px solid #e0e4ea; border-radius:10px; background:#fff; }

    .ibex-payment-option.selected { border-color:var(--ibex-red); background:#fff8f7; }

    .ibex-payment-radio { flex:0 0 18px; width:18px; height:18px; accent-color:var(--ibex-red); }

    .ibex-payment-symbol { display:grid; place-items:center; flex:0 0 38px; width:38px; height:38px; border-radius:9px; background:#f3f4f6; font-size:20px; }

    .ibex-qris-symbol { flex-basis:76px; width:76px; background:#fff; }

    .ibex-qris-symbol img { display:block; width:70px; height:auto; max-height:34px; object-fit:contain; }

    .ibex-payment-copy { min-width:0; }

    .ibex-payment-copy strong { display:block; margin-bottom:3px; font-size:13px; }

    .ibex-payment-copy span { display:block; color:var(--ibex-muted); font-size:11px; line-height:1.5; }

    .ibex-payment-note { margin-top:12px; padding:11px 12px; border:1px solid #dbeafe; border-radius:9px; background:#eff6ff; color:#31547c; font-size:11px; line-height:1.6; }

    .ibex-submit { display:flex; justify-content:center; align-items:center; gap:9px; width:100%; min-height:48px; margin-top:18px; padding:12px 16px; border:0; border-radius:9px; background:var(--ibex-red); color:#fff !important; font:inherit; font-size:14px; font-weight:800; cursor:pointer; transition:background .15s, transform .15s; }

    .ibex-submit:hover { background:var(--ibex-red-dark); transform:translateY(-1px); }

    .ibex-back { display:flex; justify-content:center; align-items:center; width:100%; min-height:44px; margin-top:10px; padding:11px 15px; border:1px solid #d4d9e1; border-radius:9px; color:#2b3039 !important; font-size:13px; font-weight:750; text-decoration:none; }

    .ibex-back:hover { background:#f8fafc; }

    .ibex-secure-note { display:flex; justify-content:center; align-items:center; gap:6px; margin:13px 0 0; color:#7a8494; font-size:11px; text-align:center; }

    .ibex-note { margin:12px 0 0; color:var(--ibex-muted); font-size:11px; line-height:1.6; }

    .ibex-empty { padding:36px 20px; text-align:center; color:var(--ibex-muted); }

    @media (max-width: 1000px) {

        .ibex-layout { grid-template-columns:minmax(0,1fr) 340px; gap:16px; }

        .ibex-card { padding:19px; }

        .ibex-steps { display:none; }

    }

    @media (max-width: 760px) {

        .ibex-checkout { padding:20px 13px 42px; }

        .ibex-checkout-top { grid-template-columns:1fr; gap:12px; }

        .ibex-checkout-title { padding-top:0; }

        .ibex-checkout-navigation { align-items:flex-start; gap:10px; }

        .ibex-checkout-navigation .ibex-breadcrumb { justify-content:flex-start; }

        .ibex-checkout-navigation .ibex-steps { flex-wrap:wrap; }

        .ibex-layout { grid-template-columns:1fr; }

        .ibex-summary-column { position:static; }

        .ibex-product { grid-template-columns:88px minmax(0,1fr); gap:12px; }

        .ibex-product-image { width:88px; height:105px; }

        .ibex-line-total { grid-column:2; text-align:left; }

        .ibex-field-grid { grid-template-columns:1fr; gap:0; }

        .ibex-field.full { grid-column:auto; }

    }

    @media (max-width: 420px) {

        .ibex-card { padding:15px; }

        .ibex-card-heading h2 { font-size:16px; }

        .ibex-summary-total strong { font-size:20px; }

        .ibex-shipping-banner { align-items:flex-start; }

        .ibex-shipping-price { font-size:14px; }

    }

</style>



<div class="ibex-checkout">

    <a href="{{ route('cart.index') }}" class="ibex-back-top"

       onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }">

        <span class="ibex-back-arrow" aria-hidden="true">←</span>

        Kembali ke halaman sebelumnya

    </a>

    <header class="ibex-checkout-top">

        <div class="ibex-checkout-title">

            <div class="ibex-eyebrow">IBEX Rainwear / Checkout</div>

            <h1>Checkout</h1>

            <p class="ibex-checkout-intro">

                Periksa pesanan dan lengkapi alamat pengiriman sebelum mengonfirmasi.

                @if ($isAgent)
                    Agen mendapatkan gratis ongkir khusus tujuan Pulau Jawa.
                @endif

            </p>

        </div>

        <div class="ibex-checkout-navigation">

            <nav class="ibex-breadcrumb" aria-label="Breadcrumb">

                <a href="{{ url('/') }}">Beranda</a><span>›</span>

                <a href="{{ route('cart.index') }}">Keranjang</a><span>›</span>

                <span>Checkout</span>

            </nav>

            <div class="ibex-steps" aria-label="Tahapan checkout">

                <div class="ibex-step active"><span class="ibex-step-number">1</span><span>Alamat & Pengiriman</span></div>

                <span class="ibex-step-line"></span>

                <div class="ibex-step"><span class="ibex-step-number">2</span><span>Pembayaran</span></div>

                <span class="ibex-step-line"></span>

                <div class="ibex-step"><span class="ibex-step-number">3</span><span>Konfirmasi</span></div>

            </div>

        </div>

    </header>



    @if (session('success'))

        <div class="ibex-alert success">{{ session('success') }}</div>

    @endif

    @if (session('error'))

        <div class="ibex-alert error">{{ session('error') }}</div>

    @endif

    @if ($errors->any())

        <div class="ibex-alert error">

            <strong>Pesanan belum dapat diproses.</strong>

            <ul style="margin:8px 0 0;padding-left:20px">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    @if ($checkoutItems->isEmpty())

        <section class="ibex-card ibex-empty">

            <h2>Belum ada produk untuk checkout</h2>

            <p>Pilih produk dari keranjang atau gunakan tombol Beli Sekarang.</p>

            <a class="ibex-back" href="{{ route('cart.index') }}">Kembali ke Keranjang</a>

        </section>

    @else

        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">

            @csrf

            <input type="hidden" name="checkout_mode" value="{{ $checkoutMode }}">

            @if ($checkoutMode === 'direct')
                <input
                    type="hidden"
                    name="product"
                    value="{{ $checkoutItems->first()['product']->slug }}"
                >

                <input
                    type="hidden"
                    name="quantity"
                    value="{{ $checkoutItems->first()['quantity'] }}"
                >

                {{-- Pertahankan jenis pembelian dari halaman produk (regular/clearance) --}}
                <input
                    type="hidden"
                    name="purchase_type"
                    value="{{ old('purchase_type', request()->query('purchase_type', 'regular')) }}"
                >
                <input
                    type="hidden"
                    name="color"
                    value="{{ $checkoutItems->first()['color'] ?? request()->query('color', '') }}"
                >
            @else
                @foreach ($selectedSlugs as $slug)
                    <input type="hidden" name="selected[]" value="{{ $slug }}">
                @endforeach
            @endif



            <div class="ibex-layout">

                <div class="ibex-main">

                    <section class="ibex-card">

                        <div class="ibex-card-heading">

                            <span class="ibex-heading-icon" aria-hidden="true">🛒</span>

                            <div>

                                <h2>Produk yang Dipesan ({{ $checkoutItems->count() }} produk)</h2>

                                <p>Pastikan produk dan jumlah pesanan sudah sesuai.</p>

                            </div>

                        </div>



                        @foreach ($checkoutItems as $item)

                            @php
    $product = $item['product'];
    $quantity = (int) $item['quantity'];
    $price = (float) $item['price'];

    $pcsPerBag = $isAgent
        ? $pcsPerBagService->getPcsPerBag($product)
        : 1;

    $piecesForLine = $isAgent
        ? (int) ($item['quantity_pcs'] ?? ($quantity * $pcsPerBag))
        : $quantity;

    // Harga yang diterima dari CheckoutController adalah harga per pcs.
    // Untuk Agen, tampilkan harga per karung.
    $displayPrice = $isAgent
        ? $price * $pcsPerBag
        : $price;

    // Subtotal harus berdasarkan total pcs, bukan jumlah karung.
    $lineSubtotal = $price * $piecesForLine;

    // Utamakan foto varian yang dibawa dari keranjang/checkout.
    // Jika tidak tersedia, gunakan foto utama produk sebagai cadangan.
    $image = trim((string) ($item['image'] ?? ''));

    if ($image === '') {
        $image = $product->image ?: 'images/product/jaket1.png';
    }

    if (Str::startsWith($image, ['http://', 'https://'])) {
        $imageUrl = $image;
    } elseif (Str::startsWith($image, ['images/', 'storage/'])) {
        $imageUrl = asset($image);
    } else {
        $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($image);
    }
@endphp
                         
                            <article class="ibex-product" style="@if (!$loop->last) padding-bottom:18px;margin-bottom:18px;border-bottom:1px solid #edf0f3; @endif">

                                <div class="ibex-product-image">

                                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}"

                                         onerror="this.onerror=null;this.src='{{ asset('images/product/jaket1.png') }}'">

                                </div>

                                <div>

                                    <h3 class="ibex-product-name">

                                        {{ $product->name }}

                                        @if ($isAgent)<span class="ibex-role-tag">Pembelian Agen</span>@endif

                                    </h3>

                                    <div class="ibex-product-price">
    Rp {{ number_format($displayPrice, 0, ',', '.') }}

    <small style="display:block;color:#667085;font-size:11px;font-weight:500;">
        {{ $isAgent ? 'Harga per karung' : 'Harga per pcs' }}
    </small>
</div>
                                    <div class="ibex-product-meta">

                                        @if (!empty($item['color']))
                                            <span>Warna: <strong>{{ $item['color'] }}</strong></span>
                                        @endif

                                        <span>Jumlah: <strong>{{ $quantity }} {{ $isAgent ? 'karung' : 'pcs' }}</strong></span>

                                        @if ($isAgent)

                                            <span>Isi per karung: {{ $pcsPerBag }} pcs</span>

                                            <span>Total isi: {{ number_format($piecesForLine, 0, ',', '.') }} pcs</span>

                                        @endif

                                    </div>

                                </div>

                                <div class="ibex-line-total">

                                    Rp {{ number_format($lineSubtotal, 0, ',', '.') }}

                                    <small>Subtotal produk</small>

                                </div>

                            </article>

                        @endforeach

                    </section>



                    <section class="ibex-card">

                        <div class="ibex-card-heading">

                            <span class="ibex-heading-icon" aria-hidden="true">

                                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>

                            </span>

                            <div>

                                <h2>Alamat Pengiriman</h2>

                                <p>Alamat tersimpan di akun dan otomatis terisi saat checkout berikutnya. Ubah hanya jika alamat tujuan berbeda.</p>

                            </div>

                        </div>



                        <div class="ibex-field-grid">

                            <div class="ibex-field">

                                <label for="recipient_name">Nama penerima <span style="color:#e52421">*</span></label>

                                <input id="recipient_name" name="recipient_name" type="text"

                                       value="{{ old('recipient_name', $checkoutUser->shipping_recipient_name ?? $checkoutUser->name ?? '') }}"

                                       maxlength="150" autocomplete="name" placeholder="Nama lengkap penerima" required>

                                @error('recipient_name')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field">

                                <label for="recipient_phone">Nomor telepon <span style="color:#e52421">*</span></label>

                                <input id="recipient_phone" name="recipient_phone" type="tel"

                                       value="{{ old('recipient_phone', $checkoutUser->shipping_phone ?? $checkoutUser->cell_phone ?? '') }}"

                                       maxlength="30" autocomplete="tel" placeholder="Contoh: 081234567890" required>

                                @error('recipient_phone')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field full">

                                <label for="shipping_address">Alamat lengkap <span style="color:#e52421">*</span></label>

                                <textarea id="shipping_address" name="shipping_address" maxlength="2000"

                                          autocomplete="street-address"

                                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan kecamatan"

                                          required>{{ old('shipping_address', $checkoutUser->shipping_address ?? '') }}</textarea>

                                @error('shipping_address')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field">

                                <label for="destination_province">Provinsi <span style="color:#e52421">*</span></label>

                                <select id="destination_province" name="destination_province" required>

                                    <option value="">Pilih provinsi</option>

                                    @foreach ($provinces as $province)

                                        <option value="{{ $province }}" @selected(mb_strtolower(trim((string) $selectedProvince)) === mb_strtolower(trim((string) $province)))>{{ $province }}</option>

                                    @endforeach

                                </select>

                                @error('destination_province')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field">

                                <label for="destination_city">Kota/Kabupaten <span style="color:#e52421">*</span></label>
                                <select id="destination_city" name="destination_city"
                                        autocomplete="address-level2" required disabled>
                                    <option value="">Pilih provinsi terlebih dahulu</option>
                                </select>
                                <span class="ibex-note" id="city-loading-status" aria-live="polite">
                                    Daftar kota/kabupaten akan menyesuaikan provinsi yang dipilih.
                                </span>
                                @error('destination_city')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field">

                                <label for="postal_code">Kode pos (opsional)</label>

                                <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code', $checkoutUser->shipping_postal_code ?? '') }}"

                                       maxlength="10" autocomplete="postal-code" placeholder="Contoh: 57188">

                                @error('postal_code')<span class="ibex-field-error">{{ $message }}</span>@enderror

                            </div>

                            <div class="ibex-field">

                                <label for="shipping_note">Catatan pengiriman (opsional)</label>

                                <input id="shipping_note" type="text" maxlength="250"

                                       placeholder="Contoh: patokan rumah atau warna pagar">

                                <span class="ibex-note">Catatan ini hanya untuk tampilan saat ini dan belum disimpan pada pesanan.</span>

                            </div>

                        </div>

                    </section>



                    <section class="ibex-card">

                        <div class="ibex-card-heading">

                            <span class="ibex-heading-icon" aria-hidden="true">🚚</span>

                            <div>

                                <h2>Informasi Pengiriman</h2>

                                <p>Estimasi ongkir internal IBEX Rainwear.</p>

                            </div>

                        </div>

                        <div class="ibex-shipping-banner" id="shipping-free-banner" hidden>

                            <span class="ibex-shipping-icon" aria-hidden="true">✓</span>

                            <div class="ibex-shipping-copy">

                                <strong>Gratis ongkir khusus Agen</strong>

                                <span>Gratis ongkir berlaku untuk tujuan di Pulau Jawa.</span>

                            </div>

                            <div class="ibex-shipping-price"><small>Ongkos kirim</small>Rp 0</div>

                        </div>

                        <div class="ibex-shipping-estimate" id="shipping-estimate-text" aria-live="polite">

                            Pilih provinsi dan kota/kabupaten untuk melihat estimasi ongkir.

                        </div>

                        <p class="ibex-note">Ongkir merupakan estimasi internal IBEX Rainwear, bukan tarif resmi ekspedisi. Berat sementara dihitung 1 kg per pcs. Agen mendapatkan gratis ongkir hanya untuk tujuan Pulau Jawa.</p>

                    </section>

                </div>



                <aside class="ibex-summary-column">

                    <section class="ibex-card ibex-summary">

                        <div class="ibex-card-heading">

                            <span class="ibex-heading-icon" aria-hidden="true">▤</span>

                            <div>

                                <h2>Ringkasan Pesanan</h2>

                                <p>Rincian pembayaran pesanan Anda.</p>

                            </div>

                            <a href="{{ route('cart.index') }}" class="ibex-edit-cart">Edit Keranjang</a>

                        </div>



                        <div class="ibex-summary-row">

                            <span>{{ $isAgent ? 'Total karung' : 'Total produk' }}</span>

                            <strong>{{ $totalUnits }} {{ $isAgent ? 'karung' : 'pcs' }}</strong>

                        </div>

                        @if ($isAgent)

                            <div class="ibex-summary-row"><span>Isi total</span><strong>{{ number_format($totalPieces, 0, ',', '.') }} pcs</strong></div>

                        @endif

                        <div class="ibex-summary-row">
                            <span>{{ $isAgent ? 'Subtotal sebelum diskon' : 'Subtotal produk' }}</span>
                            <strong>Rp {{ number_format($isAgent ? $agentSubtotalBeforeDiscount : $subtotal, 0, ',', '.') }}</strong>
                        </div>

                        @if ($isAgent)
                            <div class="ibex-summary-row" style="color:#16834a;">
                                <span>Diskon Agen ({{ rtrim(rtrim(number_format($agentDiscountPercentage, 2, ',', '.'), '0'), ',') }}%)</span>
                                <strong style="color:#16834a;">− Rp {{ number_format($agentDiscountAmount, 0, ',', '.') }}</strong>
                            </div>
                            <div class="ibex-summary-row">
                                <span>Subtotal setelah diskon</span>
                                <strong>Rp {{ number_format($agentSubtotalAfterDiscount, 0, ',', '.') }}</strong>
                            </div>
                        @endif

                        <div class="ibex-summary-row">

                            <span>Ongkos kirim</span>

                            <strong>
                                <span id="shipping-cost-display">Pilih tujuan</span>
                                <span class="ibex-free-pill" id="shipping-free-pill" hidden>Gratis</span>
                            </strong>

                        </div>



                        <div class="ibex-summary-total">

                            <span>Total pembayaran</span>

                            <strong id="grand-total-display">Rp {{ number_format($isAgent ? $agentSubtotalAfterDiscount : $subtotal, 0, ',', '.') }}</strong>

                        </div>

                    </section>



                    <section class="ibex-card ibex-payment-card">

                        <div class="ibex-card-heading">

                            <span class="ibex-heading-icon" aria-hidden="true">▣</span>

                            <div>

                                <h2>Metode Pembayaran</h2>

                                <p>Pilih metode pembayaran yang tersedia.</p>

                            </div>

                        </div>



                        <label class="ibex-payment-option selected" for="payment-qris">

                            <input class="ibex-payment-radio" id="payment-qris" type="radio" name="payment_method" value="qris" checked required>

                            <span class="ibex-payment-symbol ibex-qris-symbol" aria-hidden="true">

                                <img src="https://commons.wikimedia.org/wiki/Special:Redirect/file/QRIS%20logo.svg" alt="Logo QRIS" loading="lazy">

                            </span>

                            <span class="ibex-payment-copy">

                                <strong>QRIS</strong>

                                <span>Bayar menggunakan aplikasi mobile banking atau e-wallet yang mendukung QRIS.</span>

                            </span>

                        </label>

                        <div class="ibex-payment-note">

                            <strong>Informasi pembayaran</strong><br>

                            Pesanan akan dibuat dengan status menunggu pembayaran. QRIS belum otomatis dibuat oleh payment gateway.

                        </div>



                        <button type="submit" class="ibex-submit"><span aria-hidden="true">🔒</span> Konfirmasi Pesanan</button>

                        <a href="{{ route('cart.index') }}" class="ibex-back">← Kembali ke Keranjang</a>

                        <p class="ibex-secure-note"><span aria-hidden="true">▣</span> Total akhir dihitung ulang oleh server saat pesanan dikonfirmasi.</p>

                    </section>

                </aside>

            </div>

        </form>

    @endif

</div>



@if (!$checkoutItems->isEmpty())

<script>

document.addEventListener('DOMContentLoaded', function () {

    const provinceInput = document.getElementById('destination_province');
    const cityInput = document.getElementById('destination_city');
    const cityStatus = document.getElementById('city-loading-status');
    const shippingCostDisplay = document.getElementById('shipping-cost-display');
    const grandTotalDisplay = document.getElementById('grand-total-display');
    const estimateText = document.getElementById('shipping-estimate-text');
    const subtotal = {{ json_encode($isAgent ? $agentSubtotalAfterDiscount : $subtotal) }};
    const quantity = {{ json_encode(max(1, $totalPieces)) }};
    const isAgent = @json($isAgent);
    const freeShippingBanner = document.getElementById('shipping-free-banner');
    const freeShippingPill = document.getElementById('shipping-free-pill');
    const savedCity = @json($selectedCity);

    const formatRupiah = amount => 'Rp ' + new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 0
    }).format(amount);

    let provinceList = [];
    let cityRequestNumber = 0;

    function normalizeName(value) {
        return String(value || '')
            .toLocaleLowerCase('id-ID')
            .replace(/^(kabupaten|kota)\s+/i, '')
            .trim();
    }

    function setCityStatus(message) {
        if (cityStatus) cityStatus.textContent = message;
    }

    async function loadProvinces() {
        try {
            const response = await fetch('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json');
            if (!response.ok) throw new Error('Gagal mengambil daftar provinsi.');

            provinceList = await response.json();
            await loadCities(savedCity);
        } catch (error) {
            cityInput.disabled = true;
            cityInput.innerHTML = '<option value="">Daftar wilayah gagal dimuat</option>';
            setCityStatus('Tidak dapat memuat data wilayah. Periksa koneksi internet lalu muat ulang halaman.');
            console.error('Gagal memuat provinsi:', error);
        }
    }

    async function loadCities(selectedCity = '') {
        const provinceName = provinceInput.value;
        const requestNumber = ++cityRequestNumber;

        cityInput.disabled = true;
        cityInput.innerHTML = '<option value="">Memuat kota/kabupaten...</option>';

        if (!provinceName) {
            cityInput.innerHTML = '<option value="">Pilih provinsi terlebih dahulu</option>';
            setCityStatus('Daftar kota/kabupaten akan menyesuaikan provinsi yang dipilih.');
            calculateEstimate();
            return;
        }

        const province = provinceList.find(item =>
            normalizeName(item.name) === normalizeName(provinceName)
        );

        if (!province) {
            cityInput.innerHTML = '<option value="">Provinsi tidak ditemukan</option>';
            setCityStatus('Provinsi tidak cocok dengan data wilayah. Periksa pilihan provinsi.');
            calculateEstimate();
            return;
        }

        setCityStatus('Sedang memuat daftar kota/kabupaten ' + provinceName + '...');

        try {
            const response = await fetch(
                'https://www.emsifa.com/api-wilayah-indonesia/api/regencies/' + province.id + '.json'
            );
            if (!response.ok) throw new Error('Gagal mengambil daftar kota/kabupaten.');

            const cities = await response.json();
            if (requestNumber !== cityRequestNumber) return;

            cityInput.innerHTML = '<option value="">Pilih kota/kabupaten</option>';

            cities.forEach(city => {
                const option = document.createElement('option');
                option.value = city.name;
                option.textContent = city.name;
                cityInput.appendChild(option);
            });

            const matchedCity = cities.find(city =>
                normalizeName(city.name) === normalizeName(selectedCity)
            );
            if (matchedCity) cityInput.value = matchedCity.name;

            cityInput.disabled = false;
            setCityStatus(cities.length + ' pilihan kota/kabupaten tersedia di ' + provinceName + '.');
            calculateEstimate();
        } catch (error) {
            if (requestNumber !== cityRequestNumber) return;

            cityInput.innerHTML = '<option value="">Gagal memuat kota/kabupaten</option>';
            cityInput.disabled = true;
            setCityStatus('Gagal memuat daftar kota/kabupaten. Periksa koneksi internet lalu pilih ulang provinsi.');
            console.error('Gagal memuat kota/kabupaten:', error);
            calculateEstimate();
        }
    }

    function calculateEstimate() {
        const province = provinceInput.value;
        const city = cityInput.value.trim().toLocaleLowerCase('id-ID');

        if (!province || !city) {
            shippingCostDisplay.textContent = 'Pilih tujuan';
            if (freeShippingPill) freeShippingPill.hidden = true;
            if (freeShippingBanner) freeShippingBanner.hidden = true;
            estimateText.hidden = false;
            estimateText.textContent = 'Pilih provinsi dan kota/kabupaten untuk melihat estimasi ongkir.';
            grandTotalDisplay.textContent = formatRupiah(subtotal);
            return;
        }

        const javaProvinces = [
            'DKI Jakarta',
            'Banten',
            'Jawa Barat',
            'Jawa Tengah',
            'DI Yogyakarta',
            'Jawa Timur'
        ];

        // Gratis ongkir hanya untuk Agen yang mengirim ke Pulau Jawa.
        const isAgentFreeShipping = isAgent && javaProvinces.includes(province);

        if (isAgentFreeShipping) {
            shippingCostDisplay.textContent = formatRupiah(0);
            if (freeShippingPill) freeShippingPill.hidden = false;
            if (freeShippingBanner) freeShippingBanner.hidden = false;
            estimateText.hidden = true;
            grandTotalDisplay.textContent = formatRupiah(subtotal);
            return;
        }

        if (freeShippingPill) freeShippingPill.hidden = true;
        if (freeShippingBanner) freeShippingBanner.hidden = true;
        estimateText.hidden = false;

        const soloRayaCities = [
            'karanganyar', 'surakarta', 'kota surakarta', 'solo',
            'sukoharjo', 'boyolali', 'klaten', 'sragen', 'wonogiri'
        ];
        const isSoloRaya = province === 'Jawa Tengah' &&
            soloRayaCities.some(name => city.includes(name));

        let baseCost, costPerKg, zone;

        if (isSoloRaya) {
            baseCost = 8000;
            costPerKg = 2000;
            zone = 'Solo Raya';
        } else if (province === 'Jawa Tengah') {
            baseCost = 12000;
            costPerKg = 3000;
            zone = 'Jawa Tengah';
        } else if (javaProvinces.includes(province)) {
            baseCost = 18000;
            costPerKg = 4000;
            zone = 'Wilayah Jawa lainnya';
        } else {
            baseCost = 30000;
            costPerKg = 7000;
            zone = 'Luar Pulau Jawa';
        }

        const shippingCost = baseCost + (costPerKg * quantity);
        shippingCostDisplay.textContent = formatRupiah(shippingCost);
        grandTotalDisplay.textContent = formatRupiah(subtotal + shippingCost);
        estimateText.textContent = zone + ' · ' + quantity + ' kg (estimasi) · ' + formatRupiah(shippingCost);
    }

    provinceInput.addEventListener('change', function () {
        loadCities('');
    });

    cityInput.addEventListener('change', calculateEstimate);

    loadProvinces();

});

</script>

@endif

@endsection
