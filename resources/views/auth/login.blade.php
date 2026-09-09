@extends('layouts.app')

@section('content')

<section class="ibex-login">

    <div class="ibex-login-box">

        {{-- ==================================================
             BAGIAN KIRI
        ================================================== --}}
        <div class="ibex-login-left">

            {{-- GAMBAR DI BELAKANG --}}
            <img
                src="{{ asset('images/login.png') }}"
                alt="IBEX Rainwear"
                class="ibex-login-image"
            >

            {{-- OVERLAY GELAP --}}
            <div class="ibex-login-overlay"></div>

            {{-- TULISAN DI ATAS GAMBAR --}}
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

                {{-- ROLE --}}
                <div class="ibex-login-roles">

                    {{-- MEMBER --}}
                    <div class="ibex-login-role">
                        <div class="role-icon">
                            👤
                        </div>

                        <div class="role-info">
                            <strong>MEMBER</strong>
                            <span>
                                Member Gratis · Belanja seperti biasa
                            </span>
                        </div>
                    </div>

                    {{-- PREMIUM --}}
                    <div class="ibex-login-role">
                        <div class="role-icon">
                            ⭐
                        </div>

                        <div class="role-info">
                            <strong>PREMIUM</strong>
                            <span>
                                Diskon 10% · Akses Cuci Gudang
                            </span>
                        </div>
                    </div>

                    {{-- AGEN --}}
                    <div class="ibex-login-role">
                        <div class="role-icon">
                            🤝
                        </div>

                        <div class="role-info">
                            <strong>AGEN</strong>
                            <span>
                                Diskon 25% · Akses khusus Agen
                            </span>
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- ==================================================
             BAGIAN KANAN
        ================================================== --}}
        <div class="ibex-login-right">

            {{-- HEADER --}}
            <div class="ibex-login-header">

                <span>
                    AKUN IBEX
                </span>

                <h2>
                    MASUK KE AKUN
                </h2>

                <p>
                    Pilih jenis akun kamu sebelum masuk.
                </p>

            </div>


            {{-- SUCCESS --}}
            @if (session('success'))

                <div class="ibex-login-alert success">
                    {{ session('success') }}
                </div>

            @endif


            {{-- ERROR SESSION --}}
            @if (session('error'))

                <div class="ibex-login-alert error">

                    <strong>
                        Login gagal.
                    </strong>

                    <p>
                        {{ session('error') }}
                    </p>

                </div>

            @endif


            {{-- ERROR VALIDATION --}}
            @if ($errors->any())

                <div class="ibex-login-alert error">

                    <strong>
                        Login gagal.
                    </strong>

                    <ul>

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ==================================================
                 FORM LOGIN
            ================================================== --}}
            <form
                action="{{ route('login.store') }}"
                method="POST"
                class="ibex-login-form"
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


                {{-- ==================================================
                     PILIH JENIS LOGIN
                ================================================== --}}
                <div class="ibex-login-type">

                    <label class="login-type-title">
                        MASUK SEBAGAI
                    </label>

                    <div class="login-type-options">

                        {{-- MEMBER --}}
                        <label class="login-type-card">

                            <input
                                type="radio"
                                name="login_type"
                                value="member"
                                {{ old('login_type', 'member') === 'member' ? 'checked' : '' }}
                            >

                            <span class="login-type-content">

                                <span class="login-type-icon">
                                    👤
                                </span>

                                <span class="login-type-text">

                                    <strong>
                                        MEMBER
                                    </strong>

                                    <small>
                                        Member Gratis
                                    </small>

                                </span>

                            </span>

                        </label>


                        {{-- PREMIUM --}}
                        <label class="login-type-card">

                            <input
                                type="radio"
                                name="login_type"
                                value="premium"
                                {{ old('login_type') === 'premium' ? 'checked' : '' }}
                            >

                            <span class="login-type-content">

                                <span class="login-type-icon">
                                    ⭐
                                </span>

                                <span class="login-type-text">

                                    <strong>
                                        PREMIUM
                                    </strong>

                                    <small>
                                        Diskon 10%
                                    </small>

                                </span>

                            </span>

                        </label>


                        {{-- AGEN --}}
                        <label class="login-type-card">

                            <input
                                type="radio"
                                name="login_type"
                                value="agen"
                                {{ old('login_type') === 'agen' ? 'checked' : '' }}
                            >

                            <span class="login-type-content">

                                <span class="login-type-icon">
                                    🤝
                                </span>

                                <span class="login-type-text">

                                    <strong>
                                        AGEN
                                    </strong>

                                    <small>
                                        Diskon 25%
                                    </small>

                                </span>

                            </span>

                        </label>

                    </div>

                </div>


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

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >

                </div>


                {{-- REMEMBER --}}
                <label class="ibex-login-remember">

                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        {{ old('remember') ? 'checked' : '' }}
                    >

                    <span>
                        Ingat saya
                    </span>

                </label>


                {{-- LOGIN BUTTON --}}
                <button
                    type="submit"
                    class="ibex-login-submit"
                >

                    <span>
                        MASUK
                    </span>

                    <span class="arrow">
                        →
                    </span>

                </button>

            </form>


            {{-- ==================================================
                 GOOGLE
            ================================================== --}}
            <div class="ibex-login-divider">

                <span></span>

                <small>
                    ATAU
                </small>

                <span></span>

            </div>


            <a
                href="{{ route('google.redirect', [
                    'redirect' => request('redirect')
                ]) }}"
                class="ibex-google-button"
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

                <span>
                    Belum memiliki akun?
                </span>

                <a
                    href="{{ route('register', [
                        'redirect' => request('redirect')
                    ]) }}"
                >
                    DAFTAR SEKARANG
                </a>

            </div>

        </div>

    </div>

</section>

@endsection 