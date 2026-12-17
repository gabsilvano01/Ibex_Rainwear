@extends('admin.layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h1 class="h3 mb-1">
                Homepage Management
            </h1>

            <p class="text-muted mb-0">
                Atur tampilan dan konten halaman utama IBEX Rainwear.
            </p>
        </div>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <strong>Berhasil!</strong>

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>

        </div>

    @endif


    {{-- VALIDATION ERROR --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>Terdapat kesalahan:</strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.homepage.update') }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf

        @method('PUT')


        {{-- ========================================================= --}}
        {{-- TOP VIDEO --}}
        {{-- ========================================================= --}}

        @php
            $topVideo = $sections['top_video'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-dark text-white py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Top Video Banner
                        </h5>

                        <small class="opacity-75">
                            Video paling atas pada homepage.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="top_video_enabled"
                            value="1"
                            id="top_video_enabled"
                            {{ optional($topVideo)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label text-white"
                            for="top_video_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="top_video_title"
                            class="form-label fw-semibold"
                        >
                            Judul
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="top_video_title"
                            name="top_video_title"
                            value="{{ old('top_video_title', optional($topVideo)->title) }}"
                            placeholder="Top Video Banner"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="top_video_button_text"
                            class="form-label fw-semibold"
                        >
                            Teks Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="top_video_button_text"
                            name="top_video_button_text"
                            value="{{ old('top_video_button_text', optional($topVideo)->button_text) }}"
                            placeholder="Shop Now"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="top_video_button_link"
                            class="form-label fw-semibold"
                        >
                            Link Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="top_video_button_link"
                            name="top_video_button_link"
                            value="{{ old('top_video_button_link', optional($topVideo)->button_link) }}"
                            placeholder="/new"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="top_video"
                            class="form-label fw-semibold"
                        >
                            Upload Video
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="top_video"
                            name="top_video"
                            accept="video/mp4,video/webm,video/quicktime"
                        >

                        <small class="text-muted">
                            Format MP4, WEBM, MOV. Maksimal 50MB.
                        </small>

                    </div>


                    @if(optional($topVideo)->video)

                        <div class="col-12">

                            <div class="border rounded p-3">

                                <div class="fw-semibold mb-2">
                                    Video Saat Ini
                                </div>

                                <video
                                    controls
                                    muted
                                    style="width:100%; max-height:350px; object-fit:cover;"
                                >

                                    <source
                                        src="{{ asset('storage/' . $topVideo->video) }}"
                                    >

                                </video>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- HERO --}}
        {{-- ========================================================= --}}

        @php
            $hero = $sections['hero'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Hero Banner
                        </h5>

                        <small class="text-muted">
                            Banner utama homepage.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="hero_enabled"
                            value="1"
                            id="hero_enabled"
                            {{ optional($hero)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="hero_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="alert alert-info mb-0">

                    Hero banner dikelola melalui menu
                    <strong>Banner</strong>.

                    <br>

                    Gunakan menu Banner untuk menambah, mengubah,
                    menghapus, mengurutkan, dan mengaktifkan banner.

                </div>


                @if(isset($heroBanners) && $heroBanners->count())

                    <div class="row g-3 mt-2">

                        @foreach($heroBanners as $banner)

                            <div class="col-md-4">

                                <div class="border rounded overflow-hidden">

                                    @if($banner->image)

                                        <img
                                            src="{{ asset('storage/' . $banner->image) }}"
                                            alt="{{ $banner->title ?? 'Hero Banner' }}"
                                            style="width:100%; height:180px; object-fit:cover;"
                                        >

                                    @endif

                                    <div class="p-3">

                                        <strong>
                                            {{ $banner->title ?? 'Hero Banner' }}
                                        </strong>

                                        <div class="small text-muted mt-1">
                                            Urutan:
                                            {{ $banner->sort_order ?? '-' }}
                                        </div>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="alert alert-warning mt-3 mb-0">
                        Belum ada Hero Banner aktif.

                    </div>

                @endif

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- NEW ARRIVALS --}}
        {{-- ========================================================= --}}

        @php
            $newArrivals = $sections['new_arrivals'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            New Arrivals
                        </h5>

                        <small class="text-muted">
                            Section produk terbaru.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="new_arrivals_enabled"
                            value="1"
                            id="new_arrivals_enabled"
                            {{ optional($newArrivals)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="new_arrivals_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="new_arrivals_title"
                            class="form-label fw-semibold"
                        >
                            Judul
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="new_arrivals_title"
                            name="new_arrivals_title"
                            value="{{ old('new_arrivals_title', optional($newArrivals)->title) }}"
                            placeholder="New Arrivals"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="new_arrivals_subtitle"
                            class="form-label fw-semibold"
                        >
                            Subtitle
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="new_arrivals_subtitle"
                            name="new_arrivals_subtitle"
                            value="{{ old('new_arrivals_subtitle', optional($newArrivals)->subtitle) }}"
                            placeholder="Produk terbaru"
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- HOME BANNER --}}
        {{-- ========================================================= --}}

        @php
            $homeBanner = $sections['home_banner'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Home Banner
                        </h5>

                        <small class="text-muted">
                            Banner bagian tengah homepage.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="home_banner_enabled"
                            value="1"
                            id="home_banner_enabled"
                            {{ optional($homeBanner)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="home_banner_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                @if(isset($promoBanners) && $promoBanners->count())

                    <div class="row g-3">

                        @foreach($promoBanners as $banner)

                            <div class="col-md-6">

                                <div class="border rounded overflow-hidden">

                                    @if($banner->image)

                                        <img
                                            src="{{ asset('storage/' . $banner->image) }}"
                                            alt="{{ $banner->title ?? 'Promo Banner' }}"
                                            style="width:100%; height:220px; object-fit:cover;"
                                        >

                                    @endif

                                    <div class="p-3">

                                        <strong>
                                            {{ $banner->title ?? 'Promo Banner' }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="alert alert-info mb-0">

                        Home Banner menggunakan Banner dengan tipe
                        <strong>promo</strong>.

                        Tambahkan melalui menu Banner.

                    </div>

                @endif

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- RECOMMENDED --}}
        {{-- ========================================================= --}}

        @php
            $recommended = $sections['recommended'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Recommended Products
                        </h5>

                        <small class="text-muted">
                            Produk rekomendasi pada homepage.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="recommended_enabled"
                            value="1"
                            id="recommended_enabled"
                            {{ optional($recommended)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="recommended_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="recommended_title"
                            class="form-label fw-semibold"
                        >
                            Judul
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="recommended_title"
                            name="recommended_title"
                            value="{{ old('recommended_title', optional($recommended)->title) }}"
                            placeholder="Recommended Products"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="recommended_subtitle"
                            class="form-label fw-semibold"
                        >
                            Subtitle
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="recommended_subtitle"
                            name="recommended_subtitle"
                            value="{{ old('recommended_subtitle', optional($recommended)->subtitle) }}"
                            placeholder="Produk rekomendasi"
                        >

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- MEMBERSHIP --}}
        {{-- ========================================================= --}}

        @php
            $membership = $sections['membership'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Membership
                        </h5>

                        <small class="text-muted">
                            Section membership IBEX.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="membership_enabled"
                            value="1"
                            id="membership_enabled"
                            {{ optional($membership)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="membership_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="membership_title"
                            class="form-label fw-semibold"
                        >
                            Judul
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="membership_title"
                            name="membership_title"
                            value="{{ old('membership_title', optional($membership)->title) }}"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="membership_button_text"
                            class="form-label fw-semibold"
                        >
                            Teks Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="membership_button_text"
                            name="membership_button_text"
                            value="{{ old('membership_button_text', optional($membership)->button_text) }}"
                            placeholder="Join Membership"
                        >

                    </div>


                    <div class="col-12">

                        <label
                            for="membership_description"
                            class="form-label fw-semibold"
                        >
                            Deskripsi
                        </label>

                        <textarea
                            class="form-control"
                            id="membership_description"
                            name="membership_description"
                            rows="4"
                        >{{ old('membership_description', optional($membership)->description) }}</textarea>

                    </div>


                    <div class="col-md-6">

                        <label
                            for="membership_button_link"
                            class="form-label fw-semibold"
                        >
                            Link Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="membership_button_link"
                            name="membership_button_link"
                            value="{{ old('membership_button_link', optional($membership)->button_link) }}"
                            placeholder="/membership"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="membership_image"
                            class="form-label fw-semibold"
                        >
                            Gambar Membership
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="membership_image"
                            name="membership_image"
                            accept="image/jpeg,image/png,image/webp"
                        >

                    </div>


                    @if(optional($membership)->image)

                        <div class="col-12">

                            <div class="border rounded p-3">

                                <div class="fw-semibold mb-2">
                                    Gambar Saat Ini
                                </div>

                                <img
                                    src="{{ asset('storage/' . $membership->image) }}"
                                    alt="Membership"
                                    style="max-width:400px; width:100%; height:auto; border-radius:10px;"
                                >

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- MEMBER POPUP --}}
        {{-- ========================================================= --}}

        @php
            $popup = $sections['member_popup'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="mb-1">
                            Member Popup
                        </h5>

                        <small class="text-muted">
                            Popup yang muncul untuk guest.
                        </small>

                    </div>

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="member_popup_enabled"
                            value="1"
                            id="member_popup_enabled"
                            {{ optional($popup)->is_active ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label"
                            for="member_popup_enabled"
                        >
                            Aktif
                        </label>

                    </div>

                </div>

            </div>


            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">

                        <label
                            for="popup_title"
                            class="form-label fw-semibold"
                        >
                            Judul Popup
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="popup_title"
                            name="popup_title"
                            value="{{ old('popup_title', optional($popup)->title) }}"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="popup_button_text"
                            class="form-label fw-semibold"
                        >
                            Teks Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="popup_button_text"
                            name="popup_button_text"
                            value="{{ old('popup_button_text', optional($popup)->button_text) }}"
                            placeholder="CREATE ACCOUNT"
                        >

                    </div>


                    <div class="col-12">

                        <label
                            for="popup_description"
                            class="form-label fw-semibold"
                        >
                            Deskripsi Popup
                        </label>

                        <textarea
                            class="form-control"
                            id="popup_description"
                            name="popup_description"
                            rows="4"
                        >{{ old('popup_description', optional($popup)->description) }}</textarea>

                    </div>


                    <div class="col-md-6">

                        <label
                            for="popup_button_link"
                            class="form-label fw-semibold"
                        >
                            Link Tombol
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="popup_button_link"
                            name="popup_button_link"
                            value="{{ old('popup_button_link', optional($popup)->button_link) }}"
                            placeholder="/register"
                        >

                    </div>


                    <div class="col-md-6">

                        <label
                            for="popup_image"
                            class="form-label fw-semibold"
                        >
                            Gambar Popup
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="popup_image"
                            name="popup_image"
                            accept="image/jpeg,image/png,image/webp"
                        >

                    </div>


                    @if(optional($popup)->image)

                        <div class="col-12">

                            <div class="border rounded p-3">

                                <div class="fw-semibold mb-2">
                                    Gambar Popup Saat Ini
                                </div>

                                <img
                                    src="{{ asset('storage/' . $popup->image) }}"
                                    alt="Member Popup"
                                    style="max-width:400px; width:100%; height:auto; border-radius:10px;"
                                >

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- ========================================================= --}}
{{-- LOGIN PAGE --}}
{{-- ========================================================= --}}

@php
    $authLogin = $sections['auth_login'] ?? null;
@endphp

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header py-3">
        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1">
                    Login Page
                </h5>

                <small class="text-muted">
                    Atur gambar yang tampil pada halaman login customer.
                </small>
            </div>

            <div class="form-check form-switch">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="auth_login_enabled"
                    value="1"
                    id="auth_login_enabled"
                    {{ optional($authLogin)->is_active ? 'checked' : '' }}
                >

                <label
                    class="form-check-label"
                    for="auth_login_enabled"
                >
                    Aktif
                </label>
            </div>

        </div>
    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">

                <label
                    for="auth_login_title"
                    class="form-label fw-semibold"
                >
                    Judul
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="auth_login_title"
                    name="auth_login_title"
                    value="{{ old('auth_login_title', optional($authLogin)->title) }}"
                    placeholder="Masuk ke Akun"
                >

            </div>

            <div class="col-md-6">

                <label
                    for="auth_login_subtitle"
                    class="form-label fw-semibold"
                >
                    Subtitle
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="auth_login_subtitle"
                    name="auth_login_subtitle"
                    value="{{ old('auth_login_subtitle', optional($authLogin)->subtitle) }}"
                    placeholder="Selamat datang kembali"
                >

            </div>

            <div class="col-12">

                <label
                    for="auth_login_image"
                    class="form-label fw-semibold"
                >
                    Gambar Login
                </label>

                <input
                    type="file"
                    class="form-control"
                    id="auth_login_image"
                    name="auth_login_image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small class="text-muted">
                    JPG, JPEG, PNG atau WEBP. Maksimal 5MB.
                </small>

            </div>

            @if(optional($authLogin)->image)

                <div class="col-12">

                    <div class="border rounded p-3">

                        <div class="fw-semibold mb-2">
                            Gambar Login Saat Ini
                        </div>

                        <img
                            src="{{ asset('storage/' . $authLogin->image) }}"
                            alt="Login IBEX"
                            style="
                                max-width: 500px;
                                width: 100%;
                                height: 300px;
                                object-fit: cover;
                                border-radius: 10px;
                            "
                        >

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- REGISTER PAGE --}}
{{-- ========================================================= --}}

@php
    $authRegister = $sections['auth_register'] ?? null;
@endphp

<div class="card shadow-sm border-0 mb-4">

    <div class="card-header py-3">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h5 class="mb-1">
                    Register Page
                </h5>

                <small class="text-muted">
                    Atur gambar yang tampil pada halaman pendaftaran customer.
                </small>
            </div>

            <div class="form-check form-switch">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="auth_register_enabled"
                    value="1"
                    id="auth_register_enabled"
                    {{ optional($authRegister)->is_active ? 'checked' : '' }}
                >

                <label
                    class="form-check-label"
                    for="auth_register_enabled"
                >
                    Aktif
                </label>

            </div>

        </div>

    </div>

    <div class="card-body">

        <div class="row g-4">

            <div class="col-md-6">

                <label
                    for="auth_register_title"
                    class="form-label fw-semibold"
                >
                    Judul
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="auth_register_title"
                    name="auth_register_title"
                    value="{{ old('auth_register_title', optional($authRegister)->title) }}"
                    placeholder="Buat Akun"
                >

            </div>

            <div class="col-md-6">

                <label
                    for="auth_register_subtitle"
                    class="form-label fw-semibold"
                >
                    Subtitle
                </label>

                <input
                    type="text"
                    class="form-control"
                    id="auth_register_subtitle"
                    name="auth_register_subtitle"
                    value="{{ old('auth_register_subtitle', optional($authRegister)->subtitle) }}"
                    placeholder="Gabung menjadi Member IBEX"
                >

            </div>

            <div class="col-12">

                <label
                    for="auth_register_image"
                    class="form-label fw-semibold"
                >
                    Gambar Register
                </label>

                <input
                    type="file"
                    class="form-control"
                    id="auth_register_image"
                    name="auth_register_image"
                    accept="image/jpeg,image/png,image/webp"
                >

                <small class="text-muted">
                    JPG, JPEG, PNG atau WEBP. Maksimal 5MB.
                </small>

            </div>

            @if(optional($authRegister)->image)

                <div class="col-12">

                    <div class="border rounded p-3">

                        <div class="fw-semibold mb-2">
                            Gambar Register Saat Ini
                        </div>

                        <img
                            src="{{ asset('storage/' . $authRegister->image) }}"
                            alt="Register IBEX"
                            style="
                                max-width: 500px;
                                width: 100%;
                                height: 300px;
                                object-fit: cover;
                                border-radius: 10px;
                            "
                        >

                    </div>

                </div>

            @endif

        </div>

    </div>

</div>


        {{-- ========================================================= --}}
        {{-- NEW COLLECTION PAGE --}}
        {{-- ========================================================= --}}

        @php
            $newCollectionPage = $sections['new_collection_page'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header py-3">
                <h5 class="mb-1">New Collection Page</h5>
                <small class="text-muted">Atur judul dan deskripsi halaman /new.</small>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="new_collection_page_title" class="form-label fw-semibold">Judul Halaman</label>
                        <input
                            type="text"
                            class="form-control"
                            id="new_collection_page_title"
                            name="new_collection_page_title"
                            value="{{ old('new_collection_page_title', optional($newCollectionPage)->title ?? 'New Collection') }}"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="new_collection_page_subtitle" class="form-label fw-semibold">Deskripsi / Subtitle</label>
                        <textarea
                            class="form-control"
                            id="new_collection_page_subtitle"
                            name="new_collection_page_subtitle"
                            rows="3"
                            maxlength="500"
                        >{{ old('new_collection_page_subtitle', optional($newCollectionPage)->subtitle ?? 'Temukan koleksi terbaru IBEX Rainwear.') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BESTSELLER PAGE --}}
        {{-- ========================================================= --}}

        @php
            $bestsellerPage = $sections['bestseller_page'] ?? null;
        @endphp

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header py-3">
                <h5 class="mb-1">Bestseller Page</h5>
                <small class="text-muted">Atur judul dan deskripsi halaman /bestseller.</small>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="bestseller_page_title" class="form-label fw-semibold">Judul Halaman</label>
                        <input
                            type="text"
                            class="form-control"
                            id="bestseller_page_title"
                            name="bestseller_page_title"
                            value="{{ old('bestseller_page_title', optional($bestsellerPage)->title ?? 'Bestseller') }}"
                            maxlength="255"
                        >
                    </div>

                    <div class="col-md-6">
                        <label for="bestseller_page_subtitle" class="form-label fw-semibold">Deskripsi / Subtitle</label>
                        <textarea
                            class="form-control"
                            id="bestseller_page_subtitle"
                            name="bestseller_page_subtitle"
                            rows="3"
                            maxlength="500"
                        >{{ old('bestseller_page_subtitle', optional($bestsellerPage)->subtitle ?? 'Temukan produk terlaris pilihan pelanggan IBEX Rainwear.') }}</textarea>
                    </div>
                </div>
            </div>
        </div>


        {{-- ========================================================= --}}
        {{-- SAVE --}}
        {{-- ========================================================= --}}

        <div class="d-flex justify-content-end mb-5">

            <button
                type="submit"
                class="btn btn-dark px-5 py-3"
            >
                <i class="bi bi-save me-2"></i>

                Simpan Pengaturan Homepage

            </button>

        </div>

    </form>

</div>

@endsection