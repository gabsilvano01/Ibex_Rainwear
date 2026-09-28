@extends('admin.layouts.app')

@section('title', 'Admin Accounts')

@section('content')

<style>
    .admins-page {
        max-width: 1250px;
        margin: 0 auto;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f5f5f5;
        font-size: 20px;
    }

    .stat-title {
        color: #999;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .stat-number {
        font-size: 25px;
        font-weight: 700;
        color: #111;
    }

    .toolbar-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        padding: 16px;
    }

    .search-wrapper {
        position: relative;
    }

    .search-wrapper i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #aaa;
    }

    .search-input {
        width: 100%;
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 15px 12px 43px;
        font-size: 13px;
        outline: none;
    }

    .search-input:focus {
        border-color: #b00000;
    }

    .btn-filter {
        background: #111;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #222;
        color: #fff;
    }

    .btn-add {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-add:hover {
        background: #900000;
        color: #fff;
    }

    .admin-table-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        overflow: hidden;
    }

    .admin-table-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .admin-table-title {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .admin-count {
        color: #888;
        font-size: 12px;
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: #fafafa;
        color: #777;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 15px 18px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 15px 18px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
    }

    .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .admin-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #111;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .admin-name {
        font-weight: 700;
        color: #222;
        margin-bottom: 2px;
    }

    .admin-email {
        color: #999;
        font-size: 11px;
    }

    .phone-text {
        color: #444;
        font-size: 12px;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        background: #f1f1f1;
        color: #555;
    }

    .super-admin-card {
        background: #111;
        color: #fff;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
    }

    .super-admin-card .stat-title {
        color: #aaa;
    }

    .super-admin-card .stat-number {
        color: #fff;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-btn {
        width: 39px;
        height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #ddd;
        border-radius: 9px;
        background: #fff;
        color: #555;
        text-decoration: none;
        transition: .15s ease;
    }

    .action-btn:hover {
        background: #f7f7f7;
        color: #111;
    }

    .action-btn.danger:hover {
        background: #fff0f0;
        color: #b00000;
        border-color: #f0caca;
    }

    .pagination-wrapper {
        padding: 18px 22px;
        border-top: 1px solid #eee;
    }

    .empty-state {
        text-align: center;
        padding: 55px 20px;
        color: #999;
    }

    .empty-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #f5f5f5;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 14px;
        font-size: 24px;
    }

    @media (max-width: 900px) {
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            min-width: 850px;
        }
    }
</style>


<div class="admins-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">
                Admin Accounts
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Kelola akun Admin IBEX Rainwear.
            </p>
        </div>

        <a
            href="{{ route('admin.admins.create') }}"
            class="btn btn-add"
        >
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Admin
        </a>

    </div>


    {{-- SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- ERROR --}}
    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif


    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">

            <div class="stat-card">

                <div class="d-flex align-items-center gap-3">

                    <div class="stat-icon">
                        <i class="bi bi-person-gear"></i>
                    </div>

                    <div>

                        <div class="stat-title">
                            Total Admin
                        </div>

                        <div class="stat-number">
                            {{ $totalAdmins }}
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-md-6">

            <div class="super-admin-card">

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="stat-icon"
                        style="background:#333;color:#fff;"
                    >
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div>

                        <div class="stat-title">
                            Super Admin
                        </div>

                        <div class="stat-number">
                            {{ $totalSuperAdmins }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- SEARCH --}}
    <div class="toolbar-card mb-4">

        <form
            method="GET"
            action="{{ route('admin.admins.index') }}"
        >

            <div class="row g-2 align-items-center">

                <div class="col">

                    <div class="search-wrapper">

                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="search-input"
                            placeholder="Cari nama, email, nomor HP..."
                        >

                    </div>

                </div>


                <div class="col-auto">

                    <button
                        type="submit"
                        class="btn-filter"
                    >
                        <i class="bi bi-funnel me-1"></i>
                        Cari
                    </button>

                </div>

            </div>

        </form>

    </div>


    {{-- TABLE --}}
    <div class="admin-table-card">

        <div class="admin-table-header">

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="admin-table-title">
                    Daftar Admin
                </h5>

                <div class="admin-count">
                    {{ $admins->total() }} admin
                </div>

            </div>

        </div>


        @if($admins->count())

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th style="width:50px;">
                                #
                            </th>

                            <th>
                                ADMIN
                            </th>

                            <th>
                                NO. HP
                            </th>

                            <th>
                                ROLE
                            </th>

                            <th>
                                BERGABUNG
                            </th>

                            <th>
                                ACTION
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($admins as $admin)

                            <tr>

                                <td>
                                    {{ $admins->firstItem() + $loop->index }}
                                </td>


                                {{-- ADMIN --}}
                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="admin-avatar">

                                            {{ strtoupper(
                                                substr(
                                                    $admin->name ?? 'A',
                                                    0,
                                                    2
                                                )
                                            ) }}

                                        </div>


                                        <div>

                                            <div class="admin-name">
                                                {{ $admin->name }}
                                            </div>

                                            <div class="admin-email">
                                                {{ $admin->email }}
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- PHONE --}}
                                <td>

                                    <span class="phone-text">
                                        {{ $admin->cell_phone ?? '-' }}
                                    </span>

                                </td>


                                {{-- ROLE --}}
                                <td>

                                    <span class="role-badge">

                                        <i class="bi bi-shield"></i>

                                        Admin

                                    </span>

                                </td>


                                {{-- DATE --}}
                                <td>

                                    <span class="text-muted">

                                        {{ $admin->created_at
                                            ? $admin->created_at->format('d M Y')
                                            : '-'
                                        }}

                                    </span>

                                </td>


                                {{-- ACTION --}}
                                <td>

                                    <div class="action-group">

                                        <a
                                            href="{{ route(
                                                'admin.admins.edit',
                                                $admin
                                            ) }}"
                                            class="action-btn"
                                            title="Edit"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>


                                        <form
                                            action="{{ route(
                                                'admin.admins.reset-password',
                                                $admin
                                            ) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Reset password Admin ini?'
                                            );"
                                        >

                                            @csrf

                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="action-btn"
                                                title="Reset Password"
                                            >
                                                <i class="bi bi-key"></i>
                                            </button>

                                        </form>


                                        <form
                                            action="{{ route(
                                                'admin.admins.destroy',
                                                $admin
                                            ) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm(
                                                'Yakin ingin menghapus Admin ini?'
                                            );"
                                        >

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="action-btn danger"
                                                title="Hapus"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            @if($admins->hasPages())

                <div class="pagination-wrapper">

                    {{ $admins->links() }}

                </div>

            @endif


        @else

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-person-gear"></i>
                </div>

                <div class="fw-semibold mb-1">
                    Belum ada Admin
                </div>

                <div style="font-size:12px;">
                    Belum ada akun Admin biasa.
                </div>

            </div>

        @endif

    </div>

</div>

@endsection