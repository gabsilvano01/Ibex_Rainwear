@extends('admin.layouts.app')

@section('title', 'Banner Management')

@section('content')


 {{-- Flaticon --}}
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">

<style>
    .banner-page {
        padding: 10px 5px 40px;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
        color: #222;
        -webkit-font-smoothing: antialiased;
    }

    .banner-page *,
    .banner-page *::before,
    .banner-page *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       HEADER
    ========================================================= */

    .banner-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .banner-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-left: auto;
    }

    .banner-header-actions .btn-add {
        white-space: nowrap;
    }

    .banner-title {
        margin: 0;
        color: #161616;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.35px;
    }

    .banner-subtitle {
        margin: 6px 0 0;
        color: #777;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.5;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 13px;
        min-height: 38px;
        border-radius: 8px;
        background: #d71920;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        transition: .2s ease;
    }

    .btn-add:hover {
        background: #b9151b;
        color: #fff;
        transform: translateY(-1px);
    }

    /* =========================================================
       ALERT
    ========================================================= */

    .alert-success {
        margin-bottom: 20px;
        padding: 13px 16px;
        border-radius: 10px;
        background: #effaf2;
        border: 1px solid #bce5c5;
        color: #176b2c;
        font-size: 13px;
        font-weight: 600;
    }

    /* =========================================================
       STAT CARDS
    ========================================================= */

    .banner-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .stat-card {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 70px;
        padding: 12px 13px;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 11px;
        box-shadow: 0 3px 12px rgba(0,0,0,.025);
    }

    .stat-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #f6f6f6;
        color: #555;
        font-size: 14px;
    }

    .stat-icon i, .empty-icon i, .btn-add i, .action-btn i, .banner-link i {
        font-size: inherit;
        line-height: 1;
    }

    .stat-icon i {
        font-size: 15px;
        line-height: 1;
    }

    .empty-icon i {
        font-size: 28px;
    }

    .stat-label {
        color: #888;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.3;
    }

    .stat-value {
        margin-top: 2px;
        color: #171717;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.2;
    }

    /* =========================================================
       TOOLBAR
    ========================================================= */

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        padding: 13px 15px;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 11px;
    }

    .toolbar-info {
        color: #666;
        font-size: 13px;
    }

    .toolbar-info strong {
        color: #171717;
    }

    .filter-select {
        min-height: 40px;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        color: #333;
        font-size: 12px;
    }

    /* =========================================================
       BANNER GRID
    ========================================================= */

    .banner-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    /* =========================================================
       BANNER CARD
    ========================================================= */

    .banner-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(0,0,0,.035);
        transition: .2s ease;
    }

    .banner-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,.07);
        transform: translateY(-2px);
    }

    /* =========================================================
       IMAGE PREVIEW
    ========================================================= */

    .banner-image-wrapper {
        position: relative;
        width: 100%;
        background: #eee;
        overflow: hidden;
    }

    .banner-image-wrapper.hero {
        aspect-ratio: 1920 / 650;
    }

    .banner-image-wrapper.promo {
        aspect-ratio: 600 / 300;
    }

    .banner-image-wrapper.full_width {
        aspect-ratio: 1920 / 450;
    }

    .banner-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .image-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 12px;
        pointer-events: none;
    }

    /* =========================================================
       BADGES
    ========================================================= */

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 8px;
        border-radius: 16px;
        font-size: 9px;
        font-weight: 600;
        line-height: 1;
    }

    .badge-type {
        background: rgba(0,0,0,.75);
        color: #fff;
        backdrop-filter: blur(4px);
    }

    .badge-active {
        background: #16a34a;
        color: #fff;
    }

    .badge-inactive {
        background: #666;
        color: #fff;
    }

    /* =========================================================
       CARD BODY
    ========================================================= */

    .banner-body {
        padding: 16px;
    }

    .banner-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
    }

    .banner-name {
        margin: 0;
        color: #171717;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        letter-spacing: -0.15px;
    }

    .banner-order {
        min-width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 8px;
        background: #f3f3f3;
        color: #555;
        font-size: 12px;
        font-weight: 800;
    }

    /* =========================================================
       INFO
    ========================================================= */

    .banner-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 15px;
    }

    .info-item {
        padding: 11px;
        border-radius: 9px;
        background: #f8f8f8;
    }

    .info-label {
        color: #999;
        font-size: 9px;
        text-transform: uppercase;
        letter-spacing: .4px;
        font-weight: 700;
    }

    .info-value {
        margin-top: 4px;
        color: #333;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.4;
    }

    /* =========================================================
       LINK
    ========================================================= */

    .banner-link {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 14px;
        padding: 10px 11px;
        border-radius: 9px;
        background: #fafafa;
        border: 1px solid #eee;
        color: #666;
        font-size: 11px;
        overflow: hidden;
    }

    .banner-link strong {
        color: #333;
        flex-shrink: 0;
    }

    .banner-link span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* =========================================================
       ACTIONS
    ========================================================= */

    .banner-actions {
        display: flex;
        gap: 8px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .action-btn {
        flex: 1;
        min-height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 0;
    }

    .action-edit {
        background: #f1f1f1;
        color: #333;
    }

    .action-edit:hover {
        background: #e5e5e5;
        color: #111;
    }

    .action-delete {
        background: #fff1f1;
        color: #d71920;
    }

    .action-delete:hover {
        background: #ffe1e1;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .empty-state {
        padding: 42px 20px;
        text-align: center;
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 16px;
    }

    .empty-icon {
        font-size: 30px;
        margin-bottom: 12px;
    }

    .empty-title {
        margin: 0;
        color: #333;
        font-size: 16px;
        font-weight: 700;
    }

    .empty-text {
        margin: 7px 0 20px;
        color: #888;
        font-size: 13px;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {

        .banner-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .banner-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {

        .banner-page {
            padding: 5px 0 30px;
        }

        .banner-header {
            align-items: stretch;
            flex-direction: column;
        }

        .banner-header-actions {
            width: 100%;
            justify-content: flex-end;
            margin-left: 0;
        }

        .banner-stats {
            grid-template-columns: 1fr;
        }

        .toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .banner-info {
            grid-template-columns: 1fr;
        }

        .banner-body {
            padding: 15px;
        }
    }
</style>


<div class="banner-page">

    {{-- =========================================================
       HEADER
    ========================================================= --}}

    <div class="banner-header">

        <div>
            <h1 class="banner-title">
                Banner Management
            </h1>

            <p class="banner-subtitle">
                Kelola banner yang ditampilkan pada website IBEX Rainwear.
            </p>
        </div>

        <div class="banner-header-actions">
            <a
                href="{{ route('admin.banners.create') }}"
                class="btn-add"
            >
                <i class="fi fi-rr-plus-small"></i>
                Tambah Banner
            </a>

            <a
                href="{{ route('admin.member-sliders.index') }}"
                class="btn-add"
                style="background: #222;"
            >
                Kelola Member Slider
            </a>
        </div>

    </div>


    {{-- =========================================================
       SUCCESS MESSAGE
    ========================================================= --}}

    @if (session('success'))

        <div class="alert-success">
            <i class="fi fi-rr-check"></i> {{ session('success') }}
        </div>

    @endif


    {{-- =========================================================
       STATISTICS
    ========================================================= --}}

    @php

        $totalBanners = $banners->count();

        $activeBanners = $banners
            ->where('status', true)
            ->count();

        $inactiveBanners = $banners
            ->where('status', false)
            ->count();

        $heroBanners = $banners
            ->where('type', 'hero')
            ->count();

    @endphp


    <div class="banner-stats">

        <div class="stat-card">

            <div class="stat-icon">
                <i class="fi fi-rr-picture"></i>
            </div>

            <div>
                <div class="stat-label">
                    Total Banner
                </div>

                <div class="stat-value">
                    {{ $totalBanners }}
                </div>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                <i class="fi fi-rr-check"></i>
            </div>

            <div>
                <div class="stat-label">
                    Banner Aktif
                </div>

                <div class="stat-value">
                    {{ $activeBanners }}
                </div>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                <i class="fi fi-rr-circle"></i>
            </div>

            <div>
                <div class="stat-label">
                    Banner Nonaktif
                </div>

                <div class="stat-value">
                    {{ $inactiveBanners }}
                </div>
            </div>

        </div>


        <div class="stat-card">

            <div class="stat-icon">
                <i class="fi fi-rr-star"></i>
            </div>

            <div>
                <div class="stat-label">
                    Hero Banner
                </div>

                <div class="stat-value">
                    {{ $heroBanners }}
                </div>
            </div>

        </div>

    </div>


    {{-- =========================================================
       TOOLBAR
    ========================================================= --}}

    <div class="toolbar">

        <div class="toolbar-info">

            Menampilkan
            <strong>{{ $totalBanners }}</strong>
            banner

        </div>

    </div>


    {{-- =========================================================
       BANNER LIST
    ========================================================= --}}

    @if ($banners->count())

        <div class="banner-grid">

            @foreach ($banners as $banner)

                @php

                    $typeLabel = match ($banner->type) {
                        'hero' => 'Hero Banner',
                        'promo' => 'Promo / Home',
                        'full_width' => 'Full Width Banner',
                        default => 'Banner',
                    };

                    $sizeLabel = match ($banner->type) {
                        'hero' => '1920 × 650 px',
                        'promo' => '600 × 300 px',
                        'full_width' => '1920 × 450 px',
                        default => '-',
                    };

                    $placementLabel = match ($banner->type) {
                        'hero' => 'Homepage - Bagian Atas',
                        'promo' => 'Homepage - Bagian Tengah',
                        'full_width' => 'Homepage - Bagian Bawah',
                        default => '-',
                    };

                @endphp


                <div class="banner-card">

                    {{-- =================================================
                       IMAGE
                    ================================================= --}}

                    <div class="banner-image-wrapper {{ $banner->type }}">

                        <img
                            src="{{ asset('storage/' . $banner->image) }}"
                            alt="{{ $banner->title }}"
                            class="banner-image"
                        >

                        <div class="image-overlay">

                            <span class="badge badge-type">
                                {{ $typeLabel }}
                            </span>


                            @if ($banner->status)

                                <span class="badge badge-active">
                                    <i class="fi fi-rr-check"></i> Aktif
                                </span>

                            @else

                                <span class="badge badge-inactive">
                                    <i class="fi fi-rr-cross-small"></i> Nonaktif
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- =================================================
                       BODY
                    ================================================= --}}

                    <div class="banner-body">

                        <div class="banner-card-header">

                            <div>

                                <h2 class="banner-name">
                                    {{ $banner->title }}
                                </h2>

                                @if ($banner->subtitle)

                                    <div style="
                                        margin-top:5px;
                                        color:#888;
                                        font-size:12px;
                                    ">
                                        {{ $banner->subtitle }}
                                    </div>

                                @endif

                            </div>


                            <div class="banner-order">

                                #{{ $banner->sort_order }}

                            </div>

                        </div>


                        {{-- INFO --}}
                        <div class="banner-info">

                            <div class="info-item">

                                <div class="info-label">
                                    Ukuran
                                </div>

                                <div class="info-value">
                                    {{ $banner->recommended_size ?: $sizeLabel }}
                                </div>

                            </div>


                            <div class="info-item">

                                <div class="info-label">
                                    Posisi
                                </div>

                                <div class="info-value">
                                    {{ $banner->placement ?: $placementLabel }}
                                </div>

                            </div>

                        </div>


                        {{-- LINK --}}
                        <div class="banner-link">

                            <strong>
                                <i class="fi fi-rr-link"></i> Link
                            </strong>

                            @if ($banner->link)

                                <span>
                                    {{ $banner->link }}
                                </span>

                            @else

                                <span>
                                    Tidak ada link
                                </span>

                            @endif

                        </div>


                        {{-- BUTTON --}}
                        @if ($banner->button_text)

                            <div style="
                                margin-bottom:15px;
                                color:#666;
                                font-size:11px;
                            ">

                                Tombol:
                                <strong style="color:#333;">
                                    {{ $banner->button_text }}
                                </strong>

                                @if ($banner->button_link)
                                    → {{ $banner->button_link }}
                                @endif

                            </div>

                        @endif


                        {{-- ACTION --}}
                        <div class="banner-actions">

                            <a
                                href="{{ route('admin.banners.edit', $banner) }}"
                                class="action-btn action-edit"
                            >
                                <i class="fi fi-rr-edit"></i> Edit
                            </a>


                            <form
                                action="{{ route('admin.banners.destroy', $banner) }}"
                                method="POST"
                                style="flex:1;"
                                onsubmit="return confirm('Yakin ingin menghapus banner ini?');"
                            >

                                @csrf

                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="action-btn action-delete"
                                    style="width:100%;"
                                >
                                    <i class="fi fi-rr-trash"></i> Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        {{-- EMPTY --}}
        <div class="empty-state">

            <div class="empty-icon">
                <i class="fi fi-rr-picture"></i>
            </div>

            <h2 class="empty-title">
                Belum Ada Banner
            </h2>

            <p class="empty-text">
                Tambahkan banner pertama untuk ditampilkan di website IBEX Rainwear.
            </p>

            <a
                href="{{ route('admin.banners.create') }}"
                class="btn-add"
            >
                <i class="fi fi-rr-plus-small"></i>
                Tambah Banner
            </a>

        </div>

    @endif

</div>

@endsection