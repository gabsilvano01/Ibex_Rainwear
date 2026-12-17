@extends('admin.layouts.app')

@section('title', 'Order Management')

@section('content')
@php
    $statusLabels = [
        'pending' => 'Pending',
        'processing' => 'Processing',
        'ready_to_ship' => 'Pengiriman Diatur',
        'awaiting_pickup' => 'Menunggu Pickup',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $tabMeta = [
        'active' => [
            'title' => 'Pesanan Aktif',
            'description' => 'Pesanan yang masih diproses atau dikirim.',
            'icon' => 'bi-bag',
        ],
        'history' => [
            'title' => 'Riwayat Pesanan',
            'description' => 'Pesanan selesai atau dibatalkan yang belum masuk arsip.',
            'icon' => 'bi-clock-history',
        ],
        'archive' => [
            'title' => 'Arsip Pesanan',
            'description' => 'Pesanan yang diarsipkan manual atau otomatis setelah 30 hari.',
            'icon' => 'bi-archive',
        ],
    ];

    $currentMeta = $tabMeta[$tab] ?? $tabMeta['active'];

    $filterKeys = [
        'status', 'payment_status', 'payment_method', 'customer',
        'product', 'customer_type', 'date_from',
        'date_to', 'order_number',
    ];

    $filterCount = collect($filterKeys)
        ->filter(fn ($key) => request()->filled($key))
        ->count() + (request()->filled('search') ? 1 : 0);

    $queryWithoutPage = request()->except('page');
@endphp

<style>
.orders-page{width:100%;max-width:100%;padding:15px 25px 30px;box-sizing:border-box;color:#171717}
.orders-page *{box-sizing:border-box}
.orders-card{background:#fff;border:1px solid #e8e8e8;border-radius:16px;overflow:hidden;box-shadow:0 4px 18px rgba(0,0,0,.035)}
.orders-header{padding:22px 26px;border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap}
.orders-title{font-size:22px;font-weight:800;margin:0 0 5px;line-height:1.2}
.orders-subtitle{font-size:13px;color:#858585;margin:0}
.order-summary{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.summary-pill{display:inline-flex;align-items:center;gap:6px;padding:8px 12px;background:#f7f7f7;border:1px solid #e8e8e8;border-radius:10px;font-size:11px;color:#444;white-space:nowrap}
.summary-pill strong{font-size:14px;font-weight:800;color:#171717}
.summary-pill span{color:#888;font-weight:600}
.summary-pill.pending{background:#fff8e1;border-color:#f3e1a3}
.summary-pill.processing{background:#eef4ff;border-color:#c9d9f7}
.order-tabs{display:flex;gap:10px;padding:16px 24px;border-bottom:1px solid #eee;flex-wrap:wrap}
.order-tab{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border:1px solid #e4e4e4;border-radius:10px;color:#333;text-decoration:none;font-size:12.5px;font-weight:700;background:#fff;white-space:nowrap}
.order-tab.active{background:#c91f2c;border-color:#c91f2c;color:#fff}
.tab-count{min-width:22px;height:20px;padding:0 6px;display:inline-flex;align-items:center;justify-content:center;border-radius:20px;background:#f0f0f0;color:#333;font-size:11px;font-weight:700}
.order-tab.active .tab-count{background:rgba(255,255,255,.22);color:#fff}
.tab-description{padding:12px 26px;background:#fff9f9;border-bottom:1px solid #f1e6e6;color:#6e5555;font-size:12px;line-height:1.5}
.orders-stats{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px;padding:16px 22px;background:#fafafa;border-bottom:1px solid #eee}
.order-stat{display:flex;align-items:center;gap:10px;min-width:0;padding:12px;background:#fff;border:1px solid #e8e8e8;border-radius:11px;color:inherit;text-decoration:none;cursor:pointer;transition:background .18s ease,border-color .18s ease,box-shadow .18s ease,transform .18s ease}.order-stat:hover{background:#fffafa;border-color:#c91f2c;box-shadow:0 3px 12px rgba(201,31,44,.10);transform:translateY(-1px);color:inherit}.order-stat:focus-visible{outline:3px solid rgba(201,31,44,.28);outline-offset:2px}
.stat-icon{width:34px;height:34px;flex:0 0 34px;border-radius:9px;background:#f3f3f3;display:grid;place-items:center;color:#555}
.stat-label{display:block;font-size:9px;color:#888;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.stat-value{display:block;font-size:17px;font-weight:800;line-height:1.2}
.orders-toolbar{padding:16px 22px;border-bottom:1px solid #eee}
.toolbar-form{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.search-wrap{position:relative;flex:1 1 260px;min-width:0}
.search-wrap i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#999}
.search-wrap input{height:42px;width:100%;padding:0 13px 0 38px;border:1px solid #ddd;border-radius:9px;font-size:13px}
.toolbar-control,.toolbar-button{height:42px;border:1px solid #ddd;border-radius:9px;background:#fff;padding:0 12px;font-size:12px}
.toolbar-button{padding:0 15px;font-weight:700;color:#222;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:7px;white-space:nowrap;cursor:pointer}
.toolbar-button.dark{background:#171717;border-color:#171717;color:#fff}
.toolbar-button:hover{border-color:#999;color:#111}
.toolbar-button.dark:hover{background:#c91f2c;border-color:#c91f2c;color:#fff}
.toolbar-label{font-size:12px;color:#666;white-space:nowrap}
.export-actions{display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.export-actions .toolbar-button{flex:0 0 auto}
.filter-panel{display:none;padding:18px 22px;background:#fbfbfb;border-bottom:1px solid #eee}
.filter-panel.open{display:block}
.filter-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.filter-field label{display:block;font-size:11px;font-weight:700;color:#555;margin-bottom:5px}
.filter-field input,.filter-field select{width:100%;height:38px;border:1px solid #ddd;border-radius:8px;padding:0 10px;background:#fff;font-size:12px}
.filter-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:14px;flex-wrap:wrap}
.table-wrap{width:100%;overflow-x:auto}
.orders-table{width:100%;min-width:850px;table-layout:fixed;border-collapse:separate;border-spacing:0;margin:0}
.orders-table thead th{background:#f8f8f8;color:#777;font-size:10px;font-weight:800;text-transform:uppercase;letter-spacing:.045em;padding:13px 8px;border-bottom:1px solid #e9e9e9;white-space:nowrap;text-align:left}
.orders-table tbody td{padding:12px 8px;border-bottom:1px solid #eee;vertical-align:middle;font-size:12px;line-height:1.4;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.orders-table tbody tr:hover{background:#fcfcfc}
.orders-table th:nth-child(1),.orders-table td:nth-child(1){width:4%;text-align:center}
.orders-table th:nth-child(2),.orders-table td:nth-child(2){width:19%}
.orders-table th:nth-child(3),.orders-table td:nth-child(3){width:17%}
.orders-table th:nth-child(4),.orders-table td:nth-child(4){width:14%}
.orders-table th:nth-child(5),.orders-table td:nth-child(5){width:12%}
.orders-table th:nth-child(6),.orders-table td:nth-child(6){width:10%}
.orders-table th:nth-child(7),.orders-table td:nth-child(7){width:10%}
.orders-table th:nth-child(8),.orders-table td:nth-child(8){width:14%;text-align:right}
.order-number{font-weight:800;color:#171717;font-size:11px}
.customer-name{font-weight:700;color:#171717}
.customer-email{font-size:10px;color:#888;margin-top:3px}
.order-total{font-weight:800}
.status-badge{display:inline-flex;align-items:center;gap:4px;padding:5px 7px;border-radius:6px;font-size:9px;font-weight:800;line-height:1}
.status-pending{background:#fff3cd;color:#9a6700}
.status-processing,.status-ready_to_ship,.status-awaiting_pickup{background:#e7f0ff;color:#1554a0}
.status-shipped{background:#e8f5ff;color:#08739c}
.status-completed{background:#e6f6ed;color:#167044}
.status-cancelled{background:#ffe9e9;color:#b4232f}
.payment-status{font-size:9px;font-weight:800}
.payment-paid{color:#16834e}.payment-pending{color:#b7791f}.payment-failed,.payment-refunded{color:#c12b35}
.action-group{display:flex;align-items:center;justify-content:flex-end;gap:5px}
.action-group form{margin:0;display:inline-flex}
.detail-btn,.mini-action{height:28px;padding:0 9px;border:1px solid #ddd;border-radius:6px;background:#fff;color:#333;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;font-size:10px;font-weight:700;cursor:pointer}
.mini-action.archive{color:#9b5c00;border-color:#f0d9ad;background:#fffaf0}
.mini-action.restore{color:#147447;border-color:#bfe4d0;background:#f3fbf6}
.empty-orders{text-align:center;padding:55px 20px!important;color:#888}
.table-footer{display:flex;justify-content:space-between;align-items:center;gap:15px;padding:15px 22px;flex-wrap:wrap;border-top:1px solid #eee}
.result-info{font-size:12px;color:#777}
.orders-page nav[role=navigation] svg{width:14px;height:14px}
@media(max-width:1200px){.orders-stats{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:800px){.orders-page{padding:10px}.orders-header,.orders-toolbar{padding:14px}.order-tabs{padding:14px}.orders-stats{padding:14px;grid-template-columns:repeat(2,minmax(0,1fr))}.search-wrap{flex-basis:100%}.toolbar-control,.toolbar-button{flex:1 1 auto}}

.orders-pagination{display:flex;align-items:center;justify-content:center;gap:5px;flex-wrap:wrap}
.orders-pagination .page-number,.orders-pagination .page-arrow{min-width:38px;height:36px;padding:0 10px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #e5e5e5;border-radius:7px;background:#fff;color:#444;text-decoration:none;font-size:12px;font-weight:700;transition:.2s}
.orders-pagination .page-number:hover,.orders-pagination .page-arrow:hover{border-color:#c91f2c;color:#c91f2c;background:#fff8f8}
.orders-pagination .page-number.active{background:#c91f2c;border-color:#c91f2c;color:#fff}
.orders-pagination .page-arrow.disabled{opacity:.35;pointer-events:none}

/* Tombol export: warna khusus sesuai format file */
.export-actions{gap:9px}
.export-actions .export-btn{
    height:43px;
    min-width:88px;
    padding:0 16px;
    border:1px solid transparent;
    border-radius:10px;
    color:#fff;
    font-size:12px;
    font-weight:800;
    letter-spacing:.01em;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-decoration:none;
    box-shadow:0 3px 8px rgba(20,20,20,.10);
    transition:transform .18s ease, box-shadow .18s ease, filter .18s ease;
}
.export-actions .export-btn i{font-size:15px}
.export-actions .export-btn:hover{
    color:#fff;
    transform:translateY(-2px);
    filter:brightness(1.06);
    box-shadow:0 6px 14px rgba(20,20,20,.16);
}
.export-actions .export-btn:active{transform:translateY(0);box-shadow:0 2px 5px rgba(20,20,20,.12)}
.export-actions .export-pdf{
    background:linear-gradient(135deg,#d92d3a 0%,#ad1725 100%);
    border-color:#bd1e2b;
    box-shadow:0 3px 9px rgba(201,31,44,.20);
}
.export-actions .export-csv{
    background:linear-gradient(135deg,#199b68 0%,#087348 100%);
    border-color:#0d8758;
    box-shadow:0 3px 9px rgba(15,132,88,.18);
}
.export-actions .export-excel{
    background:linear-gradient(135deg,#238b58 0%,#14613d 100%);
    border-color:#176f47;
    box-shadow:0 3px 9px rgba(24,112,71,.18);
}
.export-actions .export-btn:focus-visible{
    outline:3px solid rgba(201,31,44,.25);
    outline-offset:3px;
}
@media(max-width:800px){
    .export-actions{width:100%;display:grid;grid-template-columns:repeat(3,minmax(0,1fr))}
    .export-actions .export-btn{min-width:0;padding:0 8px}
}

</style>

<div class="orders-page">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="orders-card">
        <div class="orders-header">
            <div>
                <h4 class="orders-title">Order Management</h4>
                <p class="orders-subtitle">Kelola transaksi pelanggan IBEX Rainwear dalam satu tempat.</p>
            </div>
            <div class="order-summary">
                <span class="summary-pill"><i class="bi bi-bag"></i><strong>{{ $stats['all'] ?? 0 }}</strong><span>Total</span></span>
                <span class="summary-pill pending"><i class="bi bi-clock"></i><strong>{{ $stats['pending'] ?? 0 }}</strong><span>Pending</span></span>
                <span class="summary-pill processing"><i class="bi bi-gear"></i><strong>{{ $stats['processing'] ?? 0 }}</strong><span>Proses</span></span>
            </div>
        </div>

        <nav class="order-tabs">
            <a class="order-tab {{ $tab === 'active' ? 'active' : '' }}" href="{{ route('admin.orders.index', array_merge($queryWithoutPage, ['tab' => 'active'])) }}">
                <i class="bi bi-bag-check"></i> Pesanan Aktif <span class="tab-count">{{ $activeCount }}</span>
            </a>
            <a class="order-tab {{ $tab === 'history' ? 'active' : '' }}" href="{{ route('admin.orders.index', array_merge($queryWithoutPage, ['tab' => 'history'])) }}">
                <i class="bi bi-clock-history"></i> Riwayat <span class="tab-count">{{ $historyCount }}</span>
            </a>
            <a class="order-tab {{ $tab === 'archive' ? 'active' : '' }}" href="{{ route('admin.orders.index', array_merge($queryWithoutPage, ['tab' => 'archive'])) }}">
                <i class="bi bi-archive"></i> Arsip <span class="tab-count">{{ $archiveCount }}</span>
            </a>
        </nav>

        <div class="tab-description">
            <i class="bi {{ $currentMeta['icon'] }} me-1"></i>
            <strong>{{ $currentMeta['title'] }}:</strong> {{ $currentMeta['description'] }}
            @if($tab === 'history')
                <span class="ms-1">Admin dapat mengarsipkan pesanan sekarang atau membiarkannya masuk arsip otomatis setelah 30 hari.</span>
            @elseif($tab === 'archive')
                <span class="ms-1">Pesanan tidak dihapus; admin dapat memulihkannya ke Riwayat.</span>
            @endif
        </div>

        <div class="orders-stats">
            @foreach([
                ['label' => 'Semua', 'value' => $stats['all'] ?? 0, 'icon' => 'bi-grid', 'status' => null, 'tab' => 'active'],
                ['label' => 'Pending', 'value' => $stats['pending'] ?? 0, 'icon' => 'bi-clock', 'status' => 'pending', 'tab' => 'active'],
                ['label' => 'Processing', 'value' => $stats['processing'] ?? 0, 'icon' => 'bi-gear', 'status' => 'processing', 'tab' => 'active'],
                ['label' => 'Shipped', 'value' => $stats['shipped'] ?? 0, 'icon' => 'bi-truck', 'status' => 'shipped', 'tab' => 'active'],
                ['label' => 'Completed', 'value' => $stats['completed'] ?? 0, 'icon' => 'bi-check-circle', 'status' => 'completed', 'tab' => 'history'],
                ['label' => 'Cancelled', 'value' => $stats['cancelled'] ?? 0, 'icon' => 'bi-x-circle', 'status' => 'cancelled', 'tab' => 'history'],
            ] as $stat)
                @php
                    $statQuery = ['tab' => $stat['tab']];

                    if (!empty($stat['status'])) {
                        $statQuery['status'] = $stat['status'];
                    }

                    $statUrl = route('admin.orders.index', $statQuery);
                @endphp

                <a
                    href="{{ $statUrl }}"
                    class="order-stat"
                    aria-label="Lihat pesanan {{ strtolower($stat['label']) }}"
                    title="Klik untuk melihat pesanan {{ strtolower($stat['label']) }}"
                >
                    <div class="stat-icon"><i class="bi {{ $stat['icon'] }}"></i></div>
                    <div>
                        <span class="stat-label">{{ $stat['label'] }}</span>
                        <span class="stat-value">{{ $stat['value'] }}</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="orders-toolbar">
            <form method="GET" action="{{ route('admin.orders.index') }}" class="toolbar-form">
                <input type="hidden" name="tab" value="{{ $tab }}">
                @foreach(request()->except(['search', 'page', 'per_page', 'tab']) as $key => $value)
                    @if(!is_array($value))
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <div class="search-wrap">
                    <i class="bi bi-search"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor order, customer...">
                </div>
                <label class="toolbar-label" for="per_page">Tampilkan</label>
                <select id="per_page" name="per_page" class="toolbar-control" onchange="this.form.submit()">
                    @foreach([10, 20, 50] as $size)
                        <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                    @endforeach
                </select>
                <button type="button" class="toolbar-button" onclick="document.getElementById('orderFilters').classList.toggle('open')">
                    <i class="bi bi-sliders"></i> Filter
                    @if($filterCount)<span class="badge bg-danger">{{ $filterCount }}</span>@endif
                </button>
                <div class="export-actions">
                    <a
                        class="toolbar-button export-btn export-pdf"
                        href="{{ route('admin.orders.export', array_merge($queryWithoutPage, ['tab' => $tab, 'format' => 'pdf'])) }}"
                    >
                        <i class="bi bi-file-earmark-pdf"></i> Export PDF
                    </a>
                    <a
                        class="toolbar-button export-btn export-csv"
                        href="{{ route('admin.orders.export', array_merge($queryWithoutPage, ['tab' => $tab, 'format' => 'csv'])) }}"
                    >
                        <i class="bi bi-filetype-csv"></i> CSV
                    </a>
                    <a
                        class="toolbar-button export-btn export-excel"
                        href="{{ route('admin.orders.export', array_merge($queryWithoutPage, ['tab' => $tab, 'format' => 'xls'])) }}"
                    >
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </a>
                </div>
            </form>
        </div>

        <form id="orderFilters" class="filter-panel {{ $filterCount ? 'open' : '' }}" method="GET" action="{{ route('admin.orders.index') }}">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="search" value="{{ request('search') }}">
            <input type="hidden" name="per_page" value="{{ $perPage }}">

            <div class="filter-grid">
                <div class="filter-field">
                    <label for="customer_type">Jenis Pelanggan</label>
                    <select id="customer_type" name="customer_type">
                        <option value="">Semua pelanggan</option>
                        <option value="member" @selected(request('customer_type') === 'member')>Member</option>
                        <option value="premium" @selected(request('customer_type') === 'premium')>Premium</option>
                        <option value="agent" @selected(request('customer_type') === 'agent')>Mitra</option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="status">Status Pesanan</label>
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="payment_status">Status Pembayaran</label>
                    <select id="payment_status" name="payment_status">
                        <option value="">Semua pembayaran</option>
                        @foreach(['pending', 'paid', 'failed', 'refunded'] as $value)
                            <option value="{{ $value }}" @selected(request('payment_status') === $value)>{{ ucfirst($value) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="payment_method">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method">
                        <option value="">Semua metode</option>
                        @foreach($paymentMethods as $method)
                            <option value="{{ $method }}" @selected(request('payment_method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="customer">Customer</label>
                    <input id="customer" name="customer" value="{{ request('customer') }}" placeholder="Nama / email / HP">
                </div>

                <div class="filter-field">
                    <label for="order_number">Nomor Order</label>
                    <input id="order_number" name="order_number" value="{{ request('order_number') }}" placeholder="Nomor order">
                </div>

                <div class="filter-field">
                    <label for="product">Produk / SKU</label>
                    <input id="product" name="product" value="{{ request('product') }}" placeholder="Nama produk atau SKU">
                </div>

                <div class="filter-field">
                    <label for="date_from">Tanggal Mulai</label>
                    <input id="date_from" type="date" name="date_from" value="{{ request('date_from') }}">
                </div>

                <div class="filter-field">
                    <label for="date_to">Tanggal Sampai</label>
                    <input id="date_to" type="date" name="date_to" value="{{ request('date_to') }}">
                </div>
            </div>

            <div class="filter-actions">
                <a class="toolbar-button" href="{{ route('admin.orders.index', ['tab' => $tab, 'per_page' => $perPage]) }}">Reset Filter</a>
                <button class="toolbar-button dark" type="submit"><i class="bi bi-funnel"></i> Terapkan Filter</button>
            </div>
        </form>

        <div class="table-wrap">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Pesanan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Tanggal</th>
                        <th style="text-align:right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        @php
                            $status = strtolower($order->status ?? '');
                            $statusKey = array_key_exists($status, $statusLabels) ? $status : 'pending';
                            $payment = strtolower($order->payment_status ?? 'pending');
                            $paymentClass = in_array($payment, ['paid', 'pending', 'failed', 'refunded'], true)
                                ? 'payment-' . $payment
                                : 'payment-pending';
                            $amount = $order->grand_total ?? $order->total_amount ?? 0;
                        @endphp
                        <tr>
                            <td style="text-align:center">{{ $orders->firstItem() + $loop->index }}</td>
                            <td><div class="order-number">{{ $order->order_number ?? '#'.$order->id }}</div></td>
                            <td>
                                <div class="customer-name">{{ $order->user->name ?? 'Customer dihapus' }}</div>
                                <div class="customer-email" title="{{ $order->user->email ?? '-' }}">{{ $order->user->email ?? '-' }}</div>
                            </td>
                            <td><span class="order-total">Rp {{ number_format((float) $amount, 0, ',', '.') }}</span></td>
                            <td><span class="status-badge status-{{ $statusKey }}"><i class="bi bi-circle-fill" style="font-size:6px"></i> {{ strtoupper($statusLabels[$statusKey]) }}</span></td>
                            <td><span class="payment-status {{ $paymentClass }}"><i class="bi bi-circle-fill" style="font-size:6px"></i> {{ strtoupper($payment) }}</span></td>
                            <td><span class="order-date">{{ optional($order->created_at)->format('d M Y') ?? '-' }}</span></td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="detail-btn"><i class="bi bi-eye"></i> Detail</a>
                                    @if($tab === 'history' && $hasArchiveColumns)
                                        <form method="POST" action="{{ route('admin.orders.archive', $order->id) }}" onsubmit="return confirm('Arsipkan pesanan ini? Transaksi tetap tersimpan.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="mini-action archive" title="Arsipkan"><i class="bi bi-archive"></i></button>
                                        </form>
                                    @elseif($tab === 'archive' && $hasArchiveColumns)
                                        <form method="POST" action="{{ route('admin.orders.restore', $order->id) }}" onsubmit="return confirm('Pulihkan pesanan ini ke Riwayat?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="mini-action restore" title="Pulihkan"><i class="bi bi-arrow-counterclockwise"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="empty-orders"><i class="bi bi-inbox d-block fs-3 mb-2"></i><strong>Tidak ada pesanan di bagian ini</strong><div class="small mt-1">Coba ubah filter atau periksa tab lainnya.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div class="result-info">
                @if($orders->total())
                    Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
                @else
                    Belum ada data pesanan
                @endif
            </div>

            @if($orders->lastPage() > 1)
                @php
                    $startPage = max(1, $orders->currentPage() - 2);
                    $endPage = min($orders->lastPage(), $orders->currentPage() + 2);
                @endphp

                <div class="orders-pagination">
                    @if($orders->onFirstPage())
                        <span class="page-arrow disabled">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    @else
                        <a class="page-arrow" href="{{ $orders->appends(request()->query())->previousPageUrl() }}">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif

                    @for($page = $startPage; $page <= $endPage; $page++)
                        <a
                            href="{{ $orders->appends(request()->query())->url($page) }}"
                            class="page-number {{ $orders->currentPage() === $page ? 'active' : '' }}"
                            @if($orders->currentPage() === $page) aria-current="page" @endif
                        >
                            {{ $page }}
                        </a>
                    @endfor

                    @if($orders->hasMorePages())
                        <a class="page-arrow" href="{{ $orders->appends(request()->query())->nextPageUrl() }}">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <span class="page-arrow disabled">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
