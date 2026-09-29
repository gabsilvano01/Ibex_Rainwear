@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')

<style>

    /* =========================================================
       PRODUCT FORM
    ========================================================= */

    .product-form-page {
        color: #111;
        max-width: 1200px;
        margin: 0 auto;
    }


    /* =========================================================
       CARD
    ========================================================= */

    .form-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 20px;
    }


    .form-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eee;
    }


    .form-card-title {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }


    .form-card-subtitle {
        color: #999;
        font-size: 12px;
        margin: 4px 0 0;
    }


    .form-card-body {
        padding: 22px;
    }


    /* =========================================================
       FORM
    ========================================================= */

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #333;
        margin-bottom: 7px;
    }


    .form-control,
    .form-select {
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 13px;
        padding: 10px 12px;
        box-shadow: none !important;
    }


    .form-control:focus,
    .form-select:focus {
        border-color: #b00000;
    }


    textarea.form-control {
        min-height: 110px;
        resize: vertical;
    }


    .form-text {
        color: #999;
        font-size: 11px;
        margin-top: 5px;
    }


    .required {
        color: #b00000;
    }


    /* =========================================================
       CHECKBOX
    ========================================================= */

    .form-check-input {
        cursor: pointer;
    }


    .form-check-input:checked {
        background-color: #b00000;
        border-color: #b00000;
    }


    .form-check-label {
        cursor: pointer;
    }


    /* =========================================================
       PROMO
    ========================================================= */

    .promo-section {
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 16px;
        background: #fff;
    }


    .promo-section:last-child {
        margin-bottom: 0;
    }


    .promo-title {
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 5px;
    }


    .promo-description {
        color: #999;
        font-size: 11px;
        margin: 0 0 15px;
    }


    /* =========================================================
       SECTION BADGE
    ========================================================= */

    .section-badge {
        display: inline-block;
        background: #f5f5f5;
        color: #777;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 600;
        margin-bottom: 7px;
    }


    /* =========================================================
       TOP ACTION
    ========================================================= */

    .top-actions {
        margin-bottom: 20px;
    }


    /* =========================================================
       BUTTON
    ========================================================= */

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }


    .btn-ibex:hover {
        background: #8f0000;
        color: #fff;
    }


    .btn-light-ibex {
        background: #fff;
        color: #333;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }


    .btn-light-ibex:hover {
        background: #f7f7f7;
        color: #333;
    }


    /* =========================================================
       IMAGE
    ========================================================= */

    .current-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #eee;
        display: block;
        margin-bottom: 10px;
    }


    /* =========================================================
       PRICE HELPER
    ========================================================= */

    .price-helper {
        background: #fafafa;
        border: 1px solid #eee;
        border-radius: 8px;
        padding: 10px 12px;
        margin-top: 15px;
        font-size: 11px;
        color: #777;
    }


    .price-helper strong {
        color: #333;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 768px) {

        .product-form-page {
            max-width: 100%;
        }

        .form-card-body {
            padding: 16px;
        }

        .form-card-header {
            padding: 16px;
        }

        .top-actions {
            align-items: flex-start !important;
            gap: 10px;
        }

    }

</style>


<div class="product-form-page">


    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="d-flex justify-content-between align-items-center top-actions">

        <div>

            <h4 class="mb-1 fw-bold">
                Edit Produk
            </h4>

            <p class="text-muted mb-0" style="font-size:13px;">
                Perbarui informasi, harga, stok dan promo produk
            </p>

        </div>


        <a
            href="{{ route('admin.products.index') }}"
            class="btn btn-light-ibex"
        >

            <i class="bi bi-arrow-left me-1"></i>

            Kembali

        </a>

    </div>



    {{-- =========================================================
         VALIDATION ERROR
    ========================================================== --}}

    @if($errors->any())

        <div class="alert alert-danger mb-4">

            <strong>
                Periksa kembali data berikut:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li style="font-size:13px;">
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif



    {{-- =========================================================
         FORM
    ========================================================== --}}

    <form
        action="{{ route('admin.products.update', $product->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @method('PUT')



        {{-- =====================================================
             01 INFORMASI PRODUK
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
                    Informasi dasar produk.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-3">


                    {{-- CATEGORY --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Kategori

                            <span class="required">*</span>

                        </label>


                        <select
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >

                            <option value="">
                                Pilih kategori
                            </option>


                            @foreach($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}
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



                    {{-- NAME --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Nama Produk

                            <span class="required">*</span>

                        </label>


                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            class="form-control @error('name') is-invalid @enderror"
                            required
                        >


                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- SKU --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            SKU
                        </label>


                        <input
                            type="text"
                            name="sku"
                            value="{{ old('sku', $product->sku) }}"
                            class="form-control @error('sku') is-invalid @enderror"
                        >


                        @error('sku')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- SLUG --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Slug
                        </label>


                        <input
                            type="text"
                            name="slug"
                            value="{{ old('slug', $product->slug) }}"
                            class="form-control @error('slug') is-invalid @enderror"
                        >


                        @error('slug')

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
                        >{{ old('description', $product->description) }}</textarea>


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
             02 HARGA PRODUK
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


                    {{-- HARGA NORMAL --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Harga Normal

                            <span class="required">*</span>

                        </label>


                        <input
                            type="number"
                            name="price"
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('price') is-invalid @enderror"
                            required
                        >


                        <div class="form-text">
                            Harga dasar produk.
                        </div>


                        @error('price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- DISKON UMUM --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Harga Diskon Umum
                        </label>


                        <input
                            type="number"
                            name="discount_price"
                            value="{{ old('discount_price', $product->discount_price) }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('discount_price') is-invalid @enderror"
                        >


                        <div class="form-text">
                            Harga promo untuk customer umum.
                        </div>


                        @error('discount_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- HARGA PREMIUM --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Harga Premium
                        </label>


                        <input
                            type="number"
                            name="premium_price"
                            value="{{ old('premium_price', $product->premium_price) }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('premium_price') is-invalid @enderror"
                        >


                        <div class="form-text">
                            Harga khusus customer Premium.
                        </div>


                        @error('premium_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- PREMIUM LIMIT --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Maks. Pembelian Premium
                        </label>


                        <input
                            type="number"
                            name="premium_max_qty"
                            value="{{ old('premium_max_qty', $product->premium_max_qty) }}"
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



                    {{-- HARGA AGEN --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Harga Agen
                        </label>


                        <input
                            type="number"
                            name="agent_price"
                            value="{{ old('agent_price', $product->agent_price) }}"
                            min="0"
                            step="0.01"
                            class="form-control @error('agent_price') is-invalid @enderror"
                        >


                        <div class="form-text">
                            Harga khusus customer Agen.
                        </div>


                        @error('agent_price')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- AGENT LIMIT --}}

                    <div class="col-md-6">

                        <label class="form-label">
                            Maks. Pembelian Agen
                        </label>


                        <input
                            type="number"
                            name="agent_max_qty"
                            value="{{ old('agent_max_qty', $product->agent_max_qty) }}"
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


                {{-- PRICE INFORMATION --}}

                <div class="price-helper">

                    <strong>
                        Catatan harga:
                    </strong>

                    Harga Normal adalah harga dasar.
                    Harga Diskon Umum digunakan untuk customer umum.
                    Harga Premium hanya untuk customer Premium.
                    Harga Agen hanya untuk customer Agen.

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
                    Promo & Batas Pembelian
                </h5>

                <p class="form-card-subtitle">
                    Atur Cuci Gudang dan Flash Sale.
                </p>

            </div>


            <div class="form-card-body">


                {{-- =================================================
                     CUCI GUDANG
                ================================================== --}}

                <div class="promo-section">

                    <div class="promo-title">
                        Cuci Gudang
                    </div>

                    <p class="promo-description">
                        Promo khusus Premium & Agen dengan harga dan stok promo tersendiri.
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
                                    {{ old('clearance_active', $product->clearance_active) ? 'checked' : '' }}
                                >


                                <label
                                    class="form-check-label"
                                    for="clearance_active"
                                    style="font-size:13px;"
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
                                value="{{ old('clearance_price', $product->clearance_price) }}"
                                min="0"
                                step="0.01"
                                class="form-control @error('clearance_price') is-invalid @enderror"
                            >


                            <div class="form-text">
                                Harga khusus saat promo aktif.
                            </div>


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
                                value="{{ old('clearance_stock', $product->clearance_stock) }}"
                                min="0"
                                class="form-control @error('clearance_stock') is-invalid @enderror"
                            >


                            <div class="form-text">
                                Stok khusus untuk promo Cuci Gudang.
                            </div>


                            @error('clearance_stock')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                    </div>

                </div>



                {{-- =================================================
                     FLASH SALE
                ================================================== --}}

                <div class="promo-section">

                    <div class="promo-title">
                        Flash Sale
                    </div>

                    <p class="promo-description">
                        Promo berbatas waktu dengan harga dan stok khusus.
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
                                    {{ old('flash_sale_active', $product->flash_sale_active) ? 'checked' : '' }}
                                >


                                <label
                                    class="form-check-label"
                                    for="flash_sale_active"
                                    style="font-size:13px;"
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
                                value="{{ old('flash_sale_price', $product->flash_sale_price) }}"
                                min="0"
                                step="0.01"
                                class="form-control @error('flash_sale_price') is-invalid @enderror"
                            >


                            <div class="form-text">
                                Harga khusus selama Flash Sale.
                            </div>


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
                                value="{{ old('flash_sale_stock', $product->flash_sale_stock) }}"
                                min="0"
                                class="form-control @error('flash_sale_stock') is-invalid @enderror"
                            >


                            <div class="form-text">
                                Stok khusus selama Flash Sale.
                            </div>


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
                                value="{{ old('flash_sale_start', optional($product->flash_sale_start)->format('Y-m-d\TH:i')) }}"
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
                                Berakhir Flash Sale
                            </label>


                            <input
                                type="datetime-local"
                                name="flash_sale_end"
                                value="{{ old('flash_sale_end', optional($product->flash_sale_end)->format('Y-m-d\TH:i')) }}"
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
             04 STOK, VARIAN & GAMBAR
        ====================================================== --}}

        <div class="form-card">

            <div class="form-card-header">

                <span class="section-badge">
                    04
                </span>

                <h5 class="form-card-title">
                    Stok, Varian & Gambar
                </h5>

                <p class="form-card-subtitle">
                    Atur stok, jumlah terjual, ukuran, warna dan gambar produk.
                </p>

            </div>


            <div class="form-card-body">

                <div class="row g-3">


                    {{-- STOCK --}}

                    <div class="col-md-4">

                        <label class="form-label">

                            Stok

                            <span class="required">*</span>

                        </label>


                        <input
                            type="number"
                            name="stock"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            class="form-control @error('stock') is-invalid @enderror"
                            required
                        >


                        <div class="form-text">
                            Stok utama produk.
                        </div>


                        @error('stock')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- SOLD COUNT --}}

                    <div class="col-md-4">

                        <label class="form-label">
                            Jumlah Terjual
                        </label>


                        <input
                            type="number"
                            name="sold_count"
                            value="{{ old('sold_count', $product->sold_count ?? 0) }}"
                            min="0"
                            class="form-control @error('sold_count') is-invalid @enderror"
                        >


                        <div class="form-text">
                            Bisa diisi manual oleh admin.
                        </div>


                        @error('sold_count')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- SIZE --}}

                    <div class="col-md-4">

                        <label class="form-label">
                            Ukuran
                        </label>


                        <input
                            type="text"
                            name="size"
                            value="{{ old('size', $product->size) }}"
                            class="form-control @error('size') is-invalid @enderror"
                            placeholder="Contoh: M, L, XL / All Size"
                        >


                        @error('size')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- COLOR --}}

                    <div class="col-md-4">

                        <label class="form-label">
                            Warna
                        </label>


                        <input
                            type="text"
                            name="color"
                            value="{{ old('color', $product->color) }}"
                            class="form-control @error('color') is-invalid @enderror"
                            placeholder="Contoh: Hitam"
                        >


                        @error('color')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- CURRENT IMAGE --}}

                    <div class="col-md-4">

                        <label class="form-label">
                            Gambar Saat Ini
                        </label>


                        @if($product->image)

                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                alt="{{ $product->name }}"
                                class="current-image"
                            >

                        @else

                            <div
                                class="current-image d-flex align-items-center justify-content-center bg-light"
                            >

                                <i class="bi bi-image text-muted fs-3"></i>

                            </div>

                        @endif

                    </div>



                    {{-- NEW IMAGE --}}

                    <div class="col-md-8">

                        <label class="form-label">
                            Ganti Gambar
                        </label>


                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="form-control @error('image') is-invalid @enderror"
                        >


                        <div class="form-text">
                            Kosongkan jika ingin mempertahankan gambar lama.
                        </div>


                        @error('image')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>



                    {{-- FEATURED --}}

                    <div class="col-md-6">

                        <div class="form-check mt-3">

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
                                {{ old('featured', $product->featured) ? 'checked' : '' }}
                            >


                            <label
                                class="form-check-label"
                                for="featured"
                                style="font-size:13px;"
                            >

                                Featured

                            </label>


                            <div class="form-text ms-4">
                                Tampilkan produk di bagian rekomendasi.
                            </div>

                        </div>

                    </div>



                    {{-- STATUS --}}

                    <div class="col-md-6">

                        <div class="form-check mt-3">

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
                                {{ old('status', $product->status) ? 'checked' : '' }}
                            >


                            <label
                                class="form-check-label"
                                for="status"
                                style="font-size:13px;"
                            >

                                Aktif

                            </label>


                            <div class="form-text ms-4">
                                Produk akan ditampilkan di website.
                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </div>



        {{-- =====================================================
             ACTION
        ====================================================== --}}

        <div class="d-flex justify-content-end gap-2 mb-4">

            <a
                href="{{ route('admin.products.index') }}"
                class="btn btn-light-ibex"
            >

                <i class="bi bi-x-lg me-1"></i>

                Batal

            </a>


            <button
                type="submit"
                class="btn btn-ibex"
            >

                <i class="bi bi-check-lg me-1"></i>

                Simpan Perubahan

            </button>

        </div>


    </form>

</div>

@endsection