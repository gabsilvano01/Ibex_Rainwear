{{-- resources/views/admin/members/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Manajemen Pelanggan')

@section('content')
<div class="container-fluid members-page">

    {{-- Header Halaman --}}
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="page-eyebrow">
                <i class="fas fa-store me-2"></i>IBEX RAINWEAR / PENGELOLAAN
            </div>

            <h4 class="page-title mb-1">
                <span class="title-icon">
                    <i class="fas fa-users"></i>
                </span>
                Manajemen Pelanggan
            </h4>

            <p class="page-subtitle mb-0">
                Kelola dan pantau informasi pelanggan IBEX Rainwear.
            </p>
        </div>

        <div class="header-info">
            <div class="header-info-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            <div>
                <span class="header-info-label">PENGELOLAAN DATA</span>
                <strong>Data Pelanggan</strong>
            </div>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="summary-card">
                <div class="summary-icon summary-icon-red">
                    <i class="fas fa-users"></i>
                </div>
                <div class="summary-content">
                    <span class="summary-label">Total Pelanggan</span>
                    <h3>{{ $members->count() }}</h3>
                    <small>Data pada halaman ini</small>
                </div>
                <i class="fas fa-users summary-decoration"></i>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="summary-card">
                <div class="summary-icon summary-icon-blue">
                    <i class="fas fa-user"></i>
                </div>
                <div class="summary-content">
                    <span class="summary-label">Member</span>
                    <h3>
                        {{ $members->filter(fn ($user) => $user->role !== 'agent')->count() }}
                    </h3>
                    <small>Pelanggan reguler</small>
                </div>
                <i class="fas fa-user summary-decoration"></i>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="summary-card">
                <div class="summary-icon summary-icon-orange">
                    <i class="fas fa-id-badge"></i>
                </div>
                <div class="summary-content">
                    <span class="summary-label">Agen</span>
                    <h3>
                        {{ $members->filter(fn ($user) => $user->role === 'agent')->count() }}
                    </h3>
                    <small>Akun dengan role agen</small>
                </div>
                <i class="fas fa-id-badge summary-decoration"></i>
            </div>
        </div>
    </div>

    {{-- Tabel Pelanggan --}}
    <div class="members-card">

        <div class="members-card-header">
            <div>
                <h5 class="mb-1">Daftar Pelanggan</h5>
                <p class="mb-0">Informasi akun dan status keanggotaan pelanggan.</p>
            </div>

            <div class="table-total">
                <i class="fas fa-database me-2"></i>
                {{ $members->count() }} data
            </div>
        </div>

        <div class="table-responsive">
            <table class="table members-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center col-number">NO.</th>
                        <th>PELANGGAN</th>
                        <th>E-MAIL</th>
                        <th>TELEPON</th>
                        <th class="text-center">ROLE</th>
                        <th class="text-center">STATUS</th>
                        <th>BERGABUNG</th>
                        <th class="text-center">TINDAKAN</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($members as $key => $user)
                        <tr>
                            <td class="text-center text-muted">
                                {{ $key + 1 }}
                            </td>

                            <td>
                                <div class="customer-profile">
                                    <div class="customer-avatar">
                                        {{ strtoupper(substr($user->name ?? '?', 0, 1)) }}
                                    </div>

                                    <div class="customer-info">
                                        <span class="customer-name">
                                            {{ $user->name }}
                                        </span>
                                        <small>ID pelanggan #{{ $user->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="customer-email">
                                    <i class="far fa-envelope me-2"></i>{{ $user->email }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-phone">
                                    {{ $user->phone ?: '-' }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if($user->role === 'agent')
                                    <span class="status-badge badge-agent">
                                        <i class="fas fa-id-badge me-1"></i> AGENT
                                    </span>
                                @else
                                    <span class="status-badge badge-member">
                                        <i class="fas fa-user me-1"></i> MEMBER
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @php
                                    $memberStatus = strtolower($user->member->status ?? 'n/a');

                                    $memberStatusClass = match ($memberStatus) {
                                        'active', 'aktif' => 'badge-active',
                                        'inactive', 'nonaktif', 'expired', 'expired' => 'badge-inactive',
                                        'pending' => 'badge-pending',
                                        default => 'badge-unknown',
                                    };
                                @endphp

                                <span class="status-badge {{ $memberStatusClass }}">
                                    <span class="status-dot"></span>
                                    {{ strtoupper($user->member->status ?? 'N/A') }}
                                </span>
                            </td>

                            <td>
                                <span class="joined-date">
                                    <i class="far fa-calendar-alt me-2"></i>
                                    {{ $user->member->joined_date ?? '-' }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a
                                    href="{{ route('admin.members.show', $user) }}"
                                    class="btn-view-customer"
                                    title="Lihat detail pelanggan"
                                    aria-label="Lihat detail pelanggan {{ $user->name }}"
                                >
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <h6>Belum Ada Pelanggan</h6>
                                    <p>Data pelanggan akan ditampilkan di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($members, 'links') && $members->hasPages())
            <div class="members-card-footer">
                {{ $members->links() }}
            </div>
        @endif
    </div>

    <div class="members-footer-note">
        <i class="fas fa-shield-alt me-2"></i>
        Data pelanggan hanya dapat diakses oleh pengguna admin yang memiliki izin.
    </div>

</div>

<style>
    .members-page {
        --ibex-red: #ed1c24;
        --ibex-red-dark: #cf151c;
        --ibex-text: #202633;
        --ibex-muted: #818a98;
        --ibex-border: #e9edf2;
        padding-bottom: 28px;
        color: var(--ibex-text);
    }

    .members-page .page-header {
        margin-bottom: 28px;
        padding: 6px 0 22px;
        border-bottom: 1px solid #e9edf2;
    }

    .members-page .page-eyebrow {
        margin-bottom: 10px;
        color: #9299a5;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .members-page .page-title {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #171c27;
        font-size: 25px;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .members-page .title-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #fff0f0;
        color: var(--ibex-red);
        font-size: 19px;
    }

    .members-page .page-subtitle {
        padding-left: 55px;
        color: var(--ibex-muted);
        font-size: 13px;
    }

    .members-page .header-info {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        border: 1px solid var(--ibex-border);
        border-radius: 12px;
        background: #fff;
    }

    .members-page .header-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #fff0f0;
        color: var(--ibex-red);
        font-size: 17px;
    }

    .members-page .header-info-label,
    .members-page .header-info strong {
        display: block;
    }

    .members-page .header-info-label {
        margin-bottom: 3px;
        color: #9299a5;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .members-page .header-info strong {
        font-size: 13px;
    }

    .members-page .summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 126px;
        padding: 22px;
        overflow: hidden;
        border: 1px solid var(--ibex-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(25, 35, 55, .025);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .members-page .summary-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 25px rgba(25, 35, 55, .07);
    }

    .members-page .summary-icon {
        z-index: 1;
        display: flex;
        flex: 0 0 51px;
        align-items: center;
        justify-content: center;
        width: 51px;
        height: 51px;
        border-radius: 13px;
        font-size: 20px;
    }

    .members-page .summary-icon-red {
        color: #ed1c24;
        background: #fff0f0;
    }

    .members-page .summary-icon-blue {
        color: #2475e8;
        background: #edf5ff;
    }

    .members-page .summary-icon-orange {
        color: #d88918;
        background: #fff5e5;
    }

    .members-page .summary-content {
        z-index: 1;
    }

    .members-page .summary-label {
        display: block;
        margin-bottom: 5px;
        color: #737d8d;
        font-size: 12px;
        font-weight: 600;
    }

    .members-page .summary-content h3 {
        margin: 0 0 3px;
        color: #202633;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.1;
    }

    .members-page .summary-content small {
        color: #9aa2af;
        font-size: 11px;
    }

    .members-page .summary-decoration {
        position: absolute;
        right: 13px;
        bottom: 9px;
        color: #f5f6f8;
        font-size: 54px;
        transform: rotate(-12deg);
    }

    .members-page .members-card {
        overflow: hidden;
        border: 1px solid var(--ibex-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(25, 35, 55, .035);
    }

    .members-page .members-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 23px 24px;
        border-bottom: 1px solid var(--ibex-border);
    }

    .members-page .members-card-header h5 {
        color: #202633;
        font-size: 16px;
        font-weight: 750;
    }

    .members-page .members-card-header p {
        color: var(--ibex-muted);
        font-size: 12px;
    }

    .members-page .table-total {
        padding: 9px 13px;
        border: 1px solid #f6d8d9;
        border-radius: 9px;
        background: #fff6f6;
        color: var(--ibex-red-dark);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .members-page .members-table {
        min-width: 1000px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .members-page .members-table thead th {
        padding: 15px 16px;
        border-bottom: 1px solid #e9edf2;
        background: #f8f9fb;
        color: #737d8d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .55px;
        white-space: nowrap;
    }

    .members-page .members-table tbody td {
        padding: 16px;
        border-bottom: 1px solid #f0f2f5;
        color: #343b49;
        font-size: 12px;
        vertical-align: middle;
    }

    .members-page .members-table tbody tr:last-child td {
        border-bottom: none;
    }

    .members-page .members-table tbody tr {
        transition: background .18s ease;
    }

    .members-page .members-table tbody tr:hover {
        background: #fffafa;
    }

    .members-page .col-number {
        width: 60px;
    }

    .members-page .customer-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 155px;
    }

    .members-page .customer-avatar {
        display: flex;
        flex: 0 0 39px;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        border: 3px solid #fff;
        border-radius: 12px;
        background: linear-gradient(145deg, #ed1c24, #b90e17);
        box-shadow: 0 2px 6px rgba(237, 28, 36, .16);
        color: #fff;
        font-size: 14px;
        font-weight: 800;
    }

    .members-page .customer-info {
        min-width: 0;
    }

    .members-page .customer-name {
        display: block;
        max-width: 180px;
        overflow: hidden;
        color: #242a36;
        font-size: 12px;
        font-weight: 750;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .members-page .customer-info small {
        display: block;
        margin-top: 4px;
        color: #9aa2af;
        font-size: 10px;
    }

    .members-page .customer-email {
        white-space: nowrap;
    }

    .members-page .customer-email i,
    .members-page .joined-date i {
        color: #a3aab5;
    }

    .members-page .customer-phone,
    .members-page .joined-date {
        color: #687181;
        white-space: nowrap;
    }

    .members-page .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .25px;
        white-space: nowrap;
    }

    .members-page .badge-member {
        background: #e8f7ff;
        color: #0789b7;
    }

    .members-page .badge-agent {
        background: #fff3dc;
        color: #b7780d;
    }

    .members-page .badge-active {
        background: #e6f8ee;
        color: #16834a;
    }

    .members-page .badge-inactive {
        background: #fff0f0;
        color: #d52a32;
    }

    .members-page .badge-pending {
        background: #fff4df;
        color: #a76b08;
    }

    .members-page .badge-unknown {
        background: #eef0f3;
        color: #737d8d;
    }

    .members-page .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .members-page .btn-view-customer {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border: 1px solid #f6d5d6;
        border-radius: 9px;
        background: #fff3f3;
        color: var(--ibex-red);
        text-decoration: none;
        transition: all .2s ease;
    }

    .members-page .btn-view-customer:hover {
        transform: translateY(-2px);
        border-color: var(--ibex-red);
        background: var(--ibex-red);
        box-shadow: 0 4px 10px rgba(237, 28, 36, .2);
        color: #fff;
    }

    .members-page .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .members-page .empty-state-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        margin: 0 auto 15px;
        border-radius: 18px;
        background: #f4f5f7;
        color: #a4acb8;
        font-size: 25px;
    }

    .members-page .empty-state h6 {
        color: #343b49;
        font-size: 14px;
        font-weight: 750;
    }

    .members-page .empty-state p {
        margin-bottom: 0;
        color: #9299a5;
        font-size: 12px;
    }

    .members-page .members-card-footer {
        padding: 16px 22px;
        border-top: 1px solid var(--ibex-border);
    }

    .members-page .members-card-footer nav p {
        margin-bottom: 0;
    }

    .members-page .members-footer-note {
        margin-top: 17px;
        color: #9299a5;
        font-size: 11px;
    }

    .members-page .members-footer-note i {
        color: #16834a;
    }

    @media (max-width: 767.98px) {
        .members-page .page-header {
            align-items: flex-start !important;
        }

        .members-page .page-title {
            font-size: 21px;
        }

        .members-page .page-subtitle {
            padding-left: 0;
        }

        .members-page .header-info {
            width: 100%;
        }

        .members-page .members-card-header {
            align-items: flex-start;
            padding: 18px;
        }

        .members-page .members-card-header p {
            max-width: 220px;
            line-height: 1.6;
        }

        .members-page .summary-card {
            min-height: 108px;
            padding: 17px;
        }
    }
</style>
@endsection
