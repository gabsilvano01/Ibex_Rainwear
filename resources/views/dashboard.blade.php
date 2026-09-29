@extends('admin.layouts.app')

@section('title', 'Dashboard - IBEX Rainwear')

@section('content')

<!-- FONT AWESOME -->
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>

<style>
    /* =========================================================
       IBEX DASHBOARD
       Warna tetap mengikuti identitas IBEX:
       Merah #b00000 | Hitam #111 | Putih | Abu-abu
    ========================================================= */

    .ibex-dashboard {
        width: 100%;
        color: #111;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI',
            Roboto, Arial, sans-serif;
    }

    /* =========================================================
       DASHBOARD HEADER
    ========================================================= */

    .dashboard-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
    }

    .dashboard-heading-left h3 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #111;
    }

    .dashboard-heading-left p {
        margin: 4px 0 0;
        font-size: 12px;
        color: #999;
    }

    .dashboard-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid #e8e8e8;
        border-radius: 9px;
        background: #fff;
        color: #666;
        font-size: 12px;
    }

    .dashboard-date i {
        color: #b00000;
    }


    /* =========================================================
       STAT GRID
    ========================================================= */

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 18px;
    }

    .stat-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        padding: 18px;
        transition: all .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        border-color: #d8d8d8;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .05);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: #b00000;
        opacity: 0;
        transition: opacity .25s ease;
    }

    .stat-card:hover::before {
        opacity: 1;
    }

    .stat-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .stat-label {
        color: #999;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .08em;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 9px;
        background: #f5f5f5;
        color: #b00000;
        font-size: 16px;
        transition: all .25s ease;
    }

    .stat-card:hover .stat-icon {
        background: #b00000;
        color: #fff;
    }

    .stat-value {
        font-size: 25px;
        line-height: 1.2;
        font-weight: 700;
        color: #111;
    }

    .stat-value.money {
        display: flex;
        align-items: baseline;
        gap: 4px;
        white-space: nowrap;
    }

    .stat-value.money .currency {
        font-size: 13px;
        font-weight: 600;
        color: #666;
    }

    .stat-value.money .amount {
        font-size: 23px;
        font-weight: 700;
        color: #111;
    }

    .stat-footer {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #f1f1f1;
        color: #999;
        font-size: 10px;
    }

    .stat-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .stat-dot.red {
        background: #b00000;
    }

    .stat-dot.orange {
        background: #d68900;
    }


    /* =========================================================
       STATUS PESANAN
    ========================================================= */

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .section-heading h6 {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: #111;
    }

    .section-heading span {
        color: #999;
        font-size: 11px;
    }

    .status-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .status-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        transition: all .25s ease;
    }

    .status-card:hover {
        transform: translateY(-2px);
        border-color: #d8d8d8;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
    }

    .status-icon {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        font-size: 14px;
    }

    .status-icon.warning {
        background: #fff3cd;
        color: #856404;
    }

    .status-icon.primary {
        background: #cce5ff;
        color: #004085;
    }

    .status-icon.info {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-icon.success {
        background: #d4edda;
        color: #155724;
    }

    .status-icon.danger {
        background: #f8d7da;
        color: #721c24;
    }

    .status-number {
        font-size: 19px;
        line-height: 1.1;
        font-weight: 700;
        color: #111;
    }

    .status-label {
        margin-top: 3px;
        color: #999;
        font-size: 10px;
    }


    /* =========================================================
       MAIN GRID
    ========================================================= */

    .main-dashboard-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(320px, .85fr);
        gap: 16px;
        margin-bottom: 16px;
    }


    /* =========================================================
       DASHBOARD CARD
    ========================================================= */

    .dashboard-card {
        height: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
    }

    .dashboard-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 20px;
        border-bottom: 1px solid #f0f0f0;
    }

    .dashboard-card-title {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #111;
    }

    .dashboard-card-subtitle {
        margin-top: 3px;
        color: #999;
        font-size: 11px;
    }

    .card-action {
        color: #b00000;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }

    .card-action:hover {
        color: #8c0000;
    }


    /* =========================================================
       CHART
    ========================================================= */

    .chart-wrapper {
        position: relative;
        height: 280px;
        padding: 18px 20px 20px;
    }


    /* =========================================================
       ORDER LIST
    ========================================================= */

    .order-list {
        width: 100%;
    }

    .order-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 20px;
        border-bottom: 1px solid #f4f4f4;
        transition: background .2s ease;
    }

    .order-item:hover {
        background: #fafafa;
    }

    .order-item:last-child {
        border-bottom: 0;
    }

    .order-left {
        min-width: 0;
    }

    .order-id {
        margin-bottom: 3px;
        font-size: 12px;
        font-weight: 700;
        color: #111;
    }

    .order-customer {
        overflow: hidden;
        max-width: 180px;
        color: #666;
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .order-date {
        margin-top: 2px;
        color: #aaa;
        font-size: 10px;
    }

    .order-right {
        flex-shrink: 0;
        text-align: right;
    }

    .order-price {
        margin-bottom: 4px;
        color: #111;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-status {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 600;
    }

    .order-status.pending {
        background: #fff3cd;
        color: #856404;
    }

    .order-status.processing {
        background: #cce5ff;
        color: #004085;
    }

    .order-status.shipped {
        background: #d1ecf1;
        color: #0c5460;
    }

    .order-status.completed {
        background: #d4edda;
        color: #155724;
    }

    .order-status.cancelled {
        background: #f8d7da;
        color: #721c24;
    }


    /* =========================================================
       BOTTOM GRID
    ========================================================= */

    .bottom-dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }


    /* =========================================================
       STOCK
    ========================================================= */

    .stock-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px 20px;
        border-bottom: 1px solid #f4f4f4;
    }

    .stock-item:last-child {
        border-bottom: 0;
    }

    .stock-name {
        margin-bottom: 3px;
        font-size: 12px;
        font-weight: 600;
        color: #111;
    }

    .stock-category {
        color: #999;
        font-size: 10px;
    }

    .stock-qty {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .stock-qty.danger {
        background: #fde8e8;
        color: #b00000;
    }

    .stock-qty.warning {
        background: #fff3cd;
        color: #d68900;
    }


    /* =========================================================
       SUMMARY
    ========================================================= */

    .summary-body {
        padding: 10px 20px 15px;
    }

    .summary-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 12px 0;
        border-bottom: 1px solid #f4f4f4;
    }

    .summary-item:last-child {
        border-bottom: 0;
    }

    .summary-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 11px;
    }

    .summary-label i {
        width: 14px;
        text-align: center;
        font-size: 10px;
    }

    .summary-value {
        min-width: 25px;
        text-align: right;
        color: #111;
        font-size: 13px;
        font-weight: 700;
    }

    .summary-value.warning {
        color: #856404;
    }

    .summary-value.primary {
        color: #004085;
    }

    .summary-value.info {
        color: #0c5460;
    }

    .summary-value.success {
        color: #155724;
    }

    .summary-value.danger {
        color: #721c24;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 150px;
        padding: 25px 20px;
        text-align: center;
        color: #999;
    }

    .empty-state i {
        margin-bottom: 8px;
        font-size: 25px;
        opacity: .35;
    }

    .empty-state p {
        margin: 0;
        font-size: 11px;
    }


    /* =========================================================
       ANIMATION
    ========================================================= */

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade {
        opacity: 0;
        animation: fadeInUp .4s ease forwards;
    }

    .delay-1 {
        animation-delay: .05s;
    }

    .delay-2 {
        animation-delay: .10s;
    }

    .delay-3 {
        animation-delay: .15s;
    }

    .delay-4 {
        animation-delay: .20s;
    }

    .delay-5 {
        animation-delay: .25s;
    }

    .delay-6 {
        animation-delay: .30s;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {

        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .main-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 768px) {

        .dashboard-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .stat-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .status-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .bottom-dashboard-grid {
            grid-template-columns: 1fr;
        }
    }


    @media (max-width: 480px) {

        .stat-grid {
            grid-template-columns: 1fr;
        }

        .status-grid {
            grid-template-columns: 1fr 1fr;
        }

        .dashboard-card-header {
            padding: 15px;
        }

        .chart-wrapper {
            height: 230px;
            padding: 15px;
        }

        .order-item,
        .stock-item {
            padding-left: 15px;
            padding-right: 15px;
        }
    }
</style>


<div class="ibex-dashboard">

    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="dashboard-heading animate-fade">

        <div class="dashboard-heading-left">

            <h3>Dashboard</h3>

            <p>
                Pantau aktivitas dan performa toko IBEX Rainwear
            </p>

        </div>

        <div class="dashboard-date">

            <i class="fas fa-calendar-alt"></i>

            {{ now()->translatedFormat('d F Y') }}

        </div>

    </div>


    <!-- =====================================================
         STATISTICS
    ====================================================== -->

    <div class="stat-grid">

        <!-- TOTAL PESANAN -->
        <div class="stat-card animate-fade delay-1">

            <div class="stat-card-top">

                <span class="stat-label">
                    Total Pesanan
                </span>

                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($orders ?? 0) }}
            </div>

            <div class="stat-footer">

                <span class="stat-dot orange"></span>

                {{ number_format($pendingOrders ?? 0) }}
                pesanan menunggu

            </div>

        </div>


        <!-- TOTAL PENJUALAN -->
        <div class="stat-card animate-fade delay-2">

            <div class="stat-card-top">

                <span class="stat-label">
                    Total Penjualan
                </span>

                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>

            </div>

            <div class="stat-value money">

                <span class="currency">
                    Rp
                </span>

                <span class="amount">
                    {{ number_format($totalSales ?? 0, 0, ',', '.') }}
                </span>

            </div>

            <div class="stat-footer">

                <span class="stat-dot red"></span>

                Dari pesanan yang selesai

            </div>

        </div>


        <!-- PRODUK -->
        <div class="stat-card animate-fade delay-3">

            <div class="stat-card-top">

                <span class="stat-label">
                    Total Produk
                </span>

                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($products ?? 0) }}
            </div>

            <div class="stat-footer">

                <span class="stat-dot red"></span>

                {{ number_format($lowStockCount ?? 0) }}
                stok menipis

            </div>

        </div>


        <!-- PELANGGAN -->
        <div class="stat-card animate-fade delay-4">

            <div class="stat-card-top">

                <span class="stat-label">
                    Pelanggan
                </span>

                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($customers ?? 0) }}
            </div>

            <div class="stat-footer">

                <span class="stat-dot red"></span>

                Akun pelanggan terdaftar

            </div>

        </div>

    </div>


    <!-- =====================================================
         ADDITIONAL DATA
    ====================================================== -->

    <div class="stat-grid">

        <!-- KATEGORI -->
        <div class="stat-card animate-fade delay-1">

            <div class="stat-card-top">

                <span class="stat-label">
                    Kategori
                </span>

                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($categories ?? 0) }}
            </div>

            <div class="stat-footer">
                Kategori produk aktif
            </div>

        </div>


        <!-- BANNER -->
        <div class="stat-card animate-fade delay-2">

            <div class="stat-card-top">

                <span class="stat-label">
                    Banner
                </span>

                <div class="stat-icon">
                    <i class="fas fa-images"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($banners ?? 0) }}
            </div>

            <div class="stat-footer">
                Banner tersedia di sistem
            </div>

        </div>


        <!-- PESANAN DIPROSES -->
        <div class="stat-card animate-fade delay-3">

            <div class="stat-card-top">

                <span class="stat-label">
                    Diproses
                </span>

                <div class="stat-icon">
                    <i class="fas fa-spinner"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($processingOrders ?? 0) }}
            </div>

            <div class="stat-footer">
                Pesanan sedang diproses
            </div>

        </div>


        <!-- PESANAN DIKIRIM -->
        <div class="stat-card animate-fade delay-4">

            <div class="stat-card-top">

                <span class="stat-label">
                    Dikirim
                </span>

                <div class="stat-icon">
                    <i class="fas fa-truck"></i>
                </div>

            </div>

            <div class="stat-value">
                {{ number_format($shippedOrders ?? 0) }}
            </div>

            <div class="stat-footer">
                Pesanan dalam pengiriman
            </div>

        </div>

    </div>


    <!-- =====================================================
         STATUS PESANAN
    ====================================================== -->

    <div class="section-heading">

        <h6>Status Pesanan</h6>

        <span>
            Kondisi pesanan saat ini
        </span>

    </div>


    <div class="status-grid">

        <!-- MENUNGGU -->
        <div class="status-card animate-fade delay-1">

            <div class="status-icon warning">
                <i class="fas fa-clock"></i>
            </div>

            <div>

                <div class="status-number">
                    {{ number_format($pendingOrders ?? 0) }}
                </div>

                <div class="status-label">
                    Menunggu
                </div>

            </div>

        </div>


        <!-- DIPROSES -->
        <div class="status-card animate-fade delay-2">

            <div class="status-icon primary">
                <i class="fas fa-spinner"></i>
            </div>

            <div>

                <div class="status-number">
                    {{ number_format($processingOrders ?? 0) }}
                </div>

                <div class="status-label">
                    Diproses
                </div>

            </div>

        </div>


        <!-- DIKIRIM -->
        <div class="status-card animate-fade delay-3">

            <div class="status-icon info">
                <i class="fas fa-truck"></i>
            </div>

            <div>

                <div class="status-number">
                    {{ number_format($shippedOrders ?? 0) }}
                </div>

                <div class="status-label">
                    Dikirim
                </div>

            </div>

        </div>


        <!-- SELESAI -->
        <div class="status-card animate-fade delay-4">

            <div class="status-icon success">
                <i class="fas fa-check-circle"></i>
            </div>

            <div>

                <div class="status-number">
                    {{ number_format($completedOrders ?? 0) }}
                </div>

                <div class="status-label">
                    Selesai
                </div>

            </div>

        </div>


        <!-- DIBATALKAN -->
        <div class="status-card animate-fade delay-5">

            <div class="status-icon danger">
                <i class="fas fa-times-circle"></i>
            </div>

            <div>

                <div class="status-number">
                    {{ number_format($cancelledOrders ?? 0) }}
                </div>

                <div class="status-label">
                    Dibatalkan
                </div>

            </div>

        </div>

    </div>


    <!-- =====================================================
         GRAFIK + PESANAN TERBARU
    ====================================================== -->

    <div class="main-dashboard-grid">

        <!-- GRAFIK -->
        <div class="dashboard-card animate-fade delay-3">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-title">
                        Gambaran Umum Penjualan
                    </div>

                    <div class="dashboard-card-subtitle">
                        Performa penjualan dalam 12 bulan terakhir
                    </div>

                </div>

                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

            </div>

            <div class="chart-wrapper">

                <canvas id="salesChart"></canvas>

            </div>

        </div>


        <!-- PESANAN TERBARU -->
        <div class="dashboard-card animate-fade delay-4">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-title">
                        Pesanan Terbaru
                    </div>

                    <div class="dashboard-card-subtitle">
                        Aktivitas pesanan terbaru
                    </div>

                </div>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="card-action">

                    Lihat semua
                    <i class="fas fa-arrow-right ms-1"></i>

                </a>

            </div>


            <div class="order-list">

                @forelse($latestOrders ?? [] as $order)

                    <div class="order-item">

                        <div class="order-left">

                            <div class="order-id">

                                #{{ $order->order_number ?? 'ORD-000' }}

                            </div>

                            <div class="order-customer">

                                {{ $order->user_name ?? 'Guest Customer' }}

                            </div>

                            <div class="order-date">

                                @if($order->created_at)

                                    {{ date(
                                        'd M Y, H:i',
                                        strtotime($order->created_at)
                                    ) }}

                                @else

                                    -

                                @endif

                            </div>

                        </div>


                        <div class="order-right">

                            <div class="order-price">

                                Rp
                                {{ number_format(
                                    $order->grand_total
                                    ?? $order->total_amount
                                    ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>


                            @php

                                $statusMap = [

                                    'pending' => [
                                        'label' => 'Menunggu',
                                        'class' => 'pending'
                                    ],

                                    'processing' => [
                                        'label' => 'Diproses',
                                        'class' => 'processing'
                                    ],

                                    'shipped' => [
                                        'label' => 'Dikirim',
                                        'class' => 'shipped'
                                    ],

                                    'completed' => [
                                        'label' => 'Selesai',
                                        'class' => 'completed'
                                    ],

                                    'cancelled' => [
                                        'label' => 'Dibatalkan',
                                        'class' => 'cancelled'
                                    ],

                                ];

                                $status = $statusMap[
                                    $order->status ?? ''
                                ] ?? [
                                    'label' => ucfirst(
                                        $order->status ?? 'Unknown'
                                    ),
                                    'class' => 'pending'
                                ];

                            @endphp


                            <span
                                class="order-status {{ $status['class'] }}">

                                {{ $status['label'] }}

                            </span>

                        </div>

                    </div>

                @empty

                    <div class="empty-state">

                        <i class="fas fa-receipt"></i>

                        <p>
                            Belum ada pesanan.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    <!-- =====================================================
         STOK + RINGKASAN
    ====================================================== -->

    <div class="bottom-dashboard-grid">

        <!-- STOK MENIPIS -->
        <div class="dashboard-card animate-fade delay-5">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-title">
                        Stok Menipis
                    </div>

                    <div class="dashboard-card-subtitle">
                        Produk yang membutuhkan perhatian
                    </div>

                </div>

                <div class="stat-icon">
                    <i class="fas fa-box-open"></i>
                </div>

            </div>


            @forelse($lowStockProducts ?? [] as $product)

                <div class="stock-item">

                    <div>

                        <div class="stock-name">

                            {{ $product->name ?? 'Produk' }}

                        </div>

                        <div class="stock-category">

                            {{ $product->category_name ?? 'Tanpa kategori' }}

                        </div>

                    </div>


                    @if(($product->stock ?? 0) <= 2)

                        <span class="stock-qty danger">

                            <i class="fas fa-exclamation-circle"></i>

                            {{ number_format($product->stock ?? 0) }}
                            pcs

                        </span>

                    @else

                        <span class="stock-qty warning">

                            <i class="fas fa-exclamation-triangle"></i>

                            {{ number_format($product->stock ?? 0) }}
                            pcs

                        </span>

                    @endif

                </div>

            @empty

                <div class="empty-state">

                    <i class="fas fa-check-circle"></i>

                    <p>
                        Semua stok produk masih aman.
                    </p>

                </div>

            @endforelse

        </div>


        <!-- RINGKASAN PESANAN -->
        <div class="dashboard-card animate-fade delay-6">

            <div class="dashboard-card-header">

                <div>

                    <div class="dashboard-card-title">
                        Ringkasan Pesanan
                    </div>

                    <div class="dashboard-card-subtitle">
                        Kondisi pesanan saat ini
                    </div>

                </div>

                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>

            </div>


            <div class="summary-body">

                <!-- PENDING -->
                <div class="summary-item">

                    <div class="summary-label">

                        <i class="fas fa-clock"></i>

                        Menunggu pembayaran / konfirmasi

                    </div>

                    <div class="summary-value warning">

                        {{ number_format($pendingOrders ?? 0) }}

                    </div>

                </div>


                <!-- PROCESSING -->
                <div class="summary-item">

                    <div class="summary-label">

                        <i class="fas fa-spinner"></i>

                        Sedang diproses

                    </div>

                    <div class="summary-value primary">

                        {{ number_format($processingOrders ?? 0) }}

                    </div>

                </div>


                <!-- SHIPPED -->
                <div class="summary-item">

                    <div class="summary-label">

                        <i class="fas fa-truck"></i>

                        Sedang dikirim

                    </div>

                    <div class="summary-value info">

                        {{ number_format($shippedOrders ?? 0) }}

                    </div>

                </div>


                <!-- COMPLETED -->
                <div class="summary-item">

                    <div class="summary-label">

                        <i class="fas fa-check-circle"></i>

                        Pesanan selesai

                    </div>

                    <div class="summary-value success">

                        {{ number_format($completedOrders ?? 0) }}

                    </div>

                </div>


                <!-- CANCELLED -->
                <div class="summary-item">

                    <div class="summary-label">

                        <i class="fas fa-times-circle"></i>

                        Pesanan dibatalkan

                    </div>

                    <div class="summary-value danger">

                        {{ number_format($cancelledOrders ?? 0) }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     CHART.JS
========================================================= -->

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('salesChart');

    if (!canvas) {
        console.warn('Canvas salesChart tidak ditemukan.');
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | DATA GRAFIK
    |--------------------------------------------------------------------------
    */

    const labels = {!! json_encode($salesLabels ?? []) !!};

    const salesData = {!! json_encode($salesData ?? []) !!};


    /*
    |--------------------------------------------------------------------------
    | NORMALISASI DATA
    |--------------------------------------------------------------------------
    */

    const chartLabels = Array.isArray(labels)
        ? labels
        : [];

    const chartValues = Array.isArray(salesData)
        ? salesData.map(function (value) {
            return Number(value) || 0;
        })
        : [];


    /*
    |--------------------------------------------------------------------------
    | HAPUS CHART LAMA
    |--------------------------------------------------------------------------
    */

    if (window.ibexSalesChart) {
        window.ibexSalesChart.destroy();
    }


    /*
    |--------------------------------------------------------------------------
    | BUAT CHART
    |--------------------------------------------------------------------------
    */

    window.ibexSalesChart = new Chart(canvas, {

        type: 'line',

        data: {

            labels: chartLabels,

            datasets: [
                {
                    label: 'Penjualan',

                    data: chartValues,

                    borderColor: '#b00000',

                    backgroundColor: 'rgba(176, 0, 0, 0.08)',

                    borderWidth: 2.5,

                    fill: true,

                    tension: 0.4,

                    pointRadius: 4,

                    pointHoverRadius: 7,

                    pointBackgroundColor: '#b00000',

                    pointBorderColor: '#ffffff',

                    pointBorderWidth: 2
                }
            ]
        },


        /*
        |--------------------------------------------------------------------------
        | OPTIONS
        |--------------------------------------------------------------------------
        */

        options: {

            responsive: true,

            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },


            plugins: {

                legend: {
                    display: false
                },


                tooltip: {

                    backgroundColor: '#111',

                    titleColor: '#fff',

                    bodyColor: '#fff',

                    padding: 10,

                    displayColors: false,

                    callbacks: {

                        label: function (context) {

                            const value =
                                Number(context.parsed.y) || 0;

                            return 'Rp ' +
                                value.toLocaleString('id-ID');
                        }
                    }
                }
            },


            /*
            |--------------------------------------------------------------------------
            | AXIS
            |--------------------------------------------------------------------------
            */

            scales: {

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
                },


                y: {

                    beginAtZero: true,

                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },

                    ticks: {

                        color: '#999',

                        font: {
                            size: 10
                        },

                        callback: function (value) {

                            value = Number(value) || 0;


                            if (value >= 1000000) {

                                return 'Rp ' +
                                    (value / 1000000).toFixed(1) +
                                    ' Jt';
                            }


                            if (value >= 1000) {

                                return 'Rp ' +
                                    (value / 1000).toFixed(0) +
                                    ' K';
                            }


                            return 'Rp ' +
                                value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

});
</script>

@endsection