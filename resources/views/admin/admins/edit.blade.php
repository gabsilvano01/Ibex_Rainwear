@extends('admin.layouts.app')

@section('title', 'Edit Admin')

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

    .admin-id {
        font-size: 11px;
        color: #999;
        margin-top: 4px;
    }

    /* PASSWORD SHOW / HIDE */
    .password-toggle-wrapper {
        position: relative;
        width: 100%;
    }

    .password-toggle-input {
        padding-right: 45px !important;
    }

    .password-toggle-btn {
        position: absolute;
        top: 50%;
        right: 13px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #777;
        cursor: pointer;
        padding: 5px;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
    }

    .password-toggle-btn:hover {
        color: #b00000;
    }

    .password-toggle-btn:focus {
        outline: none;
        box-shadow: none;
    }
</style>

<div class="admin-form-page">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                Edit Admin
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Perbarui informasi akun Admin.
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
                {{ $admin->name }}
            </h5>

            <div class="admin-id">
                Admin ID #{{ $admin->id }}
            </div>
        </div>

        <div class="form-card-body">

            {{-- INFORMASI PASSWORD --}}
            <div class="info-box">
                <div class="info-title">
                    <i class="bi bi-info-circle me-1"></i>
                    Informasi Password
                </div>

                <p class="info-text">
                    Kosongkan password jika tidak ingin mengubah
                    password Admin.
                </p>
            </div>

            {{-- FORM EDIT ADMIN --}}
            <form
                action="{{ route('admin.admins.update', $admin) }}"
                method="POST"
            >
                @csrf
                @method('PUT')

                {{-- NAMA --}}
                <div class="mb-3">
                    <label class="form-label" for="admin-name">
                        Nama Admin
                    </label>

                    <input
                        type="text"
                        id="admin-name"
                        name="name"
                        class="form-control"
                        value="{{ old('name', $admin->name) }}"
                        required
                    >
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label" for="admin-email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="admin-email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $admin->email) }}"
                        required
                    >
                </div>

                {{-- NOMOR HP --}}
                <div class="mb-3">
                    <label class="form-label" for="admin-phone">
                        Nomor HP
                    </label>

                    <input
                        type="text"
                        id="admin-phone"
                        name="cell_phone"
                        class="form-control"
                        value="{{ old('cell_phone', $admin->cell_phone) }}"
                        placeholder="08xxxxxxxxxx"
                    >
                </div>

                {{-- PASSWORD --}}
                <div class="row">

                    {{-- PASSWORD BARU --}}
                    <div class="col-md-6 mb-3">
                        <label
                            class="form-label"
                            for="admin-password"
                        >
                            Password Baru
                        </label>

                        <div class="password-toggle-wrapper">
                            <input
                                type="password"
                                id="admin-password"
                                name="password"
                                class="form-control password-toggle-input"
                                placeholder="Kosongkan jika tidak diubah"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="password-toggle-btn"
                                data-target="admin-password"
                                aria-label="Tampilkan password"
                                title="Tampilkan password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="col-md-6 mb-3">
                        <label
                            class="form-label"
                            for="admin-password-confirmation"
                        >
                            Konfirmasi Password
                        </label>

                        <div class="password-toggle-wrapper">
                            <input
                                type="password"
                                id="admin-password-confirmation"
                                name="password_confirmation"
                                class="form-control password-toggle-input"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                            >

                            <button
                                type="button"
                                class="password-toggle-btn"
                                data-target="admin-password-confirmation"
                                aria-label="Tampilkan password"
                                title="Tampilkan password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                </div>

                {{-- ROLE --}}
                <div class="mb-3">
                    <label class="form-label">
                        Role
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="Admin"
                        readonly
                    >
                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-end gap-2 mt-3">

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
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.password-toggle-btn').forEach(function (button) {

        button.addEventListener('click', function () {

            const targetId = this.dataset.target;
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (!passwordInput || !icon) {
                return;
            }

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !isHidden);
            icon.classList.toggle('bi-eye-slash', isHidden);

            this.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            this.setAttribute(
                'title',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });

    });

});
</script>

@endsection
