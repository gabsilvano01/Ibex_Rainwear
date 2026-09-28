@extends('admin.layouts.app')

@section('title', 'Agents')

@section('content')

<style>

    .agents-page {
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

    .filter-select {
        border: 1px solid #ddd;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 13px;
        background: #fff;
        min-width: 170px;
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

    .agent-table-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        overflow: hidden;
    }

    .agent-table-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .agent-table-title {
        font-size: 17px;
        font-weight: 700;
        margin: 0;
    }

    .agent-count {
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

    .agent-avatar {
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

    .agent-name {
        font-weight: 700;
        color: #222;
        margin-bottom: 2px;
    }

    .agent-email {
        color: #999;
        font-size: 11px;
    }

    .agent-code {
        display: inline-block;
        background: #f5f5f5;
        color: #333;
        border-radius: 6px;
        padding: 6px 9px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .3px;
    }

    .store-name {
        font-weight: 600;
        color: #333;
    }

    .store-address {
        color: #999;
        font-size: 11px;
        margin-top: 2px;
        max-width: 180px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .phone-text {
        color: #444;
        font-size: 12px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-active {
        background: #eaf9f0;
        color: #16834b;
    }

    .status-inactive {
        background: #f1f1f1;
        color: #777;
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
            min-width: 900px;
        }

    }

</style>


<div class="agents-page">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Agents
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Kelola data dan akun Agen IBEX Rainwear.
            </p>

        </div>


        <a
            href="{{ route('admin.agents.create') }}"
            class="btn btn-add"
        >

            <i class="bi bi-plus-lg me-1"></i>

            Tambah Agent

        </a>

    </div>



    {{-- =========================================================
         STATISTICS
    ========================================================== --}}

    <div class="row g-3 mb-4">


        {{-- TOTAL --}}

        <div class="col-md-4">

            <div class="stat-card">

                <div class="d-flex align-items-center gap-3">

                    <div class="stat-icon">

                        <i class="bi bi-people"></i>

                    </div>

                    <div>

                        <div class="stat-title">
                            Total Agents
                        </div>

                        <div class="stat-number">
                            {{ $totalAgents }}
                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- ACTIVE --}}

        <div class="col-md-4">

            <div class="stat-card">

                <div class="d-flex align-items-center gap-3">

                    <div
                        class="stat-icon"
                        style="background:#fff0f0;color:#b00000;"
                    >

                        <i class="bi bi-person-check"></i>

                    </div>

                    <div>

                        <div class="stat-title">
                            Active Agents
                        </div>

                        <div class="stat-number">
                            {{ $activeAgents }}
                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- INACTIVE --}}

        <div class="col-md-4">

            <div class="stat-card">

                <div class="d-flex align-items-center gap-3">

                    <div class="stat-icon">

                        <i class="bi bi-person-x"></i>

                    </div>

                    <div>

                        <div class="stat-title">
                            Inactive Agents
                        </div>

                        <div class="stat-number">
                            {{ $inactiveAgents }}
                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>



    {{-- =========================================================
         SUCCESS
    ========================================================== --}}

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif


    {{-- =========================================================
         ERROR
    ========================================================== --}}

    @if(session('error'))

        <div class="alert alert-danger">

            {{ session('error') }}

        </div>

    @endif



    {{-- =========================================================
         SEARCH & FILTER
    ========================================================== --}}

    <div class="toolbar-card mb-4">

        <form
            method="GET"
            action="{{ route('admin.agents.index') }}"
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
                            placeholder="Cari nama, email, kode agen, toko..."
                        >

                    </div>

                </div>


                <div class="col-auto">

                    <select
                        name="status"
                        class="filter-select"
                    >

                        <option value="">
                            Semua Status
                        </option>

                        <option
                            value="1"
                            {{ request('status') === '1' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="0"
                            {{ request('status') === '0' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>

                    </select>

                </div>


                <div class="col-auto">

                    <button
                        type="submit"
                        class="btn-filter"
                    >

                        <i class="bi bi-funnel me-1"></i>

                        Filter

                    </button>

                </div>

            </div>

        </form>

    </div>



    {{-- =========================================================
         TABLE
    ========================================================== --}}

    <div class="agent-table-card">


        <div class="agent-table-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h5 class="agent-table-title">
                        Daftar Agent
                    </h5>

                </div>


                <div class="agent-count">

                    {{ $agents->total() }} agent

                </div>

            </div>

        </div>



        @if($agents->count())


            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th style="width:50px;">
                                #
                            </th>

                            <th>
                                AGENT
                            </th>

                            <th>
                                KODE AGEN
                            </th>

                            <th>
                                TOKO
                            </th>

                            <th>
                                NO. HP
                            </th>

                            <th>
                                STATUS
                            </th>

                            <th>
                                ACTION
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($agents as $agent)

                            <tr>


                                {{-- NUMBER --}}

                                <td>

                                    {{ $agents->firstItem() + $loop->index }}

                                </td>



                                {{-- AGENT --}}

                                <td>

                                    <div class="d-flex align-items-center gap-3">

                                        <div class="agent-avatar">

                                            {{ strtoupper(
                                                substr(
                                                    $agent->user->name ?? 'A',
                                                    0,
                                                    2
                                                )
                                            ) }}

                                        </div>


                                        <div>

                                            <div class="agent-name">

                                                {{ $agent->user->name ?? '-' }}

                                            </div>

                                            <div class="agent-email">

                                                {{ $agent->user->email ?? '-' }}

                                            </div>

                                        </div>

                                    </div>

                                </td>



                                {{-- AGENT CODE --}}

                                <td>

                                    <span class="agent-code">

                                        {{ $agent->agent_code }}

                                    </span>

                                </td>



                                {{-- TOKO --}}

                                <td>

                                    <div class="store-name">

                                        {{ $agent->store_name ?: '-' }}

                                    </div>


                                    @if($agent->store_address)

                                        <div class="store-address">

                                            {{ $agent->store_address }}

                                        </div>

                                    @endif

                                </td>



                                {{-- PHONE --}}

                                <td>

                                    <span class="phone-text">

                                        {{ $agent->user->phone ?? '-' }}

                                    </span>

                                </td>



                                {{-- STATUS --}}

                                <td>

                                    @if($agent->status)

                                        <span class="status-badge status-active">

                                            <span>●</span>

                                            Active

                                        </span>

                                    @else

                                        <span class="status-badge status-inactive">

                                            <span>●</span>

                                            Inactive

                                        </span>

                                    @endif

                                </td>



                                {{-- ACTION --}}

                                <td>

                                    <div class="action-group">


                                        {{-- DETAIL --}}

                                        <a
                                            href="{{ route('admin.agents.show', $agent) }}"
                                            class="action-btn"
                                            title="Detail"
                                        >

                                            <i class="bi bi-eye"></i>

                                        </a>



                                        {{-- EDIT --}}

                                        <a
                                            href="{{ route('admin.agents.edit', $agent) }}"
                                            class="action-btn"
                                            title="Edit"
                                        >

                                            <i class="bi bi-pencil"></i>

                                        </a>



                                        {{-- RESET PASSWORD --}}

                                        <form
                                            action="{{ route('admin.agents.reset-password', $agent) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Reset password Agen ini?');"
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



                                        {{-- DELETE --}}

                                        <form
                                            action="{{ route('admin.agents.destroy', $agent) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus Agen ini?');"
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


            {{-- PAGINATION --}}

            @if($agents->hasPages())

                <div class="pagination-wrapper">

                    {{ $agents->links() }}

                </div>

            @endif


        @else


            {{-- EMPTY --}}

            <div class="empty-state">

                <div class="empty-icon">

                    <i class="bi bi-people"></i>

                </div>

                <div class="fw-semibold mb-1">

                    Belum ada Agen

                </div>

                <div style="font-size:12px;">

                    Belum ada akun Agen yang terdaftar.

                </div>

            </div>


        @endif


    </div>


</div>

@endsection