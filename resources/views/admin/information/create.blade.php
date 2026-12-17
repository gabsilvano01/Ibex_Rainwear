@extends('admin.layouts.app')

@section('title', 'Tambah Halaman Informasi')

@section('content')
<div class="ibex-information-create">

    <div class="ibex-page-heading">
        <div>
            <div class="ibex-breadcrumb">
                <span>Information</span><span>›</span><strong>Tambah</strong>
            </div>
            <h1>Tambah Halaman Informasi</h1>
            <p>Buat halaman informasi baru atau kelola halaman khusus IBEX Rainwear.</p>
        </div>

        <a href="{{ route('admin.information-pages.index') }}" class="ibex-back-link">
            ← <span>Kembali</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="ibex-alert ibex-alert-error">
            <strong>Periksa kembali isian berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.information-pages.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="informationCreateForm">

        @csrf

        <div class="ibex-form-grid">

            <section class="ibex-card ibex-main-card">

                <div class="ibex-card-heading">
                    <div class="ibex-heading-icon">▤</div>
                    <div>
                        <h2>Informasi Halaman</h2>
                        <p>Tentukan jenis dan identitas halaman.</p>
                    </div>
                </div>

                <div class="ibex-card-body">

                    <div class="ibex-field">
                        <label for="page_mode">Jenis halaman</label>
                        <select id="page_mode" class="ibex-input">
                            <option value="custom" {{ old('page_key') ? '' : 'selected' }}>
                                Buat halaman baru
                            </option>
                            <option value="special" {{ old('page_key') ? 'selected' : '' }}>
                                Pilih halaman khusus
                            </option>
                        </select>
                        <small class="ibex-help">
                            Halaman baru menggunakan judul dan URL buatan Admin.
                            Halaman khusus menggunakan identitas halaman bawaan.
                        </small>
                    </div>

                    {{-- HALAMAN CUSTOM --}}
                    <div id="customPageFields">

                        <div class="ibex-field">
                            <label for="title">Judul halaman <span>*</span></label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                class="ibex-input"
                                maxlength="255"
                                value="{{ old('title') }}"
                                placeholder="Contoh: Promo Desember"
                            >
                            @error('title')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="slug">URL halaman / Slug <span>*</span></label>
                            <div class="ibex-slug-wrapper">
                                <span>{{ url('/') }}/</span>
                                <input
                                    type="text"
                                    name="slug"
                                    id="slug"
                                    class="ibex-input"
                                    maxlength="255"
                                    value="{{ old('slug') }}"
                                    placeholder="promo-desember"
                                >
                            </div>
                            <small class="ibex-help">
                                Gunakan huruf kecil, angka, dan tanda hubung.
                                Contoh: promo-desember.
                            </small>
                            @error('slug')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="description">Deskripsi halaman</label>
                            <textarea
                                name="description"
                                id="description"
                                class="ibex-input ibex-textarea"
                                rows="3"
                                maxlength="1000"
                                placeholder="Tuliskan deskripsi singkat halaman..."
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    {{-- HALAMAN KHUSUS --}}
                    <div id="specialPageFields" hidden>

                        <div class="ibex-field">
                            <label for="page_key">Halaman khusus <span>*</span></label>

                            <select
                                name="page_key"
                                id="page_key"
                                class="ibex-input"
                                disabled
                            >
                                <option value="">-- Pilih halaman khusus --</option>

                                @foreach ($availablePages as $slug => $page)
                                    <option
                                        value="{{ $slug }}"
                                        data-title="{{ $page['title'] }}"
                                        data-url="/{{ $slug }}"
                                        {{ old('page_key') === $slug ? 'selected' : '' }}
                                    >
                                        {{ $page['title'] }} (/{{ $slug }})
                                    </option>
                                @endforeach
                            </select>

                            @if (count($availablePages) === 0)
                                <small class="ibex-help">
                                    Semua halaman khusus sudah terdaftar.
                                </small>
                            @endif

                            @error('page_key')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-selected-page" id="selectedPageInfo" hidden>
                            <strong id="selectedPageTitle"></strong>
                            <span>URL frontend: <code id="selectedPageUrl"></code></span>
                        </div>

                    </div>

                    <div class="ibex-divider"></div>

                    {{-- EDITOR KONTEN --}}
                    <div class="ibex-field">
                        <label for="contentEditor">Konten halaman</label>

                        <div class="ibex-editor-toolbar" role="toolbar">
                            <button type="button" data-command="bold" title="Tebal"><b>B</b></button>
                            <button type="button" data-command="italic" title="Miring"><i>I</i></button>
                            <button type="button" data-command="underline" title="Garis bawah"><u>U</u></button>
                            <span></span>
                            <button type="button" data-command="formatBlock" data-value="h2">H2</button>
                            <button type="button" data-command="formatBlock" data-value="h3">H3</button>
                            <span></span>
                            <button type="button" data-command="insertUnorderedList">☷</button>
                            <button type="button" data-command="insertOrderedList">1.</button>
                            <button type="button" id="insertLinkButton">Link</button>
                            <button type="button" id="clearFormatButton">Tx</button>
                        </div>

                        <div
                            id="contentEditor"
                            class="ibex-editor"
                            contenteditable="true"
                            role="textbox"
                            aria-multiline="true"
                            data-placeholder="Tulis isi halaman informasi di sini..."
                        >{!! old('content') !!}</div>

                        <textarea name="content" id="content" hidden>{{ old('content') }}</textarea>

                        <small class="ibex-help">
                            Gunakan toolbar untuk memformat teks dan konten halaman.
                        </small>

                        @error('content')
                            <small class="ibex-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
            </section>

            {{-- KOLOM PENGATURAN --}}
            <aside class="ibex-side-column">

                <section class="ibex-card">
                    <div class="ibex-card-heading">
                        <div class="ibex-heading-icon">▧</div>
                        <div>
                            <h2>Banner Halaman</h2>
                            <p>Atur gambar desktop dan mobile.</p>
                        </div>
                    </div>

                    <div class="ibex-card-body">

                        <div class="ibex-field">
                            <label for="banner_image">Banner desktop</label>
                            <input
                                type="file"
                                name="banner_image"
                                id="banner_image"
                                class="ibex-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                            <small class="ibex-help">JPG, PNG, WEBP. Maksimal 5 MB.</small>
                            @error('banner_image')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="banner_mobile">Banner mobile</label>
                            <input
                                type="file"
                                name="banner_mobile"
                                id="banner_mobile"
                                class="ibex-input"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                            <small class="ibex-help">
                                Opsional. Jika kosong, banner desktop akan digunakan.
                            </small>
                            @error('banner_mobile')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="banner_height_desktop">Tinggi banner desktop (px)</label>
                            <input
                                type="number"
                                name="banner_height_desktop"
                                id="banner_height_desktop"
                                class="ibex-input"
                                min="100"
                                max="1200"
                                value="{{ old('banner_height_desktop', 400) }}"
                            >
                        </div>

                        <div class="ibex-field">
                            <label for="banner_height_mobile">Tinggi banner mobile (px)</label>
                            <input
                                type="number"
                                name="banner_height_mobile"
                                id="banner_height_mobile"
                                class="ibex-input"
                                min="100"
                                max="1200"
                                value="{{ old('banner_height_mobile', 220) }}"
                            >
                        </div>

                        <div class="ibex-field">
                            <label for="banner_fit">Penyesuaian gambar</label>
                            <select name="banner_fit" id="banner_fit" class="ibex-input">
                                <option value="cover" {{ old('banner_fit', 'cover') === 'cover' ? 'selected' : '' }}>
                                    Cover - memenuhi area
                                </option>
                                <option value="contain" {{ old('banner_fit') === 'contain' ? 'selected' : '' }}>
                                    Contain - seluruh gambar terlihat
                                </option>
                            </select>
                            <small class="ibex-help">
                                Gambar tidak akan diregangkan. Cover dapat memotong bagian gambar.
                            </small>
                        </div>

                        <div class="ibex-field">
                            <label for="banner_position">Posisi gambar</label>
                            <select name="banner_position" id="banner_position" class="ibex-input">
                                <option value="center" {{ old('banner_position', 'center') === 'center' ? 'selected' : '' }}>Tengah</option>
                                <option value="left" {{ old('banner_position') === 'left' ? 'selected' : '' }}>Kiri</option>
                                <option value="right" {{ old('banner_position') === 'right' ? 'selected' : '' }}>Kanan</option>
                                <option value="top" {{ old('banner_position') === 'top' ? 'selected' : '' }}>Atas</option>
                                <option value="bottom" {{ old('banner_position') === 'bottom' ? 'selected' : '' }}>Bawah</option>
                            </select>
                        </div>

                    </div>
                </section>

                <section class="ibex-card">
                    <div class="ibex-card-heading">
                        <div class="ibex-heading-icon">☷</div>
                        <div>
                            <h2>Publishing</h2>
                            <p>Atur status dan navigasi halaman.</p>
                        </div>
                    </div>

                    <div class="ibex-card-body">

                        <div class="ibex-field">
                            <label for="status">Status halaman</label>
                            <select name="status" id="status" class="ibex-input" required>
                                <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ old('status') === '0' ? 'selected' : '' }}>Draft / Nonaktif</option>
                            </select>
                        </div>

                        <div class="ibex-field">
                            <label class="ibex-checkbox-label">
                                <input
                                    type="checkbox"
                                    name="show_in_nav"
                                    value="1"
                                    {{ old('show_in_nav') ? 'checked' : '' }}
                                >
                                <span>Tampilkan di sidebar informasi</span>
                            </label>
                            <small class="ibex-help">
                                Halaman khusus otomatis tetap menggunakan navigasi lama.
                            </small>
                        </div>

                        <div class="ibex-field">
                            <label for="sort_order">Urutan tampilan</label>
                            <input
                                type="number"
                                name="sort_order"
                                id="sort_order"
                                min="0"
                                value="{{ old('sort_order', 0) }}"
                                class="ibex-input"
                                required
                            >
                            <small class="ibex-help">
                                Angka lebih kecil akan ditampilkan lebih dahulu.
                            </small>
                            @error('sort_order')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </section>

                <section class="ibex-card ibex-save-card">
                    <h2>Simpan halaman</h2>
                    <p>Periksa kembali data sebelum menyimpan.</p>

                    <button type="submit" class="ibex-submit-button">
                        ✓ &nbsp; Simpan Halaman
                    </button>

                    <a href="{{ route('admin.information-pages.index') }}" class="ibex-cancel-link">
                        Batal
                    </a>
                </section>

            </aside>
        </div>
    </form>
</div>

<style>
.ibex-information-create{max-width:1440px;margin:0 auto;padding:26px 28px 44px;color:#151923}
.ibex-page-heading{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:28px}
.ibex-breadcrumb{display:flex;align-items:center;gap:12px;color:#8290a3;font-size:12px;margin-bottom:12px}
.ibex-breadcrumb strong{font-weight:500;color:#667085}
.ibex-page-heading h1{font-size:27px;margin:0 0 9px;font-weight:750;color:#111827}
.ibex-page-heading p{margin:0;color:#778397;font-size:13px}
.ibex-back-link{display:inline-flex;align-items:center;gap:10px;padding:12px 20px;border:1px solid #d9dee7;border-radius:9px;background:#fff;color:#344054;text-decoration:none;font-size:13px}
.ibex-form-grid{display:grid;grid-template-columns:minmax(0,1.8fr) minmax(280px,.9fr);gap:22px;align-items:start}
.ibex-side-column{display:grid;gap:20px}
.ibex-card{background:#fff;border:1px solid #e0e4eb;border-radius:15px;box-shadow:0 5px 20px rgba(16,24,40,.035);overflow:hidden}
.ibex-card-heading{display:flex;align-items:center;gap:13px;padding:20px 22px;border-bottom:1px solid #e9edf2}
.ibex-heading-icon{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;background:#fff0f1;color:#ef233c;font-size:20px;flex:0 0 auto}
.ibex-card-heading h2,.ibex-save-card h2{font-size:14px;font-weight:750;margin:0 0 5px;color:#161b26}
.ibex-card-heading p,.ibex-save-card p{font-size:11px;line-height:1.6;color:#8490a2;margin:0}
.ibex-card-body{padding:24px 22px}
.ibex-field{margin-bottom:24px}
.ibex-field:last-child{margin-bottom:0}
.ibex-field label{display:block;font-size:12px;font-weight:650;color:#202938;margin-bottom:10px}
.ibex-field label span{color:#ef233c}
.ibex-input{display:block;width:100%;min-height:45px;padding:11px 13px;border:1px solid #d8dee8;border-radius:9px;background:#fff;color:#263142;font:inherit;font-size:13px;outline:none;box-sizing:border-box}
.ibex-input:focus{border-color:#ef233c;box-shadow:0 0 0 3px rgba(239,35,60,.09)}
.ibex-textarea{resize:vertical;min-height:90px}
.ibex-help{display:block;margin-top:8px;color:#8994a5;font-size:10px;line-height:1.6}
.ibex-error{display:block;margin-top:6px;color:#d92d20;font-size:11px}
.ibex-slug-wrapper{display:flex;align-items:center;gap:8px}
.ibex-slug-wrapper>span{font-size:11px;color:#8994a5;white-space:nowrap}
.ibex-slug-wrapper input{min-width:0}
.ibex-divider{height:1px;background:#edf0f4;margin:25px 0}
.ibex-selected-page{padding:14px;border:1px solid #ffd5d9;border-radius:10px;background:#fff7f7;margin-bottom:22px}
.ibex-selected-page strong,.ibex-selected-page span{display:block}
.ibex-selected-page strong{font-size:12px;margin-bottom:5px}
.ibex-selected-page span{font-size:11px;color:#7d8796}
.ibex-selected-page code{color:#c81e32}
.ibex-editor-toolbar{display:flex;align-items:center;gap:7px;flex-wrap:wrap;padding:10px;border:1px solid #dce2eb;border-bottom:0;border-radius:10px 10px 0 0;background:#f8fafc}
.ibex-editor-toolbar button{min-width:34px;height:33px;padding:0 10px;border:1px solid #d9e0ea;border-radius:7px;background:#fff;color:#263142;font-size:12px;cursor:pointer}
.ibex-editor-toolbar button:hover{border-color:#ef233c;color:#ef233c}
.ibex-editor-toolbar span{width:1px;height:22px;background:#dce2eb;margin:0 2px}
.ibex-editor{min-height:250px;padding:17px;border:1px solid #dce2eb;border-radius:0 0 10px 10px;color:#263142;font-size:13px;line-height:1.8;outline:none;overflow-wrap:anywhere}
.ibex-editor:focus{border-color:#ef233c;box-shadow:0 0 0 3px rgba(239,35,60,.06)}
.ibex-editor:empty:before{content:attr(data-placeholder);color:#a0a9b8}
.ibex-checkbox-label{display:flex!important;align-items:center;gap:10px;cursor:pointer}
.ibex-checkbox-label input{width:17px;height:17px;accent-color:#ef233c}
.ibex-checkbox-label span{font-size:12px;color:#344054}
.ibex-save-card{padding:22px}
.ibex-save-card p{margin-bottom:18px}
.ibex-submit-button{width:100%;border:0;border-radius:9px;padding:14px 16px;background:#ef233c;color:#fff;font-size:12px;font-weight:700;cursor:pointer}
.ibex-submit-button:hover{background:#d91f35}
.ibex-cancel-link{display:block;text-align:center;margin-top:14px;text-decoration:none;color:#667085;font-size:12px}
.ibex-alert{padding:14px 17px;border-radius:10px;margin-bottom:20px;font-size:12px}
.ibex-alert-error{border:1px solid #fecdca;background:#fff5f4;color:#b42318}
.ibex-alert ul{margin:8px 0 0;padding-left:20px}
.ibex-alert li{margin:3px 0}
[hidden]{display:none!important}
@media(max-width:900px){.ibex-form-grid{grid-template-columns:1fr}}
@media(max-width:600px){.ibex-information-create{padding:18px 12px 30px}.ibex-page-heading{align-items:flex-start;flex-direction:column}.ibex-page-heading h1{font-size:23px}.ibex-card-heading{padding:16px}.ibex-card-body{padding:18px 16px}.ibex-slug-wrapper{align-items:flex-start;flex-direction:column}.ibex-slug-wrapper input{width:100%}}
</style>

<script>
(() => {
    const form = document.getElementById('informationCreateForm');
    const mode = document.getElementById('page_mode');
    const customFields = document.getElementById('customPageFields');
    const specialFields = document.getElementById('specialPageFields');
    const pageKey = document.getElementById('page_key');

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const descriptionInput = document.getElementById('description');

    const info = document.getElementById('selectedPageInfo');
    const selectedTitle = document.getElementById('selectedPageTitle');
    const selectedUrl = document.getElementById('selectedPageUrl');

    const editor = document.getElementById('contentEditor');
    const textarea = document.getElementById('content');

    function updateMode() {
        const special = mode.value === 'special';

        customFields.hidden = special;
        specialFields.hidden = !special;

        titleInput.disabled = special;
        slugInput.disabled = special;
        descriptionInput.disabled = special;

        pageKey.disabled = !special;

        titleInput.required = !special;
        slugInput.required = !special;

        updateSelectedPage();
    }

    function updateSelectedPage() {
        const option = pageKey.options[pageKey.selectedIndex];
        const selected = pageKey.value !== '';

        info.hidden = !selected;

        if (selected && option) {
            selectedTitle.textContent = option.dataset.title || option.textContent.trim();
            selectedUrl.textContent = option.dataset.url || '';
        }
    }

    mode.addEventListener('change', updateMode);
    pageKey.addEventListener('change', updateSelectedPage);

    // Membuat slug otomatis dari judul, selama slug belum diedit manual.
    let slugManuallyEdited = false;

    slugInput.addEventListener('input', () => {
        slugManuallyEdited = true;
    });

    titleInput.addEventListener('input', () => {
        if (slugManuallyEdited) return;

        slugInput.value = titleInput.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    });

    document.querySelectorAll('.ibex-editor-toolbar [data-command]').forEach(button => {
        button.addEventListener('click', () => {
            editor.focus();

            document.execCommand(
                button.dataset.command,
                false,
                button.dataset.value || null
            );
        });
    });

    document.getElementById('insertLinkButton').addEventListener('click', () => {
        const link = prompt('Masukkan URL tautan (contoh: https://ibexrainwear.com)');

        if (!link) return;

        editor.focus();
        document.execCommand('createLink', false, link);
    });

    document.getElementById('clearFormatButton').addEventListener('click', () => {
        editor.focus();
        document.execCommand('removeFormat', false, null);
    });

    form.addEventListener('submit', () => {
        textarea.value = editor.innerHTML.trim();
    });

    // Pulihkan pilihan mode jika validasi sebelumnya gagal.
    updateMode();
})();
</script>
@endsection
