@extends('admin.layouts.app')

@section('title', 'Member Slider')

@section('content')
<div class="ms-admin">
    <div class="ms-admin-header">
        <div>
            <h1>Member Slider</h1>
            <p>Kelola grup gambar untuk banner keuntungan member di homepage.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="ms-alert ms-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="ms-alert ms-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="ms-alert ms-alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @forelse ($sliders as $slider)
        <div class="ms-slider-card">
            <div class="ms-slider-card-header">
                <div>
                    <h2>{{ $slider->name }}</h2>

                    <span class="ms-status {{ $slider->is_active ? 'is-active' : 'is-inactive' }}">
                        {{ $slider->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>

                    <span class="ms-image-count">
                        {{ $slider->images->count() }} gambar
                    </span>
                </div>

                <div class="ms-actions">
                    <a
                        href="{{ route('admin.member-sliders.edit', $slider) }}"
                        class="ms-btn ms-btn-secondary"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('admin.member-sliders.destroy', $slider) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus grup Member Slider ini beserta gambarnya?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="ms-btn ms-btn-danger">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            @if ($slider->images->isNotEmpty())
                <div class="ms-image-grid">
                    @foreach ($slider->images as $image)
                        <div class="ms-image-item">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($image->image) }}"
                                alt="Member Slider {{ $loop->iteration }}"
                            >

                            <span>Gambar {{ $loop->iteration }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p>Belum ada gambar di dalam grup ini.</p>
            @endif
        </div>
    @empty
        <div class="ms-empty">
            <h2>Belum ada Member Slider</h2>
            <p>Belum ada grup slider yang tersedia.</p>
        </div>
    @endforelse
</div>

<style>
.ms-admin {
    color: #222;
    padding: 10px 0 30px;
}

.ms-admin-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.ms-admin-header h1 {
    margin: 0 0 8px;
    font-size: 26px;
    font-weight: 800;
}

.ms-admin-header p {
    margin: 0;
    color: #777;
}

.ms-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 7px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
}

.ms-btn-secondary {
    background: #222;
    color: #fff;
}

.ms-btn-secondary:hover {
    background: #444;
    color: #fff;
}

.ms-btn-danger {
    background: #fff0f0;
    color: #c21d25;
}

.ms-btn-danger:hover {
    background: #c21d25;
    color: #fff;
}

.ms-slider-card {
    background: #fff;
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 20px;
}

.ms-slider-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.ms-slider-card-header h2 {
    display: inline-block;
    font-size: 18px;
    margin: 0 10px 8px 0;
    font-weight: 800;
}

.ms-status,
.ms-image-count {
    display: inline-block;
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 700;
    margin: 2px 5px 2px 0;
}

.ms-status.is-active {
    background: #e5f8eb;
    color: #16783a;
}

.ms-status.is-inactive {
    background: #eee;
    color: #555;
}

.ms-image-count {
    background: #f0f0f0;
    color: #555;
}

.ms-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ms-actions form {
    margin: 0;
}

.ms-image-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.ms-image-item {
    overflow: hidden;
    border: 1px solid #eee;
    border-radius: 8px;
    background: #fafafa;
}

.ms-image-item img {
    display: block;
    width: 100%;
    height: 180px;
    object-fit: contain;
    background: #f5f5f5;
}

.ms-image-item span {
    display: block;
    padding: 10px;
    font-size: 12px;
    font-weight: 700;
}

.ms-alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
}

.ms-alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.ms-alert-success {
    background: #e9f8ed;
    color: #176b34;
}

.ms-alert-error {
    background: #fff0f0;
    color: #a51920;
}

.ms-empty {
    text-align: center;
    padding: 55px 20px;
    background: #fff;
    border: 1px dashed #ddd;
    border-radius: 12px;
}

.ms-empty h2 {
    font-size: 20px;
    margin: 0 0 10px;
}

.ms-empty p {
    color: #777;
    margin-bottom: 0;
}

@media (max-width: 900px) {
    .ms-image-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 520px) {
    .ms-image-grid {
        grid-template-columns: 1fr;
    }

    .ms-image-item img {
        height: auto;
        max-height: 300px;
    }
}
</style>
@endsection
