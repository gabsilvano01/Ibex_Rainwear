@extends('admin.layouts.app')

@section('title', 'Detail Order')

@section('content')

<style>
    /* =========================================================
       IBEX ORDER DETAIL
    ========================================================= */

    .order-detail-page {
        color: #111;
        font-size: 13px;
    }

    .order-detail-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* =========================================================
       TOP
    ========================================================= */

    .order-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 18px;
    }

    .order-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #666;
        text-decoration: none;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .order-back:hover {
        color: #b00000;
    }

    .order-title {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -.3px;
    }

    .order-subtitle {
        margin: 4px 0 0;
        color: #999;
        font-size: 12px;
    }

    .order-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .order-action-btn {
        height: 38px;
        padding: 0 13px;
        border-radius: 7px;
        border: 1px solid #ddd;
        background: #fff;
        color: #222;
        font-size: 11px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        cursor: pointer;
    }

    .order-action-btn:hover {
        border-color: #b00000;
        color: #b00000;
    }

    .order-action-btn.primary {
        background: #111;
        border-color: #111;
        color: #fff;
    }

    .order-action-btn.primary:hover {
        background: #b00000;
        border-color: #b00000;
        color: #fff;
    }

    /* =========================================================
       ALERT
    ========================================================= */

    .order-alert {
        border: 0;
        border-left: 3px solid #b00000;
        background: #fafafa;
        color: #333;
        border-radius: 7px;
        font-size: 12px;
    }

    /* =========================================================
       GRID
    ========================================================= */

    .order-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 16px;
    }

    .order-left,
    .order-right {
        min-width: 0;
    }

    /* =========================================================
       CARD
    ========================================================= */

    .order-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 11px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .order-card:last-child {
        margin-bottom: 0;
    }

    .order-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .order-card-title {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: #111;
    }

    .order-card-title i {
        color: #b00000;
        margin-right: 6px;
    }

    .order-card-body {
        padding: 16px;
    }

    /* =========================================================
       TRANSACTION INFO
    ========================================================= */

    .transaction-main {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .transaction-label {
        color: #999;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 5px;
    }

    .transaction-number {
        font-size: 17px;
        font-weight: 700;
        color: #111;
        word-break: break-word;
    }

    .transaction-date {
        color: #777;
        font-size: 11px;
        margin-top: 4px;
    }

    /* =========================================================
       STATUS
    ========================================================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #e7f0ff;
        color: #1456a0;
    }

    .status-ready_to_ship {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-awaiting_pickup {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .status-shipped {
        background: #eee5ff;
        color: #6133a4;
    }

    .status-completed {
        background: #e4f6ed;
        color: #157347;
    }

    .status-cancelled {
        background: #fde7e9;
        color: #b02a37;
    }

    .status-default {
        background: #eee;
        color: #666;
    }

    /* =========================================================
       INFO GRID
    ========================================================= */

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px 20px;
    }

    .info-item {
        min-width: 0;
    }

    .info-label {
        color: #999;
        font-size: 10px;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .info-value {
        color: #222;
        font-size: 12px;
        font-weight: 600;
        word-break: break-word;
    }

    .info-value.normal {
        font-weight: 400;
        color: #555;
    }

    /* =========================================================
       ADDRESS
    ========================================================= */

    .address-box {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 12px;
        color: #555;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
    }

    /* =========================================================
       PRODUCTS
    ========================================================= */

    .product-table {
        width: 100%;
        border-collapse: collapse;
    }

    .product-table th {
        background: #f8f8f8;
        color: #888;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .03em;
        padding: 10px 11px;
        border-bottom: 1px solid #e8e8e8;
        white-space: nowrap;
    }

    .product-table td {
        padding: 12px 11px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        vertical-align: middle;
    }

    .product-table tr:last-child td {
        border-bottom: 0;
    }

    .product-name {
        color: #111;
        font-weight: 600;
        font-size: 12px;
    }

    .product-sku {
        color: #999;
        font-size: 10px;
        margin-top: 3px;
    }

    .product-variant {
        color: #888;
        font-size: 10px;
        margin-top: 2px;
    }

    .product-price {
        color: #555;
        white-space: nowrap;
    }

    .product-qty {
        color: #555;
        text-align: center;
    }

    .product-subtotal {
        color: #111;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================================================
       PAYMENT
    ========================================================= */

    .payment-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 8px 0;
        font-size: 12px;
    }

    .payment-row + .payment-row {
        border-top: 1px solid #f3f3f3;
    }

    .payment-label {
        color: #888;
    }

    .payment-value {
        color: #222;
        font-weight: 600;
        text-align: right;
    }

    .payment-discount {
        color: #198754;
    }

    .payment-total {
        margin-top: 8px;
        padding-top: 13px;
        border-top: 1px solid #ddd;
    }

    .payment-total .payment-label {
        color: #111;
        font-weight: 700;
    }

    .payment-total .payment-value {
        color: #b00000;
        font-size: 17px;
        font-weight: 800;
    }

    /* =========================================================
       RIGHT SIDE
    ========================================================= */

    .summary-total {
        background: #111;
        color: #fff;
        padding: 17px;
        border-radius: 9px;
        margin-bottom: 16px;
    }

    .summary-total-label {
        font-size: 10px;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .summary-total-value {
        margin-top: 4px;
        font-size: 21px;
        font-weight: 800;
    }

    .summary-total-note {
        margin-top: 5px;
        color: #aaa;
        font-size: 10px;
    }

    /* =========================================================
       UPDATE FORM
    ========================================================= */

    .form-group {
        margin-bottom: 13px;
    }

    .form-label {
        display: block;
        margin-bottom: 6px;
        color: #555;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .form-control-ibex,
    .form-select-ibex {
        width: 100%;
        height: 38px;
        border: 1px solid #ddd;
        border-radius: 7px;
        padding: 0 10px;
        background: #fff;
        color: #222;
        font-size: 12px;
        outline: none;
    }

    textarea.form-control-ibex {
        height: auto;
        min-height: 80px;
        padding: 10px;
        resize: vertical;
    }

    .form-control-ibex:focus,
    .form-select-ibex:focus {
        border-color: #111;
        box-shadow: none;
    }

    .form-help {
        color: #999;
        font-size: 10px;
        margin-top: 5px;
    }

    .form-submit {
        width: 100%;
        height: 38px;
        border: 0;
        border-radius: 7px;
        background: #111;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .form-submit:hover {
        background: #b00000;
    }

    /* =========================================================
       SHIPPING
    ========================================================= */

    .shipping-status {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 11px;
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 7px;
        margin-bottom: 12px;
        font-size: 11px;
    }

    .shipping-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ccc;
        flex-shrink: 0;
    }

    .shipping-dot.active {
        background: #198754;
    }

    .tracking-box {
        background: #f8f8f8;
        border: 1px dashed #ddd;
        border-radius: 7px;
        padding: 10px;
        margin-top: 10px;
    }

    .tracking-label {
        color: #999;
        font-size: 9px;
        text-transform: uppercase;
    }

    .tracking-number {
        margin-top: 3px;
        color: #111;
        font-size: 12px;
        font-weight: 700;
        word-break: break-all;
    }

    /* =========================================================
       TIMELINE
    ========================================================= */

    .timeline {
        position: relative;
        padding-left: 18px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 4px;
        top: 4px;
        bottom: 5px;
        width: 1px;
        background: #ddd;
    }

    .timeline-item {
        position: relative;
        padding-bottom: 17px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-dot {
        position: absolute;
        left: -18px;
        top: 3px;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #ddd;
        border: 2px solid #fff;
        box-shadow: 0 0 0 1px #ddd;
    }

    .timeline-item.active .timeline-dot {
        background: #b00000;
        box-shadow: 0 0 0 1px #b00000;
    }

    .timeline-title {
        font-size: 11px;
        font-weight: 700;
        color: #333;
    }

    .timeline-date {
        margin-top: 2px;
        font-size: 9px;
        color: #999;
    }

    /* =========================================================
       PRINT BUTTON
    ========================================================= */

    .print-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .print-btn {
        height: 38px;
        border: 1px solid #ddd;
        border-radius: 7px;
        background: #fff;
        color: #333;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .print-btn:hover {
        border-color: #b00000;
        color: #b00000;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 992px) {

        .order-grid {
            grid-template-columns: 1fr;
        }

        .order-right {
            order: -1;
        }
    }

    @media (max-width: 768px) {

        .order-top {
            align-items: flex-start;
            flex-direction: column;
        }

        .order-actions {
            width: 100%;
        }

        .order-action-btn {
            flex: 1;
            justify-content: center;
        }

        .transaction-main {
            flex-direction: column;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .product-table {
            min-width: 650px;
        }

        .order-card-body {
            padding: 13px;
        }
    }
</style>


<div class="order-detail-page">

    <div class="order-detail-wrapper">

        {{-- =====================================================
             ALERT
        ====================================================== --}}

        @if(session('success'))

            <div class="alert order-alert alert-dismissible fade show mb-3">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
                </button>

            </div>

        @endif


        {{-- =====================================================
             TOP
        ====================================================== --}}

        <div class="order-top">

            <div>

                <a
                    href="{{ route('admin.orders.index') }}"
                    class="order-back">

                    <i class="bi bi-arrow-left"></i>

                    Kembali ke Orders

                </a>

                <h1 class="order-title">
                    Detail Order
                </h1>

                <p class="order-subtitle">

                    Kelola informasi, pembayaran,
                    dan pengiriman pesanan.

                </p>

            </div>


            <div class="order-actions">

                <button
                    type="button"
                    class="order-action-btn"
                    onclick="printInvoice()">

                    <i class="bi bi-receipt"></i>

                    Invoice

                </button>


                <button
                    type="button"
                    class="order-action-btn"
                    onclick="printShippingLabel()">

                    <i class="bi bi-box-seam"></i>

                    Shipping Label

                </button>


                <a
                    href="{{ route('admin.orders.index') }}"
                    class="order-action-btn primary">

                    <i class="bi bi-list-ul"></i>

                    Semua Order

                </a>

            </div>

        </div>


        {{-- =====================================================
             GRID
        ====================================================== --}}

        <div class="order-grid">


            {{-- =================================================
                 LEFT
            ================================================== --}}

            <div class="order-left">


                {{-- =============================================
                     RINCIAN TRANSAKSI
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-receipt"></i>

                            Rincian Transaksi

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="transaction-main">

                            <div>

                                <div class="transaction-label">
                                    Order ID
                                </div>

                                <div class="transaction-number">
                                    {{ $order->order_number ?? '#' . $order->id }}
                                </div>

                                <div class="transaction-date">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $order->created_at
                                        ? $order->created_at->format('d M Y, H:i')
                                        : '-'
                                    }}

                                </div>

                            </div>


                            <div>

                                @php

                                    $status = strtolower(
                                        $order->status ?? ''
                                    );

                                    $statusClass = match($status) {

                                        'pending'
                                            => 'status-pending',

                                        'processing'
                                            => 'status-processing',

                                        'ready_to_ship'
                                            => 'status-ready_to_ship',

                                        'awaiting_pickup'
                                            => 'status-awaiting_pickup',

                                        'shipped'
                                            => 'status-shipped',

                                        'completed'
                                            => 'status-completed',

                                        'cancelled'
                                            => 'status-cancelled',

                                        default
                                            => 'status-default',
                                    };

                                @endphp


                                <span class="status-badge {{ $statusClass }}">

                                    @if($status === 'pending')

                                        <i class="bi bi-clock"></i>
                                        Pending

                                    @elseif($status === 'processing')

                                        <i class="bi bi-gear"></i>
                                        Pesanan Dibuat

                                    @elseif($status === 'ready_to_ship')

                                        <i class="bi bi-box-seam"></i>
                                        Pengiriman Diatur

                                    @elseif($status === 'awaiting_pickup')

                                        <i class="bi bi-truck"></i>
                                        Menunggu Diserahkan ke Kurir

                                    @elseif($status === 'shipped')

                                        <i class="bi bi-truck"></i>
                                        Sedang Dikirim

                                    @elseif($status === 'completed')

                                        <i class="bi bi-check-circle"></i>
                                        Completed

                                    @elseif($status === 'cancelled')

                                        <i class="bi bi-x-circle"></i>
                                        Cancelled

                                    @else

                                        {{ ucfirst($status ?: '-') }}

                                    @endif

                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =============================================
                     INFO PEMESANAN
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-person"></i>

                            Info Pemesanan

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="info-grid">

                            <div class="info-item">

                                <div class="info-label">
                                    Customer
                                </div>

                                <div class="info-value">

                                    {{ $order->user->name ?? '-' }}

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-label">
                                    Email
                                </div>

                                <div class="info-value normal">

                                    {{ $order->user->email ?? '-' }}

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-label">
                                    Nomor HP
                                </div>

                                <div class="info-value normal">

                                    {{ $order->user->phone ?? '-' }}

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-label">
                                    Agent
                                </div>

                                <div class="info-value">

                                    {{ $order->agent->name ?? 'Tidak ada agent' }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =============================================
                     RINCIAN PENGIRIMAN
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-truck"></i>

                            Rincian Pengiriman

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="info-grid mb-3">

                            <div class="info-item">

                                <div class="info-label">
                                    Kurir
                                </div>

                                <div class="info-value">

                                    {{ $order->courier ?: 'Belum ditentukan' }}

                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-label">
                                    Tracking Number
                                </div>

                                <div class="info-value">

                                    {{ $order->tracking_number ?? 'Belum tersedia' }}

                                </div>

                            </div>

                        </div>


                        <div class="info-label">
                            Alamat Pengiriman
                        </div>

                        <div class="address-box">

                            {{ $order->shipping_address ?? 'Alamat pengiriman belum tersedia.' }}

                        </div>


                        @if($order->tracking_number)

                            <div class="tracking-box">

                                <div class="tracking-label">
                                    Nomor Resi
                                </div>

                                <div class="tracking-number">

                                    {{ $order->tracking_number }}

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- =============================================
                     RINCIAN PRODUK
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-bag"></i>

                            Rincian Produk

                        </h5>

                        <span style="font-size:10px;color:#999;">

                            {{ $order->items->count() }} item

                        </span>

                    </div>


                    <div class="table-responsive">

                        <table class="product-table">

                            <thead>

                                <tr>

                                    <th>
                                        Produk
                                    </th>

                                    <th>
                                        Harga
                                    </th>

                                    <th class="text-center">
                                        Qty
                                    </th>

                                    <th class="text-end">
                                        Subtotal
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($order->items as $item)

                                    @php

                                        $product =
                                            $item->product;

                                        $price =
                                            $item->price
                                            ?? $item->unit_price
                                            ?? ($product->price ?? 0);

                                        $quantity =
                                            $item->quantity
                                            ?? 1;

                                        $subtotal =
                                            $item->subtotal
                                            ?? ($price * $quantity);

                                    @endphp


                                    <tr>

                                        <td>

                                            <div class="product-name">

                                                {{ $product->name ?? 'Produk dihapus' }}

                                            </div>


                                            @if($product && isset($product->sku))

                                                <div class="product-sku">

                                                    SKU:
                                                    {{ $product->sku }}

                                                </div>

                                            @endif


                                            @if(
                                                ($product->size ?? null)
                                                ||
                                                ($product->color ?? null)
                                            )

                                                <div class="product-variant">

                                                    @if($product->size ?? null)
                                                        Size:
                                                        {{ $product->size }}
                                                    @endif

                                                    @if(
                                                        ($product->size ?? null)
                                                        &&
                                                        ($product->color ?? null)
                                                    )
                                                        ·
                                                    @endif

                                                    @if($product->color ?? null)
                                                        Color:
                                                        {{ $product->color }}
                                                    @endif

                                                </div>

                                            @endif

                                        </td>


                                        <td class="product-price">

                                            Rp
                                            {{ number_format(
                                                $price,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </td>


                                        <td class="product-qty">

                                            {{ $quantity }}

                                        </td>


                                        <td class="product-subtotal text-end">

                                            Rp
                                            {{ number_format(
                                                $subtotal,
                                                0,
                                                ',',
                                                '.'
                                            ) }}

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="4"
                                            class="text-center"
                                            style="padding:35px;color:#999;">

                                            Belum ada produk.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- =============================================
                     RINCIAN PEMBAYARAN
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-credit-card"></i>

                            Rincian Pembayaran

                        </h5>

                    </div>


                    <div class="order-card-body">

                        @php

                            $subtotal =
                                (float) (
                                    $order->total_amount
                                    ?? 0
                                );

                            $discount =
                                (float) (
                                    $order->discount_amount
                                    ?? 0
                                );

                            $shipping =
                                $order->is_free_shipping
                                ? 0
                                : (float) (
                                    $order->shipping_cost
                                    ?? 0
                                );

                            $grandTotal =
                                !is_null(
                                    $order->grand_total
                                )
                                ? (float) $order->grand_total
                                : max(
                                    0,
                                    $subtotal
                                    - $discount
                                    + $shipping
                                );

                        @endphp


                        <div class="payment-row">

                            <span class="payment-label">
                                Subtotal
                            </span>

                            <span class="payment-value">

                                Rp
                                {{ number_format(
                                    $subtotal,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>


                        <div class="payment-row">

                            <span class="payment-label">
                                Diskon
                            </span>

                            <span class="payment-value payment-discount">

                                - Rp
                                {{ number_format(
                                    $discount,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>


                        <div class="payment-row">

                            <span class="payment-label">
                                Ongkos Kirim
                            </span>

                            <span class="payment-value">

                                @if($order->is_free_shipping)

                                    <span class="payment-discount">
                                        GRATIS
                                    </span>

                                @else

                                    Rp
                                    {{ number_format(
                                        $shipping,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                @endif

                            </span>

                        </div>


                        <div class="payment-row">

                            <span class="payment-label">
                                Metode Pembayaran
                            </span>

                            <span class="payment-value">

                                {{ strtoupper(
                                    $order->payment_method
                                    ?? '-'
                                ) }}

                            </span>

                        </div>


                        <div class="payment-row">

                            <span class="payment-label">
                                Status Pembayaran
                            </span>

                            <span class="payment-value">

                                @if($order->payment_status === 'paid')

                                    <span style="color:#198754;">
                                        PAID
                                    </span>

                                @elseif($order->payment_status === 'pending')

                                    <span style="color:#b58100;">
                                        PENDING
                                    </span>

                                @elseif($order->payment_status === 'failed')

                                    <span style="color:#dc3545;">
                                        FAILED
                                    </span>

                                @else

                                    {{ strtoupper(
                                        $order->payment_status
                                        ?? '-'
                                    ) }}

                                @endif

                            </span>

                        </div>


                        <div class="payment-row payment-total">

                            <span class="payment-label">
                                Grand Total
                            </span>

                            <span class="payment-value">

                                Rp
                                {{ number_format(
                                    $grandTotal,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 RIGHT
            ================================================== --}}

            <div class="order-right">


                {{-- =============================================
                     TOTAL
                ============================================== --}}

                <div class="summary-total">

                    <div class="summary-total-label">
                        Total Pembayaran
                    </div>

                    <div class="summary-total-value">

                        Rp
                        {{ number_format(
                            $grandTotal,
                            0,
                            ',',
                            '.'
                        ) }}

                    </div>

                    <div class="summary-total-note">

                        {{ strtoupper(
                            $order->payment_method
                            ?? 'Metode belum dipilih'
                        ) }}

                    </div>

                </div>


                {{-- =============================================
                     UPDATE STATUS
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">
                        <h5 class="order-card-title">
                            <i class="bi bi-arrow-repeat"></i>
                            Update Status Pesanan
                        </h5>
                    </div>

                    <div class="order-card-body">

                        @php
                            // Normalisasi status agar perbedaan huruf besar/kecil
                            // atau spasi dari database tidak membuat opsi berikutnya hilang.
                            $currentOrderStatus = strtolower(trim((string) $order->status));
                            $currentPaymentStatus = strtolower(trim((string) $order->payment_status));

                            $nextStatus = match($currentOrderStatus) {
                                'pending' => $currentPaymentStatus === 'paid' ? 'processing' : null,
                                'processing' => 'ready_to_ship',
                                'ready_to_ship' => 'awaiting_pickup',
                                'awaiting_pickup' => 'shipped',
                                default => null,
                            };

                            $isFinalOrder = in_array($currentOrderStatus, ['completed', 'cancelled'], true);
                        @endphp

                        @if($nextStatus || !in_array($currentOrderStatus, ['completed', 'cancelled', 'shipped'], true))
                            <form
                                method="POST"
                                action="{{ route('admin.orders.status', $order->id) }}">

                                @csrf
                                @method('PATCH')

                                <div class="form-group">
                                    <label class="form-label">Status Selanjutnya</label>
                                    <select name="status" id="orderStatus" class="form-select-ibex" required>
                                        @if($nextStatus)
                                            <option value="{{ $nextStatus }}">
                                                @switch($nextStatus)
                                                    @case('processing') Pesanan Dibuat @break
                                                    @case('ready_to_ship') Pengiriman Diatur @break
                                                    @case('awaiting_pickup') Menunggu Diserahkan ke Kurir @break
                                                    @case('shipped') Sedang Dikirim @break
                                                @endswitch
                                            </option>
                                        @endif
                                        <option value="cancelled">Batalkan Pesanan</option>
                                    </select>
                                </div>

                                @if($currentOrderStatus === 'processing')
                                    <div id="shippingFields">
                                        <div class="form-group">
                                            <label class="form-label">Nama Kurir / Ekspedisi</label>
                                            <input
                                                type="text"
                                                name="courier"
                                                class="form-control-ibex"
                                                value="{{ old('courier', $order->courier) }}"
                                                maxlength="100"
                                                placeholder="Contoh: JNE, J&T, SiCepat"
                                                required>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Nomor Resi</label>
                                            <input
                                                type="text"
                                                name="tracking_number"
                                                class="form-control-ibex"
                                                value="{{ old('tracking_number', $order->tracking_number) }}"
                                                maxlength="100"
                                                placeholder="Masukkan nomor resi"
                                                required>
                                            <div class="form-help">
                                                Kurir dan nomor resi disimpan saat status diubah menjadi Pengiriman Diatur.
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <button type="submit" class="form-submit">
                                    <i class="bi bi-check2 me-1"></i>
                                    Simpan Status
                                </button>
                            </form>

                            @if($currentOrderStatus === 'pending' && $currentPaymentStatus !== 'paid')
                                <div class="form-help" style="margin-top:10px;color:#b58100;">
                                    Pesanan belum dapat diproses sebelum pembayaran berstatus Lunas.
                                </div>
                            @endif

                        @elseif($currentOrderStatus === 'shipped')
                            <div class="alert alert-info mb-0" style="font-size:12px;">
                                Pesanan sedang dikirim. Status Pesanan Selesai hanya dapat dikonfirmasi oleh customer setelah barang diterima.
                            </div>

                        @elseif($isFinalOrder)
                            <div class="alert alert-secondary mb-0" style="font-size:12px;">
                                Pesanan ini sudah {{ $order->status === 'completed' ? 'selesai' : 'dibatalkan' }} dan tidak dapat diubah lagi.
                            </div>
                        @else
                            <div class="alert alert-warning mb-0" style="font-size:12px;">
                                Status pesanan belum dapat diperbarui. Periksa status pembayaran terlebih dahulu.
                            </div>
                        @endif

                    </div>
                </div>


                {{-- =============================================
                     UPDATE PAYMENT
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-credit-card-2-front"></i>

                            Update Pembayaran

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <form
                            method="POST"
                            action="{{ route(
                                'admin.orders.payment-status',
                                $order->id
                            ) }}">

                            @csrf
                            @method('PATCH')


                            <div class="form-group">

                                <label class="form-label">
                                    Status Pembayaran
                                </label>

                                <select
                                    name="payment_status"
                                    class="form-select-ibex"
                                    required>

                                    <option
                                        value="pending"
                                        {{ $order->payment_status === 'pending'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Pending

                                    </option>

                                    <option
                                        value="paid"
                                        {{ $order->payment_status === 'paid'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Paid

                                    </option>

                                    <option
                                        value="failed"
                                        {{ $order->payment_status === 'failed'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Failed

                                    </option>

                                    <option
                                        value="refunded"
                                        {{ $order->payment_status === 'refunded'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Refunded

                                    </option>

                                </select>

                            </div>


                            <button
                                type="submit"
                                class="form-submit">

                                <i class="bi bi-check2 me-1"></i>

                                Simpan Pembayaran

                            </button>

                        </form>

                    </div>

                </div>


                {{-- =============================================
                     SHIPPING STATUS
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-truck"></i>

                            Pengiriman

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="shipping-status">

                            <span
                                class="shipping-dot {{ in_array($order->status, ['shipped', 'completed'], true) ? 'active' : '' }}">
                            </span>

                            <span>
                                @switch($order->status)
                                    @case('pending') Menunggu pembayaran. @break
                                    @case('processing') Pesanan sedang disiapkan. @break
                                    @case('ready_to_ship') Pengiriman telah diatur. @break
                                    @case('awaiting_pickup') Menunggu diserahkan kepada kurir. @break
                                    @case('shipped') Pesanan sedang dalam perjalanan. @break
                                    @case('completed') Customer telah mengonfirmasi pesanan diterima. @break
                                    @case('cancelled') Pesanan dibatalkan. @break
                                    @default Status pengiriman belum tersedia.
                                @endswitch
                            </span>

                        </div>

                        <div class="info-grid mb-2">
                            <div class="info-item">
                                <div class="info-label">Kurir</div>
                                <div class="info-value">{{ $order->courier ?: 'Belum ditentukan' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Nomor Resi</div>
                                <div class="info-value">{{ $order->tracking_number ?: 'Belum tersedia' }}</div>
                            </div>
                        </div>


                        @if($order->tracking_number)

                            <div class="tracking-box">

                                <div class="tracking-label">
                                    Tracking Number
                                </div>

                                <div class="tracking-number">

                                    {{ $order->tracking_number }}

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- =============================================
                     TIMELINE
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-clock-history"></i>

                            Timeline

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="timeline">


                            <div
                                class="timeline-item
                                {{ $order->created_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">
                                    Order dibuat
                                </div>

                                <div class="timeline-date">

                                    {{ $order->created_at
                                        ? $order->created_at->format('d M Y, H:i')
                                        : '-'
                                    }}

                                </div>

                            </div>


                            <div
                                class="timeline-item
                                {{ $order->paid_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">
                                    Pembayaran
                                </div>

                                <div class="timeline-date">

                                    {{ $order->paid_at
                                        ? $order->paid_at->format('d M Y, H:i')
                                        : 'Belum dibayar'
                                    }}

                                </div>

                            </div>


                            <div
                                class="timeline-item
                                {{ $order->status === 'ready_to_ship' || $order->status === 'awaiting_pickup' || $order->shipped_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">Pengiriman Diatur</div>

                                <div class="timeline-date">
                                    {{ $order->courier ? $order->courier . ' · ' . ($order->tracking_number ?: 'Resi belum tersedia') : 'Belum diatur' }}
                                </div>

                            </div>

                            <div
                                class="timeline-item
                                {{ $order->shipped_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">Diserahkan ke Kurir / Dikirim</div>

                                <div class="timeline-date">
                                    {{ $order->shipped_at ? $order->shipped_at->format('d M Y, H:i') : 'Belum dikirim' }}
                                </div>

                            </div>


                            <div
                                class="timeline-item
                                {{ $order->delivered_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">
                                    Selesai
                                </div>

                                <div class="timeline-date">

                                    {{ $order->delivered_at
                                        ? $order->delivered_at->format('d M Y, H:i')
                                        : 'Belum selesai'
                                    }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =============================================
                     PRINT ACTION
                ============================================== --}}

                <div class="order-card">

                    <div class="order-card-header">

                        <h5 class="order-card-title">

                            <i class="bi bi-printer"></i>

                            Dokumen

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <div class="print-actions">

                            <button
                                type="button"
                                class="print-btn"
                                onclick="printInvoice()">

                                <i class="bi bi-receipt me-1"></i>

                                Invoice

                            </button>


                            <button
                                type="button"
                                class="print-btn"
                                onclick="printShippingLabel()">

                                <i class="bi bi-box-seam me-1"></i>

                                Label

                            </button>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>

</div>



{{-- =============================================================
     PRINT AREA
============================================================= --}}
<div id="printArea" style="display:none;"></div>

@php
    $printProducts = [];

    foreach ($order->items as $item) {
        $product = $item->product;

        $price = (float) (
            $item->price
            ?? $item->unit_price
            ?? ($product->price ?? 0)
        );

        $quantity = (int) ($item->quantity ?? 1);
        $itemDiscount = (float) ($item->discount ?? 0);
        $itemSubtotal = (float) (
            $item->subtotal
            ?? (($price * $quantity) - $itemDiscount)
        );

        $variantParts = [];

        if (!empty($product->size ?? null)) {
            $variantParts[] = 'Size: ' . $product->size;
        }

        if (!empty($product->color ?? null)) {
            $variantParts[] = 'Color: ' . $product->color;
        }

        $printProducts[] = [
            'name' => $product->name ?? 'Produk dihapus',
            'sku' => $product->sku ?? '-',
            'variant' => implode(' · ', $variantParts),
            'qty' => $quantity,
            'price' => number_format($price, 0, ',', '.'),
            'discount' => number_format($itemDiscount, 0, ',', '.'),
            'subtotal' => number_format($itemSubtotal, 0, ',', '.'),
        ];
    }

    $printData = [
        'orderId' => $order->order_number ?? ('#' . $order->id),
        'customer' => $order->user->name ?? '-',
        'email' => $order->user->email ?? '-',
        'phone' => $order->user->phone ?? '-',
        'address' => $order->shipping_address ?? '-',
        'courier' => $order->courier ?: 'Belum ditentukan',
        'tracking' => $order->tracking_number ?? 'BELUM ADA RESI',
        'payment' => strtoupper($order->payment_method ?? '-'),
        'paymentStatus' => strtoupper($order->payment_status ?? '-'),
        'transactionDate' => optional($order->created_at)->format('d F Y, H:i') ?? '-',
        'subtotal' => number_format((float) $subtotal, 0, ',', '.'),
        'discount' => number_format((float) $discount, 0, ',', '.'),
        'shipping' => number_format((float) $shipping, 0, ',', '.'),
        'grandTotal' => number_format((float) $grandTotal, 0, ',', '.'),
        'products' => $printProducts,
        'logo' => asset('images/logo-ibex.png'),
    ];
@endphp

<script>
(function () {
    'use strict';

    const printData = @json($printData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

    function escapeHtml(value) {
        return String(value ?? '-').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function openPrintWindow(title, html, width, height) {
        const printWindow = window.open(
            '',
            '_blank',
            'width=' + width + ',height=' + height
        );

        if (!printWindow) {
            alert('Jendela cetak diblokir browser. Izinkan pop-up untuk 127.0.0.1:8000, lalu coba lagi.');
            return;
        }

        let hasPrinted = false;

        const triggerPrint = function () {
            if (hasPrinted || printWindow.closed) {
                return;
            }

            hasPrinted = true;
            printWindow.focus();
            printWindow.print();
        };

        printWindow.onload = function () {
            window.setTimeout(triggerPrint, 450);
        };

        printWindow.document.open();
        printWindow.document.write(
            '<!DOCTYPE html>' +
            '<html lang="id">' +
            '<head>' +
            '<meta charset="UTF-8">' +
            '<meta name="viewport" content="width=device-width, initial-scale=1.0">' +
            '<title>' + escapeHtml(title) + '</title>' +
            '</head>' +
            '<body>' + html + '</body>' +
            '</html>'
        );
        printWindow.document.close();

        window.setTimeout(triggerPrint, 1200);
    }

    window.printInvoice = function () {
        const products = Array.isArray(printData.products) ? printData.products : [];

        const productRows = products.length
            ? products.map(function (product) {
                return '<tr>' +
                    '<td>' + escapeHtml(product.name) + '</td>' +
                    '<td class="right">Rp ' + escapeHtml(product.price) + '</td>' +
                    '<td class="center">x' + escapeHtml(product.qty) + '</td>' +
                    '<td class="right">' +
                        (product.discount !== '0'
                            ? 'Rp ' + escapeHtml(product.discount)
                            : '-') +
                    '</td>' +
                    '<td class="right">Rp ' + escapeHtml(product.subtotal) + '</td>' +
                '</tr>';
            }).join('')
            : '<tr><td colspan="5" class="empty">Tidak ada produk</td></tr>';

        const html = `
            <style>
                * { box-sizing: border-box; }
                @page { size: A4 portrait; margin: 14mm; }
                body {
                    margin: 0;
                    color: #111;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 11px;
                }
                .invoice { width: 100%; }
                .header {
                    display: flex;
                    justify-content: space-between;
                    gap: 20px;
                    border-bottom: 2px solid #111;
                    padding-bottom: 14px;
                    margin-bottom: 20px;
                }
                .brand { max-width: 60%; }
                .brand img {
                    width: 72px;
                    height: auto;
                    object-fit: contain;
                    display: block;
                    margin-bottom: 6px;
                }
                .company-name { font-size: 12px; font-weight: 700; margin-bottom: 4px; }
                .company-address { max-width: 320px; font-size: 8px; line-height: 1.5; }
                .invoice-title { text-align: right; }
                .invoice-title h1 { margin: 0; font-size: 24px; }
                .invoice-title p { margin: 5px 0 0; font-weight: 700; }
                .info {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 28px;
                    margin-bottom: 18px;
                }
                .info-title { font-size: 10px; font-weight: 700; margin-bottom: 8px; }
                .info-row { display: flex; gap: 8px; margin-bottom: 5px; line-height: 1.45; }
                .info-label { width: 90px; flex-shrink: 0; color: #666; }
                .info-value { font-weight: 600; overflow-wrap: anywhere; }
                .shipping { margin-bottom: 18px; line-height: 1.6; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; }
                th {
                    padding: 9px 7px;
                    color: #fff;
                    background: #b00000;
                    text-align: left;
                    font-size: 9px;
                }
                td {
                    padding: 9px 7px;
                    border-bottom: 1px solid #e5e5e5;
                    font-size: 9px;
                    vertical-align: top;
                }
                .right { text-align: right; white-space: nowrap; }
                .center { text-align: center; }
                .empty { text-align: center; padding: 18px; color: #888; }
                .totals { width: 290px; max-width: 100%; margin: 12px 0 0 auto; }
                .total-row { display: flex; justify-content: space-between; gap: 15px; padding: 5px 0; }
                .grand {
                    border-top: 2px solid #111;
                    margin-top: 4px;
                    padding-top: 9px;
                    font-size: 13px;
                    font-weight: 800;
                }
                .grand strong:last-child { color: #b00000; }
                .payment { text-align: center; margin-top: 20px; }
                .payment strong { display: block; margin-top: 4px; }
                .footer {
                    border-top: 1px solid #ddd;
                    margin-top: 22px;
                    padding-top: 10px;
                    color: #555;
                    font-size: 8px;
                    line-height: 1.5;
                }
                .thanks { text-align: center; margin-top: 14px; color: #555; font-size: 9px; }
            </style>

            <main class="invoice">
                <header class="header">
                    <div class="brand">
                        <img src="${escapeHtml(printData.logo)}" alt="IBEX Rainwear">
                        <div class="company-name">PT Jetak Makmur Lestari</div>
                        <div class="company-address">
                            Jl. Solo-Purwodadi KM. 4,5, Kr. Jetak RT/RW 001/003,
                            Kel. Karang Baru, Kec. Pasar Kliwon, Kota Surakarta,
                            Jawa Tengah, 57111, Indonesia
                        </div>
                    </div>
                    <div class="invoice-title">
                        <h1>INVOICE</h1>
                        <p>${escapeHtml(printData.orderId)}</p>
                    </div>
                </header>

                <section class="info">
                    <div>
                        <div class="info-title">DETAIL PEMESANAN</div>
                        <div class="info-row"><span class="info-label">Pemesan</span><span class="info-value">${escapeHtml(printData.customer)}</span></div>
                        <div class="info-row"><span class="info-label">No. Telepon</span><span class="info-value">${escapeHtml(printData.phone)}</span></div>
                        <div class="info-row"><span class="info-label">Email</span><span class="info-value">${escapeHtml(printData.email)}</span></div>
                    </div>
                    <div>
                        <div class="info-title">DETAIL TRANSAKSI</div>
                        <div class="info-row"><span class="info-label">Status</span><span class="info-value">${escapeHtml(printData.paymentStatus === 'PAID' ? 'LUNAS' : printData.paymentStatus)}</span></div>
                        <div class="info-row"><span class="info-label">Platform</span><span class="info-value">IBEX Rainwear</span></div>
                        <div class="info-row"><span class="info-label">Tanggal</span><span class="info-value">${escapeHtml(printData.transactionDate)}</span></div>
                    </div>
                </section>

                <section class="shipping">
                    <div class="info-title">DETAIL PENGIRIMAN</div>
                    <div>${escapeHtml(printData.address).replace(/\r?\n/g, '<br>')}</div>
                </section>

                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th class="right">Harga</th>
                            <th class="center">Jumlah</th>
                            <th class="right">Potongan</th>
                            <th class="right">Total</th>
                        </tr>
                    </thead>
                    <tbody>${productRows}</tbody>
                </table>

                <section class="totals">
                    <div class="total-row"><span>Subtotal</span><span>Rp ${escapeHtml(printData.subtotal)}</span></div>
                    <div class="total-row"><span>Biaya Jasa Website</span><span>Rp 0</span></div>
                    <div class="total-row"><span>Diskon</span><span>- Rp ${escapeHtml(printData.discount)}</span></div>
                    <div class="total-row"><span>Ongkir</span><span>Rp ${escapeHtml(printData.shipping)}</span></div>
                    <div class="total-row grand"><strong>GRAND TOTAL</strong><strong>Rp ${escapeHtml(printData.grandTotal)}</strong></div>
                </section>

                <section class="payment">
                    <div>METODE PEMBAYARAN</div>
                    <strong>${escapeHtml(printData.payment)}</strong>
                </section>

                <footer class="footer">
                    <div>Bukti transaksi ini diproses melalui sistem PT Jetak Makmur Lestari.</div>
                    <div>Jika mengalami kendala terkait pesanan, silakan hubungi customer service IBEX Rainwear.</div>
                </footer>

                <div class="thanks">Terima kasih telah berbelanja di IBEX Rainwear.</div>
            </main>
        `;

        openPrintWindow('Invoice ' + printData.orderId, html, 900, 900);
    };

    window.printShippingLabel = function () {
        const products = Array.isArray(printData.products) ? printData.products : [];

        const productRows = products.length
            ? products.map(function (product, index) {
                const variant = product.variant
                    ? '<div class="variant">' + escapeHtml(product.variant) + '</div>'
                    : '';

                return '<tr>' +
                    '<td class="number">' + (index + 1) + '</td>' +
                    '<td><strong>' + escapeHtml(product.name) + '</strong>' + variant + '</td>' +
                    '<td class="sku">' + escapeHtml(product.sku) + '</td>' +
                    '<td class="qty">' + escapeHtml(product.qty) + '</td>' +
                '</tr>';
            }).join('')
            : '<tr><td colspan="4" class="empty">Tidak ada produk</td></tr>';

        const html = `
            <style>
                * { box-sizing: border-box; }
                /* Shipping label: A5 portrait, satu lembar */
                @page { size: A5 portrait; margin: 5mm; }
                html, body {
                    width: 100%;
                    margin: 0;
                    padding: 0;
                    color: #111;
                    font-family: Arial, Helvetica, sans-serif;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .label {
                    width: 100%;
                    max-width: none;
                    margin: 0;
                    padding: 7mm;
                    border: 1.5px solid #111;
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
                .brand { margin-bottom: 7px; }
                .brand img {
                    width: 58px;
                    max-height: 38px;
                    height: auto;
                    object-fit: contain;
                }
                .title {
                    border-top: 1px solid #111;
                    border-bottom: 1px solid #111;
                    padding: 6px 0;
                    margin-bottom: 8px;
                    font-size: 15px;
                    font-weight: 800;
                    letter-spacing: 1px;
                }
                .meta {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 8px;
                    padding-bottom: 7px;
                    margin-bottom: 8px;
                    border-bottom: 1px dashed #bbb;
                }
                .section { margin-bottom: 8px; }
                .label-title {
                    color: #666;
                    font-size: 8px;
                    text-transform: uppercase;
                    margin-bottom: 3px;
                    letter-spacing: .3px;
                }
                .value {
                    font-size: 10px;
                    font-weight: 700;
                    line-height: 1.35;
                    overflow-wrap: anywhere;
                }
                .address {
                    padding: 7px;
                    border: 1px solid #ddd;
                    background: #fafafa;
                    font-size: 9px;
                    line-height: 1.4;
                    overflow-wrap: anywhere;
                }
                .items-title {
                    margin: 9px 0 5px;
                    padding-bottom: 4px;
                    border-bottom: 1.5px solid #111;
                    font-size: 9px;
                    font-weight: 800;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    table-layout: fixed;
                }
                th {
                    padding: 5px 4px;
                    background: #f3f3f3;
                    color: #444;
                    font-size: 7.5px;
                    text-align: left;
                }
                td {
                    padding: 5px 4px;
                    border-bottom: 1px solid #eee;
                    font-size: 8px;
                    vertical-align: top;
                    overflow-wrap: anywhere;
                }
                .number, .qty { text-align: center; font-weight: 700; }
                .number { color: #b00000; width: 20px; }
                .sku {
                    width: 65px;
                    font-family: monospace;
                    color: #555;
                    font-size: 7px;
                }
                .qty { width: 28px; }
                .variant { margin-top: 2px; color: #777; font-size: 7px; }
                .empty { text-align: center; color: #888; padding: 8px; }
                .tracking {
                    margin-top: 9px;
                    padding: 7px;
                    border: 1.5px dashed #111;
                    text-align: center;
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
                .tracking-number {
                    margin-top: 3px;
                    font-size: 14px;
                    font-weight: 800;
                    letter-spacing: .5px;
                    overflow-wrap: anywhere;
                }
                .note, .footer {
                    text-align: center;
                    color: #666;
                    font-size: 7px;
                    line-height: 1.3;
                }
                .note { margin-top: 7px; }
                .footer { margin-top: 4px; }
                @media print {
                    html, body { width: 100%; height: auto; }
                    .label { margin: 0; }
                    tr { break-inside: avoid; page-break-inside: avoid; }
                }
            </style>

            <main class="label">
                <div class="brand">
                    <img src="${escapeHtml(printData.logo)}" alt="IBEX Rainwear">
                </div>

                <div class="title">SHIPPING LABEL</div>

                <section class="meta">
                    <div>
                        <div class="label-title">Order ID</div>
                        <div class="value">${escapeHtml(printData.orderId)}</div>
                    </div>
                    <div>
                        <div class="label-title">Kurir / Ekspedisi</div>
                        <div class="value">${escapeHtml(printData.courier)}</div>
                    </div>
                </section>

                <section class="section">
                    <div class="label-title">PENERIMA</div>
                    <div class="value">${escapeHtml(printData.customer)}<br>${escapeHtml(printData.phone)}</div>
                </section>

                <section class="section">
                    <div class="label-title">ALAMAT PENGIRIMAN</div>
                    <div class="address">${escapeHtml(printData.address).replace(/\r?\n/g, '<br>')}</div>
                </section>

                <div class="items-title">RINCIAN BARANG</div>

                <table>
                    <thead>
                        <tr>
                            <th class="number">#</th>
                            <th>Nama Produk</th>
                            <th class="sku">SKU</th>
                            <th class="qty">Qty</th>
                        </tr>
                    </thead>
                    <tbody>${productRows}</tbody>
                </table>

                <section class="tracking">
                    <div class="label-title">TRACKING NUMBER</div>
                    <div class="tracking-number">${escapeHtml(printData.tracking)}</div>
                </section>

                <div class="note">Mohon periksa kesesuaian barang sebelum diterima.</div>
                <div class="footer">IBEX Rainwear · Shipping Label</div>
            </main>
        `;

        openPrintWindow('Shipping Label ' + printData.orderId, html, 750, 750);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const orderStatus = document.getElementById('orderStatus');
        const shippingFields = document.getElementById('shippingFields');

        if (orderStatus && shippingFields) {
            const toggleShippingFields = function () {
                shippingFields.style.display = orderStatus.value === 'ready_to_ship'
                    ? 'block'
                    : 'none';
            };

            orderStatus.addEventListener('change', toggleShippingFields);
            toggleShippingFields();
        }
    });
})();
</script>

@endsection
