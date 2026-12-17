@extends('admin.layouts.app')

@section('content')

@php

    $isSizeGuide = $information->slug === 'size-guide';



    $savedContent = old('content', $information->content ?? '');



    $sizeRows = [];



    if ($isSizeGuide && is_string($savedContent)) {

        $decodedSizes = json_decode($savedContent, true);



        if (

            json_last_error() === JSON_ERROR_NONE

            && is_array($decodedSizes)

        ) {

            $sizeRows = $decodedSizes;

        }

    }



    if ($isSizeGuide && empty($sizeRows)) {

        $sizeRows = [

            [

                'size' => 'All Size',

                'length' => 'Sesuai produk',

                'chest' => 'Sesuai produk',

                'sleeve' => 'Sesuai produk',

                'height' => 'Sesuai produk',

            ],

        ];

    }

@endphp



<div class="ibex-information-edit">

    <header class="ibex-page-header">

        <div>

            <div class="ibex-breadcrumb">

                <span>Information</span>

                <i class="bi bi-chevron-right"></i>

                <span>{{ $information->title }}</span>

            </div>



            <h1>Edit Halaman Informasi</h1>

            <p>Perbarui konten, banner, dan pengaturan halaman IBEX Rainwear.</p>

        </div>



        <a href="{{ route('admin.information-pages.index') }}"

           class="ibex-btn ibex-btn-light">

            <i class="bi bi-arrow-left"></i> Kembali

        </a>

    </header>



    @if ($errors->any())

        <div class="ibex-alert">

            <i class="bi bi-exclamation-circle"></i>

            <div>

                <strong>Periksa kembali data berikut.</strong>

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif



    @if (session('success'))

        <div class="ibex-success">

            <i class="bi bi-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif



    <form

        action="{{ route('admin.information-pages.update', $information) }}"

        method="POST"

        enctype="multipart/form-data"

        id="informationForm"

    >

        @csrf

        @method('PUT')



        <div class="ibex-form-layout">

            <main class="ibex-main-column">



                <section class="ibex-panel">

                    <div class="ibex-panel-heading">

                        <div class="ibex-heading-icon">

                            <i class="bi {{ $isSizeGuide ? 'bi-rulers' : 'bi-file-earmark-text' }}"></i>

                        </div>

                        <div>

                            <h2>{{ $isSizeGuide ? 'Size Guide' : 'Informasi Halaman' }}</h2>

                            <p>

                                {{ $isSizeGuide

                                    ? 'Kelola tabel ukuran pakaian yang ditampilkan kepada pelanggan.'

                                    : 'Perbarui identitas dan konten halaman informasi.' }}

                            </p>

                        </div>

                    </div>



                    <div class="ibex-panel-body">

                        <div class="ibex-field">

                            <label for="title">Judul halaman <span>*</span></label>

                            <input

                                id="title"

                                type="text"

                                name="title"

                                value="{{ old('title', $information->title) }}"

                                maxlength="255"

                                required

                                class="@error('title') is-invalid @enderror"

                            >

                            @error('title')

                                <small class="ibex-error">{{ $message }}</small>

                            @enderror

                        </div>



                        <div class="ibex-field">

                            <label for="slug">Slug halaman</label>

                            <div class="ibex-input-prefix">

                                <span>/</span>

                                <input

                                    id="slug"

                                    type="text"

                                    value="{{ $information->slug }}"

                                    readonly

                                >

                            </div>

                            <small class="ibex-help">

                                Slug menjadi identitas halaman dan tidak dapat diubah dari formulir ini.

                            </small>

                        </div>



                        <div class="ibex-field">
                            <label for="description">Deskripsi singkat halaman</label>
                            <textarea id="description" name="description" rows="3" maxlength="2000"
                                placeholder="Tambahkan deskripsi singkat halaman (opsional)">{{ old('description', $information->description) }}</textarea>
                            @error('description')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                            <small class="ibex-help">Deskripsi opsional dan tidak menggantikan konten utama.</small>
                        </div>

                        @if (!$isSizeGuide)

                            <div class="ibex-field ibex-richtext-field">

                                <label for="contentEditor">Konten halaman</label>



                                <div class="ibex-richtext-toolbar"

                                     role="toolbar"

                                     aria-label="Format teks">



                                    <select id="editorFontFamily"

                                            aria-label="Jenis font"

                                            title="Jenis font">

                                        <option value="Times New Roman" selected>Times New Roman</option>

                                        <option value="Arial">Arial</option>

                                        <option value="Georgia">Georgia</option>

                                        <option value="Verdana">Verdana</option>

                                    </select>



                                    <select id="editorFontSize"

                                            aria-label="Ukuran font"

                                            title="Ukuran font">

                                        <option value="12px">12 px</option>

                                        <option value="14px">14 px</option>

                                        <option value="16px" selected>16 px</option>

                                        <option value="18px">18 px</option>

                                        <option value="20px">20 px</option>

                                        <option value="24px">24 px</option>

                                        <option value="28px">28 px</option>

                                        <option value="32px">32 px</option>

                                        <option value="36px">36 px</option>

                                    </select>



                                    <span class="ibex-richtext-separator"></span>



                                    <button type="button" data-command="bold" title="Tebal">

                                        <b>B</b>

                                    </button>

                                    <button type="button" data-command="italic" title="Miring">

                                        <i>I</i>

                                    </button>

                                    <button type="button" data-command="underline" title="Garis bawah">

                                        <u>U</u>

                                    </button>



                                    <span class="ibex-richtext-separator"></span>



                                    <button type="button"

                                            data-command="formatBlock"

                                            data-value="h2"

                                            title="Judul">

                                        H2

                                    </button>

                                    <button type="button"

                                            data-command="formatBlock"

                                            data-value="h3"

                                            title="Subjudul">

                                        H3

                                    </button>

                                    <button type="button"

                                            data-command="insertUnorderedList"

                                            title="Bullet list">

                                        ☷

                                    </button>

                                    <button type="button"

                                            data-command="insertOrderedList"

                                            title="Numbering">

                                        1.

                                    </button>

                                    <button type="button"

                                            data-command="createLink"

                                            title="Tambah tautan">

                                        Link

                                    </button>

                                    <button type="button"

                                            data-command="removeFormat"

                                            title="Hapus format">

                                        Tx

                                    </button>

                                </div>



                                <div

                                    id="contentEditor"

                                    class="ibex-richtext-editor"

                                    contenteditable="true"

                                    role="textbox"

                                    aria-multiline="true"

                                    data-placeholder="Tulis isi informasi di sini..."

                                ></div>



                                <textarea

                                    id="content"

                                    name="content"

                                    hidden

                                >{{ $savedContent }}</textarea>



                                <small class="ibex-help">

                                    Pilih teks terlebih dahulu untuk mengubah font, ukuran, atau formatnya.

                                    Perubahan akan ikut disimpan saat formulir disimpan.

                                </small>



                                @error('content')

                                    <small class="ibex-error">{{ $message }}</small>

                                @enderror

                            </div>

                        @else

                            {{-- Bagian Size Guide dipertahankan pada bagian lanjutan file. --}}

                        @endif

                    </div>

                </section>



                                @if ($isSizeGuide)

                    <section class="ibex-panel">

                        <div class="ibex-panel-heading">

                            <div class="ibex-heading-icon">

                                <i class="bi bi-rulers"></i>

                            </div>

                            <div>

                                <h2>Tabel Ukuran</h2>

                                <p>Kelola informasi ukuran produk.</p>

                            </div>

                        </div>



                        <div class="ibex-panel-body">

                            <div class="ibex-size-editor">

                                <div class="ibex-size-heading">

                                    <div>

                                        <h3>Tabel Ukuran</h3>

                                        <p>Isi ukuran pakaian sesuai standar produk IBEX Rainwear.</p>

                                    </div>



                                    <button type="button"

                                            class="ibex-btn ibex-btn-primary ibex-add-size"

                                            id="addSizeRow">

                                        <i class="bi bi-plus-lg"></i>

                                        Tambah Ukuran

                                    </button>

                                </div>



                                <div class="ibex-size-table-wrap">

                                    <table class="ibex-size-table">

                                        <thead>

                                            <tr>

                                                <th>Size</th>

                                                <th>Panjang</th>

                                                <th>Lebar Dada</th>

                                                <th>Panjang Lengan</th>

                                                <th>Tinggi Badan</th>

                                                <th>Aksi</th>

                                            </tr>

                                        </thead>

                                        <tbody id="sizeTableBody">

    @foreach ($sizeRows as $size)

        <tr>

            <td>

                <input

                    class="size-input size-name"

                    value="{{ $size['size'] ?? '' }}"

                    aria-label="Ukuran"

                >

            </td>



            <td>

                <input

                    class="size-input"

                    value="{{ $size['length'] ?? '' }}"

                    aria-label="Panjang"

                >

            </td>



            <td>

                <input

                    class="size-input"

                    value="{{ $size['chest'] ?? '' }}"

                    aria-label="Lebar dada"

                >

            </td>



            <td>

                <input

                    class="size-input"

                    value="{{ $size['sleeve'] ?? '' }}"

                    aria-label="Panjang lengan"

                >

            </td>



            <td>

                <input

                    class="size-input"

                    value="{{ $size['height'] ?? '' }}"

                    aria-label="Tinggi badan"

                >

            </td>



            <td>

                <button

                    type="button"

                    class="ibex-delete-size"

                    aria-label="Hapus ukuran"

                >

                    <i class="bi bi-trash3"></i>

                </button>

            </td>

        </tr>

    @endforeach

</tbody>

                                    </table>

                                </div>



                                <div class="ibex-size-note">

                                    <i class="bi bi-info-circle"></i>

                                    <span>Data ukuran disimpan dalam kolom konten halaman.</span>

                                </div>



                                <textarea name="content" id="sizeGuideContent" hidden>{{ $savedContent }}</textarea>

                            </div>

                        </div>

                    </section>

                @endif



                @if ($information->slug === 'about')

                    @php

                        $aboutFields = [

                            'commitment_title' => [

                                'label' => 'Judul Komitmen',

                                'default' => 'Komitmen Kami',

                            ],

                            'commitment_1_title' => [

                                'label' => 'Komitmen 1 - Judul',

                                'default' => 'Fungsional',

                            ],

                            'commitment_1_text' => [

                                'label' => 'Komitmen 1 - Deskripsi',

                                'default' => 'Menghadirkan pilihan perlengkapan hujan untuk mendukung mobilitas dan kebutuhan pelanggan dalam aktivitas sehari-hari.',

                            ],

                            'commitment_2_title' => [

                                'label' => 'Komitmen 2 - Judul',

                                'default' => 'Kenyamanan',

                            ],

                            'commitment_2_text' => [

                                'label' => 'Komitmen 2 - Deskripsi',

                                'default' => 'Mengutamakan kenyamanan penggunaan agar pelanggan dapat memilih produk sesuai kebutuhan dan aktivitasnya.',

                            ],

                            'commitment_3_title' => [

                                'label' => 'Komitmen 3 - Judul',

                                'default' => 'Pilihan Produk',

                            ],

                            'commitment_3_text' => [

                                'label' => 'Komitmen 3 - Deskripsi',

                                'default' => 'Menyediakan variasi produk jas hujan dan poncho untuk kebutuhan penggunaan yang berbeda.',

                            ],

                            'commitment_4_title' => [

                                'label' => 'Komitmen 4 - Judul',

                                'default' => 'Pelayanan',

                            ],

                            'commitment_4_text' => [

                                'label' => 'Komitmen 4 - Deskripsi',

                                'default' => 'Berupaya memberikan informasi produk dan bantuan pelanggan yang jelas selama proses berbelanja di IBEX Rainwear.',

                            ],

                            'vision_title' => [

                                'label' => 'Judul Visi',

                                'default' => 'Visi Kami',

                            ],

                            'vision_text' => [

                                'label' => 'Isi Visi',

                                'default' => 'Menjadi pilihan perlengkapan hujan yang dapat diandalkan untuk menunjang aktivitas masyarakat Indonesia dalam berbagai kondisi cuaca.',

                            ],

                            'quote' => [

                                'label' => 'Kutipan Brand',

                                'default' => 'Hujan bukan alasan untuk berhenti melangkah. Bersiaplah menghadapi cuaca bersama IBEX Rainwear.',

                            ],

                            'cta_title' => [

                                'label' => 'Judul CTA',

                                'default' => 'Temukan Produk IBEX',

                            ],

                            'cta_text' => [

                                'label' => 'Deskripsi CTA',

                                'default' => 'Pilih perlengkapan hujan yang sesuai dengan kebutuhan Anda.',

                            ],

                            'cta_button' => [

                                'label' => 'Teks Tombol CTA',

                                'default' => 'JELAJAHI PRODUK',

                            ],

                            'cta_url' => [

                                'label' => 'URL Tombol CTA',

                                'default' => '/new',

                            ],

                        ];



                        $savedAbout = $information->about_content ?? [];

                    @endphp



                    <section class="ibex-panel">

                        <div class="ibex-panel-heading">

                            <div class="ibex-heading-icon">

                                <i class="bi bi-pencil-square"></i>

                            </div>

                            <div>

                                <h2>Konten Tambahan About IBEX</h2>

                                <p>Kelola bagian Komitmen, Visi, kutipan, dan tombol pada halaman About.</p>

                            </div>

                        </div>



                        <div class="ibex-panel-body">

                            @foreach ($aboutFields as $key => $field)

                                <div class="ibex-field">

                                    <label for="about_{{ $key }}">{{ $field['label'] }}</label>



                                    @if (str_ends_with($key, '_text') || $key === 'quote')

                                        <textarea

                                            id="about_{{ $key }}"

                                            name="about_content[{{ $key }}]"

                                            rows="3"

                                        >{{ old('about_content.' . $key, $savedAbout[$key] ?? $field['default']) }}</textarea>

                                    @else

                                        <input

                                            id="about_{{ $key }}"

                                            type="text"

                                            name="about_content[{{ $key }}]"

                                            value="{{ old('about_content.' . $key, $savedAbout[$key] ?? $field['default']) }}"

                                        >

                                    @endif



                                    @error('about_content.' . $key)

                                        <small class="ibex-error">{{ $message }}</small>

                                    @enderror

                                </div>

                            @endforeach

                        </div>

                    </section>

                @endif



                <section class="ibex-panel">

                    <div class="ibex-panel-heading">

                        <div class="ibex-heading-icon">

                            <i class="bi bi-image"></i>

                        </div>

                        <div>

                            <h2>Banner Halaman</h2>

                            <p>Kelola gambar utama halaman informasi.</p>

                        </div>

                    </div>



                    <div class="ibex-panel-body">

                        <div class="ibex-banner-guideline">

                            <i class="bi bi-info-circle"></i>

                            <div>

                                <strong>Ukuran yang disarankan: 1920 × 450 px</strong>

                                <span>Format JPG, JPEG, PNG, atau WebP. Maksimal 5 MB.</span>

                            </div>

                        </div>



                        @if ($information->banner_image)

                            <div class="ibex-current-banner">

                                <div class="ibex-preview-heading">

                                    <strong>Banner saat ini</strong>

                                    <span class="ibex-current-label">

                                        <i class="bi bi-check-circle"></i> Tersimpan

                                    </span>

                                </div>



                                <img

                                    src="{{ asset('storage/' . $information->banner_image) }}"

                                    alt="Banner {{ $information->title }}"

                                    class="ibex-banner-image"

                                >



                                <label class="ibex-remove-banner">

                                    <input

                                        type="checkbox"

                                        name="remove_banner"

                                        value="1"

                                        {{ old('remove_banner') ? 'checked' : '' }}

                                    >

                                    <span>Hapus banner saat ini</span>

                                </label>

                            </div>

                        @else

                            <div class="ibex-no-banner">

                                <i class="bi bi-image"></i>

                                <span>Belum ada banner yang diunggah.</span>

                            </div>

                        @endif



                        <label for="banner_image" class="ibex-upload-box">

                            <span class="ibex-upload-icon">

                                <i class="bi bi-cloud-arrow-up"></i>

                            </span>

                            <strong>Pilih banner baru</strong>

                            <span>Gambar baru akan menggantikan banner lama saat disimpan.</span>

                            <span class="ibex-upload-file" id="selectedFileName">

                                Belum ada gambar dipilih

                            </span>

                            <input

                                id="banner_image"

                                type="file"

                                name="banner_image"

                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"

                            >

                        </label>



                        @error('banner_image')

                            <small class="ibex-error">{{ $message }}</small>

                        @enderror



                        <div class="ibex-preview" id="previewWrap" hidden>

                            <div class="ibex-preview-heading">

                                <strong>Pratinjau banner baru</strong>

                                <button type="button" id="removePreview" class="ibex-remove-preview">

                                    <i class="bi bi-x-circle"></i> Batalkan pilihan

                                </button>

                            </div>

                            <img id="bannerPreview" alt="Pratinjau banner baru">
                        </div>

                        <hr style="border:0;border-top:1px solid #edf0f3;margin:24px 0;">

                        <div class="ibex-field">
                            <label for="banner_mobile">Banner khusus mobile (opsional)</label>
                            @if ($information->banner_mobile)
                                <div class="ibex-current-banner">
                                    <div class="ibex-preview-heading">
                                        <strong>Banner mobile saat ini</strong>
                                        <span class="ibex-current-label"><i class="bi bi-check-circle"></i> Tersimpan</span>
                                    </div>
                                    <img src="{{ asset('storage/' . $information->banner_mobile) }}"
                                         alt="Banner mobile {{ $information->title }}"
                                         class="ibex-banner-image" style="max-width:420px;">
                                    <label class="ibex-remove-banner">
                                        <input type="checkbox" name="remove_banner_mobile" value="1"
                                            {{ old('remove_banner_mobile') ? 'checked' : '' }}>
                                        <span>Hapus banner mobile saat ini</span>
                                    </label>
                                </div>
                            @else
                                <div class="ibex-no-banner">
                                    <i class="bi bi-phone"></i>
                                    <span>Belum ada banner khusus mobile. Banner desktop digunakan sebagai cadangan.</span>
                                </div>
                            @endif
                            <input id="banner_mobile" type="file" name="banner_mobile"
                                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            <small class="ibex-help">Gunakan gambar portrait atau komposisi khusus ponsel. Maksimal 5 MB.</small>
                            @error('banner_mobile')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-preview" id="mobilePreviewWrap" hidden>
                            <div class="ibex-preview-heading">
                                <strong>Pratinjau banner mobile baru</strong>
                                <button type="button" id="removeMobilePreview" class="ibex-remove-preview">
                                    <i class="bi bi-x-circle"></i> Batalkan pilihan
                                </button>
                            </div>
                            <img id="mobileBannerPreview" alt="Pratinjau banner mobile baru" style="max-width:420px;">
                        </div>

                        <hr style="border:0;border-top:1px solid #edf0f3;margin:24px 0;">

                        <div class="ibex-field">
                            <label for="banner_height_desktop">Tinggi area banner desktop (px)</label>
                            <input id="banner_height_desktop" type="number" name="banner_height_desktop"
                                   min="100" max="1000"
                                   value="{{ old('banner_height_desktop', $information->banner_height_desktop ?? 400) }}">
                            @error('banner_height_desktop')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="banner_height_mobile">Tinggi area banner mobile (px)</label>
                            <input id="banner_height_mobile" type="number" name="banner_height_mobile"
                                   min="80" max="800"
                                   value="{{ old('banner_height_mobile', $information->banner_height_mobile ?? 220) }}">
                            @error('banner_height_mobile')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="banner_fit">Cara menampilkan gambar</label>
                            <select id="banner_fit" name="banner_fit">
                                <option value="cover" {{ old('banner_fit', $information->banner_fit ?? 'cover') === 'cover' ? 'selected' : '' }}>Cover — area penuh, gambar dapat terpotong</option>
                                <option value="contain" {{ old('banner_fit', $information->banner_fit ?? 'cover') === 'contain' ? 'selected' : '' }}>Contain — seluruh gambar terlihat, area kosong dapat muncul</option>
                            </select>
                            @error('banner_fit')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="ibex-field">
                            <label for="banner_position">Posisi gambar</label>
                            <select id="banner_position" name="banner_position">
                                @foreach (['center' => 'Tengah', 'left' => 'Kiri', 'right' => 'Kanan', 'top' => 'Atas', 'bottom' => 'Bawah'] as $positionValue => $positionLabel)
                                    <option value="{{ $positionValue }}"
                                        {{ old('banner_position', $information->banner_position ?? 'center') === $positionValue ? 'selected' : '' }}>
                                        {{ $positionLabel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('banner_position')
                                <small class="ibex-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                </section>



                <section class="ibex-panel ibex-system-panel">

                    <div class="ibex-panel-heading">

                        <div class="ibex-heading-icon">

                            <i class="bi bi-clock-history"></i>

                        </div>

                        <div>

                            <h2>Informasi Sistem</h2>

                            <p>Riwayat data halaman.</p>

                        </div>

                    </div>



                    <div class="ibex-system-grid">

                        <div>

                            <span>Dibuat pada</span>

                            <strong>{{ $information->created_at?->format('d M Y, H:i') ?? '-' }}</strong>

                        </div>

                        <div>

                            <span>Terakhir diperbarui</span>

                            <strong>{{ $information->updated_at?->format('d M Y, H:i') ?? '-' }}</strong>

                        </div>

                    </div>

                </section>

            </main>



                        <aside class="ibex-side-column">

                <section class="ibex-panel">

                    <div class="ibex-panel-heading">

                        <div class="ibex-heading-icon">

                            <i class="bi bi-sliders"></i>

                        </div>

                        <div>

                            <h2>Publishing</h2>

                            <p>Pengaturan publikasi halaman.</p>

                        </div>

                    </div>



                    <div class="ibex-panel-body">

                        <div class="ibex-field">

                            <label for="status">Status</label>

                            <select id="status" name="status" required>

                                <option value="1" {{ old('status', $information->status ? '1' : '0') == '1' ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option value="0" {{ old('status', $information->status ? '1' : '0') == '0' ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                            <small class="ibex-help">Pilih status halaman.</small>

                        </div>



                        <div class="ibex-field">
                            <label for="show_in_nav">Navigasi Sidebar</label>
                            <label style="display:flex;align-items:center;gap:9px;font-weight:400;">
                                <input type="checkbox" name="show_in_nav" id="show_in_nav" value="1"
                                    {{ old('show_in_nav', $information->show_in_nav ?? false) ? 'checked' : '' }}
                                    style="width:17px;height:17px;accent-color:#ed1c24;">
                                <span>Tampilkan di sidebar informasi</span>
                            </label>
                            <small class="ibex-help">Pengaturan ini digunakan untuk halaman dinamis pada navigasi informasi.</small>
                        </div>

                        <div class="ibex-field">

                            <label for="sort_order">Urutan tampilan</label>

                            <input

                                id="sort_order"

                                type="number"

                                name="sort_order"

                                min="0"

                                value="{{ old('sort_order', $information->sort_order) }}"

                                required

                            >

                            <small class="ibex-help">Angka lebih kecil tampil lebih dahulu.</small>

                        </div>

                    </div>

                </section>



                <section class="ibex-action-panel">

                    <div class="ibex-action-title">Simpan perubahan</div>

                    <p>Pastikan perubahan sudah sesuai sebelum menyimpan.</p>



                    <button type="submit" class="ibex-btn ibex-btn-primary">

                        <i class="bi bi-check2-circle"></i>

                        Simpan Perubahan

                    </button>



                    <a href="{{ route('admin.information-pages.index') }}"

                       class="ibex-btn ibex-btn-light">

                        Batal

                    </a>

                </section>

            </aside>

        </div>

    </form>

</div>



<style>

.ibex-information-edit {

    --ibex-red: #ed1c24;

    --ibex-red-dark: #c9151c;

    --ibex-text: #202124;

    --ibex-muted: #7b8089;

    --ibex-border: #e6e8ec;

    width: 100%;

    max-width: 1500px;

    margin: 0 auto;

    padding: 28px 30px 48px;

    color: var(--ibex-text);

    font-family: 'Poppins', sans-serif;

}



.ibex-information-edit *,

.ibex-information-edit *::before,

.ibex-information-edit *::after {

    box-sizing: border-box;

}



.ibex-information-edit .ibex-page-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    margin-bottom: 25px;

    flex-wrap: wrap;

}



.ibex-information-edit .ibex-breadcrumb {

    display: flex;

    align-items: center;

    gap: 9px;

    color: #999;

    font-size: 11px;

    margin-bottom: 8px;

}



.ibex-information-edit .ibex-breadcrumb i {

    color: #bbb;

    font-size: 9px;

}



.ibex-information-edit h1 {

    margin: 0;

    font-size: 26px;

    line-height: 1.35;

    font-weight: 750;

    letter-spacing: -.5px;

}



.ibex-information-edit .ibex-page-header p {

    margin: 7px 0 0;

    color: var(--ibex-muted);

    font-size: 12px;

    line-height: 1.7;

}



.ibex-information-edit .ibex-form-layout {

    display: grid;

    grid-template-columns: minmax(0, 1fr) 310px;

    gap: 22px;

    align-items: start;

}



.ibex-information-edit .ibex-main-column,

.ibex-information-edit .ibex-side-column {

    min-width: 0;

}



.ibex-information-edit .ibex-panel,

.ibex-information-edit .ibex-action-panel {

    margin-bottom: 20px;

    overflow: hidden;

    background: #fff;

    border: 1px solid var(--ibex-border);

    border-radius: 13px;

    box-shadow: 0 3px 12px rgba(20, 25, 35, .025);

}



.ibex-information-edit .ibex-panel-heading {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 19px 22px;

    border-bottom: 1px solid #edf0f3;

}



.ibex-information-edit .ibex-heading-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    flex: 0 0 39px;

    width: 39px;

    height: 39px;

    background: #fff0f0;

    color: var(--ibex-red);

    border-radius: 10px;

    font-size: 17px;

}



.ibex-information-edit .ibex-panel-heading h2 {

    margin: 0 0 4px;

    font-size: 14px;

    font-weight: 700;

}



.ibex-information-edit .ibex-panel-heading p {

    margin: 0;

    color: var(--ibex-muted);

    font-size: 11px;

    line-height: 1.6;

}



.ibex-information-edit .ibex-panel-body {

    padding: 23px;

}



.ibex-information-edit .ibex-field {

    margin-bottom: 22px;

}



.ibex-information-edit .ibex-field:last-child {

    margin-bottom: 0;

}



.ibex-information-edit .ibex-field label {

    display: block;

    margin-bottom: 8px;

    color: #30343a;

    font-size: 12px;

    font-weight: 650;

}



.ibex-information-edit .ibex-field label span {

    color: var(--ibex-red);

}



.ibex-information-edit .ibex-field input:not([type="checkbox"]),

.ibex-information-edit .ibex-field textarea,

.ibex-information-edit .ibex-field select {

    display: block;

    width: 100%;

    min-height: 44px;

    padding: 11px 13px;

    color: #24262a;

    background: #fff;

    border: 1px solid #dfe2e7;

    border-radius: 8px;

    font: 12px 'Poppins', sans-serif;

    outline: none;

    transition: .18s;

}



.ibex-information-edit .ibex-field textarea {

    min-height: 100px;

    resize: vertical;

    line-height: 1.8;

}



.ibex-information-edit .ibex-field input:focus,

.ibex-information-edit .ibex-field textarea:focus,

.ibex-information-edit .ibex-field select:focus {

    border-color: var(--ibex-red);

    box-shadow: 0 0 0 3px rgba(237, 28, 36, .09);

}



.ibex-information-edit .ibex-field .is-invalid {

    border-color: #d93025 !important;

}



.ibex-information-edit .ibex-input-prefix {

    display: flex;

    align-items: center;

    overflow: hidden;

    border: 1px solid #dfe2e7;

    border-radius: 8px;

    background: #f7f8fa;

}



.ibex-information-edit .ibex-input-prefix span {

    padding-left: 13px;

    color: #999;

}



.ibex-information-edit .ibex-input-prefix input {

    border: 0 !important;

    box-shadow: none !important;

    background: transparent !important;

    color: #858a92 !important;

}



.ibex-information-edit .ibex-help {

    display: block;

    margin-top: 7px;

    color: #9297a0;

    font-size: 10px;

    line-height: 1.7;

}



.ibex-information-edit .ibex-error {

    display: block;

    margin-top: 7px;

    color: #c62828;

    font-size: 11px;

}



.ibex-information-edit .ibex-banner-guideline {

    display: flex;

    gap: 11px;

    padding: 13px 15px;

    margin-bottom: 17px;

    color: #555;

    background: #f7f8fa;

    border: 1px solid #eceef1;

    border-radius: 9px;

}



.ibex-information-edit .ibex-banner-guideline > i {

    color: var(--ibex-red);

    font-size: 17px;

}



.ibex-information-edit .ibex-banner-guideline strong,

.ibex-information-edit .ibex-banner-guideline span {

    display: block;

}



.ibex-information-edit .ibex-banner-guideline strong {

    margin-bottom: 4px;

    font-size: 11px;

}



.ibex-information-edit .ibex-banner-guideline span {

    color: #898e97;

    font-size: 10px;

    line-height: 1.6;

}



.ibex-information-edit .ibex-current-banner {

    margin-bottom: 20px;

}



.ibex-information-edit .ibex-preview-heading {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 12px;

    margin-bottom: 10px;

}



.ibex-information-edit .ibex-preview-heading strong {

    font-size: 12px;

}



.ibex-information-edit .ibex-current-label {

    color: #28864b;

    font-size: 10px;

}



.ibex-information-edit .ibex-banner-image,

.ibex-information-edit #bannerPreview {

    display: block;

    width: 100%;

    max-height: 320px;

    aspect-ratio: 1920 / 450;

    object-fit: contain;

    background: #f5f6f8;

    border: 1px solid var(--ibex-border);

    border-radius: 9px;

}



.ibex-information-edit .ibex-remove-banner {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-top: 12px;

    color: #b6232a;

    font-size: 11px;

    cursor: pointer;

}



.ibex-information-edit .ibex-remove-banner input {

    accent-color: var(--ibex-red);

}



.ibex-information-edit .ibex-no-banner {

    display: flex;

    align-items: center;

    justify-content: center;

    flex-direction: column;

    gap: 8px;

    min-height: 100px;

    margin-bottom: 18px;

    background: #f8f9fb;

    color: #8b9099;

    border: 1px dashed #dfe2e7;

    border-radius: 9px;

    font-size: 11px;

}



.ibex-information-edit .ibex-no-banner i {

    font-size: 25px;

    color: #bbb;

}



.ibex-information-edit .ibex-upload-box {

    display: flex;

    align-items: center;

    justify-content: center;

    flex-direction: column;

    gap: 7px;

    min-height: 155px;

    padding: 20px;

    background: #fcfcfd;

    border: 1px dashed #cfd3da;

    border-radius: 10px;

    text-align: center;

    cursor: pointer;

}



.ibex-information-edit .ibex-upload-box:hover {

    background: #fff8f8;

    border-color: var(--ibex-red);

}



.ibex-information-edit .ibex-upload-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 42px;

    height: 42px;

    background: #fff0f0;

    color: var(--ibex-red);

    border-radius: 50%;

    font-size: 20px;

}



.ibex-information-edit .ibex-upload-box strong {

    font-size: 12px;

}



.ibex-information-edit .ibex-upload-box > span:not(.ibex-upload-icon) {

    color: #9297a0;

    font-size: 10px;

}



.ibex-information-edit .ibex-upload-file {

    color: #d71920 !important;

    font-weight: 600;

}



.ibex-information-edit .ibex-upload-box input {

    position: absolute;

    width: 1px;

    height: 1px;

    opacity: 0;

    pointer-events: none;

}



.ibex-information-edit .ibex-preview {

    margin-top: 18px;

}



.ibex-information-edit .ibex-remove-preview {

    color: #bd2027;

    background: transparent;

    border: 0;

    font: 11px 'Poppins', sans-serif;

    cursor: pointer;

}



.ibex-information-edit .ibex-btn {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    width: 100%;

    min-height: 43px;

    padding: 10px 15px;

    border: 1px solid transparent;

    border-radius: 8px;

    font: 600 12px 'Poppins', sans-serif;

    text-decoration: none;

    cursor: pointer;

    transition: .18s;

}



.ibex-information-edit .ibex-btn-primary {

    color: #fff;

    background: var(--ibex-red);

    border-color: var(--ibex-red);

}



.ibex-information-edit .ibex-btn-primary:hover {

    color: #fff;

    background: var(--ibex-red-dark);

}



.ibex-information-edit .ibex-btn-light {

    color: #4b5058;

    background: #fff;

    border-color: #dfe2e7;

}



.ibex-information-edit .ibex-btn-light:hover {

    background: #f7f8fa;

    color: #222;

}



.ibex-information-edit .ibex-page-header .ibex-btn {

    width: auto;

    min-width: 115px;

}



.ibex-information-edit .ibex-action-panel {

    padding: 19px;

}



.ibex-information-edit .ibex-action-title {

    font-size: 13px;

    font-weight: 700;

}



.ibex-information-edit .ibex-action-panel p {

    margin: 6px 0 17px;

    color: #8a8f98;

    font-size: 10px;

    line-height: 1.6;

}



.ibex-information-edit .ibex-action-panel .ibex-btn-light {

    margin-top: 9px;

}



.ibex-information-edit .ibex-system-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

    padding: 20px 23px;

}



.ibex-information-edit .ibex-system-grid span,

.ibex-information-edit .ibex-system-grid strong {

    display: block;

}



.ibex-information-edit .ibex-system-grid span {

    margin-bottom: 6px;

    color: #9297a0;

    font-size: 10px;

}



.ibex-information-edit .ibex-system-grid strong {

    color: #434850;

    font-size: 11px;

    overflow-wrap: anywhere;

}



.ibex-information-edit .ibex-size-heading {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 14px;

    margin-bottom: 15px;

}



.ibex-information-edit .ibex-size-heading h3 {

    margin: 0 0 5px;

    font-size: 14px;

}



.ibex-information-edit .ibex-size-heading p {

    margin: 0;

    color: #9297a0;

    font-size: 10px;

    line-height: 1.6;

}



.ibex-information-edit .ibex-add-size {

    width: auto;

    flex-shrink: 0;

    min-height: 37px;

    font-size: 11px;

}



.ibex-information-edit .ibex-size-table-wrap {

    overflow-x: auto;

    border: 1px solid var(--ibex-border);

    border-radius: 9px;

}



.ibex-information-edit .ibex-size-table {

    width: 100%;

    min-width: 710px;

    border-collapse: collapse;

}



.ibex-information-edit .ibex-size-table th {

    padding: 12px 9px;

    text-align: left;

    color: #777d86;

    background: #f7f8fa;

    border-bottom: 1px solid var(--ibex-border);

    font-size: 10px;

    white-space: nowrap;

}



.ibex-information-edit .ibex-size-table td {

    padding: 8px;

    border-bottom: 1px solid #edf0f3;

}



.ibex-information-edit .ibex-size-table tbody tr:last-child td {

    border-bottom: 0;

}



.ibex-information-edit .size-input {

    width: 100%;

    min-width: 75px;

    height: 37px;

    padding: 8px;

    border: 1px solid #dfe2e7;

    border-radius: 6px;

    font: 11px 'Poppins', sans-serif;

    outline: none;

}



.ibex-information-edit .size-input:focus {

    border-color: var(--ibex-red);

    box-shadow: 0 0 0 2px rgba(237, 28, 36, .08);

}



.ibex-information-edit .size-name {

    min-width: 58px;

    font-weight: 700;

}



.ibex-information-edit .ibex-delete-size {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 32px;

    height: 32px;

    color: #b6232a;

    background: #fff5f5;

    border: 1px solid #f1dada;

    border-radius: 6px;

    cursor: pointer;

}



.ibex-information-edit .ibex-delete-size:hover {

    background: #ffe7e7;

}



.ibex-information-edit .ibex-size-note {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-top: 12px;

    padding: 11px 12px;

    color: #777d86;

    background: #f7f8fa;

    border-radius: 7px;

    font-size: 10px;

    line-height: 1.6;

}



.ibex-information-edit .ibex-size-note i {

    color: var(--ibex-red);

}



.ibex-information-edit .ibex-alert,

.ibex-information-edit .ibex-success {

    display: flex;

    align-items: flex-start;

    gap: 11px;

    padding: 14px 16px;

    margin-bottom: 20px;

    border-radius: 9px;

    font-size: 11px;

    line-height: 1.7;

}



.ibex-information-edit .ibex-alert {

    color: #982c2c;

    background: #fff5f5;

    border: 1px solid #f1d2d2;

}



.ibex-information-edit .ibex-success {

    color: #267341;

    background: #f0faf3;

    border: 1px solid #d1ebd8;

}



.ibex-information-edit .ibex-alert > i,

.ibex-information-edit .ibex-success > i {

    font-size: 17px;

}



.ibex-information-edit .ibex-alert ul {

    margin: 5px 0 0;

    padding-left: 18px;

}



/* Rich text editor */

.ibex-richtext-field .ibex-richtext-toolbar {

    display: flex;

    flex-wrap: wrap;

    align-items: center;

    gap: 6px;

    padding: 9px;

    background: #f7f8fa;

    border: 1px solid #dfe3e8;

    border-bottom: 0;

    border-radius: 9px 9px 0 0;

}



.ibex-richtext-field .ibex-richtext-toolbar button,

.ibex-richtext-field .ibex-richtext-toolbar select {

    min-width: 35px;

    height: 35px;

    padding: 0 9px;

    border: 1px solid #d9dee5;

    border-radius: 6px;

    background: #fff;

    color: #20242a;

    font: 12px 'Poppins', sans-serif;

    cursor: pointer;

}



.ibex-richtext-field .ibex-richtext-toolbar select {

    max-width: 165px;

}



.ibex-richtext-field .ibex-richtext-toolbar button:hover,

.ibex-richtext-field .ibex-richtext-toolbar button:focus {

    background: #fff0f0;

    border-color: #f21b2b;

    color: #d91020;

}



.ibex-richtext-field .ibex-richtext-separator {

    height: 22px;

    border-left: 1px solid #d4d8de;

    margin: 0 3px;

}



.ibex-richtext-field .ibex-richtext-editor {

    min-height: 300px;

    padding: 16px;

    border: 1px solid #d9dee5;

    border-radius: 0 0 9px 9px;

    background: #fff;

    color: #252a31;

    font-family: 'Times New Roman', serif;

    font-size: 16px;

    line-height: 1.8;

    outline: none;

    overflow-wrap: anywhere;

}



.ibex-richtext-field .ibex-richtext-editor:focus {

    border-color: #f21b2b;

    box-shadow: 0 0 0 3px rgba(242, 27, 43, .08);

}



.ibex-richtext-field .ibex-richtext-editor:empty:before {

    content: attr(data-placeholder);

    color: #9aa1ac;

    pointer-events: none;

}



.ibex-richtext-field .ibex-richtext-editor h2 {

    font-size: 1.5em;

    font-weight: 700;

    margin: .6em 0;

}



.ibex-richtext-field .ibex-richtext-editor h3 {

    font-size: 1.2em;

    font-weight: 700;

    margin: .6em 0;

}



.ibex-richtext-field .ibex-richtext-editor ul,

.ibex-richtext-field .ibex-richtext-editor ol {

    padding-left: 28px;

}



@media (max-width: 1050px) {

    .ibex-information-edit .ibex-form-layout {

        grid-template-columns: minmax(0, 1fr) 275px;

        gap: 16px;

    }



    .ibex-information-edit {

        padding: 24px 20px 40px;

    }

}



@media (max-width: 800px) {

    .ibex-information-edit .ibex-form-layout {

        grid-template-columns: 1fr;

    }



    .ibex-information-edit .ibex-side-column {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 14px;

        align-items: start;

    }



    .ibex-information-edit .ibex-panel,

    .ibex-information-edit .ibex-action-panel {

        margin-bottom: 16px;

    }

}



@media (max-width: 560px) {

    .ibex-information-edit {

        padding: 20px 13px 30px;

    }



    .ibex-information-edit h1 {

        font-size: 22px;

    }



    .ibex-information-edit .ibex-panel-heading,

    .ibex-information-edit .ibex-panel-body {

        padding: 16px;

    }



    .ibex-information-edit .ibex-side-column {

        display: block;

    }



    .ibex-information-edit .ibex-page-header .ibex-btn {

        width: 100%;

    }



    .ibex-information-edit .ibex-size-heading {

        align-items: flex-start;

        flex-direction: column;

    }



    .ibex-information-edit .ibex-system-grid {

        grid-template-columns: 1fr;

        padding: 17px;

    }

}

</style>



<script>

document.addEventListener('DOMContentLoaded', function () {

    const editor = document.getElementById('contentEditor');

    const field = document.getElementById('content');

    const form = document.getElementById('informationForm');

    const fontFamily = document.getElementById('editorFontFamily');

    const fontSize = document.getElementById('editorFontSize');



    if (editor && field) {

        editor.innerHTML = field.value || '';



        let savedRange = null;



        function saveSelection() {

            const selection = window.getSelection();



            if (

                selection &&

                selection.rangeCount > 0 &&

                editor.contains(selection.anchorNode)

            ) {

                savedRange = selection.getRangeAt(0).cloneRange();

            }

        }



        function restoreSelection() {

            editor.focus();



            if (!savedRange) {

                return false;

            }



            const selection = window.getSelection();

            selection.removeAllRanges();

            selection.addRange(savedRange);



            return true;

        }



        function syncContent() {

            field.value = editor.innerHTML;

        }



        function applyStyle(property, value) {

            restoreSelection();



            const selection = window.getSelection();



            if (!selection || selection.rangeCount === 0) {

                return;

            }



            const range = selection.getRangeAt(0);



            if (!editor.contains(range.commonAncestorContainer)) {

                return;

            }



            if (range.collapsed) {

                alert('Pilih teks yang ingin diubah terlebih dahulu.');

                return;

            }



            const span = document.createElement('span');

            span.style[property] = value;



            try {

                const contents = range.extractContents();

                span.appendChild(contents);

                range.insertNode(span);



                const newRange = document.createRange();

                newRange.selectNodeContents(span);



                selection.removeAllRanges();

                selection.addRange(newRange);



                savedRange = newRange.cloneRange();

                syncContent();

            } catch (error) {

                console.error('Gagal menerapkan format teks:', error);

            }

        }



        editor.addEventListener('mouseup', saveSelection);

        editor.addEventListener('keyup', saveSelection);



        editor.addEventListener('input', function () {

            syncContent();

            saveSelection();

        });



        editor.addEventListener('blur', syncContent);



        if (fontFamily) {

            fontFamily.addEventListener('change', function () {

                applyStyle('fontFamily', fontFamily.value);

            });

        }



        if (fontSize) {

            fontSize.addEventListener('change', function () {

                applyStyle('fontSize', fontSize.value);

            });

        }



        document.querySelectorAll(

            '.ibex-richtext-toolbar button[data-command]'

        ).forEach(function (button) {

            button.addEventListener('mousedown', function (event) {

                event.preventDefault();

                saveSelection();

            });



            button.addEventListener('click', function () {

                restoreSelection();



                const command = button.dataset.command;



                if (command === 'createLink') {

                    const url = window.prompt(

                        'Masukkan URL tautan (contoh: https\://example.com):'

                    );



                    if (url) {

                        document.execCommand('createLink', false, url);

                    }

                } else if (command === 'formatBlock') {

                    document.execCommand(

                        'formatBlock',

                        false,

                        button.dataset.value

                    );

                } else {

                    document.execCommand(command, false, null);

                }



                syncContent();

                saveSelection();

            });

        });



        if (form) {

            form.addEventListener('submit', function () {

                syncContent();

            });

        }

    }



    /* Pratinjau banner */

    const bannerInput = document.getElementById('banner_image');

    const previewWrap = document.getElementById('previewWrap');

    const bannerPreview = document.getElementById('bannerPreview');

    const selectedFileName = document.getElementById('selectedFileName');

    const removePreview = document.getElementById('removePreview');



    let previewUrl = null;



    if (bannerInput && previewWrap && bannerPreview) {

        bannerInput.addEventListener('change', function () {

            const file = bannerInput.files[0];



            if (!file) {

                return;

            }



            if (previewUrl) {

                URL.revokeObjectURL(previewUrl);

            }



            previewUrl = URL.createObjectURL(file);

            bannerPreview.src = previewUrl;

            previewWrap.hidden = false;



            if (selectedFileName) {

                selectedFileName.textContent = file.name;

            }

        });



        if (removePreview) {

            removePreview.addEventListener('click', function () {

                bannerInput.value = '';

                bannerPreview.removeAttribute('src');

                previewWrap.hidden = true;



                if (selectedFileName) {

                    selectedFileName.textContent = 'Belum ada gambar dipilih';

                }



                if (previewUrl) {

                    URL.revokeObjectURL(previewUrl);

                    previewUrl = null;

                }

            });

        }

    }



    /* Pratinjau banner mobile */
    const mobileBannerInput = document.getElementById('banner_mobile');
    const mobilePreviewWrap = document.getElementById('mobilePreviewWrap');
    const mobileBannerPreview = document.getElementById('mobileBannerPreview');
    const removeMobilePreview = document.getElementById('removeMobilePreview');
    let mobilePreviewUrl = null;

    if (mobileBannerInput && mobilePreviewWrap && mobileBannerPreview) {
        mobileBannerInput.addEventListener('change', function () {
            const file = mobileBannerInput.files && mobileBannerInput.files[0];
            if (!file) return;

            if (mobilePreviewUrl) URL.revokeObjectURL(mobilePreviewUrl);
            mobilePreviewUrl = URL.createObjectURL(file);
            mobileBannerPreview.src = mobilePreviewUrl;
            mobilePreviewWrap.hidden = false;
        });

        if (removeMobilePreview) {
            removeMobilePreview.addEventListener('click', function () {
                mobileBannerInput.value = '';
                mobileBannerPreview.removeAttribute('src');
                mobilePreviewWrap.hidden = true;

                if (mobilePreviewUrl) {
                    URL.revokeObjectURL(mobilePreviewUrl);
                    mobilePreviewUrl = null;
                }
            });
        }
    }

    /* Baris Size Guide */

    const sizeTableBody = document.getElementById('sizeTableBody');

    const addSizeRow = document.getElementById('addSizeRow');

    const sizeGuideContent = document.getElementById('sizeGuideContent');



    function syncSizeGuide() {

        if (!sizeTableBody || !sizeGuideContent) {

            return;

        }



        const rows = Array.from(sizeTableBody.querySelectorAll('tr'));



        const data = rows.map(function (row) {

            const inputs = row.querySelectorAll('input');



            return {

                size: inputs[0]?.value || '',

                length: inputs[1]?.value || '',

                chest: inputs[2]?.value || '',

                sleeve: inputs[3]?.value || '',

                height: inputs[4]?.value || ''

            };

        });



        sizeGuideContent.value = JSON.stringify(data);

    }



    if (sizeTableBody) {

        sizeTableBody.addEventListener('input', syncSizeGuide);



        sizeTableBody.addEventListener('click', function (event) {

            const deleteButton = event.target.closest('.ibex-delete-size');



            if (deleteButton) {

                deleteButton.closest('tr').remove();

                syncSizeGuide();

            }

        });

    }



    if (addSizeRow && sizeTableBody) {

        addSizeRow.addEventListener('click', function () {

            const row = document.createElement('tr');



            const values = ['', '', '', '', ''];



            values.forEach(function (value, index) {

                const cell = document.createElement('td');

                const input = document.createElement('input');



                input.className = 'size-input' + (index === 0 ? ' size-name' : '');

                input.value = value;

                input.setAttribute(

                    'aria-label',

                    ['Size', 'Panjang', 'Lebar dada', 'Panjang lengan', 'Tinggi badan'][index]

                );



                cell.appendChild(input);

                row.appendChild(cell);

            });



            const actionCell = document.createElement('td');

            const deleteButton = document.createElement('button');



            deleteButton.type = 'button';

            deleteButton.className = 'ibex-delete-size';

            deleteButton.setAttribute('aria-label', 'Hapus ukuran');

            deleteButton.innerHTML = '<i class="bi bi-trash3"></i>';



            actionCell.appendChild(deleteButton);

            row.appendChild(actionCell);

            sizeTableBody.appendChild(row);



            syncSizeGuide();

        });

    }



    if (form && sizeGuideContent) {

        form.addEventListener('submit', function () {

            syncSizeGuide();

        });

    }

});

</script>
@endsection