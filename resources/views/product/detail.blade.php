@extends('layouts.app')

@section('content')

@push('styles')

    @vite('resources/css/product-detail.css')

<style>

    .product-price-type {

        display: block;

        margin-bottom: 5px;

        color: #777;

        font-size: 12px;

        font-weight: 700;

    }

    .product-gallery { display:grid; grid-template-columns:76px minmax(0,1fr); gap:14px; align-items:start; min-width:0; }

    .product-thumbnails { display:flex; flex-direction:column; gap:10px; max-height:540px; overflow-y:auto; }

    .product-thumb { width:72px; height:82px; padding:3px; flex:0 0 auto; border:1px solid #dedede; border-radius:3px; background:#fff; cursor:pointer; overflow:hidden; }

    .product-thumb.active { border:2px solid #ed1c24; }

    .product-thumb img { width:100%; height:100%; display:block; object-fit:contain; }

    .product-main-image { min-width:0; height:420px; display:flex; align-items:center; justify-content:center; background:#f7f7f7; overflow:hidden; }

    .product-main-image img { width:100%; height:100%; object-fit:contain; }

    .color-buttons { display:flex; flex-wrap:wrap; gap:10px; }

    .color-button { min-width:76px; min-height:40px; padding:9px 13px; border:1px solid #d5d5d5; border-radius:3px; background:#fff; color:#333; cursor:pointer; transition:all .18s ease; }

    .color-button:hover { border-color:#ed1c24; }

    .color-button.active { border:2px solid #ed1c24; padding:8px 12px; background:#fff8f8; color:#d71920; font-weight:700; }

    .color-check { display:none; margin-right:5px; font-weight:800; }

    .color-button.active .color-check { display:inline; }

    @media(max-width:700px) { .product-gallery { grid-template-columns:58px minmax(0,1fr); gap:8px; } .product-thumb { width:56px; height:66px; } .product-main-image { height:min(90vw,390px); } }

    /* Ulasan produk dan media */
    .product-reviews-section { margin-top: 34px; padding: 26px; background:#fff; border:1px solid #e8e8e8; border-radius:8px; }
    .product-reviews-heading { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:20px; }
    .product-reviews-heading h2 { margin:0; font-size:22px; font-weight:800; color:#222; }
    .product-reviews-summary { color:#666; font-size:14px; }
    .product-review-item { padding:20px 0; border-top:1px solid #eee; }
    .product-review-user { display:flex; align-items:center; gap:10px; margin-bottom:8px; }
    .product-review-avatar { width:38px; height:38px; display:grid; place-items:center; border-radius:50%; background:#f3f3f3; color:#444; font-weight:800; }
    .product-review-user strong { color:#222; }
    .product-review-date { display:block; color:#999; font-size:12px; margin-top:2px; }
    .product-review-stars { color:#f5a623; letter-spacing:2px; margin:5px 0 8px; }
    .product-review-comment { color:#444; line-height:1.65; white-space:pre-line; overflow-wrap:anywhere; }
    .product-review-media { display:flex; flex-wrap:wrap; gap:10px; margin-top:13px; }
    .product-review-photo { width:104px; height:104px; padding:0; border:1px solid #ddd; border-radius:5px; overflow:hidden; background:#f7f7f7; cursor:zoom-in; }
    .product-review-photo img { width:100%; height:100%; object-fit:cover; }
    .product-review-video { width:min(280px,100%); max-height:220px; border-radius:6px; background:#111; }
    .product-review-empty { padding:22px 0; color:#777; text-align:center; }
    .product-review-pagination { margin-top:18px; }
    .review-image-lightbox { position:fixed; inset:0; z-index:99999; display:none; align-items:center; justify-content:center; padding:24px; background:rgba(0,0,0,.88); }
    .review-image-lightbox.is-open { display:flex; }
    .review-image-lightbox img { max-width:min(100%,1100px); max-height:90vh; object-fit:contain; }
    .review-image-lightbox button { position:absolute; top:18px; right:22px; width:42px; height:42px; border:0; border-radius:50%; background:#fff; color:#111; font-size:28px; cursor:pointer; }
    @media(max-width:600px) { .product-reviews-section { padding:18px 14px; } .product-reviews-heading h2 { font-size:19px; } .product-review-photo { width:82px; height:82px; } }

</style>

@endpush

@php

    /*

    |--------------------------------------------------------------------------

    | PRODUCT IMAGE

    |--------------------------------------------------------------------------

    */

    $productImage = trim((string) ($product->image ?? ''));

    if ($productImage === '') {

        $productImageUrl = asset('images/product/jaket1.png');

    } elseif (

        str_starts_with($productImage, 'http://') ||

        str_starts_with($productImage, 'https://')

    ) {

        $productImageUrl = $productImage;

    } elseif (str_starts_with($productImage, 'images/')) {

        $productImageUrl = asset($productImage);

    } else {

        $productImageUrl = asset('storage/' . ltrim($productImage, '/'));

    }

    /*

    |--------------------------------------------------------------------------

    | VARIANT GALLERY

    |--------------------------------------------------------------------------

    */

    $variantGallery = collect($product->variants ?? [])->mapWithKeys(
        function ($variant) use ($productImageUrl) {
            $images = collect($variant->images ?? [])->map(function ($image) {
                $path = trim((string) ($image->image ?? ''));

                if ($path === '') {
                    return null;
                }

                if (
                    str_starts_with($path, 'http://') ||
                    str_starts_with($path, 'https://')
                ) {
                    return $path;
                }

                if (str_starts_with($path, 'images/')) {
                    return asset($path);
                }

                return asset('storage/' . ltrim($path, '/'));
            })->filter()->unique()->values();

            if ($images->isEmpty()) {
                $images = collect([$productImageUrl]);
            }

            return [
                mb_strtolower(trim((string) $variant->name)) => [
                    'variant_id' => (int) $variant->id,
                    'name' => trim((string) $variant->name),
                    'images' => $images->all(),
                ],
            ];
        }
    );

/*

    |--------------------------------------------------------------------------

    | PRODUCT STOCK AND COLORS

    |--------------------------------------------------------------------------

    */

    $stock = max(0, (int) ($product->stock ?? 0));

    $colors = collect($product->variants ?? [])
        ->pluck('name')
        ->map(fn ($color) => trim((string) $color))
        ->filter()
        ->unique(fn ($color) => mb_strtolower($color))
        ->values();

    if ($colors->isEmpty()) {
        $colors = collect(explode(',', (string) ($product->color ?? '')))
            ->map(fn ($color) => trim($color))
            ->filter()
            ->values();
    }

/*

    |--------------------------------------------------------------------------

    | VIEWER AND PURCHASE TYPE

    |--------------------------------------------------------------------------

    */

    $viewer = auth()->user();

    $viewerIsAgent = $viewer && (

        in_array($viewer->role ?? '', ['agent', 'agen'], true)

        || (method_exists($viewer, 'isAgen') && $viewer->isAgen())

        || (method_exists($viewer, 'isAgent') && $viewer->isAgent())

        || (method_exists($viewer, 'isMembershipAgent') && $viewer->isMembershipAgent())

    );

    $viewerIsPremium = $viewer

        && method_exists($viewer, 'isPremium')

        && $viewer->isPremium();

    $purchaseType = request()->query('purchase_type', 'regular');

    if (!in_array($purchaseType, ['regular', 'clearance', 'flash_sale'], true)) {

        $purchaseType = 'regular';

    }

    // Agen dan non-premium hanya menggunakan pembelian reguler.

    if ($viewerIsAgent || !$viewerIsPremium) {

        $purchaseType = 'regular';

    }

    /*

    |--------------------------------------------------------------------------

    | PRICE AND STOCK BY PURCHASE TYPE

    |--------------------------------------------------------------------------

    */

    $regularPrice = (float) ($product->getFinalPrice($viewer) ?? 0);

    $premiumPrice = (float) ($product->premium_price ?? 0);

    $agentPrice = (float) ($product->agent_price ?? 0);

    $clearancePrice = (float) ($product->clearance_price ?? 0);

    $flashSalePrice = (float) ($product->flash_sale_price ?? 0);

    $agentAvailableStock = max(0, (int) ($agentStockBags ?? 0));

    $clearanceStock = max(0, (int) ($product->clearance_stock ?? 0));

    $flashSaleStock = max(0, (int) ($product->flash_sale_stock ?? 0));

    $clearanceAvailable = $viewerIsPremium

        && !$viewerIsAgent

        && $product->isClearanceActive()

        && $clearancePrice > 0

        && $clearanceStock > 0;

    $flashSaleAvailable = $viewerIsPremium

        && !$viewerIsAgent

        && (bool) $product->flash_sale_active

        && $flashSalePrice > 0

        && $flashSaleStock > 0

        && (

            !$product->flash_sale_start

            || now()->greaterThanOrEqualTo($product->flash_sale_start)

        )

        && (

            !$product->flash_sale_end

            || now()->lessThanOrEqualTo($product->flash_sale_end)

        );

    if ($purchaseType === 'clearance') {

        $productPrice = $clearancePrice;

        $availableQuantity = $clearanceAvailable ? $clearanceStock : 0;

    } elseif ($purchaseType === 'flash_sale') {

        $productPrice = $flashSalePrice;

        $availableQuantity = $flashSaleAvailable ? $flashSaleStock : 0;

    } elseif ($viewerIsAgent) {

        $productPrice = $agentPrice;

        $availableQuantity = $agentAvailableStock;

    } elseif ($viewerIsPremium) {

        $productPrice = $premiumPrice;

        $availableQuantity = $stock;

    } else {

        $productPrice = $regularPrice;

        $availableQuantity = $stock;

    }

    // Harga kosong/0 atau stok 0 selalu dianggap habis untuk jenis pembelian aktif.

    $productPrice = max(0, (float) $productPrice);

    $availableQuantity = max(0, (int) $availableQuantity);

    $isPurchaseAvailable = $productPrice > 0 && $availableQuantity > 0;

    if (!$isPurchaseAvailable) {

        $availableQuantity = 0;

    }

    /*

    |--------------------------------------------------------------------------

    | MINIMUM, MAXIMUM, AND INITIAL QUANTITY

    |--------------------------------------------------------------------------

    */

    $minimumQuantity = max(

        1,

        (int) ($minimumQuantity ?? (

            $viewerIsAgent

                ? ($product->agent_min_qty ?? 1)

                : ($viewerIsPremium ? ($product->premium_min_qty ?? 1) : 1)

        ))

    );

    // Gunakan null jika controller tidak mengirim batas pembelian.

    $effectivePurchaseLimit = $purchaseLimit ?? null;

    // Batas maksimal agen kosong atau 0 berarti tidak ada batas khusus.

    if ($viewerIsAgent && (int) ($effectivePurchaseLimit ?? 0) <= 0) {

        $effectivePurchaseLimit = null;

    }

    $maximumQuantity = $effectivePurchaseLimit !== null

        ? min((int) $effectivePurchaseLimit, $availableQuantity)

        : $availableQuantity;

    $initialQuantity = (

        $isPurchaseAvailable

        && $availableQuantity >= $minimumQuantity

        && $maximumQuantity >= $minimumQuantity

    )

        ? max(

            $minimumQuantity,

            min((int) ($initialQuantity ?? $minimumQuantity), $maximumQuantity)

        )

        : 0;

@endphp

{{-- =========================================================

     PRODUCT DETAIL

\========================================================= --}}

<div class="product-detail-page">

    {{-- =====================================================

         BACK BUTTON

    ====================================================== --}}

    <div class="product-back-wrapper">

        <a

            href="{{ route('new') }}"

            class="product-back-button"

        >

            <span class="product-back-arrow">

                ←

            </span>

            <span>

                Kembali ke Produk

            </span>

        </a>

    </div>

    {{-- =====================================================

         PRODUCT DETAIL CONTENT

    ====================================================== --}}

    <div class="product-detail">

        {{-- =================================================

             PRODUCT IMAGE

        ================================================== --}}

        <div class="product-gallery">

            <div class="product-thumbnails" id="productThumbnails">

                <button type="button" class="product-thumb active" data-image="{{ $productImageUrl }}" onclick="changeImage(this.dataset.image, this)">

                    <img src="{{ $productImageUrl }}" alt="{{ $product->name }}" onerror="this.onerror=null;this.src='{{ asset('images/product/jaket1.png') }}';">

                </button>

            </div>

            <div class="product-main-image">

                <img

                    id="mainProductImage"

                    src="{{ $productImageUrl }}"

                    alt="{{ $product->name }}"

                    onerror="this.onerror=null;this.src='{{ asset('images/product/jaket1.png') }}';"

                >

            </div>

        </div>

{{-- =================================================

             PRODUCT INFORMATION

        ================================================== --}}

        <div class="product-info">

            {{-- PRODUCT NAME --}}

            <h1 class="product-title">

                {{ $product->name }}

            </h1>

            {{-- RATING --}}

            <div class="product-rating" aria-label="Rating produk">
                <strong>{{ number_format($averageRating, 1, '.', '') }}</strong>
                <span class="stars" aria-label="Rating {{ number_format($averageRating, 1, '.', '') }} dari 5">
                    @php
                        $filledStars = (int) round($averageRating);
                    @endphp
                    @for ($star = 1; $star <= 5; $star++)
                        <span style="color: {{ $star <= $filledStars ? '#f5a623' : '#cfcfcf' }};">★</span>
                    @endfor
                </span>
                <span>{{ number_format($reviewCount, 0, ',', '.') }} Penilaian</span>
            </div>

            {{-- PRICE --}}

            <div class="product-price">

    @if ($viewerIsAgent)

        <span class="product-price-type">Harga Agen</span>

    @elseif ($purchaseType === 'clearance')

        <span class="product-price-type">Harga Cuci Gudang</span>

    @elseif ($purchaseType === 'flash_sale')

        <span class="product-price-type">Harga Flash Sale</span>

    @elseif ($viewerIsPremium)

        <span class="product-price-type">Harga Premium</span>

    @elseif ($viewer)

        <span class="product-price-type">Harga Anda</span>

    @endif

    @if ($isPurchaseAvailable)

        <h2>Rp{{ number_format($productPrice, 0, ',', '.') }}</h2>

    @else

        <h2 class="stock-empty">Stok Habis</h2>

    @endif

</div>

            {{-- =================================================

                 SHIPPING

            ================================================== --}}

            <div class="product-row">

                <div class="product-label">

                    Pengiriman

                </div>

                <div class="product-value">

                    🚚 Garansi pengiriman aman

                    <br>

                    <small>

                        Estimasi pengiriman 2 - 5 hari

                    </small>

                </div>

            </div>

            {{-- =================================================

                 GUARANTEE

            ================================================== --}}

            <div class="product-row">

                <div class="product-label">

                    Jaminan

                </div>

                <div class="product-value">

                    🛡️ Perlindungan Produk

                </div>

            </div>

            {{-- =================================================

                 COLOR

            ================================================== --}}

            @if (!$viewerIsAgent)
                <div class="product-option">
                    <span class="option-title">WARNA</span>

                    <div class="color-buttons" id="productColorButtons">
                        @forelse($colors as $index => $color)
                            <button
                                type="button"
                                class="color-button {{ $index === 0 ? 'active' : '' }}"
                                data-color="{{ $color }}"
                                aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                                onclick="selectColor(this)"
                            >
                                <span class="color-check">✓</span>
                                <span>{{ $color }}</span>
                            </button>
                        @empty
                            <span class="no-color">Tidak tersedia</span>
                        @endforelse
                    </div>
                </div>
            @endif

{{-- STOCK --}}

            <div class="product-row">

                <div class="product-label">Stok</div>

                <div class="product-value">

                    @if ($isPurchaseAvailable)

                        Tersedia

                    @else

                        <span class="stock-empty">Stok Habis</span>

                    @endif

                </div>

            </div>

            {{-- =================================================

                 QUANTITY

            ================================================== --}}

            @if ($viewerIsAgent)

                <div class="agent-purchase-info">

                    <p>Harga per karung: <strong>Rp{{ number_format($productPrice, 0, ',', '.') }}</strong></p>

                    <p>Isi per karung: <strong>{{ number_format($pcsPerBag ?? 1, 0, ',', '.') }} pcs</strong></p>

                    <p>Minimal pembelian: <strong>{{ number_format($minimumQuantity, 0, ',', '.') }} karung</strong></p>

                    <p>Stok Agen: <strong>{{ $availableQuantity > 0 ? 'Tersedia' : 'Habis' }}</strong></p>

                </div>

            @endif

            <div class="quantity-area">

                <div class="quantity-title">

                    Kuantitas{{ $viewerIsAgent ? ' (karung)' : '' }}

                </div>

                <div class="quantity-box">

                    <button

                        type="button"

                        onclick="decreaseQuantity()"

                        aria-label="Kurangi jumlah"

                        {{ $initialQuantity <= 0 || $initialQuantity <= $minimumQuantity ? 'disabled' : '' }}

                    >

                        −

                    </button>

                    <input

    type="number"

    id="quantity"

    value="{{ $initialQuantity }}"

    min="{{ $minimumQuantity }}"

    max="{{ $maximumQuantity }}"

    step="1"

    inputmode="numeric"

    oninput="handleQuantityInput(this)"

    onchange="normalizeQuantityInput(this)"

>

                    <button

                        type="button"

                        onclick="increaseQuantity()"

                        aria-label="Tambah jumlah"

                        {{ $initialQuantity <= 0 || $initialQuantity >= $maximumQuantity ? 'disabled' : '' }}

                    >

                        +

                    </button>

                </div>

            </div>

            {{-- =================================================

                 ACTION BUTTONS

            ================================================== --}}

            <div class="product-actions">

                {{-- =================================================

                     ADD TO CART

                ================================================== --}}

                @auth

                    <form

                        action="{{ route(

                            'cart.add',

                            $product->slug

                        ) }}"

                        method="POST"

                        id="cartForm"

                    >

                        @csrf

                        <input

                            type="hidden"

                            name="quantity"

                            id="cartQuantity"

                            value="{{ $initialQuantity }}"

                        >

                        <input

                            type="hidden"

                            name="purchase_type"

                            value="{{ $purchaseType }}"

                        >

                        <input
                            type="hidden"
                            name="color"
                            id="cartColor"
                            value="{{ $viewerIsAgent ? '' : ($colors->first() ?? '') }}"
                        >

                        <button

                            type="submit"

                            class="btn-cart"

                            {{ $initialQuantity <= 0 ? 'disabled' : '' }}

                        >

                            🛒 Masukkan Keranjang

                        </button>

                    </form>

                @else

                    <a

                        href="{{ route('login') }}"

                        class="btn-cart btn-login-cart"

                    >

                        🛒 Masuk untuk Keranjang

                    </a>

                @endauth

                {{-- =================================================

                     BUY NOW

                ================================================== --}}

                @if($initialQuantity > 0)

                    <button

                        type="button"

                        class="btn-buy"

                        onclick="buyNow()"

                    >

                        Beli Sekarang

                    </button>

                @else

                    <button

                        type="button"

                        class="btn-buy"

                        disabled

                    >

                        Stok Habis

                    </button>

                @endif

            </div>

            {{-- =================================================

                 PRODUCT GUARANTEE

            ================================================== --}}

            <div class="product-guarantee">

                <span>

                    ✓ Produk Original

                </span>

                <span>

                    ✓ Pengiriman Aman

                </span>

                <span>

                    ✓ Customer Support

                </span>

            </div>

        </div>

    </div>

    {{-- =====================================================

         DESCRIPTION

    ====================================================== --}}

    <div class="product-description">

        <h2>

            DESKRIPSI PRODUK

        </h2>

        <p>

            {{ $product->description ?: 'Belum ada deskripsi produk.' }}

        </p>

    </div>

    {{-- =====================================================
         CUSTOMER REVIEWS
    ====================================================== --}}
    <section class="product-reviews-section" id="productReviews" aria-labelledby="productReviewsTitle">
        <div class="product-reviews-heading">
            <h2 id="productReviewsTitle">Ulasan Pembeli</h2>
            <div class="product-reviews-summary">
                <strong>{{ number_format((float) ($averageRating ?? 0), 1, ',', '.') }}/5</strong>
                <span style="color:#f5a623;">★★★★★</span>
                · {{ number_format((int) ($reviewCount ?? 0), 0, ',', '.') }} penilaian
            </div>
        </div>

        @forelse(($reviews ?? collect()) as $review)
            <article class="product-review-item">
                <div class="product-review-user">
                    <div class="product-review-avatar" aria-hidden="true">
                        {{ strtoupper(substr((string) ($review->user?->name ?? 'P'), 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ $review->user?->name ?? 'Pembeli' }}</strong>
                        <span class="product-review-date">{{ $review->created_at?->translatedFormat('d F Y') }}</span>
                    </div>
                </div>

                <div class="product-review-stars" aria-label="Rating {{ (int) $review->rating }} dari 5">
                    {{ str_repeat('★', max(0, min(5, (int) $review->rating))) }}{{ str_repeat('☆', 5 - max(0, min(5, (int) $review->rating))) }}
                </div>

                @if($review->comment)
                    <p class="product-review-comment">{{ $review->comment }}</p>
                @endif

                @if($review->media && $review->media->isNotEmpty())
                    <div class="product-review-media">
                        @foreach($review->media as $media)
                            @if($media->type === 'photo')
                                <button type="button" class="product-review-photo" data-review-image="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->path) }}" aria-label="Perbesar foto ulasan">
                                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->path) }}" alt="Foto ulasan pembeli" loading="lazy">
                                </button>
                            @elseif($media->type === 'video')
                                <video class="product-review-video" controls preload="metadata" playsinline>
                                    <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($media->path) }}" type="{{ $media->mime_type ?: 'video/mp4' }}">
                                    Browser kamu tidak mendukung pemutar video.
                                </video>
                            @endif
                        @endforeach
                    </div>
                @endif
            </article>
        @empty
            <div class="product-review-empty">Belum ada ulasan untuk produk ini.</div>
        @endforelse

        @if(isset($reviews) && method_exists($reviews, 'links') && $reviews->hasPages())
            <div class="product-review-pagination">{{ $reviews->links() }}</div>
        @endif
    </section>

    <div class="review-image-lightbox" id="reviewImageLightbox" aria-hidden="true">
        <button type="button" id="closeReviewImage" aria-label="Tutup foto">&times;</button>
        <img src="" alt="Foto ulasan diperbesar" id="reviewLightboxImage">
    </div>

</div>

{{-- =========================================================

     JAVASCRIPT

\========================================================= --}}

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lightbox = document.getElementById('reviewImageLightbox');
        const lightboxImage = document.getElementById('reviewLightboxImage');
        const closeButton = document.getElementById('closeReviewImage');

        if (!lightbox || !lightboxImage || !closeButton) return;

        document.querySelectorAll('[data-review-image]').forEach(function (button) {
            button.addEventListener('click', function () {
                lightboxImage.src = this.dataset.reviewImage;
                lightbox.classList.add('is-open');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            });
        });

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            lightboxImage.src = '';
            document.body.style.overflow = '';
        }

        closeButton.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && lightbox.classList.contains('is-open')) closeLightbox();
        });
    });
</script>

<script>

    /*

    |--------------------------------------------------------------------------

    | CHANGE IMAGE

    |--------------------------------------------------------------------------

    */

    const variantGallery = @json($variantGallery);

    const fallbackProductImage = @json($productImageUrl);

    function changeImage(image, element) {

        const mainImage = document.getElementById('mainProductImage');

        if (mainImage && image) {

            mainImage.src = image;

        }

        document.querySelectorAll('.product-thumb').forEach(function (item) {

            item.classList.remove('active');

        });

        if (element) {

            element.classList.add('active');

        }

    }

    function renderAllProductGallery() {
        const thumbnails = document.getElementById('productThumbnails');

        if (!thumbnails) return;

        // Semua foto dari seluruh varian tetap ditampilkan sebagai thumbnail.
        const allVariantImages = Object.values(variantGallery || {})
            .flatMap(function (variant) {
                return variant && Array.isArray(variant.images)
                    ? variant.images
                    : [];
            });

        const images = [...new Set([
            fallbackProductImage,
            ...allVariantImages
        ].filter(Boolean))];

        thumbnails.innerHTML = '';

        images.forEach(function (image, index) {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'product-thumb' + (index === 0 ? ' active' : '');
            button.dataset.image = image;
            button.setAttribute('aria-label', 'Lihat foto produk ' + (index + 1));

            button.addEventListener('click', function () {
                changeImage(image, button);
            });

            const img = document.createElement('img');
            img.src = image;
            img.alt = 'Foto produk ' + (index + 1);
            img.loading = 'lazy';

            img.onerror = function () {
                this.onerror = null;
                button.remove();
            };

            button.appendChild(img);
            thumbnails.appendChild(button);
        });

        changeImage(
            fallbackProductImage,
            thumbnails.querySelector('.product-thumb')
        );
    }

    // Klik warna mengubah foto utama ke foto warna tersebut.
    // Semua thumbnail tetap terlihat dan tidak difilter.
    function showSelectedColorImage(color) {
        const normalizedColor = String(color || '').trim().toLocaleLowerCase();
        const variantData = variantGallery[normalizedColor] || null;

        if (!variantData || !Array.isArray(variantData.images) || !variantData.images.length) {
            return;
        }

        const selectedImage = variantData.images[0];
        const matchingThumb = Array.from(
            document.querySelectorAll('#productThumbnails .product-thumb')
        ).find(function (thumb) {
            return thumb.dataset.image === selectedImage;
        });

        changeImage(selectedImage, matchingThumb || null);
    }

    function selectColor(button) {

        document.querySelectorAll('.color-button').forEach(function (item) {

            item.classList.remove('active');

            item.setAttribute('aria-pressed', 'false');

        });

        button.classList.add('active');

        button.setAttribute('aria-pressed', 'true');

        const selectedColor = button.dataset.color || button.textContent.trim();
        const cartColor = document.getElementById('cartColor');

        if (cartColor) {
            cartColor.value = selectedColor;
        }

        showSelectedColorImage(selectedColor);

    }

    document.addEventListener('DOMContentLoaded', function () {
        const initiallySelected = document.querySelector('.color-button.active');
        const cartColor = document.getElementById('cartColor');

        if (initiallySelected && cartColor) {
            cartColor.value = initiallySelected.dataset.color
                || initiallySelected.textContent.trim();
        }

        renderAllProductGallery();
    });

/*

    |--------------------------------------------------------------------------

    | INCREASE QUANTITY

    |--------------------------------------------------------------------------

    */

    function syncQuantityButtons() {

        const quantityInput = document.getElementById('quantity');

        const cartQuantity = document.getElementById('cartQuantity');

        if (!quantityInput) return;

        const minQuantity = parseInt(quantityInput.min, 10) || 1;

        const maxQuantity = parseInt(quantityInput.max, 10) || 0;

        const currentQuantity = parseInt(quantityInput.value, 10) || 0;

        if (cartQuantity) cartQuantity.value = currentQuantity;

        const buttons = document.querySelectorAll('.quantity-box button');

        if (buttons.length >= 2) {

            buttons[0].disabled = currentQuantity <= minQuantity || currentQuantity <= 0;

            buttons[1].disabled = currentQuantity <= 0 || currentQuantity >= maxQuantity;

        }

    }

    function handleQuantityInput(input) {

        const cartQuantity = document.getElementById('cartQuantity');

        // Izinkan kolom kosong sementara ketika pengguna sedang mengetik.

        if (input.value.trim() === '') {

            if (cartQuantity) cartQuantity.value = '';

            syncQuantityButtons();

            return;

        }

        let value = parseInt(input.value, 10);

        const maxQuantity = parseInt(input.max, 10) || 0;

        if (!Number.isFinite(value)) {

            syncQuantityButtons();

            return;

        }

        // Batasi hanya jika nilai maksimal valid dan lebih dari nol.

        if (maxQuantity > 0 && value > maxQuantity) {

            value = maxQuantity;

            input.value = value;

        }

        if (cartQuantity) {

            cartQuantity.value = value;

        }

        syncQuantityButtons();

    }

    function normalizeQuantityInput(input) {

        const minQuantity = parseInt(input.min, 10) || 1;

        const maxQuantity = parseInt(input.max, 10) || 0;

        let value = parseInt(input.value, 10);

        if (!Number.isFinite(value) || value < minQuantity) {

            value = minQuantity;

        }

        if (maxQuantity > 0 && value > maxQuantity) {

            value = maxQuantity;

        }

        input.value = value;

        syncQuantityButtons();

    }

    function increaseQuantity() {

        const quantityInput = document.getElementById('quantity');

        if (!quantityInput) return;

        const maxQuantity = parseInt(quantityInput.max, 10) || 0;

        const currentQuantity = parseInt(quantityInput.value, 10) || 0;

        if (currentQuantity > 0 && currentQuantity < maxQuantity) {

            quantityInput.value = currentQuantity + 1;

        }

        syncQuantityButtons();

    }

    /*

    |--------------------------------------------------------------------------

    | DECREASE QUANTITY

    |--------------------------------------------------------------------------

    */

    function decreaseQuantity() {

        const quantityInput = document.getElementById('quantity');

        if (!quantityInput) return;

        const minQuantity = parseInt(quantityInput.min, 10) || 1;

        const currentQuantity = parseInt(quantityInput.value, 10) || minQuantity;

        if (currentQuantity > minQuantity) {

            quantityInput.value = currentQuantity - 1;

        }

        syncQuantityButtons();

    }

    /*

    |--------------------------------------------------------------------------

    | BUY NOW

    |--------------------------------------------------------------------------

    |

    | PENTING:

    | Jangan gunakan route('checkout').

    |

    | Project kamu memiliki:

    |

    | GET /checkout

    |

    | Jadi langsung gunakan URL /checkout.

    |

    */

    function buyNow()

    {

        const quantityInput =

            document.getElementById(

                'quantity'

            );

        if (!quantityInput) {

            return;

        }

        const quantity =

            parseInt(

                quantityInput.value

            ) || 0;

        const minimumQuantity = parseInt(quantityInput.getAttribute('min'), 10) || 1;

        const maximumQuantity = parseInt(quantityInput.getAttribute('max'), 10) || 0;

        if (quantity < minimumQuantity || quantity > maximumQuantity) {

            alert('Jumlah pembelian tidak memenuhi batas minimal atau stok tersedia.');

            return;

        }

        const checkoutUrl =

            @json(url('/checkout'));

        const productSlug =

            @json($product->slug);

        const params =

            new URLSearchParams({

                product: productSlug,

                quantity: quantity,

                purchase_type: @json($purchaseType),
                color: document.getElementById('cartColor')?.value || ''
            });

        window.location.href =

            checkoutUrl +

            '?' +

            params.toString();

    }

    /*

    |--------------------------------------------------------------------------

    | SYNC CART QUANTITY

    |--------------------------------------------------------------------------

    */

    document.addEventListener(

        'DOMContentLoaded',

        function () {

            const quantityInput =

                document.getElementById(

                    'quantity'

                );

            const cartQuantity =

                document.getElementById(

                    'cartQuantity'

                );

            if (

                quantityInput &&

                cartQuantity

            ) {

                cartQuantity.value = quantityInput.value;

                syncQuantityButtons();

                const cartForm = document.getElementById('cartForm');

                if (cartForm) {

                    cartForm.addEventListener('submit', function (event) {

                        const quantity = parseInt(quantityInput.value, 10) || 0;

                        const minimum = parseInt(quantityInput.min, 10) || 1;

                        const maximum = parseInt(quantityInput.max, 10) || 0;

                        if (

                            quantity < minimum ||

                            (maximum > 0 && quantity > maximum)

                        ) {

                            event.preventDefault();

                            alert('Minimal pembelian adalah ' + minimum +

                                ' karung/satuan. Periksa kembali jumlah pembelian.');

                            normalizeQuantityInput(quantityInput);

                            return;

                        }

                        cartQuantity.value = quantity;

                    });

                }

            }

        }

    );

</script>

@endsection
