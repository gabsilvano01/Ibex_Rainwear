@extends('admin.layouts.app')

@section('title', 'Edit Menu - IBEX Rainwear')

@push('styles')
<style>
    .ibex-menu-form {
        max-width: 1050px;
        margin: 0 auto;
        padding-bottom: 35px;
        color: #252525;
        font-family: 'Inter', sans-serif;
    }

    .ibex-menu-form .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .ibex-menu-form .page-heading h1 {
        margin: 0 0 6px;
        font-size: 27px;
        font-weight: 800;
        color: #202020;
    }

    .ibex-menu-form .page-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .ibex-menu-form .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background: #fff;
        color: #444;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .ibex-menu-form .back-button:hover {
        border-color: #d71920;
        color: #d71920;
    }

    .ibex-menu-form .panel {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 13px;
        padding: 24px;
        margin-bottom: 18px;
        box-shadow: 0 3px 13px rgba(0,0,0,.035);
    }

    .ibex-menu-form .panel-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 21px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .ibex-menu-form .panel-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff0f0;
        color: #d71920;
        font-size: 17px;
        flex-shrink: 0;
    }

    .ibex-menu-form .panel-heading h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
    }

    .ibex-menu-form .panel-heading p {
        margin: 4px 0 0;
        color: #888;
        font-size: 12px;
    }

    .ibex-menu-form .field {
        margin-bottom: 19px;
    }

    .ibex-menu-form .field:last-child {
        margin-bottom: 0;
    }

    .ibex-menu-form label {
        display: block;
        margin-bottom: 7px;
        color: #333;
        font-size: 13px;
        font-weight: 750;
    }

    .ibex-menu-form .required {
        color: #d71920;
    }

    .ibex-menu-form input:not([type="checkbox"]):not([type="file"]),
    .ibex-menu-form select {
        width: 100%;
        min-height: 43px;
        box-sizing: border-box;
        padding: 10px 12px;
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        background: #fff;
        color: #252525;
        font: inherit;
        font-size: 13px;
        transition: .2s;
    }

    .ibex-menu-form input:focus,
    .ibex-menu-form select:focus {
        outline: none;
        border-color: #d71920;
        box-shadow: 0 0 0 3px rgba(215,25,32,.09);
    }

    .ibex-menu-form input[type="file"] {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
        border: 1px dashed #ccc;
        border-radius: 8px;
        background: #fafafa;
        font-size: 12px;
    }

    .ibex-menu-form .help-text {
        display: block;
        margin-top: 7px;
        color: #888;
        font-size: 11px;
        line-height: 1.6;
    }

    .ibex-menu-form .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .ibex-menu-form .destination-panel {
        padding: 16px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #fcfcfc;
        margin-top: 15px;
    }

    .ibex-menu-form .status-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #fafafa;
    }

    .ibex-menu-form .status-info strong {
        display: block;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .ibex-menu-form .status-info span {
        display: block;
        color: #888;
        font-size: 11px;
    }

    .ibex-menu-form .status-control {
        flex-shrink: 0;
    }

    .ibex-menu-form .status-control input {
        width: 19px;
        height: 19px;
        accent-color: #d71920;
        cursor: pointer;
    }

    .ibex-menu-form .form-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 22px;
    }

    .ibex-menu-form .btn-cancel,
    .ibex-menu-form .btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .ibex-menu-form .btn-cancel {
        border: 1px solid #ddd;
        background: #fff;
        color: #555;
    }

    .ibex-menu-form .btn-cancel:hover {
        background: #f5f5f5;
        color: #222;
    }

    .ibex-menu-form .btn-submit {
        border: 1px solid #d71920;
        background: #d71920;
        color: #fff;
    }

    .ibex-menu-form .btn-submit:hover {
        background: #b9151b;
        border-color: #b9151b;
    }

    .ibex-menu-form .alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    .ibex-menu-form .alert ul {
        margin: 8px 0 0 18px;
        padding: 0;
    }

    .ibex-menu-form .invalid-feedback {
        display: block;
        margin-top: 6px;
        color: #d71920;
        font-size: 11px;
    }

    .ibex-menu-form .is-invalid {
        border-color: #d71920 !important;
    }

    .ibex-menu-form .current-image {
        margin-bottom: 15px;
    }

    .ibex-menu-form .current-image img,
    .ibex-menu-form .image-preview img {
        display: block;
        max-width: 190px;
        max-height: 155px;
        object-fit: contain;
        padding: 5px;
        border: 1px solid #eee;
        border-radius: 9px;
        background: #fafafa;
    }

    .ibex-menu-form .current-image span,
    .ibex-menu-form .image-preview span {
        display: block;
        margin-top: 7px;
        color: #777;
        font-size: 11px;
    }

    .ibex-menu-form .image-preview {
        display: none;
        margin-top: 12px;
    }

    .ibex-menu-form .locked-info {
        padding: 13px 15px;
        border: 1px solid #eee;
        border-radius: 9px;
        background: #f8f8f8;
        color: #666;
        font-size: 12px;
        line-height: 1.7;
    }

    .ibex-menu-form .locked-info i {
        color: #d71920;
        margin-right: 5px;
    }

    .ibex-menu-form .menu-type-label {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #ededed;
        color: #444;
        font-size: 11px;
        font-weight: 800;
    }

    .ibex-menu-form input[type="color"] {
        display: block;
        width: 100%;
        height: 43px;
        padding: 4px;
        border: 1px solid #dcdcdc;
        border-radius: 8px;
        background: #fff;
        cursor: pointer;
    }

    .ibex-menu-form .menu-style-preview {
        display: flex;
        align-items: center;
        min-height: 68px;
        padding: 14px;
        border: 1px dashed #ddd;
        border-radius: 10px;
        background: #fafafa;
    }

    .ibex-menu-form .menu-style-preview-label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 16px;
        color: var(--preview-text, #222222);
        background: var(--preview-bg, #ffffff);
        border: 1px solid rgba(0,0,0,.10);
        border-radius: var(--preview-radius, 0);
        font-size: 13px;
        font-weight: var(--preview-weight, 600);
    }

    .ibex-menu-form .appearance-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 18px;
    }

    @media (max-width: 700px) {
        .ibex-menu-form .appearance-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }

    @media (max-width: 700px) {
        .ibex-menu-form .page-heading h1 {
            font-size: 22px;
        }

        .ibex-menu-form .panel {
            padding: 17px;
        }

        .ibex-menu-form .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .ibex-menu-form .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .ibex-menu-form .btn-cancel,
        .ibex-menu-form .btn-submit {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $menuTypeLabel = [
        'system' => 'SISTEM',
        'category' => 'KATEGORI',
        'custom' => 'CUSTOM',
    ][$menu->menu_type] ?? strtoupper($menu->menu_type);

    $currentCategory = $menu->category;

    $selectedDestinationType = old(
        'destination_type',
        $menu->destination_type
    );

    $selectedCategoryId = old(
        'category_id',
        $menu->category_id
    );
@endphp

<div class="ibex-menu-form">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h1>Edit Menu</h1>
            <p>Perbarui informasi menu navigasi IBEX Rainwear.</p>
        </div>

        <a
            href="{{ route('admin.navigation-menus.index') }}"
            class="back-button"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="bi bi-exclamation-circle me-1"></i>
                Periksa kembali data yang dimasukkan.
            </strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.navigation-menus.update', $menu->id) }}"
        method="POST"
        enctype="multipart/form-data"
        id="navigationMenuForm"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI MENU --}}
        <section class="panel">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Informasi Menu</h2>
                    <p>Periksa dan perbarui informasi menu.</p>
                </div>
            </div>

            <div class="field">
                <label>Jenis Menu</label>

                <span class="menu-type-label">
                    {{ $menuTypeLabel }}
                </span>

                <small class="help-text">
                    Jenis menu tidak dapat diubah setelah dibuat.
                </small>
            </div>

            <div class="field">
                <label for="label">
                    Nama Menu <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="label"
                    name="label"
                    value="{{ old('label', $menu->label) }}"
                    maxlength="100"
                    required
                    class="{{ $errors->has('label') ? 'is-invalid' : '' }}"
                >

                @error('label')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- TUJUAN MENU SISTEM --}}
            @if ($menu->menu_type === 'system')
                <div class="locked-info">
                    <i class="bi bi-lock-fill"></i>
                    <strong>Tujuan menu sistem dikunci.</strong>
                    <br>
                    Tujuan asli menu ini tidak dapat diubah dari halaman edit.
                </div>

            {{-- TUJUAN MENU KATEGORI --}}
            @elseif ($menu->menu_type === 'category')
                <div class="locked-info">
                    <i class="bi bi-lock-fill"></i>
                    <strong>Menu kategori terhubung ke kategori asal.</strong>
                    <br>
                    Kategori:
                    {{ $currentCategory?->name ?? $menu->destination_key ?? 'Kategori tidak ditemukan' }}
                    <br>
                    Hubungan kategori dan tujuan menu tidak dapat diganti dari halaman ini.
                </div>

            {{-- TUJUAN MENU CUSTOM --}}
            @elseif ($menu->menu_type === 'custom')

                <div class="field">
                    <label for="destination_type">
                        Jenis Tujuan <span class="required">*</span>
                    </label>

                    <select
                        id="destination_type"
                        name="destination_type"
                        required
                        class="{{ $errors->has('destination_type') ? 'is-invalid' : '' }}"
                    >
                        <option value="page"
                            {{ $selectedDestinationType === 'page' ? 'selected' : '' }}>
                            Halaman Website
                        </option>

                        <option value="category"
                            {{ $selectedDestinationType === 'category' ? 'selected' : '' }}>
                            Kategori Produk
                        </option>
                    </select>

                    @error('destination_type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- TUJUAN HALAMAN --}}
                <div
                    class="destination-panel"
                    id="pageDestinationPanel"
                >
                    <div class="field">
                        <label for="destination_key">
                            Pilih Halaman <span class="required">*</span>
                        </label>

                        <select
                            id="destination_key"
                            name="destination_key"
                            class="{{ $errors->has('destination_key') ? 'is-invalid' : '' }}"
                        >
                            <option value="">-- Pilih Halaman Website --</option>

                            @foreach ($destinationOptions as $key => $destinationLabel)
                                <option
                                    value="{{ $key }}"
                                    {{ old('destination_key', $menu->destination_type === 'page' ? $menu->destination_key : '') === $key ? 'selected' : '' }}
                                >
                                    {{ $destinationLabel }}
                                </option>
                            @endforeach
                        </select>

                        @error('destination_key')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror

                        <small class="help-text">
                            Hanya halaman internal yang route-nya tersedia
                            yang dapat dipilih.
                        </small>
                    </div>
                </div>

                {{-- TUJUAN KATEGORI --}}
                <div
                    class="destination-panel"
                    id="categoryDestinationPanel"
                >
                    <div class="field">
                        <label for="category_id">
                            Pilih Kategori <span class="required">*</span>
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}"
                        >
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                @if ($category->status || (string) $category->id === (string) $menu->category_id)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                        @if (! $category->status)
                                            (Nonaktif)
                                        @endif
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        @error('category_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror

                        <small class="help-text">
                            Tujuan kategori harus menggunakan kategori aktif.
                            Jika kategori lama sudah nonaktif, pilih kategori aktif
                            sebelum menyimpan perubahan tujuan kategori.
                        </small>
                    </div>
                </div>

            @endif

        </section>

        {{-- GAMBAR MENU --}}
        <section class="panel">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="bi bi-image"></i>
                </div>

                <div>
                    <h2>Gambar Menu</h2>
                    <p>Ganti gambar menu jika diperlukan.</p>
                </div>
            </div>

            @if ($menu->image)
                <div class="current-image">
                    <label>Gambar Saat Ini</label>

                    <img
                        src="{{ asset('storage/' . $menu->image) }}"
                        alt="{{ $menu->label }}"
                    >

                    <span>
                        Gambar lama akan dipertahankan jika tidak ada gambar baru.
                    </span>
                </div>
            @else
                <div class="locked-info" style="margin-bottom: 15px;">
                    <i class="bi bi-info-circle"></i>
                    Menu ini belum memiliki gambar.
                </div>
            @endif

            <div class="field">
                <label for="image">Upload Gambar Baru</label>

                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="{{ $errors->has('image') ? 'is-invalid' : '' }}"
                >

                @error('image')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror

                <small class="help-text">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2 MB.
                    Kosongkan jika ingin mempertahankan gambar saat ini.
                </small>

                <div class="image-preview" id="imagePreview">
                    <label>Preview Gambar Baru</label>
                    <img src="" alt="Preview gambar baru" id="previewImage">
                    <span id="previewFileName"></span>
                </div>
            </div>

        </section>

        {{-- PENGATURAN TAMPILAN --}}
        <section class="panel">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="bi bi-sliders"></i>
                </div>

                <div>
                    <h2>Pengaturan Tampilan</h2>
                    <p>Atur urutan dan status menu.</p>
                </div>
            </div>

            <div class="field">
                <label for="display_style">
                    Gaya Menu <span class="required">*</span>
                </label>

                <select
                    id="display_style"
                    name="display_style"
                    required
                    class="{{ $errors->has('display_style') ? 'is-invalid' : '' }}"
                >
                    <option value="normal" {{ old('display_style', $menu->display_style ?? 'normal') === 'normal' ? 'selected' : '' }}>
                        Normal
                    </option>
                    <option value="button" {{ old('display_style', $menu->display_style ?? 'normal') === 'button' ? 'selected' : '' }}>
                        Tombol
                    </option>
                    <option value="highlight" {{ old('display_style', $menu->display_style ?? 'normal') === 'highlight' ? 'selected' : '' }}>
                        Highlight
                    </option>
                </select>

                @error('display_style')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <small class="help-text">Pilih bentuk tampilan menu pada navbar.</small>
            </div>

            <div class="appearance-grid">
                <div class="field">
                    <label for="text_color">Warna Teks <span class="required">*</span></label>
                    <input
                        type="color"
                        id="text_color"
                        name="text_color"
                        value="{{ old('text_color', $menu->text_color ?? '#222222') }}"
                        required
                        class="{{ $errors->has('text_color') ? 'is-invalid' : '' }}"
                    >
                    @error('text_color')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="background_color">Warna Latar <span class="required">*</span></label>
                    <input
                        type="color"
                        id="background_color"
                        name="background_color"
                        value="{{ old('background_color', $menu->background_color ?? '#ffffff') }}"
                        required
                        class="{{ $errors->has('background_color') ? 'is-invalid' : '' }}"
                    >
                    @error('background_color')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label>Preview Tampilan</label>
                    <div class="menu-style-preview" id="menuStylePreview">
                        <span class="menu-style-preview-label" id="menuStylePreviewLabel">
                            {{ old('label', $menu->label) ?: 'Contoh Menu' }}
                        </span>
                    </div>
                    <small class="help-text">Preview sederhana dari warna dan gaya yang dipilih.</small>
                </div>
            </div>

            <div class="form-grid">

                <div class="field">
                    <label for="sort_order">Urutan Menu</label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', $menu->sort_order) }}"
                        min="0"
                        step="1"
                        class="{{ $errors->has('sort_order') ? 'is-invalid' : '' }}"
                    >

                    @error('sort_order')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror

                    <small class="help-text">
                        Angka lebih kecil akan ditampilkan lebih dahulu.
                    </small>
                </div>

            </div>

            <div class="status-box">
                <div class="status-info">
                    <strong>Aktifkan Menu</strong>
                    <span>
                        Menu dapat ditampilkan jika statusnya aktif.
                    </span>
                </div>

                <div class="status-control">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $menu->is_active ? '1' : '0') ? 'checked' : '' }}
                    >
                </div>
            </div>

        </section>

        {{-- ACTIONS --}}
        <div class="form-actions">

            <a
                href="{{ route('admin.navigation-menus.index') }}"
                class="btn-cancel"
            >
                Batal
            </a>

            <button type="submit" class="btn-submit" id="submitMenuButton">
                <i class="bi bi-check-lg"></i>
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const destinationType = document.getElementById('destination_type');

    const pagePanel = document.getElementById('pageDestinationPanel');
    const categoryPanel = document.getElementById('categoryDestinationPanel');

    const destinationKey = document.getElementById('destination_key');
    const categoryId = document.getElementById('category_id');

    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const previewFileName = document.getElementById('previewFileName');

    const form = document.getElementById('navigationMenuForm');
    const submitButton = document.getElementById('submitMenuButton');

    const displayStyle = document.getElementById('display_style');
    const textColor = document.getElementById('text_color');
    const backgroundColor = document.getElementById('background_color');
    const menuLabel = document.getElementById('label');
    const previewLabel = document.getElementById('menuStylePreviewLabel');

    function updateMenuStylePreview() {
        if (!displayStyle || !textColor || !backgroundColor || !previewLabel) {
            return;
        }

        const style = displayStyle.value;

        previewLabel.style.color = textColor.value;
        previewLabel.style.backgroundColor =
            style === 'normal' ? 'transparent' : backgroundColor.value;
        previewLabel.style.borderRadius =
            style === 'button' ? '999px' : (style === 'highlight' ? '7px' : '0');
        previewLabel.style.fontWeight =
            style === 'highlight' ? '800' : '600';
        previewLabel.style.padding =
            style === 'normal' ? '4px 0' : '9px 16px';
        previewLabel.style.border =
            style === 'normal' ? '0' : '1px solid rgba(0,0,0,.10)';
    }

    if (displayStyle) {
        displayStyle.addEventListener('change', updateMenuStylePreview);
    }

    if (textColor) {
        textColor.addEventListener('input', updateMenuStylePreview);
    }

    if (backgroundColor) {
        backgroundColor.addEventListener('input', updateMenuStylePreview);
    }

    if (menuLabel && previewLabel) {
        menuLabel.addEventListener('input', function () {
            previewLabel.textContent = this.value.trim() || 'Contoh Menu';
        });
    }

    updateMenuStylePreview();

    function updateDestinationFields() {
        if (!destinationType || !pagePanel || !categoryPanel) {
            return;
        }

        const selectedType = destinationType.value;
        const isPage = selectedType === 'page';
        const isCategory = selectedType === 'category';

        pagePanel.hidden = !isPage;
        categoryPanel.hidden = !isCategory;

        if (destinationKey) {
            destinationKey.disabled = !isPage;
            destinationKey.required = isPage;
        }

        if (categoryId) {
            categoryId.disabled = !isCategory;
            categoryId.required = isCategory;
        }
    }

    if (destinationType) {
        destinationType.addEventListener('change', updateDestinationFields);
        updateDestinationFields();
    }

    if (imageInput) {
        imageInput.addEventListener('change', function () {
            const file = this.files && this.files[0];

            if (!file) {
                imagePreview.style.display = 'none';
                previewImage.removeAttribute('src');
                previewFileName.textContent = '';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                this.value = '';
                imagePreview.style.display = 'none';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                this.value = '';
                imagePreview.style.display = 'none';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewFileName.textContent = file.name;
                imagePreview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        });
    }

    if (form && submitButton) {
        form.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.innerHTML =
                '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Menyimpan...';
        });
    }
});
</script>
@endpush
