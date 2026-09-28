@extends('admin.layouts.app')

@section('content')

<div class="category-form-page">

    {{-- HEADER --}}
    <div class="page-header">

        <div>
            <div class="eyebrow">PRODUCT CATEGORIES</div>

            <h1>Tambah Kategori</h1>

            <p>
                Tambahkan kategori baru untuk produk IBEX Rainwear
            </p>
        </div>

        <a href="{{ route('admin.categories.index') }}"
           class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div class="alert-error">

            <i class="bi bi-exclamation-circle"></i>

            <div>
                <strong>Periksa kembali data.</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        </div>

    @endif


    {{-- FORM --}}
    <form action="{{ route('admin.categories.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-card">

            {{-- CATEGORY INFORMATION --}}
            <div class="form-section">

                <div class="section-heading">
                    <span>01</span>

                    <div>
                        <h3>Informasi Kategori</h3>
                        <p>Informasi utama kategori produk.</p>
                    </div>
                </div>


                <div class="form-grid">

                    {{-- NAME --}}
                    <div class="form-group full">

                        <label for="name">
                            Nama Kategori
                            <span>*</span>
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Raincoat"
                               required>

                    </div>


                    {{-- SLUG --}}
                    <div class="form-group">

                        <label for="slug">
                            Slug
                        </label>

                        <input type="text"
                               id="slug"
                               name="slug"
                               value="{{ old('slug') }}"
                               placeholder="raincoat">

                        <small>
                            Kosongkan jika ingin dibuat otomatis dari nama.
                        </small>

                    </div>


                    {{-- STATUS --}}
                    <div class="form-group">

                        <label for="status">
                            Status
                        </label>

                        <select id="status"
                                name="status">

                            <option value="1"
                                {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0"
                                {{ old('status') === '0' ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="form-group full">

                        <label for="description">
                            Deskripsi
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="5"
                                  placeholder="Deskripsi singkat mengenai kategori...">{{ old('description') }}</textarea>

                    </div>

                </div>

            </div>


            {{-- IMAGE --}}
            <div class="form-section">

                <div class="section-heading">
                    <span>02</span>

                    <div>
                        <h3>Gambar Kategori</h3>
                        <p>Gunakan gambar yang merepresentasikan kategori.</p>
                    </div>
                </div>


                <div class="upload-area">

                    <div class="upload-preview"
                         id="imagePreview">

                        <i class="bi bi-image"></i>

                        <span>
                            Preview
                        </span>

                    </div>


                    <div class="upload-content">

                        <label for="image"
                               class="upload-button">

                            <i class="bi bi-upload"></i>
                            Pilih Gambar

                        </label>

                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               hidden>

                        <p>
                            JPG, PNG atau WEBP · Maksimal 2MB
                        </p>

                    </div>

                </div>

            </div>


            {{-- ACTION --}}
            <div class="form-footer">

                <a href="{{ route('admin.categories.index') }}"
                   class="btn-cancel">
                    Batal
                </a>

                <button type="submit"
                        class="btn-save">
                    <i class="bi bi-check2"></i>
                    Simpan Kategori
                </button>

            </div>

        </div>

    </form>

</div>


<style>

/* ==================================================
   PAGE
================================================== */

.category-form-page {
    max-width: 950px;
    margin: 0 auto;
    padding: 10px 10px 50px;
    color: #161616;
}


/* ==================================================
   HEADER
================================================== */

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 25px;
    margin-bottom: 30px;
}

.eyebrow {
    font-size: 10px;
    letter-spacing: 2.2px;
    font-weight: 600;
    color: #999;
    margin-bottom: 7px;
}

.page-header h1 {
    margin: 0;
    font-size: 25px;
    font-weight: 600;
    letter-spacing: -.4px;
}

.page-header p {
    margin: 7px 0 0;
    font-size: 13px;
    color: #999;
}


/* ==================================================
   BUTTON BACK
================================================== */

.btn-back {
    height: 36px;
    padding: 0 14px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border: 1px solid #e7e7e7;
    border-radius: 8px;
    background: #fff;
    color: #555;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
}

.btn-back:hover {
    background: #f7f7f7;
    color: #222;
}


/* ==================================================
   ERROR
================================================== */

.alert-error {
    display: flex;
    gap: 10px;
    padding: 13px 15px;
    margin-bottom: 18px;
    background: #fff7f7;
    border: 1px solid #f1dada;
    border-radius: 9px;
    color: #9a2222;
    font-size: 12px;
}

.alert-error > i {
    font-size: 15px;
    margin-top: 1px;
}

.alert-error strong {
    font-weight: 600;
}

.alert-error ul {
    margin: 5px 0 0;
    padding-left: 17px;
}


/* ==================================================
   FORM CARD
================================================== */

.form-card {
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 14px;
    overflow: hidden;
}


/* ==================================================
   SECTION
================================================== */

.form-section {
    padding: 28px;
    border-bottom: 1px solid #eeeeee;
}

.section-heading {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    margin-bottom: 25px;
}

.section-heading > span {
    width: 27px;
    height: 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #f7f7f7;
    color: #999;
    font-size: 9px;
    font-weight: 600;
}

.section-heading h3 {
    margin: 0;
    font-size: 14px;
    font-weight: 600;
}

.section-heading p {
    margin: 4px 0 0;
    color: #999;
    font-size: 11px;
}


/* ==================================================
   GRID
================================================== */

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 21px 24px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full {
    grid-column: 1 / -1;
}


/* ==================================================
   LABEL
================================================== */

.form-group label {
    margin-bottom: 7px;
    font-size: 11px;
    font-weight: 600;
    color: #444;
}

.form-group label span {
    color: #b00000;
}


/* ==================================================
   INPUT
================================================== */

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
    background: #fff;
    color: #222;
    font-size: 12px;
    outline: none;
    transition: .2s ease;
}

.form-group input,
.form-group select {
    height: 39px;
    padding: 0 12px;
}

.form-group textarea {
    padding: 11px 12px;
    resize: vertical;
    line-height: 1.7;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #b00000;
    box-shadow: 0 0 0 3px rgba(176, 0, 0, .05);
}

.form-group small {
    margin-top: 6px;
    font-size: 10px;
    color: #aaa;
}


/* ==================================================
   UPLOAD
================================================== */

.upload-area {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 16px;
    background: #fafafa;
    border: 1px dashed #ddd;
    border-radius: 10px;
}

.upload-preview {
    width: 90px;
    height: 90px;
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    background: #f1f1f1;
    border-radius: 8px;
    overflow: hidden;
    color: #aaa;
}

.upload-preview i {
    font-size: 22px;
}

.upload-preview span {
    font-size: 9px;
}

.upload-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.upload-content p {
    margin: 8px 0 0;
    font-size: 10px;
    color: #aaa;
}

.upload-button {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    height: 34px;
    padding: 0 13px;
    border-radius: 7px;
    background: #111;
    color: #fff !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    cursor: pointer;
}

.upload-button:hover {
    background: #333;
}


/* ==================================================
   FOOTER
================================================== */

.form-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 18px 28px;
    background: #fcfcfc;
}

.btn-cancel,
.btn-save {
    height: 36px;
    padding: 0 15px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.btn-cancel {
    background: #fff;
    border: 1px solid #e4e4e4;
    color: #666;
}

.btn-save {
    background: #b00000;
    border: 1px solid #b00000;
    color: #fff;
}

.btn-save:hover {
    background: #920000;
}


/* ==================================================
   RESPONSIVE
================================================== */

@media (max-width: 650px) {

    .page-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .form-section {
        padding: 20px;
    }

    .form-footer {
        padding: 15px 20px;
    }

    .upload-area {
        align-items: flex-start;
        flex-direction: column;
    }

}

</style>


<script>

document.getElementById('image').addEventListener('change', function(event) {

    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');

    if (!file) {
        return;
    }

    const reader = new FileReader();

    reader.onload = function(e) {

        preview.innerHTML = `
            <img src="${e.target.result}" alt="Preview">
        `;

    };

    reader.readAsDataURL(file);

});


// Auto generate slug
document.getElementById('name').addEventListener('input', function() {

    const slugInput = document.getElementById('slug');

    if (slugInput.value === '') {

        slugInput.value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');

    }

});

</script>

@endsection