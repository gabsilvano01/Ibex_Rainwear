@extends('admin.layouts.app')

@section('title', 'Products')

@section('content')

<style>
    .products-page {
        color: #111;
    }

    .products-header {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px 14px 0 0;
        padding: 22px;
    }

    .products-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .products-subtitle {
        color: #999;
        font-size: 13px;
        margin: 0;
    }

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-ibex:hover {
        background: #8f0000;
        color: #fff;
    }

    .products-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
    }

    .products-table {
        margin: 0;
    }

    .products-table thead th {
        background: #f7f7f7;
        color: #777;
        border-bottom: 1px solid #e5e5e5;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .products-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        color: #444;
        vertical-align: middle;
    }

    .products-table tbody tr:last-child td {
        border-bottom: none;
    }

    .products-table tbody tr:hover {
        background: #fafafa;
    }

    .product-image {
        width: 55px;
        height: 55px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eee;
    }

    .product-name {
        font-weight: 600;
        color: #111;
        margin-bottom: 3px;
    }

    .product-sku {
        display: inline-block;
        color: #999;
        font-size: 11px;
        font-family: monospace;
    }

    .product-category {
        color: #777;
    }

    .price-main {
        font-weight: 700;
        color: #111;
        white-space: nowrap;
    }

    .price-item {
        display: block;
        font-size: 11px;
        margin-top: 4px;
        white-space: nowrap;
    }

    .price-premium {
        color: #555;
    }

    .price-agent {
        color: #777;
    }

    .price-old {
        color: #999;
        text-decoration: line-through;
    }

    .price-discount {
        color: #b00000;
        font-weight: 600;
    }

    .promo-box {
        min-width: 130px;
    }

    .promo-badge {
        display: inline-block;
        padding: 4px 7px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .04em;
        margin-bottom: 4px;
    }

    .promo-flash {
        background: #111;
        color: #fff;
    }

    .promo-clearance {
        background: #b00000;
        color: #fff;
    }

    .promo-price {
        display: block;
        color: #b00000;
        font-size: 12px;
        font-weight: 700;
    }

    .promo-stock {
        display: block;
        color: #888;
        font-size: 10px;
        margin-top: 2px;
    }

    .no-promo {
        color: #bbb;
        font-size: 12px;
    }

    .ibex-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-stock {
        background: #f1f1f1;
        color: #555;
    }

    .badge-empty {
        background: #111;
        color: #fff;
    }

    .badge-active {
        background: #b00000;
        color: #fff;
    }

    .badge-inactive {
        background: #e9e9e9;
        color: #777;
    }

    .badge-featured {
        background: #111;
        color: #fff;
        margin-left: 4px;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid #e5e5e5;
        background: #fff;
        font-size: 14px;
        transition: .2s;
    }

    .edit-btn {
        color: #111;
    }

    .edit-btn:hover {
        background: #111;
        color: #fff;
    }

    .delete-btn {
        color: #b00000;
    }

    .delete-btn:hover {
        background: #b00000;
        color: #fff;
    }

    .detail-btn {
        color: #555;
    }

    .detail-btn:hover {
        background: #b00000;
        color: #fff;
    }

    .empty-products {
        padding: 70px 20px !important;
        text-align: center;
        color: #999 !important;
    }

    .empty-products i {
        color: #ccc;
    }

    .empty-products h5 {
        color: #555;
        font-size: 15px;
    }

    .products-footer {
        padding: 15px 20px;
        background: #fff;
        border-top: 1px solid #eee;
    }

    .products-footer nav {
        margin: 0;
    }

    .ibex-alert {
        border: 0;
        border-left: 4px solid #b00000;
        background: #f8f8f8;
        color: #333;
        border-radius: 8px;
        font-size: 13px;
    }

    .limit-text {
        display: block;
        color: #999;
        font-size: 10px;
        margin-top: 2px;
    }
</style>


<div class="products-page">

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert ibex-alert alert-dismissible fade show mb-3">

            <i class="bi bi-check-circle me-2"></i>

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>
    @endif


    <div class="products-card">

        {{-- HEADER --}}
        <div class="products-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h4 class="products-title">
                        Product Management
                    </h4>

                    <p class="products-subtitle">
                        Kelola produk, harga member, stok dan promo IBEX Rainwear
                    </p>
                </div>

                <a
                    href="{{ route('admin.products.create') }}"
                    class="btn btn-ibex">

                    <i class="bi bi-plus-lg me-1"></i>

                    Tambah Produk

                </a>

            </div>

        </div>


        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table products-table align-middle">

                <thead>

                    <tr>

                        <th width="55">
                            No
                        </th>

                        <th width="80">
                            Gambar
                        </th>

                        <th>
                            Produk
                        </th>

                        <th>
                            Kategori
                        </th>

                        <th>
                            Harga
                        </th>

                        <th>
                            Promo
                        </th>

                        <th>
                            Stok
                        </th>

                        <th>
                            Status
                        </th>

                        <th width="150" class="text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                @forelse($products as $product)

                    <tr>

                        {{-- NO --}}
                        <td>
                            {{ $products->firstItem() + $loop->index }}
                        </td>


                        {{-- IMAGE --}}
                        <td>

                            @if($product->image)

                                <img
                                    src="{{ asset('storage/'.$product->image) }}"
                                    class="product-image"
                                    alt="{{ $product->name }}">

                            @else

                                <div class="product-image d-flex align-items-center justify-content-center bg-light">

                                    <i class="bi bi-image text-muted"></i>

                                </div>

                            @endif

                        </td>


                        {{-- PRODUCT --}}
                        <td>

                            <div class="product-name">
                                {{ $product->name }}
                            </div>

                            <span class="product-sku">
                                SKU: {{ $product->sku ?? '-' }}
                            </span>

                        </td>


                        {{-- CATEGORY --}}
                        <td>

                            <span class="product-category">
                                {{ $product->category->name ?? '-' }}
                            </span>

                        </td>


                        {{-- PRICE --}}
                        <td>

                            <span class="price-main">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>


                            {{-- PREMIUM --}}
                            @if($product->premium_price)
                                <span class="price-item price-premium">
                                    Premium:
                                    Rp {{ number_format($product->premium_price, 0, ',', '.') }}
                                </span>

                                @if($product->premium_max_qty)
                                    <span class="limit-text">
                                        Maks. {{ $product->premium_max_qty }} pcs
                                    </span>
                                @endif
                            @endif


                            {{-- AGENT --}}
                            @if($product->agent_price)
                                <span class="price-item price-agent">
                                    Agen:
                                    Rp {{ number_format($product->agent_price, 0, ',', '.') }}
                                </span>

                                @if($product->agent_max_qty)
                                    <span class="limit-text">
                                        Maks. {{ $product->agent_max_qty }} pcs
                                    </span>
                                @endif
                            @endif


                            {{-- LEGACY DISCOUNT --}}
                            @if(
                                $product->discount_price &&
                                !$product->premium_price &&
                                !$product->agent_price
                            )

                                <span class="price-item price-discount">
                                    Diskon:
                                    Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                                </span>

                            @endif

                        </td>


                        {{-- PROMO --}}
                        <td>

                            <div class="promo-box">

                                {{-- FLASH SALE --}}
                                @if($product->isFlashSaleAvailable())

                                    <span class="promo-badge promo-flash">
                                        FLASH SALE
                                    </span>

                                    <span class="promo-price">
                                        Rp {{ number_format($product->flash_sale_price, 0, ',', '.') }}
                                    </span>

                                    @if($product->flash_sale_stock !== null)
                                        <span class="promo-stock">
                                            Stok promo:
                                            {{ $product->flash_sale_stock }}
                                        </span>
                                    @endif


                                {{-- CLEARANCE --}}
                                @elseif($product->isClearanceAvailable())

                                    <span class="promo-badge promo-clearance">
                                        CUCI GUDANG
                                    </span>

                                    <span class="promo-price">
                                        Rp {{ number_format($product->clearance_price, 0, ',', '.') }}
                                    </span>

                                    @if($product->clearance_stock !== null)
                                        <span class="promo-stock">
                                            Stok promo:
                                            {{ $product->clearance_stock }}
                                        </span>
                                    @endif


                                {{-- NO PROMO --}}
                                @else

                                    <span class="no-promo">
                                        Tidak ada promo
                                    </span>

                                @endif

                            </div>

                        </td>


                        {{-- STOCK --}}
                        <td>

                            @if($product->stock > 10)

                                <span class="ibex-badge badge-stock">
                                    {{ $product->stock }}
                                </span>

                            @elseif($product->stock > 0)

                                <span class="ibex-badge badge-active">
                                    {{ $product->stock }}
                                </span>

                            @else

                                <span class="ibex-badge badge-empty">
                                    Habis
                                </span>

                            @endif

                        </td>


                        {{-- STATUS --}}
                        <td>

                            @if($product->status)

                                <span class="ibex-badge badge-active">
                                    Aktif
                                </span>

                            @else

                                <span class="ibex-badge badge-inactive">
                                    Nonaktif
                                </span>

                            @endif


                            @if($product->featured)

                                <span class="ibex-badge badge-featured">
                                    Featured
                                </span>

                            @endif

                        </td>


                        {{-- ACTION --}}
                        <td>

                            <div class="d-flex justify-content-center gap-2">

                                {{-- DETAIL --}}
                                <a
                                    href="{{ route('admin.products.show', $product->id) }}"
                                    class="action-btn detail-btn"
                                    title="Detail">

                                    <i class="bi bi-eye"></i>

                                </a>


                                {{-- EDIT --}}
                                <a
                                    href="{{ route('admin.products.edit', $product->id) }}"
                                    class="action-btn edit-btn"
                                    title="Edit">

                                    <i class="bi bi-pencil"></i>

                                </a>


                                {{-- DELETE --}}
                                <form
                                    action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="action-btn delete-btn"
                                        title="Hapus"
                                        onclick="return confirm('Yakin ingin menghapus produk ini?')">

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

                            <h5 class="mt-3 mb-1">
                                Belum ada produk
                            </h5>

                            <small>
                                Tambahkan produk pertama untuk IBEX Rainwear.
                            </small>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="products-footer">

            {{ $products->links() }}

        </div>

    </div>

</div>

@endsection