@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<style>
    .product-form-page {
        max-width: 1180px;
        margin: 0 auto;
        padding-bottom: 40px;
    }

    .page-header {
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #111;
        margin: 0;
    }

    .page-subtitle {
        color: #888;
        font-size: 13px;
        margin-top: 5px;
        margin-bottom: 0;
    }

    .back-link {
        color: #555;
        text-decoration: none;
        font-size: 13px;
    }

    .back-link:hover {
        color: #b00000;
    }

    .form-card {
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        margin-bottom: 20px;
        overflow: hidden;
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid #eeeeee;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .section-badge {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #111;
        color: #fff;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .form-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #111;
        margin: 0;
    }

    .form-card-subtitle {
        width: 100%;
        margin: -3px 0 0 46px;
        color: #999;
        font-size: 12px;
    }

    .form-card-body {
        padding: 24px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 7px;
    }

    .required {
        color: #b00000;
    }

    .form-control,
    .form-select {
        border: 1px solid #dddddd;
        border-radius: 9px;
        min-height: 43px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #111;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .form-text {
        color: #999;
        font-size: 11px;
        margin-top: 5px;
    }

    .image-preview {
        width: 100%;
        height: 240px;
        border: 1px dashed #d7d7d7;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: #fafafa;
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .image-placeholder {
        text-align: center;
        color: #aaa;
        font-size: 13px;
    }

    .image-placeholder i {
        display: block;
        font-size: 35px;
        margin-bottom: 8px;
    }

    .promo-section {
        border: 1px solid #eeeeee;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 18px;
    }

    .promo-section:last-child {
        margin-bottom: 0;
    }

    .promo-title {
        font-size: 14px;
        font-weight: 700;
        color: #111;
        margin-bottom: 4px;
    }

    .promo-description {
        color: #999;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .form-check-input {
        cursor: pointer;
    }

    .form-check-label {
        cursor: pointer;
    }

    .manual-sold-box {
        background: #f8f8f8;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 11px;
        color: #777;
        margin-top: 10px;
    }

    .action-bar {
        background: #fff;
        border: 1px solid #eeeeee;
        border-radius: 14px;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .btn-ibex {
        background: #111;
        color: #fff;
        border: none;
        border-radius: 9px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-ibex:hover {
        background: #b00000;
        color: #fff;
    }

    .btn-cancel {
        background: #fff;
        color: #555;
        border: 1px solid #ddd;
        border-radius: 9px;
        padding: 10px 20px;
        font-size: 13px;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #f5f5f5;
        color: #111;
    }

    @media (max-width: 768px) {
        .form-card-body {
            padding: 18px;
        }

        .form-card-header {
            padding: 18px;
        }

        .action-bar {
            flex-direction: column;
            align-items: stretch;
        }
    }
</style>


<div class="product-form-page">

    {{-- HEADER --}}
    <div class="page-header">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <a
                    href="{{ route('admin.products.index') }}"
                    class="back-link"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke Produk
                </a>

                <h1 class="page-title mt-2">
                    Tambah Produk
                </h1>

                <p class="page-subtitle">
                    Tambahkan produk baru ke katalog IBEX Rainwear.
                </p>

            </div>

        </div>

    </div>


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div class="alert alert-danger border-0 rounded-3 mb-4">

            <strong>
                Ada data yang belum benar.
            </strong>

            <ul class="mb-0 mt-2 small">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.products.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf


        {{-- =====================================================
             01 PRODUCT INFORMATION
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    01
                </span>

                <h5 class="form-card-title">
                    Informasi Produk
                </h5>

                <p class="form-card-subtitle">
                    Informasi dasar produk yang akan ditampilkan di katalog.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-3">

                    {{-- CATEGORY --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Kategori <span class="required">*</span>
                        </label>

                        <select
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                        >

                            <option value="">
                                Pilih kategori
                            </option>

                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>

                            @endforeach

                        </select>

                        @error('category_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- SKU --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            SKU <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="sku"
                            value="{{ old('sku') }}"
                            class="form-control @error('sku') is-invalid @enderror"
                            placeholder="Contoh: IBX-RW-001"
                        >

                        @error('sku')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- NAME --}}
                    <div class="col-12">

                        <label class="form-label">
                            Nama Produk <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Masukkan nama produk"
                        >

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="col-12">

                        <label class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Masukkan deskripsi produk..."
                        >{{ old('description') }}</textarea>

                        @error('description')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             02 HARGA
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    02
                </span>

                <h5 class="form-card-title">
                    Harga Produk
                </h5>

                <p class="form-card-subtitle">
                    Atur harga normal, diskon umum, Premium dan Agen.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-3">

                    {{-- NORMAL --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Harga Normal <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            name="price"
                            value="{{ old('price') }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('price') is-invalid @enderror"
                            placeholder="70000"
                        >

                        @error('price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- DISCOUNT GENERAL --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Harga Diskon Umum
                        </label>

                        <input
                            type="number"
                            name="discount_price"
                            value="{{ old('discount_price') }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('discount_price') is-invalid @enderror"
                            placeholder="Opsional"
                        >

                        <div class="form-text">
                            Harga khusus untuk pelanggan umum.
                        </div>

                        @error('discount_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- PREMIUM --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Harga Premium
                        </label>

                        <input
                            type="number"
                            name="premium_price"
                            value="{{ old('premium_price') }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('premium_price') is-invalid @enderror"
                            placeholder="65000"
                        >

                        <div class="form-text">
                            Harga khusus member Premium.
                        </div>

                        @error('premium_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- PREMIUM LIMIT --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Maks. Pembelian Premium
                        </label>

                        <input
                            type="number"
                            name="premium_max_qty"
                            value="{{ old('premium_max_qty') }}"
                            min="1"
                            class="form-control @error('premium_max_qty') is-invalid @enderror"
                            placeholder="Contoh: 5"
                        >

                        <div class="form-text">
                            Kosongkan jika tidak ada batas.
                        </div>

                        @error('premium_max_qty')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- AGENT --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Harga Agen
                        </label>

                        <input
                            type="number"
                            name="agent_price"
                            value="{{ old('agent_price') }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('agent_price') is-invalid @enderror"
                            placeholder="60000"
                        >

                        <div class="form-text">
                            Harga khusus Agen.
                        </div>

                        @error('agent_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- AGENT LIMIT --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Maks. Pembelian Agen
                        </label>

                        <input
                            type="number"
                            name="agent_max_qty"
                            value="{{ old('agent_max_qty') }}"
                            min="1"
                            class="form-control @error('agent_max_qty') is-invalid @enderror"
                            placeholder="Contoh: 10"
                        >

                        <div class="form-text">
                            Kosongkan jika tidak ada batas.
                        </div>

                        @error('agent_max_qty')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             03 PROMO
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    03
                </span>

                <h5 class="form-card-title">
                    Promo
                </h5>

                <p class="form-card-subtitle">
                    Cuci Gudang dan Flash Sale khusus Premium & Agen.
                </p>

            </div>


            <div class="form-card-body">


                {{-- CUCI GUDANG --}}
                <div class="promo-section">

                    <div class="promo-title">
                        Cuci Gudang
                    </div>

                    <p class="promo-description">
                        Atur harga dan stok khusus untuk promo Cuci Gudang.
                    </p>


                    <div class="row g-3">

                        {{-- ACTIVE --}}
                        <div class="col-md-4">

                            <div class="form-check mt-2">

                                <input
                                    type="hidden"
                                    name="clearance_active"
                                    value="0"
                                >

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="clearance_active"
                                    value="1"
                                    id="clearance_active"
                                    {{ old('clearance_active') ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label"
                                    for="clearance_active"
                                >
                                    Aktifkan Cuci Gudang
                                </label>

                            </div>

                        </div>


                        {{-- PRICE --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Harga Cuci Gudang
                            </label>

                            <input
                                type="number"
                                name="clearance_price"
                                value="{{ old('clearance_price') }}"
                                min="0"
                                step="0.01"
                                class="form-control @error('clearance_price') is-invalid @enderror"
                                placeholder="45000"
                            >

                            @error('clearance_price')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- STOCK --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Stok Cuci Gudang
                            </label>

                            <input
                                type="number"
                                name="clearance_stock"
                                value="{{ old('clearance_stock') }}"
                                min="0"
                                class="form-control @error('clearance_stock') is-invalid @enderror"
                                placeholder="Contoh: 20"
                            >

                            @error('clearance_stock')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                </div>


                {{-- FLASH SALE --}}
                <div class="promo-section">

                    <div class="promo-title">
                        Flash Sale
                    </div>

                    <p class="promo-description">
                        Atur harga, periode dan stok Flash Sale.
                    </p>


                    <div class="row g-3">

                        {{-- ACTIVE --}}
                        <div class="col-md-4">

                            <div class="form-check mt-2">

                                <input
                                    type="hidden"
                                    name="flash_sale_active"
                                    value="0"
                                >

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="flash_sale_active"
                                    value="1"
                                    id="flash_sale_active"
                                    {{ old('flash_sale_active') ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label"
                                    for="flash_sale_active"
                                >
                                    Aktifkan Flash Sale
                                </label>

                            </div>

                        </div>


                        {{-- PRICE --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Harga Flash Sale
                            </label>

                            <input
                                type="number"
                                name="flash_sale_price"
                                value="{{ old('flash_sale_price') }}"
                                min="0"
                                step="0.01"
                                class="form-control @error('flash_sale_price') is-invalid @enderror"
                                placeholder="40000"
                            >

                            @error('flash_sale_price')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- STOCK --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Stok Flash Sale
                            </label>

                            <input
                                type="number"
                                name="flash_sale_stock"
                                value="{{ old('flash_sale_stock') }}"
                                min="0"
                                class="form-control @error('flash_sale_stock') is-invalid @enderror"
                                placeholder="Contoh: 10"
                            >

                            @error('flash_sale_stock')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- START --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Mulai Flash Sale
                            </label>

                            <input
                                type="datetime-local"
                                name="flash_sale_start"
                                value="{{ old('flash_sale_start') }}"
                                class="form-control @error('flash_sale_start') is-invalid @enderror"
                            >

                            @error('flash_sale_start')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- END --}}
                        <div class="col-md-6">

                            <label class="form-label">
                                Selesai Flash Sale
                            </label>

                            <input
                                type="datetime-local"
                                name="flash_sale_end"
                                value="{{ old('flash_sale_end') }}"
                                class="form-control @error('flash_sale_end') is-invalid @enderror"
                            >

                            @error('flash_sale_end')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             04 STOCK & VARIANT
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    04
                </span>

                <h5 class="form-card-title">
                    Stok & Penjualan
                </h5>

                <p class="form-card-subtitle">
                    Atur stok tersedia dan jumlah produk yang sudah terjual.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-3">

                    {{-- STOCK --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Stok <span class="required">*</span>
                        </label>

                        <input
                            type="number"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            placeholder="100"
                        >

                        @error('stock')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- SOLD --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Jumlah Terjual
                        </label>

                        <input
                            type="number"
                            name="sold_count"
                            value="{{ old('sold_count', 0) }}"
                            min="0"
                            class="form-control @error('sold_count') is-invalid @enderror"
                            placeholder="Contoh: 37"
                        >

                        <div class="manual-sold-box">
                            <i class="bi bi-info-circle me-1"></i>
                            Jumlah terjual diisi secara manual oleh admin.
                        </div>

                        @error('sold_count')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- SIZE --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Size
                        </label>

                        <input
                            type="text"
                            name="size"
                            value="{{ old('size') }}"
                            class="form-control @error('size') is-invalid @enderror"
                            placeholder="Contoh: M, L, XL"
                        >

                        @error('size')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- COLOR --}}
                    <div class="col-md-6">

                        <label class="form-label">
                            Warna
                        </label>

                        <input
                            type="text"
                            name="color"
                            value="{{ old('color') }}"
                            class="form-control @error('color') is-invalid @enderror"
                            placeholder="Contoh: Hitam"
                        >

                        @error('color')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             05 IMAGE
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    05
                </span>

                <h5 class="form-card-title">
                    Foto Produk
                </h5>

                <p class="form-card-subtitle">
                    Upload foto utama produk.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-4 align-items-center">

                    <div class="col-md-7">

                        <label class="form-label">
                            Foto Produk
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="imageInput"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="form-control @error('image') is-invalid @enderror"
                        >

                        <div class="form-text">
                            JPG, JPEG, PNG atau WEBP. Maksimal 2MB.
                        </div>

                        @error('image')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-5">

                        <div
                            class="image-preview"
                            id="imagePreview"
                        >

                            <div class="image-placeholder">

                                <i class="bi bi-image"></i>

                                Preview foto produk

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             06 SETTINGS
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    06
                </span>

                <h5 class="form-card-title">
                    Pengaturan Produk
                </h5>

                <p class="form-card-subtitle">
                    Atur status dan penempatan produk.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-4">

                    {{-- FEATURED --}}
                    <div class="col-md-6">

                        <div class="form-check">

                            <input
                                type="hidden"
                                name="featured"
                                value="0"
                            >

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="featured"
                                value="1"
                                id="featured"
                                {{ old('featured') ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="featured"
                            >
                                Produk Unggulan
                            </label>

                        </div>

                        <div class="form-text">
                            Produk dapat ditampilkan sebagai produk unggulan.
                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6">

                        <div class="form-check">

                            <input
                                type="hidden"
                                name="status"
                                value="0"
                            >

                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="status"
                                value="1"
                                id="status"
                                {{ old('status', true) ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="status"
                            >
                                Produk Aktif
                            </label>

                        </div>

                        <div class="form-text">
                            Produk aktif dapat ditampilkan di katalog.
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             ACTION
        ====================================================== --}}

        <div class="action-bar">

            <a
                href="{{ route('admin.products.index') }}"
                class="btn-cancel"
            >
                Batal
            </a>


            <button
                type="submit"
                class="btn btn-ibex"
            >

                <i class="bi bi-check-lg me-1"></i>

                Simpan Produk

            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const input =
            document.getElementById('imageInput');

        const preview =
            document.getElementById('imagePreview');


        if (!input || !preview) {
            return;
        }


        input.addEventListener(
            'change',
            function (event) {

                const file =
                    event.target.files[0];

                if (!file) {

                    preview.innerHTML = `
                        <div class="image-placeholder">
                            <i class="bi bi-image"></i>
                            Preview foto produk
                        </div>
                    `;

                    return;
                }


                const reader =
                    new FileReader();


                reader.onload =
                    function (e) {

                        preview.innerHTML = `
                            <img
                                src="${e.target.result}"
                                alt="Preview Produk"
                            >
                        `;

                    };


                reader.readAsDataURL(file);

            }
        );

    }
);

</script>

@endsection