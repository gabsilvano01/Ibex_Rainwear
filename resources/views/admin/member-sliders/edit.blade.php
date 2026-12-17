@extends('admin.layouts.app')

@section('title', 'Edit Member Slider')

@section('content')
<div class="ms-form-page">

    <div class="ms-form-heading">
        <div>
            <h1>Edit Member Slider</h1>
            <p>Perbarui nama, status, dan gambar grup slider.</p>
        </div>

        <a href="{{ route('admin.member-sliders.index') }}" class="ms-back-btn">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="ms-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="memberSliderForm"
        action="{{ route('admin.member-sliders.update', $slider->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="ms-form-card"
    >
        @csrf
        @method('PUT')

        <div class="ms-field">
            <label for="name">Nama grup slider</label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $slider->name) }}"
                maxlength="255"
                required
            >

            <small>
                Nama ini hanya digunakan untuk pengelolaan slider di admin.
            </small>
        </div>

        <div class="ms-field">
            <label>Gambar slider saat ini</label>

            <div class="ms-preview" id="existing-preview">
                @forelse ($slider->images as $image)
                    <div class="ms-preview-item">
                        <img
                            src="{{ asset('storage/' . $image->image) }}"
                            alt="Gambar slider"
                        >
                        <span>
                            Gambar {{ $loop->iteration }}
                        </span>
                    </div>
                @empty
                    <p>Belum ada gambar tersimpan.</p>
                @endforelse
            </div>

            <small>
                Gambar lama akan tetap digunakan jika kamu tidak mengunggah gambar baru.
            </small>
        </div>

        <div class="ms-field">
            <label for="images">Ganti gambar slider (3–4 gambar)</label>

            <input
                type="file"
                id="images"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <input
                type="file"
                id="imagesUpload"
                name="images[]"
                multiple
                hidden
            >

            <small>
                Jika ingin mengganti gambar, pilih 3–4 gambar baru.
                Ukuran maksimal 5 MB per gambar.
                Jika tidak ingin mengganti gambar, biarkan kosong.
            </small>

            <div id="ms-preview" class="ms-preview"></div>

            <p id="ms-count" class="ms-count">
                Tidak ada gambar baru dipilih. Gambar lama akan dipertahankan.
            </p>
        </div>

        <div class="ms-checkbox-field">
            <input
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                {{ old('is_active', $slider->is_active) ? 'checked' : '' }}
            >

            <label for="is_active">
                Aktifkan slider di homepage
            </label>
        </div>

        <div class="ms-form-actions">
            <a
                href="{{ route('admin.member-sliders.index') }}"
                class="ms-cancel-btn"
            >
                Batal
            </a>

            <button
                type="submit"
                id="ms-submit"
                class="ms-submit-btn"
            >
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<style>
.ms-form-page {
    color: #222;
    padding: 10px 0 30px;
}

.ms-form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.ms-form-heading h1 {
    margin: 0 0 8px;
    font-size: 26px;
    font-weight: 800;
}

.ms-form-heading p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

.ms-form-card {
    max-width: 900px;
    padding: 25px;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    background: #fff;
}

.ms-field {
    margin-bottom: 25px;
}

.ms-field > label {
    display: block;
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 9px;
}

.ms-field input[type="text"],
.ms-field input[type="file"] {
    display: block;
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 7px;
    background: #fff;
    font-size: 13px;
}

.ms-field small {
    display: block;
    margin-top: 8px;
    color: #777;
    line-height: 1.6;
}

.ms-preview {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-top: 15px;
}

.ms-preview-item {
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
}

.ms-preview-item img {
    width: 100%;
    height: 150px;
    object-fit: contain;
    display: block;
    background: #f6f6f6;
}

.ms-preview-item span {
    display: block;
    padding: 8px;
    font-size: 11px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.ms-remove-image {
    display: block;
    width: calc(100% - 16px);
    margin: 0 8px 8px;
    padding: 7px;
    border: 0;
    border-radius: 5px;
    background: #fff0f0;
    color: #c21d25;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.ms-remove-image:hover {
    background: #c21d25;
    color: white;
}

.ms-count {
    font-size: 12px;
    font-weight: 700;
    color: #555;
    margin-top: 12px;
}

.ms-count.is-invalid {
    color: #c21d25;
}

.ms-count.is-valid {
    color: #16783a;
}

.ms-checkbox-field {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 25px;
}

.ms-checkbox-field input {
    width: 17px;
    height: 17px;
    accent-color: #d71920;
}

.ms-checkbox-field label {
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.ms-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.ms-back-btn,
.ms-cancel-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border-radius: 7px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 700;
    background: #eee;
    color: #222;
}

.ms-submit-btn {
    border: 0;
    border-radius: 7px;
    background: #d71920;
    color: #fff;
    padding: 11px 20px;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
}

.ms-submit-btn:hover {
    background: #b81319;
}

.ms-submit-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.ms-error {
    background: #fff0f0;
    color: #a51920;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.ms-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

@media (max-width: 650px) {
    .ms-form-card {
        padding: 17px;
    }

    .ms-preview {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ms-form-heading h1 {
        font-size: 22px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('images');
    const uploadInput = document.getElementById('imagesUpload');
    const preview = document.getElementById('ms-preview');
    const count = document.getElementById('ms-count');
    const form = document.getElementById('memberSliderForm');
    const submitButton = document.getElementById('ms-submit');

    let selectedFiles = [];
    let previewUrls = [];

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    function revokePreviewUrls() {
        previewUrls.forEach(url => URL.revokeObjectURL(url));
        previewUrls = [];
    }

    function renderPreview() {
        revokePreviewUrls();
        preview.innerHTML = '';

        selectedFiles.forEach(function (file, index) {
            const item = document.createElement('div');
            item.className = 'ms-preview-item';

            const image = document.createElement('img');
            const label = document.createElement('span');
            const removeButton = document.createElement('button');

            const url = URL.createObjectURL(file);
            previewUrls.push(url);

            image.src = url;
            image.alt = 'Preview gambar ' + (index + 1);

            label.textContent = 'Gambar ' + (index + 1) + ' — ' + file.name;

            removeButton.type = 'button';
            removeButton.className = 'ms-remove-image';
            removeButton.textContent = 'Hapus gambar';

            removeButton.addEventListener('click', function () {
                selectedFiles.splice(index, 1);
                renderPreview();
            });

            item.appendChild(image);
            item.appendChild(label);
            item.appendChild(removeButton);

            preview.appendChild(item);
        });

        const total = selectedFiles.length;

        if (total === 0) {
            count.textContent =
                'Tidak ada gambar baru dipilih. Gambar lama akan dipertahankan.';
        } else {
            count.textContent = total + ' dari 3–4 gambar dipilih.';
        }

        count.classList.toggle('is-invalid', total > 0 && total < 3);
        count.classList.toggle('is-valid', total >= 3 && total <= 4);

        if (total > 4) {
            count.textContent = 'Maksimal 4 gambar.';
        }
    }

    input.addEventListener('change', function () {
        const files = Array.from(input.files || []);

        if (!files.length) return;

        const file = files[0];

        if (!allowedTypes.includes(file.type)) {
            alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
            input.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran setiap gambar maksimal 5 MB.');
            input.value = '';
            return;
        }

        if (selectedFiles.length >= 4) {
            alert('Maksimal hanya 4 gambar.');
            input.value = '';
            return;
        }

        selectedFiles.push(file);
        renderPreview();
        input.value = '';
    });

    form.addEventListener('submit', function (event) {
        const total = selectedFiles.length;

        if (total > 0 && (total < 3 || total > 4)) {
            event.preventDefault();
            alert('Jika mengganti gambar, pilih minimal 3 dan maksimal 4 gambar.');
            return;
        }

        if (total > 0) {
            const transfer = new DataTransfer();

            selectedFiles.forEach(file => transfer.items.add(file));
            uploadInput.files = transfer.files;

            if (uploadInput.files.length !== total) {
                event.preventDefault();
                alert('Gambar gagal dipersiapkan. Silakan pilih kembali.');
                return;
            }
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
    });

    window.addEventListener('pagehide', revokePreviewUrls);

    renderPreview();
});
</script>
@endsection
