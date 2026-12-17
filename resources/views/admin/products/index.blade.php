@extends('admin.layouts.app')



@section('title', 'Products')



@section('content')

<style>

    /* =========================

       HALAMAN PRODUCTS IBEX

    ========================= */

    .products-page {

        width: 100%;

        max-width: 100%;

        min-width: 0;

        color: #111827;

    }



    .products-card {

        width: 100%;

        max-width: 100%;

        min-width: 0;

        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        overflow: hidden;

        box-shadow: 0 2px 8px rgba(17, 24, 39, .03);

    }



    .products-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 16px;

        padding: 22px 24px;

        background: #fff;

        border-bottom: 1px solid #e5e7eb;

    }



    .products-header > div {

        min-width: 0;

    }



    .products-title {

        margin: 0 0 5px;

        color: #111827;

        font-size: 20px;

        font-weight: 750;

        line-height: 1.35;

    }



    .products-subtitle {

        margin: 0;

        color: #6b7280;

        font-size: 12px;

        line-height: 1.6;

    }



    .btn-ibex {

        min-height: 39px;

        display: inline-flex;

        flex: 0 0 auto;

        align-items: center;

        justify-content: center;

        gap: 6px;

        padding: 9px 14px;

        background: #b00000;

        color: #fff;

        border: 1px solid #b00000;

        border-radius: 8px;

        font-size: 12px;

        font-weight: 700;

        text-decoration: none;

        white-space: nowrap;

        transition: background .2s ease, border-color .2s ease;

    }



    .btn-ibex:hover,

    .btn-ibex:focus {

        background: #8f0000;

        border-color: #8f0000;

        color: #fff;

    }



    .products-alert {

        padding: 13px 16px;

        background: #fff;

        border: 1px solid #e5e7eb;

        border-left: 4px solid #b00000;

        border-radius: 8px;

        color: #374151;

        font-size: 13px;

        overflow-wrap: anywhere;

    }



    /* =========================

       TABEL: TIDAK MELEBAR KELUAR

    ========================= */

    .products-table-wrap {

        display: block;

        width: 100%;

        max-width: 100%;

        min-width: 0;

        overflow-x: auto;

        overflow-y: hidden;

        overscroll-behavior-x: contain;

        -webkit-overflow-scrolling: touch;

    }



    .products-table {

        width: 100%;

        min-width: 0;

        margin: 0;

        border-collapse: separate;

        border-spacing: 0;

        table-layout: fixed;

    }



    .products-table thead th {

        padding: 13px 8px;

        background: #f8f9fb;

        color: #6b7280;

        border-bottom: 1px solid #e5e7eb;

        font-size: 9px;

        font-weight: 800;

        letter-spacing: .04em;

        text-transform: uppercase;

        vertical-align: middle;

        overflow-wrap: anywhere;

    }



    .products-table tbody td {

        padding: 13px 8px;

        background: #fff;

        color: #374151;

        border-bottom: 1px solid #f0f1f3;

        font-size: 11px;

        line-height: 1.5;

        vertical-align: middle;

        overflow-wrap: anywhere;

    }



    .products-table tbody tr:last-child td {

        border-bottom: 0;

    }



    .products-table tbody tr:hover td {

        background: #fcfcfc;

    }



    /* Lebar kolom desktop */

    .products-table .column-number {

        width: 4%;

        text-align: center;

    }



    .products-table .column-image {

        width: 7%;

        text-align: center;

    }



    .products-table .column-product {

        width: 18%;

    }



    .products-table .column-category {

        width: 9%;

    }



    .products-table .column-price {

        width: 15%;

    }



    .products-table .column-promo {

        width: 13%;

    }



    .products-table .column-stock {

        width: 7%;

        text-align: center;

    }



    .products-table .column-status {

        width: 10%;

    }



    .products-table .column-actions {

        width: 17%;

        min-width: 0;

        text-align: center;

    }



    /* =========================

       GAMBAR PRODUK

    ========================= */

    .product-image,

    .product-image-placeholder {

        width: 52px;

        height: 52px;

        display: flex;

        align-items: center;

        justify-content: center;

        margin: 0 auto;

        padding: 3px;

        object-fit: contain;

        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 9px;

    }



    .product-image-placeholder {

        background: #f9fafb;

        color: #9ca3af;

        font-size: 20px;

    }



    /* =========================

       INFORMASI PRODUK

    ========================= */

    .product-name {

        margin-bottom: 5px;

        color: #111827;

        font-size: 11px;

        font-weight: 700;

        line-height: 1.55;

        overflow-wrap: anywhere;

    }



    .product-sku {

        display: block;

        color: #9ca3af;

        font-family: monospace;

        font-size: 9px;

        line-height: 1.5;

        overflow-wrap: anywhere;

    }



    .product-category {

        color: #4b5563;

        font-size: 10px;

        overflow-wrap: anywhere;

    }



    /* =========================

       HARGA

    ========================= */

    .price-main {

        display: block;

        color: #111827;

        font-size: 11px;

        font-weight: 800;

        line-height: 1.5;

        overflow-wrap: anywhere;

    }



    .price-item {

        display: block;

        margin-top: 5px;

        font-size: 9px;

        line-height: 1.5;

        white-space: normal;

        overflow-wrap: anywhere;

    }



    .price-premium {

        color: #555;

    }



    .price-agent {

        color: #374151;

    }



    .price-discount {

        color: #b00000;

        font-weight: 700;

    }



    .limit-text {

        display: block;

        margin-top: 2px;

        color: #9ca3af;

        font-size: 9px;

        line-height: 1.4;

    }



    /* =========================

       PROMO

    ========================= */

    .promo-box {

        width: 100%;

        min-width: 0;

    }



    .promo-badge {

        display: inline-block;

        margin-bottom: 5px;

        padding: 4px 6px;

        border-radius: 5px;

        font-size: 8px;

        font-weight: 800;

        letter-spacing: .02em;

        line-height: 1.4;

        overflow-wrap: anywhere;

    }



    .promo-flash {

        background: #111827;

        color: #fff;

    }



    .promo-clearance {

        background: #b00000;

        color: #fff;

    }



    .promo-price {

        display: block;

        color: #b00000;

        font-size: 10px;

        font-weight: 800;

        line-height: 1.5;

        overflow-wrap: anywhere;

    }



    .promo-stock {

        display: block;

        margin-top: 3px;

        color: #6b7280;

        font-size: 9px;

        line-height: 1.5;

    }



    .no-promo {

        color: #9ca3af;

        font-size: 10px;

    }



    /* =========================

       BADGE STOK DAN STATUS

    ========================= */

    .ibex-badge {

        max-width: 100%;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 5px 7px;

        border-radius: 6px;

        font-size: 9px;

        font-weight: 700;

        line-height: 1.4;

        white-space: normal;

        overflow-wrap: anywhere;

    }



    .badge-stock {

        background: #f3f4f6;

        color: #374151;

    }



    .badge-empty {

        background: #111827;

        color: #fff;

    }



    .badge-active {

        background: #b00000;

        color: #fff;

    }



    .badge-inactive {

        background: #f3f4f6;

        color: #6b7280;

    }



    .badge-featured {

        background: #111827;

        color: #fff;

    }



    .product-status-list {

        display: flex;

        flex-direction: column;

        align-items: flex-start;

        gap: 5px;

    }



    /* =========================

       TOMBOL AKSI

    ========================= */

    .product-actions {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-wrap: nowrap;

        gap: 4px;

    }



    .product-actions form {

        display: inline-flex;

        flex: 0 0 auto;

        margin: 0;

    }



    .action-btn {

        width: 29px;

        height: 30px;

        flex: 0 0 29px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 0;

        background: #fff;

        border: 1px solid #e5e7eb;

        border-radius: 7px;

        font-size: 12px;

        text-decoration: none;

        cursor: pointer;

        transition: background .18s ease, color .18s ease;

    }



    .detail-btn {

        color: #4b5563;

    }



    .detail-btn:hover {

        background: #b00000;

        border-color: #b00000;

        color: #fff;

    }



    .edit-btn {

        color: #111827;

    }



    .edit-btn:hover {

        background: #111827;

        border-color: #111827;

        color: #fff;

    }



    .delete-btn {

        color: #b00000;

    }



    .delete-btn:hover {

        background: #b00000;

        border-color: #b00000;

        color: #fff;

    }



    /* =========================

       DATA KOSONG DAN PAGINATION

    ========================= */

    .empty-products {

        padding: 55px 20px !important;

        text-align: center;

        color: #9ca3af !important;

    }



    .empty-products i {

        color: #d1d5db;

    }



    .empty-products h5 {

        margin-top: 14px;

        color: #374151;

        font-size: 15px;

        font-weight: 700;

    }



    .empty-products small {

        color: #9ca3af;

        font-size: 12px;

    }



    .products-footer {

        display: flex;

        align-items: center;

        justify-content: flex-end;

        flex-wrap: wrap;

        gap: 10px;

        padding: 15px 20px;

        background: #fff;

        border-top: 1px solid #e5e7eb;

    }



    .products-footer nav {

        max-width: 100%;

        margin: 0;

    }



    .products-footer p {

        margin-bottom: 0;

    }



    /* =========================

       RESPONSIVE

    ========================= */

    @media (max-width: 1100px) {

        .products-table {

            min-width: 980px;

            table-layout: auto;

        }



        .products-table .column-number {

            min-width: 42px;

        }



        .products-table .column-image {

            min-width: 65px;

        }



        .products-table .column-product {

            min-width: 150px;

        }



        .products-table .column-category {

            min-width: 80px;

        }



        .products-table .column-price {

            min-width: 135px;

        }



        .products-table .column-promo {

            min-width: 115px;

        }



        .products-table .column-stock {

            min-width: 65px;

        }



        .products-table .column-status {

            min-width: 82px;

        }



        .products-table .column-actions {

            min-width: 112px;

        }

    }



    @media (max-width: 768px) {

        .products-header {

            align-items: flex-start;

            flex-direction: column;

            padding: 18px;

        }



        .products-title {

            font-size: 18px;

        }



        .products-subtitle {

            font-size: 11px;

        }



        .products-footer {

            justify-content: center;

            padding: 14px 10px;

        }

    }



    @media (max-width: 420px) {

        .products-header {

            padding: 15px;

        }



        .btn-ibex {

            width: 100%;

        }

    }

</style>



<div class="products-page">



    {{-- Notifikasi berhasil --}}

    @if (session('success'))

        <div class="alert products-alert alert-dismissible fade show mb-3"

             role="alert">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}



            <button

                type="button"

                class="btn-close"

                data-bs-dismiss="alert"

                aria-label="Tutup"

            ></button>

        </div>

    @endif


    @if (session('error'))

        <div class="alert products-alert alert-dismissible fade show mb-3"

             role="alert">

            <i class="bi bi-exclamation-circle me-2"></i>

            {{ session('error') }}



            <button

                type="button"

                class="btn-close"

                data-bs-dismiss="alert"

                aria-label="Tutup"

            ></button>

        </div>

    @endif



    <div class="products-card">



        {{-- Header --}}

        <div class="products-header">

            <div>

                <h4 class="products-title">Product Management</h4>

                <p class="products-subtitle">

                    Kelola produk, harga member, stok dan promo IBEX Rainwear.

                </p>

            </div>



            <a href="{{ route('admin.products.create') }}" class="btn-ibex">

                <i class="bi bi-plus-lg"></i>

                Tambah Produk

            </a>

        </div>



        {{-- Tabel produk --}}

        <div class="products-table-wrap">

            <table class="table products-table align-middle">

                <thead>

                    <tr>

                        <th class="column-number">No.</th>

                        <th class="column-image">Gambar</th>

                        <th class="column-product">Produk</th>

                        <th class="column-category">Kategori</th>

                        <th class="column-price">Harga</th>

                        <th class="column-promo">Promo</th>

                        <th class="column-stock">Stok</th>

                        <th class="column-status">Status</th>

                        <th class="column-actions">Aksi</th>

                    </tr>

                </thead>



                <tbody>

                    @forelse ($products as $product)

                        <tr>

                            <td class="column-number">

                                {{ $products->firstItem() + $loop->index }}

                            </td>



                            {{-- Gambar --}}

                            <td class="column-image">

                                @if ($product->image)

                                    <img

                                        src="{{ asset('storage/' . $product->image) }}"

                                        class="product-image"

                                        alt="{{ $product->name }}"

                                        loading="lazy"

                                    >

                                @else

                                    <div class="product-image-placeholder">

                                        <i class="bi bi-image"></i>

                                    </div>

                                @endif

                            </td>



                            {{-- Nama dan SKU --}}

                            <td class="column-product">

                                <div class="product-name">

                                    {{ $product->name }}

                                </div>



                                <span class="product-sku">

                                    SKU: {{ $product->sku ?? '-' }}

                                </span>

                            </td>



                            {{-- Kategori --}}

                            <td class="column-category">

                                <span class="product-category">

                                    {{ $product->category->name ?? '-' }}

                                </span>

                            </td>



                            {{-- Harga --}}

                            <td class="column-price">

                                <span class="price-main">

                                    @rupiah($product->price)

                                </span>



                                @if ($product->premium_price)

                                    <span class="price-item price-premium">

                                        Premium:

                                        @rupiah($product->premium_price)

                                    </span>



                                    @if ($product->premium_max_qty)

                                        <span class="limit-text">

                                            Maks. {{ number_format((int) $product->premium_max_qty, 0, ',', '.') }} pcs

                                        </span>

                                    @endif

                                @endif



                                @if ($product->agent_price)

                                    <span class="price-item price-agent">

                                        Agen:

                                        @rupiah($product->agent_price)

                                    </span>



                                    @if ($product->agent_max_qty)

                                        <span class="limit-text">

                                            Maks. {{ number_format((int) $product->agent_max_qty, 0, ',', '.') }} pcs

                                        </span>

                                    @endif

                                @endif



                                @if (

                                    $product->discount_price

                                    && !$product->premium_price

                                    && !$product->agent_price

                                )

                                    <span class="price-item price-discount">

                                        Diskon:

                                        @rupiah($product->discount_price)

                                    </span>

                                @endif

                            </td>



                            {{-- Promo --}}

                            <td class="column-promo">

                                <div class="promo-box">

                                    @if ($product->isFlashSaleAvailable())

                                        <span class="promo-badge promo-flash">

                                            FLASH SALE

                                        </span>



                                        <span class="promo-price">

                                            @rupiah($product->flash_sale_price)

                                        </span>



                                        @if ($product->flash_sale_stock !== null)

                                            <span class="promo-stock">

                                                Stok promo:

                                                {{ number_format((int) $product->flash_sale_stock, 0, ',', '.') }}

                                            </span>

                                        @endif



                                    @elseif ($product->isClearanceAvailable())

                                        <span class="promo-badge promo-clearance">

                                            CUCI GUDANG

                                        </span>



                                        <span class="promo-price">

                                            @rupiah($product->clearance_price)

                                        </span>



                                        @if ($product->clearance_stock !== null)

                                            <span class="promo-stock">

                                                Stok promo:

                                                {{ number_format((int) $product->clearance_stock, 0, ',', '.') }}

                                            </span>

                                        @endif



                                    @else

                                        <span class="no-promo">

                                            Tidak ada promo

                                        </span>

                                    @endif

                                </div>

                            </td>



                            {{-- Stok --}}

                            <td class="column-stock">

                                @if ($product->stock > 10)

                                    <span class="ibex-badge badge-stock">

                                        {{ number_format((int) $product->stock, 0, ',', '.') }}

                                    </span>

                                @elseif ($product->stock > 0)

                                    <span class="ibex-badge badge-active">

                                        {{ number_format((int) $product->stock, 0, ',', '.') }}

                                    </span>

                                @else

                                    <span class="ibex-badge badge-empty">

                                        Habis

                                    </span>

                                @endif

                            </td>



                            {{-- Status --}}

                            <td class="column-status">

                                <div class="product-status-list">

                                    @if ($product->status)

                                        <span class="ibex-badge badge-active">

                                            Aktif

                                        </span>

                                    @else

                                        <span class="ibex-badge badge-inactive">

                                            Nonaktif

                                        </span>

                                    @endif



                                    @if ($product->featured)

                                        <span class="ibex-badge badge-featured">

                                            Featured

                                        </span>

                                    @endif

                                </div>

                            </td>



                            {{-- Aksi --}}

                            <td class="column-actions">

                                <div class="product-actions">

                                    <a

                                        href="{{ route('admin.products.show', $product->id) }}"

                                        class="action-btn detail-btn"

                                        title="Detail"

                                        aria-label="Detail produk {{ $product->name }}"

                                    >

                                        <i class="bi bi-eye"></i>

                                    </a>



                                    <a

                                        href="{{ route('admin.products.edit', $product->id) }}"

                                        class="action-btn edit-btn"

                                        title="Edit"

                                        aria-label="Edit produk {{ $product->name }}"

                                    >

                                        <i class="bi bi-pencil"></i>

                                    </a>



                                    <form
                                        action="{{ route('admin.products.toggle-status', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('{{ $product->status ? 'Nonaktifkan' : 'Aktifkan' }} produk ini?')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="action-btn {{ $product->status ? 'delete-btn' : 'detail-btn' }}"
                                            title="{{ $product->status ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            aria-label="{{ $product->status ? 'Nonaktifkan' : 'Aktifkan' }} produk {{ $product->name }}"
                                        >
                                            <i class="bi {{ $product->status ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>                                    <form
                                        action="{{ route('admin.products.archive', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Pindahkan produk ini ke Arsip Produk?')"
                                    >
                                        @csrf
                                        <button type="submit" class="action-btn detail-btn"
                                                title="Arsipkan"
                                                aria-label="Arsipkan produk {{ $product->name }}">
                                            <i class="bi bi-archive"></i>
                                        </button>
                                    </form>





                                    <form

                                        action="{{ route('admin.products.destroy', $product->id) }}"

                                        method="POST"

                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"

                                    >

                                        @csrf

                                        @method('DELETE')



                                        <button

                                            type="submit"

                                            class="action-btn delete-btn"

                                            title="Hapus"

                                            aria-label="Hapus produk {{ $product->name }}"

                                        >

                                            <i class="bi bi-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>



                    @empty

                        <tr>

                            <td colspan="9" class="empty-products">

                                <i class="bi bi-box-seam display-6"></i>

                                <h5>Belum ada produk</h5>

                                <small>

                                    Tambahkan produk pertama untuk IBEX Rainwear.

                                </small>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>



        {{-- Pagination --}}

        <div class="products-footer">

            {{ $products->links() }}

        </div>



    </div>

</div>

@endsection