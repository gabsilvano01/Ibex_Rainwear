@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ORDER PAGE DATA
    |--------------------------------------------------------------------------
    | Semua tetap berada di index.blade.php dulu.
    | Nanti setelah tampilan sudah final baru kita pecah ke partials/components.
    */

    $statuses = [
        'pending'   => 'Pending',
        'processing'=> 'Processing',
        'shipped'   => 'Shipped',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    $statusIcons = [
        'pending'   => 'bi-clock',
        'processing'=> 'bi-gear',
        'shipped'   => 'bi-truck',
        'completed' => 'bi-check-circle',
        'cancelled' => 'bi-x-circle',
    ];

    /*
     * Statistik ($totalOrders dan $stats) berasal dari OrderController.
     * Jangan dihitung ulang dari $orders karena $orders sudah mengikuti
     * filter/pencarian yang sedang aktif.
     */

    $filterCount = collect([
        request('status'),
        request('payment_status'),
        request('payment_method'),
        request('customer'),
        request('product'),
        request('agent'),
        request('date_from'),
        request('date_to'),
        request('order_number'),
    ])->filter(fn ($value) => filled($value))->count();

    $hasFilters = $filterCount > 0 || filled(request('search'));
@endphp

<style>
/* ============================================================
   IBEX ORDERS PAGE
============================================================ */

.orders-page {
    color: #111;
    width: 100%;
}

.orders-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 3px 18px rgba(0,0,0,.035);
}

/* HEADER */
.orders-header {
    padding: 24px 24px 20px;
    border-bottom: 1px solid #eee;
    background: #fff;
}

.orders-header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.orders-title {
    margin: 0 0 5px;
    font-size: 22px;
    line-height: 1.25;
    font-weight: 800;
    letter-spacing: -.02em;
}

.orders-subtitle {
    margin: 0;
    color: #8b8b8b;
    font-size: 13px;
}

.order-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #111;
    color: #fff;
    border-radius: 9px;
    padding: 8px 12px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* ============================================================
   STATS
============================================================ */

.orders-stats {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
    padding: 18px 22px;
    background: #fafafa;
    border-bottom: 1px solid #eee;
}

.order-stat {
    position: relative;
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
    padding: 14px;
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    color: #111;
    text-decoration: none;
    transition: .2s ease;
}

.order-stat:hover {
    transform: translateY(-1px);
    border-color: #cfcfcf;
    box-shadow: 0 5px 14px rgba(0,0,0,.06);
    color: #111;
}

.order-stat.active {
    border-color: #111;
    box-shadow: inset 0 0 0 1px #111;
}

.stat-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f2f2f2;
    color: #111;
    font-size: 16px;
}

.order-stat.active .stat-icon {
    background: #111;
    color: #fff;
}

.stat-content {
    min-width: 0;
}

.stat-label {
    display: block;
    margin-bottom: 2px;
    color: #888;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    white-space: nowrap;
}

.stat-value {
    display: block;
    color: #111;
    font-size: 19px;
    line-height: 1.1;
    font-weight: 800;
}

/* TOOLBAR */
.orders-toolbar {
    padding: 16px 22px;
    border-bottom: 1px solid #eee;
    background: #fff;
}

.orders-toolbar-inner {
    display: flex;
    align-items: center;
    gap: 9px;
}

.orders-search {
    position: relative;
    flex: 1;
    min-width: 180px;
}

.orders-search i {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: #999;
    pointer-events: none;
}

.orders-search input {
    width: 100%;
    height: 42px;
    border: 1px solid #ddd;
    border-radius: 9px;
    padding: 0 14px 0 38px;
    font-size: 13px;
    outline: none;
    background: #fff;
}

.orders-search input:focus {
    border-color: #111;
    box-shadow: 0 0 0 3px rgba(0,0,0,.04);
}

.toolbar-btn {
    height: 42px;
    border-radius: 9px;
    padding: 0 16px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    white-space: nowrap;
}

.filter-btn {
    background: #fff;
    border: 1px solid #ddd;
    color: #222;
}

.filter-btn:hover {
    background: #f7f7f7;
}

.export-btn {
    background: #111;
    border: 1px solid #111;
    color: #fff;
}

.export-btn:hover {
    background: #b00000;
    border-color: #b00000;
    color: #fff;
}

/* ACTIVE FILTER */
.active-filter {
    padding: 10px 22px;
    border-bottom: 1px solid #eee;
    background: #fafafa;
}

.filter-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #111;
    color: #fff;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    margin-right: 5px;
    margin-bottom: 4px;
}

.clear-filter {
    color: #b00000;
    font-size: 11px;
    text-decoration: none;
    margin-left: 5px;
    font-weight: 700;
}

/* TABLE */
.table-wrap {
    width: 100%;
    overflow-x: auto;
}

.orders-table {
    margin: 0;
    min-width: 850px;
}

.orders-table thead th {
    background: #f7f7f7;
    color: #777;
    border-bottom: 1px solid #e5e5e5;
    padding: 14px 16px;
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .05em;
    white-space: nowrap;
}

.orders-table tbody td {
    padding: 15px 16px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 13px;
    color: #444;
    vertical-align: middle;
}

.orders-table tbody tr:last-child td {
    border-bottom: none;
}

.orders-table tbody tr:hover {
    background: #fafafa;
}

.order-number {
    color: #111;
    font-weight: 800;
    font-size: 13px;
}

.order-customer {
    color: #111;
    font-weight: 700;
    font-size: 13px;
}

.order-email {
    color: #999;
    font-size: 11px;
    margin-top: 2px;
}

.order-total {
    color: #111;
    font-weight: 800;
    white-space: nowrap;
}

.order-date {
    color: #555;
    white-space: nowrap;
}

/* STATUS */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 7px;
    padding: 6px 9px;
    font-size: 10px;
    font-weight: 800;
    white-space: nowrap;
}

.status-pending {
    background: #fff3cd;
    color: #8a6500;
}

.status-processing {
    background: #e7f0ff;
    color: #0d5dcc;
}

.status-shipped {
    background: #eee8ff;
    color: #6337b5;
}

.status-completed {
    background: #e4f7ed;
    color: #167345;
}

.status-cancelled {
    background: #fde7e9;
    color: #b4232e;
}

.status-default {
    background: #eee;
    color: #666;
}

/* PAYMENT */
.payment-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 12px;
    font-weight: 700;
}

.payment-paid { color: #198754; }
.payment-pending { color: #b58100; }
.payment-failed { color: #dc3545; }
.payment-refunded { color: #6337b5; }
.payment-default { color: #777; }

/* DETAIL */
.detail-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #ddd;
    background: #fff;
    color: #222;
    border-radius: 8px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
}

.detail-btn:hover {
    background: #b00000;
    border-color: #b00000;
    color: #fff;
}

/* ALERT */
.success-alert {
    border: 0;
    border-left: 4px solid #b00000;
    background: #f8f8f8;
    color: #333;
    border-radius: 8px;
    font-size: 13px;
}

/* EMPTY */
.empty-orders {
    padding: 65px 20px !important;
    text-align: center;
}

.empty-orders i {
    color: #ccc;
    font-size: 38px;
}

.empty-orders h6 {
    color: #555;
    margin-top: 15px;
}

.empty-orders small {
    color: #999;
}

/* PAGINATION */
.orders-pagination {
    padding: 15px 20px;
    border-top: 1px solid #eee;
}

/* ============================================================
   DRAWER
============================================================ */

.ibex-drawer-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.38);
    z-index: 1050;
    opacity: 0;
    visibility: hidden;
    transition: .25s ease;
}

.ibex-drawer-overlay.active {
    opacity: 1;
    visibility: visible;
}

.ibex-drawer {
    position: fixed;
    top: 0;
    right: -440px;
    width: 440px;
    max-width: 92%;
    height: 100vh;
    background: #fff;
    z-index: 1051;
    box-shadow: -8px 0 30px rgba(0,0,0,.13);
    transition: .3s ease;
    display: flex;
    flex-direction: column;
}

.ibex-drawer.active {
    right: 0;
}

.ibex-drawer-header {
    padding: 20px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.ibex-drawer-title {
    font-size: 18px;
    font-weight: 800;
    margin: 0;
}

.ibex-drawer-close {
    width: 34px;
    height: 34px;
    border: 0;
    background: #f5f5f5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.ibex-drawer-body {
    padding: 20px;
    overflow-y: auto;
    flex: 1;
}

.filter-section {
    margin-bottom: 22px;
}

.filter-section-title {
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 10px;
    color: #222;
}

.ibex-radio {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 9px;
    font-size: 13px;
    cursor: pointer;
}

.ibex-radio input {
    accent-color: #b00000;
}

.ibex-input,
.ibex-select {
    width: 100%;
    height: 42px;
    border: 1px solid #d8d8d8;
    border-radius: 8px;
    padding: 0 12px;
    font-size: 12px;
    color: #333;
    background: #fff;
    outline: none;
}

.ibex-input:focus,
.ibex-select:focus {
    border-color: #111;
    box-shadow: 0 0 0 3px rgba(0,0,0,.04);
}

.date-group {
    display: flex;
    gap: 8px;
}

.date-group > div {
    flex: 1;
}

.date-label {
    font-size: 10px;
    color: #999;
    margin-bottom: 5px;
}

.ibex-drawer-footer {
    padding: 15px 20px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 10px;
}

.drawer-reset {
    flex: 1;
    height: 42px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #222;
}

.drawer-submit {
    flex: 2;
    height: 42px;
    background: #111;
    border: 1px solid #111;
    color: #fff;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
}

.drawer-submit:hover {
    background: #b00000;
    border-color: #b00000;
}

/* EXPORT */
.export-info {
    background: #f1f3f5;
    border-radius: 9px;
    padding: 13px;
    font-size: 12px;
    line-height: 1.6;
    margin-bottom: 20px;
}

.export-info i {
    margin-right: 5px;
}

.export-total {
    font-weight: 800;
}

.export-format {
    display: flex;
    gap: 25px;
    margin-top: 10px;
}

.export-format label {
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 7px;
    cursor: pointer;
}

.export-format input {
    accent-color: #b00000;
}

.export-download {
    width: 100%;
    height: 42px;
    border: 0;
    border-radius: 8px;
    background: #111;
    color: #fff;
    font-size: 13px;
    font-weight: 800;
}

.export-download:hover {
    background: #b00000;
}

/* ============================================================
   RESPONSIVE
============================================================ */

@media (max-width: 1200px) {
    .orders-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .orders-header {
        padding: 18px;
    }

    .orders-header-content {
        align-items: flex-start;
    }

    .order-count {
        display: none;
    }

    .orders-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        padding: 14px;
    }

    .orders-toolbar {
        padding: 14px;
    }

    .orders-toolbar-inner {
        flex-wrap: wrap;
    }

    .orders-search {
        width: 100%;
        flex-basis: 100%;
    }

    .toolbar-btn {
        flex: 1;
    }

    .ibex-drawer {
        width: 100%;
        max-width: 100%;
    }
}

@media (max-width: 480px) {
    .orders-title {
        font-size: 19px;
    }

    .orders-stats {
        grid-template-columns: 1fr;
    }

    .order-stat {
        padding: 12px;
    }
}
</style>

<div class="orders-page">

    {{-- ========================================================
         SUCCESS MESSAGE
    ========================================================= --}}
    @if(session('success'))
        <div class="alert success-alert alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    {{-- ========================================================
         MAIN ORDER CARD
    ========================================================= --}}
    <div class="orders-card">

        {{-- HEADER --}}
        <div class="orders-header">
            <div class="orders-header-content">

                <div>
                    <h4 class="orders-title">Order Management</h4>
                    <p class="orders-subtitle">
                        Kelola data pesanan pelanggan IBEX Rainwear.
                    </p>
                </div>

                <span class="order-count">
                    <i class="bi bi-bag"></i>
                    {{ $totalOrders }}
                    {{ $totalOrders == 1 ? 'Order' : 'Orders' }}
                </span>

            </div>
        </div>

        {{-- ====================================================
             STATUS / STATS
        ===================================================== --}}
        <div class="orders-stats">

            <a href="{{ route('admin.orders.index') }}"
               class="order-stat {{ !request('status') ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-grid"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">All Orders</span>
                    <span class="stat-value">{{ $totalOrders }}</span>
                </div>

            </a>

            <a href="{{ route('admin.orders.index', array_merge(request()->except('page', 'status'), ['status' => 'pending'])) }}"
               class="order-stat {{ request('status') === 'pending' ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-clock"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">Pending</span>
                    <span class="stat-value">{{ $stats['pending'] }}</span>
                </div>

            </a>

            <a href="{{ route('admin.orders.index', array_merge(request()->except('page', 'status'), ['status' => 'processing'])) }}"
               class="order-stat {{ request('status') === 'processing' ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-gear"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">Processing</span>
                    <span class="stat-value">{{ $stats['processing'] }}</span>
                </div>

            </a>

            <a href="{{ route('admin.orders.index', array_merge(request()->except('page', 'status'), ['status' => 'shipped'])) }}"
               class="order-stat {{ request('status') === 'shipped' ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-truck"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">Shipped</span>
                    <span class="stat-value">{{ $stats['shipped'] }}</span>
                </div>

            </a>

            <a href="{{ route('admin.orders.index', array_merge(request()->except('page', 'status'), ['status' => 'completed'])) }}"
               class="order-stat {{ request('status') === 'completed' ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">Completed</span>
                    <span class="stat-value">{{ $stats['completed'] }}</span>
                </div>

            </a>

            <a href="{{ route('admin.orders.index', array_merge(request()->except('page', 'status'), ['status' => 'cancelled'])) }}"
               class="order-stat {{ request('status') === 'cancelled' ? 'active' : '' }}">

                <div class="stat-icon">
                    <i class="bi bi-x-circle"></i>
                </div>

                <div class="stat-content">
                    <span class="stat-label">Cancelled</span>
                    <span class="stat-value">{{ $stats['cancelled'] }}</span>
                </div>

            </a>

        </div>

        {{-- ====================================================
             TOOLBAR
        ===================================================== --}}
        <div class="orders-toolbar">

            <div class="orders-toolbar-inner">

                {{-- SEARCH --}}
                <form method="GET"
                      action="{{ route('admin.orders.index') }}"
                      class="orders-search">

                    @foreach(request()->except('search', 'page') as $key => $value)

                        @if(is_array($value))

                            @foreach($value as $item)
                                <input type="hidden"
                                       name="{{ $key }}[]"
                                       value="{{ $item }}">
                            @endforeach

                        @else

                            <input type="hidden"
                                   name="{{ $key }}"
                                   value="{{ $value }}">

                        @endif

                    @endforeach

                    <i class="bi bi-search"></i>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari order, customer, email, atau HP..."
                           autocomplete="off">

                </form>

                {{-- FILTER --}}
                <button type="button"
                        class="toolbar-btn filter-btn"
                        onclick="openDrawer('filterDrawer')">

                    <i class="bi bi-sliders"></i>
                    Filter

                    @if($filterCount > 0)
                        <span class="badge rounded-pill bg-danger">
                            {{ $filterCount }}
                        </span>
                    @endif

                </button>

                {{-- EXPORT --}}
                <button type="button"
                        class="toolbar-btn export-btn"
                        onclick="openDrawer('exportDrawer')">

                    <i class="bi bi-download"></i>
                    Export

                </button>

            </div>

        </div>

        {{-- ====================================================
             ACTIVE FILTER
        ===================================================== --}}
        @if($hasFilters)

            <div class="active-filter">

                <span class="text-muted me-2" style="font-size:11px;">
                    Filter aktif:
                </span>

                @if(request('search'))
                    <span class="filter-chip">
                        Search: {{ request('search') }}
                    </span>
                @endif

                @if(request('status'))
                    <span class="filter-chip">
                        Status: {{ strtoupper(request('status')) }}
                    </span>
                @endif

                @if(request('payment_status'))
                    <span class="filter-chip">
                        Payment: {{ strtoupper(request('payment_status')) }}
                    </span>
                @endif

                @if(request('payment_method'))
                    <span class="filter-chip">
                        Pembayaran: {{ request('payment_method') }}
                    </span>
                @endif

                @if(request('customer'))
                    <span class="filter-chip">
                        Customer: {{ request('customer') }}
                    </span>
                @endif

                @if(request('product'))
                    <span class="filter-chip">
                        Produk: {{ request('product') }}
                    </span>
                @endif

                @if(request('agent'))
                    <span class="filter-chip">
                        Kurir: {{ request('agent') }}
                    </span>
                @endif

                @if(request('date_from'))
                    <span class="filter-chip">
                        Dari: {{ request('date_from') }}
                    </span>
                @endif

                @if(request('date_to'))
                    <span class="filter-chip">
                        Sampai: {{ request('date_to') }}
                    </span>
                @endif

                <a href="{{ route('admin.orders.index') }}"
                   class="clear-filter">
                    Reset semua
                </a>

            </div>

        @endif

        {{-- ====================================================
             TABLE
        ===================================================== --}}
        <div class="table-wrap">

            <table class="table orders-table align-middle">

                <thead>
                    <tr>
                        <th width="60">No</th>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Tanggal</th>
                        <th width="110" class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)

                        @php
                            $status = strtolower($order->status ?? '');

                            $statusClass = match($status) {
                                'pending'    => 'status-pending',
                                'processing' => 'status-processing',
                                'shipped'    => 'status-shipped',
                                'completed'  => 'status-completed',
                                'cancelled'  => 'status-cancelled',
                                default      => 'status-default',
                            };

                            $statusIcon = $statusIcons[$status] ?? 'bi-question-circle';

                            $paymentStatus = strtolower($order->payment_status ?? '');

                            $paymentClass = match($paymentStatus) {
                                'paid'     => 'payment-paid',
                                'pending'  => 'payment-pending',
                                'failed'   => 'payment-failed',
                                'refunded' => 'payment-refunded',
                                default    => 'payment-default',
                            };

                            $paymentIcon = match($paymentStatus) {
                                'paid'     => 'bi-check-circle',
                                'pending'  => 'bi-clock',
                                'failed'   => 'bi-x-circle',
                                'refunded' => 'bi-arrow-counterclockwise',
                                default    => 'bi-dash-circle',
                            };

                            $totalAmount = $order->total_amount
                                ?? $order->total
                                ?? 0;
                        @endphp

                        <tr>

                            {{-- NO --}}
                            <td>
                                {{ $loop->iteration + (($orders->currentPage() - 1) * $orders->perPage()) }}
                            </td>

                            {{-- ORDER --}}
                            <td>
                                <div class="order-number">
                                    #{{ $order->order_number ?? $order->id }}
                                </div>
                            </td>

                            {{-- CUSTOMER --}}
                            <td>

                                @if($order->user)

                                    <div class="order-customer">
                                        {{ $order->user->name }}
                                    </div>

                                    @if($order->user->email)
                                        <div class="order-email">
                                            {{ $order->user->email }}
                                        </div>
                                    @endif

                                @else

                                    <span class="text-muted">-</span>

                                @endif

                            </td>

                            {{-- TOTAL --}}
                            <td>
                                <span class="order-total">
                                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- STATUS --}}
                            <td>

                                <span class="status-badge {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>

                                    @if($status === 'pending')
                                        PENDING
                                    @elseif($status === 'processing')
                                        PROCESSING
                                    @elseif($status === 'shipped')
                                        SHIPPED
                                    @elseif($status === 'completed')
                                        COMPLETED
                                    @elseif($status === 'cancelled')
                                        CANCELLED
                                    @else
                                        {{ strtoupper($order->status ?? '-') }}
                                    @endif
                                </span>

                            </td>

                            {{-- PAYMENT --}}
                            <td>

                                <span class="payment-status {{ $paymentClass }}">
                                    <i class="bi {{ $paymentIcon }}"></i>

                                    @if($paymentStatus === 'paid')
                                        PAID
                                    @elseif($paymentStatus === 'pending')
                                        PENDING
                                    @elseif($paymentStatus === 'failed')
                                        FAILED
                                    @elseif($paymentStatus === 'refunded')
                                        REFUNDED
                                    @else
                                        {{ strtoupper($order->payment_status ?? '-') }}
                                    @endif

                                </span>

                            </td>

                            {{-- DATE --}}
                            <td>

                                <span class="order-date">
                                    {{ $order->created_at
                                        ? $order->created_at->format('d M Y')
                                        : '-' }}
                                </span>

                            </td>

                            {{-- ACTION --}}
                            <td class="text-center">

                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="detail-btn">

                                    <i class="bi bi-eye me-1"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-orders">

                                <i class="bi bi-bag"></i>

                                <h6 class="fw-semibold">
                                    Belum ada order
                                </h6>

                                <small>
                                    Tidak ada pesanan yang sesuai dengan filter.
                                </small>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($orders->hasPages())

            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>

        @endif

    </div>
</div>

{{-- ============================================================
     DRAWER OVERLAY
============================================================ --}}
<div id="filterOverlay"
     class="ibex-drawer-overlay"
     onclick="closeAllDrawers()">
</div>

{{-- ============================================================
     FILTER DRAWER
============================================================ --}}
<div id="filterDrawer"
     class="ibex-drawer">

    <div class="ibex-drawer-header">

        <h5 class="ibex-drawer-title">
            Filter Pesanan
        </h5>

        <button type="button"
                class="ibex-drawer-close"
                onclick="closeAllDrawers()"
                aria-label="Close">

            <i class="bi bi-x"></i>

        </button>

    </div>

    <form method="GET"
          action="{{ route('admin.orders.index') }}"
          class="d-flex flex-column h-100">

        <div class="ibex-drawer-body">

            {{-- STATUS --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Status pesanan
                </div>

                <label class="ibex-radio">
                    <input type="radio"
                           name="status"
                           value=""
                           {{ !request('status') ? 'checked' : '' }}>
                    Semua status
                </label>

                @foreach($statuses as $value => $label)

                    <label class="ibex-radio">

                        <input type="radio"
                               name="status"
                               value="{{ $value }}"
                               {{ request('status') === $value ? 'checked' : '' }}>

                        {{ $label }}

                    </label>

                @endforeach

            </div>

            {{-- DATE --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Waktu dibuat
                </div>

                <div class="date-group">

                    <div>
                        <div class="date-label">Dari</div>

                        <input type="date"
                               name="date_from"
                               class="ibex-input"
                               value="{{ request('date_from') }}">
                    </div>

                    <div>
                        <div class="date-label">Hingga</div>

                        <input type="date"
                               name="date_to"
                               class="ibex-input"
                               value="{{ request('date_to') }}">
                    </div>

                </div>

            </div>

            {{-- ORDER NUMBER --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Nomor pesanan
                </div>

                <input type="text"
                       name="order_number"
                       class="ibex-input"
                       placeholder="Contoh: ORD-20260904"
                       value="{{ request('order_number') }}">

            </div>

            {{-- CUSTOMER --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Nama pengguna pembeli
                </div>

                <input type="text"
                       name="customer"
                       class="ibex-input"
                       placeholder="Nama, email, atau nomor HP"
                       value="{{ request('customer') }}">

            </div>

            {{-- PRODUCT --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Produk
                </div>

                <input type="text"
                       name="product"
                       class="ibex-input"
                       placeholder="Masukkan nama produk"
                       value="{{ request('product') }}">

            </div>

            {{-- PAYMENT METHOD --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Metode pembayaran
                </div>

                <select name="payment_method"
                        class="ibex-select">

                    <option value="">
                        Semua metode pembayaran
                    </option>

                    @foreach($paymentMethods as $method)

                        <option value="{{ $method }}"
                            {{ request('payment_method') === $method ? 'selected' : '' }}>

                            {{ strtoupper($method) }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- PAYMENT STATUS --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Status pembayaran
                </div>

                <select name="payment_status"
                        class="ibex-select">

                    <option value="">
                        Semua status pembayaran
                    </option>

                    <option value="pending"
                        {{ request('payment_status') === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="paid"
                        {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                        Paid
                    </option>

                    <option value="failed"
                        {{ request('payment_status') === 'failed' ? 'selected' : '' }}>
                        Failed
                    </option>

                    <option value="refunded"
                        {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>
                        Refunded
                    </option>

                </select>

            </div>

            {{-- AGENT --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Kurir / Agent
                </div>

                @if($agents->count())

                    <select name="agent"
                            class="ibex-select">

                        <option value="">
                            Semua kurir / agent
                        </option>

                        @foreach($agents as $agent)

                            <option value="{{ $agent->name }}"
                                {{ request('agent') === $agent->name ? 'selected' : '' }}>

                                {{ $agent->name }}

                            </option>

                        @endforeach

                    </select>

                @else

                    <input type="text"
                           name="agent"
                           class="ibex-input"
                           placeholder="Nama kurir / agent"
                           value="{{ request('agent') }}">

                @endif

            </div>

        </div>

        <div class="ibex-drawer-footer">

            <a href="{{ route('admin.orders.index') }}"
               class="drawer-reset">
                Reset
            </a>

            <button type="submit"
                    class="drawer-submit">

                <i class="bi bi-check2 me-1"></i>
                Tampilkan Hasil

            </button>

        </div>

    </form>

</div>

{{-- ============================================================
     EXPORT DRAWER
============================================================ --}}
<div id="exportDrawer"
     class="ibex-drawer">

    <div class="ibex-drawer-header">

        <h5 class="ibex-drawer-title">
            Ekspor Pesanan
        </h5>

        <button type="button"
                class="ibex-drawer-close"
                onclick="closeAllDrawers()"
                aria-label="Close">

            <i class="bi bi-x"></i>

        </button>

    </div>

    <form method="GET"
          action="{{ route('admin.orders.export') }}"
          class="d-flex flex-column h-100">

        <div class="ibex-drawer-body">

            <div class="export-info">

                <i class="bi bi-info-circle"></i>

                Maksimal data yang diekspor mengikuti hasil
                filter saat ini.

                <br>

                <span class="export-total">
                    Hasil filter: {{ $totalOrders }} pesanan
                </span>

            </div>

            {{-- RANGE --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Rentang pesanan ekspor
                </div>

                <label class="ibex-radio">

                    <input type="radio"
                           name="export_range"
                           value="filtered"
                           checked>

                    Pesanan yang difilter
                    ({{ $totalOrders }} pesanan)

                </label>

                <label class="ibex-radio">

                    <input type="radio"
                           name="export_range"
                           value="all">

                    Semua pesanan

                </label>

            </div>

            {{-- FORMAT --}}
            <div class="filter-section">

                <div class="filter-section-title">
                    Format Unduh
                </div>

                <div class="export-format">

                    <label>
                        <input type="radio"
                               name="format"
                               value="csv"
                               checked>
                        CSV
                    </label>

                    <label>
                        <input type="radio"
                               name="format"
                               value="xls">
                        Excel
                    </label>

                </div>

            </div>

            <div id="exportFilters"></div>

        </div>

        <div class="ibex-drawer-footer">

            <button type="submit"
                    class="export-download">

                <i class="bi bi-download me-1"></i>
                Unduh

            </button>

        </div>

    </form>

</div>

<script>
/* ============================================================
   DRAWER
============================================================ */

function openDrawer(drawerId) {

    const drawer = document.getElementById(drawerId);
    const overlay = document.getElementById('filterOverlay');

    if (!drawer || !overlay) {
        return;
    }

    document.querySelectorAll('.ibex-drawer').forEach(function(item) {
        item.classList.remove('active');
    });

    drawer.classList.add('active');
    overlay.classList.add('active');

    document.body.style.overflow = 'hidden';

    if (drawerId === 'exportDrawer') {
        syncExportFilters();
    }
}

function closeAllDrawers() {

    document.querySelectorAll('.ibex-drawer').forEach(function(drawer) {
        drawer.classList.remove('active');
    });

    const overlay = document.getElementById('filterOverlay');

    if (overlay) {
        overlay.classList.remove('active');
    }

    document.body.style.overflow = '';
}

/* ============================================================
   ESC KEY
============================================================ */

document.addEventListener('keydown', function(event) {

    if (event.key === 'Escape') {
        closeAllDrawers();
    }

});

/* ============================================================
   EXPORT FILTER SYNC
============================================================ */

function syncExportFilters() {

    const container = document.getElementById('exportFilters');

    if (!container) {
        return;
    }

    container.innerHTML = '';

    const params = new URLSearchParams(window.location.search);

    const ignored = [
        'page',
        'format',
        'export_range'
    ];

    params.forEach(function(value, key) {

        if (ignored.includes(key)) {
            return;
        }

        const input = document.createElement('input');

        input.type = 'hidden';
        input.name = key;
        input.value = value;

        container.appendChild(input);

    });
}

/* ============================================================
   SEARCH ENTER
============================================================ */

document.addEventListener('DOMContentLoaded', function() {

    const searchInput = document.querySelector(
        '.orders-search input[name="search"]'
    );

    if (!searchInput) {
        return;
    }

    searchInput.addEventListener('keydown', function(event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            this.form.submit();

        }

    });

});
</script>

@endsection