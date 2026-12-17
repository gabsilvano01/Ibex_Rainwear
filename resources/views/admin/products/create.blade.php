@extends('admin.layouts.app')

@section('title', 'Tambah Produk')

@push('styles')
<style>
    .product-create-page {
        --ibex-red: #b00000;
        --ibex-red-dark: #900000;
        --ibex-border: #e5e7eb;
        --ibex-muted: #667085;
        padding: 8px 4px 28px;
        color: #171717;
    }
    .product-create-page * { box-sizing: border-box; }
    .product-create-page .page-top {
        display:flex; align-items:center; justify-content:space-between;
        gap:16px; flex-wrap:wrap; margin-bottom:22px;
    }
    .product-create-page .page-heading { display:flex; align-items:flex-start; gap:12px; }
    .product-create-page .back-button {
        width:40px;height:40px;display:grid;place-items:center;border:1px solid var(--ibex-border);
        border-radius:10px;background:#fff;color:#222;text-decoration:none;flex:none;
    }
    .product-create-page .page-title { font-size:25px;font-weight:800;margin:0 0 4px; }
    .product-create-page .page-subtitle { color:var(--ibex-muted);margin:0;font-size:13px; }
    .product-create-page .top-actions { display:flex;gap:9px;flex-wrap:wrap; }
    .product-create-page .btn-ibex, .product-create-page .btn-draft {
        border-radius:9px;padding:10px 16px;font-weight:700;display:inline-flex;
        align-items:center;justify-content:center;gap:8px;text-decoration:none;
    }
    .product-create-page .btn-ibex { background:var(--ibex-red);border:1px solid var(--ibex-red);color:#fff; }
    .product-create-page .btn-ibex:hover { background:var(--ibex-red-dark);color:#fff; }
    .product-create-page .btn-draft { background:#fff;border:1px solid var(--ibex-border);color:#222; }
    .product-create-page .create-layout { display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:18px;align-items:start; }
    .product-create-page .main-column { min-width:0; }
    .product-create-page .form-card, .product-create-page .side-card {
        background:#fff;border:1px solid var(--ibex-border);border-radius:16px;
        box-shadow:0 1px 2px rgba(16,24,40,.035);margin-bottom:16px;overflow:hidden;
    }
    .product-create-page .form-card-header {
        display:flex;align-items:flex-start;gap:11px;padding:19px 21px 13px;
    }
    .product-create-page .section-icon {
        width:34px;height:34px;display:grid;place-items:center;border-radius:10px;
        color:var(--ibex-red);background:#fff0f0;flex:none;font-size:16px;
    }
    .product-create-page .form-card-title { font-size:17px;font-weight:800;margin:1px 0 3px; }
    .product-create-page .form-card-subtitle { font-size:12px;color:var(--ibex-muted);margin:0; }
    .product-create-page .form-card-body { padding:8px 21px 21px; }
    .product-create-page .form-label { font-size:12px;font-weight:700;margin-bottom:7px;color:#242424; }
    .product-create-page .required { color:var(--ibex-red); }
    .product-create-page .form-control, .product-create-page .form-select {
        min-height:42px;border:1px solid #d8dce2;border-radius:9px;font-size:13px;
        box-shadow:none;padding:9px 12px;
    }
    .product-create-page textarea.form-control { min-height:110px;resize:vertical; }
    .product-create-page .form-control:focus, .product-create-page .form-select:focus {
        border-color:#c94b4b;box-shadow:0 0 0 3px rgba(176,0,0,.08);
    }
    .product-create-page .field-help { color:var(--ibex-muted);font-size:11px;margin-top:5px; }
    .product-create-page .field-error { color:#b42318;font-size:11px;margin-top:5px; }
    .product-create-page .section-divider { border:0;border-top:1px solid #edf0f2;margin:20px 0; }
    .product-create-page .variant-toolbar { display:flex;align-items:center;justify-content:space-between;gap:12px;margin:3px 0 13px; }
    .product-create-page .variant-card { border:1px solid #dfe2e6;border-radius:12px;margin-bottom:13px;overflow:hidden; }
    .product-create-page .variant-card-head {
        display:flex;align-items:center;justify-content:space-between;gap:10px;
        padding:11px 14px;background:#fff5f5;border-bottom:1px solid #f1dede;
    }
    .product-create-page .variant-heading { display:flex;align-items:center;gap:9px;font-weight:800;color:#8f0000;font-size:13px; }
    .product-create-page .variant-number {
        width:25px;height:25px;border-radius:7px;background:#ffe1e1;display:grid;place-items:center;
    }
    .product-create-page .variant-card-body { padding:15px; }
    .product-create-page .variant-content { display:grid;grid-template-columns:minmax(0,1.35fr) minmax(220px,.9fr);gap:18px; }
    .product-create-page .variant-photo-area { border-left:1px solid #e6e8eb;padding-left:18px; }
    .product-create-page .photo-slots { display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px; }
    .product-create-page .photo-slot {
        min-width:0;position:relative;height:92px;border:1px dashed #cbd0d6;border-radius:9px;
        background:#fafafa;display:flex;align-items:center;justify-content:center;overflow:hidden;
    }
    .product-create-page .photo-slot label {
        width:100%;height:100%;display:flex;flex-direction:column;align-items:center;
        justify-content:center;gap:5px;cursor:pointer;color:#555;font-size:11px;text-align:center;
    }
    .product-create-page .photo-slot i { font-size:19px;color:#777; }
    .product-create-page .photo-slot input[type=file] {
        position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;
    }
    .product-create-page .photo-slot img { width:100%;height:100%;object-fit:cover; }
    .product-create-page .photo-slot .slot-remove {
        position:absolute;right:4px;top:4px;width:22px;height:22px;border:0;border-radius:50%;
        background:rgba(0,0,0,.72);color:#fff;display:none;align-items:center;justify-content:center;
        font-size:12px;z-index:2;
    }
    .product-create-page .photo-slot.has-image .slot-remove { display:flex; }
    .product-create-page .photo-slot.has-image label { display:none; }
    .product-create-page .photo-slot.has-image input[type=file] { display:none; }
    .product-create-page .btn-add-variant {
        border:1px solid var(--ibex-red);background:#fff;color:var(--ibex-red);
        border-radius:9px;padding:9px 13px;font-weight:700;font-size:12px;
    }
    .product-create-page .btn-add-variant:hover { background:#fff5f5; }
    .product-create-page .btn-remove-variant {
        background:#fff;border:1px solid #f0b8b8;color:#b00000;border-radius:7px;
        padding:5px 9px;font-size:11px;font-weight:600;
    }
    .product-create-page .promo-panel {
        border:1px solid #e7e8eb;border-radius:11px;padding:15px;margin-top:14px;background:#fcfcfc;
    }
    .product-create-page .promo-panel-title { font-size:13px;font-weight:800;margin:0 0 13px; }
    .product-create-page .form-check-input:checked { background-color:var(--ibex-red);border-color:var(--ibex-red); }
    .product-create-page .setting-tile {
        display:flex;align-items:center;gap:9px;border:1px solid var(--ibex-border);
        border-radius:9px;padding:11px 12px;height:100%;
    }
    .product-create-page .setting-tile .form-check { margin:0; }
    .product-create-page .side-column { position:sticky;top:18px; }
    .product-create-page .side-card { padding:17px; }
    .product-create-page .side-title { font-size:15px;font-weight:800;margin:0 0 13px; }
    .product-create-page .side-nav { display:grid;gap:5px; }
    .product-create-page .side-nav a {
        display:flex;align-items:center;gap:10px;padding:10px;border-radius:8px;
        color:#292929;text-decoration:none;font-size:12px;font-weight:600;
    }
    .product-create-page .side-nav a:hover, .product-create-page .side-nav a.active {
        background:#fff0f0;color:var(--ibex-red);
    }
    .product-create-page .side-nav i { font-size:15px; }
    .product-create-page .product-preview {
        border:1px solid var(--ibex-border);border-radius:13px;padding:13px;background:#fff;
    }
    .product-create-page .preview-image {
        height:190px;border-radius:10px;background:#f5f5f6;display:grid;place-items:center;
        overflow:hidden;color:#a0a4aa;
    }
    .product-create-page .preview-image img { width:100%;height:100%;object-fit:cover;display:none; }
    .product-create-page .preview-name { font-size:13px;font-weight:700;margin:12px 0 5px; }
    .product-create-page .preview-meta { font-size:11px;color:var(--ibex-muted); }
    .product-create-page .preview-price { color:var(--ibex-red);font-weight:800;font-size:14px;margin-top:9px; }
    .product-create-page .action-bottom {
        display:flex;justify-content:flex-end;gap:9px;padding:15px 0 4px;
    }
    @media(max-width:1100px) {
        .product-create-page .create-layout { grid-template-columns:minmax(0,1fr) 250px; }
        .product-create-page .variant-content { grid-template-columns:1fr; }
        .product-create-page .variant-photo-area { border-left:0;border-top:1px solid #e6e8eb;padding:14px 0 0; }
    }
    @media(max-width:800px) {
        .product-create-page .create-layout { grid-template-columns:1fr; }
        .product-create-page .side-column { position:static; }
        .product-create-page .side-column .product-preview { display:none; }
    }
    @media(max-width:575px) {
        .product-create-page { padding:4px 0 20px; }
        .product-create-page .form-card-header { padding:15px 14px 10px; }
        .product-create-page .form-card-body { padding:8px 14px 16px; }
        .product-create-page .page-title { font-size:21px; }
        .product-create-page .top-actions { width:100%; }
        .product-create-page .top-actions button { flex:1; }
        .product-create-page .photo-slot { height:78px; }
        .product-create-page .variant-card-body { padding:11px; }
    }
</style>
@endpush

@section('content')
<div class="product-create-page">
    <div class="page-top">
        <div class="page-heading">
            <a href="{{ route('admin.products.index') }}" class="back-button" aria-label="Kembali">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Tambah Produk</h1>
                <p class="page-subtitle">Buat produk baru untuk ditampilkan di toko IBEX Rainwear.</p>
            </div>
        </div>
        <div class="top-actions">
            <button type="submit" form="productCreateForm" class="btn-ibex">
                <i class="bi bi-check2-circle"></i> Simpan Produk
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Ada data yang perlu diperbaiki:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="productCreateForm" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Field kompatibilitas untuk validasi controller lama.
             Nilai stok produk akan dihitung dari total stok seluruh varian di controller. --}}
        <input type="hidden" name="stock" value="0">
        <div class="create-layout">
            <div class="main-column">
                {{-- INFORMASI DASAR --}}
                <section class="form-card" id="informasi-dasar">
                    <div class="form-card-header">
                        <div class="section-icon"><i class="bi bi-card-text"></i></div>
                        <div>
                            <h5 class="form-card-title">Informasi Dasar</h5>
                            <p class="form-card-subtitle">Lengkapi identitas dan deskripsi produk.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Produk <span class="required">*</span></label>
                                <input type="text" name="name" id="productName" class="form-control"
                                       value="{{ old('name') }}" maxlength="255" required
                                       placeholder="Contoh: Jas Hujan Ponco Modern">
                                @error('name') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Pilih kategori</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">SKU Produk <span class="text-muted fw-normal">(Opsional, otomatis dibuat jika kosong)</span></label>
                                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}"
                                       maxlength="50" placeholder="Contoh: IBX-RW-001">
                                @error('sku') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Deskripsi Produk</label>
                                <textarea name="description" rows="5" class="form-control"
                                          placeholder="Tulis deskripsi produk, bahan, keunggulan, dan informasi lainnya...">{{ old('description') }}</textarea>
                                @error('description') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <hr class="section-divider">
                        <label class="form-label" for="mainProductImage">Foto Produk Utama (opsional)</label>
                        <input type="file" id="mainProductImage" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <div class="field-help">Foto utama maksimal 5MB. Foto varian tetap bisa diunggah terpisah pada bagian Varian Produk.</div>
                        @error('image') <div class="field-error">{{ $message }}</div> @enderror
                    </div>
                </section>

                {{-- VARIAN DAN FOTO --}}
                <section class="form-card" id="varian-produk">
                    <div class="form-card-header">
                        <div class="section-icon"><i class="bi bi-layers"></i></div>
                        <div class="flex-grow-1">
                            <h5 class="form-card-title">Varian Produk (Warna & Foto)</h5>
                            <p class="form-card-subtitle">Setiap warna memiliki SKU, stok, dan maksimal 3 foto sendiri.</p>
                        </div>
                        <button type="button" class="btn-add-variant" id="addVariant">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Varian
                        </button>
                    </div>
                    <div class="form-card-body">
                        <div id="variantContainer">
                            @php
                                $oldVariants = old('variants', [[
                                    'name' => '', 'sku' => '', 'stock' => 0,
                                    'clearance_stock' => 0, 'flash_sale_stock' => 0,
                                ]]);
                            @endphp
                            @foreach($oldVariants as $index => $variant)
                                <div class="variant-card" data-index="{{ $index }}">
                                    <div class="variant-card-head">
                                        <div class="variant-heading">
                                            <span class="variant-number"><i class="bi bi-grip-vertical"></i></span>
                                            <span class="variant-title">Varian {{ $index + 1 }}</span>
                                        </div>
                                        <button type="button" class="btn-remove-variant remove-variant">
                                            <i class="bi bi-trash3 me-1"></i> Hapus
                                        </button>
                                    </div>
                                    <div class="variant-card-body">
                                        <div class="variant-content">
                                            <div>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Nama Warna <span class="required">*</span></label>
                                                        <input type="text" name="variants[{{ $index }}][name]"
                                                               value="{{ $variant['name'] ?? '' }}" class="form-control"
                                                               required placeholder="Contoh: Hitam">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">SKU Warna</label>
                                                        <input type="text" name="variants[{{ $index }}][sku]"
                                                               value="{{ $variant['sku'] ?? '' }}" class="form-control"
                                                               placeholder="Otomatis jika dikosongkan">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Stok Reguler <span class="required">*</span></label>
                                                        <input type="number" min="0" name="variants[{{ $index }}][stock]"
                                                               value="{{ $variant['stock'] ?? 0 }}" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Stok Cuci Gudang</label>
                                                        <input type="number" min="0" name="variants[{{ $index }}][clearance_stock]"
                                                               value="{{ $variant['clearance_stock'] ?? 0 }}" class="form-control">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Stok Flash Sale</label>
                                                        <input type="number" min="0" name="variants[{{ $index }}][flash_sale_stock]"
                                                               value="{{ $variant['flash_sale_stock'] ?? 0 }}" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="variant-photo-area">
                                                <label class="form-label">Foto Varian (Maksimal 3)</label>
                                                <div class="photo-slots">
                                                    @for($photo = 0; $photo < 3; $photo++)
                                                        <div class="photo-slot">
                                                            <label>
                                                                <i class="bi bi-image"></i>
                                                                <span>+ Pilih Foto</span>
                                                            </label>
                                                            <input type="file" name="variants[{{ $index }}][images][]"
                                                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                                                   class="variant-image-input">
                                                        </div>
                                                    @endfor
                                                </div>
                                                <div class="field-help">JPG, JPEG, PNG, WEBP. Maksimal 2MB per foto.</div>
                                                @error("variants.$index.images") <div class="field-error">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @error('variants') <div class="field-error">{{ $message }}</div> @enderror
                        <div class="field-help">Foto pertama dari varian pertama otomatis digunakan sebagai foto utama produk jika tersedia.</div>
                    </div>
                </section>

                {{-- INFO PENJUALAN --}}
                <section class="form-card" id="info-penjualan">
                    <div class="form-card-header">
                        <div class="section-icon"><i class="bi bi-tag"></i></div>
                        <div>
                            <h5 class="form-card-title">Info Penjualan</h5>
                            <p class="form-card-subtitle">Atur harga, diskon, jumlah terjual, dan ukuran produk.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Harga Reguler <span class="required">*</span></label>
                                <input type="number" name="price" min="0" step="1" value="{{ old('price') }}"
                                       class="form-control" required placeholder="Contoh: 150000">
                                @error('price') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Harga Diskon Umum</label>
                                <input type="number" name="discount_price" min="0" step="1"
                                       value="{{ old('discount_price') }}" class="form-control" placeholder="Opsional">
                                @error('discount_price') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jumlah Terjual</label>
                                <input type="number" name="sold_count" min="0" value="{{ old('sold_count', 0) }}" class="form-control">
                                <div class="field-help">Diisi manual oleh admin.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ukuran / Size</label>
                                <input type="text" name="size" value="{{ old('size') }}" class="form-control"
                                       placeholder="Contoh: M, L, XL">
                            </div>
                        </div>

                        <hr class="section-divider">
                        <h6 class="fw-bold mb-3">Harga Khusus Premium</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Harga Premium</label>
                                <input type="number" name="premium_price" min="0" step="1" value="{{ old('premium_price') }}" class="form-control">
                                @error('premium_price') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Minimal Pembelian Premium</label>
                                <input type="number" name="premium_min_qty" min="1" value="{{ old('premium_min_qty') }}" class="form-control">
                                @error('premium_min_qty') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Maksimal Pembelian Premium</label>
                                <input type="number" name="premium_max_qty" min="1" value="{{ old('premium_max_qty') }}" class="form-control">
                                @error('premium_max_qty') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <hr class="section-divider">
                        <h6 class="fw-bold mb-3">Harga Khusus Agen</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Harga Agen</label>
                                <input type="number" name="agent_price" min="0" step="1" value="{{ old('agent_price') }}" class="form-control">
                                @error('agent_price') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Minimal Pembelian Agen</label>
                                <input type="number" name="agent_min_qty" min="1" value="{{ old('agent_min_qty') }}" class="form-control">
                                @error('agent_min_qty') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Maksimal Pembelian Agen</label>
                                <input type="number" name="agent_max_qty" min="1" value="{{ old('agent_max_qty') }}" class="form-control">
                                @error('agent_max_qty') <div class="field-error">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </section>

                {{-- PROMO --}}
                <section class="form-card" id="promo-produk">
                    <div class="form-card-header">
                        <div class="section-icon"><i class="bi bi-lightning-charge"></i></div>
                        <div>
                            <h5 class="form-card-title">Pengaturan Promo</h5>
                            <p class="form-card-subtitle">Atur harga dan periode promo. Stok promo diambil dari stok setiap varian.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="promo-panel mt-0">
                            <h6 class="promo-panel-title">Cuci Gudang</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input type="hidden" name="clearance_active" value="0">
                                        <input type="checkbox" class="form-check-input" name="clearance_active"
                                               id="clearance_active" value="1" @checked(old('clearance_active'))>
                                        <label class="form-check-label fw-semibold small" for="clearance_active">Aktifkan Cuci Gudang</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Harga Cuci Gudang</label>
                                    <input type="number" name="clearance_price" min="0" step="1"
                                           value="{{ old('clearance_price') }}" class="form-control">
                                    @error('clearance_price') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Stok Cuci Gudang</label>
                                    <input type="text" id="clearanceStockTotal" class="form-control" value="0" readonly>
                                    <div class="field-help">Dihitung dari seluruh varian.</div>
                                </div>
                            </div>
                        </div>
                        <div class="promo-panel">
                            <h6 class="promo-panel-title">Flash Sale</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input type="hidden" name="flash_sale_active" value="0">
                                        <input type="checkbox" class="form-check-input" name="flash_sale_active"
                                               id="flash_sale_active" value="1" @checked(old('flash_sale_active'))>
                                        <label class="form-check-label fw-semibold small" for="flash_sale_active">Aktifkan Flash Sale</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Harga Flash Sale</label>
                                    <input type="number" name="flash_sale_price" min="0" step="1"
                                           value="{{ old('flash_sale_price') }}" class="form-control">
                                    @error('flash_sale_price') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Stok Flash Sale</label>
                                    <input type="text" id="flashStockTotal" class="form-control" value="0" readonly>
                                    <div class="field-help">Dihitung dari seluruh varian.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Mulai Flash Sale</label>
                                    <input type="datetime-local" name="flash_sale_start" value="{{ old('flash_sale_start') }}" class="form-control">
                                    @error('flash_sale_start') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Selesai Flash Sale</label>
                                    <input type="datetime-local" name="flash_sale_end" value="{{ old('flash_sale_end') }}" class="form-control">
                                    @error('flash_sale_end') <div class="field-error">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- PENGATURAN --}}
                <section class="form-card" id="pengaturan-produk">
                    <div class="form-card-header">
                        <div class="section-icon"><i class="bi bi-gear"></i></div>
                        <div>
                            <h5 class="form-card-title">Pengaturan Produk</h5>
                            <p class="form-card-subtitle">Atur status dan penempatan produk di website.</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div class="row g-3">
                            @foreach([
                                'featured' => 'Produk Unggulan',
                                'is_new' => 'New Arrival',
                                'is_bestseller' => 'Bestseller',
                                'status' => 'Produk Aktif',
                            ] as $field => $label)
                                <div class="col-md-6">
                                    <div class="setting-tile">
                                        <input type="hidden" name="{{ $field }}" value="0">
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input setting-checkbox"
                                                   name="{{ $field }}" id="{{ $field }}" value="1"
                                                   @checked(old($field, $field === 'status'))>
                                            <label class="form-check-label fw-semibold small" for="{{ $field }}">{{ $label }}</label>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <div class="action-bottom">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn-ibex"><i class="bi bi-check2-circle"></i> Simpan Produk</button>
                </div>
            </div>

            {{-- PANEL KANAN --}}
            <aside class="side-column">
                <div class="side-card">
                    <h6 class="side-title">Saran</h6>
                    <nav class="side-nav">
                        <a href="#informasi-dasar" class="active"><i class="bi bi-card-text"></i> Informasi Dasar</a>
                        <a href="#varian-produk"><i class="bi bi-layers"></i> Varian Produk</a>
                        <a href="#info-penjualan"><i class="bi bi-tag"></i> Info Penjualan</a>
                        <a href="#promo-produk"><i class="bi bi-lightning-charge"></i> Pengaturan Promo</a>
                        <a href="#pengaturan-produk"><i class="bi bi-gear"></i> Pengaturan Produk</a>
                    </nav>
                </div>
                <div class="side-card">
                    <h6 class="side-title">Preview Produk</h6>
                    <div class="product-preview">
                        <div class="preview-image">
                            <i class="bi bi-image fs-1" id="previewImageIcon"></i>
                            <img src="" alt="Preview produk" id="previewProductImage">
                        </div>
                        <div class="preview-name" id="previewProductName">Nama produk akan tampil di sini</div>
                        <div class="preview-meta" id="previewProductCategory">Kategori produk</div>
                        <div class="preview-price" id="previewProductPrice">Rp 0</div>
                    </div>
                    <div class="field-help mt-2">Preview ini hanya tampilan sementara sebelum produk disimpan.</div>
                </div>
            </aside>
        </div>
    </form>
</div>

<template id="variantTemplate">
    <div class="variant-card" data-index="__INDEX__">
        <div class="variant-card-head">
            <div class="variant-heading">
                <span class="variant-number"><i class="bi bi-grip-vertical"></i></span>
                <span class="variant-title">Varian</span>
            </div>
            <button type="button" class="btn-remove-variant remove-variant"><i class="bi bi-trash3 me-1"></i> Hapus</button>
        </div>
        <div class="variant-card-body">
            <div class="variant-content">
                <div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Warna <span class="required">*</span></label>
                            <input type="text" name="variants[__INDEX__][name]" class="form-control" required placeholder="Contoh: Hitam">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">SKU Warna</label>
                            <input type="text" name="variants[__INDEX__][sku]" class="form-control" placeholder="Otomatis jika dikosongkan">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stok Reguler <span class="required">*</span></label>
                            <input type="number" min="0" name="variants[__INDEX__][stock]" value="0" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stok Cuci Gudang</label>
                            <input type="number" min="0" name="variants[__INDEX__][clearance_stock]" value="0" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stok Flash Sale</label>
                            <input type="number" min="0" name="variants[__INDEX__][flash_sale_stock]" value="0" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="variant-photo-area">
                    <label class="form-label">Foto Varian (Maksimal 3)</label>
                    <div class="photo-slots">
                        <div class="photo-slot"><label><i class="bi bi-image"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="variant-image-input"></div>
                        <div class="photo-slot"><label><i class="bi bi-image"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="variant-image-input"></div>
                        <div class="photo-slot"><label><i class="bi bi-image"></i><span>+ Pilih Foto</span></label><input type="file" name="variants[__INDEX__][images][]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="variant-image-input"></div>
                    </div>
                    <div class="field-help">JPG, JPEG, PNG, WEBP. Maksimal 2MB per foto.</div>
                </div>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('productCreateForm');
    const container = document.getElementById('variantContainer');
    const template = document.getElementById('variantTemplate');
    const addButton = document.getElementById('addVariant');
    const nameInput = document.getElementById('productName');
    const priceInput = form.querySelector('[name="price"]');
    const categorySelect = form.querySelector('[name="category_id"]');
    let nextIndex = Math.max(-1, ...Array.from(container.querySelectorAll('.variant-card'))
        .map(card => Number(card.dataset.index || 0))) + 1;

    function updateVariantTitles() {
        const cards = container.querySelectorAll('.variant-card');
        cards.forEach((card, index) => {
            const title = card.querySelector('.variant-title');
            if (title) title.textContent = 'Varian ' + (index + 1);
            const remove = card.querySelector('.remove-variant');
            if (remove) remove.style.visibility = cards.length === 1 ? 'hidden' : 'visible';
        });
    }

    function updateStockTotals() {
        let clearance = 0;
        let flash = 0;
        container.querySelectorAll('[name$="[clearance_stock]"]').forEach(input => {
            clearance += Math.max(0, parseInt(input.value || 0, 10));
        });
        container.querySelectorAll('[name$="[flash_sale_stock]"]').forEach(input => {
            flash += Math.max(0, parseInt(input.value || 0, 10));
        });
        document.getElementById('clearanceStockTotal').value = clearance;
        document.getElementById('flashStockTotal').value = flash;
    }

    function updatePreview() {
        const name = nameInput.value.trim();
        document.getElementById('previewProductName').textContent = name || 'Nama produk akan tampil di sini';
        const selectedCategory = categorySelect.options[categorySelect.selectedIndex];
        document.getElementById('previewProductCategory').textContent =
            selectedCategory && selectedCategory.value ? selectedCategory.text : 'Kategori produk';
        const price = Number(priceInput.value || 0);
        document.getElementById('previewProductPrice').textContent =
            'Rp ' + new Intl.NumberFormat('id-ID').format(price);
    }

    function showProductPreview(file) {
        if (!file) return;
        const image = document.getElementById('previewProductImage');
        const icon = document.getElementById('previewImageIcon');
        image.src = URL.createObjectURL(file);
        image.style.display = 'block';
        icon.style.display = 'none';
    }

    function attachPhotoInput(input) {
        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            const slot = input.closest('.photo-slot');
            if (!file) return;

            const allowed = ['image/jpeg', 'image/png', 'image/webp'];
            if (!allowed.includes(file.type)) {
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
                input.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran setiap foto maksimal 2MB.');
                input.value = '';
                return;
            }

            slot.classList.add('has-image');
            const label = slot.querySelector('label');
            const preview = document.createElement('img');
            preview.src = URL.createObjectURL(file);
            preview.alt = 'Preview foto varian';
            slot.insertBefore(preview, input);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'slot-remove';
            remove.innerHTML = '&times;';
            remove.setAttribute('aria-label', 'Hapus foto');
            remove.addEventListener('click', function () {
                input.value = '';
                preview.remove();
                remove.remove();
                slot.classList.remove('has-image');
                if (label) label.style.display = '';
            });
            slot.appendChild(remove);
            if (label) label.style.display = 'none';

            const firstCard = container.querySelector('.variant-card');
            const firstImageInput = firstCard ? firstCard.querySelector('.variant-image-input') : null;
            if (firstImageInput === input && !(mainImageInput && mainImageInput.files.length)) showProductPreview(file);
        });
    }

    function attachCard(card) {
        card.querySelectorAll('.variant-image-input').forEach(attachPhotoInput);
        card.querySelectorAll('[name$="[clearance_stock]"], [name$="[flash_sale_stock]"]').forEach(input => {
            input.addEventListener('input', updateStockTotals);
        });
    }

    const mainImageInput = document.getElementById('mainProductImage');
    if (mainImageInput) mainImageInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
            alert('Foto utama harus JPG, PNG, atau WEBP dan maksimal 5MB.');
            this.value = '';
            return;
        }
        showProductPreview(file);
    });

    container.querySelectorAll('.variant-card').forEach(attachCard);
    updateVariantTitles();
    updateStockTotals();

    addButton.addEventListener('click', function () {
        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const card = wrapper.firstElementChild;
        container.appendChild(card);
        attachCard(card);
        updateVariantTitles();
        updateStockTotals();
    });

    container.addEventListener('click', function (event) {
        const removeButton = event.target.closest('.remove-variant');
        if (!removeButton) return;
        const cards = container.querySelectorAll('.variant-card');
        if (cards.length <= 1) return;
        removeButton.closest('.variant-card').remove();
        updateVariantTitles();
        updateStockTotals();
    });

    nameInput.addEventListener('input', updatePreview);
    priceInput.addEventListener('input', updatePreview);
    categorySelect.addEventListener('change', updatePreview);
    updatePreview();

});
</script>
@endpush
