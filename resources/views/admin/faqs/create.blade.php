@extends('admin.layouts.app')

@section('title', 'Add FAQ')

@section('content')

<div class="faq-form-page">

    {{-- HEADER --}}
    <div class="form-header">

        <div>
            <span class="form-eyebrow">FAQ MANAGEMENT</span>

            <h1>Add FAQ</h1>

            <p>
                Tambahkan pertanyaan dan jawaban baru untuk
                halaman FAQ IBEX Rainwear.
            </p>
        </div>

        <a href="{{ route('admin.faqs.index') }}" class="btn-back">
            <span>←</span>
            Back to FAQ
        </a>

    </div>


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div class="validation-alert">

            <div class="alert-title">
                Please check the following:
            </div>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif


    {{-- FORM CARD --}}
    <div class="form-card">

        <form
            action="{{ route('admin.faqs.store') }}"
            method="POST"
        >

            @csrf


            {{-- QUESTION --}}
            <div class="form-group">

                <label for="question">
                    Pertanyaan
                    <span>*</span>
                </label>

                <p class="field-help">
                    Masukkan pertanyaan yang sering ditanyakan pelanggan.
                </p>

                <input
                    type="text"
                    id="question"
                    name="question"
                    value="{{ old('question') }}"
                    placeholder="Contoh: Bagaimana cara melakukan pemesanan?"
                    maxlength="500"
                    required
                >

                @error('question')
                    <div class="field-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- ANSWER --}}
            <div class="form-group">

                <label for="answer">
                    Jawaban
                    <span>*</span>
                </label>

                <p class="field-help">
                    Masukkan jawaban yang akan ditampilkan kepada pelanggan.
                </p>

                <textarea
                    id="answer"
                    name="answer"
                    rows="9"
                    placeholder="Tulis jawaban FAQ di sini..."
                    required
                >{{ old('answer') }}</textarea>

                @error('answer')
                    <div class="field-error">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            {{-- TWO COLUMNS --}}
            <div class="form-grid">

                {{-- STATUS --}}
                <div class="form-group">

                    <label for="status">
                        Status
                        <span>*</span>
                    </label>

                    <p class="field-help">
                        FAQ aktif akan ditampilkan di frontend.
                    </p>

                    <select
                        id="status"
                        name="status"
                        required
                    >

                        <option
                            value="1"
                            {{ old('status', '1') == '1' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="0"
                            {{ old('status') === '0' ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                    </select>

                    @error('status')
                        <div class="field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- SORT ORDER --}}
                <div class="form-group">

                    <label for="sort_order">
                        Urutan Tampilan
                    </label>

                    <p class="field-help">
                        Menentukan posisi FAQ di frontend.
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
                        <div class="field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            {{-- PREVIEW INFO --}}
            <div class="preview-info">

                <div class="preview-icon">
                    ?
                </div>

                <div>
                    <strong>Informasi</strong>

                    <p>
                        FAQ dengan status <b>Active</b> akan otomatis
                        tersedia di halaman FAQ website IBEX Rainwear.
                    </p>
                </div>

            </div>


            {{-- FORM ACTION --}}
            <div class="form-actions">

                <a
                    href="{{ route('admin.faqs.index') }}"
                    class="btn-cancel"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="btn-save"
                >
                    Save FAQ
                </button>

            </div>

        </form>

    </div>

</div>


<style>

    .faq-form-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 10px 4px 50px;
    }


    /* HEADER */

    .form-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 28px;
    }

    .form-eyebrow {
        display: block;
        margin-bottom: 8px;
        color: #a60000;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.8px;
    }

    .form-header h1 {
        margin: 0;
        color: #171717;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
    }

    .form-header p {
        margin: 9px 0 0;
        color: #777;
        font-size: 14px;
        line-height: 1.6;
    }


    /* BACK BUTTON */

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        padding: 0 15px;
        border: 1px solid #dedede;
        border-radius: 8px;
        background: #fff;
        color: #444;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-back:hover {
        border-color: #bbb;
        color: #111;
        background: #fafafa;
    }

    .btn-back span {
        font-size: 18px;
    }


    /* ERROR */

    .validation-alert {
        margin-bottom: 20px;
        padding: 15px 17px;
        border: 1px solid #efcaca;
        border-radius: 10px;
        background: #fff6f6;
        color: #8c2222;
    }

    .alert-title {
        margin-bottom: 7px;
        font-size: 13px;
        font-weight: 700;
    }

    .validation-alert ul {
        margin: 0;
        padding-left: 19px;
    }

    .validation-alert li {
        margin: 3px 0;
        font-size: 12px;
    }


    /* CARD */

    .form-card {
        padding: 30px;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
    }


    /* FORM */

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        color: #292929;
        font-size: 13px;
        font-weight: 650;
    }

    .form-group label span {
        color: #a60000;
    }

    .field-help {
        margin: -1px 0 9px;
        color: #999;
        font-size: 11px;
        line-height: 1.5;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        border: 1px solid #dedede;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #252525;
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
        box-sizing: border-box;
    }

    .form-group input,
    .form-group select {
        height: 44px;
        padding: 0 13px;
    }

    .form-group textarea {
        min-height: 180px;
        padding: 13px;
        resize: vertical;
        line-height: 1.6;
    }

    .form-group input:focus,
    .form-group textarea:focus,
    .form-group select:focus {
        border-color: #a60000;
        box-shadow: 0 0 0 3px rgba(166, 0, 0, .06);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #b4b4b4;
    }


    /* TWO COLUMNS */

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-grid .form-group {
        margin-bottom: 0;
    }


    /* ERROR FIELD */

    .field-error {
        margin-top: 6px;
        color: #b42323;
        font-size: 11px;
    }


    /* INFO */

    .preview-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 28px;
        padding: 15px 16px;
        border: 1px solid #e8e8e8;
        border-radius: 10px;
        background: #fafafa;
    }

    .preview-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        width: 31px;
        height: 31px;
        border-radius: 8px;
        background: #f8eeee;
        color: #a60000;
        font-size: 14px;
        font-weight: 700;
    }

    .preview-info strong {
        display: block;
        margin-bottom: 3px;
        color: #333;
        font-size: 12px;
    }

    .preview-info p {
        margin: 0;
        color: #888;
        font-size: 11px;
        line-height: 1.6;
    }


    /* ACTION */

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #ededed;
    }

    .btn-cancel,
    .btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        height: 42px;
        padding: 0 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-cancel {
        border: 1px solid #ddd;
        background: #fff;
        color: #555;
    }

    .btn-cancel:hover {
        background: #f8f8f8;
        color: #222;
    }

    .btn-save {
        border: 0;
        background: #a60000;
        color: #fff;
        box-shadow: 0 4px 12px rgba(166, 0, 0, .12);
    }

    .btn-save:hover {
        background: #870000;
    }


    /* RESPONSIVE */

    @media (max-width: 700px) {

        .form-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-back {
            width: 100%;
            justify-content: center;
        }

        .form-card {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .form-grid .form-group {
            margin-bottom: 25px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-save {
            width: 100%;
        }

    }

</style>

@endsection