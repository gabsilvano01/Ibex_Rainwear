@extends('admin.layouts.app')

@section('title', 'Detail Agen')

@section('content')

<style>

    .agent-show-page {
        max-width: 1150px;
        margin: 0 auto;
    }

    .agent-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .agent-profile {
        padding: 28px;
    }

    .agent-avatar {
        width: 84px;
        height: 84px;
        border-radius: 18px;
        background: #111;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .agent-name {
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .agent-email {
        color: #999;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .agent-code {
        display: inline-block;
        background: #f5f5f5;
        border-radius: 6px;
        padding: 5px 9px;
        color: #666;
        font-size: 11px;
        font-weight: 600;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #fff0f0;
        color: #b00000;
    }

    .status-inactive {
        background: #f1f1f1;
        color: #777;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 8px;
        background: #111;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
    }

    .card-header-custom {
        padding: 22px 24px;
        border-bottom: 1px solid #eee;
    }

    .card-title-custom {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
    }

    .card-subtitle-custom {
        margin: 4px 0 0;
        color: #999;
        font-size: 12px;
    }

    .card-body-custom {
        padding: 24px;
    }

    .info-box {
        border: 1px solid #eee;
        border-radius: 11px;
        padding: 17px;
        height: 100%;
        background: #fff;
    }

    .info-label {
        color: #999;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 7px;
    }

    .info-value {
        color: #222;
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }

    .info-muted {
        color: #999;
        font-weight: 400;
    }

    .address-box {
        border: 1px solid #eee;
        border-radius: 11px;
        padding: 18px;
        min-height: 110px;
        background: #fafafa;
    }

    .address-text {
        color: #444;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-line;
    }

    .system-item {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 13px 0;
        border-bottom: 1px solid #eee;
    }

    .system-item:last-child {
        border-bottom: 0;
    }

    .system-label {
        color: #999;
        font-size: 12px;
    }

    .system-value {
        color: #222;
        font-size: 12px;
        font-weight: 600;
        text-align: right;
    }

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-ibex:hover {
        background: #8f0000;
        color: #fff;
    }

    .btn-light-ibex {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-light-ibex:hover {
        background: #f7f7f7;
        color: #333;
    }

    @media (max-width: 768px) {

        .agent-profile {
            padding: 20px;
        }

        .agent-name {
            font-size: 21px;
        }

        .card-body-custom {
            padding: 18px;
        }

    }

</style>


<div class="agent-show-page">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Detail Agen
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Informasi lengkap akun Agen IBEX Rainwear.
            </p>

        </div>


        <div class="d-flex gap-2">

            <a
                href="{{ route('admin.agents.index') }}"
                class="btn btn-light-ibex"
            >

                <i class="bi bi-arrow-left me-1"></i>

                Kembali

            </a>


            <a
                href="{{ route('admin.agents.edit', $agent) }}"
                class="btn btn-ibex"
            >

                <i class="bi bi-pencil me-1"></i>

                Edit Agen

            </a>

        </div>

    </div>



    {{-- =========================================================
         PROFILE
    ========================================================== --}}

    <div class="agent-card">

        <div class="agent-profile">

            <div class="d-flex align-items-center justify-content-between gap-4">

                <div class="d-flex align-items-center gap-3">

                    <div class="agent-avatar">

                        {{ strtoupper(
                            substr(
                                $agent->user->name ?? 'A',
                                0,
                                1
                            )
                        ) }}

                    </div>


                    <div>

                        <h1 class="agent-name">

                            {{ $agent->user->name ?? '-' }}

                        </h1>


                        <div class="agent-email">

                            {{ $agent->user->email ?? '-' }}

                        </div>


                        <div class="agent-code">

                            {{ $agent->agent_code }}

                        </div>

                    </div>

                </div>


                <div class="d-flex align-items-center gap-2">

                    @if($agent->status)

                        <span class="status-badge status-active">

                            Aktif

                        </span>

                    @else

                        <span class="status-badge status-inactive">

                            Nonaktif

                        </span>

                    @endif


                    <span class="role-badge">

                        AGENT

                    </span>

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         DATA AGEN
    ========================================================== --}}

    <div class="agent-card">

        <div class="card-header-custom">

            <h5 class="card-title-custom">
                Data Agen
            </h5>

            <p class="card-subtitle-custom">
                Informasi akun dan toko Agen.
            </p>

        </div>


        <div class="card-body-custom">

            <div class="row g-3">


                {{-- NAMA AGEN --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Nama Agen
                        </div>

                        <div class="info-value">

                            {{ $agent->user->name ?? '-' }}

                        </div>

                    </div>

                </div>



                {{-- EMAIL --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Email
                        </div>

                        <div class="info-value">

                            {{ $agent->user->email ?? '-' }}

                        </div>

                    </div>

                </div>



                {{-- NOMOR HP --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Nomor HP
                        </div>

                        <div class="info-value">

                            {{ $agent->user->phone ?? '-' }}

                        </div>

                    </div>

                </div>



                {{-- KODE AGEN --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Kode Agen
                        </div>

                        <div class="info-value">

                            {{ $agent->agent_code }}

                        </div>

                    </div>

                </div>



                {{-- NAMA TOKO --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Nama Toko
                        </div>

                        <div class="info-value">

                            @if($agent->store_name)

                                {{ $agent->store_name }}

                            @else

                                <span class="info-muted">
                                    Belum diisi
                                </span>

                            @endif

                        </div>

                    </div>

                </div>



                {{-- STATUS --}}

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Status Akun
                        </div>

                        <div class="info-value">

                            @if($agent->status)

                                <span class="status-badge status-active">
                                    Aktif
                                </span>

                            @else

                                <span class="status-badge status-inactive">
                                    Nonaktif
                                </span>

                            @endif

                        </div>

                    </div>

                </div>



                {{-- ALAMAT TOKO --}}

                <div class="col-12">

                    <div class="info-label">
                        Alamat Toko
                    </div>

                    <div class="address-box">

                        @if($agent->store_address)

                            <div class="address-text">

                                {{ $agent->store_address }}

                            </div>

                        @else

                            <div class="address-text info-muted">

                                Belum ada alamat toko.

                            </div>

                        @endif

                    </div>

                </div>


            </div>

        </div>

    </div>



    {{-- =========================================================
         INFORMASI SISTEM
    ========================================================== --}}

    <div class="agent-card">

        <div class="card-header-custom">

            <h5 class="card-title-custom">
                Informasi Sistem
            </h5>

            <p class="card-subtitle-custom">
                Data otomatis dari sistem IBEX Rainwear.
            </p>

        </div>


        <div class="card-body-custom">

            <div class="system-item">

                <div class="system-label">
                    ID Agen
                </div>

                <div class="system-value">
                    #{{ $agent->id }}
                </div>

            </div>


            <div class="system-item">

                <div class="system-label">
                    User ID
                </div>

                <div class="system-value">
                    #{{ $agent->user_id }}
                </div>

            </div>


            <div class="system-item">

                <div class="system-label">
                    Role
                </div>

                <div class="system-value">
                    {{ $agent->user->role ?? 'agent' }}
                </div>

            </div>


            <div class="system-item">

                <div class="system-label">
                    Tanggal Terdaftar
                </div>

                <div class="system-value">

                    @if($agent->registered_date)

                        {{ $agent->registered_date->format('d M Y, H:i') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            <div class="system-item">

                <div class="system-label">
                    Dibuat
                </div>

                <div class="system-value">

                    @if($agent->created_at)

                        {{ $agent->created_at->format('d M Y, H:i') }}

                    @else

                        -

                    @endif

                </div>

            </div>


            <div class="system-item">

                <div class="system-label">
                    Terakhir Diperbarui
                </div>

                <div class="system-value">

                    @if($agent->updated_at)

                        {{ $agent->updated_at->format('d M Y, H:i') }}

                    @else

                        -

                    @endif

                </div>

            </div>

        </div>

    </div>



    {{-- =========================================================
         BOTTOM ACTION
    ========================================================== --}}

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a
            href="{{ route('admin.agents.index') }}"
            class="btn btn-light-ibex"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Kembali ke Daftar

        </a>


        <a
            href="{{ route('admin.agents.edit', $agent) }}"
            class="btn btn-ibex"
        >

            <i class="bi bi-pencil me-1"></i>

            Edit Agen

        </a>

    </div>


</div>

@endsection