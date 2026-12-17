{{-- resources/views/admin/members/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
@php
    $customerCategory = method_exists($user, 'getCustomerCategory')
        ? $user->getCustomerCategory()
        : (($user->role ?? '') === 'agent' || ($user->role ?? '') === 'agen' ? 'agent' : 'member');

    $activeMembership = $user->activeMembership ?? null;
    $isPremium = method_exists($user, 'isPremium') && $user->isPremium();

    $phone = $user->cell_phone
        ?? $user->shipping_phone
        ?? $user->phone
        ?? $user->member?->phone
        ?? null;

    $address = $user->shipping_address
        ?? $user->member?->address
        ?? null;
    $city = $user->shipping_city
        ?? $user->member?->city
        ?? null;
    $province = $user->shipping_province
        ?? $user->member?->province
        ?? null;
    $postalCode = $user->shipping_postal_code
        ?? $user->member?->postal_code
        ?? null;

    $membershipStatus = $isPremium
        ? 'premium aktif'
        : ($user->member?->status ?? 'n/a');

    $memberStatus = strtolower($membershipStatus);
    $memberStatusClass = match ($memberStatus) {
        'active', 'aktif', 'premium aktif' => 'badge-active',
        'inactive', 'nonaktif', 'expired', 'suspend' => 'badge-inactive',
        'pending' => 'badge-pending',
        default => 'badge-unknown',
    };
@endphp
<div class="container-fluid members-page">

    {{-- Header Halaman --}}
    <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="page-eyebrow">
                <i class="fas fa-store me-2"></i>IBEX RAINWEAR / PENGELOLAAN
            </div>

            <h4 class="page-title mb-1">
                <span class="title-icon">
                    <i class="fas fa-user"></i>
                </span>
                Detail Pelanggan
            </h4>

            <p class="page-subtitle mb-0">
                Informasi lengkap akun dan riwayat pesanan pelanggan.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="header-info d-none d-md-flex">
                <div class="header-info-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div>
                    <span class="header-info-label">PENGELOLAAN DATA</span>
                    <strong>Detail Pelanggan</strong>
                </div>
            </div>

            <a href="{{ route('admin.members.index') }}" class="btn-back-customer">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Profile Card -->
        <div class="col-12 col-lg-4">
            <div class="profile-card">
                <div class="profile-card-body text-center">
                    <div class="profile-avatar mx-auto mb-3">
                        @if($user->name)
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @else
                            <i class="fas fa-user"></i>
                        @endif
                    </div>
                    <h5 class="profile-name">{{ $user->name ?? 'Tanpa Nama' }}</h5>
                    
                    <div class="profile-contact mt-3">
                        <div class="contact-item">
                            <i class="far fa-envelope"></i>
                            <span>{{ $user->email ?? 'Email belum diisi' }}</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $phone ?: 'Telepon belum diisi' }}</span>
                        </div>
                    </div>

                    <hr class="profile-divider">

                    <div class="profile-meta">
                        <div class="profile-meta-row">
                            <span class="profile-meta-label">Role Akun</span>
                            @if($customerCategory === 'agent')
                                <span class="status-badge badge-agent">
                                    <i class="fas fa-id-badge me-1"></i> AGEN
                                </span>
                            @elseif($isPremium)
                                <span class="status-badge badge-active">
                                    <i class="fas fa-crown me-1"></i> PREMIUM
                                </span>
                            @else
                                <span class="status-badge badge-member">
                                    <i class="fas fa-user me-1"></i> MEMBER
                                </span>
                            @endif
                        </div>

                        <div class="profile-meta-row">
                            <span class="profile-meta-label">Status Member</span>
                            <span class="status-badge {{ $memberStatusClass }}">
                                <span class="status-dot"></span>
                                {{ strtoupper($membershipStatus) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Informasi -->
        <div class="col-12 col-lg-8">
            <div class="members-card h-100">
                <div class="members-card-header">
                    <div>
                        <h5 class="mb-1">Informasi Lengkap</h5>
                        <p class="mb-0">Data profil dan alamat pelanggan.</p>
                    </div>
                    <div class="table-total">
                        <i class="fas fa-id-card me-2"></i>
                        ID #{{ $user->id }}
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="row g-4">
                        {{-- Kolom Kiri --}}
                        <div class="col-sm-6">
                            <div class="info-group">
                                <span class="info-label">Nama Lengkap</span>
                                <span class="info-value">{{ $user->name ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Alamat Email</span>
                                <span class="info-value">{{ $user->email ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Nomor Telepon</span>
                                <span class="info-value">{{ $phone ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Role Sistem</span>
                                <span class="info-value text-capitalize">{{ $customerCategory === 'premium' ? 'Premium' : ($customerCategory === 'agent' ? 'Agen' : ucfirst($user->role ?: 'Member')) }}</span>
                            </div>
                        </div>

                        {{-- Kolom Kanan --}}
                        <div class="col-sm-6">
                            <div class="info-group">
                                <span class="info-label">Alamat Lengkap</span>
                                <span class="info-value">{{ $address ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Kota / Kabupaten</span>
                                <span class="info-value">{{ $city ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Provinsi</span>
                                <span class="info-value">{{ $province ?: '-' }}</span>
                            </div>
                            <div class="info-group">
                                <span class="info-label">Kode Pos</span>
                                <span class="info-value">{{ $postalCode ?: '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4" style="border-color: #e9edf2;">

                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="info-group">
                                <span class="info-label">Tanggal Bergabung</span>
                                <span class="info-value">
                                    <i class="far fa-calendar-alt me-2 text-muted"></i>
                                    {{ $user->member?->joined_date?->format('d M Y') ?? $user->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-group">
                                <span class="info-label">Status Keanggotaan</span>
                                <div>
                                    <span class="status-badge {{ $memberStatusClass }}">
                                        <span class="status-dot"></span>
                                        {{ strtoupper($membershipStatus) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="members-card mt-4">
        <div class="members-card-header">
            <div>
                <h5 class="mb-1">Riwayat Pesanan</h5>
                <p class="mb-0">Daftar transaksi yang dilakukan oleh pelanggan ini.</p>
            </div>
            <div class="table-total">
                <i class="fas fa-shopping-cart me-2"></i>
                {{ count($user->orders ?? []) }} pesanan
            </div>
        </div>

        <div class="table-responsive">
            <table class="table members-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>NO. PESANAN</th>
                        <th>TOTAL BELANJA</th>
                        <th class="text-center">STATUS</th>
                        <th>TANGGAL TRANSAKSI</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user->orders ?? [] as $order)
                        <tr>
                            <td>
                                <span class="order-number">{{ $order->order_number }}</span>
                            </td>
                            <td>
                                <span class="order-total">
                                    Rp {{ number_format((float) ($order->grand_total ?? $order->total_amount ?? $order->total ?? 0), 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="text-center">
                                @php
                                    $orderBadge = match ($order->status) {
                                        'pending'    => 'badge-pending',
                                        'processing' => 'badge-processing',
                                        'shipped'    => 'badge-shipped',
                                        'completed'  => 'badge-active',
                                        'cancelled'  => 'badge-inactive',
                                        default      => 'badge-unknown',
                                    };
                                @endphp
                                <span class="status-badge {{ $orderBadge }}">
                                    <span class="status-dot"></span>
                                    {{ strtoupper($order->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="joined-date">
                                    <i class="far fa-calendar-alt me-2"></i>
                                    {{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="btn-view-customer"
                                   title="Lihat pesanan">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-inbox"></i>
                                    </div>
                                    <h6>Belum Ada Pesanan</h6>
                                    <p>Pelanggan ini belum melakukan pemesanan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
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

    /* --- HEADER --- */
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
    .members-page .header-info strong { display: block; }
    .members-page .header-info-label {
        margin-bottom: 3px;
        color: #9299a5;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .8px;
    }
    .members-page .header-info strong { font-size: 13px; }
    
    .members-page .btn-back-customer {
        display: inline-flex;
        align-items: center;
        padding: 10px 16px;
        border: 1px solid var(--ibex-border);
        border-radius: 10px;
        background: #fff;
        color: #343b49;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s ease;
        white-space: nowrap;
    }
    .members-page .btn-back-customer:hover {
        transform: translateY(-2px);
        border-color: var(--ibex-red);
        background: var(--ibex-red);
        color: #fff;
        box-shadow: 0 4px 10px rgba(237, 28, 36, .2);
    }

    /* --- PROFILE CARD (KIRI) --- */
    .members-page .profile-card {
        overflow: hidden;
        border: 1px solid var(--ibex-border);
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(25, 35, 55, .035);
        height: 100%;
    }
    .members-page .profile-card-body { padding: 32px 24px; }
    
    .members-page .profile-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        border: 4px solid #fff;
        border-radius: 50%; /* Dibuat bulat agar lebih rapi */
        background: linear-gradient(145deg, #ed1c24, #b90e17);
        box-shadow: 0 6px 18px rgba(237, 28, 36, .25);
        color: #fff;
        font-size: 32px;
        font-weight: 800;
    }
    .members-page .profile-name {
        margin-bottom: 12px;
        color: #202633;
        font-size: 18px;
        font-weight: 750;
    }
    
    /* Kontak di bawah nama */
    .members-page .profile-contact {
        display: flex;
        flex-direction: column;
        gap: 8px;
        align-items: center;
        margin-bottom: 24px;
    }
    .members-page .contact-item {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--ibex-muted);
        font-size: 12px;
        word-break: break-all;
    }
    .members-page .contact-item i { color: #a3aab5; }
    
    .members-page .profile-divider {
        margin: 0 0 20px 0;
        border-color: var(--ibex-border);
    }
    
    .members-page .profile-meta { text-align: left; }
    .members-page .profile-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
    }
    .members-page .profile-meta-row + .profile-meta-row {
        border-top: 1px dashed #eef0f3;
    }
    .members-page .profile-meta-label {
        color: #737d8d;
        font-size: 12px;
        font-weight: 600;
    }

    /* --- CARD KANAN (INFO) --- */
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
        padding: 20px 24px;
        border-bottom: 1px solid var(--ibex-border);
    }
    .members-page .members-card-header h5 {
        color: #202633;
        font-size: 15px;
        font-weight: 750;
    }
    .members-page .members-card-header p {
        color: var(--ibex-muted);
        font-size: 12px;
    }
    .members-page .table-total {
        padding: 8px 12px;
        border: 1px solid #f6d8d9;
        border-radius: 8px;
        background: #fff6f6;
        color: var(--ibex-red-dark);
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Info Group - Agar rapi atas-bawah, bukan kiri-kanan */
    .members-page .info-group {
        display: flex;
        flex-direction: column;
        gap: 4px;
        margin-bottom: 16px;
    }
    .members-page .info-group:last-child {
        margin-bottom: 0;
    }
    .members-page .info-label {
        color: #737d8d;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .members-page .info-value {
        color: #242a36;
        font-size: 13px;
        font-weight: 600;
        word-break: break-word;
    }

    /* --- TABEL PESANAN --- */
    .members-page .members-table {
        min-width: 700px;
        border-collapse: separate;
        border-spacing: 0;
    }
    .members-page .members-table thead th {
        padding: 14px 20px;
        border-bottom: 1px solid #e9edf2;
        background: #f8f9fb;
        color: #737d8d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .55px;
        white-space: nowrap;
    }
    .members-page .members-table tbody td {
        padding: 16px 20px;
        border-bottom: 1px solid #f0f2f5;
        color: #343b49;
        font-size: 12px;
        vertical-align: middle;
    }
    .members-page .members-table tbody tr:last-child td { border-bottom: none; }
    .members-page .members-table tbody tr:hover { background: #fffafa; }
    
    .members-page .order-number { color: #242a36; font-weight: 750; }
    .members-page .order-total { color: var(--ibex-red-dark); font-weight: 750; }
    .members-page .joined-date { color: #687181; white-space: nowrap; }
    .members-page .joined-date i { color: #a3aab5; }

    /* --- BADGES & STATUS --- */
    .members-page .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .25px;
        white-space: nowrap;
    }
    .members-page .badge-member { background: #e8f7ff; color: #0789b7; }
    .members-page .badge-agent { background: #fff3dc; color: #b7780d; }
    .members-page .badge-active { background: #e6f8ee; color: #16834a; }
    .members-page .badge-inactive { background: #fff0f0; color: #d52a32; }
    .members-page .badge-pending { background: #fff4df; color: #a76b08; }
    .members-page .badge-processing { background: #e8f7ff; color: #0789b7; }
    .members-page .badge-shipped { background: #eef2ff; color: #3d5bd8; }
    .members-page .badge-unknown { background: #eef0f3; color: #737d8d; }
    .members-page .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* --- BUTTONS & MISC --- */
    .members-page .btn-view-customer {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #f6d5d6;
        border-radius: 8px;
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
    
    .members-page .empty-state { padding: 45px 20px; text-align: center; }
    .members-page .empty-state-icon {
        display: flex; align-items: center; justify-content: center;
        width: 65px; height: 65px; margin: 0 auto 15px;
        border-radius: 18px; background: #f4f5f7; color: #a4acb8; font-size: 25px;
    }
    .members-page .empty-state h6 { color: #343b49; font-size: 14px; font-weight: 750; }
    .members-page .empty-state p { margin-bottom: 0; color: #9299a5; font-size: 12px; }
    
    .members-page .members-footer-note {
        margin-top: 17px;
        color: #9299a5;
        font-size: 11px;
    }
    .members-page .members-footer-note i { color: #16834a; }

    /* --- RESPONSIVE --- */
    @media (max-width: 767.98px) {
        .members-page .page-title { font-size: 21px; }
        .members-page .page-subtitle { padding-left: 0; }
        .members-page .header-info { display: none !important; }
        .members-page .btn-back-customer { width: 100%; justify-content: center; }
        .members-page .members-card-header {
            align-items: flex-start; flex-direction: column; padding: 18px;
        }
    }
</style>
@endsection
