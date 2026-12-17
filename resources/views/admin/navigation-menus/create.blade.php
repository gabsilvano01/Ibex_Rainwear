@extends('admin.layouts.app')

@section('title', 'Tambah Menu - IBEX Rainwear')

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

    .ibex-menu-form .destination-panel[hidden] {
        display: none !important;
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

    .ibex-menu-form .image-preview {
        display: none;
        margin-top: 12px;
    }

    .ibex-menu-form .image-preview img {
        display: block;
        max-width: 180px;
        max-height: 150px;
        object-fit: contain;
        padding: 5px;
        border: 1px solid #eee;
        border-radius: 9px;
        background: #fafafa;
    }

    .ibex-menu-form .image-preview span {
        display: block;
        margin-top: 6px;
        color: #777;
        font-size: 11px;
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

    .ibex-menu-form .appearance-preview {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 16px;
        padding: 14px;
        border: 1px dashed #ddd;
        border-radius: 10px;
        background: #fafafa;
    }

    .ibex-menu-form .appearance-preview-label {
        color: #777;
        font-size: 12px;
        font-weight: 700;
    }

    .ibex-menu-form .menu-preview {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .ibex-menu-form .menu-preview.is-button {
        border-radius: 999px;
    }

    .ibex-menu-form .menu-preview.is-highlight {
        border-radius: 8px;
        font-weight: 800;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }

    @media (max-width: 700px) {
        .ibex-menu-form {
            padding: 0 0 25px;
        }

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
<div class="ibex-menu-form">

    {{-- HEADER --}}
    <div class="page-heading">
        <div>
            <h1>Tambah Menu</h1>
            <p>Buat menu navigasi tambahan untuk website IBEX Rainwear.</p>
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
        action="{{ route('admin.navigation-menus.store') }}"
        method="POST"
        enctype="multipart/form-data"
        id="navigationMenuForm"
    >
        @csrf

        {{-- INFORMASI MENU --}}
        <section class="panel">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="bi bi-list-ul"></i>
                </div>

                <div>
                    <h2>Informasi Menu</h2>
                    <p>Masukkan nama dan jenis tujuan menu.</p>
                </div>
            </div>

            <div class="field">
                <label for="label">
                    Nama Menu <span class="required">*</span>
                </label>

                <input
                    type="text"
                    id="label"
                    name="label"
                    value="{{ old('label') }}"
                    maxlength="100"
                    placeholder="Contoh: Koleksi Terbaru"
                    required
                    class="{{ $errors->has('label') ? 'is-invalid' : '' }}"
                >

                @error('label')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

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
                    <option value="">-- Pilih Jenis Tujuan --</option>

                    <option
                        value="page"
                        {{ old('destination_type', 'page') === 'page' ? 'selected' : '' }}
                    >
                        Halaman Website
                    </option>

                    <option
                        value="category"
                        {{ old('destination_type') === 'category' ? 'selected' : '' }}
                    >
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
                hidden
            >
                <div class="field">
                    <label for="destination_key">
                        Pilih Halaman <span class="required">*</span>
                    </label>

                    <select
                        id="destination_key"
                        name="destination_key"
                        class="{{ $errors->has('destination_key') ? 'is-invalid' : '' }}"
                        disabled
                    >
                        <option value="">-- Pilih Halaman Website --</option>

                        @foreach ($destinationOptions as $key => $destinationLabel)
                            <option
                                value="{{ $key }}"
                                {{ old('destination_key') === $key ? 'selected' : '' }}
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
                hidden
            >
                <div class="field">
                    <label for="category_id">
                        Pilih Kategori <span class="required">*</span>
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}"
                        disabled
                    >
                        <option value="">-- Pilih Kategori --</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror

                    @if ($categories->isEmpty())
                        <small class="help-text">
                            Belum ada kategori aktif yang tersedia.
                            Aktifkan atau tambahkan kategori terlebih dahulu.
                        </small>
                    @else
                        <small class="help-text">
                            Menu kategori akan mengarah ke halaman kategori
                            yang dipilih.
                        </small>
                    @endif
                </div>
            </div>

        </section>

        {{-- GAMBAR MENU --}}
        <section class="panel">

            <div class="panel-heading">
                <div class="panel-icon">
                    <i class="bi bi-image"></i>
                </div>

                <div>
                    <h2>Gambar Menu</h2>
                    <p>Tambahkan gambar jika diperlukan.</p>
                </div>
            </div>

            <div class="field">
                <label for="image">Upload Gambar</label>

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
                </small>

                <div class="image-preview" id="imagePreview">
                    <img src="" alt="Preview gambar menu" id="previewImage">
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

            <div class="form-grid">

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
                        <option value="normal" {{ old('display_style', 'normal') === 'normal' ? 'selected' : '' }}>
                            Normal
                        </option>
                        <option value="button" {{ old('display_style') === 'button' ? 'selected' : '' }}>
                            Tombol
                        </option>
                        <option value="highlight" {{ old('display_style') === 'highlight' ? 'selected' : '' }}>
                            Highlight
                        </option>
                    </select>

                    @error('display_style')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror

                    <small class="help-text">
                        Pilih bentuk tampilan menu pada navbar.
                    </small>
                </div>

                <div class="field">
                    <label for="text_color">
                        Warna Teks <span class="required">*</span>
                    </label>

                    <input
                        type="color"
                        id="text_color"
                        name="text_color"
                        value="{{ old('text_color', '#222222') }}"
                        required
                        class="{{ $errors->has('text_color') ? 'is-invalid' : '' }}"
                    >

                    @error('text_color')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="background_color">
                        Warna Latar <span class="required">*</span>
                    </label>

                    <input
                        type="color"
                        id="background_color"
                        name="background_color"
                        value="{{ old('background_color', '#ffffff') }}"
                        required
                        class="{{ $errors->has('background_color') ? 'is-invalid' : '' }}"
                    >

                    @error('background_color')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="appearance-preview">
                <span class="appearance-preview-label">Preview:</span>
                <span class="menu-preview" id="menuAppearancePreview">Nama Menu</span>
            </div>

            <small class="help-text">
                Pengaturan warna berlaku untuk gaya menu umum. Menu Flash Sale dan Cuci Gudang
                dapat tetap menggunakan tampilan khusus yang ditentukan pada navbar.
            </small>

            <div class="form-grid">

                <div class="field">
                    <label for="sort_order">
                        Urutan Menu
                    </label>

                    <input
                        type="number"
                        id="sort_order"
                        name="sort_order"
                        value="{{ old('sort_order', 0) }}"
                        min="0"
                        step="1"
                        placeholder="Contoh: 120"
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
                        {{ old('is_active', '1') ? 'checked' : '' }}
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
                Simpan Menu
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
    const menuPreview = document.getElementById('menuAppearancePreview');
    const menuLabel = document.getElementById('label');

    function updateAppearancePreview() {
        if (!displayStyle || !textColor || !backgroundColor || !menuPreview) {
            return;
        }

        menuPreview.style.color = textColor.value;
        menuPreview.style.backgroundColor =
            displayStyle.value === 'normal' ? 'transparent' : backgroundColor.value;

        menuPreview.classList.toggle(
            'is-button',
            displayStyle.value === 'button'
        );

        menuPreview.classList.toggle(
            'is-highlight',
            displayStyle.value === 'highlight'
        );

        menuPreview.style.borderColor =
            displayStyle.value === 'normal' ? 'transparent' : backgroundColor.value;

        menuPreview.textContent =
            menuLabel && menuLabel.value.trim()
                ? menuLabel.value.trim()
                : 'Nama Menu';
    }

    [displayStyle, textColor, backgroundColor, menuLabel].forEach(function (field) {
        if (field) {
            field.addEventListener('input', updateAppearancePreview);
            field.addEventListener('change', updateAppearancePreview);
        }
    });

    updateAppearancePreview();

    function updateDestinationFields() {
        const selectedType = destinationType.value;

        const isPage = selectedType === 'page';
        const isCategory = selectedType === 'category';

        pagePanel.hidden = !isPage;
        categoryPanel.hidden = !isCategory;

        destinationKey.disabled = !isPage;
        destinationKey.required = isPage;

        categoryId.disabled = !isCategory;
        categoryId.required = isCategory;
    }

    destinationType.addEventListener('change', updateDestinationFields);

    updateDestinationFields();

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

    form.addEventListener('submit', function () {
        submitButton.disabled = true;
        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Menyimpan...';
    });
});
</script>
@endpush
