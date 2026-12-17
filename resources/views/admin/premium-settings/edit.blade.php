@extends('admin.layouts.app')

@section('content')
<div class="ibex-premium-admin">
    <div class="page-heading">
        <div>
            <h1>Pengaturan Halaman Premium</h1>
            <p>Kelola seluruh konten utama halaman upgrade Premium IBEX Rainwear.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.premium-settings.update') }}"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="panel">
            <h2>Banner Halaman</h2>
            <p class="banner-help">
                Banner ini ditampilkan di bagian atas kartu Upgrade Premium.
                Unggah gambar baru untuk mengganti banner yang sedang digunakan.
            </p>

            @if ($setting->banner_image)
                <div class="banner-preview">
                    <img
                        src="{{ asset('storage/' . $setting->banner_image) }}"
                        alt="Banner Premium saat ini"
                    >
                </div>

                <label class="remove-banner-option">
                    <input
                        type="checkbox"
                        name="remove_banner"
                        value="1"
                        {{ old('remove_banner') ? 'checked' : '' }}
                    >
                    <span>Hapus banner saat ini</span>
                </label>
                <small class="banner-remove-help">
                    Jika dicentang dan tidak mengunggah gambar baru, banner akan dihapus.
                </small>
            @else
                <div class="empty-banner">
                    Belum ada banner Premium. Silakan unggah gambar untuk ditampilkan.
                </div>
            @endif

            <div class="field">
                <label for="banner_image">Upload Banner</label>
                <input
                    type="file"
                    id="banner_image"
                    name="banner_image"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small>Format JPG, JPEG, PNG, WEBP. Maksimal 5 MB.</small>
            </div>
        </section>

        <section class="panel">
            <h2>Konten Utama</h2>

            <div class="field">
                <label>Eyebrow</label>
                <input type="text" name="eyebrow"
                       value="{{ old('eyebrow', $setting->eyebrow) }}">
            </div>

            <div class="field">
                <label>Judul Halaman</label>
                <input type="text" name="title"
                       value="{{ old('title', $setting->title) }}">
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea name="description" rows="4">{{ old('description', $setting->description) }}</textarea>
            </div>

            <div class="two">
                <div class="field">
                    <label>Label Membership</label>
                    <input type="text" name="membership_label"
                           value="{{ old('membership_label', $setting->membership_label) }}">
                </div>

                <div class="field">
                    <label>Nama Membership</label>
                    <input type="text" name="membership_name"
                           value="{{ old('membership_name', $setting->membership_name) }}">
                </div>
            </div>
        </section>

        <section class="panel">
            <h2>Harga dan Masa Aktif</h2>

            <div class="two">
                <div class="field">
                    <label>Harga Premium (Rupiah)</label>
                    <input type="number" name="price" min="0"
                           value="{{ old('price', $setting->price) }}" required>
                </div>

                <div class="field">
                    <label>Durasi Membership (Bulan)</label>
                    <input type="number" name="duration_months" min="1" max="120"
                           value="{{ old('duration_months', $setting->duration_months) }}"
                           required>
                </div>
            </div>

            <div class="field">
                <label>Teks Tombol Upgrade</label>
                <input type="text" name="button_text"
                       value="{{ old('button_text', $setting->button_text) }}">
            </div>
        </section>

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Keuntungan Premium</h2>
                    <p>Tambahkan, ubah, atau hapus benefit yang tampil di halaman upgrade.</p>
                </div>
                <button type="button" class="btn-add" id="addBenefit">
                    + Tambah Benefit
                </button>
            </div>

            <div id="benefitList">
                @php
                    $benefits = old('benefits', $setting->benefits ?? []);
                @endphp

                @forelse ($benefits as $index => $benefit)
                    <div class="benefit-item">
                        <div class="benefit-top">
                            <strong>Benefit</strong>
                            <button type="button" class="btn-remove">Hapus</button>
                        </div>

                        <div class="field">
                            <label>Icon Bootstrap Icons</label>
                            <input type="text"
                                   name="benefits[{{ $index }}][icon]"
                                   value="{{ $benefit['icon'] ?? 'bi-check-circle-fill' }}"
                                   placeholder="bi-award-fill">
                        </div>

                        <div class="field">
                            <label>Judul Benefit</label>
                            <input type="text"
                                   name="benefits[{{ $index }}][title]"
                                   value="{{ $benefit['title'] ?? '' }}">
                        </div>

                        <div class="field">
                            <label>Deskripsi Benefit</label>
                            <textarea name="benefits[{{ $index }}][description]"
                                      rows="2">{{ $benefit['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                @empty
                    <div class="empty-benefit">
                        Belum ada benefit. Klik Tambah Benefit untuk membuatnya.
                    </div>
                @endforelse
            </div>
        </section>

        <section class="panel">
            <h2>Warna Halaman</h2>

            <div class="color-grid">
                <div class="field">
                    <label>Warna Utama</label>
                    <input type="color" name="primary_color"
                           value="{{ old('primary_color', $setting->primary_color) }}">
                </div>

                <div class="field">
                    <label>Warna Sekunder</label>
                    <input type="color" name="secondary_color"
                           value="{{ old('secondary_color', $setting->secondary_color) }}">
                </div>

                <div class="field">
                    <label>Warna Teks</label>
                    <input type="color" name="text_color"
                           value="{{ old('text_color', $setting->text_color) }}">
                </div>

                <div class="field">
                    <label>Warna Background</label>
                    <input type="color" name="background_color"
                           value="{{ old('background_color', $setting->background_color) }}">
                </div>
            </div>
        </section>

        <section class="panel">
            <h2>Status Halaman</h2>

            <input type="hidden" name="is_active" value="0">

            <label class="status-toggle">
                <input type="checkbox" name="is_active" value="1"
                    {{ old('is_active', $setting->is_active) ? 'checked' : '' }}>
                <span>Aktifkan halaman upgrade Premium</span>
            </label>
        </section>

        <div class="actions">
            <button type="submit" class="btn-save">Simpan Pengaturan</button>
        </div>
    </form>
</div>

<style>
.ibex-premium-admin {
    max-width: 1050px;
    margin: 0 auto;
    color: #222;
}

.ibex-premium-admin .page-heading {
    margin-bottom: 25px;
}

.ibex-premium-admin .page-heading h1 {
    margin: 0 0 7px;
    font-size: 25px;
    font-weight: 800;
}

.ibex-premium-admin .page-heading p,
.ibex-premium-admin .section-heading p {
    margin: 0;
    color: #777;
    font-size: 13px;
}

.ibex-premium-admin .panel {
    background: #fff;
    border: 1px solid #e9e9e9;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 20px;
}

.ibex-premium-admin .panel h2 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 20px;
}

.ibex-premium-admin .field {
    margin-bottom: 18px;
}

.ibex-premium-admin .field:last-child {
    margin-bottom: 0;
}

.ibex-premium-admin .field label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 700;
}

.ibex-premium-admin input:not([type="checkbox"]):not([type="color"]),
.ibex-premium-admin textarea {
    display: block;
    width: 100%;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 11px 12px;
    font-size: 13px;
    box-sizing: border-box;
    background: #fff;
}

.ibex-premium-admin input:focus,
.ibex-premium-admin textarea:focus {
    outline: none;
    border-color: #d71920;
}

.ibex-premium-admin .field small {
    display: block;
    color: #888;
    margin-top: 7px;
    font-size: 11px;
}

.ibex-premium-admin .two,
.ibex-premium-admin .color-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.ibex-premium-admin input[type="color"] {
    display: block;
    width: 100%;
    height: 43px;
    padding: 4px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background: #fff;
    cursor: pointer;
}

.ibex-premium-admin .banner-help {
    margin: -8px 0 16px;
    color: #777;
    font-size: 12px;
    line-height: 1.6;
}

.ibex-premium-admin .banner-preview {
    margin-bottom: 14px;
    max-width: 650px;
}

.ibex-premium-admin .banner-preview img {
    display: block;
    width: 100%;
    max-height: 260px;
    object-fit: cover;
    border-radius: 9px;
    border: 1px solid #eee;
}

.ibex-premium-admin .remove-banner-option {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: #b4232b;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}

.ibex-premium-admin .remove-banner-option input {
    width: 16px;
    height: 16px;
    accent-color: #d71920;
}

.ibex-premium-admin .banner-remove-help {
    display: block;
    margin: 7px 0 18px;
    color: #888;
    font-size: 11px;
}

.ibex-premium-admin .empty-banner {
    margin-bottom: 18px;
    padding: 18px;
    border: 1px dashed #ddd;
    border-radius: 8px;
    color: #888;
    font-size: 12px;
    background: #fafafa;
}

.ibex-premium-admin .section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.ibex-premium-admin .section-heading h2 {
    margin-bottom: 5px;
}

.ibex-premium-admin .benefit-item {
    padding: 18px;
    border: 1px solid #e8e8e8;
    border-radius: 10px;
    margin-bottom: 14px;
    background: #fafafa;
}

.ibex-premium-admin .benefit-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.ibex-premium-admin .btn-add,
.ibex-premium-admin .btn-remove,
.ibex-premium-admin .btn-save {
    border: 0;
    border-radius: 8px;
    padding: 10px 15px;
    font-weight: 700;
    font-size: 12px;
    cursor: pointer;
}

.ibex-premium-admin .btn-add {
    color: #fff;
    background: #222;
}

.ibex-premium-admin .btn-remove {
    color: #d71920;
    background: #fff0f0;
}

.ibex-premium-admin .btn-save {
    color: #fff;
    background: #d71920;
    padding: 13px 24px;
}

.ibex-premium-admin .status-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.ibex-premium-admin .status-toggle input {
    width: 17px;
    height: 17px;
    accent-color: #d71920;
}

.ibex-premium-admin .actions {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 30px;
}

.ibex-premium-admin .notice {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.ibex-premium-admin .notice.success {
    background: #eaf8ef;
    color: #176b35;
}

.ibex-premium-admin .notice.error {
    background: #fff0f0;
    color: #a71920;
}

.ibex-premium-admin .notice ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.ibex-premium-admin .empty-benefit {
    color: #888;
    font-size: 13px;
    padding: 15px;
    border: 1px dashed #ddd;
    border-radius: 8px;
}

@media (max-width: 650px) {
    .ibex-premium-admin .panel {
        padding: 17px;
    }

    .ibex-premium-admin .two,
    .ibex-premium-admin .color-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .ibex-premium-admin .section-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('benefitList');
    const addButton = document.getElementById('addBenefit');

    let nextIndex = {{ count($benefits) }};

    function updateEmptyState() {
        const empty = list.querySelector('.empty-benefit');
        const hasItems = list.querySelector('.benefit-item');

        if (!hasItems && !empty) {
            const message = document.createElement('div');
            message.className = 'empty-benefit';
            message.textContent = 'Belum ada benefit. Klik Tambah Benefit untuk membuatnya.';
            list.appendChild(message);
        } else if (hasItems && empty) {
            empty.remove();
        }
    }

    addButton.addEventListener('click', function () {
        const empty = list.querySelector('.empty-benefit');
        if (empty) empty.remove();

        const item = document.createElement('div');
        item.className = 'benefit-item';

        item.innerHTML = `
            <div class="benefit-top">
                <strong>Benefit Baru</strong>
                <button type="button" class="btn-remove">Hapus</button>
            </div>
            <div class="field">
                <label>Icon Bootstrap Icons</label>
                <input type="text" name="benefits[${nextIndex}][icon]"
                       value="bi-check-circle-fill" placeholder="bi-award-fill">
            </div>
            <div class="field">
                <label>Judul Benefit</label>
                <input type="text" name="benefits[${nextIndex}][title]" value="">
            </div>
            <div class="field">
                <label>Deskripsi Benefit</label>
                <textarea name="benefits[${nextIndex}][description]" rows="2"></textarea>
            </div>
        `;

        list.appendChild(item);
        nextIndex++;
    });

    list.addEventListener('click', function (event) {
        if (event.target.classList.contains('btn-remove')) {
            event.target.closest('.benefit-item').remove();
            updateEmptyState();
        }
    });

    updateEmptyState();
});
</script>
@endsection