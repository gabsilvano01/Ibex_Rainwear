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
                                        Processing

                                    @elseif($status === 'shipped')

                                        <i class="bi bi-truck"></i>
                                        Shipped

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
                                    Kurir / Agent
                                </div>

                                <div class="info-value">

                                    {{ $order->agent->name ?? '-' }}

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

                            Update Status

                        </h5>

                    </div>


                    <div class="order-card-body">

                        <form
                            method="POST"
                            action="{{ route(
                                'admin.orders.status',
                                $order->id
                            ) }}">

                            @csrf
                            @method('PATCH')


                            <div class="form-group">

                                <label class="form-label">
                                    Status Pesanan
                                </label>

                                <select
                                    name="status"
                                    id="orderStatus"
                                    class="form-select-ibex"
                                    required>

                                    <option
                                        value="pending"
                                        {{ $order->status === 'pending'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Pending

                                    </option>

                                    <option
                                        value="processing"
                                        {{ $order->status === 'processing'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Processing

                                    </option>

                                    <option
                                        value="shipped"
                                        {{ $order->status === 'shipped'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Shipped

                                    </option>

                                    <option
                                        value="completed"
                                        {{ $order->status === 'completed'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Completed

                                    </option>

                                    <option
                                        value="cancelled"
                                        {{ $order->status === 'cancelled'
                                            ? 'selected'
                                            : ''
                                        }}>

                                        Cancelled

                                    </option>

                                </select>

                            </div>


                            <div
                                id="shippingFields"
                                style="
                                    display:
                                    {{ in_array(
                                        $order->status,
                                        ['shipped', 'completed']
                                    )
                                    ? 'block'
                                    : 'none'
                                    }};
                                ">


                                <div class="form-group">

                                    <label class="form-label">
                                        Tracking Number
                                    </label>

                                    <input
                                        type="text"
                                        name="tracking_number"
                                        class="form-control-ibex"
                                        value="{{ $order->tracking_number }}"
                                        placeholder="Masukkan nomor resi">

                                    <div class="form-help">

                                        Isi nomor resi ketika pesanan
                                        sudah dikirim.

                                    </div>

                                </div>

                            </div>


                            <button
                                type="submit"
                                class="form-submit">

                                <i class="bi bi-check2 me-1"></i>

                                Simpan Status

                            </button>

                        </form>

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
                                class="shipping-dot
                                {{ $order->status === 'shipped'
                                    || $order->status === 'completed'
                                    ? 'active'
                                    : ''
                                }}">
                            </span>

                            <span>

                                @if($order->status === 'completed')

                                    Pesanan telah diterima.

                                @elseif($order->status === 'shipped')

                                    Pesanan sedang dikirim.

                                @elseif($order->status === 'processing')

                                    Pesanan sedang diproses.

                                @elseif($order->status === 'cancelled')

                                    Pesanan dibatalkan.

                                @else

                                    Pesanan belum dikirim.

                                @endif

                            </span>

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
                                {{ $order->shipped_at ? 'active' : '' }}">

                                <span class="timeline-dot"></span>

                                <div class="timeline-title">
                                    Dikirim
                                </div>

                                <div class="timeline-date">

                                    {{ $order->shipped_at
                                        ? $order->shipped_at->format('d M Y, H:i')
                                        : 'Belum dikirim'
                                    }}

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

<div
    id="printArea"
    style="display:none;">

</div>


@php
    $invoiceProducts = [];

    foreach ($order->items as $item) {
        $product = $item->product;

        $price = $item->price
            ?? $item->unit_price
            ?? ($product->price ?? 0);

        $quantity = $item->quantity ?? 1;

        $subtotalItem = $item->subtotal
            ?? ($price * $quantity);

        $invoiceProducts[] = [
            'name' => $product->name ?? 'Produk',
            'qty' => $quantity,
            'price' => number_format($price, 0, ',', '.'),
            'subtotal' => number_format($subtotalItem, 0, ',', '.'),
        ];
    }
@endphp

<script>
    /* =========================================================
       SHIPPING FIELD TOGGLE
    ========================================================= */
    document.addEventListener('DOMContentLoaded', function () {
        var orderStatus = document.getElementById('orderStatus');
        var shippingFields = document.getElementById('shippingFields');

        if (orderStatus && shippingFields) {
            orderStatus.addEventListener('change', function () {
                if (this.value === 'shipped' || this.value === 'completed') {
                    shippingFields.style.display = 'block';
                } else {
                    shippingFields.style.display = 'none';
                }
            });
        }
    });

    /* =========================================================
       PRINT INVOICE
    ========================================================= */
    function printInvoice() {
        var orderId   = '{{ $order->order_number ?? "#" . $order->id }}';
        var customer  = '{{ addslashes($order->user->name ?? "-") }}';
        var email     = '{{ addslashes($order->user->email ?? "-") }}';
        var phone     = '{{ addslashes($order->user->phone ?? "-") }}';
        var address   = '{{ addslashes($order->shipping_address ?? "-") }}';
        var payment   = '{{ addslashes(strtoupper($order->payment_method ?? "-")) }}';
        var status    = '{{ addslashes(strtoupper($order->payment_status ?? "-")) }}';

        var total             = '{{ number_format($grandTotal, 0, ",", ".") }}';
        var subtotalFormatted = '{{ number_format($subtotal, 0, ",", ".") }}';
        var discountFormatted = '{{ number_format($discount, 0, ",", ".") }}';
        var shippingFormatted = '{{ number_format($shipping, 0, ",", ".") }}';
        var transactionDate   = '{{ optional($order->created_at)->format("d F Y, H:i") ?? "-" }}';

        var products = [];
        @foreach($order->items as $item)
            @php
                $product      = $item->product;
                $price        = $item->price ?? $item->unit_price ?? ($product->price ?? 0);
                $quantity     = $item->quantity ?? 1;
                $itemDiscount = $item->discount ?? 0;
                $subtotalItem = $item->subtotal ?? ($price * $quantity);
            @endphp
            products.push({
                name: '{{ addslashes($product->name ?? "Produk") }}',
                qty: {{ $quantity }},
                price: '{{ number_format($price, 0, ",", ".") }}',
                discount: '{{ number_format($itemDiscount, 0, ",", ".") }}',
                subtotal: '{{ number_format($subtotalItem, 0, ",", ".") }}'
            });
        @endforeach

        var productRows = '';
        if (products.length > 0) {
            for (var i = 0; i < products.length; i++) {
                var p = products[i];
                productRows += '<tr>' +
                    '<td>' + p.name + '</td>' +
                    '<td style="text-align:right;">Rp ' + p.price + '</td>' +
                    '<td style="text-align:center;">x' + p.qty + '</td>' +
                    '<td style="text-align:right;">' + (p.discount !== '0' ? 'Rp ' + p.discount : '-') + '</td>' +
                    '<td style="text-align:right;">Rp ' + p.subtotal + '</td>' +
                '</tr>';
            }
        } else {
            productRows = '<tr><td colspan="5" style="text-align:center;padding:20px;color:#999;">Tidak ada produk</td></tr>';
        }

        var styleStr = ''
            + '* { box-sizing:border-box; }'
            + '@page { size:A4 portrait; margin:0; }'
            + 'html, body { width:210mm; min-height:297mm; margin:0; padding:0; }'
            + 'body { font-family:Arial, Helvetica, sans-serif; color:#111; margin:0; padding:32px 38px; font-size:11px; background:#fff; }'
            + '.invoice-page { width:100%; min-height:100%; }'
            + '.header { display:flex; justify-content:space-between; align-items:flex-start; border-bottom:2px solid #111; padding-bottom:14px; margin-bottom:20px; }'
            + '.brand { width:55%; }'
            + '.brand img { width:72px; height:auto; object-fit:contain; display:block; margin-bottom:5px; }'
            + '.company-name { font-size:11px; font-weight:bold; margin-bottom:4px; }'
            + '.company-address { font-size:8px; line-height:1.4; color:#333; max-width:290px; }'
            + '.invoice-title { width:45%; text-align:right; padding-top:2px; }'
            + '.invoice-title h2 { margin:0; font-size:22px; font-weight:700; letter-spacing:.2px; }'
            + '.invoice-title p { margin:4px 0 0; font-size:9px; font-weight:bold; color:#555; }'
            + '.info { display:grid; grid-template-columns:1fr 1fr; gap:35px; margin-bottom:18px; }'
            + '.info-box { min-height:75px; }'
            + '.info-title { font-size:9px; font-weight:bold; margin-bottom:8px; }'
            + '.info-row { display:flex; margin-bottom:4px; font-size:8.5px; line-height:1.4; }'
            + '.info-label { width:82px; color:#555; flex-shrink:0; }'
            + '.info-value { font-weight:600; color:#111; }'
            + '.status-paid { color:#e00000; font-weight:bold; }'
            + 'table { width:100%; border-collapse:collapse; }'
            + '.product-table { border:1px solid #ddd; margin-top:4px; }'
            + '.product-table th { background:#ed0000; color:#fff; padding:8px 7px; font-size:8px; font-weight:bold; text-align:left; }'
            + '.product-table td { padding:9px 7px; border-bottom:1px solid #e5e5e5; font-size:8.5px; vertical-align:top; }'
            + '.product-table th:nth-child(1), .product-table td:nth-child(1) { width:38%; text-align:left; }'
            + '.product-table th:nth-child(2), .product-table td:nth-child(2) { width:15%; text-align:right; }'
            + '.product-table th:nth-child(3), .product-table td:nth-child(3) { width:12%; text-align:center; }'
            + '.product-table th:nth-child(4), .product-table td:nth-child(4) { width:15%; text-align:right; }'
            + '.product-table th:nth-child(5), .product-table td:nth-child(5) { width:20%; text-align:right; }'
            + '.total { width:300px; margin-left:auto; margin-top:8px; }'
            + '.total-row { display:flex; justify-content:space-between; padding:5px 0; font-size:9px; }'
            + '.total-row span:last-child { text-align:right; }'
            + '.service-fee { color:#777; }'
            + '.discount-row { color:#111; }'
            + '.grand { border-top:2px solid #111; margin-top:3px; padding-top:8px; font-size:12px; font-weight:800; }'
            + '.grand span:last-child { color:#c90000; }'
            + '.payment-section { text-align:center; margin-top:20px; }'
            + '.payment-title { font-size:8px; margin-bottom:3px; }'
            + '.payment-method { font-size:10px; font-weight:bold; }'
            + '.footer { margin-top:20px; padding-top:10px; border-top:1px solid #ddd; font-size:7.5px; color:#555; line-height:1.5; }'
            + '.footer-contact { margin-top:4px; }'
            + '.thank-you { margin-top:14px; text-align:center; font-size:8px; color:#555; }'
            + '@media print { body { padding:25px 30px; } .invoice-page { page-break-after:avoid; } }';

        var html = '<!DOCTYPE html><html><head><title>Invoice ' + orderId + '</title>';
        html += '<style>' + styleStr + '</style></head><body>';
        html += '<div class="invoice-page">';

        html += '<div class="header">'
            + '<div class="brand">'
            + '<img src="{{ asset("images/logo-ibex.png") }}" alt="IBEX Rainwear">'
            + '<div class="company-name">PT Jetak Makmur Lestari</div>'
            + '<div class="company-address">Jl. Solo-Purwodadi KM. 4,5, Kr. Jetak RT/RW 001/003, Kel. Karang Baru, Kec. Pasar Kliwon, Kota Surakarta, Jawa Tengah, 57111, Indonesia</div>'
            + '</div>'
            + '<div class="invoice-title"><h2>INVOICE</h2><p>' + orderId + '</p></div>'
            + '</div>';

        html += '<div class="info">'
            + '<div class="info-box">'
            + '<div class="info-title">Detail Pemesanan</div>'
            + '<div class="info-row"><div class="info-label">Pemesan</div><div class="info-value">' + customer + '</div></div>'
            + '<div class="info-row"><div class="info-label">No. Telepon</div><div class="info-value">' + phone + '</div></div>'
            + '<div class="info-row"><div class="info-label">Email</div><div class="info-value">' + email + '</div></div>'
            + '</div>'
            + '<div class="info-box">'
            + '<div class="info-title">Detail Transaksi</div>'
            + '<div class="info-row"><div class="info-label">Status</div><div class="info-value status-paid">' + (status === 'PAID' ? 'Lunas' : status) + '</div></div>'
            + '<div class="info-row"><div class="info-label">Pemesanan di</div><div class="info-value">IBEX Rainwear</div></div>'
            + '<div class="info-row"><div class="info-label">Tanggal Transaksi</div><div class="info-value">' + transactionDate + '</div></div>'
            + '</div>'
            + '</div>';

        html += '<div style="margin-bottom:15px;">'
            + '<div class="info-title" style="margin-bottom:6px;">Detail Pengiriman</div>'
            + '<div style="font-size:8.5px;line-height:1.5;">' + address + '</div>'
            + '</div>';

        html += '<table class="product-table">'
            + '<thead><tr>'
            + '<th>Produk</th>'
            + '<th style="text-align:right;">Harga</th>'
            + '<th style="text-align:center;">Jumlah</th>'
            + '<th style="text-align:right;">Potongan</th>'
            + '<th style="text-align:right;">Total</th>'
            + '</tr></thead>'
            + '<tbody>' + productRows + '</tbody>'
            + '</table>';

        html += '<div class="total">'
            + '<div class="total-row"><span>Subtotal</span><span>Rp ' + subtotalFormatted + '</span></div>'
            + '<div class="total-row service-fee"><span>Biaya Jasa Website</span><span>Rp 0</span></div>'
            + '<div class="total-row discount-row"><span>Diskon</span><span>- Rp ' + discountFormatted + '</span></div>'
            + '<div class="total-row"><span>Ongkir</span><span>Rp ' + shippingFormatted + '</span></div>'
            + '<div class="total-row grand"><span>GRAND TOTAL</span><span>Rp ' + total + '</span></div>'
            + '</div>';

        html += '<div class="payment-section">'
            + '<div class="payment-title">Metode Pembayaran</div>'
            + '<div class="payment-method">' + payment + '</div>'
            + '</div>';

        html += '<div class="footer">'
            + '<div>Bukti pembayaran ini sah dan diproses melalui sistem PT Jetak Makmur Lestari.</div>'
            + '<div class="footer-contact">Jika Anda mengalami kendala atau membutuhkan bantuan seputar pesanan, silakan hubungi customer service IBEX Rainwear.</div>'
            + '</div>'
            + '<div class="thank-you">Terima kasih telah berbelanja di IBEX Rainwear.</div>';

        html += '</div>';
        html += '<scr' + 'ipt>window.onload = function(){ setTimeout(function(){ window.print(); }, 300); };<\/scr' + 'ipt>';
        html += '</body></html>';

        var invoiceWindow = window.open('', '_blank', 'width=900,height=900');
        if (invoiceWindow) {
            invoiceWindow.document.write(html);
            invoiceWindow.document.close();
        } else {
            alert('Mohon izinkan popup untuk mencetak invoice.');
        }
    }

    /* =========================================================
       PRINT SHIPPING LABEL
    ========================================================= */
    function printShippingLabel() {
        var orderId  = '{{ $order->order_number ?? "#" . $order->id }}';
        var customer = '{{ addslashes($order->user->name ?? "-") }}';
        var phone    = '{{ addslashes($order->user->phone ?? "-") }}';
        var address  = '{{ addslashes($order->shipping_address ?? "-") }}';
        var agent    = '{{ addslashes($order->agent->name ?? "-") }}';
        var tracking = '{{ addslashes($order->tracking_number ?? "BELUM ADA RESI") }}';

        var products = [];
        @foreach($order->items as $item)
            @php
                $product = $item->product;
                $quantity = $item->quantity ?? 1;
                $sku = $product->sku ?? '-';
                $variantParts = [];
                if (!empty($product->size ?? null))  { $variantParts[] = 'Size: '  . $product->size; }
                if (!empty($product->color ?? null)) { $variantParts[] = 'Color: ' . $product->color; }
                $variant = implode(' · ', $variantParts);
            @endphp
            products.push({
                name: '{{ addslashes($product->name ?? "Produk") }}',
                sku: '{{ addslashes($sku) }}',
                variant: '{{ addslashes($variant) }}',
                qty: {{ $quantity }}
            });
        @endforeach

        var productRows = '';
        if (products.length > 0) {
            for (var i = 0; i < products.length; i++) {
                var p = products[i];
                var variantHtml = p.variant
                    ? '<div style="font-size:10px;color:#888;margin-top:2px;">' + p.variant + '</div>'
                    : '';
                productRows += '<tr>'
                    + '<td style="text-align:center;font-weight:700;color:#b00000;width:30px;">' + (i + 1) + '</td>'
                    + '<td><div style="font-weight:600;">' + p.name + '</div>' + variantHtml + '</td>'
                    + '<td style="font-family:monospace;font-size:11px;color:#555;">' + p.sku + '</td>'
                    + '<td style="text-align:center;font-weight:700;">' + p.qty + '</td>'
                    + '</tr>';
            }
        } else {
            productRows = '<tr><td colspan="4" style="text-align:center;padding:15px;color:#999;">Tidak ada produk</td></tr>';
        }

        var labelStyle = ''
            + '* { box-sizing:border-box; }'
            + 'body { margin:0; padding:25px; font-family:Arial, sans-serif; color:#111; }'
            + '.label { width:100%; max-width:650px; margin:auto; border:2px solid #111; padding:22px; }'
            + '.brand { display:flex; align-items:center; margin-bottom:20px; }'
            + '.brand img { width:90px; height:90px; object-fit:contain; display:block; }'
            + '.shipping-title { border-top:1px solid #111; border-bottom:1px solid #111; padding:12px 0; font-size:17px; font-weight:800; margin-bottom:18px; letter-spacing:1px; }'
            + '.meta-grid { display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:18px; padding-bottom:15px; border-bottom:1px dashed #ccc; }'
            + '.section { margin-bottom:16px; }'
            + '.label-title { color:#888; font-size:9px; text-transform:uppercase; margin-bottom:5px; letter-spacing:.5px; }'
            + '.value { font-size:13px; font-weight:600; line-height:1.6; }'
            + '.address { border:1px solid #ddd; padding:12px; font-size:13px; line-height:1.7; background:#fafafa; }'
            + '.items-title { margin-top:22px; margin-bottom:10px; font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:.5px; color:#111; border-bottom:2px solid #111; padding-bottom:6px; }'
            + '.items-table { width:100%; border-collapse:collapse; }'
            + '.items-table th { background:#f5f5f5; font-size:9px; text-transform:uppercase; letter-spacing:.3px; color:#666; padding:8px 8px; text-align:left; border-bottom:1px solid #ddd; }'
            + '.items-table td { font-size:11px; padding:10px 8px; border-bottom:1px solid #eee; vertical-align:top; }'
            + '.items-table tr:last-child td { border-bottom:0; }'
            + '.tracking { border:2px dashed #111; padding:15px; text-align:center; margin-top:20px; }'
            + '.tracking-label { font-size:9px; color:#888; text-transform:uppercase; letter-spacing:.5px; }'
            + '.tracking-number { margin-top:5px; font-size:20px; font-weight:800; letter-spacing:1px; }'
            + '.footer { margin-top:20px; text-align:center; color:#888; font-size:9px; letter-spacing:.3px; }'
            + '.note { margin-top:15px; font-size:9px; color:#888; text-align:center; font-style:italic; }'
            + '@media print { body { padding:0; } .label { border:2px solid #111; } }';

        var html = '<!DOCTYPE html><html><head><title>Shipping Label ' + orderId + '</title>';
        html += '<style>' + labelStyle + '</style></head><body>';
        html += '<div class="label">'
            + '<div class="brand"><img src="{{ asset("images/logo-ibex.png") }}" alt="IBEX Rainwear"></div>'
            + '<div class="shipping-title">SHIPPING LABEL</div>'
            + '<div class="meta-grid">'
            + '<div><div class="label-title">Order ID</div><div class="value">' + orderId + '</div></div>'
            + '<div><div class="label-title">Kurir / Agent</div><div class="value">' + agent + '</div></div>'
            + '</div>'
            + '<div class="section"><div class="label-title">Penerima</div><div class="value">' + customer + '<br>' + phone + '</div></div>'
            + '<div class="section"><div class="label-title">Alamat Pengiriman</div><div class="address">' + address + '</div></div>'
            + '<div class="items-title">Rincian Barang</div>'
            + '<table class="items-table">'
            + '<thead><tr>'
            + '<th style="text-align:center;width:30px;">#</th>'
            + '<th>Nama Produk</th>'
            + '<th style="width:110px;">SKU</th>'
            + '<th style="text-align:center;width:50px;">Qty</th>'
            + '</tr></thead>'
            + '<tbody>' + productRows + '</tbody>'
            + '</table>'
            + '<div class="tracking">'
            + '<div class="tracking-label">Tracking Number</div>'
            + '<div class="tracking-number">' + tracking + '</div>'
            + '</div>'
            + '<div class="note">Mohon periksa kesesuaian barang sebelum diterima.</div>'
            + '<div class="footer">IBEX Rainwear · Shipping Label</div>'
            + '</div>';
        html += '<scr' + 'ipt>window.onload = function(){ window.print(); };<\/scr' + 'ipt>';
        html += '</body></html>';

        var labelWindow = window.open('', '_blank', 'width=700,height=600');
        if (labelWindow) {
            labelWindow.document.write(html);
            labelWindow.document.close();
        } else {
            alert('Mohon izinkan popup untuk mencetak shipping label.');
        }
    }
</script>

@endsection