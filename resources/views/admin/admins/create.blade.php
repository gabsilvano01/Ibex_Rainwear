@extends('admin.layouts.app')

@section('title', 'Tambah Admin')

@section('content')

<style>

    .admin-form-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 15px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 22px;
        border-bottom: 1px solid #eee;
    }

    .form-card-body {
        padding: 24px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 700;
        color: #444;
        margin-bottom: 7px;
    }

    .form-control {
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 13px;
    }

    .form-control:focus {
        border-color: #b00000;
        box-shadow: none;
    }

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-ibex:hover {
        background: #900000;
        color: #fff;
    }

    .btn-light-ibex {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-light-ibex:hover {
        background: #f7f7f7;
        color: #333;
    }

    .info-box {
        background: #f8f8f8;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 22px;
    }

    .info-title {
        font-size: 12px;
        font-weight: 700;
        color: #222;
        margin-bottom: 5px;
    }

    .info-text {
        font-size: 12px;
        color: #777;
        margin: 0;
        line-height: 1.6;
    }

</style>


<div class="admin-form-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Tambah Admin
            </h4>

            <p
                class="text-muted mb-0"
                style="font-size:13px;"
            >
                Buat akun Admin biasa untuk panel IBEX Rainwear.
            </p>

        </div>


        <a
            href="{{ route('admin.admins.index') }}"
            class="btn btn-light-ibex"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- VALIDATION --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <div class="fw-semibold mb-1">
                Data belum dapat disimpan.
            </div>

            <ul class="mb-0 ps-3">

                @foreach($errors->all() as $error)

                    <li style="font-size:13px;">
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="form-card">

        <div class="form-card-header">

            <h5 class="fw-bold mb-1">
                Informasi Admin
            </h5>

            <p
                class="text-muted mb-0"
                style="font-size:12px;"
            >
                Semua akun yang dibuat di sini otomatis memiliki role Admin.
            </p>

        </div>


        <div class="form-card-body">

            <div class="info-box">

                <div class="info-title">
                    <i class="bi bi-shield-check me-1"></i>
                    Hak Akses Admin
                </div>

                <p class="info-text">
                    Admin biasa dapat mengakses Dashboard, Products,
                    Orders, dan Contact. Pengelolaan Agen dan akun Admin
                    hanya dapat dilakukan oleh Super Admin.
                </p>

            </div>


            <form
                action="{{ route('admin.admins.store') }}"
                method="POST"
            >

                @csrf


                {{-- NAMA --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nama Admin
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama admin"
                        required
                    >

                </div>


                {{-- EMAIL --}}
                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="admin@ibexrainwear.com"
                        required
                    >

                </div>


                {{-- PHONE --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        name="cell_phone"
                        class="form-control"
                        value="{{ old('cell_phone') }}"
                        placeholder="08xxxxxxxxxx"
                    >

                </div>


                <div class="row">

                    {{-- PASSWORD --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Minimal 8 karakter"
                            required
                        >

                    </div>


                    {{-- CONFIRM PASSWORD --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            required
                        >

                    </div>

                </div>


                {{-- BUTTON --}}
                <div
                    class="d-flex justify-content-end gap-2 mt-3"
                >

                    <a
                        href="{{ route('admin.admins.index') }}"
                        class="btn btn-light-ibex"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-ibex"
                    >
                        <i class="bi bi-person-plus me-1"></i>
                        Buat Admin
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection