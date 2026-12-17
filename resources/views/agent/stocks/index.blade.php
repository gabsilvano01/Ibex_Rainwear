@extends('layouts.app')

@section('title', 'Stok Saya - IBEX Rainwear')

@section('content')
<div class="agent-stock-page">

    <div class="agent-stock-header">
        <a href="{{ route('dashboard') }}" class="agent-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>

        <span class="agent-eyebrow">IBEX RAINWEAR / AGENT CENTER</span>
        <h1>Stok Saya</h1>
        <p>Pantau stok produk yang sudah menjadi milik Anda.</p>
    </div>

    <div class="agent-stock-summary">
        <div class="summary-card">
            <i class="bi bi-box-seam"></i>
            <span>Total Produk</span>
            <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
        </div>

        <div class="summary-card">
            <i class="bi bi-boxes"></i>
            <span>Total Karung</span>
            <strong>{{ number_format($totalBags, 0, ',', '.') }}</strong>
        </div>

        <div class="summary-card">
            <i class="bi bi-box2"></i>
            <span>Total Pcs</span>
            <strong>{{ number_format($totalPieces, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="stock-panel">

        <div class="stock-panel-heading">
            <div>
                <h2>Daftar Stok Produk</h2>
                <p>Stok pribadi Agen IBEX Rainwear.</p>
            </div>

            <span class="agent-code">
                {{ $agent->agent_code ?: 'AGEN' }}
            </span>
        </div>

        <form method="GET"
              action="{{ route('agent.stocks.index') }}"
              class="stock-search">

            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama atau SKU produk..."
            >

            <button type="submit">
                <i class="bi bi-search"></i> Cari
            </button>

            @if($search !== '')
                <a href="{{ route('agent.stocks.index') }}">Reset</a>
            @endif
        </form>

        @if($stocks->count() > 0)

            <div class="stock-list">

                @foreach($stocks as $stock)
                    @php
                        $product = $stock->product;
                    @endphp

                    @if($product)
                        <article class="stock-item">

                            <div class="stock-image">
                                <img
                                    src="{{ $product->image
                                        ? asset('storage/' . $product->image)
                                        : asset('images/product/jaket1.png') }}"
                                    alt="{{ $product->name }}"
                                    onerror="this.onerror=null;this.src='{{ asset('images/product/jaket1.png') }}';"
                                >
                            </div>

                            <div class="stock-product">
                                <small>SKU: {{ $product->sku ?: '-' }}</small>
                                <h3>{{ $product->name }}</h3>

                                <span>
                                    Harga Agen:
                                    @if((float) $product->agent_price > 0)
                                        Rp{{ number_format((float) $product->agent_price, 0, ',', '.') }}/pcs
                                    @else
                                        Belum diatur
                                    @endif
                                </span>
                            </div>

                            <div class="stock-quantities">
                                <div>
                                    <small>Stok Karung</small>
                                    <strong>{{ number_format($stock->stock_bags, 0, ',', '.') }}</strong>
                                </div>

                                <div>
                                    <small>Pcs per Karung</small>
                                    <strong>{{ number_format($stock->pcs_per_bag, 0, ',', '.') }}</strong>
                                </div>

                                <div>
                                    <small>Total Pcs</small>
                                    <strong class="total-pcs">
                                        {{ number_format($stock->total_stock, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="stock-status">
                                @if($stock->stock_bags > 0)
                                    <span class="available">
                                        <i class="bi bi-check-circle-fill"></i> Tersedia
                                    </span>
                                @else
                                    <span class="empty">
                                        <i class="bi bi-exclamation-circle-fill"></i> Habis
                                    </span>
                                @endif
                            </div>

                        </article>
                    @endif
                @endforeach

            </div>

            <div class="stock-pagination">
                {{ $stocks->links() }}
            </div>

        @else

            <div class="stock-empty">
                <i class="bi bi-box-seam"></i>

                <h3>
                    {{ $search !== '' ? 'Produk Tidak Ditemukan' : 'Belum Ada Stok Produk' }}
                </h3>

                <p>
                    @if($search !== '')
                        Tidak ditemukan produk yang sesuai dengan pencarian.
                    @else
                        Stok pribadi akan muncul setelah pembayaran pesanan
                        Agen berhasil dan proses pemindahan stok selesai.
                    @endif
                </p>

                @if($search !== '')
                    <a href="{{ route('agent.stocks.index') }}">Lihat Semua Stok</a>
                @else
                    <a href="{{ route('new') }}">Belanja Produk</a>
                @endif
            </div>

        @endif

    </div>
</div>
@endsection

@push('styles')
<style>
.agent-stock-page {
    max-width: 1200px;
    margin: auto;
    padding: 35px 20px 60px;
    color: #222;
}

.agent-back {
    display: inline-block;
    margin-bottom: 25px;
    color: #555;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.agent-back:hover {
    color: #d71920;
}

.agent-eyebrow {
    display: block;
    color: #d71920;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.agent-stock-header h1 {
    font-size: 34px;
    font-weight: 800;
    margin: 8px 0;
}

.agent-stock-header p,
.stock-panel-heading p {
    color: #888;
    font-size: 13px;
}

.agent-stock-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin: 25px 0;
}

.summary-card {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 13px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.summary-card i {
    color: #d71920;
    font-size: 23px;
}

.summary-card span,
.stock-quantities small {
    color: #888;
    font-size: 12px;
}

.summary-card strong {
    font-size: 27px;
    font-weight: 800;
}

.stock-panel {
    background: #fff;
    border: 1px solid #eee;
    border-radius: 15px;
    padding: 25px;
}

.stock-panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.stock-panel-heading h2 {
    font-size: 19px;
    font-weight: 800;
    margin: 0;
}

.agent-code {
    background: #f5f5f5;
    border-radius: 7px;
    padding: 9px 13px;
    font-size: 12px;
    font-weight: 700;
}

.stock-search {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}

.stock-search input {
    flex: 1;
    min-width: 0;
    height: 43px;
    padding: 0 13px;
    border: 1px solid #e5e5e5;
    border-radius: 8px;
}

.stock-search button,
.stock-empty a {
    border: 0;
    background: #d71920;
    color: #fff;
    border-radius: 8px;
    padding: 11px 17px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
}

.stock-search > a {
    align-self: center;
    color: #777;
    font-size: 12px;
    text-decoration: none;
}

.stock-item {
    display: grid;
    grid-template-columns: 85px minmax(150px, 1fr) minmax(230px, 1.2fr) auto;
    align-items: center;
    gap: 18px;
    padding: 18px 0;
    border-top: 1px solid #eee;
}

.stock-image {
    width: 85px;
    height: 95px;
    background: #f7f7f7;
    border-radius: 9px;
    overflow: hidden;
}

.stock-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.stock-product small {
    color: #999;
    font-size: 10px;
}

.stock-product h3 {
    font-size: 14px;
    font-weight: 750;
    margin: 7px 0;
}

.stock-product > span {
    color: #d71920;
    font-size: 11px;
    font-weight: 700;
}

.stock-quantities {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
}

.stock-quantities div {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.stock-quantities strong {
    font-size: 16px;
}

.total-pcs {
    color: #d71920;
}

.stock-status span {
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.available {
    color: #16834b;
}

.empty {
    color: #d71920;
}

.stock-empty {
    text-align: center;
    padding: 55px 15px;
    border-top: 1px solid #eee;
}

.stock-empty > i {
    font-size: 45px;
    color: #ccc;
}

.stock-empty h3 {
    font-size: 18px;
    font-weight: 800;
    margin: 15px 0 8px;
}

.stock-empty p {
    color: #888;
    font-size: 13px;
    margin-bottom: 20px;
}

.stock-pagination {
    margin-top: 20px;
}

@media(max-width: 850px) {
    .stock-item {
        grid-template-columns: 75px 1fr;
    }

    .stock-image {
        width: 75px;
        height: 85px;
    }

    .stock-quantities,
    .stock-status {
        grid-column: 1 / -1;
    }
}

@media(max-width: 560px) {
    .agent-stock-page {
        padding: 25px 13px 40px;
    }

    .agent-stock-summary {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .stock-panel {
        padding: 15px;
    }

    .stock-search {
        flex-wrap: wrap;
    }

    .stock-search input {
        flex-basis: 100%;
    }

    .stock-item {
        gap: 12px;
    }

    .stock-quantities strong {
        font-size: 13px;
    }
}
</style>
@endpush
