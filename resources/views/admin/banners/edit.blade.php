@extends('admin.layouts.app')
@section('title', 'Edit Banner')
@section('content')
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/3.0.0/uicons-regular-rounded/css/uicons-regular-rounded.css">
<style>
    .banner-edit-page {
        padding: 10px 5px 40px;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Arial, sans-serif;
        color: #222;
        -webkit-font-smoothing: antialiased;
    }
    .banner-edit-page *,
    .banner-edit-page *::before,
    .banner-edit-page *::after {
        box-sizing: border-box;
    }
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }
    .page-title {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.35px;
        color: #161616;
    }
    .page-subtitle {
        margin: 6px 0 0;
        color: #777;
        font-size: 13px;
        font-weight: 400;
        line-height: 1.5;
    }
    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 9px 13px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        color: #333;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        transition: .2s ease;
    }
    .back-btn:hover {
        background: #f5f5f5;
        color: #111;
    }
    .banner-form-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(320px, .8fr);
        gap: 24px;
        align-items: start;
    }
    .form-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .03);
        box-sizing: border-box;
    }
    .card-title {
        margin: 0 0 5px;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.3;
        color: #171717;
        letter-spacing: -0.15px;
    }
    .card-description {
        margin: 0 0 20px;
        color: #888;
        font-size: 12px;
        line-height: 1.5;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-label {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }
    .required {
        color: #d71920;
    }
    .form-control,
    .form-select {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        color: #222;
        font-size: 13px;
        outline: none;
        transition: .2s ease;
        box-sizing: border-box;
    }
    textarea.form-control {
        min-height: 105px;
        resize: vertical;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215, 25, 32, .08);
    }
    .input-error {
        margin-top: 6px;
        color: #d71920;
        font-size: 12px;
    }
    .two-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }
    .type-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .type-option {
        position: relative;
    }
    .type-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .type-label {
        display: block;
        min-height: 94px;
        padding: 13px;
        border: 1px solid #ddd;
        border-radius: 10px;
        cursor: pointer;
        background: #fff;
        transition: .2s ease;
        box-sizing: border-box;
    }
    .type-label:hover {
        border-color: #bbb;
        transform: translateY(-1px);
    }
    .type-option input:checked + .type-label {
        border-color: #d71920;
        background: #fff6f6;
        box-shadow: 0 0 0 2px rgba(215, 25, 32, .08);
    }
    .type-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #f6f6f6;
        color: #d71920;
        margin-bottom: 9px;
        font-size: 15px;
        line-height: 1;
        transition: .2s ease;
    }
    .type-label:hover .type-icon,
    .type-option input:checked + .type-label .type-icon {
        background: #d71920;
        color: #fff;
        transform: translateY(-1px);
    }
    .ui-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .back-btn i,
    .btn i,
    .type-icon i,
    .upload-icon i,
    .preview-placeholder-icon i {
        font-size: 14px;
        line-height: 1;
    }
    .type-name {
        display: block;
        color: #222;
        font-size: 12px;
        font-weight: 600;
    }
    .type-size {
        display: block;
        margin-top: 5px;
        color: #888;
        font-size: 11px;
        line-height: 1.4;
    }
    .recommended-box {
        padding: 13px;
        border-radius: 9px;
        background: #f8f8f8;
        border: 1px solid #e8e8e8;
        margin-top: 12px;
    }
    .recommended-label {
        color: #888;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
    }
    .recommended-value {
        margin-top: 4px;
        color: #171717;
        font-size: 14px;
        font-weight: 700;
    }
    .recommended-placement {
        margin-top: 4px;
        color: #777;
        font-size: 12px;
    }
    .upload-area {
        position: relative;
        border: 1px dashed #d5d5d5;
        border-radius: 10px;
        min-height: 165px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 20px;
        cursor: pointer;
        background: #fafafa;
        transition: .2s ease;
        overflow: hidden;
    }
    .upload-area:hover {
        border-color: #d71920;
        background: #fffafa;
    }
    .upload-area input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    .upload-content {
        pointer-events: none;
    }
    .upload-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 9px;
        border-radius: 9px;
        background: #fff4f4;
        color: #d71920;
        font-size: 15px;
        line-height: 1;
    }
    .upload-title {
        color: #333;
        font-size: 13px;
        font-weight: 600;
    }
    .upload-info {
        margin-top: 5px;
        color: #888;
        font-size: 12px;
    }
    .preview-wrapper {
        display: none;
        margin-top: 15px;
    }
    .preview-wrapper.show {
        display: block;
    }
    .preview-image {
        width: 100%;
        max-height: 300px;
        object-fit: contain;
        border: 1px solid #e5e5e5;
        border-radius: 12px;
        background: #f5f5f5;
    }
    .status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 13px;
        border: 1px solid #e5e5e5;
        border-radius: 11px;
    }
    .status-info strong {
        display: block;
        color: #222;
        font-size: 14px;
    }
    .status-info span {
        display: block;
        margin-top: 3px;
        color: #888;
        font-size: 12px;
    }
    .switch {
        position: relative;
        width: 48px;
        height: 26px;
        flex-shrink: 0;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        inset: 0;
        background: #ccc;
        border-radius: 30px;
        cursor: pointer;
        transition: .2s ease;
    }
    .slider:before {
        content: "";
        position: absolute;
        width: 20px;
        height: 20px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s ease;
        box-shadow: 0 1px 3px rgba(0,0,0,.2);
    }
    .switch input:checked + .slider {
        background: #16a34a;
    }
    .switch input:checked + .slider:before {
        transform: translateX(22px);
    }
    .preview-card {
        position: sticky;
        top: 20px;
    }
    .preview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }
    .preview-badge {
        padding: 5px 9px;
        border-radius: 20px;
        background: #f3f3f3;
        color: #666;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .banner-preview {
        position: relative;
        width: 100%;
        aspect-ratio: 1920 / 650;
        overflow: hidden;
        border-radius: 12px;
        background: #ececec;
    }
    .banner-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: none;
    }
    .banner-preview img.show {
        display: block;
    }
    .preview-placeholder {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #999;
        text-align: center;
        padding: 20px;
    }
    .preview-placeholder-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 9px;
        border-radius: 9px;
        background: #f5f5f5;
        color: #d71920;
        font-size: 15px;
        line-height: 1;
    }
    .preview-placeholder strong {
        color: #777;
        font-size: 13px;
    }
    .preview-placeholder span {
        margin-top: 5px;
        font-size: 11px;
    }
    .preview-info {
        margin-top: 15px;
        padding: 15px;
        background: #f8f8f8;
        border-radius: 11px;
    }
    .preview-info-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 7px 0;
        border-bottom: 1px solid #e9e9e9;
        font-size: 12px;
    }
    .preview-info-row:last-child {
        border-bottom: 0;
    }
    .preview-info-row span:first-child {
        color: #888;
    }
    .preview-info-row span:last-child {
        color: #222;
        font-weight: 700;
        text-align: right;
    }
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .btn {
        min-height: 38px;
        padding: 9px 14px;
        border-radius: 8px;
        border: 0;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
    }
    .btn-secondary {
        background: #f1f1f1;
        color: #333;
    }
    .btn-primary {
        background: #d71920;
        color: #fff;
    }
    .btn-primary:hover {
        background: #b9151b;
    }
    @media (max-width: 1000px) {
        .banner-form-layout {
            grid-template-columns: 1fr;
        }
        .preview-card {
            position: static;
        }
    }
    @media (max-width: 700px) {
        .page-header {
            align-items: flex-start;
            flex-direction: column;
        }
        .two-columns,
        .type-options {
            grid-template-columns: 1fr;
        }
        .form-card {
            padding: 18px;
        }
    }
</style>
<div class="banner-create-page">
    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Banner</h1>
            <p class="page-subtitle">
                Perbarui informasi dan gambar banner IBEX Rainwear.
            </p>
        </div>
        <a href="{{ route('admin.banners.index') }}" class="back-btn">
            <i class="fi fi-rr-arrow-left ui-icon"></i> Kembali
        </a>
    </div>
    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
        <div style="
            margin-bottom:20px;
            padding:15px;
            border-radius:10px;
            background:#fff1f1;
            border:1px solid #f3b5b5;
            color:#a40000;
        ">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form
        action="{{ route('admin.banners.update', $banner) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')
        <div class="banner-form-layout">
            {{-- ===================================================== --}}
            {{-- KOLOM KIRI --}}
            {{-- ===================================================== --}}
            <div>
                {{-- INFORMASI BANNER --}}
                <div class="form-card">
                    <h2 class="card-title">Informasi Banner</h2>
                    <p class="card-description">
                        Masukkan informasi utama banner yang akan digunakan.
                    </p>
                    {{-- TITLE --}}
                    <div class="form-group">
                        <label class="form-label">
                            Judul Banner <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $banner->title) }}"
                            placeholder="Contoh: New Collection"
                            required
                        >
                        @error('title')
                            <div class="input-error">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- SUBTITLE --}}
                    <div class="form-group">
                        <label class="form-label">
                            Subtitle
                        </label>
                        <input
                            type="text"
                            name="subtitle"
                            class="form-control"
                            value="{{ old('subtitle', $banner->subtitle) }}"
                            placeholder="Contoh: Koleksi terbaru IBEX Rainwear"
                        >
                        @error('subtitle')
                            <div class="input-error">{{ $message }}</div>
                        @enderror
                    </div>
                    {{-- DESCRIPTION --}}
                    <div class="form-group">
                        <label class="form-label">
                            Deskripsi
                        </label>
                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Deskripsi singkat banner..."
                        >{{ old('description', $banner->description) }}</textarea>
                        @error('description')
                            <div class="input-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- TIPE BANNER --}}
                <div class="form-card" style="margin-top:18px;">
                    <h2 class="card-title">Tipe Banner</h2>
                    <p class="card-description">
                        Pilih posisi banner pada website.
                    </p>
                    <div class="type-options">
                        {{-- HERO --}}
                        <div class="type-option">
                            <input
                                type="radio"
                                id="typeHero"
                                name="type"
                                value="hero"
                                {{ old('type', $banner->type) === 'hero' ? 'checked' : '' }}
                            >
                            <label for="typeHero" class="type-label">
                                <div class="type-icon">
                                    <i class="fi fi-rr-picture ui-icon"></i>
                                </div>
                                <span class="type-name">
                                    Hero Banner
                                </span>
                                <span class="type-size">
                                    Ukuran standar 1920 × 650 px
                                </span>
                            </label>
                        </div>
                        {{-- PROMO --}}
                        <div class="type-option">
                            <input
                                type="radio"
                                id="typePromo"
                                name="type"
                                value="promo"
                                {{ old('type', $banner->type) === 'promo' ? 'checked' : '' }}
                            >
                            <label for="typePromo" class="type-label">
                                <div class="type-icon">
                                    <i class="fi fi-rr-tags ui-icon"></i>
                                </div>
                                <span class="type-name">
                                    Promo / Home
                                </span>
                                <span class="type-size">
                                    Ukuran standar 1920 × 650 px
                                </span>
                            </label>
                        </div>
                        {{-- FULL WIDTH --}}
                        <div class="type-option">
                            <input
                                type="radio"
                                id="typeFullWidth"
                                name="type"
                                value="full_width"
                                {{ old('type', $banner->type) === 'full_width' ? 'checked' : '' }}
                            >
                            <label for="typeFullWidth" class="type-label">
                                <div class="type-icon">
                                    <i class="fi fi-rr-megaphone ui-icon"></i>
                                </div>
                                <span class="type-name">
                                    Full Width
                                </span>
                                <span class="type-size">
                                    Ukuran standar 1920 × 650 px
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="recommended-box">
                        <div class="recommended-label">
                            Ukuran yang disarankan
                        </div>
                        <div
                            class="recommended-value"
                            id="recommendedSize"
                        >
                            1920 × 650 px
                        </div>
                        <div
                            class="recommended-placement"
                            id="recommendedPlacement"
                        >
                            Halaman Produk Baru
                        </div>
                    </div>
                </div>
                {{-- GAMBAR --}}
                <div class="form-card" style="margin-top:18px;">
                    <h2 class="card-title">Gambar Banner</h2>
                    <p class="card-description">
                        Gambar baru bersifat opsional. Jika tidak memilih gambar, banner lama tetap digunakan.
                    </p>
                    <div class="upload-area">
                        <input
                            type="file"
                            name="image"
                            id="bannerImage"
                            accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                        >
                        <div class="upload-content">
                            <div class="upload-icon">
                                <i class="fi fi-rr-folder-upload ui-icon"></i>
                            </div>
                            <div class="upload-title">
                                Klik untuk mengganti gambar (opsional)
                            </div>
                            <div class="upload-info">
                                JPG, JPEG, PNG atau WEBP • Maks. 5 MB
                            </div>
                        </div>
                    </div>
                    <div
                        class="preview-wrapper show"
                        id="imagePreviewWrapper"
                    >
                        <img
                            src="{{ asset('storage/' . $banner->image) }}"
                            alt="Preview Banner"
                            class="preview-image"
                            id="imagePreview"
                        >
                    </div>
                    <div
                        id="imageDimensionFeedback"
                        style="display:none; margin-top:12px; padding:12px 14px; border-radius:8px; font-size:12px; line-height:1.6;"
                        role="status"
                        aria-live="polite"
                    ></div>
                    @error('image')
                        <div class="input-error">{{ $message }}</div>
                    @enderror
                </div>
                {{-- LINK --}}
                <div class="form-card" style="margin-top:18px;">
                    <h2 class="card-title">Link & Tombol</h2>
                    <p class="card-description">
                        Tentukan halaman yang dibuka ketika banner atau tombol diklik.
                    </p>
                    <div class="two-columns">
                        <div class="form-group">
                            <label class="form-label">
                                Link Banner
                            </label>
                            <input
                                type="text"
                                name="link"
                                class="form-control"
                                value="{{ old('link', $banner->link) }}"
                                placeholder="/new"
                            >
                            @error('link')
                                <div class="input-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                Teks Tombol
                            </label>
                            <input
                                type="text"
                                name="button_text"
                                class="form-control"
                                value="{{ old('button_text', $banner->button_text) }}"
                                placeholder="Shop Now"
                            >
                            @error('button_text')
                                <div class="input-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label class="form-label">
                            Link Tombol
                        </label>
                        <input
                            type="text"
                            name="button_link"
                            class="form-control"
                            value="{{ old('button_link', $banner->button_link) }}"
                            placeholder="/new"
                        >
                        @error('button_link')
                            <div class="input-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                {{-- PENGATURAN --}}
                <div class="form-card" style="margin-top:18px;">
                    <h2 class="card-title">Pengaturan Tampilan</h2>
                    <p class="card-description">
                        Atur urutan dan status banner.
                    </p>
                    <div class="two-columns">
                        <div class="form-group">
                            <label class="form-label">
                                Urutan Banner
                            </label>
                            <input
                                type="number"
                                name="sort_order"
                                class="form-control"
                                value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                                min="0"
                            >
                            <div style="
                                margin-top:6px;
                                color:#888;
                                font-size:11px;
                            ">
                                Angka lebih kecil akan tampil lebih dahulu.
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                Status
                            </label>
                            <div class="status-box">
                                <div class="status-info">
                                    <strong>Aktifkan Banner</strong>
                                    <span>
                                        Banner akan tampil di frontend jika aktif.
                                    </span>
                                </div>
                                <label class="switch">
                                    <input
                                        type="checkbox"
                                        name="status"
                                        value="1"
                                        {{ old('status', $banner->status) ? 'checked' : '' }}
                                    >
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- ACTION --}}
                <div class="form-actions">
                    <a
                        href="{{ route('admin.banners.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="fi fi-rr-check ui-icon"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
            {{-- ===================================================== --}}
            {{-- KOLOM KANAN / PREVIEW --}}
            {{-- ===================================================== --}}
            <div class="form-card preview-card">
                <div class="preview-header">
                    <div>
                        <h2 class="card-title">
                            Preview
                        </h2>
                        <p class="card-description" style="margin-bottom:0;">
                            Gambaran banner di frontend.
                        </p>
                    </div>
                    <span
                        class="preview-badge"
                        id="previewType"
                    >
                        Hero Banner
                    </span>
                </div>
                <div class="banner-preview" id="bannerPreview">
                    <img
                        src="{{ asset('storage/' . $banner->image) }}"
                        alt="Banner Preview"
                        id="bannerPreviewImage"
                        class="show"
                    >
                    <div
                        class="preview-placeholder"
                        id="previewPlaceholder"
                        style="display:none;"
                    >
                        <div class="preview-placeholder-icon">
                            <i class="fi fi-rr-picture ui-icon"></i>
                        </div>
                        <strong>
                            Preview Banner
                        </strong>
                        <span>
                            Upload gambar untuk melihat preview.
                        </span>
                    </div>
                </div>
                <div class="preview-info">
                    <div class="preview-info-row">
                        <span>Tipe</span>
                        <span id="previewInfoType">
                            Hero Banner
                        </span>
                    </div>
                    <div class="preview-info-row">
                        <span>Ukuran</span>
                        <span id="previewInfoSize">
                            1920 × 650 px
                        </span>
                    </div>
                    <div class="preview-info-row">
                        <span>Posisi</span>
                        <span id="previewInfoPlacement">
                            Halaman Produk Baru
                        </span>
                    </div>
                    <div class="preview-info-row">
                        <span>Urutan</span>
                        <span id="previewInfoOrder">
                            0
                        </span>
                    </div>
                </div>
                <div style="
                    margin-top:15px;
                    padding:13px;
                    border-radius:10px;
                    background:#fff8e8;
                    border:1px solid #f3dfaa;
                    color:#765b13;
                    font-size:11px;
                    line-height:1.5;
                ">
                    <strong>Tips:</strong>
Standar semua banner: 1920 × 650 px. Gambar yang lebih besar akan terpotong sesuai area; gambar yang lebih kecil tidak diregangkan dan dapat menyisakan ruang kosong.
                </div>
            </div>
        </div>
        {{-- Halaman tujuan banner --}}
        <div class="form-group">
            <label for="target_page">
                Halaman Tujuan Banner <span class="text-danger">*</span>
            </label>
            <select
                name="target_page"
                id="target_page"
                class="form-control"
                required
            >
                @if (!array_key_exists(old('target_page', $banner->target_page), $pageOptions))
                    <option value="" selected disabled>
                        Tujuan banner lama tidak tersedia di navbar. Pilih tujuan yang aktif.
                    </option>
                @endif
                @foreach ($pageOptions as $key => $label)
                    <option
                        value="{{ $key }}"
                        @selected(old('target_page', $banner->target_page) === $key)
                    >
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('target_page')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <small class="form-text text-muted">
                Banner hanya ditampilkan pada halaman tujuan yang dipilih.
            </small>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const typeData = {
        hero: { label: 'Hero Banner' },
        promo: { label: 'Promo Banner' },
        full_width: { label: 'Full Width Banner' }
    };

    const pageLabels = @json($pageOptions);

    function getPageData(pageKey) {
        const label = pageLabels[pageKey] || 'Halaman';
        const isCategory = pageKey.startsWith('category:');

        return {
            label: label,
            size: '1920 × 650 px',
            placement: isCategory ? 'Halaman Kategori: ' + label.replace(/^Kategori:\s*/, '') : 'Halaman ' + label,
            width: 1920,
            height: 650
        };
    }

    const typeInputs = document.querySelectorAll('input[name="type"]');
    const recommendedSize = document.getElementById('recommendedSize');
    const recommendedPlacement = document.getElementById('recommendedPlacement');
    const previewType = document.getElementById('previewType');
    const previewInfoType = document.getElementById('previewInfoType');
    const previewInfoSize = document.getElementById('previewInfoSize');
    const previewInfoPlacement = document.getElementById('previewInfoPlacement');
    const bannerPreview = document.getElementById('bannerPreview');
    const imageInput = document.getElementById('bannerImage');
    const imagePreview = document.getElementById('imagePreview');
    const imagePreviewWrapper = document.getElementById('imagePreviewWrapper');
    const bannerPreviewImage = document.getElementById('bannerPreviewImage');
    const previewPlaceholder = document.getElementById('previewPlaceholder');
    const sortOrderInput = document.querySelector('input[name="sort_order"]');
    const previewInfoOrder = document.getElementById('previewInfoOrder');
    const dimensionFeedback = document.getElementById('imageDimensionFeedback');
    const targetPage = document.getElementById('target_page');

    let currentImageWidth = null;
    let currentImageHeight = null;

    function showDimensionFeedback(message, background, color) {
        dimensionFeedback.style.display = 'block';
        dimensionFeedback.style.background = background;
        dimensionFeedback.style.color = color;
        dimensionFeedback.textContent = message;
    }

    function validateImageDimensions() {
        if (!currentImageWidth || !currentImageHeight) return;

        const selected = targetPage ? targetPage.value : '';
        const data = getPageData(selected);
        if (!data) return;

        const actualRatio = currentImageWidth / currentImageHeight;
        const recommendedRatio = data.width / data.height;
        const ratioDifference = Math.abs((actualRatio - recommendedRatio) / recommendedRatio);
        let message;
        let background;
        let color;

        if (ratioDifference > 0.05) {
            message = 'Perhatian: rasio gambar berbeda dari rekomendasi. Gambar berpotensi terpotong atau terlihat tidak proporsional.';
            background = '#fff1f1';
            color = '#b42318';
        } else if (currentImageWidth < data.width || currentImageHeight < data.height) {
            message = 'Rasio gambar sudah sesuai, tetapi resolusinya lebih rendah dari rekomendasi. Gambar mungkin terlihat kurang tajam.';
            background = '#fff8e8';
            color = '#946200';
        } else if (currentImageWidth !== data.width || currentImageHeight !== data.height) {
            message = 'Rasio dan resolusi gambar sudah memadai. Ukuran tidak sama persis dengan rekomendasi, tetapi masih dapat digunakan.';
            background = '#ecfdf3';
            color = '#027a48';
        } else {
            message = 'Ukuran gambar tepat sesuai rekomendasi. Gambar siap digunakan.';
            background = '#ecfdf3';
            color = '#027a48';
        }

        showDimensionFeedback(
            'Ukuran gambar: ' + currentImageWidth + ' × ' + currentImageHeight +
            ' px. Rekomendasi: ' + data.width + ' × ' + data.height + ' px. ' + message,
            background,
            color
        );
    }

    function updateBannerType() {
        const selected = document.querySelector('input[name="type"]:checked');
        const data = selected ? typeData[selected.value] : null;
        const label = data ? data.label : 'Banner';
        previewType.textContent = label;
        previewInfoType.textContent = label;
        updateTargetPage();
    }

    function updateTargetPage() {
        const data = getPageData(targetPage.value);
        if (!data) return;
        recommendedSize.textContent = '1920 × 650 px';
        recommendedPlacement.textContent = data.placement;
        previewInfoSize.textContent = '1920 × 650 px';
        previewInfoPlacement.textContent = data.placement;
        bannerPreview.style.aspectRatio = '1920 / 650';
        validateImageDimensions();
    }

    typeInputs.forEach(function (input) {
        input.addEventListener('change', updateBannerType);
    });

    targetPage.addEventListener('change', updateTargetPage);

    imageInput.addEventListener('change', function (event) {
        const file = event.target.files[0];
        currentImageWidth = null;
        currentImageHeight = null;

        if (!file) {
            dimensionFeedback.style.display = 'none';
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            showDimensionFeedback(
                'Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau WEBP.',
                '#fff1f1', '#b42318'
            );
            imageInput.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            showDimensionFeedback(
                'Ukuran file melebihi batas 5 MB. Silakan pilih gambar yang lebih kecil.',
                '#fff1f1', '#b42318'
            );
            imageInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            const source = e.target.result;
            imagePreview.src = source;
            bannerPreviewImage.src = source;
            imagePreviewWrapper.classList.add('show');
            bannerPreviewImage.classList.add('show');
            previewPlaceholder.style.display = 'none';

            const uploadedImage = new Image();
            uploadedImage.onload = function () {
                currentImageWidth = uploadedImage.naturalWidth;
                currentImageHeight = uploadedImage.naturalHeight;
                validateImageDimensions();
            };
            uploadedImage.onerror = function () {
                showDimensionFeedback(
                    'Gambar tidak dapat dibaca. Silakan pilih gambar lain.',
                    '#fff1f1', '#b42318'
                );
            };
            uploadedImage.src = source;
        };
        reader.onerror = function () {
            showDimensionFeedback(
                'Gagal membaca file gambar. Silakan coba kembali.',
                '#fff1f1', '#b42318'
            );
        };
        reader.readAsDataURL(file);
    });

    function updateOrder() {
        previewInfoOrder.textContent = sortOrderInput.value || '0';
    }

    sortOrderInput.addEventListener('input', updateOrder);

    // Inisialisasi berdasarkan data banner yang sedang diedit.
    updateBannerType();
    updateOrder();

    // Ukur gambar lama untuk preview dan informasi ukuran.
    const existingImage = new Image();
    existingImage.onload = function () {
        currentImageWidth = existingImage.naturalWidth;
        currentImageHeight = existingImage.naturalHeight;
        validateImageDimensions();
    };
    existingImage.src = @json(asset('storage/' . $banner->image));
});
</script>
@endsection
