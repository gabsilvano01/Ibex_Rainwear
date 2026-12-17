
@extends('layouts.app')

@section('content')
<style>
    .contact-page {
        background: #f5f6f8;
        padding: 48px 24px 72px;
        min-height: 70vh;
        color: #222;
    }

    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    /* Heading */
    .contact-heading {
        text-align: center;
        margin-bottom: 36px;
    }

    .contact-heading .eyebrow {
        color: #d71920;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .contact-heading h1 {
        font-size: clamp(30px, 4vw, 44px);
        font-weight: 800;
        margin: 10px 0;
        color: #111;
    }

    .contact-heading p {
        color: #626b78;
        max-width: 620px;
        margin: 0 auto;
        font-size: 15px;
        line-height: 1.8;
    }

    /* Layout kiri : kanan = 1 : 3 */
    .contact-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 3fr);
        gap: 24px;
        align-items: stretch;
    }

    /* Kedua panel */
    .contact-info,
    .contact-form {
        background: #fff;
        border: 1px solid #e8e9ec;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.035);
        min-width: 0;
    }

    /* Panel informasi kiri */
    .contact-info {
        background: #fff;
        color: #242424;
        padding: 24px 20px;
    }

    .contact-info h2,
    .contact-form h2 {
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 12px;
        color: #171717;
    }

    .contact-info h2 {
        font-size: 19px;
    }

    .contact-info > p {
        color: #68717e;
        font-size: 13px;
        line-height: 1.75;
        margin: 0 0 22px;
    }

    .contact-detail {
        border-top: 1px solid #e7e8eb;
        padding: 17px 0;
    }

    .contact-detail strong {
        display: block;
        color: #252525;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .contact-detail span {
        display: block;
        color: #68717e;
        font-size: 12px;
        line-height: 1.75;
        overflow-wrap: anywhere;
    }

    /* Formulir kanan */
    .contact-form {
        padding: 30px 32px;
    }

    .contact-form > p {
        color: #737b87;
        font-size: 14px;
        margin: 0 0 25px;
        line-height: 1.75;
    }

    /* Notifikasi */
    .contact-alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.6;
    }

    .contact-alert-success {
        background: #e8f7ec;
        color: #176b31;
        border: 1px solid #b8e4c4;
    }

    .contact-alert-error {
        background: #fff0f0;
        color: #a71919;
        border: 1px solid #f0c3c3;
    }

    /* Input */
    .contact-field {
        margin-bottom: 19px;
    }

    .contact-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #252525;
    }

    .contact-field input,
    .contact-field textarea {
        display: block;
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d9dce1;
        border-radius: 7px;
        background: #fff;
        color: #222;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.5;
        box-sizing: border-box;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .contact-field input::placeholder,
    .contact-field textarea::placeholder {
        color: #9299a4;
    }

    .contact-field input:focus,
    .contact-field textarea:focus {
        outline: none;
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, 0.09);
    }

    .contact-field textarea {
        min-height: 150px;
        resize: vertical;
    }

    .contact-field .field-error {
        display: block;
        color: #c62828;
        font-size: 12px;
        margin-top: 6px;
    }

    /* Tombol kirim */
    .contact-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        border: none;
        border-radius: 8px;
        padding: 14px 20px;
        background: #d71920;
        color: #fff;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s, transform 0.2s;
    }

    .contact-submit:hover {
        background: #b51218;
    }

    .contact-submit:active {
        transform: scale(0.99);
    }

    .contact-submit:disabled {
        opacity: 0.7;
        cursor: wait;
    }

    /* Tablet */
    @media (max-width: 900px) {
        .contact-page {
            padding: 38px 20px 55px;
        }

        .contact-layout {
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 2fr);
            gap: 18px;
        }

        .contact-info {
            padding: 22px 17px;
        }

        .contact-form {
            padding: 26px 22px;
        }

        .contact-info h2 {
            font-size: 17px;
        }
    }

    /* HP */
    @media (max-width: 640px) {
        .contact-page {
            padding: 32px 15px 45px;
        }

        .contact-heading {
            margin-bottom: 28px;
        }

        .contact-heading h1 {
            font-size: 32px;
        }

        .contact-heading p {
            font-size: 14px;
        }

        .contact-layout {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .contact-info,
        .contact-form {
            padding: 22px 19px;
        }

        .contact-info h2,
        .contact-form h2 {
            font-size: 19px;
        }

        .contact-info > p {
            font-size: 13px;
        }

        .contact-detail span {
            font-size: 13px;
        }

        .contact-field input,
        .contact-field textarea {
            font-size: 14px;
        }
    }
</style>

<main class="contact-page">
    <div class="contact-container">

        <header class="contact-heading">
            <span class="eyebrow">IBEX Rainwear</span>

            <h1>Contact Us</h1>

            <p>
                Ada pertanyaan tentang produk atau pesanan kamu?
                Kirim pesan kepada kami melalui formulir berikut.
                Tim IBEX Rainwear akan membantu kamu.
            </p>
        </header>

        <div class="contact-layout">

            {{-- Panel informasi kiri --}}
            <section class="contact-info">
                <h2>Hubungi Kami</h2>

                <p>
                    Kami siap membantu menjawab pertanyaan dan menerima
                    masukan agar pengalaman berbelanja kamu semakin baik.
                </p>

                <div class="contact-detail">
                    <strong>Informasi Produk</strong>
                    <span>
                        Tanyakan detail produk, ukuran, warna, dan
                        ketersediaan stok melalui formulir pesan.
                    </span>
                </div>

                <div class="contact-detail">
                    <strong>Informasi Pesanan</strong>
                    <span>
                        Sertakan informasi pesanan yang relevan pada
                        pesan kamu agar kami lebih mudah membantu.
                    </span>
                </div>

                <div class="contact-detail">
                    <strong>Jam Layanan</strong>
                    <span>
                        Pesan akan diterima dan diteruskan ke tim admin
                        untuk ditindaklanjuti.
                    </span>
                </div>
            </section>

            {{-- Formulir kanan --}}
            <section class="contact-form">
                <h2>Kirim Pesan</h2>

                <p>
                    Isi semua kolom di bawah ini. Kolom bertanda wajib
                    harus diisi sebelum pesan dikirim.
                </p>

                @if (session('success'))
                    <div class="contact-alert contact-alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="contact-alert contact-alert-error" role="alert">
                        <strong>Pesan belum bisa dikirim.</strong>

                        <ul style="margin: 8px 0 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf

                    <div class="contact-field">
                        <label for="name">Nama Lengkap *</label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            maxlength="255"
                            autocomplete="name"
                            required
                        >

                        @error('name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="email">Alamat Email *</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            maxlength="255"
                            autocomplete="email"
                            required
                        >

                        @error('email')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="subject">Subjek Pesan *</label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            placeholder="Contoh: Pertanyaan produk"
                            maxlength="255"
                            required
                        >

                        @error('subject')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="contact-field">
                        <label for="message">Pesan *</label>

                        <textarea
                            id="message"
                            name="message"
                            placeholder="Tuliskan pertanyaan atau pesan kamu..."
                            maxlength="5000"
                            required
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="contact-submit">
                        Kirim Pesan
                    </button>
                </form>
            </section>

        </div>
    </div>
</main>
@endsection