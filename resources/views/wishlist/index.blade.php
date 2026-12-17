@extends('layouts.app')

@section('title', 'Daftar Keinginan - IBEX Rainwear')

@push('styles')

    @vite('resources/css/wishlist.css')

    <style>
        .ibex-wishlist-page .is-disabled,
        .ibex-wishlist-page .is-disabled *,
        .ibex-wishlist-page button:disabled {
            cursor: not-allowed !important;
        }
    </style>

@endpush

@section('content')

<div class="ibex-wishlist-page">

    <div class="ibex-wishlist-container">

        {{-- =========================================================

             HEADER

        ========================================================== --}}

        <div class="ibex-wishlist-header">

            <div class="ibex-wishlist-heading">

                <h1>

                    Daftar Keinginan

                </h1>

                <p>

                    Produk yang kamu simpan

                </p>

            </div>

            {{-- =====================================================

                 BACK BUTTON

            ====================================================== --}}

            <button

                type="button"

                class="ibex-wishlist-back"

                onclick="ibexWishlistBack()"

            >

                <i class="fa-solid fa-arrow-left"></i>

                <span>Kembali</span>

            </button>

        </div>

        {{-- =========================================================

             SUCCESS ALERT

        ========================================================== --}}

        @if (session('wishlist_added'))

            <div

                class="ibex-wishlist-alert success"

                role="alert"

            >

                {{ session('wishlist_added') }}

            </div>

        @endif

        {{-- =========================================================

             REMOVE ALERT

        ========================================================== --}}

        @if (session('wishlist_removed'))

            <div

                class="ibex-wishlist-alert removed"

                role="alert"

            >

                {{ session('wishlist_removed') }}

            </div>

        @endif

        {{-- =========================================================

             EMPTY WISHLIST

        ========================================================== --}}

        @if ($wishlists->isEmpty())

            <div class="ibex-wishlist-empty">

                <div class="ibex-wishlist-empty-icon">

                    ♡

                </div>

                <h2>

                    Wishlist kamu masih kosong

                </h2>

                <p>

                    Simpan produk yang kamu suka agar lebih mudah

                    ditemukan kembali.

                </p>

                <a

                    href="{{ route('new') }}"

                    class="ibex-wishlist-shop-button"

                >

                    Lihat Produk

                </a>

            </div>

        @else

            {{-- =====================================================

                 WISHLIST GRID

            ====================================================== --}}

            <div class="ibex-wishlist-grid">

                @foreach ($wishlists as $wishlist)

                    @php

                        $product = $wishlist->product;

                    @endphp

                    @if ($product)

                    @php

                        $viewer = auth()->user();

                        $viewerIsAgent = $viewer && $viewer->role === 'agent';

                        $viewerIsPremium = $viewer && $viewer->role === 'premium';

                        // Wishlist menampilkan harga dan stok untuk tipe pembelian reguler pengguna.

                        $agentStock = $viewerIsAgent

                            ? $product->agentStocks->first()

                            : null;

                        $agentPcsPerBag = max(1, (int) ($agentStock?->pcs_per_bag ?? 1));

                        $agentStockBags = max(0, (int) ($agentStock?->stock_bags ?? 0));

                        if ($viewerIsAgent) {

                            $displayPrice = (float) ($product->agent_price ?? 0) * $agentPcsPerBag;

                            $availableStock = $agentStockBags;

                            $priceLabel = 'Harga Agen / karung';

                            $stockLabel = 'karung';

                        } elseif ($viewerIsPremium) {

                            $displayPrice = (float) ($product->premium_price ?? 0);

                            $availableStock = max(0, (int) ($product->stock ?? 0));

                            $priceLabel = 'Harga Premium';

                            $stockLabel = 'pcs';

                        } else {

                            $displayPrice = (float) $product->getFinalPrice($viewer);

                            $availableStock = max(0, (int) ($product->stock ?? 0));

                            $priceLabel = 'Harga';

                            $stockLabel = 'pcs';

                        }

                        // Produk arsip tetap terlihat di Wishlist, tetapi tidak dapat dibeli.
                        $isArchived = !is_null($product->archived_at);
                        $isAvailable = !$isArchived && $displayPrice > 0 && $availableStock > 0;

                    @endphp

                        <article

                            class="ibex-wishlist-card"

                        >

                            {{-- =================================================

                                 PRODUCT IMAGE

                            ================================================== --}}

                            <div class="ibex-wishlist-image">

                                @if ($isAvailable)
                                    <a href="{{ route('product.detail', $product->slug) }}" class="ibex-wishlist-image-link">
                                @else
                                    <div class="ibex-wishlist-image-link is-disabled" aria-disabled="true">
                                @endif

                                   @if ($product->image)

    <img

        src="{{ "/storage/" . ltrim($product->image, "/") }}"

        alt="{{ $product->name }}"

        loading="lazy"

        decoding="async"

    >

@else

    <div class="ibex-wishlist-no-image">

        IBEX

    </div>

@endif

                                @if ($isAvailable)
                                    </a>
                                @else
                                    </div>
                                @endif

                                {{-- =================================================

                                     REMOVE WISHLIST

                                ================================================== --}}

                                <form

                                    action="{{ route(

                                        'wishlist.destroy',

                                        $product->slug

                                    ) }}"

                                    method="POST"

                                    class="ibex-wishlist-remove-form"

                                    onsubmit="

                                        return confirm(

                                            'Hapus produk ini dari wishlist?'

                                        );

                                    "

                                >

                                    @csrf

                                    @method('DELETE')

                                    <button

                                        type="submit"

                                        class="ibex-wishlist-remove"

                                        title="Hapus dari wishlist"

                                        aria-label="Hapus dari wishlist"

                                    >

                                        <i

                                            class="fa-solid fa-heart"

                                        ></i>

                                    </button>

                                </form>

                            </div>

                            {{-- =================================================

                                 PRODUCT INFORMATION

                            ================================================== --}}

                            <div class="ibex-wishlist-info">

                                {{-- =================================================

                                     PRODUCT NAME

                                ================================================== --}}

                                @if ($isAvailable)
                                    <a href="{{ route('product.detail', $product->slug) }}" class="ibex-wishlist-name">
                                        {{ $product->name }}
                                    </a>
                                @else
                                    <span class="ibex-wishlist-name is-disabled" aria-disabled="true">
                                        {{ $product->name }}
                                    </span>
                                @endif

                                                                {{-- =================================================

                                     PRODUCT PRICE

                                ================================================== --}}

                                <div class="ibex-wishlist-price">

                                    @if ($displayPrice > 0)

                                        <span class="ibex-wishlist-price-label">{{ $priceLabel }}</span>

                                        Rp {{ number_format($displayPrice, 0, ',', '.') }}

                                    @else

                                        <span class="ibex-wishlist-unavailable">Harga belum tersedia</span>

                                    @endif

                                </div>

                                {{-- =================================================

                                     STOCK

                                ================================================== --}}

                                <div class="ibex-wishlist-stock {{ $isAvailable ? 'available' : 'unavailable' }}">

                                    @if ($isAvailable)
                                        <i class="fa-solid fa-box" aria-hidden="true"></i>
                                        Tersedia
                                    @else
                                        <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>
                                        Produk Tidak Tersedia
                                    @endif
                                </div>

{{-- =================================================

                                     VIEW PRODUCT

                                ================================================== --}}

                                <div class="ibex-wishlist-actions">
                                    @if ($isAvailable)
                                        <a href="{{ route('product.detail', $product->slug) }}" class="ibex-wishlist-view">
                                            Lihat Detail
                                        </a>
                                        @auth
                                            <form action="{{ route('cart.add', $product->slug) }}" method="POST" class="ibex-wishlist-cart-form">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="ibex-wishlist-cart" title="Tambah ke Keranjang" aria-label="Tambah {{ $product->name }} ke Keranjang">
                                                    <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="ibex-wishlist-cart" title="Login untuk membeli" aria-label="Login untuk membeli">
                                                <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                                            </a>
                                        @endauth
                                    @else
                                        <span class="ibex-wishlist-view is-disabled" aria-disabled="true">
                                            Produk Tidak Tersedia
                                        </span>
                                        <button type="button" class="ibex-wishlist-cart is-disabled" disabled title="Produk Tidak Tersedia" aria-label="Produk Tidak Tersedia">
                                            <i class="fa-solid fa-cart-shopping" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>

                            </div>

                        </article>

                    @endif

                @endforeach

            </div>

        @endif

    </div>

</div>

{{-- =========================================================

     BACK BUTTON SCRIPT

========================================================= --}}

<script>

(function () {

    window.ibexWishlistBack = function () {

        /*

        |--------------------------------------------------------------------------

        | CEK HISTORY BROWSER

        |--------------------------------------------------------------------------

        */

        if (window.history.length > 1) {

            window.history.back();

            return;

        }

        /*

        |--------------------------------------------------------------------------

        | FALLBACK

        |--------------------------------------------------------------------------

        |

        | Jika halaman Wishlist dibuka langsung dan tidak ada history,

        | arahkan ke halaman New Collection.

        |

        */

        window.location.href = @json(route('new'));

    };

})();

</script>

@endsection
