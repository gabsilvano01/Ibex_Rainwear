@extends('admin.layouts.app')

@section('title', 'Edit Information')

@section('content')

@php
    $isSizeGuide = $information->slug === 'size-guide';
@endphp

<div class="ibex-information-edit">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="ibex-edit-header">

        <div>

            <div class="ibex-breadcrumb">
                Information
                <span>/</span>
                {{ $information->title }}
            </div>

            <h1>
                Edit Information
            </h1>

            <p>
                Kelola informasi yang ditampilkan kepada pelanggan IBEX Rainwear.
            </p>

        </div>

        <a
            href="{{ route('admin.information.index') }}"
            class="ibex-back-button"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>


    {{-- =====================================================
         ERROR
    ====================================================== --}}

    @if ($errors->any())

        <div class="ibex-alert">

            <div class="ibex-alert-icon">
                <i class="bi bi-exclamation-triangle"></i>
            </div>

            <div>

                <div class="ibex-alert-title">
                    Periksa kembali data berikut
                </div>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        </div>

    @endif


    {{-- =====================================================
         FORM
    ====================================================== --}}

    <form
        action="{{ route('admin.information.update', $information) }}"
        method="POST"
        id="informationForm"
    >

        @csrf
        @method('PUT')


        <div class="ibex-edit-grid">


            {{-- =================================================
                 MAIN
            ================================================== --}}

            <div class="ibex-edit-main">

                <div class="ibex-edit-card">

                    <div class="ibex-card-header">

                        <div>

                            <h2>
                                {{ $isSizeGuide ? 'Size Guide' : 'Content' }}
                            </h2>

                            <p>
                                @if($isSizeGuide)
                                    Kelola tabel ukuran pakaian IBEX Rainwear.
                                @else
                                    Isi informasi yang akan ditampilkan pada website.
                                @endif
                            </p>

                        </div>

                    </div>


                    <div class="ibex-card-body">


                        {{-- =================================================
                             TITLE
                        ================================================== --}}

                        <div class="ibex-field">

                            <label for="title">
                                Title
                            </label>

                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title', $information->title) }}"
                                class="@error('title') ibex-input-error @enderror"
                            >

                            @error('title')
                                <div class="ibex-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- =================================================
                             SLUG
                        ================================================== --}}

                        <div class="ibex-field">

                            <label>
                                Slug
                            </label>

                            <div class="ibex-slug-wrapper">

                                <span>/</span>

                                <input
                                    type="text"
                                    value="{{ $information->slug }}"
                                    readonly
                                >

                            </div>

                            <small>
                                Slug digunakan sebagai identitas halaman dan tidak dapat diubah.
                            </small>

                        </div>


                        {{-- =================================================
                             NORMAL INFORMATION
                        ================================================== --}}

                        @if(!$isSizeGuide)

                            <div class="ibex-field">

                                <label for="content">
                                    Content
                                </label>

                                <textarea
                                    id="content"
                                    name="content"
                                    rows="14"
                                    class="@error('content') ibex-input-error @enderror"
                                    placeholder="Tulis isi informasi di sini..."
                                >{{ old('content', $information->content) }}</textarea>

                                @error('content')
                                    <div class="ibex-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small>
                                    Tulis informasi yang jelas dan mudah dipahami pelanggan.
                                </small>

                            </div>

                        @else


                            {{-- =================================================
                                 SIZE GUIDE
                            ================================================== --}}

                            <div class="size-guide-editor">

                                <div class="size-guide-heading">

                                    <div>

                                        <h3>
                                            Size Chart
                                        </h3>

                                        <p>
                                            Atur ukuran pakaian yang akan ditampilkan kepada pelanggan.
                                        </p>

                                    </div>

                                    <button
                                        type="button"
                                        class="size-add-button"
                                        onclick="addSizeRow()"
                                    >
                                        <i class="bi bi-plus"></i>
                                        Tambah Ukuran
                                    </button>

                                </div>


                                <div class="size-table-wrapper">

                                    <table class="size-table">

                                        <thead>

                                            <tr>

                                                <th>
                                                    Size
                                                </th>

                                                <th>
                                                    Panjang
                                                </th>

                                                <th>
                                                    Lebar Dada
                                                </th>

                                                <th>
                                                    Panjang Lengan
                                                </th>

                                                <th>
                                                    Tinggi Badan
                                                </th>

                                                <th width="50">
                                                </th>

                                            </tr>

                                        </thead>


                                        <tbody id="sizeTableBody">

                                            <tr>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input size-name"
                                                        value="S"
                                                        placeholder="S"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        value=""
                                                        placeholder="68 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        value=""
                                                        placeholder="52 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        value=""
                                                        placeholder="58 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        value=""
                                                        placeholder="150–160 cm"
                                                    >
                                                </td>

                                                <td>

                                                    <button
                                                        type="button"
                                                        class="size-delete-button"
                                                        onclick="deleteSizeRow(this)"
                                                        title="Hapus"
                                                    >
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                </td>

                                            </tr>


                                            <tr>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input size-name"
                                                        value="M"
                                                        placeholder="M"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="70 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="55 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="60 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="160–170 cm"
                                                    >
                                                </td>

                                                <td>

                                                    <button
                                                        type="button"
                                                        class="size-delete-button"
                                                        onclick="deleteSizeRow(this)"
                                                    >
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                </td>

                                            </tr>


                                            <tr>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input size-name"
                                                        value="L"
                                                        placeholder="L"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="72 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="58 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="62 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="170–175 cm"
                                                    >
                                                </td>

                                                <td>

                                                    <button
                                                        type="button"
                                                        class="size-delete-button"
                                                        onclick="deleteSizeRow(this)"
                                                    >
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                </td>

                                            </tr>


                                            <tr>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input size-name"
                                                        value="XL"
                                                        placeholder="XL"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="74 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="61 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="64 cm"
                                                    >
                                                </td>

                                                <td>
                                                    <input
                                                        type="text"
                                                        class="size-input"
                                                        placeholder="175–180 cm"
                                                    >
                                                </td>

                                                <td>

                                                    <button
                                                        type="button"
                                                        class="size-delete-button"
                                                        onclick="deleteSizeRow(this)"
                                                    >
                                                        <i class="bi bi-trash3"></i>
                                                    </button>

                                                </td>

                                            </tr>

                                        </tbody>

                                    </table>

                                </div>


                                <div class="size-guide-note">

                                    <i class="bi bi-info-circle"></i>

                                    <span>
                                        Masukkan ukuran sesuai standar produk IBEX Rainwear.
                                    </span>

                                </div>


                                {{-- Hidden content untuk backend lama --}}
                                <textarea
                                    name="content"
                                    id="sizeGuideContent"
                                    hidden
                                >{{ old('content', $information->content) }}</textarea>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- =================================================
                     SYSTEM INFO
                ================================================== --}}

                <div class="ibex-edit-card system-card">

                    <div class="ibex-card-header">

                        <h2>
                            System Information
                        </h2>

                        <p>
                            Informasi sistem halaman.
                        </p>

                    </div>


                    <div class="system-info-grid">

                        <div>

                            <span>
                                Created
                            </span>

                            <strong>
                                {{ $information->created_at?->format('d M Y, H:i') ?? '-' }}
                            </strong>

                        </div>


                        <div>

                            <span>
                                Last Updated
                            </span>

                            <strong>
                                {{ $information->updated_at?->format('d M Y, H:i') ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =================================================
                 RIGHT
            ================================================== --}}

            <div class="ibex-edit-side">


                {{-- Publishing --}}

                <div class="ibex-edit-card">

                    <div class="ibex-card-header">

                        <h2>
                            Publishing
                        </h2>

                        <p>
                            Atur status halaman.
                        </p>

                    </div>


                    <div class="ibex-card-body">


                        {{-- Status --}}

                        <div class="ibex-field">

                            <label for="status">
                                Status
                            </label>

                            <select
                                id="status"
                                name="status"
                                class="@error('status') ibex-input-error @enderror"
                            >

                                <option
                                    value="1"
                                    {{ old('status', $information->status ? '1' : '0') == '1' ? 'selected' : '' }}
                                >
                                    Active
                                </option>

                                <option
                                    value="0"
                                    {{ old('status', $information->status ? '1' : '0') == '0' ? 'selected' : '' }}
                                >
                                    Inactive
                                </option>

                            </select>

                        </div>


                        {{-- Sort Order --}}

                        <div class="ibex-field">

                            <label for="sort_order">
                                Sort Order
                            </label>

                            <input
                                id="sort_order"
                                type="number"
                                name="sort_order"
                                min="0"
                                value="{{ old('sort_order', $information->sort_order) }}"
                            >

                            <small>
                                Angka lebih kecil tampil lebih dahulu.
                            </small>

                        </div>

                    </div>

                </div>


                {{-- ACTION --}}

                <div class="ibex-action-card">

                    <button
                        type="submit"
                        class="ibex-save-button"
                    >

                        <i class="bi bi-check2"></i>

                        Simpan Perubahan

                    </button>


                    <a
                        href="{{ route('admin.information.index') }}"
                        class="ibex-cancel-button"
                    >
                        Batal
                    </a>

                </div>

            </div>

        </div>

    </form>

</div>



<style>

/* =========================================================
   PAGE
========================================================= */

.ibex-information-edit {

    width: 100%;
    max-width: 1400px;
    margin: 0 auto;

}


/* =========================================================
   HEADER
========================================================= */

.ibex-edit-header {

    display: flex;
    align-items: flex-end;
    justify-content: space-between;

    margin-bottom: 26px;

}


.ibex-breadcrumb {

    margin-bottom: 7px;

    color: #999;

    font-size: 11px;

}


.ibex-breadcrumb span {

    margin: 0 7px;

    color: #ccc;

}


.ibex-edit-header h1 {

    margin: 0 0 5px;

    color: #181818;

    font-size: 26px;

    font-weight: 700;

}


.ibex-edit-header p {

    margin: 0;

    color: #999;

    font-size: 12px;

}


/* =========================================================
   BACK
========================================================= */

.ibex-back-button {

    height: 40px;

    padding: 0 15px;

    display: inline-flex;

    align-items: center;

    gap: 7px;

    color: #555;

    background: #fff;

    border: 1px solid #e3e3e3;

    border-radius: 8px;

    font-size: 12px;

}


.ibex-back-button:hover {

    color: #111;

    background: #fafafa;

}


/* =========================================================
   GRID
========================================================= */

.ibex-edit-grid {

    display: grid;

    grid-template-columns:
        minmax(0, 1fr)
        310px;

    gap: 22px;

    align-items: start;

}


.ibex-edit-main {

    min-width: 0;

}


.ibex-edit-side {

    min-width: 0;

}


/* =========================================================
   CARD
========================================================= */

.ibex-edit-card {

    overflow: hidden;

    background: #fff;

    border: 1px solid #e8e8e8;

    border-radius: 12px;

    box-shadow:
        0 2px 10px rgba(0,0,0,.025);

}


.ibex-edit-card + .ibex-edit-card {

    margin-top: 18px;

}


/* =========================================================
   CARD HEADER
========================================================= */

.ibex-card-header {

    padding: 19px 22px;

    border-bottom: 1px solid #eeeeee;

}


.ibex-card-header h2 {

    margin: 0 0 4px;

    color: #202020;

    font-size: 15px;

    font-weight: 650;

}


.ibex-card-header p {

    margin: 0;

    color: #999;

    font-size: 11px;

}


/* =========================================================
   CARD BODY
========================================================= */

.ibex-card-body {

    padding: 22px;

}


/* =========================================================
   FIELD
========================================================= */

.ibex-field {

    margin-bottom: 21px;

}


.ibex-field:last-child {

    margin-bottom: 0;

}


.ibex-field label {

    display: block;

    margin-bottom: 8px;

    color: #333;

    font-size: 12px;

    font-weight: 600;

}


.ibex-field small {

    display: block;

    margin-top: 7px;

    color: #999;

    font-size: 10px;

    line-height: 1.5;

}


.ibex-field input,
.ibex-field textarea,
.ibex-field select {

    width: 100%;

    padding: 11px 13px;

    color: #222;

    background: #fff;

    border: 1px solid #dedede;

    border-radius: 8px;

    outline: none;

    font-family: 'Poppins', sans-serif;

    font-size: 12px;

}


.ibex-field input {

    height: 43px;

}


.ibex-field textarea {

    min-height: 300px;

    resize: vertical;

    line-height: 1.7;

}


.ibex-field select {

    height: 43px;

}


.ibex-field input:focus,
.ibex-field textarea:focus,
.ibex-field select:focus {

    border-color: #b00000;

    box-shadow:
        0 0 0 3px rgba(176,0,0,.08);

}


/* =========================================================
   SLUG
========================================================= */

.ibex-slug-wrapper {

    height: 43px;

    display: flex;
    align-items: center;

    overflow: hidden;

    background: #f7f7f7;

    border: 1px solid #e3e3e3;

    border-radius: 8px;

}


.ibex-slug-wrapper span {

    padding-left: 13px;

    color: #aaa;

}


.ibex-slug-wrapper input {

    height: 100%;

    padding-left: 4px;

    border: 0 !important;

    background: transparent !important;

    box-shadow: none !important;

    color: #888;

}


/* =========================================================
   SIZE GUIDE
========================================================= */

.size-guide-editor {

    margin-top: 4px;

}


.size-guide-heading {

    margin-bottom: 15px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

}


.size-guide-heading h3 {

    margin: 0 0 4px;

    color: #222;

    font-size: 14px;

    font-weight: 650;

}


.size-guide-heading p {

    margin: 0;

    color: #999;

    font-size: 10px;

}


.size-add-button {

    height: 36px;

    padding: 0 12px;

    display: inline-flex;

    align-items: center;

    gap: 6px;

    color: #fff;

    background: #b00000;

    border: 0;

    border-radius: 7px;

    cursor: pointer;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

    font-weight: 600;

}


.size-add-button:hover {

    background: #920000;

}


/* =========================================================
   SIZE TABLE
========================================================= */

.size-table-wrapper {

    width: 100%;

    overflow-x: auto;

    border: 1px solid #e5e5e5;

    border-radius: 9px;

}


.size-table {

    width: 100%;

    min-width: 700px;

    border-collapse: collapse;

}


.size-table th {

    padding: 12px 10px;

    color: #777;

    background: #f8f8f8;

    border-bottom: 1px solid #e5e5e5;

    text-align: left;

    font-size: 10px;

    font-weight: 600;

    white-space: nowrap;

}


.size-table td {

    padding: 8px;

    border-bottom: 1px solid #eeeeee;

    background: #fff;

}


.size-table tr:last-child td {

    border-bottom: 0;

}


.size-input {

    width: 100%;

    height: 38px;

    padding: 8px 9px;

    color: #222;

    background: #fff;

    border: 1px solid #dedede;

    border-radius: 6px;

    outline: none;

    font-family: 'Poppins', sans-serif;

    font-size: 11px;

}


.size-input:focus {

    border-color: #b00000;

    box-shadow:
        0 0 0 2px rgba(176,0,0,.08);

}


.size-name {

    font-weight: 600;

}


.size-delete-button {

    width: 32px;
    height: 32px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #999;

    background: #fff;

    border: 1px solid #e5e5e5;

    border-radius: 6px;

    cursor: pointer;

}


.size-delete-button:hover {

    color: #b00000;

    background: #fff5f5;

    border-color: #efcaca;

}


.size-guide-note {

    margin-top: 12px;

    padding: 10px 12px;

    display: flex;

    align-items: center;

    gap: 8px;

    color: #888;

    background: #f8f8f8;

    border-radius: 7px;

    font-size: 10px;

}


.size-guide-note i {

    color: #b00000;

}


/* =========================================================
   SYSTEM
========================================================= */

.system-card {

    margin-top: 18px;

}


.system-info-grid {

    padding: 18px 22px;

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

}


.system-info-grid span {

    display: block;

    margin-bottom: 5px;

    color: #999;

    font-size: 10px;

}


.system-info-grid strong {

    color: #444;

    font-size: 11px;

    font-weight: 600;

}


/* =========================================================
   ACTION
========================================================= */

.ibex-action-card {

    margin-top: 18px;

    padding: 15px;

    background: #fff;

    border: 1px solid #e8e8e8;

    border-radius: 12px;

}


.ibex-save-button {

    width: 100%;

    height: 44px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    color: #fff;

    background: #b00000;

    border: 0;

    border-radius: 8px;

    cursor: pointer;

    font-family: 'Poppins', sans-serif;

    font-size: 12px;

    font-weight: 600;

}


.ibex-save-button:hover {

    background: #920000;

}


.ibex-cancel-button {

    width: 100%;

    height: 40px;

    margin-top: 8px;

    display: flex;

    align-items: center;

    justify-content: center;

    color: #666;

    background: #fff;

    border: 1px solid #e1e1e1;

    border-radius: 8px;

    font-size: 11px;

}


.ibex-cancel-button:hover {

    color: #222;

    background: #f8f8f8;

}


/* =========================================================
   ERROR
========================================================= */

.ibex-input-error {

    border-color: #c00000 !important;

}


.ibex-error {

    margin-top: 6px;

    color: #c00000;

    font-size: 10px;

}


.ibex-alert {

    margin-bottom: 20px;

    padding: 13px 15px;

    display: flex;

    gap: 10px;

    background: #fff5f5;

    border: 1px solid #f0d0d0;

    border-radius: 9px;

}


.ibex-alert-icon {

    color: #b00000;

}


.ibex-alert-title {

    color: #8a0000;

    font-size: 11px;

    font-weight: 600;

}


.ibex-alert ul {

    margin: 4px 0 0;

    padding-left: 16px;

    color: #8a5555;

    font-size: 10px;

}


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {

    .ibex-edit-grid {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 700px) {

    .ibex-edit-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .size-guide-heading {

        align-items: flex-start;

        flex-direction: column;

    }


    .system-info-grid {

        grid-template-columns: 1fr;

    }

}

</style>



@if($isSizeGuide)

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('informationForm');

    const content = document.getElementById('sizeGuideContent');

    const tableBody = document.getElementById('sizeTableBody');


    if (!form || !content || !tableBody) {
        return;
    }


    form.addEventListener('submit', function () {

        let rows = tableBody.querySelectorAll('tr');

        let html = '';

        html += '<h2>Size Guide</h2>';

        html += '<table>';

        html += '<thead>';

        html += '<tr>';

        html += '<th>Size</th>';

        html += '<th>Panjang</th>';

        html += '<th>Lebar Dada</th>';

        html += '<th>Panjang Lengan</th>';

        html += '<th>Tinggi Badan</th>';

        html += '</tr>';

        html += '</thead>';

        html += '<tbody>';


        rows.forEach(function (row) {

            const inputs = row.querySelectorAll('input');

            if (inputs.length < 5) {
                return;
            }

            html += '<tr>';

            html += '<td>' + escapeHtml(inputs[0].value) + '</td>';

            html += '<td>' + escapeHtml(inputs[1].value) + '</td>';

            html += '<td>' + escapeHtml(inputs[2].value) + '</td>';

            html += '<td>' + escapeHtml(inputs[3].value) + '</td>';

            html += '<td>' + escapeHtml(inputs[4].value) + '</td>';

            html += '</tr>';

        });


        html += '</tbody>';

        html += '</table>';


        content.value = html;

    });


    window.addSizeRow = function () {

        const row = document.createElement('tr');

        row.innerHTML = `

            <td>
                <input
                    type="text"
                    class="size-input size-name"
                    placeholder="XXL"
                >
            </td>

            <td>
                <input
                    type="text"
                    class="size-input"
                    placeholder="76 cm"
                >
            </td>

            <td>
                <input
                    type="text"
                    class="size-input"
                    placeholder="64 cm"
                >
            </td>

            <td>
                <input
                    type="text"
                    class="size-input"
                    placeholder="66 cm"
                >
            </td>

            <td>
                <input
                    type="text"
                    class="size-input"
                    placeholder="180–185 cm"
                >
            </td>

            <td>

                <button
                    type="button"
                    class="size-delete-button"
                    onclick="deleteSizeRow(this)"
                >
                    <i class="bi bi-trash3"></i>
                </button>

            </td>

        `;

        tableBody.appendChild(row);

    };


    window.deleteSizeRow = function (button) {

        const rows = tableBody.querySelectorAll('tr');

        if (rows.length <= 1) {
            return;
        }

        button.closest('tr').remove();

    };


    function escapeHtml(value) {

        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

    }

});

</script>

@endif

@endsection