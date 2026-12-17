@extends('layouts.app')

@section('content')

@php

    /*

    |--------------------------------------------------------------------------

    | LOGIN PAGE IMAGE

    |--------------------------------------------------------------------------

    | Ambil gambar Login dari:

    | Admin > Homepage > Pengaturan Login

    |

    | section_key: auth_login

    |

    | Jika belum ada gambar dari backend, gunakan:

    | public/images/login.png

    |--------------------------------------------------------------------------

    */

    $loginSection = \App\Models\HomepageSection::query()

        ->where('section_key', 'auth_login')

        ->first();

    $loginImage = asset('images/login.png');

    if ($loginSection && !empty($loginSection->image)) {

        $loginImage = \Illuminate\Support\Facades\Storage::url(

            $loginSection->image

        );

    }

@endphp

<section class="ibex-login">

    <div class="ibex-login-box">

        {{-- BAGIAN KIRI --}}

        <div class="ibex-login-left">

            <img

                src="{{ $loginImage }}"

                alt="IBEX Rainwear"

                class="ibex-login-image"

            >

            <div class="ibex-login-overlay"></div>

            <div class="ibex-login-left-content">

                <span class="ibex-login-eyebrow">

                    IBEX RAINWEAR

                </span>

                <h1>

                    SELAMAT<br>

                    DATANG KEMBALI

                </h1>

                <p class="ibex-login-description">

                    Masuk ke akun IBEX kamu dan nikmati pengalaman

                    belanja sesuai dengan status membership kamu.

                </p>

                {{-- INFO MEMBERSHIP --}}

                <div class="ibex-login-roles">

                    {{-- MEMBER --}}

                    <div class="ibex-login-role">

                        <div class="role-icon">👤</div>

                        <div class="role-info">

                            <strong>MEMBER</strong>

                            <span>Member Gratis · Belanja seperti biasa</span>

                        </div>

                    </div>

                    {{-- PREMIUM --}}

                    <div class="ibex-login-role">

                        <div class="role-icon">⭐</div>

                        <div class="role-info">

                            <strong>PREMIUM</strong>

                            <span>Harga khusus Premium · Akses Flash Sale &amp; Cuci Gudang</span>

                        </div>

                    </div>

                    {{-- MITRA --}}

                    <div class="ibex-login-role">

                        <div class="role-icon">🤝</div>

                        <div class="role-info">

                            <strong>MITRA</strong>

                            <span>Harga spesial Mitra · Gratis ongkir seluruh Pulau Jawa</span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- BAGIAN KANAN --}}

        <div class="ibex-login-right">

            {{-- HEADER --}}

            <div class="ibex-login-header">

                <span>AKUN IBEX</span>

                <h2>MASUK KE AKUN</h2>

                <p>

                    Masukkan email dan kata sandi untuk melanjutkan.

                </p>

            </div>

            {{-- SUCCESS MESSAGE --}}

            @if (session('success'))

                <div class="ibex-login-alert success">

                    {{ session('success') }}

                </div>

            @endif

            {{-- ERROR SESSION --}}

            @if (session('error'))

                <div class="ibex-login-alert error">

                    <strong>Login gagal.</strong>

                    <p>{{ session('error') }}</p>

                </div>

            @endif

            {{-- VALIDATION ERRORS --}}

            @if ($errors->any())

                <div class="ibex-login-alert error">

                    <strong>Login gagal.</strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            {{-- FORM LOGIN --}}

            <form

                action="{{ route('login.store') }}"

                method="POST"

                class="ibex-login-form"

            >

                @csrf

                {{-- JENIS LOGIN --}}

                <div class="ibex-login-group">

                    <label for="login_type">JENIS AKUN</label>

                    <select

                        id="login_type"

                        name="login_type"

                        required

                        style="width:100%;padding:14px;border:1px solid #d9d9d9;border-radius:6px;background:#fff;font-size:14px;"

                    >

                        <option

                            value="member"

                            @selected(old('login_type', 'member') === 'member')

                        >

                            Member

                        </option>

                        <option

                            value="premium"

                            @selected(old('login_type') === 'premium')

                        >

                            Premium

                        </option>

                        <option

                            value="agen"

                            @selected(old('login_type') === 'agen')

                        >

                            Mitra

                        </option>

                    </select>

                </div>

                {{-- REDIRECT --}}

                @if (request()->filled('redirect'))

                    <input

                        type="hidden"

                        name="redirect"

                        value="{{ request('redirect') }}"

                    >

                @endif

                {{-- EMAIL --}}

                <div class="ibex-login-group">

                    <label for="email">

                        ALAMAT EMAIL

                    </label>

                    <input

                        type="email"

                        id="email"

                        name="email"

                        value="{{ old('email') }}"

                        placeholder="Masukkan alamat email"

                        autocomplete="email"

                        required

                    >

                </div>

                {{-- PASSWORD --}}

                <div class="ibex-login-group">

                    <label for="password">

                        KATA SANDI

                    </label>

                    <div class="ibex-password-wrapper">

                        <input

                            type="password"

                            id="password"

                            name="password"

                            placeholder="Masukkan kata sandi"

                            autocomplete="current-password"

                            required

                        >

                        <button

                            type="button"

                            class="ibex-password-toggle"

                            id="togglePassword"

                            aria-label="Lihat kata sandi"

                            aria-pressed="false"

                        >

                            {{-- ICON MATA --}}

                            <svg

                                class="password-eye-icon"

                                id="eyeIcon"

                                xmlns="http://www.w3.org/2000/svg"

                                width="21"

                                height="21"

                                viewBox="0 0 24 24"

                                fill="none"

                                stroke="currentColor"

                                stroke-width="1.8"

                                stroke-linecap="round"

                                stroke-linejoin="round"

                            >

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/>

                                <circle cx="12" cy="12" r="3"/>

                            </svg>

                        </button>

                    </div>

                </div>

                {{-- REMEMBER ME --}}

                <label class="ibex-login-remember">

                    <input

                        type="checkbox"

                        name="remember"

                        value="1"

                        {{ old('remember') ? 'checked' : '' }}

                    >

                    <span>Ingat saya</span>

                </label>

                {{-- LOGIN BUTTON --}}

                <button

                    type="submit"

                    class="ibex-login-submit"

                >

                    <span>MASUK</span>

                    <span class="arrow">→</span>

                </button>

            </form>

            {{-- GOOGLE LOGIN --}}

            <div class="ibex-login-divider">

                <span></span>

                <small>ATAU</small>

                <span></span>

            </div>

            <a
                href="#"
                class="ibex-google-button is-disabled"
                aria-disabled="true"
                tabindex="-1"
                onclick="return false;"
                title="Login Google sementara dinonaktifkan"
            >

                <span class="ibex-google-icon">

                    <svg

                        width="20"

                        height="20"

                        viewBox="0 0 24 24"

                        xmlns="http://www.w3.org/2000/svg"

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

                            d="M12 6.37c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.84 3.48 14.63 2.5 12 2.5a9.74 9.74 0 0 0-8.74 5.38l3.25 2.53C7.29 8.09 9.45 6.37 12 6.37z"

                        />

                    </svg>

                </span>

                <span class="ibex-google-text">

                    Lanjutkan dengan Google

                </span>

            </a>

            {{-- REGISTER --}}

            <div class="ibex-login-register">

                <span>Belum memiliki akun?</span>

                <a
                    href="#"
                    class="is-disabled"
                    aria-disabled="true"
                    tabindex="-1"
                    onclick="return false;"
                    title="Pendaftaran sementara dinonaktifkan"
                >

                    DAFTAR SEKARANG

                </a>

            </div>

        </div>

    </div>

</section>

{{-- LOGIN: TOMBOL GOOGLE DAN PENDAFTARAN DINONAKTIFKAN SEMENTARA --}}
<style>
    .ibex-login .ibex-google-button.is-disabled,
    .ibex-login .ibex-login-register a.is-disabled {
        cursor: not-allowed !important;
        opacity: .65;
        text-decoration: none;
    }

    .ibex-login .ibex-google-button.is-disabled:hover,
    .ibex-login .ibex-login-register a.is-disabled:hover {
        cursor: not-allowed !important;
    }
</style>

{{-- LOGIN REMEMBER ME STYLE --}}
<style>
    .ibex-login .ibex-login-remember {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        gap: 9px;
        width: fit-content;
        max-width: 100%;
        margin: 12px 0 20px;
        padding: 0;
        text-align: left;
        white-space: nowrap;
        cursor: pointer;
    }

    .ibex-login .ibex-login-remember input[type="checkbox"] {
        position: static;
        display: block;
        flex: 0 0 16px;
        width: 16px;
        height: 16px;
        margin: 0;
        padding: 0;
        cursor: pointer;
    }

    .ibex-login .ibex-login-remember span {
        display: inline-block;
        margin: 0;
        padding: 0;
        line-height: 1.4;
        font-size: 13px;
        color: #555;
    }
</style>

{{-- PASSWORD TOGGLE STYLE --}}

<style>

    .ibex-password-wrapper {

        position: relative;

        width: 100%;

    }

    .ibex-password-wrapper input {

        width: 100%;

        padding-right: 48px;

        box-sizing: border-box;

    }

    .ibex-password-toggle {

        position: absolute;

        top: 50%;

        right: 14px;

        transform: translateY(-50%);

        display: flex;

        align-items: center;

        justify-content: center;

        width: 30px;

        height: 30px;

        padding: 0;

        border: none;

        background: transparent;

        color: #777;

        cursor: pointer;

        z-index: 2;

    }

    .ibex-password-toggle:hover {

        color: #111;

    }

    .ibex-password-toggle:focus-visible {

        outline: 2px solid #ef233c;

        outline-offset: 3px;

        border-radius: 4px;

    }

</style>

{{-- PASSWORD TOGGLE SCRIPT --}}
<script>
(function () {
    function initPasswordToggle() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        if (!passwordInput || !toggleButton || toggleButton.dataset.initialized === 'true') {
            return;
        }

        toggleButton.dataset.initialized = 'true';

        toggleButton.addEventListener('click', function (event) {
            event.preventDefault();

            const passwordIsHidden = passwordInput.type === 'password';
            passwordInput.type = passwordIsHidden ? 'text' : 'password';

            toggleButton.setAttribute(
                'aria-label',
                passwordIsHidden ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'
            );
            toggleButton.setAttribute('aria-pressed', passwordIsHidden ? 'true' : 'false');

            if (eyeIcon) {
                eyeIcon.innerHTML = passwordIsHidden
                    ? `
                        <path d="M3 3l18 18" />
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3.1 3.8" />
                        <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 4.1-.8" />
                    `
                    : `
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z" />
                        <circle cx="12" cy="12" r="3" />
                    `;
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPasswordToggle);
    } else {
        initPasswordToggle();
    }
})();
</script>

@endsection
