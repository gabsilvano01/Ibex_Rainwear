@extends('admin.layouts.app')

@section('title', 'Customers')

@section('content')

<style>
    /* =========================================================
       CUSTOMER MANAGEMENT
    ========================================================= */

    .customers-page {
        color: #111;
        padding-bottom: 30px;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .customers-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .customers-title {
        margin: 0 0 5px;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .customers-subtitle {
        margin: 0;
        color: #888;
        font-size: 14px;
    }

    .add-customer-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #b00000;
        color: #fff;
        border: 1px solid #b00000;
        border-radius: 8px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .add-customer-btn:hover {
        background: #8f0000;
        border-color: #8f0000;
        color: #fff;
        transform: translateY(-1px);
    }

    /* =========================================================
       STATISTICS
    ========================================================= */

    .customer-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .customer-stat {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 20px;
        min-height: 125px;
    }

    .customer-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 13px;
    }

    .customer-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        color: #222;
        font-size: 20px;
    }

    .customer-stat-icon.red {
        background: #fff0f0;
        color: #b00000;
    }

    .customer-stat-icon.gold {
        background: #fff8e6;
        color: #a66a00;
    }

    .customer-stat-label {
        color: #888;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .customer-stat-number {
        color: #111;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.1;
    }

    /* =========================================================
       MAIN CARD
    ========================================================= */

    .customers-card {
        background: #fff;
        border: 1px solid #e7e7e7;
        border-radius: 14px;
        overflow: hidden;
    }

    /* =========================================================
       CARD HEADER
    ========================================================= */

    .customers-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .customers-header-title {
        margin: 0 0 3px;
        font-size: 18px;
        font-weight: 750;
    }

    .customers-header-subtitle {
        margin: 0;
        color: #999;
        font-size: 12px;
    }

    .customer-count {
        background: #111;
        color: #fff;
        border-radius: 7px;
        padding: 7px 11px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================================================
       FILTER
    ========================================================= */

    .customer-filters {
        padding: 16px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .customer-search {
        position: relative;
        flex: 1;
        min-width: 260px;
    }

    .customer-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        font-size: 15px;
    }

    .customer-search input {
        width: 100%;
        height: 40px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 0 13px 0 38px;
        font-size: 12px;
        outline: none;
        background: #fff;
    }

    .customer-search input:focus {
        border-color: #aaa;
        box-shadow: none;
    }

    .customer-filter-select {
        height: 40px;
        min-width: 145px;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 0 12px;
        background: #fff;
        color: #444;
        font-size: 12px;
        outline: none;
    }

    .customer-filter-btn {
        height: 40px;
        border: 1px solid #b00000;
        background: #b00000;
        color: #fff;
        border-radius: 8px;
        padding: 0 15px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .customer-filter-btn:hover {
        background: #8f0000;
    }

    /* =========================================================
       TABLE
    ========================================================= */

    .customers-table-wrapper {
        overflow-x: auto;
    }

    .customers-table {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .customers-table thead th {
        background: #f7f7f7;
        color: #777;
        border-bottom: 1px solid #e5e5e5;
        padding: 13px 16px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .05em;
        white-space: nowrap;
    }

    .customers-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        color: #444;
        vertical-align: middle;
    }

    .customers-table tbody tr:last-child td {
        border-bottom: none;
    }

    .customers-table tbody tr:hover {
        background: #fafafa;
    }

    /* =========================================================
       CUSTOMER
    ========================================================= */

    .customer-profile {
        display: flex;
        align-items: center;
        min-width: 190px;
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #ececec;
        color: #555;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 11px;
        flex-shrink: 0;
        font-size: 14px;
        font-weight: 800;
        overflow: hidden;
    }

    .customer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .customer-name {
        color: #111;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .customer-role {
        color: #999;
        font-size: 10px;
    }

    .customer-email {
        color: #555;
        font-size: 12px;
    }

    .customer-phone {
        color: #555;
        font-size: 12px;
        white-space: nowrap;
    }

    .customer-date {
        color: #555;
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================================================
       MEMBERSHIP BADGE
    ========================================================= */

    .membership-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .membership-member {
        background: #eeeeee;
        color: #333;
    }

    .membership-premium {
        background: #fff0f0;
        color: #b00000;
    }

    .membership-agent {
        background: #222;
        color: #fff;
    }

    /* =========================================================
       STATUS BADGE
    ========================================================= */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-active {
        background: #e7f8ed;
        color: #168343;
    }

    .status-pending {
        background: #fff5d9;
        color: #9a6900;
    }

    .status-expired {
        background: #ffe8e8;
        color: #c62828;
    }

    .status-cancelled {
        background: #eeeeee;
        color: #555;
    }

    .status-suspended {
        background: #eeeeee;
        color: #555;
    }

    /* =========================================================
       ACTION
    ========================================================= */

    .detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #ddd;
        background: #fff;
        color: #222;
        border-radius: 7px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .detail-btn:hover {
        background: #b00000;
        border-color: #b00000;
        color: #fff;
    }

    /* =========================================================
       EMPTY
    ========================================================= */

    .empty-customers {
        padding: 70px 20px !important;
        text-align: center;
    }

    .empty-customers i {
        color: #ccc;
        font-size: 40px;
    }

    .empty-customers h6 {
        color: #555;
        margin-top: 15px;
        margin-bottom: 5px;
    }

    .empty-customers small {
        color: #999;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .customers-pagination {
        padding: 15px 20px;
        border-top: 1px solid #eee;
    }

    .customers-pagination nav {
        display: flex;
        justify-content: center;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {
        .customer-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {

        .customers-top {
            flex-direction: column;
        }

        .add-customer-btn {
            width: 100%;
            justify-content: center;
        }

        .customer-stats {
            grid-template-columns: 1fr;
        }

        .customer-search {
            min-width: 100%;
        }

        .customer-filter-select {
            flex: 1;
            min-width: 0;
        }

        .customer-filter-btn {
            width: 100%;
        }
    }
</style>


<div class="customers-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="customers-top">

        <div>
            <h1 class="customers-title">
                Customer Management
            </h1>

            <p class="customers-subtitle">
                Kelola seluruh customer IBEX Rainwear.
            </p>
        </div>

        {{-- Kalau route create belum ada, bagian ini bisa
             sementara dihapus. --}}
        @if(Route::has('admin.customers.create'))
            <a
                href="{{ route('admin.customers.create') }}"
                class="add-customer-btn"
            >
                <i class="bi bi-plus-lg"></i>
                Tambah Customer
            </a>
        @endif

    </div>


    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    @php

        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        |
        | Menggunakan data customer yang tersedia.
        | Jika controller nanti mengirim $totalCustomers,
        | $totalMembers, $totalPremium, $totalAgents,
        | nilai tersebut otomatis dipakai.
        |
        */

        $totalCustomers = $totalCustomers ?? $customers->total();

        $totalMembers = $totalMembers
            ?? $customers->getCollection()->filter(function ($customer) {
                return ($customer->member?->membership_type ?? 'member') === 'member';
            })->count();

        $totalPremium = $totalPremium
            ?? $customers->getCollection()->filter(function ($customer) {
                return ($customer->member?->membership_type ?? null) === 'premium'
                    || $customer->activeMembership?->plan === 'premium';
            })->count();

        $totalAgents = $totalAgents
            ?? $customers->getCollection()->filter(function ($customer) {
                return ($customer->member?->membership_type ?? null) === 'agent'
                    || $customer->activeMembership?->plan === 'agent'
                    || $customer->role === 'agent';
            })->count();

    @endphp


    <div class="customer-stats">

        {{-- TOTAL --}}
        <div class="customer-stat">

            <div class="customer-stat-top">
                <div class="customer-stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>

            <div class="customer-stat-label">
                Total Customer
            </div>

            <div class="customer-stat-number">
                {{ number_format($totalCustomers) }}
            </div>

        </div>


        {{-- MEMBER --}}
        <div class="customer-stat">

            <div class="customer-stat-top">
                <div class="customer-stat-icon">
                    <i class="bi bi-person-fill"></i>
                </div>
            </div>

            <div class="customer-stat-label">
                Member
            </div>

            <div class="customer-stat-number">
                {{ number_format($totalMembers) }}
            </div>

        </div>


        {{-- PREMIUM --}}
        <div class="customer-stat">

            <div class="customer-stat-top">
                <div class="customer-stat-icon red">
                    <i class="bi bi-star-fill"></i>
                </div>
            </div>

            <div class="customer-stat-label">
                Premium
            </div>

            <div class="customer-stat-number">
                {{ number_format($totalPremium) }}
            </div>

        </div>


        {{-- AGEN --}}
        <div class="customer-stat">

            <div class="customer-stat-top">
                <div class="customer-stat-icon gold">
                    <i class="bi bi-award-fill"></i>
                </div>
            </div>

            <div class="customer-stat-label">
                Agen
            </div>

            <div class="customer-stat-number">
                {{ number_format($totalAgents) }}
            </div>

        </div>

    </div>


    {{-- =====================================================
         MAIN CARD
    ====================================================== --}}

    <div class="customers-card">

        {{-- HEADER --}}
        <div class="customers-header">

            <div class="d-flex justify-content-between align-items-center gap-3">

                <div>
                    <h4 class="customers-header-title">
                        Daftar Customer
                    </h4>

                    <p class="customers-header-subtitle">
                        Data customer dan status membership IBEX Rainwear.
                    </p>
                </div>

                <span class="customer-count">
                    <i class="bi bi-people me-1"></i>
                    {{ $customers->total() }} Customer
                </span>

            </div>

        </div>


        {{-- =================================================
             FILTER
        ================================================== --}}

        <form
            method="GET"
            action="{{ url()->current() }}"
            class="customer-filters"
        >

            {{-- SEARCH --}}
            <div class="customer-search">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau nomor HP..."
                >

            </div>


            {{-- MEMBERSHIP --}}
            <select
                name="membership"
                class="customer-filter-select"
            >
                <option value="">
                    Semua Type
                </option>

                <option
                    value="member"
                    {{ request('membership') === 'member' ? 'selected' : '' }}
                >
                    Member
                </option>

                <option
                    value="premium"
                    {{ request('membership') === 'premium' ? 'selected' : '' }}
                >
                    Premium
                </option>

                <option
                    value="agent"
                    {{ request('membership') === 'agent' ? 'selected' : '' }}
                >
                    Agen
                </option>
            </select>


            {{-- STATUS --}}
            <select
                name="status"
                class="customer-filter-select"
            >
                <option value="">
                    Semua Status
                </option>

                <option
                    value="active"
                    {{ request('status') === 'active' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="pending"
                    {{ request('status') === 'pending' ? 'selected' : '' }}
                >
                    Pending
                </option>

                <option
                    value="expired"
                    {{ request('status') === 'expired' ? 'selected' : '' }}
                >
                    Expired
                </option>
            </select>


            {{-- FILTER BUTTON --}}
            <button
                type="submit"
                class="customer-filter-btn"
            >
                <i class="bi bi-funnel me-1"></i>
                Filter
            </button>

        </form>


        {{-- =================================================
             TABLE
        ================================================== --}}

        <div class="customers-table-wrapper">

            <table class="table customers-table align-middle">

                <thead>

                    <tr>

                        <th width="55">
                            No
                        </th>

                        <th>
                            Customer
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Phone
                        </th>

                        <th>
                            Type
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Bergabung
                        </th>

                        <th width="100" class="text-center">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($customers as $customer)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | MEMBER DATA
                            |--------------------------------------------------------------------------
                            */

                            $member = $customer->member;

                            /*
                            |--------------------------------------------------------------------------
                            | ACTIVE MEMBERSHIP
                            |--------------------------------------------------------------------------
                            */

                            $activeMembership = $customer->activeMembership;

                            /*
                            |--------------------------------------------------------------------------
                            | DEFAULT TYPE
                            |--------------------------------------------------------------------------
                            */

                            $membershipType = 'member';

                            /*
                            |--------------------------------------------------------------------------
                            | DEFAULT STATUS
                            |--------------------------------------------------------------------------
                            */

                            $membershipStatus = 'active';

                            /*
                            |--------------------------------------------------------------------------
                            | Jika ada paid membership aktif
                            |--------------------------------------------------------------------------
                            */

                            if ($activeMembership) {

                                if ($activeMembership->plan === 'premium') {
                                    $membershipType = 'premium';
                                }

                                if ($activeMembership->plan === 'agent') {
                                    $membershipType = 'agent';
                                }

                                $membershipStatus = $activeMembership->status ?? 'active';

                            } elseif ($member) {

                                /*
                                |--------------------------------------------------------------------------
                                | Member biasa
                                |--------------------------------------------------------------------------
                                */

                                $membershipType =
                                    $member->membership_type ?? 'member';

                                /*
                                |--------------------------------------------------------------------------
                                | Status member menggunakan:
                                | aktif / nonaktif / suspend
                                |--------------------------------------------------------------------------
                                */

                                $membershipStatus =
                                    $member->status ?? 'aktif';
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | Role agent lama tetap didukung
                            |--------------------------------------------------------------------------
                            */

                            if ($customer->role === 'agent') {
                                $membershipType = 'agent';
                                $membershipStatus = 'active';
                            }

                            /*
                            |--------------------------------------------------------------------------
                            | TYPE CLASS + LABEL
                            |--------------------------------------------------------------------------
                            */

                            $typeClass = match ($membershipType) {
                                'premium' => 'membership-premium',
                                'agent' => 'membership-agent',
                                default => 'membership-member',
                            };

                            $typeLabel = match ($membershipType) {
                                'premium' => 'PREMIUM',
                                'agent' => 'AGEN',
                                default => 'MEMBER',
                            };

                            /*
                            |--------------------------------------------------------------------------
                            | STATUS CLASS
                            |--------------------------------------------------------------------------
                            */

                            $normalizedStatus = strtolower($membershipStatus);

                            $statusClass = match ($normalizedStatus) {
                                'active',
                                'aktif' => 'status-active',

                                'pending' => 'status-pending',

                                'expired' => 'status-expired',

                                'cancelled',
                                'nonaktif',
                                'suspend' => 'status-cancelled',

                                default => 'status-active',
                            };

                            $statusLabel = match ($normalizedStatus) {
                                'active',
                                'aktif' => 'Aktif',

                                'pending' => 'Pending',

                                'expired' => 'Expired',

                                'cancelled' => 'Cancelled',

                                'nonaktif' => 'Nonaktif',

                                'suspend' => 'Suspend',

                                default => ucfirst($normalizedStatus),
                            };

                            /*
                            |--------------------------------------------------------------------------
                            | PHONE
                            |--------------------------------------------------------------------------
                            */

                            $phone = $member?->phone;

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
                            | AVATAR INITIAL
                            |--------------------------------------------------------------------------
                            */

                            $name = $customer->name ?? 'Customer';

                            $nameParts = preg_split(
                                '/\s+/',
                                trim($name)
                            );

                            $initials = '';

                            foreach (array_slice($nameParts, 0, 2) as $part) {
                                $initials .= strtoupper(
                                    mb_substr($part, 0, 1)
                                );
                            }

                        @endphp


                        <tr>

                            {{-- NO --}}
                            <td>
                                {{ $loop->iteration + (($customers->currentPage() - 1) * $customers->perPage()) }}
                            </td>


                            {{-- CUSTOMER --}}
                            <td>

                                <div class="customer-profile">

                                    <div class="customer-avatar">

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

                                        <div class="customer-name">
                                            {{ $name }}
                                        </div>

                                        <div class="customer-role">
                                            Customer
                                        </div>

                                    </div>

                                </div>

                            </td>


                            {{-- EMAIL --}}
                            <td>

                                <span class="customer-email">
                                    {{ $customer->email ?? '-' }}
                                </span>

                            </td>


                            {{-- PHONE --}}
                            <td>

                                @if($phone)

                                    <span class="customer-phone">
                                        {{ $phone }}
                                    </span>

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- TYPE --}}
                            <td>

                                <span class="membership-badge {{ $typeClass }}">

                                    @if($membershipType === 'premium')

                                        <i class="bi bi-star-fill"></i>

                                    @elseif($membershipType === 'agent')

                                        <i class="bi bi-award-fill"></i>

                                    @else

                                        <i class="bi bi-person-fill"></i>

                                    @endif

                                    {{ $typeLabel }}

                                </span>

                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="status-badge {{ $statusClass }}">

                                    <span class="status-dot"></span>

                                    {{ $statusLabel }}

                                </span>

                            </td>


                            {{-- JOINED --}}
                            <td>

                                <span class="customer-date">

                                    @if($joinedDate)

                                        {{ \Carbon\Carbon::parse($joinedDate)->format('d M Y') }}

                                    @else

                                        -

                                    @endif

                                </span>

                            </td>


                            {{-- ACTION --}}
                            <td class="text-center">

                                @if(Route::has('admin.customers.show'))

                                    <a
                                        href="{{ route('admin.customers.show', $customer->id) }}"
                                        class="detail-btn"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>

                                @else

                                    <span class="text-muted">
                                        -
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="empty-customers"
                            >

                                <i class="bi bi-people"></i>

                                <h6 class="fw-semibold">
                                    Belum ada customer
                                </h6>

                                <small>
                                    Data pelanggan akan muncul di sini.
                                </small>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- =================================================
             PAGINATION
        ================================================== --}}

        @if($customers->hasPages())

            <div class="customers-pagination">

                {{ $customers->withQueryString()->links() }}

            </div>

        @endif

    </div>

</div>

@endsection