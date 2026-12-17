@extends('layouts.app')


@section('title', $category->name . ' - IBEX Rainwear')


@php

    use App\Models\Wishlist;

    use Illuminate\Support\Str;

    use Illuminate\Support\Facades\Route;


    $viewer = auth()->user();


    $wishlistProductIds = [];


    if (auth()->check()) {

        $wishlistProductIds = Wishlist::query()

            ->where('user_id', auth()->id())

            ->pluck('product_id')

            ->map(fn ($id) => (int) $id)

            ->toArray();

    }


    $categoryProducts = $products ?? collect();


    $viewerIsAgent = $viewer && (

        in_array(strtolower((string) ($viewer->role ?? '')), ['agent', 'agen'], true)

        || (method_exists($viewer, 'isAgen') && $viewer->isAgen())

        || (method_exists($viewer, 'isAgent') && $viewer->isAgent())

        || (method_exists($viewer, 'isMembershipAgent') && $viewer->isMembershipAgent())

    );

@endphp


@vite(['resources/css/new-collection.css', 'resources/css/category-page.css'])


@section('content')

<div class="ibex-new-page ibex-category-page">


    {{-- BANNER KATEGORI DARI ADMIN --}}

    @if (isset($pageBanners) && $pageBanners->isNotEmpty())

        <section

            class="ibex-category-admin-banners"

            aria-label="Banner {{ $category->name }}"

        >

            @foreach ($pageBanners as $banner)

                @php

                    $rawBannerImage = trim((string) ($banner->image ?? ''));


                    $bannerImage = $rawBannerImage === ''

                        ? null

                        : (

                            Str::startsWith($rawBannerImage, ['http://', 'https://'])

                                ? $rawBannerImage

                                : asset('storage/' . ltrim(str_replace('\\', '/', $rawBannerImage), '/'))

                        );


                    $bannerLink = trim((string) ($banner->button_link ?: $banner->link));

                    $bannerTitle = trim((string) ($banner->title ?? ''));

                @endphp


                @if ($bannerImage)

                    <div class="ibex-category-admin-banner">

                        @if ($bannerLink !== '')

                            <a

                                href="{{ $bannerLink }}"

                                aria-label="{{ $bannerTitle !== '' ? $bannerTitle : 'Lihat banner ' . $category->name }}"

                            >

                        @endif


                        <img

                            src="{{ $bannerImage }}"

                            alt="{{ $bannerTitle !== '' ? $bannerTitle : $category->name . ' - IBEX Rainwear' }}"

                            loading="{{ $loop->first ? 'eager' : 'lazy' }}"

                            decoding="async"

                        >


                        @if ($bannerLink !== '')

                            </a>

                        @endif

                    </div>

                @endif

            @endforeach

        </section>

    @endif


    {{-- HEADER KATEGORI --}}

    <section class="ibex-new-header">

        <div class="ibex-new-header-inner">

            <span class="ibex-new-eyebrow">IBEX RAINWEAR</span>


            <h1>{{ $category->name }}</h1>


            <p>

                {{ $category->description ?: 'Temukan produk ' . $category->name . ' dari IBEX Rainwear.' }}

            </p>

        </div>

    </section>


    {{-- DAFTAR PRODUK --}}

    <section class="ibex-new-products">

        <div class="ibex-new-products-container">


            {{-- TOOLBAR --}}

            <div class="ibex-category-toolbar">

                <p>

                    <strong>

                        {{ method_exists($categoryProducts, 'total') ? $categoryProducts->total() : $categoryProducts->count() }}

                    </strong>

                    produk dalam kategori ini

                </p>


                <form

                    method="GET"

                    action="{{ url('/kategori/' . $category->slug) }}"

                    class="ibex-category-sort"

                >

                    <label class="sr-only" for="category-sort">

                        Urutkan produk

                    </label>


                    <select

                        id="category-sort"

                        name="sort"

                        onchange="this.form.submit()"

                    >

                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>

                            Urutkan: Terbaru

                        </option>


                        <option value="name" @selected(request('sort') === 'name')>

                            Nama A–Z

                        </option>


                        <option value="price_low" @selected(request('sort') === 'price_low')>

                            Harga terendah

                        </option>


                        <option value="price_high" @selected(request('sort') === 'price_high')>

                            Harga tertinggi

                        </option>

                    </select>

                </form>

            </div>


            {{-- EMPTY STATE --}}

            @if ($categoryProducts->isEmpty())

                <div class="ibex-new-empty">

                    <div class="ibex-new-empty-icon">

                        <i class="fa-regular fa-face-frown"></i>

                    </div>


                    <h2>Produk belum tersedia</h2>


                    <p>

                        Produk untuk kategori ini sedang dipersiapkan.

                    </p>

                </div>

            @else


                {{-- PRODUCT GRID --}}

                <div class="ibex-new-grid">

                    @foreach ($categoryProducts as $product)

                        @php

                            $slug = trim((string) ($product->slug ?? ''));

                            $name = trim((string) ($product->name ?? 'Produk IBEX Rainwear'));

                            $brand = trim((string) ($product->brand ?? 'IBEX Rainwear'));
                            // Harga dan stok mengikuti jenis akun, tanpa fallback ke tipe lain.
                            $productId = (int) ($product->id ?? 0);
                            $price = (float) ($product->getFinalPrice($viewer) ?? 0);

                            if ($viewerIsAgent) {
                                // Agen membeli per karung; gunakan stok khusus Agen.
                                $agentStockRecord = $product->agentStocks->first();
                                $stock = (int) ($agentStockRecord?->stock_bags ?? 0);
                                $stockUnitLabel = 'karung';
                            } else {
                                // Member dan Premium membeli per pcs dari stok reguler.
                                $stock = (int) ($product->stock ?? 0);
                                $stockUnitLabel = 'pcs';
                            }

                            $isAvailable = $price > 0 && $stock > 0;


                            $isWishlisted = in_array($productId, $wishlistProductIds, true);


                            $imageUrl = null;

                            $rawImage = trim((string) ($product->image ?? ''));


                            if ($rawImage !== '') {

                                if (Str::startsWith($rawImage, ['http://', 'https://'])) {

                                    $imageUrl = $rawImage;

                                } else {

                                    $normalizedPath = ltrim(

                                        str_replace('\\', '/', $rawImage),

                                        '/'

                                    );


                                    if (Str::startsWith($normalizedPath, 'storage/')) {

                                        $normalizedPath = substr($normalizedPath, 8);

                                    }


                                    if (Str::startsWith($normalizedPath, 'images/')) {

                                        if (is_file(public_path($normalizedPath))) {

                                            $imageUrl = asset($normalizedPath);

                                        }

                                    } elseif (is_file(public_path('storage/' . $normalizedPath))) {

                                        $imageUrl = asset('storage/' . $normalizedPath);

                                    }

                                }

                            }


                            $badge = $product->badge ?? null;

                        @endphp


                        <article

                            class="ibex-product-card"

                            data-product-slug="{{ $slug }}"

                        >

                            <div class="ibex-product-image-wrap">


                                @if ($slug)

                                    <a

                                        href="{{ route('product.detail', $slug) }}"

                                        class="ibex-product-image-link"

                                    >

                                        @if ($imageUrl)

                                            <img

                                                src="{{ $imageUrl }}"

                                                alt="{{ $name }}"

                                                class="ibex-product-image"

                                                loading="{{ $loop->first ? 'eager' : 'lazy' }}"

                                                decoding="async"

                                                onerror="this.style.display='none';"

                                            >

                                        @else

                                            <div

                                                class="ibex-product-image-placeholder"

                                                aria-label="Gambar produk belum tersedia"

                                            ></div>

                                        @endif

                                    </a>

                                @else

                                    <div class="ibex-product-image-link">

                                        @if ($imageUrl)

                                            <img

                                                src="{{ $imageUrl }}"

                                                alt="{{ $name }}"

                                                class="ibex-product-image"

                                                loading="lazy"

                                                decoding="async"

                                            >

                                        @else

                                            <div

                                                class="ibex-product-image-placeholder"

                                                aria-label="Gambar produk belum tersedia"

                                            ></div>

                                        @endif

                                    </div>

                                @endif


                                @if ($badge)

                                    <span class="ibex-product-badge {{ strtolower($badge) === 'bestseller' ? 'bestseller' : 'new' }}">

                                        {{ $badge }}

                                    </span>

                                @elseif ($loop->first)

                                    <span class="ibex-product-badge new">NEW</span>

                                @endif


                                @auth

                                    @if ($slug && $productId && Route::has('wishlist.toggle'))

                                        <form

                                            action="{{ route('wishlist.toggle', $slug) }}"

                                            method="POST"

                                            class="ibex-wishlist-form"

                                        >

                                            @csrf


                                            <button

                                                type="submit"

                                                class="ibex-product-wishlist {{ $isWishlisted ? 'is-wishlisted' : '' }}"

                                                aria-label="Wishlist {{ $name }}"

                                            >

                                                <i class="{{ $isWishlisted ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>

                                            </button>

                                        </form>

                                    @endif

                                @else

                                    <a

                                        href="{{ route('login', ['redirect' => url()->current()]) }}"

                                        class="ibex-product-wishlist"

                                        title="Login untuk wishlist"

                                        aria-label="Login untuk wishlist"

                                    >

                                        <i class="fa-regular fa-heart"></i>

                                    </a>

                                @endauth

                            </div>


                            <div class="ibex-product-content">

                                <div class="ibex-product-brand">

                                    {{ $brand }}

                                </div>


                                @if ($slug)

                                    <a

                                        href="{{ route('product.detail', $slug) }}"

                                        class="ibex-product-name"

                                    >

                                        {{ $name }}

                                    </a>

                                @else

                                    <div class="ibex-product-name">

                                        {{ $name }}

                                    </div>

                                @endif


                                <div class="ibex-product-price">

                                    {{ $isAvailable ? 'Rp ' . number_format($price, 0, ',', '.') : 'Stok Habis' }}

                                </div>


                                <div class="ibex-product-meta">

                                    <span>

                                        <i class="fa-solid fa-box"></i>

                                        {{ $isAvailable ? 'Tersedia' : 'Habis' }}

                                    </span>


                                    <span>

                                        <i class="fa-regular fa-circle-check"></i>

                                        Original Product

                                    </span>

                                </div>


                                <div class="ibex-product-actions">

                                    @if ($slug)

                                        <a

                                            href="{{ route('product.detail', $slug) }}"

                                            class="ibex-detail-button"

                                        >

                                            Lihat Detail

                                        </a>

                                    @else

                                        <span class="ibex-detail-button">

                                            Lihat Detail

                                        </span>

                                    @endif


                                    @if ($slug && Route::has('cart.add'))

                                        <form

                                            action="{{ route('cart.add', $slug) }}"

                                            method="POST"

                                            class="ibex-cart-form"

                                        >

                                            @csrf


                                            <input

                                                type="hidden"

                                                name="quantity"

                                                value="1"

                                            >


                                            <button

                                                type="submit"

                                                class="ibex-cart-button {{ !$isAvailable ? 'disabled' : '' }}"

                                                aria-label="Tambah {{ $name }} ke keranjang"

                                                @disabled(!$isAvailable)

                                            >

                                                <i class="fa-solid fa-cart-shopping"></i>

                                            </button>

                                        </form>

                                    @else

                                        <a

                                            href="{{ url('/cart') }}"

                                            class="ibex-cart-button"

                                            aria-label="Buka keranjang"

                                        >

                                            <i class="fa-solid fa-cart-shopping"></i>

                                        </a>

                                    @endif

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- PAGINATION --}}

                @if (method_exists($categoryProducts, 'links'))

                    <div class="ibex-category-pagination">

                        {{ $categoryProducts->withQueryString()->links() }}

                    </div>

                @endif


            @endif

        </div>

    </section>

</div>

@endsection
