@extends('admin.layouts.app')

@section('title', 'Tambah Mitra')

@section('content')

<style>

    .agent-form-page {
        max-width: 1100px;
        margin: 0 auto;
        color: #111;
    }

    .agent-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }

    .agent-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid #eee;
    }

    .agent-card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }

    .agent-card-subtitle {
        margin: 4px 0 0;
        color: #999;
        font-size: 12px;
    }

    .agent-card-body {
        padding: 22px;
    }

    .section-number {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 5px;
        background: #f4f4f4;
        color: #777;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #333;
        margin-bottom: 7px;
    }

    .required {
        color: #b00000;
    }

    .form-control,
    .form-select {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #b00000;
    }

    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }

    .form-text {
        color: #999;
        font-size: 11px;
        margin-top: 5px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-control {
        padding-right: 42px;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: #888;
        cursor: pointer;
        padding: 0;
    }

    .password-toggle:hover {
        color: #111;
    }

    .agent-info {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 9px;
        padding: 14px;
        margin-bottom: 20px;
    }

    .agent-info-title {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .agent-info-text {
        color: #777;
        font-size: 11px;
        line-height: 1.6;
        margin: 0;
    }

    .status-box {
        border: 1px solid #eee;
        border-radius: 9px;
        padding: 14px;
        background: #fff;
        height: 100%;
    }

    .status-title {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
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
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-light-ibex:hover {
        background: #f7f7f7;
        color: #333;
    }

    .password-match {
        font-size: 11px;
        margin-top: 5px;
    }

    .password-match.ok {
        color: #198754;
    }

    .password-match.error {
        color: #b00000;
    }

    @media (max-width: 768px) {

        .agent-form-page {
            max-width: 100%;
        }

        .agent-card-body {
            padding: 16px;
        }

        .agent-card-header {
            padding: 16px;
        }

    }

</style>


<div class="agent-form-page">

    {{-- HEADER --}}

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Tambah Mitra
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Buat akun Mitra baru dari panel admin.
            </p>

        </div>

        <a
            href="{{ route('admin.agents.index') }}"
            class="btn btn-light-ibex"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>


    {{-- ERROR --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4">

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


    {{-- INFO --}}

    <div class="agent-info">

        <div class="agent-info-title">

            <i class="bi bi-info-circle me-1"></i>

            Informasi Akun Mitra

        </div>

        <p class="agent-info-text">

            Akun yang dibuat dari halaman ini otomatis memiliki
            role <strong>agent</strong>. Setelah berhasil dibuat,
            Mitra dapat login menggunakan email dan password
            yang telah ditentukan.

        </p>

    </div>


    {{-- FORM --}}

    <form
        action="{{ route('admin.agents.store') }}"
        method="POST"
        autocomplete="off"
        id="agentCreateForm"
    >

        @csrf


        {{-- =====================================================
             01 INFORMASI AKUN
        ====================================================== --}}

        <div class="agent-card">

            <div class="agent-card-header">

                <span class="section-number">
                    01
                </span>

                <h5 class="agent-card-title">
                    Informasi Akun
                </h5>

                <p class="agent-card-subtitle">
                    Data yang digunakan Mitra untuk login.
                </p>

            </div>


            <div class="agent-card-body">

                <div class="row g-3">


                    {{-- NAMA MITRA --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Nama Mitra

                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Contoh: Budi Santoso"
                            autocomplete="name"
                            required
                        >

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- EMAIL --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Email

                            <span class="required">*</span>

                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="mitra@email.com"
                            autocomplete="email"
                            required
                        >

                        <div class="form-text">
                            Email digunakan untuk login ke website.
                        </div>

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- HP --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Nomor HP
                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="form-control @error('phone') is-invalid @enderror"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                        >

                        @error('phone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- STATUS --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Status

                            <span class="required">*</span>

                        </label>

                        <select
                            name="status"
                            class="form-select @error('status') is-invalid @enderror"
                            required
                        >

                            <option
                                value="1"
                                {{ old('status', '1') == '1' ? 'selected' : '' }}
                            >
                                Aktif
                            </option>

                            <option
                                value="0"
                                {{ old('status') === '0' ? 'selected' : '' }}
                            >
                                Nonaktif
                            </option>

                        </select>

                        @error('status')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- PASSWORD --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Password

                            <span class="required">*</span>

                        </label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword(
                                    'password',
                                    'passwordIcon'
                                )"
                            >

                                <i
                                    class="bi bi-eye"
                                    id="passwordIcon"
                                ></i>

                            </button>

                        </div>

                        <div class="form-text">
                            Minimal 8 karakter.
                        </div>

                        @error('password')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- KONFIRMASI PASSWORD --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Konfirmasi Password

                            <span class="required">*</span>

                        </label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                onclick="togglePassword(
                                    'password_confirmation',
                                    'confirmationIcon'
                                )"
                            >

                                <i
                                    class="bi bi-eye"
                                    id="confirmationIcon"
                                ></i>

                            </button>

                        </div>

                        <div
                            id="passwordMatchMessage"
                            class="password-match"
                        ></div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             02 DATA TOKO
        ====================================================== --}}

        <div class="agent-card">

            <div class="agent-card-header">

                <span class="section-number">
                    02
                </span>

                <h5 class="agent-card-title">
                    Data Toko Mitra
                </h5>

                <p class="agent-card-subtitle">
                    Informasi toko yang dimiliki oleh Mitra.
                </p>

            </div>


            <div class="agent-card-body">

                <div class="row g-3">


                    {{-- NAMA TOKO --}}

                    <div class="col-12">

                        <label class="form-label">

                            Nama Toko

                            <span class="required">*</span>

                        </label>

                        <input
                            type="text"
                            name="store_name"
                            id="store_name"
                            value="{{ old('store_name') }}"
                            class="form-control @error('store_name') is-invalid @enderror"
                            placeholder="Contoh: Toko Budi"
                            required
                        >

                        @error('store_name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ALAMAT TOKO --}}

                    <div class="col-12">

                        <label class="form-label">
                            Alamat Toko
                        </label>

                        <textarea
                            name="store_address"
                            class="form-control @error('store_address') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap toko..."
                        >{{ old('store_address') }}</textarea>

                        @error('store_address')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>

            </div>

        </div>


        {{-- =====================================================
             03 FASILITAS MITRA
        ====================================================== --}}

        <div class="agent-card">

            <div class="agent-card-header">

                <span class="section-number">
                    03
                </span>

                <h5 class="agent-card-title">
                    Fasilitas Mitra
                </h5>

                <p class="agent-card-subtitle">
                    Hak akun Mitra dalam sistem IBEX Rainwear.
                </p>

            </div>


            <div class="agent-card-body">

                <div class="row g-3">


                    <div class="col-md-6">

                        <div class="status-box">

                            <div class="status-title">

                                <i class="bi bi-tag me-1"></i>

                                Harga Mitra

                            </div>

                            <div
                                class="text-muted"
                                style="font-size:12px; line-height:1.6;"
                            >

                                Mitra akan menggunakan
                                <strong>Harga Mitra</strong>
                                yang telah diatur pada produk.

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="status-box">

                            <div class="status-title">

                                <i class="bi bi-cart-check me-1"></i>

                                Promo Mitra

                            </div>

                            <div
                                class="text-muted"
                                style="font-size:12px; line-height:1.6;"
                            >

                                Mitra dapat menggunakan promo yang
                                memang diperuntukkan bagi Mitra.

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </div>


        {{-- ACTION --}}

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a
                href="{{ route('admin.agents.index') }}"
                class="btn btn-light-ibex"
            >

                <i class="bi bi-x-lg me-1"></i>

                Batal

            </a>

            <button
                type="submit"
                class="btn btn-ibex"
            >

                <i class="bi bi-person-plus me-1"></i>

                Buat Akun Mitra

            </button>

        </div>


    </form>

</div>


<script>

    function togglePassword(inputId, iconId)
    {
        const input =
            document.getElementById(inputId);

        const icon =
            document.getElementById(iconId);

        if (!input || !icon) {
            return;
        }

        if (input.type === 'password') {

            input.type = 'text';

            icon.classList.remove(
                'bi-eye'
            );

            icon.classList.add(
                'bi-eye-slash'
            );

        } else {

            input.type = 'password';

            icon.classList.remove(
                'bi-eye-slash'
            );

            icon.classList.add(
                'bi-eye'
            );
        }
    }


    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const password =
                document.getElementById(
                    'password'
                );

            const confirmation =
                document.getElementById(
                    'password_confirmation'
                );

            const message =
                document.getElementById(
                    'passwordMatchMessage'
                );

            const form =
                document.getElementById(
                    'agentCreateForm'
                );


            function checkPassword()
            {
                if (
                    !password.value &&
                    !confirmation.value
                ) {

                    message.textContent = '';

                    message.className =
                        'password-match';

                    return;
                }


                if (
                    password.value ===
                    confirmation.value
                ) {

                    message.textContent =
                        'Password cocok.';

                    message.className =
                        'password-match ok';

                } else {

                    message.textContent =
                        'Password belum sama.';

                    message.className =
                        'password-match error';
                }
            }


            password.addEventListener(
                'input',
                checkPassword
            );

            confirmation.addEventListener(
                'input',
                checkPassword
            );


            form.addEventListener(
                'submit',
                function (event) {

                    if (
                        password.value.length < 8
                    ) {

                        event.preventDefault();

                        alert(
                            'Password minimal 8 karakter.'
                        );

                        password.focus();

                        return;
                    }


                    if (
                        password.value !==
                        confirmation.value
                    ) {

                        event.preventDefault();

                        alert(
                            'Password dan Konfirmasi Password harus sama.'
                        );

                        confirmation.focus();

                        return;
                    }


                    const storeName =
                        document.getElementById(
                            'store_name'
                        );


                    if (
                        !storeName ||
                        storeName.value.trim() === ''
                    ) {

                        event.preventDefault();

                        alert(
                            'Nama Toko wajib diisi.'
                        );

                        storeName.focus();

                        return;
                    }

                }
            );

        }
    );

</script>

@endsection