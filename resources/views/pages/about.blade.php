{{-- resources/views/pages/about.blade.php --}}

@extends('footer.info-layout')

@section('page-title', 'Tentang IBEX')

@section('info-content')

@php
    $about = is_array($aboutInformation?->about_content)
        ? $aboutInformation->about_content
        : [];

    $defaults = [
        'hero_label' => 'IBEX RAINWEAR INDONESIA',
        'hero_title' => 'TETAP KERING.<br>TETAP MELANGKAH.',
        'hero_description' => 'Menemani setiap langkah, menghadapi setiap cuaca. Temukan perlengkapan hujan yang mendukung aktivitas Anda.',

        'about_heading' => 'Lebih dari Sekadar Perlengkapan Hujan',
        'about_paragraphs' => [
            'IBEX Rainwear hadir untuk mendukung masyarakat Indonesia dalam menjalani aktivitas di tengah cuaca yang tidak menentu.',
            'Kami memahami bahwa hujan tidak selalu dapat diprediksi. Karena itu, kami menghadirkan pilihan perlengkapan hujan yang mengutamakan fungsi dan kemudahan penggunaan.',
            'Melalui pilihan jas hujan dan ponco, kami berupaya membantu pelanggan menemukan produk yang sesuai dengan kebutuhan perjalanan, pekerjaan, dan aktivitas sehari-hari.',
        ],

        'commitments_heading' => 'Apa yang Kami Utamakan',
        'commitments' => [
            [
                'number' => '01',
                'title' => 'Fungsionalitas',
                'description' => 'Pilihan perlengkapan hujan untuk menunjang mobilitas dan aktivitas sehari-hari.',
            ],
            [
                'number' => '02',
                'title' => 'Kenyamanan',
                'description' => 'Pilihan produk yang dapat disesuaikan dengan kebutuhan dan preferensi penggunaan.',
            ],
            [
                'number' => '03',
                'title' => 'Variasi Produk',
                'description' => 'Pilihan jas hujan dan ponco untuk kebutuhan penggunaan yang beragam.',
            ],
            [
                'number' => '04',
                'title' => 'Pelayanan',
                'description' => 'Informasi produk yang jelas dan bantuan pelanggan untuk pengalaman belanja yang lebih nyaman.',
            ],
        ],

        'vision_heading' => 'Visi Kami',
        'vision_description' => 'Menjadi pilihan perlengkapan hujan yang dapat diandalkan untuk menunjang aktivitas masyarakat Indonesia dalam berbagai kondisi cuaca.',

        'quote' => 'Hujan bukan alasan untuk berhenti melangkah. Bersiaplah menghadapi cuaca bersama IBEX Rainwear.',

        'cta_heading' => 'Siap Menghadapi Cuaca?',
        'cta_description' => 'Temukan perlengkapan hujan yang sesuai dengan aktivitas dan kebutuhan Anda.',
        'cta_button' => 'JELAJAHI KOLEKSI',
        'cta_url' => null,
    ];

    foreach ($defaults as $key => $defaultValue) {
        if (
            !array_key_exists($key, $about) ||
            $about[$key] === null ||
            $about[$key] === '' ||
            $about[$key] === []
        ) {
            $about[$key] = $defaultValue;
        }
    }

    $commitments = is_array($about['commitments'] ?? null)
        ? $about['commitments']
        : [];

    foreach ($defaults['commitments'] as $index => $defaultCommitment) {
        if (
            !isset($commitments[$index]) ||
            !is_array($commitments[$index])
        ) {
            $commitments[$index] = $defaultCommitment;
        } else {
            $commitments[$index] = array_replace(
                $defaultCommitment,
                $commitments[$index]
            );
        }
    }

    $about['commitments'] = $commitments;

    $savedPageContent = trim(
        (string) ($aboutInformation?->content ?? '')
    );

    $hasSavedPageContent = $savedPageContent !== '';

    $ctaUrl = trim((string) ($about['cta_url'] ?? ''));

    if ($ctaUrl === '') {
        $ctaUrl = route('new');
    } elseif (
        !str_starts_with($ctaUrl, '/') &&
        !preg_match('/^https?:\/\//i', $ctaUrl)
    ) {
        $ctaUrl = '/' . $ctaUrl;
    }

    $heroTitle = strip_tags(
        str_replace(
            ['<br>', '<br/>', '<br />'],
            "\n",
            $about['hero_title']
        )
    );
@endphp

<style>
/* ==========================================
   IBEX RAINWEAR — ABOUT PAGE
   Clean, professional, responsive
========================================== */

.ibex-about {
    --ibex-red: #e31e2b;
    --ibex-red-light: #ff4b58;
    --ibex-black: #111111;
    --ibex-text: #292929;
    --ibex-muted: #505050;
    --ibex-light: #f5f5f5;
    --ibex-border: #e5e5e5;
    --ibex-white: #ffffff;

    width: 100%;
    min-width: 0;
    color: var(--ibex-black);
    font-family: inherit;
    font-size: 15px;
    line-height: 1.85;
}

.ibex-about *,
.ibex-about *::before,
.ibex-about *::after {
    box-sizing: border-box;
}

.ibex-about img {
    display: block;
    max-width: 100%;
    height: auto;
}

.ibex-about h2,
.ibex-about h3,
.ibex-about h4,
.ibex-about p {
    overflow-wrap: anywhere;
}

/* ==========================================
   HERO BANNER
========================================== */

.ibex-about-hero {
    position: relative;
    width: 100%;
    min-width: 0;
    margin: 0 0 42px;
    padding: 42px 34px;
    overflow: hidden;
    background:
        radial-gradient(
            circle at 85% 15%,
            rgba(227, 30, 43, .18),
            transparent 36%
        ),
        linear-gradient(
            135deg,
            #101010 0%,
            #222222 60%,
            #111111 100%
        );
    border-bottom: 4px solid var(--ibex-red);
}

.ibex-about-hero::before {
    content: "";
    position: absolute;
    top: -100px;
    right: -100px;
    width: 230px;
    height: 430px;
    border: 1px solid rgba(255, 255, 255, .08);
    transform: rotate(30deg);
    pointer-events: none;
}

.ibex-about-hero-content {
    position: relative;
    z-index: 1;
    max-width: 650px;
}

.ibex-about-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    color: #ff7079;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 2px;
    line-height: 1.7;
}

.ibex-about-label::before {
    content: "";
    flex: 0 0 auto;
    width: 26px;
    height: 3px;
    background: var(--ibex-red);
}

.ibex-about-hero h2 {
    margin: 0 0 18px;
    color: #ffffff;
    font-size: clamp(30px, 4vw, 46px);
    font-weight: 900;
    line-height: 1.2;
    letter-spacing: -.6px;
}

.ibex-about-hero h2 span {
    color: var(--ibex-red-light);
}

.ibex-about-hero p {
    max-width: 540px;
    margin: 0;
    color: #f1f1f1;
    font-size: 15px;
    line-height: 1.9;
}

/* Banner gambar yang berasal dari admin.
   Tidak menambahkan teks overlay pada gambar. */

.ibex-about-hero-image {
    display: block;
    min-height: 0;
    padding: 0;
    background: #111111;
}

.ibex-about-hero-image::before {
    display: none;
}

.ibex-about-hero-image img {
    display: block;
    width: 100%;
    height: auto;
    min-height: 0;
    max-height: none;
    object-fit: contain;
    object-position: center;
}

.ibex-about-image-overlay {
    display: none !important;
}

/* ==========================================
   SECTION LABELS
========================================== */

.ibex-about-eyebrow {
    display: block;
    margin-bottom: 12px;
    color: var(--ibex-red);
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1.8px;
    line-height: 1.7;
    text-transform: uppercase;
}

.ibex-about-section {
    min-width: 0;
    margin: 0 0 46px;
}

.ibex-about-section h3 {
    margin: 0 0 20px;
    color: #111111;
    font-size: clamp(26px, 3vw, 35px);
    font-weight: 900;
    line-height: 1.35;
    letter-spacing: -.4px;
}

.ibex-about-section h3::after {
    content: "";
    display: block;
    width: 44px;
    height: 4px;
    margin-top: 15px;
    background: var(--ibex-red);
}

.ibex-about-section p {
    margin: 0 0 16px;
    color: var(--ibex-text);
    font-size: 15px;
    line-height: 1.95;
}

.ibex-about-section p:last-child {
    margin-bottom: 0;
}

/* ==========================================
   BRAND STORY
========================================== */

.ibex-about-story {
    display: grid;
    grid-template-columns: minmax(0, .9fr) minmax(0, 1.35fr);
    align-items: start;
    gap: clamp(24px, 4vw, 44px);
}

.ibex-about-story-heading {
    position: static;
    min-width: 0;
}

.ibex-about-story-heading h3 {
    font-size: clamp(26px, 3vw, 35px);
}

.ibex-about-rich-content {
    min-width: 0;
    color: var(--ibex-text);
    font-size: 15px;
    line-height: 1.95;
    overflow-wrap: anywhere;
}

.ibex-about-rich-content > :first-child {
    margin-top: 0;
}

.ibex-about-rich-content > :last-child {
    margin-bottom: 0;
}

.ibex-about-rich-content h2,
.ibex-about-rich-content h3,
.ibex-about-rich-content h4 {
    margin: 22px 0 10px;
    color: #111111;
    font-weight: 850;
    line-height: 1.45;
}

.ibex-about-rich-content h2 {
    font-size: 25px;
}

.ibex-about-rich-content h3 {
    font-size: 21px;
}

.ibex-about-rich-content h4 {
    font-size: 18px;
}

.ibex-about-rich-content p {
    margin: 0 0 16px;
    color: #333333;
}

.ibex-about-rich-content ul,
.ibex-about-rich-content ol {
    margin: 0 0 18px;
    padding-left: 24px;
}

.ibex-about-rich-content li {
    margin-bottom: 7px;
}

.ibex-about-rich-content a {
    color: #c91525;
    font-weight: 700;
    text-underline-offset: 3px;
}

.ibex-about-rich-content img {
    width: auto;
    max-width: 100%;
    height: auto;
    border-radius: 5px;
}

/* ==========================================
   KOMITMEN IBEX
========================================== */

.ibex-about-commitments {
    padding: 34px 28px;
    margin: 0 0 44px;
    background: #f5f5f5;
    border: 1px solid #e6e6e6;
}

.ibex-about-commitments-heading {
    max-width: 620px;
    margin-bottom: 26px;
}

.ibex-about-commitments-heading h3 {
    margin: 0;
    color: #111111;
    font-size: clamp(26px, 3vw, 34px);
    font-weight: 900;
    line-height: 1.4;
}

.ibex-about-commitments-heading p {
    margin: 12px 0 0;
    color: #454545;
    font-size: 14px;
    line-height: 1.9;
}

.ibex-about-values {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.ibex-about-card {
    min-width: 0;
    padding: 23px;
    background: #ffffff;
    border: 1px solid #e3e3e3;
    border-top: 4px solid var(--ibex-red);
    transition: transform .2s ease, box-shadow .2s ease;
}

.ibex-about-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, .07);
}

.ibex-about-card .number {
    margin-bottom: 13px;
    color: var(--ibex-red);
    font-size: 13px;
    font-weight: 900;
    letter-spacing: 1.5px;
}

.ibex-about-card h4 {
    margin: 0 0 10px;
    color: #111111;
    font-size: 18px;
    font-weight: 900;
    line-height: 1.5;
}

.ibex-about-card p {
    margin: 0;
    color: #444444;
    font-size: 14px;
    line-height: 1.9;
}

/* ==========================================
   VISI & MISI
   Latar hitam, judul merah, isi putih terang
========================================== */

.ibex-about .ibex-about-vision {
    position: relative;
    isolation: isolate;
    padding: 36px 32px;
    margin: 0 0 38px;
    overflow: hidden;
    color: #ffffff;
    background: #111111;
    border-left: 5px solid var(--ibex-red);
}

.ibex-about .ibex-about-vision::after {
    content: "IBEX";
    position: absolute;
    z-index: -1;
    right: -8px;
    bottom: -30px;
    color: rgba(255, 255, 255, .035);
    font-size: clamp(90px, 14vw, 155px);
    font-weight: 900;
    line-height: 1;
    pointer-events: none;
}

.ibex-about .ibex-about-vision > .ibex-about-eyebrow {
    position: relative;
    z-index: 1;
    margin: 0 0 10px;
    color: #ff4655;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 2px;
}

.ibex-about .ibex-about-vision > h3 {
    position: relative;
    z-index: 1;
    margin: 0 0 26px;
    color: #ff4655;
    font-size: clamp(28px, 3.2vw, 36px);
    font-weight: 900;
    line-height: 1.35;
}

.ibex-about .ibex-about-vision > h3::after {
    content: "";
    display: block;
    width: 46px;
    height: 4px;
    margin-top: 14px;
    background: #ff2638;
}

.ibex-about .ibex-about-vision-content {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    align-items: start;
    gap: 34px;
}

.ibex-about .ibex-about-vision-item,
.ibex-about .ibex-about-mission-item {
    min-width: 0;
}

.ibex-about .ibex-about-vision-item h4,
.ibex-about .ibex-about-mission-item h4 {
    margin: 0 0 12px;
    color: #ff4655;
    font-size: 21px;
    font-weight: 900;
    line-height: 1.5;
}

.ibex-about .ibex-about-vision-item p {
    margin: 0;
    color: #ffffff;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.95;
}

.ibex-about .ibex-about-mission-item ol {
    margin: 0;
    padding-left: 24px;
    color: #ffffff;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.9;
}

.ibex-about .ibex-about-mission-item li {
    padding-left: 5px;
    margin: 0 0 11px;
    color: #ffffff;
}

.ibex-about .ibex-about-mission-item li:last-child {
    margin-bottom: 0;
}

.ibex-about .ibex-about-mission-item li::marker {
    color: #ff4655;
    font-weight: 900;
}

/* ==========================================
   BRAND QUOTE
========================================== */

.ibex-about-quote {
    padding: 26px 27px;
    margin: 0 0 42px;
    background: #f5f5f5;
    border-left: 5px solid var(--ibex-red);
}

.ibex-about-quote-mark {
    display: block;
    margin-bottom: 7px;
    color: var(--ibex-red);
    font-size: 34px;
    font-weight: 900;
    line-height: 1;
}

.ibex-about-quote p {
    margin: 0;
    color: #202020;
    font-size: clamp(17px, 2vw, 22px);
    font-weight: 800;
    line-height: 1.75;
}

/* ==========================================
   CALL TO ACTION
========================================== */

.ibex-about-cta {
    padding: 42px 26px;
    margin: 0 0 12px;
    background: #e31e2b;
    text-align: center;
}

.ibex-about .ibex-about-cta h3 {
    margin: 0 0 12px;
    color: #ffffff;
    font-size: clamp(27px, 3vw, 36px);
    font-weight: 900;
    line-height: 1.4;
}

.ibex-about .ibex-about-cta p {
    max-width: 540px;
    margin: 0 auto 24px;
    color: #ffffff;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.9;
}

.ibex-about-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 48px;
    padding: 0 26px;
    border: 1px solid #ffffff;
    border-radius: 0;
    background: #ffffff;
    color: #111111 !important;
    font-size: 12px;
    font-weight: 900;
    letter-spacing: 1px;
    text-decoration: none !important;
    transition: background .2s ease, color .2s ease, border-color .2s ease;
}

.ibex-about-button:hover {
    color: #ffffff !important;
    background: #111111;
    border-color: #111111;
}

/* ==========================================
   RESPONSIVE — TABLET
========================================== */

@media (max-width: 900px) {
    .ibex-about-story {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
        gap: 24px;
    }

    .ibex-about-hero {
        margin-bottom: 34px;
    }

    .ibex-about .ibex-about-vision-content {
        gap: 24px;
    }
}

/* ==========================================
   RESPONSIVE — MOBILE
========================================== */

@media (max-width: 700px) {
    .ibex-about-hero {
        padding: 30px 22px;
        margin-bottom: 32px;
    }

    .ibex-about-hero h2 {
        font-size: clamp(28px, 7vw, 38px);
        letter-spacing: -.4px;
    }

    .ibex-about-hero p {
        font-size: 14px;
    }

    .ibex-about-story {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
        margin-bottom: 36px;
    }

    .ibex-about-section h3,
    .ibex-about-story-heading h3 {
        font-size: 27px;
    }

    .ibex-about-section p,
    .ibex-about-rich-content,
    .ibex-about-rich-content p {
        font-size: 14px;
    }

    .ibex-about-commitments {
        padding: 25px 17px;
        margin-bottom: 34px;
    }

    .ibex-about-values {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .ibex-about-card {
        padding: 17px 14px;
    }

    .ibex-about-card h4 {
        font-size: 15px;
    }

    .ibex-about-card p {
        font-size: 13px;
    }

    .ibex-about .ibex-about-vision {
        padding: 28px 21px;
        margin-bottom: 30px;
    }

    .ibex-about .ibex-about-vision > h3 {
        font-size: 29px;
    }

    .ibex-about .ibex-about-vision-content {
        grid-template-columns: minmax(0, 1fr);
        gap: 25px;
    }

    .ibex-about .ibex-about-vision-item p,
    .ibex-about .ibex-about-mission-item ol {
        font-size: 14px;
    }

    .ibex-about-quote {
        padding: 22px 19px;
        margin-bottom: 30px;
    }

    .ibex-about-cta {
        padding: 32px 19px;
    }

    .ibex-about .ibex-about-cta p {
        font-size: 14px;
    }
}

/* ==========================================
   RESPONSIVE — SMALL MOBILE
========================================== */

@media (max-width: 380px) {
    .ibex-about-values {
        grid-template-columns: minmax(0, 1fr);
    }

    .ibex-about-hero {
        padding: 25px 17px;
    }

    .ibex-about .ibex-about-vision {
        padding: 24px 17px;
    }

    .ibex-about .ibex-about-vision > h3 {
        font-size: 26px;
    }
}

/* Kurangi animasi bagi pengguna yang memintanya */
@media (prefers-reduced-motion: reduce) {
    .ibex-about-card,
    .ibex-about-button {
        transition: none;
    }

    .ibex-about-card:hover {
        transform: none;
    }
}

/* PERBAIKAN KONTRAS BAGIAN VISI & MISI */
.ibex-about .ibex-about-vision {
    background-color: #111111 !important;
    color: #ffffff !important;
}

/* Label bagian */
.ibex-about .ibex-about-vision .ibex-about-eyebrow {
    color: #ff4655 !important;
}

/* Judul utama */
.ibex-about .ibex-about-vision h3 {
    color: #ff4655 !important;
}

/* Semua paragraf di dalam bagian visi-misi */
.ibex-about .ibex-about-vision p,
.ibex-about .ibex-about-vision p *,
.ibex-about .ibex-about-vision .ibex-about-vision-item,
.ibex-about .ibex-about-vision .ibex-about-vision-item *,
.ibex-about .ibex-about-vision .ibex-about-mission-item,
.ibex-about .ibex-about-vision .ibex-about-mission-item * {
    color: #ffffff !important;
}

/* Judul kecil Visi dan Misi */
.ibex-about .ibex-about-vision h4 {
    color: #ff4655 !important;
    font-weight: 900 !important;
}

/* Nomor daftar misi */
.ibex-about .ibex-about-vision li::marker {
    color: #ff4655 !important;
}

/* Jaga dekorasi latar tetap samar */
.ibex-about .ibex-about-vision::after {
    color: rgba(255, 255, 255, 0.04) !important;
}
</style>

<div class="ibex-about">

    {{-- HERO --}}
    @if ($aboutInformation && $aboutInformation->banner_image)
        <section
            class="ibex-about-hero ibex-about-hero-image"
            aria-label="{{ $aboutInformation->title ?? 'Tentang IBEX' }}"
        >
            <img
                src="{{ asset('storage/' . $aboutInformation->banner_image) }}"
                alt="{{ $aboutInformation->title ?? 'IBEX Rainwear Indonesia' }}"
                fetchpriority="high"
            >
        </section>
    @else
        <section class="ibex-about-hero">
            <div class="ibex-about-hero-content">
                <div class="ibex-about-label">
                    {{ $about['hero_label'] }}
                </div>

                <h2>
                    {!! nl2br(e($heroTitle)) !!}
                </h2>

                <p>{{ $about['hero_description'] }}</p>
            </div>
        </section>
    @endif

    {{-- CERITA IBEX --}}
    <section class="ibex-about-section ibex-about-story">

        <div class="ibex-about-story-heading">
            <span class="ibex-about-eyebrow">CERITA KAMI</span>
            <h3>{{ $about['about_heading'] }}</h3>
        </div>

        <div>
            @if ($hasSavedPageContent)
                <div class="ibex-about-rich-content">
                    {!! $savedPageContent !!}
                </div>
            @else
                @foreach ((array) $about['about_paragraphs'] as $paragraph)
                    @if (trim(strip_tags((string) $paragraph)) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            @endif
        </div>

    </section>

    {{-- KOMITMEN IBEX --}}
    <section class="ibex-about-commitments">

        <div class="ibex-about-commitments-heading">
            <span class="ibex-about-eyebrow">STANDAR IBEX</span>

            <h3>{{ $about['commitments_heading'] }}</h3>

            <p>
                Prinsip yang menjadi dasar kami dalam menghadirkan
                perlengkapan hujan untuk aktivitas sehari-hari.
            </p>
        </div>

        <div class="ibex-about-values">
            @foreach ($about['commitments'] as $commitment)
                @if (is_array($commitment) && !empty($commitment['title']))
                    <article class="ibex-about-card">

                        <div class="number">
                            {{ $commitment['number'] ?? sprintf('%02d', $loop->iteration) }}
                        </div>

                        <h4>{{ $commitment['title'] }}</h4>

                        <p>{{ $commitment['description'] ?? '' }}</p>

                    </article>
                @endif
            @endforeach
        </div>

    </section>

    {{-- VISI --}}
    <section class="ibex-about-vision">

        <span class="ibex-about-eyebrow">VISI &amp; MISI</span>
<h3>Visi &amp; Misi</h3>

        <p>{{ $about['vision_description'] }}</p>

    </section>

    {{-- BRAND QUOTE --}}
    <div class="ibex-about-quote">

        <span class="ibex-about-quote-mark" aria-hidden="true">“</span>

        <p>{{ $about['quote'] }}</p>

    </div>

    {{-- CALL TO ACTION --}}
    <section class="ibex-about-cta">

        <h3>{{ $about['cta_heading'] }}</h3>

        <p>{{ $about['cta_description'] }}</p>

        <a href="{{ $ctaUrl }}" class="ibex-about-button">
            {{ $about['cta_button'] }}
            <span aria-hidden="true">&nbsp; →</span>
        </a>

    </section>

</div>

@endsection