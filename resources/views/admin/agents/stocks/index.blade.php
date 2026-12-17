@extends('layouts.app')

@section('title', 'Stok Saya - IBEX Rainwear')

@section('content')
<div class="agent-stock-page">

    <div class="agent-stock-header">
        <a href="{{ route('dashboard') }}" class="agent-stock-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <span class="agent-stock-eyebrow">IBEX RAINWEAR / AGENT CENTER</span>
        <h1>Stok Saya</h1>
        <p>Kelola dan pantau stok produk yang sudah menjadi milik Anda.</p>
    </div>

    <div class="agent-stock-summary">
        <div class="agent-stock-summary-card">
            <span>Total Produk</span>
            <strong>{{ number_format($totalProducts, 0, ',', '.') }}</strong>
            <small>Jenis produk dengan stok tersedia</small>
        </div>

        <div class="agent-stock-summary-card">
            <span>Total Karung</span>
            <strong>{{ number_format($totalBags, 0, ',', '.') }}</strong>
            <small>Jumlah stok pribadi Anda</small>
        </div>

        <div class="agent-stock-summary-card">
            <span>Total Pcs</span>
            <strong>{{ number_format($totalPieces, 0, ',', '.') }}</strong>
            <small>Hasil konversi seluruh karung</small>
        </div>
    </div>

    <div class="agent-stock-panel">

        <div class="agent-stock-panel-heading">
            <div>
                <h2>Daftar Stok Produk</h2>
                <p>Stok yang sudah dipindahkan setelah pembayaran berhasil.</p>
            </div>

            <span class="agent-stock-code">
                {{ $agent->agent_code ?: 'AGEN' }}
            </span>
        </div>

        <form method="GET"
              action="{{ route('agent.stocks.index') }}"
              class="agent-stock-search">

            <div class="agent-stock-search-input">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama atau SKU produk..."
                >
            </div>

            <button type="submit">Cari Produk</button>

            @if($search !== '')
                <a href="{{ route('agent.stocks.index') }}">Reset</a>
            @endif
        </form>

        @if($stocks->count())
            <div class="agent-stock-list">

                @foreach($stocks as $stock)
                    @php
                        $product = $stock->product;
                    @endphp

                    @continue(!$product)

                    <article class="agent-stock-item">

                        <div class="agent-stock-image">
                            <img
                                src="{{ $product->image
                                    ? asset('storage/' . $product->image)
                                    : asset('images/product/jaket1.png') }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/product/jaket1.png') }}';"
                            >
                        </div>

                        <div class="agent-stock-product">
                            <span class="agent-stock-sku">
                                SKU: {{ $product->sku ?: '-' }}
                            </span>

                            <h3>{{ $product->name }}</h3>

                            <span class="agent-stock-price">
                                Harga Agen:
                                @if((float) $product->agent_price > 0)
                                    Rp{{ number_format((float) $product->agent_price, 0, ',', '.') }}
                                    / pcs
                                @else
                                    Belum diatur
                                @endif
                            </span>
                        </div>

                        <div class="agent-stock-quantity">
                            <div>
                                <span>Stok Karung</span>
                                <strong>
                                    {{ number_format($stock->stock_bags, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div>
                                <span>PCS per Karung</span>
                                <strong>
                                    {{ number_format($stock->pcs_per_bag, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="agent-stock-total">
                                <span>Total Pcs</span>
                                <strong>
                                    {{ number_format($stock->total_stock, 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>

                        <div class="agent-stock-status">
                            @if($stock->stock_bags > 0)
                                <span class="in-stock">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Tersedia
                                </span>
                            @else
                                <span class="out-stock">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    Habis
                                </span>
                            @endif
                        </div>

                    </article>
                @endforeach

            </div>

            <div class="agent-stock-pagination">
                {{ $stocks->links() }}
            </div>
        @else
            <div class="agent-stock-empty">
                <i class="bi bi-box-seam"></i>
                <h3>Belum Ada Stok Produk</h3>

                @if($search !== '')
                    <p>Tidak ditemukan produk yang sesuai dengan pencarian Anda.</p>
                    <a href="{{ route('agent.stocks.index') }}">Lihat Semua Stok</a>
                @else
                    <p>
                        Stok pribadi akan muncul di sini setelah pesanan Agen
                        dibayar dan proses pemindahan stok berhasil.
                    </p>
                    <a href="{{ route('new') }}">Mulai Belanja Produk</a>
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
    margin: 0 auto;
    padding: 35px 20px 60px;
    color: #202020;
}

.agent-stock-header {
    margin-bottom: 28px;
}

.agent-stock-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 25px;
    color: #555;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.agent-stock-back:hover {
    color: #d71920;
}

.agent-stock-eyebrow {
    display: block;
    color: #d71920;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 8px;
}

.agent-stock-header h1 {
    font-size: clamp(27px, 4vw, 36px);
    font-weight: 800;
    margin: 0 0 8px;
}

.agent-stock-header p,
.agent-stock-panel-heading p {
    color: #777;
    font-size: 14px;
    margin: 0;
}

.agent-stock-summary {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 25px;
}

.agent-stock-summary-card {
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 14px;
    padding: 22px;
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.agent-stock-summary-card span {
    color: #777;
    font-size: 13px;
    font-weight: 600;
}

.agent-stock-summary-card strong {
    font-size: 29px;
    font-weight: 800;
}

.agent-stock-summary-card small {
    color: #999;
    font-size: 11px;
}

.agent-stock-panel {
    background: #fff;
    border: 1px solid #ededed;
    border-radius: 16px;
    padding: 25px;
}

.agent-stock-panel-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.agent-stock-panel-heading h2 {
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 6px;
}

.agent-stock-code {
    background: #f5f5f5;
    border-radius: 8px;
    padding: 9px 13px;
    font-size: 12px;
    font-weight: 700;
}

.agent-stock-search {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

.agent-stock-search-input {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #e5e5e5;
    border-radius: 9px;
    padding: 0 13px;
}

.agent-stock-search-input i {
    color: #999;
}

.agent-stock-search-input input {
    width: 100%;
    height: 43px;
    border: 0;
    outline: 0;
    background: transparent;
    font-size: 13px;
}

.agent-stock-search button,
.agent-stock-empty a {
    border: 0;
    background: #d71920;
    color: #fff;
    padding: 12px 18px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
}

.agent-stock-search > a {
    color: #777;
    text-decoration: none;
    font-size: 12px;
}

.agent-stock-item {
    display: grid;
    grid-template-columns: 90px minmax(180px, 1fr) minmax(260px, 1.2fr) auto;
    align-items: center;
    gap: 20px;
    padding: 18px 0;
    border-top: 1px solid #eee;
}

.agent-stock-image {
    width: 90px;
    height: 100px;
    background: #f7f7f7;
    border-radius: 10px;
    overflow: hidden;
}

.agent-stock-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.agent-stock-sku {
    font-size: 10px;
    color: #999;
    font-weight: 600;
}

.agent-stock-product h3 {
    margin: 6px 0;
    font-size: 14px;
    font-weight: 750;
}

.agent-stock-price {
    color: #d71920;
    font-size: 11px;
    font-weight: 700;
}

.agent-stock-quantity {
    display: grid;
    grid-template-columns: repeat(3, minmax(65px, 1fr));
    gap: 10px;
}

.agent-stock-quantity div {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.agent-stock-quantity span {
    color: #888;
    font-size: 10px;
}

.agent-stock-quantity strong {
    font-size: 17px;
    font-weight: 800;
}

.agent-stock-total strong {
    color: #d71920;
}

.agent-stock-status span {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.agent-stock-status .in-stock {
    color: #16834b;
}

.agent-stock-status .out-stock {
    color: #d71920;
}

.agent-stock-empty {
    text-align: center;
    padding: 55px 15px;
    border-top: 1px solid #eee;
}

.agent-stock-empty > i {
    color: #ccc;
    font-size: 45px;
}

.agent-stock-empty h3 {
    margin: 15px 0 8px;
    font-size: 18px;
    font-weight: 800;
}

.agent-stock-empty p {
    color: #888;
    font-size: 13px;
    margin-bottom: 20px;
}

.agent-stock-pagination {
    margin-top: 20px;
}

@media (max-width: 850px) {
    .agent-stock-item {
        grid-template-columns: 75px 1fr;
    }

    .agent-stock-image {
        width: 75px;
        height: 85px;
    }

    .agent-stock-quantity {
        grid-column: 1 / -1;
    }

    .agent-stock-status {
        grid-column: 1 / -1;
    }
}

@media (max-width: 560px) {
    .agent-stock-page {
        padding: 25px 13px 40px;
    }

    .agent-stock-summary {
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .agent-stock-summary-card {
        padding: 16px;
    }

    .agent-stock-summary-card strong {
        font-size: 24px;
    }

    .agent-stock-panel {
        padding: 16px;
    }

    .agent-stock-search {
        flex-wrap: wrap;
    }

    .agent-stock-search-input {
        flex-basis: 100%;
    }

    .agent-stock-item {
        gap: 12px;
    }

    .agent-stock-quantity {
        gap: 5px;
    }

    .agent-stock-quantity strong {
        font-size: 14px;
    }
}
</style>
@endpush
