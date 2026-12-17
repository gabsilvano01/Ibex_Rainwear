@extends('admin.layouts.app')

@section('title', 'Detail Customer - ' . $customer->name)

@section('content')

<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">

<style>
/* =========================================================
   IBEX RAINWEAR — CUSTOMER DETAIL
   Clean / Minimal / Professional
========================================================= */

.customer-detail-page {
    --ibex-red: #b40000;
    --ibex-red-dark: #8f0000;
    --black: #111111;
    --text: #202020;
    --muted: #8a8a8a;
    --border: #ededed;
    --soft: #f7f7f7;
    --green: #198754;
    --green-bg: #eaf8f0;
    --yellow: #a56d00;
    --yellow-bg: #fff7df;
    --danger: #c62828;
    --danger-bg: #fff0f0;

    color: var(--text);
    padding: 6px 2px 40px;
}

/* PAGE HEADER */
.detail-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 24px;
}

.detail-heading {
    display: flex;
    align-items: center;
    gap: 14px;
}

.back-btn {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e6e6e6;
    background: #fff;
    color: #222;
    border-radius: 11px;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0,0,0,.03);
    transition: all .2s ease;
}

.back-btn:hover {
    background: var(--black);
    border-color: var(--black);
    color: #fff;
    transform: translateX(-2px);
}

.detail-title {
    margin: 0;
    font-size: 25px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -.6px;
    color: var(--black);
}

.detail-subtitle {
    margin: 6px 0 0;
    color: #999;
    font-size: 12px;
    line-height: 1.5;
}

.edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 40px;
    padding: 0 16px;
    border: 1px solid #dedede;
    border-radius: 10px;
    background: #fff;
    color: #222;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,.025);
    transition: all .2s ease;
}

.edit-btn:hover {
    color: var(--ibex-red);
    border-color: rgba(180,0,0,.25);
    background: #fffafa;
}

/* PROFILE HERO */
.profile-card {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at 92% 15%, rgba(180,0,0,.18), transparent 28%),
        linear-gradient(135deg, #0d0d0d 0%, #151515 55%, #0d0d0d 100%);
    color: #fff;
    border-radius: 18px;
    padding: 28px 30px;
    margin-bottom: 18px;
    box-shadow: 0 12px 35px rgba(0,0,0,.08);
}

.profile-card::before {
    content: "";
    position: absolute;
    width: 360px;
    height: 360px;
    right: -170px;
    bottom: -250px;
    border: 1px solid rgba(255,255,255,.06);
    border-radius: 50%;
}

.profile-card::after {
    content: "";
    position: absolute;
    width: 210px;
    height: 210px;
    right: -80px;
    top: -105px;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 50%;
}

.profile-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

.profile-left {
    display: flex;
    align-items: center;
    gap: 17px;
    min-width: 0;
}

.profile-avatar {
    width: 78px;
    height: 78px;
    flex: 0 0 78px;
    border-radius: 18px;
    background: #fff;
    color: var(--black);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: 800;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,.18);
    border: 3px solid rgba(255,255,255,.12);
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-name {
    font-size: 23px;
    line-height: 1.2;
    font-weight: 800;
    letter-spacing: -.4px;
    margin-bottom: 5px;
    color: #fff;
}

.profile-email {
    color: #a8a8a8;
    font-size: 12px;
    margin-bottom: 12px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 450px;
}

.profile-badges {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}

.profile-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 27px;
    padding: 0 10px;
    border-radius: 30px;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .05em;
}

.badge-member {
    background: rgba(255,255,255,.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,.08);
}

.badge-premium {
    background: var(--ibex-red);
    color: #fff;
    box-shadow: 0 4px 12px rgba(180,0,0,.25);
}

.badge-agent {
    background: #fff;
    color: #111;
}

.badge-active {
    background: rgba(25,135,84,.16);
    color: #6ee7a6;
    border: 1px solid rgba(25,135,84,.2);
}

.profile-right {
    text-align: right;
    min-width: 160px;
}

.profile-right-label {
    color: #888;
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: .12em;
    margin-bottom: 5px;
}

.profile-right-value {
    color: #fff;
    font-size: 16px;
    font-weight: 700;
}

/* SUMMARY */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 18px;
}

.summary-box {
    position: relative;
    min-height: 92px;
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 15px;
    padding: 17px 18px;
    box-shadow: 0 3px 12px rgba(0,0,0,.025);
    transition: all .2s ease;
    overflow: hidden;
}

.summary-box:hover {
    border-color: #d9d9d9;
    transform: translateY(-2px);
    box-shadow: 0 9px 24px rgba(0,0,0,.055);
}

.summary-box::after {
    content: "";
    position: absolute;
    right: -18px;
    bottom: -22px;
    width: 76px;
    height: 76px;
    border: 1px solid #eeeeee;
    border-radius: 50%;
}

.summary-box.accent::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    width: 3px;
    height: 100%;
    background: var(--ibex-red);
}

.summary-label {
    color: #999;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: 9px;
}

.summary-value {
    font-size: 20px;
    line-height: 1.1;
    font-weight: 800;
    letter-spacing: -.4px;
    color: var(--black);
}

.summary-value.red {
    color: var(--ibex-red);
}

.summary-meta {
    margin-top: 7px;
    color: #aaa;
    font-size: 9px;
    line-height: 1.3;
}

.summary-icon {
    position: absolute;
    right: 17px;
    top: 17px;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #f5f5f5;
    color: #222;
    z-index: 2;
}

.summary-icon.red {
    background: #fff2f2;
    color: var(--ibex-red);
}

.summary-icon .fi {
    font-size: 13px;
}

/* MAIN GRID */
.detail-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 350px;
    gap: 18px;
    align-items: start;
}

/* GENERAL CARD */
.detail-card,
.membership-card {
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,.025);
    transition: box-shadow .2s ease, transform .2s ease;
}

.detail-card:hover,
.membership-card:hover {
    box-shadow: 0 8px 24px rgba(0,0,0,.04);
}

.detail-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid #f1f1f1;
    background: #fff;
}

.detail-card-title {
    margin: 0;
    color: var(--black);
    font-size: 14px;
    font-weight: 800;
    letter-spacing: -.1px;
}

.detail-card-subtitle {
    margin: 4px 0 0;
    color: #a0a0a0;
    font-size: 10px;
    line-height: 1.45;
}

.detail-card-body {
    padding: 20px;
}

/* CUSTOMER INFORMATION */
.info-row {
    display: flex;
    align-items: flex-start;
    gap: 25px;
    padding: 14px 0;
    border-bottom: 1px solid #f3f3f3;
}

.info-row:first-child {
    padding-top: 0;
}

.info-row:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.info-label {
    width: 130px;
    flex-shrink: 0;
    color: #999;
    font-size: 10px;
    font-weight: 600;
}

.info-value {
    flex: 1;
    color: #252525;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.6;
    word-break: break-word;
}

/* MEMBERSHIP */
.membership-card {
    box-shadow: 0 8px 25px rgba(0,0,0,.035);
}

.membership-head {
    position: relative;
    background: linear-gradient(135deg, #111 0%, #181818 100%);
    color: #fff;
    padding: 17px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.membership-head-title {
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .01em;
}

.membership-head-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    background: var(--ibex-red);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 5px 15px rgba(180,0,0,.22);
}

.membership-head-icon i {
    font-size: 14px;
}

.membership-body {
    padding: 19px;
}

.membership-type {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-bottom: 17px;
    margin-bottom: 3px;
    border-bottom: 1px solid #f0f0f0;
}

.membership-type-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #f7f7f7;
    color: var(--black);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.membership-type-name {
    font-size: 16px;
    font-weight: 800;
    color: var(--black);
}

.membership-type-desc {
    color: #999;
    font-size: 9px;
    margin-top: 3px;
}

.membership-status-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    min-height: 40px;
    padding: 9px 0;
    border-bottom: 1px solid #f3f3f3;
    font-size: 10px;
}

.membership-status-row:last-child {
    border-bottom: none;
}

.membership-label {
    color: #999;
    font-weight: 500;
}

.membership-value {
    color: #222;
    font-weight: 700;
    text-align: right;
    max-width: 65%;
    word-break: break-word;
}

.price-value {
    color: var(--ibex-red);
    font-size: 13px;
    font-weight: 800;
}

.status-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 23px;
    padding: 0 9px;
    border-radius: 30px;
    font-size: 8px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.status-active,
.status-paid {
    background: var(--green-bg);
    color: var(--green);
}

.status-pending,
.status-unpaid {
    background: var(--yellow-bg);
    color: var(--yellow);
}

.status-expired {
    background: var(--danger-bg);
    color: var(--danger);
}

.lifetime {
    color: var(--black);
    font-weight: 800;
}

/* MEMBERSHIP EXTRA */
.membership-notice {
    margin-top: 14px;
    padding: 11px 12px;
    border-radius: 10px;
    font-size: 10px;
    line-height: 1.5;
}

.membership-notice.success {
    background: var(--green-bg);
    color: var(--green);
}

.membership-notice.danger {
    background: var(--danger-bg);
    color: var(--danger);
}

.membership-notice.neutral {
    background: #f6f6f6;
    color: #333;
}

.midtrans-info {
    margin-top: 15px;
    padding-top: 14px;
    border-top: 1px solid #eee;
}

.midtrans-label {
    color: #999;
    font-size: 8px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    margin-bottom: 5px;
}

.midtrans-value {
    color: #555;
    font-size: 9px;
    line-height: 1.5;
    word-break: break-all;
}

/* ORDER HISTORY */
.orders-table-wrapper {
    overflow-x: auto;
}

.orders-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.orders-table th {
    background: #fafafa;
    color: #999;
    padding: 11px 14px;
    font-size: 8px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .08em;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.orders-table td {
    padding: 13px 14px;
    border-bottom: 1px solid #f2f2f2;
    font-size: 10px;
    color: #555;
    vertical-align: middle;
}

.orders-table tbody tr {
    transition: background .15s ease;
}

.orders-table tbody tr:hover {
    background: #fcfcfc;
}

.orders-table tr:last-child td {
    border-bottom: none;
}

.order-number {
    color: var(--black);
    font-weight: 800;
    font-size: 10px;
}

.order-price {
    color: var(--ibex-red);
    font-weight: 800;
    white-space: nowrap;
}

.order-status {
    display: inline-flex;
    align-items: center;
    min-height: 23px;
    padding: 0 9px;
    border-radius: 30px;
    background: #f4f4f4;
    color: #555;
    font-size: 8px;
    font-weight: 800;
    text-transform: uppercase;
}

/* EMPTY STATE */
.empty-box {
    text-align: center;
    padding: 34px 15px;
    color: #999;
    font-size: 10px;
}

.empty-box i {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin: 0 auto 10px;
    border-radius: 12px;
    background: #f7f7f7;
    font-size: 18px;
    color: #bdbdbd;
}

/* ACCOUNT STATUS */
.account-status-card {
    margin-top: 18px;
}

.account-status-card .detail-card-body {
    padding-top: 9px;
    padding-bottom: 9px;
}

/* FLATICON / UICONS — MONOCHROME */
.customer-detail-page .fi {
    color: currentColor;
    line-height: 1;
}

.back-btn .fi,
.edit-btn .fi {
    font-size: 13px;
}

.profile-badge .fi {
    font-size: 9px;
}

.membership-head-icon .fi {
    color: #fff;
}

.membership-type-icon .fi {
    color: #111;
}

.empty-box .fi {
    color: #bdbdbd;
}

/* RESPONSIVE */
@media (max-width: 1100px) {
    .detail-grid {
        grid-template-columns: minmax(0, 1fr) 310px;
    }

    .profile-card {
        padding: 25px;
    }

    .profile-email {
        max-width: 330px;
    }
}

@media (max-width: 900px) {
    .detail-grid {
        grid-template-columns: 1fr;
    }

    .summary-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .profile-right {
        min-width: 140px;
    }
}

@media (max-width: 700px) {
    .customer-detail-page {
        padding: 3px 0 30px;
    }

    .detail-top {
        align-items: flex-start;
    }

    .detail-title {
        font-size: 20px;
    }

    .detail-subtitle {
        font-size: 10px;
    }

    .edit-btn {
        padding: 0 12px;
        min-height: 38px;
    }

    .edit-btn-text {
        display: none;
    }

    .profile-card {
        padding: 22px 20px;
        border-radius: 15px;
    }

    .profile-content {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .profile-left {
        width: 100%;
    }

    .profile-avatar {
        width: 68px;
        height: 68px;
        flex-basis: 68px;
        border-radius: 16px;
        font-size: 21px;
    }

    .profile-name {
        font-size: 19px;
    }

    .profile-email {
        max-width: 240px;
    }

    .profile-right {
        text-align: left;
        min-width: 0;
        padding-left: 85px;
        margin-top: -5px;
    }

    .summary-grid {
        grid-template-columns: 1fr;
        gap: 9px;
    }

    .summary-box {
        min-height: 84px;
    }

    .summary-box {
        padding: 15px 16px;
    }

    .detail-card-header {
        padding: 16px;
    }

    .detail-card-body {
        padding: 16px;
    }

    .info-row {
        flex-direction: column;
        gap: 5px;
        padding: 12px 0;
    }

    .info-label {
        width: 100%;
    }

    .info-value {
        width: 100%;
    }

    .membership-body {
        padding: 17px;
    }

    .orders-table {
        min-width: 650px;
    }
}

@media (max-width: 430px) {
    .detail-top {
        gap: 10px;
    }

    .detail-heading {
        gap: 10px;
    }

    .back-btn {
        width: 38px;
        height: 38px;
    }

    .detail-title {
        font-size: 18px;
    }

    .detail-subtitle {
        display: none;
    }

    .profile-left {
        align-items: flex-start;
    }

    .profile-email {
        max-width: 190px;
    }

    .profile-right {
        padding-left: 0;
    }

    .membership-status-row {
        align-items: flex-start;
    }

    .membership-value {
        max-width: 55%;
    }
}
</style>


<div class="customer-detail-page">

    @php

        /*
        |--------------------------------------------------------------------------
        | MEMBER
        |--------------------------------------------------------------------------
        */

        $member = $customer->member;

        /*
        |--------------------------------------------------------------------------
        | ACTIVE MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        $membership = $customer->activeMembership;

        
    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP TYPE
    |--------------------------------------------------------------------------
    */

    $membershipType = 'member';

    if ($membership) {
        $rawPlan = strtolower(trim((string) $membership->plan));

        if (str_contains($rawPlan, 'premium')) {
            $membershipType = 'premium';
        } elseif (str_contains($rawPlan, 'agent')) {
            $membershipType = 'agent';
        } else {
            $membershipType = $rawPlan ?: 'member';
        }
    } elseif ($member) {
        $rawMemberType = strtolower(trim(
            (string) ($member->membership_type ?? 'member')
        ));

        if (str_contains($rawMemberType, 'premium')) {
            $membershipType = 'premium';
        } elseif (str_contains($rawMemberType, 'agent')) {
            $membershipType = 'agent';
        } else {
            $membershipType = 'member';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | LEGACY AGENT
    |--------------------------------------------------------------------------
    */

    if ($customer->role === 'agent') {
        $membershipType = 'agent';
    }

    /*
    |--------------------------------------------------------------------------
    | TYPE LABEL
    |--------------------------------------------------------------------------
    */

    $typeLabel = match ($membershipType) {
        'premium' => 'Premium',
        'agent' => 'Agen',
        default => 'Member',
    };

    /*
    |--------------------------------------------------------------------------
    | TYPE ICON
    |--------------------------------------------------------------------------
    */

    $typeIcon = match ($membershipType) {
        'premium' => 'bi-star-fill',
        'agent' => 'bi-award-fill',
        default => 'bi-person-fill',
    };


        /*
        |--------------------------------------------------------------------------
        | JOINED DATE
        |--------------------------------------------------------------------------
        */

        $joinedDate =
            $member?->joined_date
            ?? $customer->created_at;

        /*
        |--------------------------------------------------------------------------
        | PHONE
        |--------------------------------------------------------------------------
        */

        $phone =
            $member?->phone
            ?: $customer->phone;

        /*
        |--------------------------------------------------------------------------
        | INITIAL
        |--------------------------------------------------------------------------
        */

        $name = $customer->name ?? 'Customer';

        $parts = preg_split(
            '/\s+/',
            trim($name)
        );

        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(
                mb_substr($part, 0, 1)
            );
        }

    @endphp


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="detail-top">

        <div class="detail-heading">

            <a
                href="{{ route('admin.customers.index') }}"
                class="back-btn"
            >
                <i class="fi fi-rr-arrow-left"></i>
            </a>

            <div>

                <h1 class="detail-title">
                    Customer Detail
                </h1>

                <p class="detail-subtitle">
                    Informasi lengkap customer IBEX Rainwear.
                </p>

            </div>

        </div>


        @if(Route::has('admin.customers.edit'))

            <a
                href="{{ route('admin.customers.edit', $customer->id) }}"
                class="edit-btn"
            >
                <i class="fi fi-rr-pencil"></i>
                <span class="edit-btn-text">Edit Customer</span>
            </a>

        @endif

    </div>


    {{-- =====================================================
         PROFILE
    ====================================================== --}}

    <div class="profile-card">

        <div class="profile-content">

            <div class="profile-left">

                <div class="profile-avatar">

                    @if(!empty($customer->photo))

                        <img
                            src="{{ asset('storage/' . $customer->photo) }}"
                            alt="{{ $name }}"
                        >

                    @else

                        {{ $initials ?: 'C' }}

                    @endif

                </div>


                <div>

                    <div class="profile-name">
                        {{ $name }}
                    </div>

                    <div class="profile-email">
                        {{ $customer->email ?? '-' }}
                    </div>


                    <div class="profile-badges">

                        <span class="profile-badge
                            {{ $membershipType === 'premium'
                                ? 'badge-premium'
                                : ($membershipType === 'agent'
                                    ? 'badge-agent'
                                    : 'badge-member') }}">

                            <i class="bi {{ $typeIcon }}"></i>

                            {{ strtoupper($typeLabel) }}

                        </span>


                        <span class="profile-badge badge-active">

                            <i class="fi fi-rr-circle"
                               style="font-size:6px;"></i>

                            {{ $member?->status === 'suspend'
                                ? 'SUSPEND'
                                : 'ACTIVE' }}

                        </span>

                    </div>

                </div>

            </div>


            <div class="profile-right">

                <div class="profile-right-label">
                    Bergabung
                </div>

                <div class="profile-right-value">

                    @if($joinedDate)

                        {{ \Carbon\Carbon::parse($joinedDate)->format('d M Y') }}

                    @else

                        -

                    @endif

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         SUMMARY
    ====================================================== --}}

    @php
        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        | Hitung total pesanan dan total nilai seluruh pesanan customer.
        */
        $totalOrders = $customer->orders?->count() ?? 0;

        $totalSpent = $customer->orders
            ? $customer->orders->sum(function ($order) {
                return (float) ($order->total_amount ?? 0);
            })
            : 0;

        $summaryMembership = $membership
            ? $typeLabel
            : 'Basic Member';
    @endphp

    <div class="summary-grid">

        {{-- TOTAL PESANAN --}}
        <div class="summary-box">

            <div class="summary-icon">
                <i class="fi fi-rr-shopping-bag"></i>
            </div>

            <div class="summary-label">
                Total Pesanan
            </div>

            <div class="summary-value">
                {{ $totalOrders }}
            </div>

            <div class="summary-meta">
                Pesanan yang tercatat
            </div>

        </div>


        {{-- TOTAL BELANJA --}}
        <div class="summary-box accent">

            <div class="summary-icon red">
                <i class="fi fi-rr-wallet"></i>
            </div>

            <div class="summary-label">
                Total Belanja
            </div>

            <div class="summary-value red">
                Rp {{ number_format($totalSpent, 0, ',', '.') }}
            </div>

            <div class="summary-meta">
                Akumulasi nilai pesanan
            </div>

        </div>


        {{-- MEMBERSHIP --}}
        <div class="summary-box">

            <div class="summary-icon">
                <i class="fi fi-rr-badge"></i>
            </div>

            <div class="summary-label">
                Membership
            </div>

            <div class="summary-value">
                {{ $summaryMembership }}
            </div>

            <div class="summary-meta">
                Status membership customer
            </div>

        </div>

    </div>


    {{-- =====================================================
         MAIN GRID
    ====================================================== --}}

    <div class="detail-grid">


        {{-- =================================================
             LEFT
        ================================================== --}}

        <div>


            {{-- CUSTOMER INFORMATION --}}
            <div class="detail-card">

                <div class="detail-card-header">

                    <h3 class="detail-card-title">
                        Informasi Customer
                    </h3>

                    <p class="detail-card-subtitle">
                        Data akun dan informasi kontak.
                    </p>

                </div>


                <div class="detail-card-body">

                    <div class="info-row">

                        <span class="info-label">
                            Nama Lengkap
                        </span>

                        <span class="info-value">
                            {{ $customer->name ?? '-' }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Email
                        </span>

                        <span class="info-value">
                            {{ $customer->email ?? '-' }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            No. HP
                        </span>

                        <span class="info-value">
                            {{ $phone ?: '-' }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Alamat
                        </span>

                        <span class="info-value">

                            @if($member?->address)

                                {{ $member->address }}

                                @if($member->city)
                                    , {{ $member->city }}
                                @endif

                                @if($member->province)
                                    , {{ $member->province }}
                                @endif

                                @if($member->postal_code)
                                    {{ $member->postal_code }}
                                @endif

                            @else

                                -

                            @endif

                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Role
                        </span>

                        <span class="info-value">
                            {{ ucfirst($customer->role ?? 'customer') }}
                        </span>

                    </div>


                    <div class="info-row">

                        <span class="info-label">
                            Terdaftar
                        </span>

                        <span class="info-value">

                            @if($customer->created_at)

                                {{ $customer->created_at->format('d M Y H:i') }}

                            @else

                                -

                            @endif

                        </span>

                    </div>

                </div>

            </div>


            {{-- ORDER HISTORY --}}
            <div class="detail-card account-status-card">

                <div class="detail-card-header">

                    <h3 class="detail-card-title">
                        Riwayat Pesanan
                    </h3>

                    <p class="detail-card-subtitle">
                        Pesanan yang pernah dilakukan customer.
                    </p>

                </div>


                @if($customer->orders && $customer->orders->count())

                    <div class="orders-table-wrapper">

                        <table class="orders-table">

                            <thead>

                                <tr>

                                    <th>
                                        Order
                                    </th>

                                    <th>
                                        Tanggal
                                    </th>

                                    <th>
                                        Total
                                    </th>

                                    <th>
                                        Pembayaran
                                    </th>

                                    <th>
                                        Status
                                    </th>

                                </tr>

                            </thead>


                            <tbody>

                                @foreach($customer->orders as $order)

                                    <tr>

                                        <td>
                                            <span class="order-number">
                                                {{ $order->order_number ?? '#' . $order->id }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $order->created_at
                                                ? $order->created_at->format('d M Y')
                                                : '-' }}
                                        </td>

                                        <td>

                                            <span class="order-price">
                                                Rp {{ number_format(
                                                    $order->total_amount ?? 0,
                                                    0,
                                                    ',',
                                                    '.'
                                                ) }}
                                            </span>

                                        </td>

                                        <td>
                                            {{ strtoupper(
                                                $order->payment_method ?? '-'
                                            ) }}
                                        </td>

                                        <td>

                                            <span class="order-status">
                                                {{ ucfirst(
                                                    $order->status ?? '-'
                                                ) }}
                                            </span>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty-box">

                        <i class="fi fi-rr-shopping-bag"></i>

                        Belum ada pesanan.

                    </div>

                @endif

            </div>


        </div>


        {{-- =================================================
             RIGHT
        ================================================== --}}

        <div>


            {{-- MEMBERSHIP --}}
            <div class="membership-card">

                <div class="membership-head">

                    <div class="membership-head-title">
                        Membership
                    </div>

                    <div class="membership-head-icon">

                        <i class="bi {{ $typeIcon }}"></i>

                    </div>

                </div>


                <div class="membership-body">

                    <div class="membership-type">

                        <div class="membership-type-icon">

                            <i class="bi {{ $typeIcon }}"></i>

                        </div>


                        <div>

                            <div class="membership-type-name">
                                {{ $typeLabel }}
                            </div>

                            <div class="membership-type-desc">

                                @if($membershipType === 'premium')

                                    Premium · 8 Bulan

                                @elseif($membershipType === 'agent')

                                    Agen · Lifetime

                                @else

                                    Member · Basic

                                @endif

                            </div>

                        </div>

                    </div>

                    @if($membership)

                        {{-- PAYMENT --}}
                        <div class="membership-status-row">

                            <span class="membership-label">
                                Pembayaran
                            </span>

                            <span class="membership-value">

                                @if($membership->payment_status === 'paid')

                                    <span class="status-pill status-paid">
                                        Lunas
                                    </span>

                                @else

                                    <span class="status-pill status-unpaid">
                                        {{ ucfirst(
                                            $membership->payment_status
                                        ) }}
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- PRICE --}}
                        <div class="membership-status-row">

                            <span class="membership-label">
                                Harga
                            </span>

                            <span class="membership-value price-value">

                                Rp {{ number_format(
                                    $membership->price ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </span>

                        </div>


                        {{-- START --}}
                        <div class="membership-status-row">

                            <span class="membership-label">
                                Mulai
                            </span>

                            <span class="membership-value">

                                {{ $membership->started_at
                                    ? $membership->started_at->format('d M Y')
                                    : '-' }}

                            </span>

                        </div>


                        {{-- EXPIRED --}}
                        <div class="membership-status-row">

                            <span class="membership-label">
                                Berlaku Sampai
                            </span>

                            <span class="membership-value">

                                @if($membership->expired_at)

                                    {{ $membership->expired_at->format('d M Y') }}

                                @else

                                    <span class="lifetime">
                                        LIFETIME
                                    </span>

                                @endif

                            </span>

                        </div>


                        {{-- REMAINING --}}
                        @if($membership->expired_at)

                            @php
                                $daysLeft = now()->diffInDays(
                                    $membership->expired_at,
                                    false
                                );
                            @endphp

                            <div class="membership-notice {{ $daysLeft > 0 ? 'success' : 'danger' }}">

                                @if($daysLeft > 0)

                                    <i class="fi fi-rr-check-circle me-1"></i>

                                    <strong>
                                        {{ $daysLeft }} hari
                                    </strong>
                                    tersisa

                                @else

                                    <i class="fi fi-rr-exclamation me-1"></i>

                                    Membership sudah expired.

                                @endif

                            </div>

                        @else

                            <div class="membership-notice neutral">

                                <i class="fi fi-rr-infinity me-1"></i>

                                Membership berlaku
                                <strong>lifetime</strong>.

                            </div>

                        @endif


                        {{-- MIDTRANS --}}
                        @if($membership->midtrans_order_id)

                            <div class="midtrans-info">

                                <div class="midtrans-label">
                                    Midtrans Order ID
                                </div>

                                <div class="midtrans-value">
                                    {{ $membership->midtrans_order_id }}
                                </div>

                            </div>

                        @endif

                    @else

                        {{-- BASIC MEMBER --}}
                        <div class="empty-box">

                            <i class="fi fi-rr-user-check"></i>

                            Customer ini adalah
                            <strong>Member Basic</strong>.

                            <br>

                            Belum mempunyai membership
                            Premium atau Agen.

                        </div>

                    @endif

                </div>

            </div>


            {{-- ACCOUNT STATUS --}}
            <div class="detail-card account-status-card">

                <div class="detail-card-header">

                    <h3 class="detail-card-title">
                        Status Akun
                    </h3>

                </div>


                <div class="detail-card-body">

                    <div class="membership-status-row">

                        <span class="membership-label">
                            Verifikasi
                        </span>

                        <span class="membership-value">

                        </span>

                    </div>


                    <div class="membership-status-row">

                        <span class="membership-label">
                            Free Shipping
                        </span>

                        <span class="membership-value">

                            {{ $customer->hasFreeShipping()
                                ? 'Ya'
                                : 'Tidak' }}

                        </span>

                    </div>


                    <div class="membership-status-row">

                        <span class="membership-label">
                            Diskon Agen
                        </span>

                        <span class="membership-value">

                            {{ $customer->hasAgenDiscount()
                                ? 'Ya'
                                : 'Tidak' }}

                        </span>

                    </div>

                </div>

            </div>


        </div>

    </div>

</div>

@endsection