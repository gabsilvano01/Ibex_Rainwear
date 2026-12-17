@extends('admin.layouts.app')

@section('title', 'Manajemen Menu - IBEX Rainwear')

@push('styles')
<style>
    .menu-management {
        font-family: 'Inter', sans-serif;
        color: #252525;
    }

    .menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .menu-header h2 {
        font-size: 25px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #171717;
    }

    .menu-header p {
        margin: 0;
        color: #777;
        font-size: 14px;
    }

    .menu-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 17px;
        border: none;
        border-radius: 9px;
        background: #d71920;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .menu-btn:hover {
        background: #b9151b;
        color: #fff;
        transform: translateY(-1px);
    }

    .menu-card {
        background: #fff;
        border: 1px solid #ededed;
        border-radius: 13px;
        box-shadow: 0 3px 15px rgba(0,0,0,.035);
        overflow: hidden;
    }

    .menu-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .menu-card-header h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
    }

    .menu-card-header small {
        color: #888;
        font-size: 12px;
    }

    .menu-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .menu-desktop-table {
        display: block;
        width: 100%;
    }

    .menu-mobile-list {
        display: none;
    }

    .menu-mobile-item {
        padding: 14px;
        border-bottom: 1px solid #f0f0f0;
        background: #fff;
    }

    .menu-mobile-item:last-child {
        border-bottom: 0;
    }

    .menu-mobile-top {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .menu-mobile-info {
        flex: 1;
        min-width: 0;
    }

    .menu-mobile-info .menu-name {
        font-size: 14px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .menu-mobile-info .menu-key {
        overflow-wrap: anywhere;
    }

    .menu-mobile-order {
        flex: 0 0 auto;
        min-width: 34px;
        text-align: center;
        padding: 6px 8px;
        border-radius: 7px;
        background: #f5f5f5;
        color: #555;
        font-size: 12px;
        font-weight: 800;
    }

    .menu-mobile-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 13px;
        padding-top: 12px;
        border-top: 1px solid #f1f1f1;
    }

    .menu-mobile-detail-label {
        display: block;
        margin-bottom: 5px;
        color: #999;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .menu-mobile-detail-value {
        color: #444;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .menu-mobile-actions {
        display: flex;
        gap: 8px;
        margin-top: 13px;
    }

    .menu-mobile-actions .menu-action-btn {
        width: 40px;
        height: 38px;
    }

    .menu-mobile-empty {
        padding: 35px 16px;
        text-align: center;
        color: #888;
    }

    .menu-table th {
        padding: 14px 17px;
        background: #fafafa;
        color: #777;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .menu-table td {
        padding: 15px 17px;
        border-bottom: 1px solid #f0f0f0;
        vertical-align: middle;
        font-size: 13px;
    }

    .menu-table tbody tr:hover {
        background: #fffafa;
    }

    .menu-table tbody tr:last-child td {
        border-bottom: none;
    }

    .menu-name {
        font-weight: 750;
        color: #252525;
        margin-bottom: 4px;
    }

    .menu-key {
        font-size: 11px;
        color: #999;
    }

    .menu-image {
        width: 48px;
        height: 42px;
        object-fit: cover;
        border-radius: 7px;
        border: 1px solid #eee;
        background: #f7f7f7;
    }

    .menu-image-placeholder {
        width: 48px;
        height: 42px;
        border-radius: 7px;
        background: #f4f4f4;
        color: #aaa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .menu-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-system {
        color: #333;
        background: #ededed;
    }

    .badge-custom {
        color: #a45b00;
        background: #fff1d9;
    }

    .badge-category {
        color: #1557a0;
        background: #e6f1ff;
    }

    .badge-active {
        color: #147a3d;
        background: #e4f7eb;
    }

    .badge-inactive {
        color: #b4232c;
        background: #ffe8e9;
    }

    .menu-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .menu-action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid #e8e8e8;
        background: #fff;
        color: #555;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .menu-action-btn:hover {
        background: #f5f5f5;
        color: #d71920;
    }

    .menu-action-delete {
        color: #d71920;
    }

    .menu-action-delete:hover {
        background: #fff0f0;
        border-color: #ffd3d3;
        color: #b9151b;
    }

    .menu-empty {
        padding: 55px 20px;
        text-align: center;
        color: #888;
    }

    .menu-empty i {
        display: block;
        font-size: 38px;
        margin-bottom: 12px;
        color: #ccc;
    }

    .menu-empty strong {
        display: block;
        color: #444;
        margin-bottom: 5px;
    }

    .menu-alert {
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .menu-pagination {
        padding: 17px 20px;
        border-top: 1px solid #eee;
    }

    .menu-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    @media (max-width: 768px) {
        .menu-management {
            width: 100%;
            max-width: 100%;
        }

        .menu-header {
            align-items: stretch;
            gap: 13px;
            margin-bottom: 16px;
        }

        .menu-header h2 {
            font-size: 21px;
        }

        .menu-header p {
            font-size: 12px;
            line-height: 1.5;
        }

        .menu-header .menu-btn {
            width: 100%;
            min-height: 43px;
        }

        .menu-card {
            width: 100%;
            border-radius: 11px;
        }

        .menu-card-header {
            padding: 15px;
            align-items: flex-start;
        }

        .menu-card-header h5 {
            font-size: 14px;
        }

        .menu-card-header small {
            display: block;
            margin-top: 4px;
            line-height: 1.4;
        }

        .menu-desktop-table {
            display: none;
        }

        .menu-mobile-list {
            display: block;
        }

        .menu-pagination {
            padding: 13px 10px;
            overflow-x: auto;
        }

        .menu-pagination nav {
            justify-content: center;
        }
    }

    @media (max-width: 360px) {
        .menu-mobile-item {
            padding: 12px 10px;
        }

        .menu-mobile-details {
            gap: 8px;
        }
    }
</style>
@endpush

@section('content')
<div class="menu-management">

    <div class="menu-header">
        <div>
            <h2>Manajemen Menu</h2>
            <p>Atur menu navigasi yang ditampilkan pada website IBEX Rainwear.</p>
        </div>

        <a href="{{ route('admin.navigation-menus.create') }}" class="menu-btn">
            <i class="bi bi-plus-lg"></i>
            Tambah Menu
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success menu-alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger menu-alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger menu-alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="menu-card">

        <div class="menu-card-header">
            <div>
                <h5><i class="bi bi-list-ul me-2 text-danger"></i>Daftar Menu Navigasi</h5>
                <small>Menu sistem, kategori, dan menu tambahan website.</small>
            </div>

            <span class="text-muted small">
                Total: {{ $menus->total() }} menu
            </span>
        </div>

        {{-- TABEL DESKTOP --}}
        <div class="menu-desktop-table">
            <div class="table-responsive">
                <table class="menu-table">
                    <thead>
                        <tr>
                            <th width="65">Urutan</th>
                            <th width="75">Gambar</th>
                            <th>Nama Menu</th>
                            <th>Jenis</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            @php
                                // Status kategori mengikuti status kategori asal.
                                // Menu non-kategori tetap mengikuti is_active milik menu.
                                $menuStatusActive = (bool) $menu->is_active;

                                if ($menu->destination_type === 'category') {
                                    $menuStatusActive = $menuStatusActive
                                        && $menu->category !== null
                                        && (bool) $menu->category->status;
                                }
                            @endphp
                            <tr>
                                <td><strong>{{ $menu->sort_order }}</strong></td>
                                <td>
                                    @if ($menu->image)
                                        <img src="{{ asset('storage/' . $menu->image) }}"
                                             alt="{{ $menu->label }}" class="menu-image">
                                    @else
                                        <div class="menu-image-placeholder">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="menu-name">{{ $menu->label }}</div>
                                    <div class="menu-key">{{ $menu->menu_key }}</div>
                                </td>
                                <td>
                                    @if ($menu->menu_type === 'system')
                                        <span class="menu-badge badge-system">SISTEM</span>
                                    @elseif ($menu->menu_type === 'category')
                                        <span class="menu-badge badge-category">KATEGORI</span>
                                    @else
                                        <span class="menu-badge badge-custom">CUSTOM</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($menu->destination_type === 'category')
                                        {{ $menu->category?->name ?? $menu->destination_key ?? '-' }}
                                    @else
                                        {{ $menu->destination_key ?: '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if ($menuStatusActive)
                                        <span class="menu-badge badge-active">
                                            <i class="bi bi-check-circle me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="menu-badge badge-inactive">
                                            <i class="bi bi-x-circle me-1"></i>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="menu-actions">
                                        <a href="{{ route('admin.navigation-menus.edit', $menu->id) }}"
                                           class="menu-action-btn" title="Edit menu">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        @if ($menu->menu_type === 'custom')
                                            <form action="{{ route('admin.navigation-menus.destroy', $menu->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus menu {{ addslashes($menu->label) }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="menu-action-btn menu-action-delete"
                                                        title="Hapus menu">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="menu-empty">
                                        <i class="bi bi-menu-button-wide"></i>
                                        <strong>Belum ada menu navigasi</strong>
                                        <span>Menu yang tersedia akan ditampilkan di sini.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KARTU MOBILE: tidak perlu geser tabel ke samping --}}
        <div class="menu-mobile-list">
            @forelse ($menus as $menu)
                @php
                    // Gunakan status efektif yang sama dengan tabel desktop.
                    $menuStatusActive = (bool) $menu->is_active;

                    if ($menu->destination_type === 'category') {
                        $menuStatusActive = $menuStatusActive
                            && $menu->category !== null
                            && (bool) $menu->category->status;
                    }
                @endphp
                <article class="menu-mobile-item">
                    <div class="menu-mobile-top">
                        @if ($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}"
                                 alt="{{ $menu->label }}" class="menu-image">
                        @else
                            <div class="menu-image-placeholder">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif

                        <div class="menu-mobile-info">
                            <div class="menu-name">{{ $menu->label }}</div>
                            <div class="menu-key">{{ $menu->menu_key }}</div>
                        </div>

                        <div class="menu-mobile-order" title="Urutan menu">
                            {{ $menu->sort_order }}
                        </div>
                    </div>

                    <div class="menu-mobile-details">
                        <div>
                            <span class="menu-mobile-detail-label">Jenis Menu</span>
                            <div class="menu-mobile-detail-value">
                                @if ($menu->menu_type === 'system')
                                    <span class="menu-badge badge-system">SISTEM</span>
                                @elseif ($menu->menu_type === 'category')
                                    <span class="menu-badge badge-category">KATEGORI</span>
                                @else
                                    <span class="menu-badge badge-custom">CUSTOM</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <span class="menu-mobile-detail-label">Status</span>
                            <div class="menu-mobile-detail-value">
                                @if ($menuStatusActive)
                                    <span class="menu-badge badge-active">Aktif</span>
                                @else
                                    <span class="menu-badge badge-inactive">Nonaktif</span>
                                @endif
                            </div>
                        </div>
                        <div style="grid-column: 1 / -1;">
                            <span class="menu-mobile-detail-label">Tujuan Menu</span>
                            <div class="menu-mobile-detail-value">
                                @if ($menu->destination_type === 'category')
                                    {{ $menu->category?->name ?? $menu->destination_key ?? '-' }}
                                @else
                                    {{ $menu->destination_key ?: '-' }}
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="menu-mobile-actions">
                        <a href="{{ route('admin.navigation-menus.edit', $menu->id) }}"
                           class="menu-action-btn" title="Edit menu" aria-label="Edit {{ $menu->label }}">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        @if ($menu->menu_type === 'custom')
                            <form action="{{ route('admin.navigation-menus.destroy', $menu->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus menu {{ addslashes($menu->label) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="menu-action-btn menu-action-delete"
                                        title="Hapus menu" aria-label="Hapus {{ $menu->label }}">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="menu-mobile-empty">
                    <i class="bi bi-menu-button-wide" style="font-size: 32px;"></i>
                    <strong class="d-block mt-2">Belum ada menu navigasi</strong>
                    <span>Menu yang tersedia akan ditampilkan di sini.</span>
                </div>
            @endforelse
        </div>

        @if ($menus->hasPages())
            <div class="menu-pagination">
                {{ $menus->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
