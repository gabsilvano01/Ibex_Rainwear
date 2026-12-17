@extends('admin.layouts.app')

@section('title', 'Edit Kategori - IBEX Admin')

@push('styles')
    @vite('resources/css/admin/categories.css')
@endpush

@section('content')

<div class="category-form-page">

    <div class="category-form-header">

        <div>

            <span class="category-eyebrow">
                PRODUCT CATEGORIES
            </span>

            <h1>Edit Kategori</h1>

            <p>
                Perbarui informasi kategori {{ $category->name }}.
            </p>

        </div>

        <a
            href="{{ route('admin.categories.index') }}"
            class="btn-back"
        >
            <i class="bi bi-arrow-left"></i>
            Kembali
        </a>

    </div>


    <form
        action="{{ route('admin.categories.update', $category) }}"
        method="POST"
        enctype="multipart/form-data"
        class="category-form"
    >

        @csrf

        @method('PUT')


        <div class="form-card">

            <div class="form-card-header">

                <h2>Informasi Kategori</h2>

                <p>
                    Perbarui informasi kategori di bawah ini.
                </p>

            </div>


            <div class="form-card-body">

                {{-- NAME --}}
                <div class="form-group">

                    <label for="name">
                        Nama Kategori
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $category->name) }}"
                        required
                    >

                    @error('name')
                        <small class="form-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                {{-- DESCRIPTION --}}
                <div class="form-group">

                    <label for="description">
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                    >{{ old('description', $category->description) }}</textarea>

                    @error('description')
                        <small class="form-error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                {{-- CURRENT IMAGE --}}
                <div class="form-group">

                    <label>
                        Gambar Saat Ini
                    </label>

                    <div class="current-image">

                        @if(
                            $category->image &&
                            file_exists(
                                public_path(
                                    'storage/categories/' . $category->image
                                )
                            )
                        )

                            <img
                                src="{{ asset('storage/categories/' . $category->image) }}"
                                alt="{{ $category->name }}"
                            >

                        @else

                            <div class="current-image-empty">
                                <i class="bi bi-image"></i>
                                <span>
                                    Belum ada gambar
                                </span>
                            </div>

                        @endif

                    </div>

                </div>


                {{-- NEW IMAGE --}}
                <div class="form-group">

                    <label for="image">
                        Ganti Gambar
                    </label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <small class="form-help">
                        Kosongkan jika tidak ingin mengganti gambar.
                        Maksimal 2MB.
                    </small>

                    @error('image')
                        <small class="form-error">
                            {{ $message }}
                        </small>
                    @enderror

                    <div
                        id="image-preview"
                        class="upload-preview"
                        style="display:none;"
                    >

                        <img
                            id="preview-image"
                            src=""
                            alt="Preview"
                        >

                    </div>

                </div>


                {{-- STATUS --}}
                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                    >

                        <option
                            value="1"
                            {{ $category->status ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="0"
                            {{ !$category->status ? 'selected' : '' }}
                        >
                            Inactive
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-card-footer">

                <a
                    href="{{ route('admin.categories.index') }}"
                    class="btn-cancel"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn-save"
                >
                    <i class="bi bi-check-lg"></i>
                    Simpan Perubahan
                </button>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')

<script>

document
    .getElementById('image')
    .addEventListener('change', function(event) {

        const file = event.target.files[0];

        const preview = document.getElementById('image-preview');

        const image = document.getElementById('preview-image');

        if (!file) {

            preview.style.display = 'none';

            image.src = '';

            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {

            image.src = e.target.result;

            preview.style.display = 'block';

        };

        reader.readAsDataURL(file);

    });

</script>

@endpush