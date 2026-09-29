@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold mb-1">
                Edit Produk
            </h2>

            <p class="text-muted mb-0">
                Ubah informasi dan pengaturan produk.
            </p>

        </div>

        <a
            href="{{ route('admin.products.index') }}"
            class="btn btn-dark"
        >
            ← Kembali
        </a>

    </div>


    {{-- ERROR --}}
    @if ($errors->any())

        <div class="alert alert-danger rounded-3">

            <strong>Periksa kembali data berikut:</strong>

            <ul class="mb-0 mt-2">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form
        action="{{ route('admin.products.update', $product) }}"
        method="POST"
        enctype="multipart/form-data"
    >

        @csrf
        @method('PUT')


        {{-- ==========================================================
             INFORMASI PRODUK
        =========================================================== --}}

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-bold mb-1">
                    Informasi Produk
                </h5>

                <p class="text-muted small mb-0">
                    Informasi utama produk.
                </p>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">


                    {{-- NAMA --}}
                    <div class="col-md-8">

                        <label class="form-label fw-semibold">
                            Nama Produk
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $product->name) }}"
                            required
                        >

                    </div>


                    {{-- HARGA --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Harga Normal
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="price"
                                class="form-control"
                                value="{{ old('price', $product->price) }}"
                                min="0"
                                step="0.01"
                                required
                            >

                        </div>

                    </div>


                    {{-- DESKRIPSI --}}
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="5"
                        >{{ old('description', $product->description) }}</textarea>

                    </div>


                    {{-- STOCK --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Stok
                        </label>

                        <input
                            type="number"
                            name="stock"
                            class="form-control"
                            value="{{ old('stock', $product->stock) }}"
                            min="0"
                            required
                        >

                    </div>


                    {{-- SIZE --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Ukuran
                        </label>

                        <input
                            type="text"
                            name="size"
                            class="form-control"
                            value="{{ old('size', $product->size) }}"
                        >

                    </div>


                    {{-- COLOR --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Warna
                        </label>

                        <input
                            type="text"
                            name="color"
                            class="form-control"
                            value="{{ old('color', $product->color) }}"
                        >

                    </div>


                    {{-- IMAGE --}}
                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            Foto Produk
                        </label>

                        @if ($product->image)

                            <div class="mb-3">

                                <img
                                    src="{{ asset($product->image) }}"
                                    alt="{{ $product->name }}"
                                    style="
                                        width:120px;
                                        height:120px;
                                        object-fit:cover;
                                        border-radius:14px;
                                        border:1px solid #eee;
                                    "
                                >

                            </div>

                        @endif


                        <input
                            type="file"
                            name="image"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                        >

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- ==========================================================
             FLASH SALE PREMIUM
        =========================================================== --}}

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Flash Sale Premium
                        </h5>

                        <p class="text-muted small mb-0">
                            Harga khusus Premium selama periode Flash Sale.
                        </p>

                    </div>

                    <span class="badge bg-danger">
                        PREMIUM
                    </span>

                </div>

            </div>


            <div class="card-body p-4">


                {{-- ACTIVE --}}
                <div class="flash-sale-toggle mb-4">

                    <input
                        type="hidden"
                        name="flash_sale_active"
                        value="0"
                    >

                    <div class="form-check form-switch">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="flash_sale_active"
                            name="flash_sale_active"
                            value="1"
                            {{ old(
                                'flash_sale_active',
                                $product->flash_sale_active
                            ) ? 'checked' : '' }}
                        >

                        <label
                            class="form-check-label fw-semibold"
                            for="flash_sale_active"
                        >
                            Aktifkan Flash Sale
                        </label>

                    </div>

                    <small class="text-muted">
                        Premium hanya mendapatkan harga Flash Sale
                        ketika periode Flash Sale sedang aktif.
                    </small>

                </div>


                <div class="row g-4">


                    {{-- FLASH PRICE --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Harga Flash Sale
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                Rp
                            </span>

                            <input
                                type="number"
                                name="flash_sale_price"
                                class="form-control"
                                value="{{ old(
                                    'flash_sale_price',
                                    $product->flash_sale_price
                                ) }}"
                                min="0"
                                step="0.01"
                                placeholder="239000"
                            >

                        </div>

                        <small class="text-muted">
                            Harus lebih murah dari harga normal.
                        </small>

                    </div>


                    {{-- START --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Mulai Flash Sale
                        </label>

                        <input
                            type="datetime-local"
                            name="flash_sale_start"
                            class="form-control"
                            value="{{ old(
                                'flash_sale_start',
                                $product->flash_sale_start
                                    ? $product->flash_sale_start->format('Y-m-d\TH:i')
                                    : ''
                            ) }}"
                        >

                    </div>


                    {{-- END --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Berakhir Flash Sale
                        </label>

                        <input
                            type="datetime-local"
                            name="flash_sale_end"
                            class="form-control"
                            value="{{ old(
                                'flash_sale_end',
                                $product->flash_sale_end
                                    ? $product->flash_sale_end->format('Y-m-d\TH:i')
                                    : ''
                            ) }}"
                        >

                    </div>


                    {{-- FLASH STOCK --}}
                    <div class="col-md-4">

                        <label class="form-label fw-semibold">
                            Stok Flash Sale
                        </label>

                        <input
                            type="number"
                            name="flash_sale_stock"
                            class="form-control"
                            value="{{ old(
                                'flash_sale_stock',
                                $product->flash_sale_stock
                            ) }}"
                            min="0"
                            placeholder="20"
                        >

                        <small class="text-muted">
                            Kosongkan jika mengikuti stok produk.
                        </small>

                    </div>

                </div>


                {{-- FLASH SALE STATUS --}}

                @if ($product->isFlashSaleActive())

                    <div class="alert alert-danger mt-4 mb-0">

                        <strong>Flash Sale sedang aktif.</strong>

                        <br>

                        Premium saat ini dapat memperoleh harga:

                        <strong>
                            Rp{{ number_format(
                                $product->flash_sale_price,
                                0,
                                ',',
                                '.'
                            ) }}
                        </strong>

                    </div>

                @else

                    <div class="alert alert-light border mt-4 mb-0">

                        Flash Sale saat ini tidak sedang aktif.

                    </div>

                @endif

            </div>

        </div>


        {{-- ==========================================================
             STATUS PRODUK
        =========================================================== --}}

        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 p-4">

                <h5 class="fw-bold mb-1">
                    Pengaturan Produk
                </h5>

            </div>


            <div class="card-body p-4">

                <div class="row g-4">


                    {{-- NEW --}}
                    <div class="col-md-6">

                        <input
                            type="hidden"
                            name="is_new"
                            value="0"
                        >

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="is_new"
                                name="is_new"
                                value="1"
                                {{ old(
                                    'is_new',
                                    $product->is_new
                                ) ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label fw-semibold"
                                for="is_new"
                            >
                                Produk NEW
                            </label>

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6">

                        <input
                            type="hidden"
                            name="status"
                            value="0"
                        >

                        <div class="form-check form-switch">

                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="status"
                                name="status"
                                value="1"
                                {{ old(
                                    'status',
                                    $product->status
                                ) ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label fw-semibold"
                                for="status"
                            >
                                Produk Aktif
                            </label>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- BUTTON --}}

        <div class="d-flex justify-content-end gap-2 mb-5">

            <a
                href="{{ route('admin.products.index') }}"
                class="btn btn-light px-4"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn btn-dark px-4"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>


<style>

.flash-sale-toggle {
    padding: 18px;
    border: 1px solid #eee;
    border-radius: 14px;
    background: #fafafa;
}

.form-control,
.form-select,
.input-group-text {
    min-height: 44px;
}

.form-control:focus {
    border-color: #222;
    box-shadow: 0 0 0 0.15rem rgba(0,0,0,.08);
}

.form-check-input:checked {
    background-color: #111;
    border-color: #111;
}

.card {
    overflow: hidden;
}

</style>

@endsection