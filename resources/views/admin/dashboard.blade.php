@extends('admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* =========================================================
       IBEX ADMIN DASHBOARD
    ========================================================= */

    .dashboard-page {
        width: 100%;
    }

    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 28px;
    }

    .dashboard-title {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #171717;
        line-height: 1.2;
    }

    .dashboard-subtitle {
        margin: 7px 0 0;
        font-size: 14px;
        color: #777;
    }

    .dashboard-date {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 11px 16px;
        font-size: 13px;
        color: #666;
        white-space: nowrap;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    /* =========================================================
       STAT CARDS
    ========================================================= */

    .dashboard-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

    .dashboard-stat-card {
        position: relative;
        min-height: 145px;
        padding: 22px;
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
        overflow: hidden;
        transition: .2s ease;
    }

    .dashboard-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,.07);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .stat-label {
        font-size: 13px;
        color: #777;
        font-weight: 500;
        margin-bottom: 8px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 700;
        color: #171717;
        line-height: 1;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        font-size: 21px;
        background: #f3f3f3;
        color: #222;
    }

    .stat-footer {
        margin-top: 19px;
        font-size: 12px;
        color: #999;
    }

    .stat-red .stat-icon {
        background: #fff0f0;
        color: #e50909;
    }

    .stat-dark .stat-icon {
        background: #eeeeee;
        color: #171717;
    }

    .stat-green .stat-icon {
        background: #edf9f1;
        color: #16803c;
    }

    .stat-blue .stat-icon {
        background: #eef5ff;
        color: #246bce;
    }

    /* =========================================================
       SECOND STAT ROW
    ========================================================= */

    .dashboard-small-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 22px;
    }

    .dashboard-small-card {
        background: #fff;
        border: 1px solid #e9e9e9;
        border-radius: 14px;
        padding: 17px 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .small-label {
        color: #777;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .small-value {
        font-size: 22px;
        font-weight: 700;
        color: #171717;
    }

    .small-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        font-size: 11px;
        color: #999;
    }

    .small-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #aaa;
    }

    .small-dot.pending {
        background: #f0a000;
    }

    .small-dot.processing {
        background: #2878df;
    }

    .small-dot.shipped {
        background: #7b4ed8;
    }

    .small-dot.completed {
        background: #1d9b4c;
    }

    .small-dot.cancelled {
        background: #df3030;
    }

    /* =========================================================
       CONTENT GRID
    ========================================================= */

    .dashboard-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(320px, .85fr);
        gap: 22px;
        margin-bottom: 22px;
    }

    .dashboard-panel {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
        overflow: hidden;
    }

    .panel-header {
        min-height: 68px;
        padding: 18px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #eeeeee;
    }

    .panel-title {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #171717;
    }

    .panel-subtitle {
        margin: 4px 0 0;
        color: #999;
        font-size: 11px;
    }

    .panel-action {
        color: #e50909;
        font-size: 12px;
        font-weight: 600;
    }

    .panel-body {
        padding: 22px;
    }

    /* =========================================================
       SALES CHART
    ========================================================= */

    .sales-summary {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .sales-total-label {
        color: #999;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .sales-total {
        font-size: 25px;
        font-weight: 700;
        color: #171717;
    }

    .chart-wrapper {
        width: 100%;
        height: 270px;
        position: relative;
    }

    .chart-wrapper canvas {
        width: 100% !important;
        height: 100% !important;
    }

    /* =========================================================
       LOW STOCK
    ========================================================= */

    .stock-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .stock-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px;
        border: 1px solid #eeeeee;
        border-radius: 12px;
    }

    .stock-image {
        width: 48px;
        height: 48px;
        border-radius: 9px;
        background: #f5f5f5;
        overflow: hidden;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stock-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .stock-info {
        min-width: 0;
        flex: 1;
    }

    .stock-name {
        font-size: 13px;
        font-weight: 600;
        color: #222;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .stock-category {
        font-size: 11px;
        color: #999;
        margin-top: 3px;
    }

    .stock-number {
        font-size: 12px;
        font-weight: 700;
        color: #e50909;
        white-space: nowrap;
    }

    .empty-state {
        padding: 35px 15px;
        text-align: center;
        color: #999;
        font-size: 13px;
    }

    .empty-state i {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
        color: #ccc;
    }

    /* =========================================================
       LATEST ORDERS
    ========================================================= */

    .orders-table-wrap {
        overflow-x: auto;
    }

    .dashboard-orders-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-orders-table th {
        padding: 13px 22px;
        text-align: left;
        font-size: 11px;
        font-weight: 600;
        color: #999;
        text-transform: uppercase;
        letter-spacing: .3px;
        border-bottom: 1px solid #eeeeee;
        white-space: nowrap;
    }

    .dashboard-orders-table td {
        padding: 15px 22px;
        font-size: 12px;
        color: #444;
        border-bottom: 1px solid #f1f1f1;
        vertical-align: middle;
    }

    .dashboard-orders-table tr:last-child td {
        border-bottom: 0;
    }

    .dashboard-orders-table tbody tr:hover {
        background: #fafafa;
    }

    .order-number {
        font-weight: 700;
        color: #171717;
    }

    .customer-name {
        font-weight: 500;
        color: #333;
    }

    .order-total {
        font-weight: 700;
        color: #171717;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-pending {
        background: #fff5df;
        color: #a96900;
    }

    .status-processing {
        background: #eaf3ff;
        color: #246bce;
    }

    .status-shipped {
        background: #f0eaff;
        color: #6840b7;
    }

    .status-completed {
        background: #eaf8ef;
        color: #198342;
    }

    .status-cancelled {
        background: #ffeded;
        color: #d12d2d;
    }

    .status-default {
        background: #f1f1f1;
        color: #666;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1200px) {

        .dashboard-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-small-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .dashboard-main-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {

        .dashboard-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-date {
            width: 100%;
        }

        .dashboard-stat-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-small-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-title {
            font-size: 23px;
        }

        .panel-header,
        .panel-body {
            padding: 16px;
        }

        .dashboard-orders-table th,
        .dashboard-orders-table td {
            padding-left: 14px;
            padding-right: 14px;
        }
    }

    @media (max-width: 480px) {

        .dashboard-small-grid {
            grid-template-columns: 1fr;
        }

        .stat-value {
            font-size: 25px;
        }
    }

    /* =========================================================
       DASHBOARD CLICKABLE CARDS
    ========================================================= */

    .dashboard-card-link {
        display: block;
        color: inherit;
        text-decoration: none;
        border-radius: 16px;
        cursor: pointer;
    }

    .dashboard-card-link:hover,
    .dashboard-card-link:focus {
        color: inherit;
        text-decoration: none;
    }

    .dashboard-card-link:focus-visible,
    .dashboard-stock-link:focus-visible,
    .dashboard-order-link:focus-visible {
        outline: 3px solid rgba(229, 9, 9, .35);
        outline-offset: 3px;
    }

    .dashboard-status-link {
        border-radius: 14px;
    }

    .dashboard-stock-link {
        display: flex;
        color: inherit;
        text-decoration: none;
        transition: .2s ease;
    }

    .dashboard-stock-link:hover {
        color: inherit;
        background: #fffafa;
        border-color: #f0caca;
        text-decoration: none;
    }

    .dashboard-order-link {
        color: #171717;
        text-decoration: none;
    }

    .dashboard-order-link:hover {
        color: #e50909;
        text-decoration: underline;
    }

</style>
@endpush


@section('content')

<div class="dashboard-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="dashboard-header">

        <div>
            <h1 class="dashboard-title">
                Dashboard
            </h1>

            <p class="dashboard-subtitle">
                Pantau aktivitas dan performa IBEX Rainwear.
            </p>
        </div>

        <div class="dashboard-date">
            <i class="bi bi-calendar3 me-2"></i>
            {{ now()->format('d F Y') }}
        </div>

    </div>


    {{-- =====================================================
         MAIN STATISTICS
    ====================================================== --}}

    <div class="dashboard-stat-grid">

        {{-- Categories --}}
        <a href="{{ route('admin.categories.index') }}" class="dashboard-card-link" aria-label="Buka dashboard-stat-card stat-red"><div class="dashboard-stat-card stat-red">

            <div class="stat-top">

                <div>
                    <div class="stat-label">
                        Categories
                    </div>

                    <div class="stat-value">
                        {{ number_format($categories ?? 0) }}
                    </div>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-grid"></i>
                </div>

            </div>

            <div class="stat-footer">
                Total kategori produk
            </div>

        </div></a>


        {{-- Products --}}
        <a href="{{ route('admin.products.index') }}" class="dashboard-card-link" aria-label="Buka dashboard-stat-card stat-dark"><div class="dashboard-stat-card stat-dark">

            <div class="stat-top">

                <div>
                    <div class="stat-label">
                        Products
                    </div>

                    <div class="stat-value">
                        {{ number_format($products ?? 0) }}
                    </div>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

            </div>

            <div class="stat-footer">
                Total produk tersedia
            </div>

        </div></a>


        {{-- Customers --}}
        <a href="{{ route('admin.customers.index') }}" class="dashboard-card-link" aria-label="Buka dashboard-stat-card stat-blue"><div class="dashboard-stat-card stat-blue">

            <div class="stat-top">

                <div>
                    <div class="stat-label">
                        Customers
                    </div>

                    <div class="stat-value">
                        {{ number_format($customers ?? 0) }}
                    </div>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>

            </div>

            <div class="stat-footer">
                Member dan customer
            </div>

        </div></a>


        {{-- Orders --}}
        <a href="{{ route('admin.orders.index') }}" class="dashboard-card-link" aria-label="Buka dashboard-stat-card stat-green"><div class="dashboard-stat-card stat-green">

            <div class="stat-top">

                <div>
                    <div class="stat-label">
                        Orders
                    </div>

                    <div class="stat-value">
                        {{ number_format($orders ?? 0) }}
                    </div>
                </div>

                <div class="stat-icon">
                    <i class="bi bi-cart-check"></i>
                </div>

            </div>

            <div class="stat-footer">
                Total pesanan
            </div>

        </div></a>

    </div>


    {{-- =====================================================
         ORDER STATUS
    ====================================================== --}}

    <div class="dashboard-small-grid">

        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="dashboard-card-link dashboard-status-link" aria-label="Buka dashboard-small-card"><div class="dashboard-small-card">

            <div class="small-label">
                Pending
            </div>

            <div class="small-value">
                {{ number_format($pendingOrders ?? 0) }}
            </div>

            <div class="small-status">
                <span class="small-dot pending"></span>
                Menunggu proses
            </div>

        </div></a>


        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="dashboard-card-link dashboard-status-link" aria-label="Buka dashboard-small-card"><div class="dashboard-small-card">

            <div class="small-label">
                Processing
            </div>

            <div class="small-value">
                {{ number_format($processingOrders ?? 0) }}
            </div>

            <div class="small-status">
                <span class="small-dot processing"></span>
                Sedang diproses
            </div>

        </div></a>


        <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="dashboard-card-link dashboard-status-link" aria-label="Buka dashboard-small-card"><div class="dashboard-small-card">

            <div class="small-label">
                Shipped
            </div>

            <div class="small-value">
                {{ number_format($shippedOrders ?? 0) }}
            </div>

            <div class="small-status">
                <span class="small-dot shipped"></span>
                Dalam pengiriman
            </div>

        </div></a>


        <a href="{{ route('admin.orders.index', ['tab' => 'history', 'status' => 'completed']) }}" class="dashboard-card-link dashboard-status-link" aria-label="Buka dashboard-small-card"><div class="dashboard-small-card">

            <div class="small-label">
                Completed
            </div>

            <div class="small-value">
                {{ number_format($completedOrders ?? 0) }}
            </div>

            <div class="small-status">
                <span class="small-dot completed"></span>
                Pesanan selesai
            </div>

        </div></a>


        <a href="{{ route('admin.orders.index', ['tab' => 'history', 'status' => 'cancelled']) }}" class="dashboard-card-link dashboard-status-link" aria-label="Buka dashboard-small-card"><div class="dashboard-small-card">

            <div class="small-label">
                Cancelled
            </div>

            <div class="small-value">
                {{ number_format($cancelledOrders ?? 0) }}
            </div>

            <div class="small-status">
                <span class="small-dot cancelled"></span>
                Pesanan dibatalkan
            </div>

        </div></a>

    </div>


    {{-- =====================================================
         SALES + LOW STOCK
    ====================================================== --}}

    <div class="dashboard-main-grid">

        {{-- SALES --}}
        <div class="dashboard-panel">

            <div class="panel-header">

                <div>
                    <h3 class="panel-title">
                        Sales Overview
                    </h3>

                    <p class="panel-subtitle">
                        Penjualan 12 bulan terakhir
                    </p>
                </div>

            </div>

            <div class="panel-body">

                <div class="sales-summary">

                    <div>

                        <div class="sales-total-label">
                            Total Sales
                        </div>

                        <div class="sales-total">
                            Rp {{ number_format($totalSales ?? 0, 0, ',', '.') }}
                        </div>

                    </div>

                </div>

                <div class="chart-wrapper">
                    <canvas id="salesChart"></canvas>
                </div>

            </div>

        </div>


        {{-- LOW STOCK --}}
        <div class="dashboard-panel">

            <div class="panel-header">

                <div>
                    <h3 class="panel-title">
                        Low Stock
                    </h3>

                    <p class="panel-subtitle">
                        Produk dengan stok ≤ 5
                    </p>
                </div>

                <div class="stock-number">
                    {{ number_format($lowStockCount ?? 0) }} produk
                </div>

            </div>

            <div class="panel-body">

                @if(isset($lowStockProducts) && $lowStockProducts->count())

                    <div class="stock-list">

                        @foreach($lowStockProducts as $product)

                            <a href="{{ route('admin.products.edit', ['product' => $product->id]) }}" class="stock-item dashboard-stock-link">

                                <div class="stock-image">

                                    @if(!empty($product->image))

                                        @php
                                            $productImage = $product->image;

                                            if (
                                                !str_starts_with($productImage, 'http://') &&
                                                !str_starts_with($productImage, 'https://') &&
                                                !str_starts_with($productImage, '/')
                                            ) {
                                                $productImage = asset($productImage);
                                            }
                                        @endphp

                                        <img
                                            src="{{ $productImage }}"
                                            alt="{{ $product->name }}"
                                            onerror="this.style.display='none';"
                                        >

                                    @else

                                        <i class="bi bi-image text-muted"></i>

                                    @endif

                                </div>

                                <div class="stock-info">

                                    <div class="stock-name">
                                        {{ $product->name }}
                                    </div>

                                    <div class="stock-category">
                                        {{ $product->category_name ?? 'Tanpa Kategori' }}
                                    </div>

                                </div>

                                <div class="stock-number">
                                    {{ $product->stock }} pcs
                                </div>

                            </a>

                        @endforeach

                    </div>

                @else

                    <div class="empty-state">

                        <i class="bi bi-check-circle"></i>

                        Tidak ada produk dengan stok rendah.

                    </div>

                @endif

            </div>

        </div>

    </div>


    {{-- =====================================================
         LATEST ORDERS
    ====================================================== --}}

    <div class="dashboard-panel">

        <div class="panel-header">

            <div>
                <h3 class="panel-title">
                    Latest Orders
                </h3>

                <p class="panel-subtitle">
                    5 pesanan terbaru
                </p>
            </div>

            <a
                href="{{ route('admin.orders.index') }}"
                class="panel-action"
            >
                Lihat Semua
            </a>

        </div>


        <div class="orders-table-wrap">

            @if(isset($latestOrders) && $latestOrders->count())

                <table class="dashboard-orders-table">

                    <thead>

                        <tr>

                            <th>
                                Order
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Payment
                            </th>

                            <th>
                                Status
                            </th>

                            <th>
                                Date
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($latestOrders as $order)

                            @php

                                $orderStatus = strtolower(
                                    (string) ($order->status ?? 'pending')
                                );

                                $statusClass = match ($orderStatus) {

                                    'pending' =>
                                        'status-pending',

                                    'processing' =>
                                        'status-processing',

                                    'shipped' =>
                                        'status-shipped',

                                    'completed',
                                    'delivered' =>
                                        'status-completed',

                                    'cancelled',
                                    'canceled' =>
                                        'status-cancelled',

                                    default =>
                                        'status-default',

                                };

                                $orderAmount =
                                    $order->grand_total
                                    ?? $order->total_amount
                                    ?? 0;

                            @endphp

                            <tr>

                                <td>

                                    <a
                                        href="{{ route('admin.orders.show', ['order' => $order->id]) }}"
                                        class="order-number dashboard-order-link"
                                    >
                                        {{ $order->order_number ?? '#' . $order->id }}
                                    </a>

                                </td>


                                <td>

                                    <span class="customer-name">
                                        {{ $order->user_name ?? 'Guest' }}
                                    </span>

                                </td>


                                <td>

                                    <span class="order-total">
                                        Rp {{ number_format($orderAmount, 0, ',', '.') }}
                                    </span>

                                </td>


                                <td>
                                    {{ $order->payment_method ?? '-' }}
                                </td>


                                <td>

                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $order->status ?? 'pending' }}
                                    </span>

                                </td>


                                <td>

                                    {{ $order->created_at
                                        ? \Carbon\Carbon::parse($order->created_at)->format('d M Y')
                                        : '-'
                                    }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <div class="empty-state">

                    <i class="bi bi-cart-x"></i>

                    Belum ada pesanan.

                </div>

            @endif

        </div>

    </div>

</div>

@endsection


@push('scripts')

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

    if (!canvas) {
        return;
    }

    const labels = @json($salesLabels ?? []);

    const data = @json($salesData ?? []);

    new Chart(canvas, {

        type: 'line',

        data: {

            labels: labels,

            datasets: [

                {

                    label: 'Sales',

                    data: data,

                    borderColor: '#e50909',

                    backgroundColor: 'rgba(229, 9, 9, 0.08)',

                    borderWidth: 2,

                    pointRadius: 3,

                    pointHoverRadius: 5,

                    fill: true,

                    tension: 0.35

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    grid: {
                        color: '#eeeeee'
                    },

                    ticks: {

                        color: '#999',

                        font: {
                            size: 10
                        },

                        callback: function(value) {

                            if (value >= 1000000) {
                                return 'Rp ' +
                                    (value / 1000000).toFixed(1) +
                                    ' jt';
                            }

                            if (value >= 1000) {
                                return 'Rp ' +
                                    (value / 1000).toFixed(0) +
                                    ' rb';
                            }

                            return value;
                        }

                    }

                },

                x: {

                    grid: {
                        display: false
                    },

                    ticks: {

                        color: '#999',

                        font: {
                            size: 10
                        }

                    }

                }

            }

        }

    });

});

</script>

@endpush