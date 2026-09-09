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

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >

                    </div>


                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="ibex-form-group">

                        <label for="password_confirmation">
                            KONFIRMASI KATA SANDI
                        </label>

                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi kata sandi"
                            autocomplete="new-password"
                            required
                        >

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

@endsection