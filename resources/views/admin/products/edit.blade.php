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

    .variant-section { margin-top: 18px; }

    .variant-toolbar { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:13px; }

    .variant-card { border:1px solid #e2e4e8; border-radius:12px; overflow:hidden; margin-bottom:13px; }

    .variant-card-head { display:flex; align-items:center; justify-content:space-between; gap:10px; padding:11px 14px; background:#fff5f5; border-bottom:1px solid #f1dddd; }

    .variant-card-title { display:flex; align-items:center; gap:9px; color:#990000; font-size:13px; font-weight:800; }

    .variant-card-body { padding:15px; }

    .variant-content { display:grid; grid-template-columns:minmax(0,1.35fr) minmax(230px,.9fr); gap:18px; }

    .variant-photo-area { border-left:1px solid #e6e8eb; padding-left:18px; }

    .variant-photo-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px; }

    .variant-photo-slot { position:relative; height:88px; min-width:0; border:1px dashed #cbd0d6; border-radius:9px; background:#fafafa; overflow:hidden; display:flex; align-items:center; justify-content:center; }

    .variant-photo-slot img { width:100%; height:100%; object-fit:cover; }

    .variant-photo-slot .photo-empty { display:flex; width:100%; height:100%; align-items:center; justify-content:center; flex-direction:column; gap:4px; color:#777; font-size:10px; cursor:pointer; }

    .variant-photo-slot input[type=file] { position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer; }

    .variant-photo-slot .delete-existing { position:absolute; right:4px; top:4px; z-index:3; background:rgba(255,255,255,.94); border:1px solid #d33; color:#b00000; border-radius:6px; padding:3px 5px; font-size:10px; }

    .variant-photo-slot.is-deleted img { opacity:.2; }

    .variant-photo-slot.is-deleted::after { content:'Akan dihapus'; position:absolute; inset:0; display:grid; place-items:center; color:#b00000; font-size:10px; font-weight:700; pointer-events:none; }

    .variant-photo-slot.has-preview .photo-empty { display:none; }

    .variant-photo-slot.has-preview input[type=file] { display:none; }

    .btn-add-variant { border:1px solid #b00000; color:#b00000; background:#fff; border-radius:8px; padding:8px 12px; font-size:12px; font-weight:700; }

    .btn-add-variant:hover { background:#fff4f4; }

    .btn-remove-variant { border:1px solid #efb8b8; color:#b00000; background:#fff; border-radius:7px; padding:5px 9px; font-size:11px; }

    .main-image-preview { width:130px; height:130px; border:1px solid #e5e7eb; border-radius:10px; object-fit:cover; background:#f7f7f7; }

    @media(max-width:900px) { .variant-content { grid-template-columns:1fr; } .variant-photo-area { border-left:0; border-top:1px solid #e6e8eb; padding:14px 0 0; } }

    @media(max-width:575px) { .variant-card-body { padding:11px; } .variant-photo-slot { height:75px; } }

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

                            type="text" data-rupiah="true" inputmode="numeric"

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

                            type="text" data-rupiah="true" inputmode="numeric"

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

                            type="text" data-rupiah="true" inputmode="numeric"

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

                    {{-- PREMIUM MINIMUM --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Min. Pembelian Premium (pcs)

                        </label>

                        <input

                            type="number"

                            name="premium_min_qty"

                            value="{{ old('premium_min_qty', $product->premium_min_qty) }}"

                            min="1"

                            class="form-control @error('premium_min_qty') is-invalid @enderror"

                            placeholder="Contoh: 5"

                        >

                        <div class="form-text">

                            Minimal pcs yang harus dibeli Premium. Kosongkan jika tidak ada minimum.

                        </div>

                        @error('premium_min_qty')

                            <div class="invalid-feedback">{{ $message }}</div>

                        @enderror

                    </div>

                    {{-- PREMIUM LIMIT --}}

                    <div class="col-md-6">

                        <label class="form-label">

                            Maks. Pembelian Premium (pcs)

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

                            Kosongkan jika tidak ada batas maksimum.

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

                            type="text" data-rupiah="true" inputmode="numeric"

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

                                type="text" data-rupiah="true" inputmode="numeric"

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

                                type="text" data-rupiah="true" inputmode="numeric"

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

        {{-- 04 STOK, VARIAN & GAMBAR --}}

        <div class="form-card" id="varian-produk">

            <div class="form-card-header">

                <span class="section-badge">04</span>

                <h5 class="form-card-title">Stok, Varian & Gambar</h5>

                <p class="form-card-subtitle">Kelola stok dan foto untuk setiap warna produk.</p>

            </div>

            <div class="form-card-body">

                <div class="row g-3 mb-4">

                    <div class="col-md-4">

                        <label class="form-label">Jumlah Terjual</label>

                        <input type="number" name="sold_count" min="0" value="{{ old('sold_count', $product->sold_count ?? 0) }}" class="form-control @error('sold_count') is-invalid @enderror">

                        <div class="form-text">Bisa diisi manual oleh admin.</div>

                        @error('sold_count')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">Ukuran</label>

                        <input type="text" name="size" value="{{ old('size', $product->size) }}" class="form-control @error('size') is-invalid @enderror" placeholder="Contoh: M, L, XL / All Size">

                        @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    </div>

                    <div class="col-md-4">

                        <label class="form-label">Total Stok Reguler</label>

                        <input type="text" id="regularStockTotal" class="form-control" value="{{ (int) $product->stock }}" readonly>

                        <div class="form-text">Dihitung otomatis dari seluruh varian.</div>

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label">Foto Produk Utama (opsional)</label>

                    <div class="d-flex align-items-center gap-3 flex-wrap">

                        @if($product->image)

                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="main-image-preview" id="mainImagePreview">

                        @else

                            <div class="main-image-preview d-flex align-items-center justify-content-center" id="mainImagePlaceholder"><i class="bi bi-image fs-2 text-muted"></i></div>

                            <img src="" alt="Preview foto utama" class="main-image-preview d-none" id="mainImagePreview">

                        @endif

                        <div class="flex-grow-1">

                            <input type="file" name="image" id="mainProductImage" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">

                            <div class="form-text">Kosongkan jika ingin mempertahankan foto utama. Maksimal 5MB.</div>

                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror

                        </div>

                    </div>

                </div>

                <hr>

                <div class="variant-section">

                    <div class="variant-toolbar">

                        <div>

                            <h6 class="fw-bold mb-1">Varian Produk (Warna & Foto)</h6>

                            <p class="form-text mb-0">Setiap warna memiliki SKU, stok, dan maksimal 3 foto sendiri.</p>

                        </div>

                        <button type="button" class="btn-add-variant" id="addEditVariant"><i class="bi bi-plus-lg me-1"></i> Tambah Varian</button>

                    </div>

                    @php

    // Ambil varian yang tersimpan di tabel product_variants.

    $productVariants = collect($product->variants ?? []);

    // Jika form dikembalikan karena validasi gagal, prioritaskan input lama.

    $variantRows = old('variants');

    if (!is_array($variantRows) || count($variantRows) === 0) {

        if ($productVariants->isNotEmpty()) {

            $variantRows = $productVariants->map(function ($variant) {

                return [

                    'id' => $variant->id,

                    'name' => $variant->name,

                    'sku' => $variant->sku,

                    'stock' => $variant->stock,

                    'clearance_stock' => $variant->clearance_stock,

                    'flash_sale_stock' => $variant->flash_sale_stock,

                    '_model' => $variant,

                ];

            })->all();

        } else {

            // Kompatibilitas produk lama yang masih menyimpan warna

            // di kolom products.color, belum memiliki baris varian.

            $legacyColors = collect(preg_split('/[,;]+/', (string) ($product->color ?? '')))

                ->map(fn ($color) => trim($color))

                ->filter()

                ->values();

            if ($legacyColors->isEmpty()) {

                $legacyColors = collect(['']);

            }

            $variantRows = $legacyColors->map(function ($color, $index) use ($product, $legacyColors) {

                return [

                    'id' => null,

                    'name' => $color,

                    'sku' => $legacyColors->count() === 1 ? ($product->sku ?? '') : '',

                    // Stok produk lama belum dipecah per warna. Jangan

                    // menggandakan total stok untuk setiap warna.

                    'stock' => $index === 0 ? (int) ($product->stock ?? 0) : 0,

                    'clearance_stock' => $index === 0 ? (int) ($product->clearance_stock ?? 0) : 0,

                    'flash_sale_stock' => $index === 0 ? (int) ($product->flash_sale_stock ?? 0) : 0,

                    '_model' => null,

                ];

            })->all();

        }

    } else {

        foreach ($variantRows as $rowKey => $row) {

            $variantRows[$rowKey]['_model'] = $productVariants

                ->firstWhere('id', $row['id'] ?? null);

        }

    }

    if (empty($variantRows)) {

        $variantRows = [[

            'id' => null,

            'name' => '',

            'sku' => '',

            'stock' => 0,

            'clearance_stock' => 0,

            'flash_sale_stock' => 0,

            '_model' => null,

        ]];

    }

@endphp

                    <div id="editVariantContainer">

                        @foreach($variantRows as $index => $variantData)

                            @php

                                $variantId = $variantData['id'] ?? null;

                                $variantModel = $variantId

                                    ? $productVariants->firstWhere('id', (int) $variantId)

                                    : null;

                                $existingImages = $variantModel

                                    ? $variantModel->images()->orderBy('sort_order')->orderBy('id')->take(3)->get()

                                    : collect();

                            @endphp

                            <div class="variant-card" data-index="{{ $index }}">

                                <div class="variant-card-head">

                                    <div class="variant-card-title"><i class="bi bi-grip-vertical"></i><span class="variant-title">Varian {{ $index + 1 }}</span></div>

                                    <button type="button" class="btn-remove-variant remove-edit-variant"><i class="bi bi-trash3 me-1"></i> Hapus</button>

                                </div>

                                <div class="variant-card-body">

                                    <input type="hidden" name="variants[{{ $index }}][id]" value="{{ $variantData['id'] ?? '' }}">

                                    <div class="variant-content">

                                        <div>

                                            <div class="row g-3">

                                                <div class="col-md-6">

                                                    <label class="form-label">Nama Warna <span class="required">*</span></label>

                                                    <input type="text" name="variants[{{ $index }}][name]" value="{{ $variantData['name'] ?? '' }}" class="form-control" required placeholder="Contoh: Hitam">

                                                </div>

                                                <div class="col-md-6">

                                                    <label class="form-label">SKU Warna</label>

                                                    <input type="text" name="variants[{{ $index }}][sku]" value="{{ $variantData['sku'] ?? '' }}" class="form-control" placeholder="SKU khusus warna">

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="form-label">Stok Reguler <span class="required">*</span></label>

                                                    <input type="number" min="0" name="variants[{{ $index }}][stock]" value="{{ $variantData['stock'] ?? 0 }}" class="form-control variant-stock" required>

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="form-label">Stok Cuci Gudang</label>

                                                    <input type="number" min="0" name="variants[{{ $index }}][clearance_stock]" value="{{ $variantData['clearance_stock'] ?? 0 }}" class="form-control variant-clearance-stock">

                                                </div>

                                                <div class="col-md-4">

                                                    <label class="form-label">Stok Flash Sale</label>

                                                    <input type="number" min="0" name="variants[{{ $index }}][flash_sale_stock]" value="{{ $variantData['flash_sale_stock'] ?? 0 }}" class="form-control variant-flash-stock">

                                                </div>

                                            </div>

                                        </div>

                                        <div class="variant-photo-area">

                                            <label class="form-label">Foto Varian (Maksimal 3)</label>

                                            <div class="variant-photo-grid">

                                                @foreach($existingImages as $imageIndex => $variantImage)

                                                    <div class="variant-photo-slot existing-photo-slot">

                                                        <img src="{{ asset('storage/'.$variantImage->image) }}" alt="Foto {{ $variantData['name'] ?? 'varian' }}">

                                                        <label class="delete-existing">

                                                            <input type="checkbox" name="variants[{{ $index }}][delete_images][]" value="{{ $variantImage->id }}" class="delete-variant-image"> Hapus

                                                        </label>

                                                    </div>

                                                @endforeach

                                                @for($slot = $existingImages->count(); $slot < 3; $slot++)

                                                    <div class="variant-photo-slot">

                                                        <label class="photo-empty"><i class="bi bi-image fs-5"></i><span>+ Pilih Foto</span></label>

                                                        <input type="file" name="variants[{{ $index }}][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="edit-variant-image">

                                                    </div>

                                                @endfor

                                            </div>

                                            <div class="form-text">Foto lama tetap digunakan jika tidak dicentang hapus. Maksimal 2MB per foto.</div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    @error('variants')<div class="text-danger small mt-2">{{ $message }}</div>@enderror

                    <div class="form-text">Stok produk, stok cuci gudang, dan stok flash sale akan dihitung dari total seluruh varian.</div>

                </div>

                <div class="row g-3 mt-3">

                    <div class="col-md-6">

                        <div class="form-check mt-2">

                            <input type="hidden" name="featured" value="0">

                            <input class="form-check-input" type="checkbox" name="featured" value="1" id="featured" {{ old('featured', $product->featured) ? 'checked' : '' }}>

                            <label class="form-check-label" for="featured" style="font-size:13px;">Featured</label>

                            <div class="form-text ms-4">Tampilkan produk di bagian rekomendasi.</div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-check mt-2">

                            <input type="hidden" name="is_bestseller" value="0">

                            <input class="form-check-input" type="checkbox" name="is_bestseller" value="1" id="is_bestseller" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_bestseller" style="font-size:13px;">Bestseller</label>

                            <div class="form-text ms-4">Tampilkan produk pada halaman Bestseller.</div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-check mt-2">

                            <input type="hidden" name="is_new" value="0">

                            <input class="form-check-input" type="checkbox" name="is_new" value="1" id="is_new" {{ old('is_new', $product->is_new) ? 'checked' : '' }}>

                            <label class="form-check-label" for="is_new" style="font-size:13px;">New Arrival</label>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-check mt-2">

                            <input type="hidden" name="status" value="0">

                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" {{ old('status', $product->status) ? 'checked' : '' }}>

                            <label class="form-check-label" for="status" style="font-size:13px;">Aktif</label>

                            <div class="form-text ms-4">Produk akan ditampilkan di website.</div>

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

<script data-rupiah-format-script>
document.addEventListener('DOMContentLoaded', function () {
    const fields = document.querySelectorAll('[data-rupiah="true"]');
    const form = document.querySelector('.product-form-page form');

    function parseHarga(value) {
        let raw = String(value ?? '').trim();

        raw = raw.replace(/^Rp\s*/i, '').replace(/\s/g, '');

        if (!raw) return '';

        // Format Indonesia: 30.000 atau 1.500.000
        // Harus diperiksa sebelum format angka biasa.
        if (/^\d{1,3}(\.\d{3})+(,\d+)?$/.test(raw)) {
            return raw.replace(/\./g, '').replace(',', '.');
        }

        // Format angka database: 30000 atau 30000.00
        if (/^\d+(\.\d+)?$/.test(raw)) {
            return raw;
        }

        return raw.replace(/[^\d,]/g, '').replace(',', '.');
    }

    function formatHarga(value) {
        const raw = parseHarga(value);

        if (!raw || !Number.isFinite(Number(raw))) {
            return '';
        }

        return 'Rp' + Math.round(Number(raw)).toLocaleString('id-ID');
    }

    fields.forEach(function (field) {
        field.value = formatHarga(field.value);

        field.addEventListener('focus', function () {
            field.value = parseHarga(field.value);
        });

        field.addEventListener('blur', function () {
            field.value = formatHarga(field.value);
        });
    });

    if (form) {
        form.addEventListener('submit', function () {
            fields.forEach(function (field) {
                field.value = parseHarga(field.value);
            });
        });
    }
});
</script>

<template id="editVariantTemplate">

    <div class="variant-card" data-index="__INDEX__">

        <div class="variant-card-head">

            <div class="variant-card-title"><i class="bi bi-grip-vertical"></i><span class="variant-title">Varian</span></div>

            <button type="button" class="btn-remove-variant remove-edit-variant"><i class="bi bi-trash3 me-1"></i> Hapus</button>

        </div>

        <div class="variant-card-body">

            <input type="hidden" name="variants[__INDEX__][id]" value="">

            <div class="variant-content">

                <div>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">Nama Warna <span class="required">*</span></label>

                            <input type="text" name="variants[__INDEX__][name]" class="form-control" required placeholder="Contoh: Hitam">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">SKU Warna</label>

                            <input type="text" name="variants[__INDEX__][sku]" class="form-control" placeholder="SKU khusus warna">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">Stok Reguler <span class="required">*</span></label>

                            <input type="number" min="0" name="variants[__INDEX__][stock]" value="0" class="form-control variant-stock" required>

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">Stok Cuci Gudang</label>

                            <input type="number" min="0" name="variants[__INDEX__][clearance_stock]" value="0" class="form-control variant-clearance-stock">

                        </div>

                        <div class="col-md-4">

                            <label class="form-label">Stok Flash Sale</label>

                            <input type="number" min="0" name="variants[__INDEX__][flash_sale_stock]" value="0" class="form-control variant-flash-stock">

                        </div>

                    </div>

                </div>

                <div class="variant-photo-area">

                    <label class="form-label">Foto Varian (Maksimal 3)</label>

                    <div class="variant-photo-grid">

                        <div class="variant-photo-slot"><label class="photo-empty"><i class="bi bi-image fs-5"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="edit-variant-image"></div>

                        <div class="variant-photo-slot"><label class="photo-empty"><i class="bi bi-image fs-5"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="edit-variant-image"></div>

                        <div class="variant-photo-slot"><label class="photo-empty"><i class="bi bi-image fs-5"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="edit-variant-image"></div>

                    </div>

                    <div class="form-text">JPG, JPEG, PNG, WEBP. Maksimal 2MB per foto.</div>

                </div>

            </div>

        </div>

    </div>

</template>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('editVariantContainer');

    const template = document.getElementById('editVariantTemplate');

    const addButton = document.getElementById('addEditVariant');

    const mainImageInput = document.getElementById('mainProductImage');

    let nextIndex = Math.max(-1, ...Array.from(container.querySelectorAll('.variant-card')).map(card => Number(card.dataset.index || 0))) + 1;

    function updateVariantLabels() {

        const cards = container.querySelectorAll('.variant-card');

        cards.forEach((card, index) => {

            card.querySelector('.variant-title').textContent = 'Varian ' + (index + 1);

            card.querySelector('.remove-edit-variant').style.visibility = cards.length === 1 ? 'hidden' : 'visible';

        });

    }

    function updateStockTotals() {

        const sum = selector => Array.from(container.querySelectorAll(selector)).reduce((total, input) => total + Math.max(0, Number(input.value || 0)), 0);

        document.getElementById('regularStockTotal').value = sum('.variant-stock');

    }

    function attachPhotoInput(input) {

        input.addEventListener('change', function () {

            const file = input.files && input.files[0];

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {

                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');

                input.value = '';

                return;

            }

            if (file.size > 2 * 1024 * 1024) {

                alert('Ukuran foto varian maksimal 2MB.');

                input.value = '';

                return;

            }

            const slot = input.closest('.variant-photo-slot');

            const preview = document.createElement('img');

            preview.src = URL.createObjectURL(file);

            preview.alt = 'Preview foto varian';

            slot.insertBefore(preview, input);

            slot.classList.add('has-preview');

        });

    }

    container.querySelectorAll('.edit-variant-image').forEach(attachPhotoInput);

    container.addEventListener('input', function (event) {

        if (event.target.matches('.variant-stock')) updateStockTotals();

    });

    container.addEventListener('change', function (event) {

        if (event.target.matches('.delete-variant-image')) {

            const slot = event.target.closest('.variant-photo-slot');

            slot.classList.toggle('is-deleted', event.target.checked);

        }

    });

    container.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-edit-variant');

        if (!removeButton) return;

        if (container.querySelectorAll('.variant-card').length <= 1) return;

        removeButton.closest('.variant-card').remove();

        updateVariantLabels();

        updateStockTotals();

    });

    addButton.addEventListener('click', function () {

        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));

        const wrapper = document.createElement('div');

        wrapper.innerHTML = html.trim();

        const card = wrapper.firstElementChild;

        container.appendChild(card);

        card.querySelectorAll('.edit-variant-image').forEach(attachPhotoInput);

        updateVariantLabels();

        updateStockTotals();

    });

    if (mainImageInput) {

        mainImageInput.addEventListener('change', function () {

            const file = mainImageInput.files && mainImageInput.files[0];

            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {

                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');

                mainImageInput.value = '';

                return;

            }

            const preview = document.getElementById('mainImagePreview');

            const placeholder = document.getElementById('mainImagePlaceholder');

            if (preview) {

                preview.src = URL.createObjectURL(file);

                preview.classList.remove('d-none');

            }

            if (placeholder) placeholder.remove();

        });

    }

    updateVariantLabels();

    updateStockTotals();

});

</script>

@endsection
