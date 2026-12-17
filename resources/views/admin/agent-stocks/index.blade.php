@extends('admin.layouts.app')


@section('title', 'Stok Agen')


@section('content')


<style>

    .agent-stock-page {

        width: 100%;

        max-width: 100%;

        min-width: 0;

        color: #171717;

    }


    .agent-stock-card {

        width: 100%;

        max-width: 100%;

        min-width: 0;

        overflow: hidden;

        background: #fff;

        border: 1px solid #e9e9e9;

        border-radius: 13px;

        box-shadow: 0 3px 12px rgba(0,0,0,.035);

    }


    .agent-stock-card-header {

        padding: 18px 22px;

        border-bottom: 1px solid #ededed;

        background: #fff;

    }


    .agent-stock-card-title {

        margin: 0;

        color: #171717;

        font-size: 16px;

        font-weight: 750;

    }


    .agent-stock-card-description {

        margin: 5px 0 0;

        color: #858585;

        font-size: 12px;

    }


    .agent-stock-search-body { padding: 18px 22px; }


    .agent-stock-label {

        display: block;

        margin-bottom: 7px;

        color: #383838;

        font-size: 12px;

        font-weight: 700;

    }


    .agent-stock-input {

        min-height: 41px;

        border: 1px solid #dedede;

        border-radius: 8px;

        font-size: 13px;

        box-shadow: none !important;

    }


    .agent-stock-input:focus,

    .agent-stock-quantity:focus {

        border-color: #b00020;

        outline: none;

        box-shadow: 0 0 0 3px rgba(176,0,32,.08) !important;

    }


    .agent-stock-btn {

        display: inline-flex;

        min-height: 40px;

        align-items: center;

        justify-content: center;

        gap: 7px;

        padding: 9px 14px;

        border-radius: 8px;

        font-size: 12px;

        font-weight: 700;

        white-space: nowrap;

    }


    .agent-stock-btn-dark {

        color: #fff;

        background: #202124;

        border: 1px solid #202124;

    }


    .agent-stock-btn-dark:hover { color: #fff; background: #000; }


    .agent-stock-btn-outline {

        color: #555;

        background: #fff;

        border: 1px solid #d6d6d6;

    }


    .agent-stock-btn-outline:hover {

        color: #b00020;

        border-color: #b00020;

    }


    /* Tabel dipaksa mengikuti lebar konten, bukan lebar minimum tetap. */

    .agent-stock-table-wrap {

        width: 100%;

        max-width: 100%;

        min-width: 0;

        overflow: hidden;

    }


    .agent-stock-table {

        width: 100% !important;

        max-width: 100%;

        min-width: 0 !important;

        margin: 0;

        table-layout: fixed;

        border-collapse: collapse;

    }


    .agent-stock-table th,

    .agent-stock-table td {

        box-sizing: border-box;

        min-width: 0;

        overflow-wrap: anywhere;

    }


    .agent-stock-table thead th {

        padding: 12px 9px;

        color: #666;

        background: #f8f8f9;

        border-bottom: 1px solid #e8e8e8;

        font-size: 9px;

        font-weight: 800;

        letter-spacing: .025em;

        text-transform: uppercase;

        vertical-align: middle;

    }


    .agent-stock-table tbody td {

        padding: 14px 9px;

        color: #383838;

        border-bottom: 1px solid #ededed;

        font-size: 11px;

        vertical-align: middle;

    }


    .agent-stock-table tbody tr:last-child td { border-bottom: 0; }


    .agent-stock-table th:nth-child(1),

    .agent-stock-table td:nth-child(1) { width: 4%; text-align: center; }


    .agent-stock-table th:nth-child(2),

    .agent-stock-table td:nth-child(2) { width: 23%; }


    .agent-stock-table th:nth-child(3),

    .agent-stock-table td:nth-child(3) { width: 12%; }


    .agent-stock-table th:nth-child(4),

    .agent-stock-table td:nth-child(4) { width: 12%; }


    .agent-stock-table th:nth-child(5),

    .agent-stock-table td:nth-child(5) { width: 49%; }


    .agent-stock-number {

        color: #888 !important;

        text-align: center;

    }


    .agent-stock-product {

        display: flex;

        width: 100%;

        min-width: 0;

        align-items: center;

        gap: 9px;

    }


    .agent-stock-image,

    .agent-stock-image-placeholder {

        display: flex;

        width: 54px;

        height: 58px;

        flex: 0 0 54px;

        align-items: center;

        justify-content: center;

        overflow: hidden;

        background: #f7f7f7;

        border: 1px solid #ededed;

        border-radius: 8px;

    }


    .agent-stock-image { object-fit: contain; }


    .agent-stock-image-placeholder {

        color: #aaa;

        font-size: 20px;

    }


    .agent-stock-product-info { min-width: 0; }


    .agent-stock-product-name {

        display: -webkit-box;

        overflow: hidden;

        margin-bottom: 4px;

        color: #202020;

        font-size: 11px;

        font-weight: 750;

        line-height: 1.4;

        overflow-wrap: anywhere;

        -webkit-box-orient: vertical;

        -webkit-line-clamp: 2;

    }


    .agent-stock-sku {

        display: block;

        color: #888;

        font-size: 9px;

        line-height: 1.35;

        overflow-wrap: anywhere;

    }


    .agent-stock-sku strong { color: #555; }


    .agent-stock-bag-badge {

        display: inline-flex;

        max-width: 100%;

        align-items: center;

        gap: 4px;

        padding: 6px 7px;

        color: #fff;

        background: #262626;

        border-radius: 7px;

        font-size: 9px;

        font-weight: 750;

        white-space: nowrap;

    }


    .agent-stock-pcs {

        color: #333;

        font-size: 11px;

        font-weight: 750;

        overflow-wrap: anywhere;

    }


    .agent-stock-pcs small {

        display: block;

        margin-top: 3px;

        color: #888;

        font-size: 9px;

        font-weight: 400;

    }


    /* Empat pengaturan dibagi dua kolom dalam area pengaturan. */

    .agent-stock-form {

        display: grid;

        width: 100%;

        min-width: 0;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        align-items: end;

        gap: 9px 10px;

    }


    .agent-stock-input-group {

        display: flex;

        flex-direction: column;

        width: 100%;

        min-width: 0;

        gap: 5px;

    }


    .agent-stock-input-group label {

        display: block;

        min-height: 25px;

        margin: 0;

        color: #333;

        font-size: 10px;

        font-weight: 700;

        line-height: 1.35;

        overflow-wrap: anywhere;

    }


    .agent-stock-currency {

        display: flex;

        width: 100%;

        min-width: 0;

        height: 36px;

        overflow: hidden;

        border: 1px solid #dedede;

        border-radius: 7px;

        background: #fff;

    }


    .agent-stock-currency-prefix {

        display: inline-flex;

        flex: 0 0 auto;

        align-items: center;

        padding: 0 9px;

        color: #555;

        background: #f5f5f5;

        border-right: 1px solid #dedede;

        font-size: 11px;

        font-weight: 700;

    }


    .agent-stock-currency input {

        width: 100%;

        min-width: 0;

        height: 100%;

        padding: 7px 9px;

        border: 0;

        outline: none;

        background: transparent;

        font-size: 12px;

        text-align: right;

    }


    .agent-stock-currency:focus-within {

        border-color: #b00020;

        box-shadow: 0 0 0 3px rgba(176,0,32,.08);

    }


    .agent-stock-quantity {

        display: block;

        width: 100%;

        min-width: 0;

        height: 36px;

        padding: 7px 9px;

        border: 1px solid #dedede;

        border-radius: 7px;

        font-size: 12px;

        box-shadow: none !important;

    }


    .agent-stock-input-group small {

        display: block;

        min-height: 24px;

        color: #777;

        font-size: 9px;

        line-height: 1.35;

        overflow-wrap: anywhere;

    }


    .agent-stock-save {

        display: inline-flex;

        width: 100%;

        min-width: 0;

        min-height: 36px;

        align-items: center;

        justify-content: center;

        gap: 5px;

        padding: 7px 10px;

        color: #fff;

        background: #b00020;

        border: 1px solid #b00020;

        border-radius: 7px;

        font-size: 10px;

        font-weight: 750;

        white-space: nowrap;

        transition: .2s ease;

    }


    .agent-stock-save:hover {

        color: #fff;

        background: #900019;

        border-color: #900019;

    }


    .agent-stock-empty {

        padding: 45px 15px !important;

        color: #999 !important;

        text-align: center;

    }


    .agent-stock-info {

        display: flex;

        align-items: flex-start;

        gap: 11px;

        margin-top: 18px;

        padding: 14px 16px;

        color: #475569;

        background: #f8fafc;

        border: 1px solid #e2e8f0;

        border-radius: 10px;

        font-size: 11px;

        line-height: 1.7;

    }


    .agent-stock-info i {

        margin-top: 2px;

        color: #b00020;

        font-size: 16px;

    }


    .agent-stock-info strong { color: #252525; }


    .agent-stock-footer {

        padding: 14px 18px;

        border-top: 1px solid #ededed;

    }


    .agent-stock-alert { border-radius: 9px; font-size: 12px; }


    /* Laptop dengan area konten lebih sempit: tetap dua kolom, ukuran disesuaikan. */

    @media (max-width: 1100px) and (min-width: 768px) {

        .agent-stock-table thead th { padding: 10px 6px; font-size: 8px; }

        .agent-stock-table tbody td { padding: 11px 6px; }

        .agent-stock-table th:nth-child(2),

        .agent-stock-table td:nth-child(2) { width: 21%; }

        .agent-stock-table th:nth-child(3),

        .agent-stock-table td:nth-child(3) { width: 12%; }

        .agent-stock-table th:nth-child(4),

        .agent-stock-table td:nth-child(4) { width: 12%; }

        .agent-stock-table th:nth-child(5),

        .agent-stock-table td:nth-child(5) { width: 51%; }

        .agent-stock-image,

        .agent-stock-image-placeholder {

            width: 43px; height: 48px; flex-basis: 43px;

        }

        .agent-stock-form { gap: 7px; }

        .agent-stock-input-group label { font-size: 9px; }

        .agent-stock-quantity { height: 34px; padding: 6px; font-size: 11px; }

        .agent-stock-input-group small { font-size: 8px; }

    }


    /* Ponsel: setiap produk menjadi blok vertikal, tanpa scroll horizontal. */

    @media (max-width: 767.98px) {

        .agent-stock-card-header,

        .agent-stock-search-body { padding: 14px; }


        .agent-stock-table-wrap { overflow: visible; }


        .agent-stock-table,

        .agent-stock-table tbody,

        .agent-stock-table tr,

        .agent-stock-table td {

            display: block;

            width: 100% !important;

        }


        .agent-stock-table { table-layout: auto; }

        .agent-stock-table thead { display: none; }


        .agent-stock-table tbody tr {

            padding: 12px;

            border-bottom: 1px solid #e8e8e8;

        }


        .agent-stock-table tbody td {

            padding: 7px 0;

            border: 0;

        }


        .agent-stock-number { display: none !important; }


        .agent-stock-form {

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 9px;

        }


        .agent-stock-product { gap: 10px; }

        .agent-stock-image,

        .agent-stock-image-placeholder {

            width: 52px; height: 56px; flex-basis: 52px;

        }


        .agent-stock-save { min-height: 36px; }

        .agent-stock-info { padding: 12px; }

    }

</style>


<div class="agent-stock-page">


    {{-- HEADER --}}


    <div class="agent-stock-heading">


        <div>


            <h1 class="agent-stock-title">Stok Bersama Agen</h1>


            <p class="agent-stock-subtitle">


                Kelola persediaan produk untuk seluruh agen IBEX Rainwear.


                Jumlah pcs per karung, harga per karung, dan minimal pembelian dapat diatur secara manual.


            </p>


        </div>


    </div>


    {{-- NOTIFIKASI BERHASIL --}}


    @if (session('success'))


        <div class="alert alert-success alert-dismissible fade show agent-stock-alert mb-3"


             role="alert">


            <i class="bi bi-check-circle me-2"></i>


            {{ session('success') }}


            <button type="button"


                    class="btn-close"


                    data-bs-dismiss="alert"


                    aria-label="Tutup"></button>


        </div>


    @endif


    {{-- NOTIFIKASI VALIDASI --}}


    @if ($errors->any())


        <div class="alert alert-danger agent-stock-alert mb-3" role="alert">


            <strong>


                <i class="bi bi-exclamation-circle me-1"></i>


                Periksa kembali data berikut:


            </strong>


            <ul class="mb-0 mt-2">


                @foreach ($errors->all() as $error)


                    <li>{{ $error }}</li>


                @endforeach


            </ul>


        </div>


    @endif


    {{-- PENCARIAN --}}


    <div class="agent-stock-card mb-4">


        <div class="agent-stock-search-body">


            <form method="GET"


                  action="{{ route('admin.agent-stocks.index') }}"


                  class="row g-3 align-items-end">


                <div class="col-md-8">


                    <label for="search" class="agent-stock-label">


                        <i class="bi bi-search me-1"></i>


                        Cari Produk


                    </label>


                    <input


                        type="text"


                        name="search"


                        id="search"


                        class="form-control agent-stock-input"


                        value="{{ $search ?? '' }}"


                        placeholder="Masukkan nama atau SKU produk..."


                    >


                </div>


                <div class="col-md-4">


                    <div class="agent-stock-search-actions d-flex gap-2">


                        <button type="submit"


                                class="agent-stock-btn agent-stock-btn-dark flex-fill">


                            <i class="bi bi-search"></i>


                            Cari


                        </button>


                        <a href="{{ route('admin.agent-stocks.index') }}"


                           class="agent-stock-btn agent-stock-btn-outline">


                            <i class="bi bi-arrow-counterclockwise"></i>


                            Reset


                        </a>


                    </div>


                </div>


            </form>


        </div>


    </div>


    {{-- TABEL PRODUK --}}


    <div class="agent-stock-card">


        <div class="agent-stock-card-header">


            <h2 class="agent-stock-card-title">


                <i class="bi bi-box-seam me-2"></i>


                Daftar Stok Produk


            </h2>


            <p class="agent-stock-card-description">


                Atur stok bersama, harga khusus, dan batas minimal pembelian yang berlaku untuk semua agen.


            </p>


        </div>


        <div class="agent-stock-table-wrap">


            <table class="table agent-stock-table">


                <thead>


                    <tr>


                        <th class="agent-stock-number">No.</th>


                        <th>Produk</th>


                        <th>Stok Karung</th>


                        <th>Setara PCS</th>


                        <th style="min-width: 570px;">


                            Atur Stok, Harga, dan Minimal Pembelian Agen


                        </th>


                    </tr>


                </thead>


                <tbody>


                    @forelse ($products as $product)


                        @php


                            $sharedStock = $product->agentStocks->first();


                            $stockBags = (int) ($sharedStock?->stock_bags ?? 0);


                            $pcsPerBag = (int) ($sharedStock?->pcs_per_bag ?? 10);


                            $stockPcs = $stockBags * $pcsPerBag;


                            $imagePath = $product->image


                                ? asset('storage/' . ltrim($product->image, '/'))


                                : null;


                            $isOldProduct = (string) old('product_id') === (string) $product->id;


                        @endphp


                        <tr>


                            {{-- NOMOR --}}


                            <td class="agent-stock-number">


                                {{ $products->firstItem() + $loop->index }}


                            </td>


                            {{-- PRODUK --}}


                            <td>


                                <div class="agent-stock-product">


                                    @if ($imagePath)


                                        <img


                                            src="{{ $imagePath }}"


                                            class="agent-stock-image"


                                            alt="{{ $product->name }}"


                                            loading="lazy"


                                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"


                                        >


                                        <div class="agent-stock-image-placeholder"


                                             style="display:none;">


                                            <i class="bi bi-image"></i>


                                        </div>


                                    @else


                                        <div class="agent-stock-image-placeholder">


                                            <i class="bi bi-image"></i>


                                        </div>


                                    @endif


                                    <div class="agent-stock-product-info">


                                        <div class="agent-stock-product-name">


                                            {{ $product->name }}


                                        </div>


                                        <span class="agent-stock-sku">


                                            SKU:


                                            <strong>{{ $product->sku ?: '-' }}</strong>


                                        </span>


                                    </div>


                                </div>


                            </td>


                            {{-- STOK KARUNG --}}


                            <td>


                                <span class="agent-stock-bag-badge">


                                    <i class="bi bi-box-seam"></i>


                                    {{ number_format($stockBags, 0, ',', '.') }}


                                    karung


                                </span>


                            </td>


                            {{-- KONVERSI PCS --}}


                            <td>


                                <div class="agent-stock-pcs">


                                    {{ number_format($stockPcs, 0, ',', '.') }} pcs


                                    <small>


                                        {{ number_format($pcsPerBag, 0, ',', '.') }}


                                        pcs per karung


                                    </small>


                                </div>


                            </td>


                            {{-- FORM UPDATE STOK --}}


                            <td>


                                <form


                                    method="POST"


                                    action="{{ route('admin.agent-stocks.update') }}"


                                    class="agent-stock-form"


                                >


                                    @csrf
                                    @method('PUT')

                                    <input


                                        type="hidden"


                                        name="product_id"


                                        value="{{ $product->id }}"


                                    >


                                    {{-- JUMLAH KARUNG --}}


                                    <div class="agent-stock-input-group">


                                        <label for="stock_bags_{{ $product->id }}">


                                            Jumlah Karung


                                        </label>


                                        <input


                                            id="stock_bags_{{ $product->id }}"


                                            type="number"


                                            name="stock_bags"


                                            class="agent-stock-quantity"


                                            min="0"


                                            max="1000000"


                                            step="1"


                                            required


                                            value="{{ $isOldProduct

                                                ? old('stock_bags', $stockBags)

                                                : $stockBags }}"


                                            aria-label="Jumlah karung {{ $product->name }}"


                                        >


                                        <small>


                                            Jumlah karung stok tersedia.


                                        </small>


                                    </div>


                                    {{-- PCS PER KARUNG --}}


                                    <div class="agent-stock-input-group">


                                        <label for="pcs_per_bag_{{ $product->id }}">


                                            Isi per Karung (PCS)


                                        </label>


                                        <input


                                            id="pcs_per_bag_{{ $product->id }}"


                                            type="number"


                                            name="pcs_per_bag"


                                            class="agent-stock-quantity"


                                            min="1"


                                            max="1000000"


                                            step="1"


                                            required


                                            value="{{ $isOldProduct


                                                ? old('pcs_per_bag', $pcsPerBag)


                                                : $pcsPerBag }}"


                                            aria-label="Jumlah pcs per karung {{ $product->name }}"


                                        >


                                        <small>


                                            Jumlah pcs dalam satu karung.


                                        </small>


                                    </div>


                                    {{-- HARGA KHUSUS AGEN --}}

                                    @php

                                        $agentPriceValue = $isOldProduct

                                            ? old('agent_price', $product->agent_price)

                                            : $product->agent_price;


                                        $agentPriceRaw = $agentPriceValue !== null && $agentPriceValue !== ''

                                            ? (string) (int) round((float) $agentPriceValue)

                                            : '';

                                    @endphp


                                    <div class="agent-stock-input-group">

                                        <label for="agent_price_display_{{ $product->id }}">

                                            Harga Khusus Agen (per PCS)

                                        </label>


                                        <div class="agent-stock-currency">

                                            <span class="agent-stock-currency-prefix">Rp</span>

                                            <input

                                                id="agent_price_display_{{ $product->id }}"

                                                type="text"

                                                class="agent-price-display"

                                                inputmode="numeric"

                                                autocomplete="off"

                                                value="{{ $agentPriceRaw !== '' ? number_format((float) $agentPriceRaw, 0, ',', '.') : '' }}"

                                                placeholder="0"

                                                data-hidden-id="agent_price_value_{{ $product->id }}"

                                                aria-label="Harga khusus agen dalam Rupiah untuk {{ $product->name }}"

                                            >

                                        </div>


                                        <input

                                            type="hidden"

                                            id="agent_price_value_{{ $product->id }}"

                                            name="agent_price"

                                            value="{{ $agentPriceRaw }}"

                                        >


                                        <small>

                                            Harga per PCS untuk seluruh agen. Total harga per karung dihitung dari harga per PCS dikalikan isi per karung. Kosongkan jika belum ditentukan.

                                        </small>

                                    </div>


                                    {{-- MINIMAL PEMBELIAN AGEN --}}


                                    <div class="agent-stock-input-group">


                                        <label for="agent_min_qty_{{ $product->id }}">


                                            Minimal Pembelian Agen


                                        </label>


                                        <input


                                            id="agent_min_qty_{{ $product->id }}"


                                            type="number"


                                            name="agent_min_qty"


                                            class="agent-stock-quantity"


                                            min="1"


                                            max="1000000"


                                            step="1"


                                            value="{{ $isOldProduct


                                                ? old('agent_min_qty', $product->agent_min_qty)


                                                : $product->agent_min_qty }}"


                                            placeholder="Tidak dibatasi"


                                            aria-label="Minimal pembelian agen {{ $product->name }}"


                                        >


                                        <small>


                                            Dalam karung. Kosongkan jika tidak dibatasi.


                                        </small>


                                    </div>


                                    {{-- SIMPAN --}}


                                    <button type="submit" class="agent-stock-save">


                                        <i class="bi bi-check-lg"></i>


                                        Simpan


                                    </button>


                                </form>


                            </td>


                        </tr>


                    @empty


                        <tr>


                            <td colspan="5" class="agent-stock-empty">


                                <i class="bi bi-inbox"></i>


                                <strong>Produk tidak ditemukan</strong>


                                Coba gunakan kata kunci lain atau tekan Reset.


                            </td>


                        </tr>


                    @endforelse


                </tbody>


            </table>


        </div>


        {{-- PAGINATION --}}


        @if ($products->hasPages())


            <div class="agent-stock-footer">


                {{ $products->links() }}


            </div>


        @endif


    </div>


    {{-- INFORMASI STOK BERSAMA --}}


    <div class="agent-stock-info">


        <i class="bi bi-info-circle-fill"></i>


        <div>


            <strong>Informasi Stok Bersama</strong><br>


            Stok pada halaman ini digunakan bersama oleh seluruh agen.


            Jika stok diperbarui, jumlah stok yang tersedia untuk agen


            akan mengikuti nilai terbaru.


            Stok Customer, Member, dan Premium tetap dikelola terpisah.


            <br>


            <strong>Petunjuk pengisian:</strong>


            <ul class="mb-0 ps-3">


                <li>


                    <strong>Jumlah Karung:</strong>


                    jumlah karung stok yang tersedia.


                </li>


                <li>


                    <strong>Isi per Karung (PCS):</strong>


                    jumlah produk satuan di dalam satu karung.


                </li>


                <li>


                    <strong>Total PCS:</strong>


                    jumlah karung dikalikan isi per karung.


                </li>


                <li>


                    <strong>Minimal Pembelian Agen:</strong>


                    jumlah karung paling sedikit yang harus dibeli agen dalam satu transaksi.


                </li>


            </ul>


            <p class="mt-2 mb-0">


                Contoh: 6 karung × 25 pcs = <strong>150 pcs</strong>.


                Jika minimal pembelian diatur 2 karung, agen harus membeli


                minimal 2 karung produk tersebut.


                Stok ini digunakan bersama oleh seluruh agen.


            </p>


        </div>


    </div>


</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    function formatRupiahInput(value) {

        const digits = String(value ?? '').replace(/[^0-9]/g, '');

        if (digits === '') return '';

        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

    }


    document.querySelectorAll('.agent-price-display').forEach(function (input) {

        const hidden = document.getElementById(input.dataset.hiddenId);

        if (!hidden) return;


        function syncValue() {

            const digits = input.value.replace(/[^0-9]/g, '');

            hidden.value = digits;

            input.value = formatRupiahInput(digits);

        }


        input.addEventListener('input', function () {

            const cursorFromEnd = input.value.length - input.selectionStart;

            syncValue();

            const position = Math.max(0, input.value.length - cursorFromEnd);

            input.setSelectionRange(position, position);

        });


        input.addEventListener('blur', syncValue);


        const form = input.closest('form');

        if (form) {

            form.addEventListener('submit', function () {

                hidden.value = input.value.replace(/[^0-9]/g, '');

            });

        }

    });

});

</script>


@endsection
