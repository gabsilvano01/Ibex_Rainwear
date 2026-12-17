@extends('admin.layouts.app')

@section('title', 'Information')

@section('content')
@php
    $pageRoutes = [
        'about' => 'about',
        'size-guide' => 'size-guide',
        'shipping' => 'shipping',
        'refund-policy' => 'refund-policy',
        'privacy' => 'privacy',
        'terms' => 'terms',
    ];

    $pageIcons = [
        'about' => 'bi-building',
        'size-guide' => 'bi-rulers',
        'shipping' => 'bi-truck',
        'refund-policy' => 'bi-arrow-counterclockwise',
        'privacy' => 'bi-shield-check',
        'terms' => 'bi-file-earmark-text',
    ];

    $totalPages = $pages->count();
    $activePages = $pages->where('status', true)->count();
    $inactivePages = $totalPages - $activePages;
@endphp

<div class="ibex-information-page">
    <header class="ibex-page-header">
        <div>
            <span class="ibex-page-eyebrow">PENGELOLAAN WEBSITE</span>
            <h1>Information</h1>
            <p>Kelola konten halaman informasi yang ditampilkan pada website IBEX Rainwear.</p>
        </div>
    </header>

    @if (session('success'))
        <div class="ibex-alert ibex-alert--success" role="status">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="ibex-alert ibex-alert--error" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="ibex-alert ibex-alert--error" role="alert">
            <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <section class="ibex-summary" aria-label="Ringkasan halaman informasi">
        <article class="ibex-summary-card">
            <div class="ibex-summary-icon">
                <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
            </div>
            <div>
                <span>Total Halaman</span>
                <strong>{{ $totalPages }}</strong>
            </div>
        </article>

        <article class="ibex-summary-card">
            <div class="ibex-summary-icon ibex-summary-icon--active">
                <i class="bi bi-check-circle" aria-hidden="true"></i>
            </div>
            <div>
                <span>Aktif</span>
                <strong>{{ $activePages }}</strong>
            </div>
        </article>

        <article class="ibex-summary-card">
            <div class="ibex-summary-icon ibex-summary-icon--inactive">
                <i class="bi bi-eye-slash" aria-hidden="true"></i>
            </div>
            <div>
                <span>Nonaktif</span>
                <strong>{{ $inactivePages }}</strong>
            </div>
        </article>
    </section>

    <section class="ibex-card">
        <div class="ibex-card-header">
            <div>
                <h2>Halaman Informasi Website</h2>
                <p>Pilih halaman untuk mengubah kontennya. Perubahan akan ditampilkan pada halaman frontend terkait.</p>
            </div>
            <span class="ibex-count">{{ $totalPages }} halaman</span>
        </div>

        <div class="ibex-table-wrapper">
            <table class="ibex-table">
                <thead>
                    <tr>
                        <th class="ibex-column-number">#</th>
                        <th>Nama Halaman</th>
                        <th>URL Frontend</th>
                        <th>Status</th>
                        <th>Urutan</th>
                        <th class="ibex-column-action">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pages as $index => $page)
                        @php
                            $frontendRoute = $pageRoutes[$page->slug] ?? null;
                            $frontendUrl = $frontendRoute && \Illuminate\Support\Facades\Route::has($frontendRoute)
                                ? route($frontendRoute)
                                : url('/' . $page->slug);
                            $pageIcon = $pageIcons[$page->slug] ?? 'bi-file-text';
                        @endphp

                        <tr>
                            <td class="ibex-number">{{ $index + 1 }}</td>
                            <td>
                                <div class="ibex-information-name">
                                    <span class="ibex-information-icon">
                                        <i class="bi {{ $pageIcon }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="ibex-information-text">
                                        <strong>{{ $page->title }}</strong>
                                        <small>Halaman informasi IBEX Rainwear</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <a class="ibex-frontend-link"
                                   href="{{ $frontendUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    /{{ $page->slug }}
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            </td>
                            <td>
                                @if ($page->status)
                                    <span class="ibex-status ibex-status--active">
                                        <span></span> Aktif
                                    </span>
                                @else
                                    <span class="ibex-status ibex-status--inactive">
                                        <span></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="ibex-order">{{ $page->sort_order ?? 0 }}</td>
                            <td>
                                <a href="{{ route('admin.information-pages.edit', $page) }}"
                                   class="ibex-edit-button">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="ibex-empty">
                                    <i class="bi bi-file-earmark-x" aria-hidden="true"></i>
                                    <strong>Belum ada halaman informasi</strong>
                                    <span>Data halaman informasi belum tersedia.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <p class="ibex-information-note">
        <i class="bi bi-info-circle" aria-hidden="true"></i>
        Halaman yang berstatus nonaktif tidak akan ditampilkan oleh route frontend yang memeriksa status publikasi.
    </p>
</div>

<style>
    .ibex-information-page {
        width: 100%;
        max-width: 1500px;
        margin: 0 auto;
        padding: 30px clamp(16px, 2.2vw, 35px) 48px;
        color: #202124;
    }

    .ibex-information-page *,
    .ibex-information-page *::before,
    .ibex-information-page *::after {
        box-sizing: border-box;
    }

    .ibex-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 26px;
    }

    .ibex-page-eyebrow {
        display: inline-block;
        margin-bottom: 7px;
        color: #d71920;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
    }

    .ibex-page-header h1 {
        margin: 0;
        color: #171717;
        font-size: clamp(25px, 2vw, 30px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.6px;
    }

    .ibex-page-header p {
        max-width: 650px;
        margin: 7px 0 0;
        color: #858585;
        font-size: 13px;
        line-height: 1.65;
    }

    .ibex-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
        padding: 13px 16px;
        border: 1px solid;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.6;
    }

    .ibex-alert > i {
        margin-top: 1px;
        font-size: 15px;
    }

    .ibex-alert--success {
        border-color: #dcefe1;
        background: #f5fbf6;
        color: #28763b;
    }

    .ibex-alert--error {
        border-color: #f3d5d5;
        background: #fff7f7;
        color: #a51d24;
    }

    .ibex-alert ul {
        margin: 5px 0 0;
        padding-left: 18px;
    }

    .ibex-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .ibex-summary-card {
        display: flex;
        align-items: center;
        gap: 13px;
        min-height: 88px;
        padding: 17px 19px;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .025);
    }

    .ibex-summary-icon {
        display: flex;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #f3f3f3;
        color: #555;
        font-size: 17px;
    }

    .ibex-summary-icon--active {
        background: #f1f8f3;
        color: #27813c;
    }

    .ibex-summary-icon--inactive {
        background: #f6f6f6;
        color: #999;
    }

    .ibex-summary-card span {
        display: block;
        margin-bottom: 4px;
        color: #999;
        font-size: 11px;
    }

    .ibex-summary-card strong {
        color: #171717;
        font-size: 22px;
        line-height: 1.2;
    }

    .ibex-card {
        overflow: hidden;
        border: 1px solid #e7e7e7;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .025);
    }

    .ibex-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 22px;
        border-bottom: 1px solid #eee;
    }

    .ibex-card-header h2 {
        margin: 0;
        color: #222;
        font-size: 16px;
        font-weight: 700;
    }

    .ibex-card-header p {
        margin: 5px 0 0;
        color: #999;
        font-size: 11px;
        line-height: 1.6;
    }

    .ibex-count {
        flex: 0 0 auto;
        padding: 6px 10px;
        border-radius: 20px;
        background: #f6f6f6;
        color: #777;
        font-size: 10px;
        font-weight: 600;
    }

    .ibex-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .ibex-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .ibex-table th {
        padding: 13px 17px;
        border-bottom: 1px solid #ededed;
        background: #fafafa;
        color: #929292;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ibex-table td {
        padding: 15px 17px;
        border-bottom: 1px solid #f0f0f0;
        color: #555;
        font-size: 12px;
        vertical-align: middle;
    }

    .ibex-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ibex-table tbody tr {
        transition: background .15s ease;
    }

    .ibex-table tbody tr:hover {
        background: #fcfcfc;
    }

    .ibex-column-number {
        width: 55px;
    }

    .ibex-column-action {
        width: 100px;
    }

    .ibex-number,
    .ibex-order {
        color: #888;
        font-variant-numeric: tabular-nums;
    }

    .ibex-information-name {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .ibex-information-icon {
        display: flex;
        flex: 0 0 39px;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        border: 1px solid #f7dddd;
        border-radius: 9px;
        background: #fff4f4;
        color: #d71920;
        font-size: 15px;
    }

    .ibex-information-text strong {
        display: block;
        color: #222;
        font-size: 12px;
        font-weight: 700;
    }

    .ibex-information-text small {
        display: block;
        margin-top: 4px;
        color: #aaa;
        font-size: 10px;
    }

    .ibex-frontend-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #777;
        font-family: monospace;
        font-size: 11px;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .ibex-frontend-link:hover {
        color: #d71920;
        text-decoration: underline;
    }

    .ibex-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ibex-status > span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }

    .ibex-status--active {
        background: #eff8f1;
        color: #27783a;
    }

    .ibex-status--active > span {
        background: #27783a;
    }

    .ibex-status--inactive {
        background: #f4f4f4;
        color: #999;
    }

    .ibex-status--inactive > span {
        background: #aaa;
    }

    .ibex-edit-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 0 12px;
        border: 1px solid #dedede;
        border-radius: 6px;
        background: #fff;
        color: #555;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: .18s ease;
        white-space: nowrap;
    }

    .ibex-edit-button:hover {
        border-color: #b5121b;
        background: #b5121b;
        color: #fff;
    }

    .ibex-edit-button:focus-visible,
    .ibex-frontend-link:focus-visible {
        outline: 3px solid rgba(215, 25, 32, .22);
        outline-offset: 3px;
    }

    .ibex-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 210px;
        padding: 30px 18px;
        text-align: center;
    }

    .ibex-empty i {
        margin-bottom: 10px;
        color: #ccc;
        font-size: 28px;
    }

    .ibex-empty strong {
        color: #444;
        font-size: 13px;
    }

    .ibex-empty span {
        margin-top: 5px;
        color: #aaa;
        font-size: 11px;
    }

    .ibex-information-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin: 14px 2px 0;
        color: #929292;
        font-size: 11px;
        line-height: 1.6;
    }

    .ibex-information-note i {
        margin-top: 1px;
        color: #d71920;
    }

    @media (max-width: 900px) {
        .ibex-information-page {
            padding: 24px 18px 38px;
        }

        .ibex-summary {
            gap: 12px;
        }

        .ibex-summary-card {
            padding: 14px;
        }
    }

    @media (max-width: 620px) {
        .ibex-information-page {
            padding: 20px 14px 32px;
        }

        .ibex-summary {
            grid-template-columns: 1fr;
        }

        .ibex-summary-card {
            min-height: 72px;
        }

        .ibex-card-header {
            align-items: flex-start;
            padding: 16px;
        }

        .ibex-card-header p {
            max-width: 270px;
        }
    }
</style>
@endsection
