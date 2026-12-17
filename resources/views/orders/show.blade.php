@extends('layouts.app')

@section('title', 'Detail Pesanan - IBEX Rainwear')

@push('styles')

<style>
/* =========================================================
   IBEX RAINWEAR - DETAIL PESANAN RESPONSIVE
   Desktop, tablet, dan mobile
========================================================= */

.order-detail-page {
    width: min(100% - 48px, 1100px);
    max-width: 1100px;
    margin: 0 auto;
    padding: 44px 0 76px;
    font-family: 'Montserrat', sans-serif;
    color: #171717;
    overflow-wrap: anywhere;
}

.order-detail-page *,
.order-detail-page *::before,
.order-detail-page *::after {
    box-sizing: border-box;
}

.order-detail-page img,
.order-detail-page video {
    max-width: 100%;
}

.detail-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 22px;
    color: #777;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    transition: color .2s ease;
}

.detail-back:hover,
.detail-back:focus-visible {
    color: #c90019;
}

.detail-heading {
    margin-bottom: 24px;
}

.detail-heading h1 {
    margin: 0 0 9px;
    font-size: clamp(23px, 2.4vw, 29px);
    line-height: 1.25;
    font-weight: 800;
}

.detail-heading p {
    margin: 0 0 10px;
    color: #777;
    font-size: 12px;
    line-height: 1.6;
}

.detail-card {
    width: 100%;
    margin-bottom: 18px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 10px;
}

.detail-card-header {
    padding: 17px 22px;
    border-bottom: 1px solid #eee;
    font-size: 13px;
    line-height: 1.5;
    font-weight: 800;
}

.detail-card-body {
    padding: 22px;
}

.detail-status {
    display: inline-flex;
    align-items: center;
    max-width: 100%;
    padding: 8px 13px;
    border-radius: 30px;
    background: #fff2cc;
    color: #9a6700;
    font-size: 10px;
    line-height: 1.4;
    font-weight: 700;
}

.status-processing { background: #e0f2fe; color: #075985; }
.status-ready_to_ship { background: #dbeafe; color: #1d4ed8; }
.status-awaiting_pickup { background: #f3e8ff; color: #7e22ce; }
.status-shipped { background: #ede9fe; color: #5b21b6; }
.status-completed { background: #dcfce7; color: #166534; }
.status-cancelled { background: #fee2e2; color: #991b1b; }

.detail-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 28px;
}

.detail-info {
    min-width: 0;
}

.detail-info small {
    display: block;
    margin-bottom: 7px;
    color: #888;
    font-size: 10px;
    line-height: 1.4;
    letter-spacing: .025em;
}

.detail-info strong {
    display: block;
    font-size: 12px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.detail-alert {
    margin-bottom: 18px;
    padding: 16px 19px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.75;
}

.alert-pending {
    background: #fffbeb;
    border-color: #fde68a;
    color: #92400e;
}

.alert-success {
    background: #f0fdf4;
    border-color: #bbf7d0;
    color: #166534;
}

.alert-danger {
    background: #fef2f2;
    border-color: #fecaca;
    color: #991b1b;
}

.alert-info {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #1e40af;
}

/* Timeline pesanan */
.order-timeline {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    position: relative;
}

.timeline-step {
    flex: 1 1 0;
    min-width: 0;
    text-align: center;
    position: relative;
    z-index: 1;
}

.timeline-dot {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    margin: 0 auto 10px;
    border: 3px solid #fff;
    border-radius: 50%;
    background: #e5e5e5;
    color: #777;
    font-size: 11px;
    font-weight: 800;
}

.timeline-step.active .timeline-dot {
    background: #c90019;
    color: #fff;
}

.timeline-step.done .timeline-dot {
    background: #15803d;
    color: #fff;
}

.timeline-label {
    color: #888;
    font-size: 10px;
    line-height: 1.5;
    font-weight: 600;
}

.timeline-step.active .timeline-label,
.timeline-step.done .timeline-label {
    color: #171717;
    font-weight: 800;
}

.timeline-note {
    margin: 18px 0 0;
    color: #888;
    font-size: 11px;
    line-height: 1.7;
}

/* Produk */
.detail-product {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    padding: 18px 0;
    border-bottom: 1px solid #eee;
}

.detail-product:first-child {
    padding-top: 0;
}

.detail-product:last-child {
    padding-bottom: 0;
    border-bottom: none;
}

.detail-product > div:first-child {
    flex: 1 1 auto;
    min-width: 0;
}

.detail-product-name {
    margin-bottom: 7px;
    font-size: 13px;
    line-height: 1.55;
    font-weight: 700;
}

.detail-product-meta {
    margin-top: 5px;
    color: #888;
    font-size: 11px;
    line-height: 1.55;
}

.detail-product-price {
    flex: 0 0 auto;
    max-width: 42%;
    text-align: right;
    overflow-wrap: anywhere;
    font-size: 12px;
    line-height: 1.6;
    font-weight: 700;
}

/* Review produk */
.product-review-box {
    width: 100%;
    min-width: 0;
    margin-top: 16px;
    padding: 16px;
    border: 1px solid #e8e8e8;
    border-radius: 8px;
    background: #fafafa;
}

.product-review-title {
    margin-bottom: 11px;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 800;
}

.review-stars {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    align-items: center;
    gap: 5px;
    width: fit-content;
    margin-bottom: 12px;
}

.review-stars input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.review-stars label {
    color: #ccc;
    font-size: 29px;
    line-height: 1.2;
    cursor: pointer;
    transition: color .2s ease;
}

.review-stars label:hover,
.review-stars label:hover ~ label,
.review-stars input:checked ~ label {
    color: #f5a623;
}

.review-stars input:focus-visible + label {
    outline: 2px solid #c90019;
    outline-offset: 3px;
    border-radius: 3px;
}

.review-comment {
    display: block;
    width: 100%;
    min-height: 95px;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fff;
    color: #171717;
    resize: vertical;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.6;
    outline: none;
}

.review-comment:focus {
    border-color: #c90019;
    box-shadow: 0 0 0 3px rgba(201, 0, 25, .08);
}

.review-submit {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    margin-top: 12px;
    padding: 11px 18px;
    border: 0;
    border-radius: 5px;
    background: #c90019;
    color: #fff;
    font-family: inherit;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.review-submit:hover {
    background: #a80015;
}

.review-submit:active {
    transform: translateY(1px);
}

.review-submitted {
    margin-top: 12px;
    padding: 14px;
    border: 1px solid #bbf7d0;
    border-radius: 6px;
    background: #f0fdf4;
    font-size: 12px;
    line-height: 1.7;
}

.review-submitted-stars {
    color: #f5a623;
    font-size: 18px;
    letter-spacing: 2px;
}

.review-error {
    margin-top: 6px;
    color: #c90019;
    font-size: 11px;
    line-height: 1.5;
}

.review-media-upload {
    margin-top: 15px;
}

.review-media-upload label {
    display: block;
    margin: 14px 0 7px;
    font-size: 11px;
    line-height: 1.5;
    font-weight: 700;
}

.review-media-upload input[type="file"] {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 42px;
    padding: 9px;
    border: 1px solid #ddd;
    border-radius: 6px;
    background: #fff;
    color: #555;
    font-family: inherit;
    font-size: 11px;
}

.review-media-upload small {
    display: block;
    margin-top: 6px;
    color: #888;
    font-size: 10px;
    line-height: 1.55;
}

.review-photo-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
}

.review-photo-preview img {
    width: 76px;
    height: 76px;
    border: 1px solid #ddd;
    border-radius: 6px;
    object-fit: cover;
}

.review-video-preview video {
    display: block;
    width: 100%;
    max-width: 320px;
    max-height: 220px;
    margin-top: 10px;
    border-radius: 7px;
    background: #111;
}

/* Rincian pembayaran */
.detail-total-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 13px;
    font-size: 12px;
    line-height: 1.6;
}

.detail-total-row span:first-child {
    color: #777;
}

.detail-total-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.detail-grand-total {
    margin-top: 17px;
    padding-top: 17px;
    border-top: 1px solid #ddd;
    font-size: 14px;
    font-weight: 800;
}

.detail-grand-total strong {
    color: #c90019;
    font-size: 19px;
}

/* Tombol aksi */
.detail-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    gap: 10px;
    margin-top: 4px;
}

.detail-actions form {
    display: flex;
    margin: 0;
}

.detail-action,
.detail-secondary,
.detail-confirm {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 12px 20px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    text-align: center;
    font-family: inherit;
    font-size: 11px;
    line-height: 1.45;
    font-weight: 800;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}

.detail-action {
    background: #c90019;
    color: #fff;
}

.detail-action:hover {
    background: #a80015;
    color: #fff;
}

.detail-secondary {
    background: #171717;
    color: #fff;
}

.detail-secondary:hover {
    background: #333;
    color: #fff;
}

.detail-confirm {
    background: #15803d;
    color: #fff;
}

.detail-confirm:hover {
    background: #166534;
    color: #fff;
}

.detail-confirm:focus-visible,
.detail-action:focus-visible,
.detail-secondary:focus-visible,
.review-submit:focus-visible {
    outline: 3px solid rgba(201, 0, 25, .22);
    outline-offset: 3px;
}

/* Tablet */
@media (max-width: 900px) {
    .order-detail-page {
        width: min(100% - 40px, 760px);
        padding-top: 34px;
        padding-bottom: 60px;
    }

    .detail-card-header {
        padding: 16px 19px;
    }

    .detail-card-body {
        padding: 19px;
    }

    .detail-info-grid {
        gap: 20px 22px;
    }

    .order-timeline {
        gap: 6px;
    }

    .timeline-label {
        font-size: 9px;
    }

    .detail-product {
        gap: 14px;
    }

    .product-review-box {
        padding: 14px;
    }
}

/* Mobile */
@media (max-width: 600px) {
    .order-detail-page {
        width: calc(100% - 30px);
        padding: 26px 0 44px;
    }

    .detail-back {
        margin-bottom: 18px;
        font-size: 11px;
    }

    .detail-heading {
        margin-bottom: 19px;
    }

    .detail-heading h1 {
        font-size: 22px;
    }

    .detail-heading p {
        font-size: 11px;
    }

    .detail-card {
        margin-bottom: 14px;
        border-radius: 8px;
    }

    .detail-card-header {
        padding: 14px 15px;
        font-size: 12px;
    }

    .detail-card-body {
        padding: 15px;
    }

    .detail-status {
        padding: 7px 11px;
        font-size: 10px;
    }

    .detail-info-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 16px;
    }

    .detail-info small {
        margin-bottom: 5px;
        font-size: 9px;
    }

    .detail-info strong {
        font-size: 11px;
    }

    .detail-alert {
        margin-bottom: 14px;
        padding: 13px 14px;
        font-size: 11px;
    }

    .order-timeline {
        flex-direction: column;
        align-items: stretch;
        gap: 13px;
    }

    .timeline-step {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        text-align: left;
    }

    .timeline-dot {
        flex: 0 0 28px;
        width: 28px;
        height: 28px;
        margin: 0;
    }

    .timeline-label {
        font-size: 10px;
    }

    .timeline-note {
        margin-top: 14px;
        font-size: 10px;
    }

    .detail-product {
        flex-direction: column;
        gap: 12px;
        padding: 15px 0;
    }

    .detail-product-name {
        font-size: 12px;
    }

    .detail-product-meta {
        font-size: 10px;
    }

    .detail-product-price {
        max-width: 100%;
        text-align: left;
        font-size: 12px;
    }

    .product-review-box {
        margin-top: 13px;
        padding: 13px;
    }

    .product-review-title {
        font-size: 11px;
    }

    .review-stars label {
        font-size: 28px;
    }

    .review-comment {
        min-height: 90px;
        font-size: 12px;
    }

    .review-media-upload input[type="file"] {
        min-height: 44px;
        font-size: 10px;
    }

    .review-photo-preview img {
        width: 66px;
        height: 66px;
    }

    .review-submit {
        width: 100%;
        min-height: 43px;
    }

    .detail-total-row {
        gap: 12px;
        font-size: 11px;
    }

    .detail-grand-total {
        font-size: 13px;
    }

    .detail-grand-total strong {
        font-size: 17px;
    }

    .detail-actions {
        flex-direction: column;
        gap: 9px;
    }

    .detail-actions > a,
    .detail-actions > form,
    .detail-actions > form button,
    .detail-actions > button {
        width: 100%;
    }

    .detail-action,
    .detail-secondary,
    .detail-confirm {
        width: 100%;
        min-height: 45px;
        padding: 12px 14px;
        font-size: 10px;
    }
}

/* HP kecil */
@media (max-width: 380px) {
    .order-detail-page {
        width: calc(100% - 24px);
    }

    .detail-card-body {
        padding: 13px;
    }

    .detail-card-header {
        padding: 13px;
    }

    .product-review-box {
        padding: 11px;
    }

    .review-stars {
        gap: 3px;
    }

    .review-stars label {
        font-size: 25px;
    }

    .detail-grand-total strong {
        font-size: 15px;
    }
}
</style>

@endpush

@section('content')

@php

    $statusLabels = [

        'pending' => 'Menunggu Pembayaran',

        'processing' => 'Pesanan Dibuat',

        'ready_to_ship' => 'Pengiriman Diatur',

        'awaiting_pickup' => 'Menunggu Diserahkan ke Kurir',

        'shipped' => 'Sedang Dikirim',

        'completed' => 'Pesanan Selesai',

        'cancelled' => 'Pesanan Dibatalkan',

    ];

    $paymentLabels = [

        'pending' => 'Menunggu Pembayaran',

        'paid' => 'Sudah Dibayar',

        'settlement' => 'Sudah Dibayar',

        'capture' => 'Sudah Dibayar',

        'failed' => 'Pembayaran Gagal',

        'expire' => 'Pembayaran Kedaluwarsa',

        'cancel' => 'Pembayaran Dibatalkan',

    ];

    $shippingAddress = $order->shipping_address;

    if (is_array($shippingAddress)) {

        $shippingAddress = implode(', ', array_filter($shippingAddress));

    }

    $subtotal = (float) $order->total_amount;

    $discount = (float) $order->discount_amount;

    $shipping = (float) $order->shipping_cost;

    $grandTotal = (float) $order->grand_total;

    $isPending = $order->payment_status === 'pending';

    $isMidtrans = $order->payment_type === 'midtrans';

    $isExpired = $order->payment_expires_at

        && now()->greaterThanOrEqualTo($order->payment_expires_at);

    $isPaid = in_array($order->payment_status, [

        'paid',

        'settlement',

        'capture',

    ], true);

    $canConfirmReceived = $order->status === 'shipped' && $isPaid;

    $timelineStatuses = [

        'processing',

        'ready_to_ship',

        'awaiting_pickup',

        'shipped',

        'completed',

    ];

    $currentTimelineIndex = array_search(

        $order->status,

        $timelineStatuses,

        true

    );

    if ($currentTimelineIndex === false) {

        $currentTimelineIndex = -1;

    }

@endphp

<div class="order-detail-page">

    <a href="{{ route('orders.index') }}" class="detail-back">

        ← Kembali ke Pesanan Saya

    </a>

    <div class="detail-heading">

        <h1>Detail Pesanan</h1>

        <p>

            Nomor Pesanan:

            <strong>{{ $order->order_number }}</strong>

        </p>

        <span class="detail-status status-{{ $order->status }}">

            {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}

        </span>

    </div>

    @if(session('success'))

        <div class="detail-alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="detail-alert alert-danger">

            {{ session('error') }}

        </div>

    @endif

    @if($isPaid)

        <div class="detail-alert alert-success">

            <strong>Pembayaran Berhasil!</strong><br>

            Pembayaran pesanan kamu telah dikonfirmasi.

        </div>

    @elseif($isPending && $isExpired)

        <div class="detail-alert alert-danger">

            <strong>Batas waktu pembayaran telah berakhir.</strong><br>

            Silakan hubungi admin untuk pemeriksaan status transaksi sebelum melakukan pemesanan ulang.

        </div>

    @elseif($isPending)

        <div class="detail-alert alert-pending">

            <strong>Menunggu Pembayaran</strong><br>

            Silakan selesaikan pembayaran sebelum batas waktu berakhir.

            @if($order->payment_expires_at)

                <br>

                Batas pembayaran:

                {{ \Carbon\Carbon::parse($order->payment_expires_at)->format('d M Y, H:i') }}

            @endif

        </div>

    @elseif($order->status === 'cancelled')

        <div class="detail-alert alert-danger">

            Pesanan ini telah dibatalkan. Riwayat transaksi tetap tersimpan.

        </div>

    @elseif($canConfirmReceived)

        <div class="detail-alert alert-info">

            <strong>Pesanan sedang dalam perjalanan.</strong><br>

            Jika barang sudah sampai dan diterima, silakan konfirmasi penerimaan pesanan melalui tombol di bawah.

        </div>

    @elseif($order->status === 'completed')

        <div class="detail-alert alert-success">

            <strong>Pesanan Selesai!</strong><br>

            Pesanan ini telah dikonfirmasi diterima. Terima kasih sudah berbelanja di IBEX Rainwear.

        </div>

    @endif

    {{-- TIMELINE PESANAN --}}

    @if($order->status !== 'pending' && $order->status !== 'cancelled')

        <div class="detail-card">

            <div class="detail-card-header">

                Perjalanan Pesanan

            </div>

            <div class="detail-card-body">

                <div class="order-timeline">

                    @php

                        $timelineLabels = [

                            'Pesanan Dibuat',

                            'Pengiriman Diatur',

                            'Menunggu Kurir',

                            'Sedang Dikirim',

                            'Pesanan Selesai',

                        ];

                    @endphp

                    @foreach($timelineStatuses as $index => $timelineStatus)

                        @php

                            $isDone = $currentTimelineIndex > $index;

                            $isActive = $currentTimelineIndex === $index;

                        @endphp

                        <div class="timeline-step {{ $isDone ? 'done' : '' }} {{ $isActive ? 'active' : '' }}">

                            <div class="timeline-dot">

                                @if($isDone)

                                    ✓

                                @else

                                    {{ $index + 1 }}

                                @endif

                            </div>

                            <div class="timeline-label">

                                {{ $timelineLabels[$index] }}

                            </div>

                        </div>

                    @endforeach

                </div>

                <p class="timeline-note">

                    Status perjalanan pesanan akan diperbarui oleh admin sesuai proses pengemasan dan pengiriman.

                </p>

            </div>

        </div>

    @endif

    <div class="detail-card">

        <div class="detail-card-header">

            Informasi Pesanan

        </div>

        <div class="detail-card-body">

            <div class="detail-info-grid">

                <div class="detail-info">

                    <small>NOMOR PESANAN</small>

                    <strong>{{ $order->order_number }}</strong>

                </div>

                <div class="detail-info">

                    <small>TANGGAL PESANAN</small>

                    <strong>{{ $order->created_at?->format('d M Y, H:i') ?? '-' }}</strong>

                </div>

                <div class="detail-info">

                    <small>STATUS PEMBAYARAN</small>

                    <strong>

                        {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? '-') }}

                    </strong>

                </div>

                <div class="detail-info">

                    <small>METODE PEMBAYARAN</small>

                    <strong>{{ strtoupper($order->payment_method ?? '-') }}</strong>

                </div>

                <div class="detail-info">

                    <small>KURIR</small>

                    <strong>{{ $order->courier ?: 'Belum ditentukan' }}</strong>

                </div>

                <div class="detail-info">

                    <small>NOMOR RESI</small>

                    <strong>{{ $order->tracking_number ?: 'Belum tersedia' }}</strong>

                </div>

                @if($order->shipped_at)

                    <div class="detail-info">

                        <small>TANGGAL DIKIRIM</small>

                        <strong>{{ $order->shipped_at->format('d M Y, H:i') }}</strong>

                    </div>

                @endif

                @if($order->delivered_at)

                    <div class="detail-info">

                        <small>TANGGAL DITERIMA</small>

                        <strong>{{ $order->delivered_at->format('d M Y, H:i') }}</strong>

                    </div>

                @endif

            </div>

        </div>

    </div>

    <div class="detail-card">

        <div class="detail-card-header">

            Alamat Pengiriman

        </div>

        <div class="detail-card-body">

            <p style="font-size:13px;line-height:1.8;margin:0;">

                {{ $shippingAddress ?: 'Alamat pengiriman belum tersedia.' }}

            </p>

        </div>

    </div>

    <div class="detail-card">

        <div class="detail-card-header">

            Produk yang Dibeli

        </div>

        <div class="detail-card-body">

            @forelse($order->items as $item)

                <div class="detail-product">

                    <div style="flex: 1; min-width: 0;">

                        <div class="detail-product-name">

                            {{ $item->product->name ?? 'Produk tidak tersedia' }}

                        </div>

                        <div class="detail-product-meta">

                            {{ $item->quantity }} unit

                            × Rp{{ number_format((float) $item->price, 0, ',', '.') }}

                        </div>

                        @if($item->purchase_type && $item->purchase_type !== 'regular')

                            <div class="detail-product-meta">

                                Jenis pembelian:

                                {{ ucfirst(str_replace('_', ' ', $item->purchase_type)) }}

                            </div>

                        @endif

                        {{-- REVIEW PRODUK --}}

                        @if($order->status === 'completed' && $isPaid && $item->product_id)

                            @php

                                $existingReview = \App\Models\Review::query()

                                    ->where('user_id', auth('web')->id())

                                    ->where('order_id', $order->id)

                                    ->where('product_id', $item->product_id)

                                    ->first();

                            @endphp

                            <div class="product-review-box">

                                @if($existingReview)

                                    <div class="product-review-title">

                                        Ulasan Kamu

                                    </div>

                                    <div class="review-submitted">

                                        <div class="review-submitted-stars"

                                             aria-label="Rating {{ $existingReview->rating }} dari 5">

                                            {{ str_repeat('★', (int) $existingReview->rating) }}{{ str_repeat('☆', 5 - (int) $existingReview->rating) }}

                                        </div>

                                        <strong>

                                            Kamu sudah memberikan ulasan.

                                        </strong>

                                        @if($existingReview->comment)

                                            <p style="margin: 7px 0 0;">

                                                {{ $existingReview->comment }}

                                            </p>

                                        @endif

                                    </div>

                                @else

                                    <div class="product-review-title">

                                        ⭐ Berikan Rating dan Ulasan

                                    </div>

                                    <form

                                        action="{{ route('reviews.store', [

                                            'order' => $order->id,

                                            'product' => $item->product_id,

                                        ]) }}"

                                        method="POST"
                                        enctype="multipart/form-data"
                                        class="review-upload-form"
                                    >

                                        @csrf

                                        <div class="review-stars"

                                             role="radiogroup"

                                             aria-label="Pilih rating produk">

                                            @for($star = 5; $star >= 1; $star--)

                                                <input

                                                    type="radio"

                                                    id="rating-{{ $order->id }}-{{ $item->product_id }}-{{ $star }}"

                                                    name="rating"

                                                    value="{{ $star }}"

                                                    @checked((string) old('rating') === (string) $star)

                                                    required

                                                >

                                                <label

                                                    for="rating-{{ $order->id }}-{{ $item->product_id }}-{{ $star }}"

                                                    title="{{ $star }} bintang"

                                                >★</label>

                                            @endfor

                                        </div>

                                        @if($errors->has('rating'))

                                            <div class="review-error">

                                                {{ $errors->first('rating') }}

                                            </div>

                                        @endif

                                        <textarea

                                            name="comment"

                                            class="review-comment"

                                            maxlength="2000"

                                            placeholder="Bagaimana pengalaman kamu menggunakan produk ini? (Opsional)"

                                        >{{ old('comment') }}</textarea>

                                        <div class="review-media-upload">

                                            <label for="review-photos-{{ $order->id }}-{{ $item->product_id }}">
                                                Foto Produk (Maksimal 5 foto)
                                            </label>

                                            <input
                                                type="file"
                                                id="review-photos-{{ $order->id }}-{{ $item->product_id }}"
                                                name="photos[]"
                                                accept="image/jpeg,image/png,image/webp"
                                                multiple
                                                class="review-photo-input"
                                            >

                                            <small>Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB per foto.</small>

                                            <div class="review-photo-preview"></div>

                                            @if($errors->has('photos') || $errors->has('photos.0') || $errors->has('photos.1') || $errors->has('photos.2') || $errors->has('photos.3') || $errors->has('photos.4'))
                                                <div class="review-error">
                                                    {{ $errors->first('photos') ?: ($errors->first('photos.0') ?: ($errors->first('photos.1') ?: ($errors->first('photos.2') ?: ($errors->first('photos.3') ?: $errors->first('photos.4'))))) }}
                                                </div>
                                            @endif

                                            <label for="review-video-{{ $order->id }}-{{ $item->product_id }}">
                                                Video Produk (Opsional)
                                            </label>

                                            <input
                                                type="file"
                                                id="review-video-{{ $order->id }}-{{ $item->product_id }}"
                                                name="video"
                                                accept="video/mp4,video/quicktime,video/webm"
                                                class="review-video-input"
                                            >

                                            <small>Format MP4, MOV, WEBM. Maksimal 50 MB.</small>

                                            <div class="review-video-preview"></div>

                                            @if($errors->has('video'))
                                                <div class="review-error">
                                                    {{ $errors->first('video') }}
                                                </div>
                                            @endif

                                        </div>

                                        @if($errors->has('comment'))

                                            <div class="review-error">

                                                {{ $errors->first('comment') }}

                                            </div>

                                        @endif

                                        <button type="submit" class="review-submit">

                                            KIRIM ULASAN

                                        </button>

                                    </form>

                                @endif

                            </div>

                        @endif

                    </div>

                    <div class="detail-product-price">

                        Rp{{ number_format((float) ($item->subtotal ?? ($item->price * $item->quantity)), 0, ',', '.') }}

                    </div>

                </div>

            @empty

                <p>Detail produk tidak tersedia.</p>

            @endforelse

        </div>

    </div>

    <div class="detail-card">

        <div class="detail-card-header">

            Rincian Pembayaran

        </div>

        <div class="detail-card-body">

            <div class="detail-total-row">

                <span>Subtotal Produk</span>

                <strong>

                    Rp{{ number_format($subtotal, 0, ',', '.') }}

                </strong>

            </div>

            <div class="detail-total-row">

                <span>Diskon</span>

                <strong>

                    - Rp{{ number_format($discount, 0, ',', '.') }}

                </strong>

            </div>

            <div class="detail-total-row">

                <span>Ongkos Kirim</span>

                <strong>

                    Rp{{ number_format($shipping, 0, ',', '.') }}

                </strong>

            </div>

            <div class="detail-total-row detail-grand-total">

                <span>Total Pembayaran</span>

                <strong>

                    Rp{{ number_format($grandTotal, 0, ',', '.') }}

                </strong>

            </div>

        </div>

    </div>

    <div class="detail-actions">

        @if($isPending && !$isExpired && $isMidtrans && $order->snap_token)

            <a

                href="{{ route('midtrans.payment.show', $order->id) }}"

                class="detail-action"

            >

                LANJUTKAN PEMBAYARAN QRIS

            </a>

        @endif

        @if(in_array($order->status, ['pending', 'processing'], true))
            <form
                action="{{ route('orders.cancel', $order->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pesanan ini?');"
            >
                @csrf

                <button
                    type="submit"
                    class="detail-action"
                    style="background:#991b1b;"
                >
                    BATALKAN PESANAN
                </button>
            </form>
        @endif

        @if($canConfirmReceived)

            <form

                action="{{ route('orders.confirm-received', $order->id) }}"

                method="POST"

                onsubmit="return confirm('Apakah kamu yakin pesanan ini sudah diterima dengan baik?');"

            >

                @csrf


                <button type="submit" class="detail-confirm">

                    ✓ PESANAN DITERIMA

                </button>

            </form>

        @endif

        <a href="{{ route('orders.index') }}" class="detail-secondary">

            KEMBALI KE PESANAN

        </a>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.review-upload-form').forEach(function (form) {
        const photoInput = form.querySelector('.review-photo-input');
        const videoInput = form.querySelector('.review-video-input');
        const photoPreview = form.querySelector('.review-photo-preview');
        const videoPreview = form.querySelector('.review-video-preview');

        if (photoInput) {
            photoInput.addEventListener('change', function () {
                photoPreview.innerHTML = '';

                const files = Array.from(this.files || []);

                if (files.length > 5) {
                    alert('Maksimal 5 foto untuk satu ulasan.');
                    this.value = '';
                    return;
                }

                for (const file of files) {
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Setiap foto maksimal 5 MB.');
                        this.value = '';
                        photoPreview.innerHTML = '';
                        return;
                    }

                    const image = document.createElement('img');
                    const url = URL.createObjectURL(file);

                    image.src = url;
                    image.alt = 'Preview foto ulasan';

                    image.onload = function () {
                        URL.revokeObjectURL(url);
                    };

                    photoPreview.appendChild(image);
                }
            });
        }

        if (videoInput) {
            videoInput.addEventListener('change', function () {
                videoPreview.innerHTML = '';

                const file = this.files[0];

                if (!file) return;

                if (file.size > 50 * 1024 * 1024) {
                    alert('Ukuran video maksimal 50 MB.');
                    this.value = '';
                    return;
                }

                const video = document.createElement('video');
                const url = URL.createObjectURL(file);

                video.controls = true;
                video.preload = 'metadata';
                video.src = url;

                videoPreview.appendChild(video);
            });
        }
    });
});
</script>

@endsection
