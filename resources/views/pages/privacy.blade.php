@extends('layouts.app')

@section('content')
@php
    $pageTitle = $information->title ?? 'Kebijakan Privasi';
    $pageContent = $information->content ?? '';

    // Ambil judul bagian dari konten HTML yang disimpan admin.
    preg_match_all(
        '/<h2\b[^>]*>(.*?)<\/h2>/is',
        $pageContent,
        $headingMatches
    );

    $sections = collect($headingMatches[1] ?? [])
        ->map(fn ($heading) => trim(strip_tags($heading)))
        ->filter()
        ->values();
@endphp

<style>
    .ibex-policy {
        --policy-red: #d71920;
        --policy-text: #202124;
        --policy-muted: #737780;
        --policy-border: #e5e7eb;

        width: 100%;
        max-width: 1240px;
        margin: 0 auto;
        padding: 65px 28px 90px;
        color: var(--policy-text);
    }

    .ibex-policy *,
    .ibex-policy *::before,
    .ibex-policy *::after {
        box-sizing: border-box;
    }

    .ibex-policy__header {
        text-align: center;
        margin-bottom: 48px;
    }

    .ibex-policy__eyebrow {
        display: inline-block;
        margin-bottom: 12px;
        color: var(--policy-red);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .ibex-policy__header h1 {
        margin: 0 0 12px;
        color: #111;
        font-size: clamp(29px, 4vw, 43px);
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.8px;
    }

    .ibex-policy__subtitle {
        margin: 0;
        color: var(--policy-muted);
        font-size: 14px;
    }

    .ibex-policy__layout {
        display: grid;
        grid-template-columns: 255px minmax(0, 1fr);
        align-items: start;
        gap: 38px;
    }

    .ibex-policy__sidebar {
        position: sticky;
        top: 115px;
        padding: 20px;
        border: 1px solid var(--policy-border);
        border-radius: 12px;
        background: #fff;
    }

    .ibex-policy__sidebar-title {
        margin: 0 0 12px;
        color: #888;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .ibex-policy__nav {
        display: flex;
        flex-direction: column;
    }

    .ibex-policy__nav a {
        display: block;
        padding: 13px 0;
        border-bottom: 1px solid #eee;
        color: #454950;
        font-size: 12px;
        line-height: 1.6;
        font-weight: 600;
        text-decoration: none;
        transition: color .2s ease;
    }

    .ibex-policy__nav a:last-child {
        border-bottom: 0;
    }

    .ibex-policy__nav a:hover {
        color: var(--policy-red);
    }

    .ibex-policy__document {
        min-width: 0;
        padding: 36px 38px;
        border: 1px solid var(--policy-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 5px 22px rgba(0, 0, 0, .035);
    }

    .ibex-policy__updated {
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--policy-border);
        color: var(--policy-muted);
        font-size: 12px;
    }

    .ibex-policy__content {
        overflow-wrap: anywhere;
        color: #50545c;
        font-size: 14px;
        line-height: 1.95;
    }

    .ibex-policy__content h2 {
        margin: 34px 0 13px;
        padding-top: 4px;
        color: #17191d;
        font-size: 21px;
        line-height: 1.5;
        font-weight: 800;
        scroll-margin-top: 125px;
    }

    .ibex-policy__content h2:first-child {
        margin-top: 0;
    }

    .ibex-policy__content h3 {
        margin: 24px 0 10px;
        color: #222;
        font-size: 16px;
        font-weight: 750;
    }

    .ibex-policy__content p {
        margin: 0 0 16px;
    }

    .ibex-policy__content ul,
    .ibex-policy__content ol {
        margin: 12px 0 22px;
        padding-left: 25px;
    }

    .ibex-policy__content li {
        margin-bottom: 9px;
        padding-left: 3px;
    }

    .ibex-policy__content a {
        color: var(--policy-red);
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .ibex-policy__content strong {
        color: #24262b;
    }

    .ibex-policy__content blockquote {
        margin: 20px 0;
        padding: 18px 20px;
        border-left: 4px solid var(--policy-red);
        border-radius: 0 8px 8px 0;
        background: #f7f7f8;
    }

    .ibex-policy__empty {
        padding: 22px;
        border: 1px dashed var(--policy-border);
        border-radius: 9px;
        color: var(--policy-muted);
        text-align: center;
    }

    @media (max-width: 850px) {
        .ibex-policy {
            padding: 45px 20px 65px;
        }

        .ibex-policy__layout {
            grid-template-columns: 1fr;
            gap: 22px;
        }

        .ibex-policy__sidebar {
            position: static;
        }

        .ibex-policy__nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 20px;
        }

        .ibex-policy__document {
            padding: 28px;
        }
    }

    @media (max-width: 520px) {
        .ibex-policy {
            padding: 35px 15px 50px;
        }

        .ibex-policy__header {
            margin-bottom: 30px;
        }

        .ibex-policy__document {
            padding: 22px 18px;
        }

        .ibex-policy__nav {
            grid-template-columns: 1fr;
        }

        .ibex-policy__content {
            font-size: 13px;
        }

        .ibex-policy__content h2 {
            font-size: 19px;
        }
    }
</style>

<div class="ibex-policy">
    <header class="ibex-policy__header">
        <span class="ibex-policy__eyebrow">IBEX Rainwear</span>

        <h1>{{ $pageTitle }}</h1>

        <p class="ibex-policy__subtitle">
            Informasi mengenai perlindungan dan penggunaan data pribadi Anda.
        </p>
    </header>

    <div class="ibex-policy__layout">
        <aside class="ibex-policy__sidebar">
            <h2 class="ibex-policy__sidebar-title">DAFTAR ISI</h2>

            <nav class="ibex-policy__nav" aria-label="Daftar isi kebijakan">
                @forelse ($sections as $index => $section)
                    <a href="#privacy-section-{{ $index + 1 }}">
                        {{ $index + 1 }}. {{ $section }}
                    </a>
                @empty
                    <span class="ibex-policy__nav a">
                        Konten belum tersedia.
                    </span>
                @endforelse
            </nav>
        </aside>

        <main class="ibex-policy__document">
            <div class="ibex-policy__updated">
                Terakhir diperbarui:
                {{ $information->updated_at
                    ? $information->updated_at->translatedFormat('d F Y')
                    : now()->translatedFormat('d F Y') }}
            </div>

            @if (trim($pageContent) !== '')
                <article class="ibex-policy__content">
                    @php
                        $sectionIndex = 0;

                        $pageContent = preg_replace_callback(
                            '/<h2\b([^>]*)>/i',
                            function ($match) use (&$sectionIndex) {
                                $sectionIndex++;

                                return '<h2 id="privacy-section-' .
                                    $sectionIndex . '"' .
                                    $match[1] . '>';
                            },
                            $pageContent
                        );
                    @endphp

                    {!! $pageContent !!}
                </article>
            @else
                <div class="ibex-policy__empty">
                    Konten kebijakan privasi belum diisi.
                    Silakan tambahkan melalui halaman admin.
                </div>
            @endif
        </main>
    </div>
</div>
@endsection
