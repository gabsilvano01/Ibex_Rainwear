@extends('layouts.app')

@section('title', 'Pesanan Saya - IBEX Rainwear')

@push('styles')
<style>
    .orders-page {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 65px 24px 80px;
        font-family: 'Montserrat', sans-serif;
        color: #171717;
        box-sizing: border-box;
    }

    .orders-page *,
    .orders-page *::before,
    .orders-page *::after {
        box-sizing: border-box;
    }

    /* HEADER */

    .orders-heading {
        display: block;
        margin-bottom: 32px;
        padding-top: 5px;
    }

    .orders-heading h1 {
        display: block;
        color: #171717;
        font-family: 'Montserrat', sans-serif;
        font-size: 29px;
        line-height: 1.35;
        font-weight: 800;
        margin: 0 0 10px;
    }

    .orders-heading p {
        color: #777;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }

    /* FILTER */

    .orders-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 25px;
    }

    .orders-filter a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 17px;
        border: 1px solid #ddd;
        border-radius: 5px;
        color: #444;
        background: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
    }

    .orders-filter a:hover,
    .orders-filter a.active {
        background: #c90019;
        border-color: #c90019;
        color: #fff;
    }

    /* SEARCH */

    .orders-search {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
    }

    .orders-search input {
        flex: 1;
        min-width: 0;
        height: 43px;
        padding: 0 15px;
        border: 1px solid #ddd;
        border-radius: 5px;
        outline: none;
        font-family: inherit;
        font-size: 12px;
    }

    .orders-search input:focus {
        border-color: #c90019;
    }

    .orders-search button {
        min-width: 75px;
        padding: 0 22px;
        border: none;
        border-radius: 5px;
        background: #171717;
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .orders-search button:hover {
        background: #c90019;
    }

    /* ORDER CARD */

    .order-card {
        border: 1px solid #e8e8e8;
        border-radius: 8px;
        margin-bottom: 18px;
        overflow: hidden;
        background: #fff;
    }

    .order-card-header {
        padding: 19px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        background: #fafafa;
        border-bottom: 1px solid #eee;
    }

    .order-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
    }

    .order-meta-item small {
        display: block;
        color: #888;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .3px;
        margin-bottom: 6px;
    }

    .order-meta-item strong {
        display: block;
        color: #222;
        font-size: 11px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    /* STATUS */

    .order-status-group {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 7px;
    }

    .order-status-label {
        color: #999;
        font-size: 9px;
        font-weight: 600;
    }

    .order-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .status-pending {
        color: #9a6700;
        background: #fff2cc;
    }

    .status-processing {
        color: #075985;
        background: #e0f2fe;
    }

    .status-shipped {
        color: #5b21b6;
        background: #ede9fe;
    }

    .status-completed {
        color: #166534;
        background: #dcfce7;
    }

    .status-cancelled {
        color: #991b1b;
        background: #fee2e2;
    }

    .payment-paid {
        color: #166534;
        background: #dcfce7;
    }

    .payment-pending {
        color: #9a6700;
        background: #fff2cc;
    }

    .payment-failed {
        color: #991b1b;
        background: #fee2e2;
    }

    .payment-unknown {
        color: #555;
        background: #eee;
    }

    /* ORDER BODY */

    .order-card-body {
        padding: 20px 22px;
    }

    .order-product {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding-bottom: 16px;
        border-bottom: 1px solid #eee;
    }

    .order-product + .order-product {
        padding-top: 16px;
    }

    .order-product-info {
        min-width: 0;
    }

    .order-product-info strong {
        display: block;
        color: #222;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
        overflow-wrap: anywhere;
    }

    .order-product-info span {
        display: block;
        font-size: 10px;
        color: #888;
        line-height: 1.7;
    }

    .order-product-price {
        text-align: right;
        white-space: nowrap;
    }

    .order-product-price strong {
        font-size: 12px;
        font-weight: 700;
    }

    .order-product-more {
        margin-top: 12px;
        color: #888;
        font-size: 10px;
    }

    .order-demo-label {
        display: inline-block;
        margin-top: 8px;
        padding: 4px 8px;
        background: #fff7ed;
        color: #c2410c;
        border-radius: 3px;
        font-size: 9px;
        font-weight: 700;
    }

    /* FOOTER */

    .order-card-footer {
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .order-total small {
        display: block;
        color: #888;
        font-size: 9px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .order-total strong {
        display: block;
        color: #c90019;
        font-size: 17px;
        font-weight: 800;
    }

    .order-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 10px 20px;
        background: #c90019;
        color: #fff;
        text-decoration: none;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        transition: .2s;
    }

    .order-detail-btn:hover {
        background: #a80015;
        color: #fff;
    }

    /* EMPTY STATE */

    .orders-empty {
        padding: 65px 20px;
        text-align: center;
        border: 1px dashed #ddd;
        border-radius: 8px;
        background: #fff;
    }

    .orders-empty i {
        display: block;
        font-size: 45px;
        color: #ccc;
        margin-bottom: 15px;
    }

    .orders-empty h3 {
        color: #222;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .orders-empty p {
        color: #888;
        font-size: 12px;
        margin-bottom: 20px;
    }

    .orders-shop-btn {
        display: inline-block;
        padding: 12px 20px;
        background: #c90019;
        color: #fff;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        border-radius: 4px;
    }

    .orders-shop-btn:hover {
        background: #a80015;
        color: #fff;
    }

    /* PAGINATION - CUSTOM IBEX */
    .orders-pagination {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        width: 100%;
        margin: 28px auto 0;
        padding: 0;
        font-family: 'Montserrat', sans-serif;
    }

    .orders-pagination-info {
        color: #777;
        font-size: 12px;
        line-height: 1.5;
        text-align: center;
    }

    .orders-pagination-info strong {
        color: #222;
        font-weight: 700;
    }

    .orders-pagination-nav {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        max-width: 100%;
        padding: 0;
        margin: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    .orders-pagination-nav .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        min-height: 36px;
        padding: 7px 11px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        background: #fff;
        color: #444;
        font-family: inherit;
        font-size: 12px;
        line-height: 1;
        text-decoration: none;
        transition: .2s ease;
    }

    .orders-pagination-nav a.page-link:hover {
        border-color: #c90019;
        background: #fff8f8;
        color: #c90019;
    }

    .orders-pagination-nav .page-link.is-active {
        border-color: #c90019;
        background: #c90019;
        color: #fff;
        font-weight: 700;
        cursor: default;
    }

    .orders-pagination-nav .page-link.is-disabled {
        border-color: #eee;
        background: #f8f8f8;
        color: #b8b8b8;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* RESPONSIVE */

    @media (max-width: 768px) {
        .orders-page {
            padding: 45px 18px 60px;
        }

        .orders-heading h1 {
            font-size: 25px;
        }

        .orders-filter {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .orders-filter a {
            flex-shrink: 0;
        }

        .order-card-header {
            align-items: flex-start;
        }

        .order-status-group {
            align-items: flex-start;
        }

        .order-meta {
            gap: 18px;
        }
    }

    @media (max-width: 600px) {
        .orders-page {
            padding: 35px 15px 55px;
        }

        .orders-heading h1 {
            font-size: 23px;
        }

        .orders-heading p {
            font-size: 11px;
        }

        .orders-search button {
            padding: 0 15px;
        }

        .order-card-header,
        .order-card-body,
        .order-card-footer {
            padding: 15px;
        }

        .order-meta {
            gap: 14px;
        }

        .order-meta-item strong {
            font-size: 10px;
        }

        .order-product {
            align-items: flex-start;
        }

        .order-product-price strong {
            font-size: 10px;
        }

        .order-card-footer {
            align-items: flex-start;
        }

        .order-detail-btn {
            width: 100%;
            text-align: center;
        }

        .order-total strong {
            font-size: 16px;
        }

        .orders-pagination-nav .page-link {
            min-width: 34px;
            min-height: 34px;
            padding: 6px 9px;
            font-size: 11px;
        }

        .orders-pagination-info {
            font-size: 11px;
        }
    }
</style>
@endpush

@section('content')

@php
    $currentStatus = request('status', '');

    $statusLabels = [
        'pending' => 'Menunggu Pembayaran',
        'processing' => 'Sedang Diproses',
        'shipped' => 'Sedang Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $paymentLabels = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Sudah Dibayar',
        'failed' => 'Pembayaran Gagal',
    ];

    $paymentClasses = [
        'pending' => 'payment-pending',
        'paid' => 'payment-paid',
        'failed' => 'payment-failed',
    ];
@endphp

<div class="orders-page">

    {{-- HEADER --}}

    <div class="orders-heading">
        <h1>Pesanan Saya</h1>
        <p>
            Pantau status dan riwayat transaksi pembelian kamu di IBEX Rainwear.
        </p>
    </div>

    {{-- FILTER STATUS --}}

    <div class="orders-filter">

        <a href="{{ route('orders.index') }}"
           class="{{ $currentStatus === '' ? 'active' : '' }}">
            Semua Pesanan
        </a>

        @foreach($statusLabels as $status => $label)

            <a
                href="{{ route('orders.index', ['status' => $status]) }}"
                class="{{ $currentStatus === $status ? 'active' : '' }}"
            >
                {{ $label }}
            </a>

        @endforeach

    </div>

    {{-- SEARCH --}}

    <form action="{{ route('orders.index') }}" method="GET" class="orders-search">

        @if($currentStatus !== '')
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nomor pesanan..."
        >

        <button type="submit">
            Cari
        </button>

    </form>

    {{-- ORDER LIST --}}

    @forelse($orders as $order)

        @php
            $orderStatus = $order->status ?? 'pending';
            $paymentStatus = $order->payment_status ?? 'pending';

            $orderStatusLabel = $statusLabels[$orderStatus]
                ?? ucfirst(str_replace('_', ' ', $orderStatus));

            $paymentStatusLabel = $paymentLabels[$paymentStatus]
                ?? ucfirst(str_replace('_', ' ', $paymentStatus));

            $paymentClass = $paymentClasses[$paymentStatus]
                ?? 'payment-unknown';
        @endphp

        <div class="order-card">

            {{-- CARD HEADER --}}

            <div class="order-card-header">

                <div class="order-meta">

                    <div class="order-meta-item">
                        <small>TANGGAL PESANAN</small>
                        <strong>
                            {{ $order->created_at?->format('d M Y') ?? '-' }}
                        </strong>
                    </div>

                    <div class="order-meta-item">
                        <small>NOMOR PESANAN</small>
                        <strong>{{ $order->order_number }}</strong>
                    </div>

                    <div class="order-meta-item">
                        <small>METODE PEMBAYARAN</small>
                        <strong>
                            {{ strtoupper($order->payment_method ?? '-') }}
                        </strong>
                    </div>

                </div>

                <div class="order-status-group">

                    <span class="order-status-label">
                        STATUS PESANAN
                    </span>

                    <span class="order-status status-{{ $orderStatus }}">
                        {{ $orderStatusLabel }}
                    </span>

                </div>

            </div>

            {{-- CARD BODY --}}

            <div class="order-card-body">

                @forelse($order->items->take(2) as $item)

                    <div class="order-product">

                        <div class="order-product-info">

                            <strong>
                                {{ $item->product->name ?? 'Produk tidak tersedia' }}
                            </strong>

                            <span>
                                {{ $item->quantity }} pcs
                                &times;
                                Rp{{ number_format((float) $item->price, 0, ',', '.') }}
                            </span>

                        </div>

                        <div class="order-product-price">

                            <strong>
                                Rp{{ number_format(
                                    (float) ($item->subtotal ?? ($item->price * $item->quantity)),
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </strong>

                        </div>

                    </div>

                @empty

                    <p>Detail produk tidak tersedia.</p>

                @endforelse

                @if($order->items->count() > 2)

                    <div class="order-product-more">
                        + {{ $order->items->count() - 2 }} produk lainnya
                    </div>

                @endif

                @if($order->payment_type === 'demo')

                    <span class="order-demo-label">
                        TRANSAKSI QRIS DEMO
                    </span>

                @endif

            </div>

            {{-- CARD FOOTER --}}

            <div class="order-card-footer">

                <div class="order-total">

                    <small>TOTAL PEMBAYARAN</small>

                    <strong>
                        Rp{{ number_format(
                            $order->getGrandTotal(),
                            0,
                            ',',
                            '.'
                        ) }}
                    </strong>

                    <div style="margin-top:9px;">

                        <span class="order-status {{ $paymentClass }}">
                            {{ $paymentStatusLabel }}
                        </span>

                    </div>

                </div>

                <a
                    href="{{ route('orders.show', $order->id) }}"
                    class="order-detail-btn"
                >
                    LIHAT DETAIL PESANAN
                </a>

            </div>

        </div>

    @empty

        {{-- EMPTY STATE --}}

        <div class="orders-empty">

            <i class="bi bi-bag-x"></i>

            <h3>Belum Ada Pesanan</h3>

            <p>
                @if(request()->filled('search'))
                    Pesanan dengan nomor tersebut tidak ditemukan.
                @elseif($currentStatus !== '')
                    Belum ada pesanan dengan status ini.
                @else
                    Kamu belum memiliki transaksi pembelian.
                @endif
            </p>

            <a href="{{ route('home') }}" class="orders-shop-btn">
                MULAI BELANJA
            </a>

        </div>

    @endforelse

    {{-- PAGINATION --}}

    @if($orders->hasPages())

        @php
            // Pertahankan parameter pencarian dan filter saat berpindah halaman.
            $orders->appends(request()->query());

            $paginationStart = max(1, $orders->currentPage() - 2);
            $paginationEnd = min($orders->lastPage(), $orders->currentPage() + 2);
        @endphp

        <div class="orders-pagination">

            <p class="orders-pagination-info">
                Menampilkan
                <strong>{{ $orders->firstItem() ?? 0 }}</strong>–<strong>{{ $orders->lastItem() ?? 0 }}</strong>
                dari <strong>{{ $orders->total() }}</strong> pesanan
            </p>

            <nav class="orders-pagination-nav" aria-label="Navigasi halaman pesanan">

                @if ($orders->onFirstPage())
                    <span class="page-link is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </span>
                @else
                    <a class="page-link"
                       href="{{ $orders->previousPageUrl() }}"
                       rel="prev"
                       aria-label="Halaman sebelumnya">
                        &lsaquo;
                    </a>
                @endif

                @foreach ($orders->getUrlRange($paginationStart, $paginationEnd) as $page => $url)
                    @if ($page == $orders->currentPage())
                        <span class="page-link is-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-link" href="{{ $url }}" aria-label="Halaman {{ $page }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach

                @if ($orders->hasMorePages())
                    <a class="page-link"
                       href="{{ $orders->nextPageUrl() }}"
                       rel="next"
                       aria-label="Halaman berikutnya">
                        &rsaquo;
                    </a>
                @else
                    <span class="page-link is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                        &rsaquo;
                    </span>
                @endif

            </nav>
        </div>

    @endif

</div>

@endsection
