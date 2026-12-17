{{-- =========================================================
     IBEX INFORMATION PAGE
     File: resources/views/pages/information.blade.php
========================================================= --}}

@extends('footer.info-layout')

@section('page-title', $information->title ?? 'Informasi IBEX')

@section('info-content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA HALAMAN
    |--------------------------------------------------------------------------
    | Data utama tetap berasal dari InformationPage dan pengaturan admin.
    */

    $pageTitle = $information->title ?? 'Informasi IBEX';
    $pageSlug = $information->slug ?? '';

    $bannerImage = $information->banner_image ?? null;
    $pageContent = $information->content ?? '';

    $hasBanner = is_string($bannerImage)
        && trim($bannerImage) !== '';

    $hasContent = is_string($pageContent)
        && trim($pageContent) !== '';

    /*
    |--------------------------------------------------------------------------
    | DATA PANDUAN UKURAN
    |--------------------------------------------------------------------------
    | Format JSON tabel ukuran:
    | [
    |   {
    |       "size": "All Size",
    |       "length": "Sesuai produk",
    |       "chest": "Sesuai produk",
    |       "sleeve": "Sesuai produk",
    |       "height": "Sesuai produk"
    |   }
    | ]
    |
    | Halaman selain size-guide tetap menggunakan konten HTML biasa.
    */

    $sizeRows = [];

    if ($pageSlug === 'size-guide' && $hasContent) {
        $decodedContent = json_decode($pageContent, true);

        if (
            json_last_error() === JSON_ERROR_NONE
            && is_array($decodedContent)
            && array_is_list($decodedContent)
        ) {
            $sizeRows = array_values(array_filter(
                $decodedContent,
                static fn ($row) => is_array($row)
            ));
        }
    }

    $hasSizeRows = count($sizeRows) > 0;
@endphp

<article class="ibex-editable-information">

    {{-- =====================================================
         BANNER HALAMAN
         Gambar tetap mengikuti pengaturan admin.
    ====================================================== --}}

    @if ($hasBanner)
        <figure class="ibex-information-banner">
            <img
                src="{{ asset('storage/' . ltrim($bannerImage, '/')) }}"
                alt="{{ $pageTitle }}"
                loading="lazy"
            >
        </figure>
    @endif


    {{-- =====================================================
         KONTEN PANDUAN UKURAN
    ====================================================== --}}

    @if ($pageSlug === 'size-guide')

        <section class="ibex-size-guide">

            {{-- HERO --}}
            <header class="ibex-size-hero">
                <div class="ibex-size-hero-copy">

                    <span class="ibex-size-eyebrow">
                        IBEX RAINWEAR INDONESIA
                    </span>

                    <h2>
                        Panduan Ukuran
                        <span>Temukan Ukuran yang Tepat</span>
                    </h2>

                    <p>
                        Gunakan panduan ini untuk membantu memilih
                        ukuran perlengkapan hujan yang sesuai dengan
                        kebutuhan Anda. Periksa informasi ukuran
                        pada setiap produk sebelum melakukan pemesanan.
                    </p>

                </div>

                <div
                    class="ibex-size-hero-decoration"
                    aria-hidden="true"
                >
                    IBEX
                </div>
            </header>


            {{-- JUDUL TABEL --}}
            <div class="ibex-size-section-heading">
                <span class="ibex-size-section-label">
                    INFORMASI PRODUK
                </span>

                <h3>Tabel Ukuran</h3>

                <p>
                    Perhatikan detail ukuran berikut sebagai panduan
                    sebelum memilih produk IBEX Rainwear.
                </p>
            </div>


            {{-- TABEL UKURAN --}}
            @if ($hasSizeRows)

                <div class="ibex-size-table-wrapper">
                    <table class="ibex-size-table">

                        <thead>
                            <tr>
                                <th scope="col">Ukuran</th>
                                <th scope="col">Panjang</th>
                                <th scope="col">Lebar Dada</th>
                                <th scope="col">Panjang Lengan</th>
                                <th scope="col">Tinggi Badan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($sizeRows as $row)
                                <tr>
                                    <td>
                                        <span class="ibex-size-badge">
                                            {{ $row['size'] ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $row['length'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $row['chest'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $row['sleeve'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $row['height'] ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                {{-- Fallback jika konten belum berisi JSON tabel ukuran --}}
                @if ($hasContent)
                    <div class="ibex-size-custom-content">
                        {!! $pageContent !!}
                    </div>
                @else
                    <div class="ibex-information-empty">
                        <h3>Panduan Ukuran Belum Tersedia</h3>

                        <p>
                            Data ukuran belum ditambahkan.
                            Silakan lengkapi tabel ukuran melalui
                            dashboard admin pada menu Isi Halaman Website.
                        </p>
                    </div>
                @endif

            @endif


            {{-- CATATAN --}}
            <aside class="ibex-size-note">
                <div class="ibex-size-note-icon" aria-hidden="true">
                    i
                </div>

                <div class="ibex-size-note-content">
                    <h4>Catatan Penting</h4>

                    <ul>
                        <li>
                            Ukuran produk dapat berbeda sesuai model
                            dan jenis perlengkapan hujan.
                        </li>

                        <li>
                            Gunakan spesifikasi produk sebagai acuan
                            utama sebelum melakukan pembelian.
                        </li>

                        <li>
                            Jika membutuhkan bantuan, silakan hubungi
                            layanan pelanggan IBEX Rainwear.
                        </li>
                    </ul>
                </div>
            </aside>

        </section>


    {{-- =====================================================
         KONTEN HALAMAN INFORMASI LAIN
         Shipping, Privacy, Terms, Refund, dan halaman lain
         tetap menggunakan HTML yang disimpan oleh admin.
    ====================================================== --}}

    @else

        <div class="ibex-information-body">

            @if ($hasContent)

                {!! $pageContent !!}

            @else

                <div class="ibex-information-empty">
                    <h2>Informasi Belum Tersedia</h2>

                    <p>
                        Konten halaman ini belum ditambahkan.
                        Silakan perbarui melalui menu Isi Halaman Website
                        pada dashboard admin.
                    </p>
                </div>

            @endif

        </div>

    @endif

</article>


<style>
/* =========================================================
   IBEX INFORMATION PAGE
   Styling umum untuk halaman informasi
========================================================= */

.ibex-editable-information {
    width: 100%;
    min-width: 0;
    color: #252525;
    font-size: 15px;
    line-height: 1.9;
    overflow-wrap: anywhere;
    word-break: normal;
}

.ibex-editable-information *,
.ibex-editable-information *::before,
.ibex-editable-information *::after {
    box-sizing: border-box;
}

/* =========================================================
   BANNER
========================================================= */

.ibex-information-banner {
    width: 100%;
    margin: 0 0 30px;
    overflow: hidden;
    background: #f5f5f5;
    border-radius: 4px;
    border-bottom: 4px solid #e31e2b;
}

.ibex-information-banner img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 400px;
    object-fit: cover;
    object-position: center;
}

/* =========================================================
   KONTEN HTML UMUM
========================================================= */

.ibex-information-body,
.ibex-size-custom-content {
    width: 100%;
    min-width: 0;
    color: #292929;
    font-size: 15px;
    line-height: 1.9;
}

.ibex-information-body > :first-child,
.ibex-size-custom-content > :first-child {
    margin-top: 0;
}

.ibex-information-body > :last-child,
.ibex-size-custom-content > :last-child {
    margin-bottom: 0;
}

.ibex-information-body h1,
.ibex-size-custom-content h1 {
    margin: 0 0 22px;
    color: #111111;
    font-size: clamp(27px, 3vw, 36px);
    font-weight: 850;
    line-height: 1.35;
}

.ibex-information-body h2,
.ibex-size-custom-content h2 {
    margin: 32px 0 14px;
    color: #171717;
    font-size: clamp(22px, 2.5vw, 27px);
    font-weight: 800;
    line-height: 1.45;
}

.ibex-information-body h3,
.ibex-size-custom-content h3 {
    margin: 25px 0 12px;
    color: #222222;
    font-size: 20px;
    font-weight: 750;
    line-height: 1.5;
}

.ibex-information-body h4,
.ibex-size-custom-content h4 {
    margin: 20px 0 10px;
    color: #252525;
    font-size: 17px;
    font-weight: 750;
    line-height: 1.5;
}

.ibex-information-body p,
.ibex-size-custom-content p {
    margin: 0 0 17px;
    color: #383838;
    font-size: 15px;
    line-height: 1.95;
}

/* =========================================================
   LIST
========================================================= */

.ibex-information-body ul,
.ibex-information-body ol,
.ibex-size-custom-content ul,
.ibex-size-custom-content ol {
    margin: 0 0 20px;
    padding-left: 26px;
    color: #383838;
}

.ibex-information-body li,
.ibex-size-custom-content li {
    margin-bottom: 8px;
    padding-left: 3px;
    color: #383838;
    font-size: 15px;
    line-height: 1.85;
}

.ibex-information-body li::marker,
.ibex-size-custom-content li::marker {
    color: #e31e2b;
}

/* =========================================================
   LINK
========================================================= */

.ibex-information-body a,
.ibex-size-custom-content a {
    color: #c81726;
    font-weight: 600;
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 3px;
    overflow-wrap: anywhere;
}

.ibex-information-body a:hover,
.ibex-size-custom-content a:hover {
    color: #92111c;
}

/* =========================================================
   MEDIA
========================================================= */

.ibex-information-body img,
.ibex-size-custom-content img {
    display: block;
    max-width: 100%;
    height: auto;
    margin: 20px 0;
    border-radius: 4px;
}

.ibex-information-body figure,
.ibex-size-custom-content figure {
    max-width: 100%;
    margin: 20px 0;
}

.ibex-information-body video,
.ibex-information-body iframe,
.ibex-size-custom-content video,
.ibex-size-custom-content iframe {
    max-width: 100%;
}

/* =========================================================
   TABEL HTML UMUM
========================================================= */

.ibex-information-body table,
.ibex-size-custom-content table {
    width: 100%;
    margin: 22px 0;
    border-collapse: collapse;
    border-spacing: 0;
    color: #292929;
    font-size: 14px;
}

.ibex-information-body th,
.ibex-information-body td,
.ibex-size-custom-content th,
.ibex-size-custom-content td {
    padding: 12px 14px;
    border: 1px solid #dddddd;
    text-align: left;
    vertical-align: top;
}

.ibex-information-body th,
.ibex-size-custom-content th {
    color: #ffffff;
    background: #171717;
    font-weight: 750;
}

.ibex-information-body tr:nth-child(even) td,
.ibex-size-custom-content tr:nth-child(even) td {
    background: #f7f7f7;
}

/* =========================================================
   QUOTE
========================================================= */

.ibex-information-body blockquote,
.ibex-size-custom-content blockquote {
    margin: 24px 0;
    padding: 20px 24px;
    color: #292929;
    background: #f5f5f5;
    border-left: 4px solid #e31e2b;
}

.ibex-information-body blockquote p,
.ibex-size-custom-content blockquote p {
    margin-bottom: 0;
    color: #292929;
}

/* =========================================================
   HORIZONTAL RULE
========================================================= */

.ibex-information-body hr,
.ibex-size-custom-content hr {
    height: 1px;
    margin: 28px 0;
    border: 0;
    background: #e4e4e4;
}

/* =========================================================
   EMPTY CONTENT
========================================================= */

.ibex-information-empty {
    padding: 28px;
    background: #f7f7f7;
    border: 1px solid #e6e6e6;
    border-left: 4px solid #e31e2b;
}

.ibex-information-empty h2,
.ibex-information-empty h3 {
    margin: 0 0 10px;
    color: #171717;
    font-size: 22px;
    font-weight: 800;
}

.ibex-information-empty p {
    margin: 0;
    color: #484848;
    font-size: 14px;
    line-height: 1.8;
}

/* =========================================================
   PANDUAN UKURAN IBEX
========================================================= */

.ibex-size-guide {
    --size-red: #ed1c2e;
    --size-black: #171717;
    --size-text: #4b4b4b;
    --size-border: #e5e5e5;

    width: 100%;
    min-width: 0;
    color: var(--size-black);
}

/* HERO PANDUAN UKURAN */

.ibex-size-hero {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 245px;
    padding: 32px;
    margin-bottom: 30px;
    overflow: hidden;
    background: linear-gradient(
        115deg,
        #fff1f2 0%,
        #fffafa 60%,
        #ffe5e8 100%
    );
    border-radius: 6px;
    border-bottom: 4px solid var(--size-red);
}

.ibex-size-hero-copy {
    position: relative;
    z-index: 2;
    max-width: 570px;
}

.ibex-size-eyebrow {
    display: inline-block;
    margin-bottom: 15px;
    color: var(--size-red);
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1.8px;
    text-transform: uppercase;
}

.ibex-size-hero h2 {
    margin: 0 0 14px;
    color: #171717;
    font-size: clamp(25px, 3vw, 35px);
    font-weight: 900;
    line-height: 1.3;
}

.ibex-size-hero h2 span {
    display: block;
    color: var(--size-red);
}

.ibex-size-hero p {
    max-width: 510px;
    margin: 0;
    color: #444444;
    font-size: 14px;
    line-height: 1.9;
}

.ibex-size-hero-decoration {
    position: absolute;
    right: -12px;
    bottom: -40px;
    color: rgba(237, 28, 46, .07);
    font-size: clamp(90px, 13vw, 150px);
    font-weight: 900;
    line-height: 1;
    pointer-events: none;
}

/* JUDUL TABEL */

.ibex-size-section-heading {
    margin: 0 0 18px;
}

.ibex-size-section-label {
    display: inline-block;
    margin-bottom: 8px;
    color: var(--size-red);
    font-size: 11px;
    font-weight: 850;
    letter-spacing: 1.5px;
}

.ibex-size-section-heading h3 {
    margin: 0;
    color: #171717;
    font-size: 24px;
    font-weight: 850;
    line-height: 1.4;
}

.ibex-size-section-heading h3::after {
    display: block;
    width: 44px;
    height: 4px;
    margin-top: 10px;
    background: var(--size-red);
    content: "";
}

.ibex-size-section-heading p {
    margin: 12px 0 0;
    color: var(--size-text);
    font-size: 14px;
    line-height: 1.8;
}

/* TABEL PANDUAN UKURAN */

.ibex-size-table-wrapper {
    width: 100%;
    margin-bottom: 24px;
    overflow-x: auto;
    border: 1px solid var(--size-border);
    border-radius: 7px;
    background: #ffffff;
}

.ibex-size-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
    font-size: 13px;
}

.ibex-size-table th {
    padding: 15px 12px;
    color: #ffffff;
    background: #191919;
    border-right: 1px solid #414141;
    font-weight: 750;
    text-align: center;
    white-space: nowrap;
}

.ibex-size-table th:last-child {
    border-right: 0;
}

.ibex-size-table td {
    padding: 15px 12px;
    color: #333333;
    background: #ffffff;
    border-top: 1px solid var(--size-border);
    border-right: 1px solid var(--size-border);
    text-align: center;
    vertical-align: middle;
}

.ibex-size-table td:last-child {
    border-right: 0;
}

.ibex-size-table tbody tr:nth-child(even) td {
    background: #f7f7f7;
}

.ibex-size-table tbody tr:hover td {
    background: #fff1f2;
}

.ibex-size-badge {
    display: inline-block;
    min-width: 72px;
    padding: 6px 12px;
    color: #c81726;
    background: #fff0f1;
    border: 1px solid #ffd4d8;
    border-radius: 4px;
    font-weight: 850;
}

/* CATATAN PENTING */

.ibex-size-note {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 22px;
    margin-top: 24px;
    background: #f5f5f5;
    border-left: 4px solid var(--size-red);
    border-radius: 4px;
}

.ibex-size-note-icon {
    display: flex;
    flex: 0 0 36px;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    color: #ffffff;
    background: var(--size-red);
    border-radius: 50%;
    font-size: 19px;
    font-weight: 900;
}

.ibex-size-note-content {
    min-width: 0;
}

.ibex-size-note h4 {
    margin: 0 0 10px;
    color: #171717;
    font-size: 17px;
    font-weight: 850;
}

.ibex-size-note ul {
    margin: 0;
    padding-left: 20px;
}

.ibex-size-note li {
    margin-bottom: 7px;
    color: #444444;
    font-size: 13px;
    line-height: 1.85;
}

.ibex-size-note li:last-child {
    margin-bottom: 0;
}

.ibex-size-note li::marker {
    color: var(--size-red);
}

/* =========================================================
   TABLET
========================================================= */

@media (max-width: 900px) {
    .ibex-information-banner {
        margin-bottom: 24px;
    }

    .ibex-information-banner img {
        max-height: 340px;
    }

    .ibex-information-body h2 {
        margin-top: 26px;
    }

    .ibex-size-hero {
        padding: 27px;
    }
}

/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {
    .ibex-editable-information,
    .ibex-information-body,
    .ibex-size-custom-content {
        font-size: 14px;
    }

    .ibex-information-banner {
        margin-bottom: 20px;
    }

    .ibex-information-banner img {
        max-height: 250px;
    }

    .ibex-information-body h1,
    .ibex-size-custom-content h1 {
        font-size: 27px;
    }

    .ibex-information-body h2,
    .ibex-size-custom-content h2 {
        margin-top: 25px;
        font-size: 22px;
    }

    .ibex-information-body h3,
    .ibex-size-custom-content h3 {
        margin-top: 21px;
        font-size: 18px;
    }

    .ibex-information-body p,
    .ibex-information-body li,
    .ibex-size-custom-content p,
    .ibex-size-custom-content li {
        font-size: 14px;
        line-height: 1.85;
    }

    .ibex-information-body ul,
    .ibex-information-body ol,
    .ibex-size-custom-content ul,
    .ibex-size-custom-content ol {
        padding-left: 22px;
    }

    .ibex-information-body table,
    .ibex-size-custom-content table {
        display: block;
        overflow-x: auto;
        white-space: normal;
    }

    .ibex-information-body th,
    .ibex-information-body td,
    .ibex-size-custom-content th,
    .ibex-size-custom-content td {
        padding: 9px 10px;
    }

    .ibex-information-body blockquote,
    .ibex-size-custom-content blockquote {
        padding: 17px;
    }

    .ibex-information-empty {
        padding: 20px;
    }

    .ibex-size-hero {
        min-height: 0;
        padding: 24px 20px;
        margin-bottom: 24px;
    }

    .ibex-size-hero h2 {
        font-size: 27px;
    }

    .ibex-size-hero p {
        font-size: 13px;
    }

    .ibex-size-hero-decoration {
        right: -8px;
        bottom: -15px;
        font-size: 85px;
    }

    .ibex-size-section-heading h3 {
        font-size: 21px;
    }

    .ibex-size-table {
        min-width: 650px;
    }

    .ibex-size-table th,
    .ibex-size-table td {
        padding: 12px 10px;
    }

    .ibex-size-note {
        gap: 12px;
        padding: 17px;
    }
}
</style>

@endsection