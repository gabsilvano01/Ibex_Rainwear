@extends('layouts.app')

@section('content')

<section class="ibex-register">

    <div class="ibex-register-box">

        {{-- =====================================================
             BAGIAN KIRI - GAMBAR + INFORMASI
        ====================================================== --}}

        <div class="ibex-register-left">

            {{-- GAMBAR BACKGROUND --}}
            <img
                src="{{ asset('images/register.png') }}"
                alt="IBEX Rainwear"
                class="ibex-register-image"
            >

            {{-- ISI DI ATAS GAMBAR --}}
            <div class="ibex-register-left-content">

                <span class="ibex-register-eyebrow">
                    IBEX RAINWEAR
                </span>

                <h1>
                    GABUNG MENJADI<br>
                    MEMBER IBEX
                </h1>

                <p class="ibex-register-intro">
                    Buat akun Member IBEX dan nikmati berbagai
                    keuntungan, penawaran khusus, serta pengalaman
                    belanja yang lebih mudah.
                </p>

                <div class="ibex-register-benefits">

                    {{-- BENEFIT 01 --}}
                    <div class="ibex-benefit">

                        <span class="ibex-benefit-number">
                            01
                        </span>

                        <div>
                            <h3>
                                MEMBER IBEX
                            </h3>

                            <p>
                                Bergabung dan menjadi bagian
                                dari Member IBEX Rainwear.
                            </p>
                        </div>

                    </div>


                    {{-- BENEFIT 02 --}}
                    <div class="ibex-benefit">

                        <span class="ibex-benefit-number">
                            02
                        </span>

                        <div>
                            <h3>
                                PENAWARAN KHUSUS
                            </h3>

                            <p>
                                Dapatkan akses promo dan
                                penawaran khusus untuk member.
                            </p>
                        </div>

                    </div>


                    {{-- BENEFIT 03 --}}
                    <div class="ibex-benefit">

                        <span class="ibex-benefit-number">
                            03
                        </span>

                        <div>
                            <h3>
                                BELANJA LEBIH MUDAH
                            </h3>

                            <p>
                                Kelola akun dan riwayat
                                pesananmu dengan lebih mudah.
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             BAGIAN KANAN - FORM REGISTER
        ====================================================== --}}

        <div class="ibex-register-right">

            {{-- HEADER --}}
            <div class="ibex-register-form-header">

                <span>
                    DAFTAR MEMBER
                </span>

                <h2>
                    BUAT AKUN
                </h2>

                <p>
                    Lengkapi data di bawah untuk membuat
                    akun Member IBEX.
                </p>

            </div>


            {{-- =================================================
                 SUCCESS MESSAGE
            ================================================== --}}

            @if (session('success'))

                <div class="ibex-register-alert success">
                    {{ session('success') }}
                </div>

            @endif


            {{-- =================================================
                 ERROR MESSAGE
            ================================================== --}}

            @if (session('error'))

                <div class="ibex-register-alert error">

                    <strong>
                        Pendaftaran gagal.
                    </strong>

                    <p>
                        {{ session('error') }}
                    </p>

                </div>

            @endif


            {{-- =================================================
                 VALIDATION ERROR
            ================================================== --}}

            @if ($errors->any())

                <div class="ibex-register-alert error">

                    <strong>
                        Data belum lengkap.
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

<x-guest-layout>

    <style>
        .register-wrapper {
            width: 100%;
            max-width: 520px;
            margin: 0 auto;
        }

        .register-title {
            font-size: 28px;
            font-weight: 700;
            color: #111;
            margin-bottom: 8px;
        }

        .register-subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 25px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
            color: #666;
            padding: 4px;
        }

        .password-toggle:hover {
            color: #111;
        }

        .password-note {
            margin-top: 10px;
            padding: 12px 14px;
            background: #f7f7f7;
            border-left: 3px solid #111;
            border-radius: 4px;
            font-size: 12px;
            line-height: 1.6;
            color: #555;
        }

        .password-note strong {
            color: #111;
        }

        .password-rules {
            margin: 7px 0 0 18px;
            padding: 0;
        }

        .password-rules li {
            margin-bottom: 2px;
        }

        .register-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .login-link {
            font-size: 13px;
            color: #555;
            text-decoration: underline;
        }

        .login-link:hover {
            color: #111;
        }

        @media (max-width: 640px) {
            .register-wrapper {
                max-width: 100%;
            }

            .register-footer {
                flex-direction: column;
                align-items: stretch;
            }

            .register-footer button {
                width: 100%;
                justify-content: center;
            }

            .login-link {
                text-align: center;
            }
        }
    </style>

    <div class="register-wrapper">

        <!-- TITLE -->
        <div class="mb-6">
            <h1 class="register-title">
                Create Account
            </h1>

            <p class="register-subtitle">
                Daftar untuk menjadi member IBEX Rainwear.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- NAME -->
            <div>
                <x-input-label
                    for="name"
                    :value="__('Name')"
                />

                <x-text-input
                    id="name"
                    class="block mt-1 w-full"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Masukkan nama lengkap"
                />

                <x-input-error
                    :messages="$errors->get('name')"
                    class="mt-2"
                />
            </div>


            <!-- EMAIL -->
            <div class="mt-4">
                <x-input-label
                    for="email"
                    :value="__('Email')"
                />

                <x-text-input
                    id="email"
                    class="block mt-1 w-full"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autocomplete="username"
                    placeholder="contoh@email.com"
                />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />
            </div>


            <!-- PHONE -->
            <div class="mt-4">
                <x-input-label
                    for="phone"
                    :value="__('No. HP')"
                />

                <x-text-input
                    id="phone"
                    class="block mt-1 w-full"
                    type="tel"
                    name="phone"
                    :value="old('phone')"
                    autocomplete="tel"
                    placeholder="08xxxxxxxxxx"
                />

                <x-input-error
                    :messages="$errors->get('phone')"
                    class="mt-2"
                />
            </div>


            <!-- PASSWORD -->
            <div class="mt-4">

                <x-input-label
                    for="password"
                    :value="__('Password')"
                />

                <div class="password-wrapper">

                    <x-text-input
                        id="password"
                        class="block mt-1 w-full"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="Masukkan password"
                    />

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

                <!-- PASSWORD NOTE -->
                <div class="password-note">

                    <strong>Password harus memenuhi:</strong>

                    <ul class="password-rules">
                        <li>Minimal 8 karakter</li>
                        <li>Mengandung huruf besar (A-Z)</li>
                        <li>Mengandung huruf kecil (a-z)</li>
                        <li>Mengandung angka (0-9)</li>
                        <li>Mengandung tanda baca/simbol (!@#$%^&*)</li>
                    </ul>

                </div>

            @endif


            {{-- =================================================
                 REGISTER FORM
            ================================================== --}}

            <form
                action="{{ route('register.store') }}"
                method="POST"
                class="ibex-register-form"
            >

                @csrf


                {{-- REDIRECT --}}
                @if (request()->filled('redirect'))

                    <input
                        type="hidden"
                        name="redirect"
                        value="{{ request('redirect') }}"
                    >

                @endif


                {{-- =================================================
                     NAMA
                ================================================== --}}

                <div class="ibex-form-row">

                    {{-- NAMA DEPAN --}}
                    <div class="ibex-form-group">

                        <label for="first_name">
                            NAMA DEPAN
                        </label>

                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="Masukkan nama depan"
                            autocomplete="given-name"
                            required
                        >

                    </div>


                    {{-- NAMA BELAKANG --}}
                    <div class="ibex-form-group">

                        <label for="last_name">
                            NAMA BELAKANG
                        </label>

                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Masukkan nama belakang"
                            autocomplete="family-name"
                            required
                        >

                    </div>

                </div>


                {{-- =================================================
                     EMAIL
                ================================================== --}}

                <div class="ibex-form-group">

                    <label for="email">
                        ALAMAT EMAIL
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="contoh@email.com"
                        autocomplete="email"
                        required
                    >

                </div>


                {{-- =================================================
                     PHONE + DATE OF BIRTH
                ================================================== --}}

                <div class="ibex-form-row">

                    {{-- NOMOR HANDPHONE --}}
                    <div class="ibex-form-group">

                        <label for="cell_phone">
                            NOMOR HANDPHONE
                        </label>

                        <input
                            type="tel"
                            id="cell_phone"
                            name="cell_phone"
                            value="{{ old('cell_phone') }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                        >

                    </div>


                    {{-- TANGGAL LAHIR --}}
                    <div class="ibex-form-group">

                        <label for="date_of_birth">
                            TANGGAL LAHIR
                        </label>

                        <input
                            type="date"
                            id="date_of_birth"
                            name="date_of_birth"
                            value="{{ old('date_of_birth') }}"
                            autocomplete="bday"
                            required
                        >

                    </div>

                </div>


                {{-- =================================================
                     PASSWORD
                ================================================== --}}

                <div class="ibex-form-row">

                    {{-- PASSWORD --}}
                    <div class="ibex-form-group">

                        <label for="password">
                            KATA SANDI
                        </label>

                        <div class="ibex-password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                                minlength="8"
                            >
                            <button
                                type="button"
                                class="ibex-password-toggle"
                                data-target="password"
                                aria-label="Tampilkan kata sandi"
                                title="Tampilkan kata sandi"
                            >
                                <svg class="ibex-eye-icon eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2 12C3.8 8.2 7.4 6 12 6C16.6 6 20.2 8.2 22 12C20.2 15.8 16.6 18 12 18C7.4 18 3.8 15.8 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <svg class="ibex-eye-icon eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M3 3L21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M10.6 6.2C11.05 6.07 11.52 6 12 6C16.6 6 20.2 8.2 22 12C21.36 13.35 20.42 14.5 19.26 15.4M8.3 8.3C6.1 9.02 4.3 10.42 2 12C3.8 15.8 7.4 18 12 18C13.38 18 14.65 17.78 15.8 17.35" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                        <div class="ibex-password-requirements" id="passwordRequirements" aria-live="polite">
                            <p class="ibex-password-requirements-title">Kata sandi harus memiliki:</p>
                            <div class="ibex-password-rule" data-rule="length"><span class="rule-icon">✓</span><span>Minimal 8 karakter</span></div>
                            <div class="ibex-password-rule" data-rule="uppercase"><span class="rule-icon">✓</span><span>Minimal 1 huruf besar (A-Z)</span></div>
                            <div class="ibex-password-rule" data-rule="lowercase"><span class="rule-icon">✓</span><span>Minimal 1 huruf kecil (a-z)</span></div>
                            <div class="ibex-password-rule" data-rule="number"><span class="rule-icon">✓</span><span>Minimal 1 angka (0-9)</span></div>
                            <div class="ibex-password-rule" data-rule="symbol"><span class="rule-icon">✓</span><span>Minimal 1 tanda baca/simbol (!@#$%)</span></div>
                        </div>

                    </div>


                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="ibex-form-group">

                        <label for="password_confirmation">
                            KONFIRMASI KATA SANDI
                        </label>

                        <div class="ibex-password-wrapper">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                required
                            >
                            <button
                                type="button"
                                class="ibex-password-toggle"
                                data-target="password_confirmation"
                                aria-label="Tampilkan konfirmasi kata sandi"
                                title="Tampilkan konfirmasi kata sandi"
                            >
                                <svg class="ibex-eye-icon eye-open" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M2 12C3.8 8.2 7.4 6 12 6C16.6 6 20.2 8.2 22 12C20.2 15.8 16.6 18 12 18C7.4 18 3.8 15.8 2 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <svg class="ibex-eye-icon eye-closed" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M3 3L21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M10.6 6.2C11.05 6.07 11.52 6 12 6C16.6 6 20.2 8.2 22 12C21.36 13.35 20.42 14.5 19.26 15.4M8.3 8.3C6.1 9.02 4.3 10.42 2 12C3.8 15.8 7.4 18 12 18C13.38 18 14.65 17.78 15.8 17.35" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>

                    </div>

                </div>


                {{-- =================================================
                     PROMO AGREEMENT
                ================================================== --}}

                <label class="ibex-register-checkbox">

                    <input
                        type="checkbox"
                        name="advertisement_agreement"
                        value="1"
                        {{ old('advertisement_agreement') ? 'checked' : '' }}
                    >

                    <span>
                        Saya bersedia menerima informasi promo,
                        produk terbaru, dan penawaran khusus
                        dari IBEX Rainwear.
                    </span>

                </label>


                {{-- =================================================
                     REGISTER BUTTON
                ================================================== --}}

                <button
                    type="submit"
                    class="ibex-register-submit"
                >

                    <span>
                        DAFTAR SEKARANG
                    </span>

                    <span class="arrow">
                        →
                    </span>

                </button>

            </form>


            {{-- =================================================
                 GOOGLE DIVIDER
            ================================================== --}}

            <div class="ibex-register-divider">

                <span></span>

                <small>
                    ATAU
                </small>

                <span></span>
            </div>


            <!-- CONFIRM PASSWORD -->
            <div class="mt-4">

                <x-input-label
                    for="password_confirmation"
                    :value="__('Confirm Password')"
                />

                <div class="password-wrapper">

                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                    />

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan password"
                    >
                        👁
                    </button>

                </div>

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="mt-2"
                />

            </div>


            {{-- =================================================
                 GOOGLE REGISTER
            ================================================== --}}

            <a
                href="{{ route('google.redirect', [
                    'redirect' => request('redirect')
                ]) }}"
                class="ibex-google-register-button"
            >

                <span class="ibex-google-register-icon">

                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >

                        <path
                            fill="#4285F4"
                            d="M21.35 12.27c0-.71-.06-1.39-.18-2.05H12v3.88h5.24a4.48 4.48 0 0 1-1.94 2.94v2.45h3.14c1.84-1.69 2.91-4.18 2.91-7.22z"
                        />

                        <path
                            fill="#34A853"
                            d="M12 21.5c2.63 0 4.84-.87 6.45-2.35l-3.14-2.45c-.87.58-1.98.93-3.31.93-2.55 0-4.71-1.72-5.49-4.04H3.26v2.53A9.74 9.74 0 0 0 12 21.5z"
                        />

                        <path
                            fill="#FBBC05"
                            d="M6.51 13.59A5.86 5.86 0 0 1 6.2 12c0-.55.09-1.09.31-1.59V7.88H3.26A9.74 9.74 0 0 0 2.25 12c0 1.57.38 3.05 1.01 4.12l3.25-2.53z"
                        />

                        <path
                            fill="#EA4335"
                            d="M12 6.37c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.84 3.48 14.63 2.5 12 2.5a9.74 9.74 0 0 0-8.74 5.38l3.25 2.53 3.25 2.53c.77-1.79 2.93-3.51 5.49-3.51z"
                        />

                    </svg>

                </span>

                <span>
                    Daftar dengan Google
                </span>

            </a>


            {{-- =================================================
                 LOGIN
            ================================================== --}}

            <div class="ibex-register-login">

                <span>
                    Sudah memiliki akun?
                </span>

                <a
                    href="{{ route('login', [
                        'redirect' => request('redirect')
                    ]) }}"
                >
                    MASUK
                </a>

            </div>


        </div>

    </div>

</section>


{{-- ================================================================
     PASSWORD UI - SHOW/HIDE + REALTIME PASSWORD REQUIREMENTS
================================================================= --}}
<style>
    .ibex-password-wrapper {
        position: relative;
        width: 100%;
    }

    .ibex-password-wrapper input {
        width: 100%;
        padding-right: 52px !important;
    }

    .ibex-password-toggle {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: transparent;
        color: #777;
        cursor: pointer;
        padding: 0;
        border-radius: 8px;
        transition: color .2s ease, background .2s ease;
        z-index: 2;
    }

    .ibex-password-toggle:hover {
        color: #111;
        background: #f3f3f3;
    }

    .ibex-password-toggle:focus-visible {
        outline: 2px solid #e31b23;
        outline-offset: 2px;
    }

    .ibex-eye-icon.eye-closed {
        display: none;
    }

    .ibex-password-toggle.is-visible .eye-open {
        display: none;
    }

    .ibex-password-toggle.is-visible .eye-closed {
        display: block;
    }

    .ibex-password-requirements {
        margin-top: 9px;
        padding: 10px 12px;
        border: 1px solid #e7e7e7;
        border-radius: 8px;
        background: #fafafa;
        font-size: 11px;
        line-height: 1.5;
    }

    .ibex-password-requirements-title {
        margin: 0 0 5px;
        font-weight: 700;
        color: #333;
        font-size: 11px;
    }

    .ibex-password-rule {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 3px 0;
        color: #777;
        transition: color .2s ease;
    }

    .ibex-password-rule .rule-icon {
        width: 15px;
        height: 15px;
        flex: 0 0 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #bbb;
        border-radius: 50%;
        color: transparent;
        font-size: 9px;
        font-weight: 800;
        transition: all .2s ease;
    }

    .ibex-password-rule.valid {
        color: #16803c;
    }

    .ibex-password-rule.valid .rule-icon {
        border-color: #16803c;
        background: #16803c;
        color: #fff;
    }

    .ibex-password-rule.invalid .rule-icon {
        color: transparent;
    }

    .ibex-password-match {
        display: none;
        margin-top: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .ibex-password-match.show {
        display: block;
    }

    .ibex-password-match.match {
        color: #16803c;
    }

    .ibex-password-match.no-match {
        color: #d71920;
    }

    @media (max-width: 700px) {
        .ibex-password-requirements {
            font-size: 10px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ============================================================
        // SHOW / HIDE PASSWORD
        // ============================================================
        document.querySelectorAll('.ibex-password-toggle').forEach(function (button) {
            button.addEventListener('click', function () {
                const targetId = button.getAttribute('data-target');
                const input = document.getElementById(targetId);

                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';

                button.classList.toggle('is-visible', isPassword);
                button.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );
                button.setAttribute(
                    'title',
                    isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                );
            });
        });

        // ============================================================
        // PASSWORD REQUIREMENTS REALTIME
        // ============================================================
        const password = document.getElementById('password');
        const confirmation = document.getElementById('password_confirmation');
        const form = document.querySelector('.ibex-register-form');

        if (!password) return;

        const rules = {
            length: value => value.length >= 8,
            uppercase: value => /[A-Z]/.test(value),
            lowercase: value => /[a-z]/.test(value),
            number: value => /[0-9]/.test(value),
            symbol: value => /[^A-Za-z0-9]/.test(value)
        };

        function updatePasswordRules() {
            const value = password.value;

            Object.keys(rules).forEach(function (ruleName) {
                const ruleElement = document.querySelector(
                    '.ibex-password-rule[data-rule="' + ruleName + '"]'
                );

                if (!ruleElement) return;

                const valid = rules[ruleName](value);
                ruleElement.classList.toggle('valid', valid);
                ruleElement.classList.toggle('invalid', !valid);
            });

            updatePasswordMatch();
        }

        function updatePasswordMatch() {
            if (!confirmation) return;

            let matchElement = document.getElementById('passwordMatchMessage');

            if (!matchElement) {
                matchElement = document.createElement('div');
                matchElement.id = 'passwordMatchMessage';
                matchElement.className = 'ibex-password-match';
                confirmation.closest('.ibex-form-group').appendChild(matchElement);
            }

            if (!confirmation.value) {
                matchElement.className = 'ibex-password-match';
                matchElement.textContent = '';
                return;
            }

            const matched = password.value === confirmation.value;
            matchElement.className = 'ibex-password-match show ' + (matched ? 'match' : 'no-match');
            matchElement.textContent = matched
                ? '✓ Kata sandi cocok'
                : '✕ Kata sandi belum cocok';
        }

        password.addEventListener('input', updatePasswordRules);

        if (confirmation) {
            confirmation.addEventListener('input', updatePasswordMatch);
        }

        // Cek sekali jika browser mengembalikan nilai lama.
        updatePasswordRules();

        // ============================================================
        // CEGAH SUBMIT JIKA PASSWORD BELUM MEMENUHI SYARAT
        // ============================================================
        if (form) {
            form.addEventListener('submit', function (event) {
                const value = password.value;
                const passwordValid = Object.keys(rules).every(function (ruleName) {
                    return rules[ruleName](value);
                });
                const confirmationValid = confirmation && value === confirmation.value;

                if (!passwordValid || !confirmationValid) {
                    event.preventDefault();
                    updatePasswordRules();
                    if (confirmation) updatePasswordMatch();

                    const requirements = document.getElementById('passwordRequirements');
                    if (requirements) {
                        requirements.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }

                    password.focus();
                }
            });
        }
    });
</script>

@endsection
            <!-- FOOTER -->
            <div class="register-footer">

                <a
                    class="login-link"
                    href="{{ route('login') }}"
                >
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button>
                    {{ __('Register') }}
                </x-primary-button>

            </div>

        </form>

    </div>


    <!-- PASSWORD TOGGLE -->
    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);

            if (!input) {
                return;
            }

            if (input.type === 'password') {

                input.type = 'text';

                button.textContent = '🙈';

                button.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );

            } else {

                input.type = 'password';

                button.textContent = '👁';

                button.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );
            }
        }
    </script>

</x-guest-layout>
