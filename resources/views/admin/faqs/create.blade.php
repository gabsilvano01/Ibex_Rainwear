@extends('admin.layouts.app')

@section('title', 'Tambah FAQ')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.css">
@endpush

@section('content')
<div class="ibex-faq-form-page">

    {{-- HEADER --}}
    <div class="ibex-faq-form-header">
        <div>
            <div class="ibex-faq-form-breadcrumb">
                <span>Content Management</span>
                <span>/</span>
                <span>FAQ</span>
                <span>/</span>
                <strong>Tambah FAQ</strong>
            </div>

            <div class="ibex-faq-title-row">
                <div class="ibex-faq-title-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                </div>
                <div>
                    <h1>Tambah FAQ</h1>
                    <p>Buat pertanyaan dan jawaban baru untuk pelanggan IBEX Rainwear.</p>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.faqs.index') }}" class="ibex-faq-back-button">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
                <path d="M9 12h12"/>
            </svg>
            Kembali ke FAQ
        </a>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="ibex-faq-validation-alert" role="alert">
            <div class="ibex-faq-validation-icon">!</div>
            <div>
                <strong>Periksa kembali data yang dimasukkan</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- MAIN LAYOUT --}}
    <div class="ibex-faq-form-layout">

        {{-- LEFT: FORM --}}
        <section class="ibex-faq-form-card">

            <div class="ibex-faq-card-header">
                <div>
                    <span class="ibex-faq-section-eyebrow">FAQ CONTENT</span>
                    <h2>Informasi Pertanyaan</h2>
                    <p>Isi informasi FAQ dengan jelas dan mudah dipahami.</p>
                </div>
                <span class="ibex-faq-required-note">
                    <span>*</span> Wajib diisi
                </span>
            </div>

            <form
                action="{{ route('admin.faqs.store') }}"
                method="POST"
                id="ibexFaqCreateForm"
            >
                @csrf

                <div class="ibex-faq-form-body">

                    {{-- QUESTION --}}
                    <div class="ibex-faq-field">
                        <label for="question">
                            Pertanyaan
                            <span class="ibex-faq-required">*</span>
                        </label>

                        <p class="ibex-faq-field-help">
                            Gunakan pertanyaan yang biasa diajukan pelanggan.
                        </p>

                        <input
                            type="text"
                            id="question"
                            name="question"
                            value="{{ old('question') }}"
                            maxlength="500"
                            placeholder="Contoh: Bagaimana cara melakukan pemesanan?"
                            required
                            autofocus
                            aria-describedby="questionHelp"
                        >

                        <div class="ibex-faq-input-footer">
                            <span id="questionHelp">Maksimal 500 karakter.</span>
                            <span><b id="questionCount">{{ strlen(old('question', '')) }}</b>/500</span>
                        </div>

                        @error('question')
                            <span class="ibex-faq-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- ANSWER --}}
                    <div class="ibex-faq-field">
                        <label for="answer">
                            Jawaban
                            <span class="ibex-faq-required">*</span>
                        </label>

                        <p class="ibex-faq-field-help">
                            Tulis jawaban yang informatif dan mudah dimengerti pelanggan.
                        </p>

                        <input
                            type="hidden"
                            id="answer"
                            name="answer"
                            value="{{ old('answer') }}"
                        >

                        <div class="ibex-faq-editor">
                            <div class="ibex-faq-editor-toolbar" role="toolbar" aria-label="Pemformatan jawaban FAQ">
                                <button type="button" data-trix-attribute="bold" title="Tebal" aria-label="Tebal"><strong>B</strong></button>
                                <button type="button" data-trix-attribute="italic" title="Miring" aria-label="Miring"><em>I</em></button>
                                <button type="button" data-trix-attribute="underline" title="Garis bawah" aria-label="Garis bawah"><u>U</u></button>
                                <span class="ibex-faq-editor-separator"></span>
                                <button type="button" data-trix-attribute="heading1" title="Heading" aria-label="Heading">H</button>
                                <button type="button" data-trix-attribute="bulletList" title="Daftar bullet" aria-label="Daftar bullet">• List</button>
                                <button type="button" data-trix-attribute="numberList" title="Daftar angka" aria-label="Daftar angka">1. List</button>
                                <button type="button" data-trix-attribute="quote" title="Kutipan" aria-label="Kutipan">“ ”</button>
                                <span class="ibex-faq-editor-separator"></span>
                                <button type="button" id="faqInsertLink" title="Tambah tautan" aria-label="Tambah tautan">Link</button>
                                <button type="button" id="faqUploadImageButton" title="Unggah gambar" aria-label="Unggah gambar">Foto</button>
                                <input type="file" id="faqAnswerImage" accept="image/png,image/jpeg,image/webp,image/gif" hidden>
                            </div>
                            <input type="hidden" id="faqAnswerInitial" value="{{ old('answer') }}">
                            <trix-editor
                                id="answerEditor"
                                input="answer"
                                class="ibex-faq-trix-editor"
                                placeholder="Tuliskan jawaban untuk pertanyaan ini..."
                            ></trix-editor>
                            <div class="ibex-faq-editor-footer">
                                <span>Gunakan toolbar untuk memformat teks atau menambahkan gambar.</span>
                                <span id="faqEditorStatus" role="status"></span>
                            </div>
                        </div>

                        @error('answer')
                            <span class="ibex-faq-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- CATEGORY --}}
                    <div class="ibex-faq-field">
                        <label for="category">
                            Kategori
                            <span class="ibex-faq-required">*</span>
                        </label>

                        <p class="ibex-faq-field-help">
                            Pilih kategori yang paling sesuai dengan pertanyaan.
                        </p>

                        <div class="ibex-faq-select-wrap">
                            <select id="category" name="category" required>
                                <option value="">Pilih kategori FAQ</option>

                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category }}"
                                        {{ old('category', 'others') === $category ? 'selected' : '' }}
                                    >
                                        {{ ucfirst($category) }}
                                    </option>
                                @endforeach
                            </select>

                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>
                        </div>

                        @error('category')
                            <span class="ibex-faq-field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- STATUS AND ORDER --}}
                    <div class="ibex-faq-two-column">

                        <div class="ibex-faq-field">
                            <label for="status">
                                Status FAQ
                                <span class="ibex-faq-required">*</span>
                            </label>

                            <p class="ibex-faq-field-help">
                                Tentukan apakah FAQ dapat ditampilkan.
                            </p>

                            <div class="ibex-faq-select-wrap">
                                <select id="status" name="status" required>
                                    <option
                                        value="1"
                                        {{ old('status', '1') === '1' ? 'selected' : '' }}
                                    >
                                        Aktif
                                    </option>
                                    <option
                                        value="0"
                                        {{ old('status') === '0' ? 'selected' : '' }}
                                    >
                                        Nonaktif
                                    </option>
                                </select>

                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </div>

                            @error('status')
                                <span class="ibex-faq-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="ibex-faq-field">
                            <label for="sort_order">Urutan Tampilan</label>

                            <p class="ibex-faq-field-help">
                                Angka lebih kecil diprioritaskan lebih awal.
                            </p>

                            <input
                                type="number"
                                id="sort_order"
                                name="sort_order"
                                value="{{ old('sort_order', 0) }}"
                                min="0"
                                placeholder="0"
                            >

                            @error('sort_order')
                                <span class="ibex-faq-field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- FORM FOOTER --}}
                <div class="ibex-faq-form-footer">
                    <a
                        href="{{ route('admin.faqs.index') }}"
                        class="ibex-faq-cancel-button"
                    >
                        Batal
                    </a>

                    <button type="submit" class="ibex-faq-save-button">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                            <path d="M17 21v-8H7v8M7 3v5h8"/>
                        </svg>
                        Simpan FAQ
                    </button>
                </div>
            </form>
        </section>

        {{-- RIGHT: INFORMATION PANEL --}}
        <aside class="ibex-faq-side-column">

            <section class="ibex-faq-side-card ibex-faq-preview-card">
                <div class="ibex-faq-side-card-heading">
                    <div class="ibex-faq-side-heading-icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Pratinjau FAQ</h3>
                        <p>Gambaran pertanyaan yang dibuat</p>
                    </div>
                </div>

                <div class="ibex-faq-preview-content">
                    <span class="ibex-faq-preview-label">PERTANYAAN</span>
                    <h4 id="faqQuestionPreview">
                        {{ old('question') ?: 'Pertanyaan FAQ akan muncul di sini' }}
                    </h4>

                    <div class="ibex-faq-preview-divider"></div>

                    <span class="ibex-faq-preview-label">JAWABAN</span>
                    <p id="faqAnswerPreview">
                        {{ old('answer') ?: 'Pratinjau jawaban akan muncul di sini setelah kamu mulai mengetik.' }}
                    </p>

                    <div class="ibex-faq-preview-meta">
                        <span class="ibex-faq-preview-category" id="faqCategoryPreview">
                            {{ ucfirst(old('category', 'Kategori')) }}
                        </span>
                        <span class="ibex-faq-preview-status" id="faqStatusPreview">
                            <span></span> Aktif
                        </span>
                    </div>
                </div>
            </section>

            <section class="ibex-faq-side-card">
                <div class="ibex-faq-side-card-heading">
                    <div class="ibex-faq-side-heading-icon ibex-faq-icon-neutral">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 11v5m0-8h.01"/>
                        </svg>
                    </div>
                    <div>
                        <h3>Panduan Pengisian</h3>
                        <p>Tips untuk FAQ yang baik</p>
                    </div>
                </div>

                <ul class="ibex-faq-guidelines">
                    <li>
                        <span class="ibex-faq-guideline-check">1</span>
                        <div>
                            <strong>Gunakan pertanyaan yang jelas</strong>
                            <p>Tulis sesuai dengan hal yang benar-benar ingin diketahui pelanggan.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ibex-faq-guideline-check">2</span>
                        <div>
                            <strong>Berikan jawaban langsung</strong>
                            <p>Gunakan informasi yang akurat, ringkas, dan mudah dipahami.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ibex-faq-guideline-check">3</span>
                        <div>
                            <strong>Pilih kategori yang tepat</strong>
                            <p>Kategori membantu pengelompokan pertanyaan FAQ.</p>
                        </div>
                    </li>
                    <li>
                        <span class="ibex-faq-guideline-check">4</span>
                        <div>
                            <strong>Periksa status sebelum menyimpan</strong>
                            <p>FAQ nonaktif tidak dimaksudkan untuk ditampilkan kepada pelanggan.</p>
                        </div>
                    </li>
                </ul>
            </section>

            <section class="ibex-faq-side-card ibex-faq-status-note">
                <div class="ibex-faq-status-note-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>
                </div>
                <div>
                    <h3>Konten dikelola admin</h3>
                    <p>
                        Perubahan FAQ disimpan melalui sistem admin. Pastikan jawaban
                        sudah benar sebelum menyimpannya.
                    </p>
                </div>
            </section>

        </aside>
    </div>
</div>

<style>
/* =========================================================
   IBEX RAINWEAR — FAQ CREATE
========================================================= */

.ibex-faq-form-page {
    --if-red: #a60000;
    --if-red-dark: #850000;
    --if-text: #202124;
    --if-muted: #777b84;
    --if-border: #e8e8ec;
    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 8px 4px 38px;
    color: var(--if-text);
    font-family: inherit;
    box-sizing: border-box;
}

.ibex-faq-form-page *,
.ibex-faq-form-page *::before,
.ibex-faq-form-page *::after {
    box-sizing: border-box;
}

.ibex-faq-form-page svg {
    width: 19px;
    height: 19px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* HEADER */

.ibex-faq-form-page .ibex-faq-form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 26px;
}

.ibex-faq-form-page .ibex-faq-form-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 14px;
    color: #93959c;
    font-size: 10px;
    font-weight: 600;
}

.ibex-faq-form-page .ibex-faq-form-breadcrumb strong {
    color: var(--if-red);
    font-weight: 700;
}

.ibex-faq-form-page .ibex-faq-title-row {
    display: flex;
    align-items: center;
    gap: 14px;
}

.ibex-faq-form-page .ibex-faq-title-icon {
    display: flex;
    flex: 0 0 47px;
    align-items: center;
    justify-content: center;
    width: 47px;
    height: 47px;
    border: 1px solid #f0dada;
    border-radius: 12px;
    background: #fff2f2;
    color: var(--if-red);
}

.ibex-faq-form-page .ibex-faq-title-icon svg {
    width: 22px;
    height: 22px;
}

.ibex-faq-form-page .ibex-faq-title-row h1 {
    margin: 0;
    color: #1d1e22;
    font-size: clamp(24px, 2vw, 30px);
    font-weight: 750;
    line-height: 1.25;
    letter-spacing: -.6px;
}

.ibex-faq-form-page .ibex-faq-title-row p {
    margin: 7px 0 0;
    color: var(--if-muted);
    font-size: 12px;
    line-height: 1.7;
}

.ibex-faq-form-page .ibex-faq-back-button {
    display: inline-flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 40px;
    padding: 0 13px;
    border: 1px solid #e0e0e4;
    border-radius: 8px;
    background: #fff;
    color: #555861;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: border-color .2s ease, background .2s ease;
}

.ibex-faq-form-page .ibex-faq-back-button svg {
    width: 16px;
    height: 16px;
}

.ibex-faq-form-page .ibex-faq-back-button:hover {
    border-color: #c9c9ce;
    background: #f8f8f9;
    color: #202124;
}

/* VALIDATION */

.ibex-faq-form-page .ibex-faq-validation-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 20px;
    padding: 15px 17px;
    border: 1px solid #efcccc;
    border-radius: 10px;
    background: #fff6f6;
    color: #8f2020;
}

.ibex-faq-form-page .ibex-faq-validation-icon {
    display: flex;
    flex: 0 0 27px;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    border-radius: 50%;
    background: #f9e0e0;
    font-size: 13px;
    font-weight: 800;
}

.ibex-faq-form-page .ibex-faq-validation-alert strong {
    display: block;
    margin: 3px 0 7px;
    font-size: 12px;
}

.ibex-faq-form-page .ibex-faq-validation-alert ul {
    margin: 0;
    padding-left: 17px;
}

.ibex-faq-form-page .ibex-faq-validation-alert li {
    margin-top: 4px;
    font-size: 11px;
    line-height: 1.6;
}

/* FORM LAYOUT */

.ibex-faq-form-page .ibex-faq-form-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.75fr) minmax(270px, .85fr);
    align-items: start;
    gap: 20px;
}

.ibex-faq-form-page .ibex-faq-form-card,
.ibex-faq-form-page .ibex-faq-side-card {
    min-width: 0;
    border: 1px solid var(--if-border);
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 4px 17px rgba(18, 18, 18, .025);
}

.ibex-faq-form-page .ibex-faq-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 15px;
    padding: 23px 25px 20px;
    border-bottom: 1px solid #ededf0;
}

.ibex-faq-form-page .ibex-faq-section-eyebrow {
    display: block;
    margin-bottom: 7px;
    color: var(--if-red);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.3px;
}

.ibex-faq-form-page .ibex-faq-card-header h2 {
    margin: 0;
    color: #26272b;
    font-size: 16px;
    font-weight: 750;
    letter-spacing: -.2px;
}

.ibex-faq-form-page .ibex-faq-card-header p {
    margin: 7px 0 0;
    color: #858790;
    font-size: 10px;
    line-height: 1.7;
}

.ibex-faq-form-page .ibex-faq-required-note {
    flex-shrink: 0;
    padding-top: 3px;
    color: #858790;
    font-size: 10px;
}

.ibex-faq-form-page .ibex-faq-required-note span,
.ibex-faq-form-page .ibex-faq-required {
    color: var(--if-red);
}

.ibex-faq-form-page .ibex-faq-form-body {
    padding: 24px 25px 7px;
}

/* FIELDS */

.ibex-faq-form-page .ibex-faq-field {
    min-width: 0;
    margin-bottom: 23px;
}

.ibex-faq-form-page .ibex-faq-field label {
    display: block;
    margin-bottom: 7px;
    color: #303136;
    font-size: 11px;
    font-weight: 750;
}

.ibex-faq-form-page .ibex-faq-required {
    margin-left: 2px;
}

.ibex-faq-form-page .ibex-faq-field-help {
    margin: -1px 0 10px;
    color: #90929a;
    font-size: 10px;
    line-height: 1.6;
}

.ibex-faq-form-page .ibex-faq-field input,
.ibex-faq-form-page .ibex-faq-field textarea,
.ibex-faq-form-page .ibex-faq-field select {
    display: block;
    width: 100%;
    max-width: 100%;
    border: 1px solid #dedfe4;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #292a2f;
    font-family: inherit;
    font-size: 11px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.ibex-faq-form-page .ibex-faq-field input,
.ibex-faq-form-page .ibex-faq-field select {
    height: 43px;
    padding: 0 12px;
}

.ibex-faq-form-page .ibex-faq-field textarea {
    min-height: 175px;
    padding: 12px 13px;
    resize: vertical;
    line-height: 1.8;
}

.ibex-faq-form-page .ibex-faq-field input::placeholder,
.ibex-faq-form-page .ibex-faq-field textarea::placeholder {
    color: #adafb6;
}

.ibex-faq-form-page .ibex-faq-field input:focus,
.ibex-faq-form-page .ibex-faq-field textarea:focus,
.ibex-faq-form-page .ibex-faq-field select:focus {
    border-color: var(--if-red);
    box-shadow: 0 0 0 3px rgba(166, 0, 0, .065);
}

.ibex-faq-form-page .ibex-faq-input-footer {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 7px;
    color: #999ba2;
    font-size: 9px;
}

.ibex-faq-form-page .ibex-faq-input-footer b {
    color: #696b73;
    font-weight: 700;
}

.ibex-faq-form-page .ibex-faq-select-wrap {
    position: relative;
}

.ibex-faq-form-page .ibex-faq-select-wrap select {
    appearance: none;
    padding-right: 37px;
    cursor: pointer;
}

.ibex-faq-form-page .ibex-faq-select-wrap > svg {
    position: absolute;
    top: 50%;
    right: 12px;
    width: 15px;
    height: 15px;
    color: #92949c;
    pointer-events: none;
    transform: translateY(-50%);
}

.ibex-faq-form-page .ibex-faq-field-error {
    display: block;
    margin-top: 7px;
    color: #b42323;
    font-size: 10px;
    line-height: 1.6;
}

/* TWO COLUMNS */

.ibex-faq-form-page .ibex-faq-two-column {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 17px;
}

/* FORM FOOTER */

.ibex-faq-form-page .ibex-faq-form-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 25px;
    border-top: 1px solid #ededf0;
    background: #fcfcfd;
    border-radius: 0 0 12px 12px;
}

.ibex-faq-form-page .ibex-faq-cancel-button,
.ibex-faq-form-page .ibex-faq-save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-width: 110px;
    min-height: 41px;
    padding: 0 15px;
    border: 1px solid;
    border-radius: 8px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 750;
    text-decoration: none;
    cursor: pointer;
    transition: background .2s ease, border-color .2s ease, transform .2s ease;
}

.ibex-faq-form-page .ibex-faq-cancel-button {
    border-color: #dedfe3;
    background: #fff;
    color: #5c5e66;
}

.ibex-faq-form-page .ibex-faq-cancel-button:hover {
    border-color: #c8c9ce;
    background: #f7f7f8;
}

.ibex-faq-form-page .ibex-faq-save-button {
    border-color: var(--if-red);
    background: var(--if-red);
    color: #fff;
}

.ibex-faq-form-page .ibex-faq-save-button svg {
    width: 16px;
    height: 16px;
}

.ibex-faq-form-page .ibex-faq-save-button:hover {
    transform: translateY(-1px);
    border-color: var(--if-red-dark);
    background: var(--if-red-dark);
}

/* RIGHT PANEL */

.ibex-faq-form-page .ibex-faq-side-column {
    display: flex;
    flex-direction: column;
    gap: 17px;
    min-width: 0;
}

.ibex-faq-form-page .ibex-faq-side-card {
    padding: 19px;
}

.ibex-faq-form-page .ibex-faq-side-card-heading {
    display: flex;
    align-items: center;
    gap: 11px;
    padding-bottom: 16px;
    border-bottom: 1px solid #efeff2;
}

.ibex-faq-form-page .ibex-faq-side-heading-icon {
    display: flex;
    flex: 0 0 37px;
    align-items: center;
    justify-content: center;
    width: 37px;
    height: 37px;
    border-radius: 10px;
    background: #fff0f0;
    color: var(--if-red);
}

.ibex-faq-form-page .ibex-faq-side-heading-icon svg {
    width: 18px;
    height: 18px;
}

.ibex-faq-form-page .ibex-faq-icon-neutral {
    background: #f2f3f5;
    color: #61636b;
}

.ibex-faq-form-page .ibex-faq-side-card-heading h3 {
    margin: 0;
    color: #303136;
    font-size: 12px;
    font-weight: 750;
}

.ibex-faq-form-page .ibex-faq-side-card-heading p {
    margin: 5px 0 0;
    color: #92949b;
    font-size: 9px;
    line-height: 1.5;
}

/* LIVE PREVIEW */

.ibex-faq-form-page .ibex-faq-preview-content {
    padding-top: 17px;
}

.ibex-faq-form-page .ibex-faq-preview-label {
    display: block;
    margin-bottom: 7px;
    color: #9698a0;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1px;
}

.ibex-faq-form-page .ibex-faq-preview-content h4 {
    margin: 0;
    color: #292a2f;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.ibex-faq-form-page .ibex-faq-preview-divider {
    height: 1px;
    margin: 16px 0;
    background: #efeff2;
}

.ibex-faq-form-page .ibex-faq-preview-content > p {
    margin: 0;
    color: #777a83;
    font-size: 10px;
    line-height: 1.9;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.ibex-faq-form-page .ibex-faq-preview-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 18px;
    padding-top: 13px;
    border-top: 1px solid #efeff2;
}

.ibex-faq-form-page .ibex-faq-preview-category {
    display: inline-flex;
    align-items: center;
    min-height: 25px;
    padding: 0 9px;
    border: 1px solid #ededf0;
    border-radius: 6px;
    background: #fafafa;
    color: #666871;
    font-size: 9px;
    font-weight: 700;
}

.ibex-faq-form-page .ibex-faq-preview-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #238246;
    font-size: 9px;
    font-weight: 700;
}

.ibex-faq-form-page .ibex-faq-preview-status > span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #2b9b50;
}

/* GUIDELINES */

.ibex-faq-form-page .ibex-faq-guidelines {
    display: flex;
    flex-direction: column;
    gap: 18px;
    margin: 19px 0 0;
    padding: 0;
    list-style: none;
}

.ibex-faq-form-page .ibex-faq-guidelines li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.ibex-faq-form-page .ibex-faq-guideline-check {
    display: flex;
    flex: 0 0 25px;
    align-items: center;
    justify-content: center;
    width: 25px;
    height: 25px;
    border: 1px solid #f0dada;
    border-radius: 7px;
    background: #fff4f4;
    color: var(--if-red);
    font-size: 10px;
    font-weight: 800;
}

.ibex-faq-form-page .ibex-faq-guidelines strong {
    display: block;
    margin: 2px 0 5px;
    color: #41434a;
    font-size: 10px;
    font-weight: 750;
    line-height: 1.5;
}

.ibex-faq-form-page .ibex-faq-guidelines p {
    margin: 0;
    color: #898b93;
    font-size: 9px;
    line-height: 1.8;
}

/* SIDE NOTE */

.ibex-faq-form-page .ibex-faq-status-note {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    border-color: #f0dada;
    background: #fffafa;
}

.ibex-faq-form-page .ibex-faq-status-note-icon {
    display: flex;
    flex: 0 0 30px;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #fff0f0;
    color: var(--if-red);
}

.ibex-faq-form-page .ibex-faq-status-note-icon svg {
    width: 16px;
    height: 16px;
}

.ibex-faq-form-page .ibex-faq-status-note h3 {
    margin: 1px 0 6px;
    color: #4b3030;
    font-size: 10px;
    font-weight: 750;
}

.ibex-faq-form-page .ibex-faq-status-note p {
    margin: 0;
    color: #8d7777;
    font-size: 9px;
    line-height: 1.8;
}

/* FOCUS */

.ibex-faq-form-page a:focus-visible,
.ibex-faq-form-page button:focus-visible,
.ibex-faq-form-page input:focus-visible,
.ibex-faq-form-page select:focus-visible,
.ibex-faq-form-page textarea:focus-visible {
    outline: 3px solid rgba(166, 0, 0, .2);
    outline-offset: 2px;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .ibex-faq-form-page .ibex-faq-form-layout {
        grid-template-columns: minmax(0, 1.4fr) minmax(245px, .9fr);
        gap: 14px;
    }

    .ibex-faq-form-page .ibex-faq-card-header,
    .ibex-faq-form-page .ibex-faq-form-body {
        padding-right: 19px;
        padding-left: 19px;
    }

    .ibex-faq-form-page .ibex-faq-form-footer {
        padding-right: 19px;
        padding-left: 19px;
    }
}

@media (max-width: 850px) {
    .ibex-faq-form-page .ibex-faq-form-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .ibex-faq-form-page .ibex-faq-side-column {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }

    .ibex-faq-form-page .ibex-faq-status-note {
        grid-column: 1 / -1;
    }
}

@media (max-width: 600px) {
    .ibex-faq-form-page .ibex-faq-form-header {
        align-items: stretch;
        flex-direction: column;
        gap: 17px;
    }

    .ibex-faq-form-page .ibex-faq-back-button {
        align-self: flex-start;
    }

    .ibex-faq-form-page .ibex-faq-title-row {
        align-items: flex-start;
    }

    .ibex-faq-form-page .ibex-faq-title-icon {
        flex-basis: 39px;
        width: 39px;
        height: 39px;
    }

    .ibex-faq-form-page .ibex-faq-title-row h1 {
        font-size: 24px;
    }

    .ibex-faq-form-page .ibex-faq-card-header {
        flex-direction: column;
        padding: 20px 17px;
    }

    .ibex-faq-form-page .ibex-faq-form-body {
        padding: 20px 17px 4px;
    }

    .ibex-faq-form-page .ibex-faq-two-column {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }

    .ibex-faq-form-page .ibex-faq-form-footer {
        flex-direction: column-reverse;
        padding: 16px 17px;
    }

    .ibex-faq-form-page .ibex-faq-cancel-button,
    .ibex-faq-form-page .ibex-faq-save-button {
        width: 100%;
    }

    .ibex-faq-form-page .ibex-faq-side-column {
        grid-template-columns: minmax(0, 1fr);
    }

    .ibex-faq-form-page .ibex-faq-status-note {
        grid-column: auto;
    }
}

/* RICH TEXT EDITOR - tambahan; seluruh CSS desain asli tetap dipertahankan */
.ibex-faq-form-page .ibex-faq-editor {
    overflow: hidden;
    border: 1px solid #dedfe4;
    border-radius: 8px;
    background: #fff;
}
.ibex-faq-form-page .ibex-faq-editor:focus-within {
    border-color: var(--if-red);
    box-shadow: 0 0 0 3px rgba(166, 0, 0, .065);
}
.ibex-faq-form-page .ibex-faq-editor-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
    padding: 9px 10px;
    border-bottom: 1px solid #e8e8ec;
    background: #fafafb;
}
.ibex-faq-form-page .ibex-faq-editor-toolbar button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 31px;
    min-height: 30px;
    padding: 0 8px;
    border: 1px solid transparent;
    border-radius: 5px;
    background: transparent;
    color: #454750;
    font: inherit;
    font-size: 11px;
    cursor: pointer;
}
.ibex-faq-form-page .ibex-faq-editor-toolbar button:hover,
.ibex-faq-form-page .ibex-faq-editor-toolbar button:focus-visible {
    border-color: #efcccc;
    outline: none;
    background: #fff0f0;
    color: var(--if-red);
}
.ibex-faq-form-page .ibex-faq-editor-separator {
    width: 1px;
    height: 22px;
    margin: 0 3px;
    background: #dedfe4;
}
.ibex-faq-form-page trix-toolbar { display: none !important; }
.ibex-faq-form-page trix-editor.ibex-faq-trix-editor {
    display: block;
    min-height: 220px;
    max-height: 600px;
    overflow-y: auto;
    padding: 13px 14px;
    border: 0;
    outline: none;
    color: #292a2f;
    font-family: inherit;
    font-size: 12px;
    line-height: 1.8;
}
.ibex-faq-form-page trix-editor.ibex-faq-trix-editor:empty:not(:focus)::before {
    color: #adafb6;
}
.ibex-faq-form-page trix-editor img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
}
.ibex-faq-form-page .ibex-faq-editor-footer {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
    padding: 8px 12px;
    border-top: 1px solid #ededf0;
    background: #fcfcfd;
    color: #90929a;
    font-size: 9px;
}
.ibex-faq-form-page #faqEditorStatus { color: var(--if-red); }
.ibex-faq-form-page .ibex-faq-preview-content .faq-preview-html {
    color: #777a83;
    font-size: 10px;
    line-height: 1.9;
    overflow-wrap: anywhere;
}
.ibex-faq-form-page .faq-preview-html p { margin: 0 0 8px; }
.ibex-faq-form-page .faq-preview-html ul,
.ibex-faq-form-page .faq-preview-html ol { padding-left: 20px; margin: 6px 0; }
.ibex-faq-form-page .faq-preview-html img { max-width: 100%; height: auto; border-radius: 5px; }

</style>

<script src="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const questionInput = document.getElementById('question');
    const answerInput = document.getElementById('answer');
    const answerEditor = document.getElementById('answerEditor');
    const categoryInput = document.getElementById('category');
    const statusInput = document.getElementById('status');
    const questionPreview = document.getElementById('faqQuestionPreview');
    const answerPreview = document.getElementById('faqAnswerPreview');
    const categoryPreview = document.getElementById('faqCategoryPreview');
    const statusPreview = document.getElementById('faqStatusPreview');
    const questionCount = document.getElementById('questionCount');
    const imageInput = document.getElementById('faqAnswerImage');
    const imageButton = document.getElementById('faqUploadImageButton');
    const linkButton = document.getElementById('faqInsertLink');
    const editorStatus = document.getElementById('faqEditorStatus');

    if (!questionInput || !answerInput || !answerEditor || !categoryInput || !statusInput) return;

    function updateQuestionPreview() {
        const value = questionInput.value.trim();
        questionPreview.textContent = value || 'Pertanyaan FAQ akan muncul di sini';
        if (questionCount) questionCount.textContent = questionInput.value.length;
    }

    function updateAnswerPreview() {
        const html = answerInput.value.trim();
        answerPreview.classList.add('faq-preview-html');
        if (html) {
            // Trix hanya menghasilkan markup pemformatan; jangan gunakan preview sebagai sumber data tepercaya.
            answerPreview.innerHTML = html;
        } else {
            answerPreview.textContent = 'Pratinjau jawaban akan muncul di sini setelah kamu mulai mengetik.';
        }
    }

    function updateCategoryPreview() {
        const selected = categoryInput.options[categoryInput.selectedIndex];
        categoryPreview.textContent = selected && selected.value ? selected.text.trim() : 'Kategori';
    }

    function updateStatusPreview() {
        const active = statusInput.value === '1';
        statusPreview.innerHTML = '';
        const dot = document.createElement('span');
        statusPreview.appendChild(dot);
        statusPreview.appendChild(document.createTextNode(active ? ' Aktif' : ' Nonaktif'));
        statusPreview.style.color = active ? '#238246' : '#777b84';
        dot.style.backgroundColor = active ? '#2b9b50' : '#92949b';
    }

    function updateEditorPreview() {
        answerInput.value = answerEditor.innerHTML;
        updateAnswerPreview();
    }

    // Muat jawaban lama/hasil validasi ke editor setelah komponen Trix siap.
    answerEditor.addEventListener('trix-initialize', function () {
        if (answerInput.value.trim()) {
            answerEditor.editor.loadHTML(answerInput.value);
        }
        updateEditorPreview();
    }, { once: true });

    // Tombol toolbar mengaktifkan atribut format Trix yang sesuai.
    document.querySelectorAll('.ibex-faq-editor-toolbar [data-trix-attribute]').forEach(function (button) {
        button.addEventListener('click', function () {
            answerEditor.focus();
            const attribute = button.getAttribute('data-trix-attribute');
            if (attribute) answerEditor.editor.activateAttribute(attribute);
        });
    });

    if (linkButton) {
        linkButton.addEventListener('click', function () {
            answerEditor.focus();
            const current = answerEditor.editor.getSelectedRange();
            if (current[0] === current[1]) {
                editorStatus.textContent = 'Pilih teks terlebih dahulu, lalu klik Link.';
                return;
            }
            const url = window.prompt('Masukkan URL tautan (contoh: https://ibexrainwear.com):');
            if (!url) return;
            if (!/^https?:\/\//i.test(url)) {
                editorStatus.textContent = 'URL harus diawali http:// atau https://.';
                return;
            }
            answerEditor.editor.activateAttribute('href', url);
            editorStatus.textContent = '';
        });
    }

    if (imageButton && imageInput) {
        imageButton.addEventListener('click', function () { imageInput.click(); });
        imageInput.addEventListener('change', async function () {
            const file = imageInput.files && imageInput.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                editorStatus.textContent = 'Ukuran gambar maksimal 5 MB.';
                imageInput.value = '';
                return;
            }
            const formData = new FormData();
            formData.append('image', file);
            editorStatus.textContent = 'Mengunggah gambar...';
            imageButton.disabled = true;
            try {
                const response = await fetch(@json(route('admin.faqs.upload-image')), {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token()),
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok || !data.url) {
                    throw new Error(data.message || 'Gambar gagal diunggah.');
                }
                const attachment = new Trix.Attachment({ contentType: file.type, filename: file.name, url: data.url });
                answerEditor.editor.insertAttachment(attachment);
                editorStatus.textContent = 'Gambar berhasil ditambahkan.';
                updateEditorPreview();
            } catch (error) {
                editorStatus.textContent = error.message || 'Gagal mengunggah gambar. Periksa koneksi dan route upload.';
            } finally {
                imageButton.disabled = false;
                imageInput.value = '';
            }
        });
    }

    const faqForm = document.getElementById('ibexFaqCreateForm');
    if (faqForm) {
        faqForm.addEventListener('submit', function () {
            answerInput.value = answerEditor.innerHTML;
        });
    }

    questionInput.addEventListener('input', updateQuestionPreview);
    answerEditor.addEventListener('trix-change', updateEditorPreview);
    categoryInput.addEventListener('change', updateCategoryPreview);
    statusInput.addEventListener('change', updateStatusPreview);

    updateQuestionPreview();
    updateCategoryPreview();
    updateStatusPreview();
    // Preview jawaban teks sebelum Trix selesai inisialisasi.
    if (answerInput.value.trim()) updateAnswerPreview();
});
</script>
@endsection