{{-- ==========================================================



     IBEX RAINWEAR — RECOMMENDED FOR YOU



     Harga Mitra di frontend menggunakan harga khusus Mitra yang diatur Admin.



     Ketentuan harga khusus Mitra diterapkan pada transaksi/checkout.



=========================================================== --}}



@php



    // Default aman jika partial dipanggil tanpa data section dari controller.



    $homepageSection = $homepageSection ?? null;



    $recommendedProducts = $recommendedProducts ?? collect();



    // Ambil wishlist langsung dari model agar tidak bergantung pada relasi User.



    $wishlistProductIds = auth()->check()



        ? \App\Models\Wishlist::query()



            ->where('user_id', auth()->id())



            ->pluck('product_id')



            ->map(fn ($id) => (int) $id)



            ->all()



        : [];



@endphp



<section class="recommended-section">



    <h2 class="recommended-title">



        {{ $homepageSection->title ?? 'RECOMMENDED FOR YOU' }}



    </h2>



    @if (!empty($homepageSection?->subtitle))



        <p class="recommended-subtitle">



            {{ $homepageSection->subtitle }}



        </p>



    @endif



    <div class="recommended-slider-wrapper">



        {{-- PANAH KIRI --}}



        <button



            class="recommended-arrow recommended-arrow-left"



            type="button"



            aria-label="Produk sebelumnya"



        >



            <i class="fa-solid fa-chevron-left"></i>



        </button>



        {{-- SLIDER PRODUK --}}



        <div class="recommended-product-slider">



            @forelse (($recommendedProducts ?? collect()) as $product)



                @php



                    $viewer = auth()->user();



                    $isWishlisted = in_array(



                        (int) $product->id,



                        $wishlistProductIds,



                        true



                    );



                    $viewerIsAgent = $viewer && (



                        in_array(



                            strtolower((string) ($viewer->role ?? '')),



                            ['agent', 'agen'],



                            true



                        )



                        || (method_exists($viewer, 'isAgen') && $viewer->isAgen())



                        || (method_exists($viewer, 'isAgent') && $viewer->isAgent())



                        || (



                            method_exists($viewer, 'isMembershipAgent')



                            && $viewer->isMembershipAgent()



                        )



                    );



                    $viewerIsPremium = $viewer

                        && method_exists($viewer, 'isPremium')

                        && $viewer->isPremium();



                    /*

                     * Harga dan stok mengikuti role tanpa fallback:

                     * Akun Agen memakai agent_price per pcs x pcs_per_bag dan

                     * stock_bags. Premium memakai premium_price dan stok

                     * reguler. Member memakai harga final dan stok reguler.

                     */

                    $agentStock = $viewerIsAgent

                        ? $product->agentStocks->first()

                        : null;



                    $agentPcsPerBag = max(1, (int) ($agentStock?->pcs_per_bag ?? 1));

                    $agentStockBags = max(0, (int) ($agentStock?->stock_bags ?? 0));

                    $regularStock = max(0, (int) ($product->stock ?? 0));



                    if ($viewerIsAgent) {

                        $agentPricePerPiece = (float) ($product->agent_price ?? 0);

                        $displayPrice = $agentPricePerPiece > 0

                            ? $agentPricePerPiece * $agentPcsPerBag

                            : 0;

                        $availableStock = $agentStockBags;

                    } elseif ($viewerIsPremium) {

                        $displayPrice = (float) ($product->premium_price ?? 0);

                        $availableStock = $regularStock;

                    } else {

                        $displayPrice = method_exists($product, 'getFinalPrice')

                            ? (float) $product->getFinalPrice($viewer)

                            : (float) (($product->discount_price ?? 0) > 0

                                ? $product->discount_price

                                : ($product->price ?? 0));

                        $availableStock = $regularStock;

                    }



                    $isAvailable = $displayPrice > 0 && $availableStock > 0;
                    $stockUnitLabel = $viewerIsAgent ? 'karung' : 'pcs';



                    $productImage = $product->image



                        ? asset('storage/' . $product->image)



                        : null;



                @endphp



                <article class="recommended-product-card">



                    {{-- FOTO PRODUK --}}



                    <div class="recommended-product-image">



                        <a



                            href="{{ route('product.detail', $product->slug) }}"



                            class="recommended-image-link"



                            aria-label="Lihat {{ $product->name }}"



                        >



                            @if ($productImage)



                                <img



                                    src="{{ $productImage }}"



                                    alt="{{ $product->name }}"



                                    loading="lazy"



                                >



                            @else



                                <div class="recommended-no-image">



                                    <i class="fa-solid fa-image"></i>



                                </div>



                            @endif



                        </a>



                        {{-- BADGE FEATURED --}}



                        @if ($product->featured)



                            <span class="recommended-badge">



                                FEATURED



                            </span>



                        @endif



                        {{-- WISHLIST --}}



                        @auth



                            <form



                                action="{{ route('wishlist.toggle', $product->slug) }}"



                                method="POST"



                                class="recommended-wishlist-form"



                            >



                                @csrf



                                <button



                                    type="submit"



                                    class="recommended-wishlist-button {{ $isWishlisted ? 'is-active' : '' }}"



                                    aria-label="{{ $isWishlisted ? 'Hapus dari wishlist' : 'Tambah ke wishlist' }}"



                                    title="Wishlist"



                                >



                                    <i class="{{ $isWishlisted ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>



                                </button>



                            </form>



                        @else



                            <a



                                href="{{ route('login') }}"



                                class="recommended-wishlist-button"



                                aria-label="Login untuk wishlist"



                                title="Login untuk wishlist"



                            >



                                <i class="fa-regular fa-heart"></i>



                            </a>



                        @endauth



                    </div>



                    {{-- INFORMASI PRODUK --}}



                    <div class="recommended-product-info">



                        <h6 class="recommended-brand">



                            IBEX RAINWEAR



                        </h6>



                        <a



                            href="{{ route('product.detail', $product->slug) }}"



                            class="recommended-product-name"



                        >



                            {{ $product->name }}



                        </a>



                        {{-- HARGA PRODUK --}}



                        <div class="recommended-price">



                            @if ($viewerIsAgent)



                                <small class="recommended-price-label">



                                    Harga Mitra / karung



                                </small>



                            @elseif ($viewerIsPremium)



                                <small class="recommended-price-label">



                                    Harga Premium



                                </small>



                            @elseif ($viewer)



                                <small class="recommended-price-label">



                                    Harga Anda



                                </small>



                            @endif

                            @if ($isAvailable)

                                <span class="recommended-price-value">

                                    Rp {{ number_format($displayPrice, 0, ',', '.') }}

                                </span>

                            @else

                                <span class="recommended-price-value text-danger">Stok Habis</span>

                            @endif



                        </div>



                        {{-- INFORMASI HARGA KHUSUS PREMIUM --}}



                        @if (!$viewerIsAgent && !$viewerIsPremium)



                            @php



                                $premiumPrice = (float) ($product->premium_price ?? 0);



$premiumPriceFormatted = number_format(



                                    $premiumPrice,



                                    0,



                                    ',',



                                    '.'



                                );



                                $premiumPriceMasked = preg_replace(



                                    '/(?<=\d)\d/',



                                    'x',



                                    $premiumPriceFormatted



                                );



                            @endphp

                            @if ($premiumPrice > 0)

                                <div class="recommended-member-info">

                                    <span class="recommended-member-label">

                                        👑 Lebih murah untuk Member Premium

                                    </span>

                                    <span class="recommended-member-price">

                                        Harga Premium mulai Rp {{ $premiumPriceMasked }}

                                    </span>

                                </div>

                            @endif



                        @endif



                        {{-- INFORMASI STOK --}}

                        <div class="recommended-product-meta">
                            <span>
                                <i class="fa-solid fa-box"></i>
                                {{ $availableStock > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                            <span>
                                <i class="fa-regular fa-circle-check"></i>
                                Original
                            </span>
                        </div>

                        {{-- TOMBOL DETAIL DAN KERANJANG --}}



                        <div class="recommended-product-actions">



                            <a



                                href="{{ route('product.detail', $product->slug) }}"



                                class="recommended-detail-button"



                            >



                                Lihat Detail



                            </a>



                            @auth



                                @if ($isAvailable)



                                    <form



                                        action="{{ route('cart.add', $product->slug) }}"



                                        method="POST"



                                        class="recommended-cart-form"



                                    >



                                        @csrf



                                        <input



                                            type="hidden"



                                            name="quantity"



                                            value="1"



                                        >



                                        <button



                                            type="submit"



                                            class="recommended-cart-button"



                                            title="Tambah ke keranjang"



                                            aria-label="Tambah {{ $product->name }} ke keranjang"



                                        >



                                            <i class="fa-solid fa-cart-shopping"></i>



                                        </button>



                                    </form>



                                @else



                                    <button



                                        type="button"



                                        class="recommended-cart-button is-disabled"



                                        disabled



                                        title="Stok habis"



                                        aria-label="Stok habis"



                                    >



                                        <i class="fa-solid fa-cart-shopping"></i>



                                    </button>



                                @endif



                            @else



                                <a



                                    href="{{ route('login', ['redirect' => url()->current()]) }}"



                                    class="recommended-cart-button"



                                    title="Login untuk membeli"



                                    aria-label="Login untuk membeli"



                                >



                                    <i class="fa-solid fa-cart-shopping"></i>



                                </a>



                            @endauth



                        </div>



                    </div>



                </article>



            @empty



                <div class="recommended-empty">



                    <p>Belum ada produk rekomendasi.</p>



                </div>



            @endforelse



        </div>



        {{-- PANAH KANAN --}}



        <button



            class="recommended-arrow recommended-arrow-right"



            type="button"



            aria-label="Produk berikutnya"



        >



            <i class="fa-solid fa-chevron-right"></i>



        </button>



    </div>



</section>



<style>



/* RECOMMENDED — DASAR */



.recommended-section {



    width: 100%;



    margin: 80px 0;



    padding: 70px 0;



    overflow: hidden;



    background: #fff;



    color: #111;



    box-sizing: border-box;



}



.recommended-section *,



.recommended-section *::before,



.recommended-section *::after {



    box-sizing: border-box;



}



/* JUDUL — DISELARASKAN DENGAN NEW ARRIVALS */



.recommended-title {



    margin: 0 0 38px !important;



    padding: 0 20px;



    text-align: center !important;



    font-family: 'Montserrat', Arial, Helvetica, sans-serif !important;



    font-size: 32px !important;



    font-weight: 700 !important;



    letter-spacing: 0.4px !important;



    line-height: 1.25 !important;



    color: #111 !important;



    text-transform: uppercase !important;



}



.recommended-subtitle {



    margin: -20px 0 38px;



    padding: 0 20px;



    color: #777;



    font-size: 14px;



    line-height: 1.6;



    text-align: center;



}



/* SLIDER */



.recommended-slider-wrapper {



    position: relative;



    width: 100%;



    max-width: 1500px;



    margin: 0 auto;



    padding: 0 55px;



}



.recommended-product-slider {



    display: flex;



    align-items: stretch;



    gap: 24px;



    width: 100%;



    overflow-x: auto;



    overflow-y: hidden;



    padding: 0;



    scroll-behavior: smooth;



    scroll-snap-type: x mandatory;



    scrollbar-width: none;



    -ms-overflow-style: none;



}



.recommended-product-slider::-webkit-scrollbar {



    display: none;



}



/* KARTU PRODUK */



.recommended-product-card {



    position: relative;



    display: flex;



    flex: 0 0 calc((100% - 72px) / 4);



    flex-direction: column;



    width: calc((100% - 72px) / 4);



    min-width: 0;



    max-width: none;



    margin: 0;



    padding: 0;



    background: #fff;



    scroll-snap-align: start;



    text-align: left;



}



/* GAMBAR PRODUK */



.recommended-product-image {



    position: relative;



    width: 100%;



    height: 390px;



    flex: 0 0 auto;



    overflow: hidden;



    background: #f7f7f7;



}



.recommended-image-link {



    display: block;



    width: 100%;



    height: 100%;



    text-decoration: none;



}



.recommended-product-image img {



    display: block;



    width: 100%;



    height: 100%;



    object-fit: contain;



    object-position: center;



    background: #f7f7f7;



    transition: transform .35s ease;



}



.recommended-product-card:hover .recommended-product-image img {



    transform: scale(1.025);



}



.recommended-no-image {



    display: flex;



    align-items: center;



    justify-content: center;



    width: 100%;



    height: 100%;



    color: #aaa;



    font-size: 32px;



}



/* BADGE FEATURED */



.recommended-badge {



    position: absolute;



    top: 12px;



    left: 12px;



    z-index: 5;



    display: inline-flex;



    align-items: center;



    justify-content: center;



    min-width: 48px;



    height: 25px;



    padding: 0 9px;



    background: #111;



    color: #fff;



    font-size: 9px;



    font-weight: 700;



    letter-spacing: .8px;



    line-height: 1;



    text-transform: uppercase;



}



/* WISHLIST */



.recommended-wishlist-form {



    position: absolute;



    top: 12px;



    right: 12px;



    z-index: 6;



    margin: 0;



}



.recommended-wishlist-button {



    display: flex;



    align-items: center;



    justify-content: center;



    width: 36px;



    height: 36px;



    padding: 0;



    border: 1px solid #ddd;



    border-radius: 50%;



    background: rgba(255, 255, 255, .96);



    color: #222;



    font-size: 15px;



    text-decoration: none;



    cursor: pointer;



    transition: .2s ease;



}



.recommended-wishlist-button:hover {



    border-color: #d8232a;



    background: #fff;



    color: #d8232a;



}



.recommended-wishlist-button.is-active,



.recommended-wishlist-button.is-active i {



    color: #d8232a;



}



.recommended-wishlist-button.is-active {



    border-color: #d8232a;



    background: #fff;



}



/* INFORMASI PRODUK */



.recommended-product-info {



    display: flex;



    flex: 0 0 auto;



    flex-direction: column;



    align-items: flex-start;



    width: 100%;



    min-height: 0;



    padding: 15px 0 0;



}



.recommended-brand {



    margin: 0 0 7px;



    color: #999;



    font-size: 9px;



    font-weight: 500;



    letter-spacing: 1.2px;



    text-transform: uppercase;



}



.recommended-product-name {



    display: -webkit-box;



    width: 100%;



    min-height: 36px;



    margin: 0 0 12px;



    overflow: hidden;



    color: #111;



    font-size: 12px;



    font-weight: 500;



    line-height: 1.5;



    text-decoration: none;



    -webkit-box-orient: vertical;



    -webkit-line-clamp: 2;



}



.recommended-product-name:hover {



    color: #b00000;



}



/* HARGA */



.recommended-price {



    display: flex;



    flex-direction: column;



    align-items: flex-start;



    gap: 3px;



    width: 100%;



    margin-top: 8px;



    color: #111;



}



.recommended-price-label {



    display: block;



    color: #777;



    font-size: 9px;



    font-weight: 600;



}



.recommended-price-value {



    display: block;



    color: #111;



    font-size: 13px;



    font-weight: 700;



    line-height: 1.5;



}



/* INFORMASI MEMBER PREMIUM */



.recommended-member-info {



    display: flex;



    flex-direction: column;



    gap: 4px;



    width: 100%;



    margin-top: 10px;



    padding: 9px 10px;



    border: 1px solid #e8e8e8;



    background: #fafafa;



    font-size: 9px;



    line-height: 1.5;



}



.recommended-member-label {



    color: #555;



}



.recommended-member-price {



    color: #b00000;



    font-weight: 600;



}



/* TOMBOL DETAIL DAN KERANJANG */



.recommended-product-actions {



    display: flex;



    align-items: stretch;



    gap: 8px;



    width: 100%;



    margin-top: 14px;



}



.recommended-detail-button {



    display: inline-flex;



    flex: 1 1 auto;



    align-items: center;



    justify-content: center;



    min-height: 38px;



    padding: 8px 12px;



    border: 1px solid #222;



    background: #fff;



    color: #222;



    font-size: 11px;



    font-weight: 600;



    text-align: center;



    text-decoration: none;



    transition: **background** .2s ease, color .2s ease, border-color .2s ease;



}



.recommended-detail-button:hover {



    border-color: #d8232a;



    background: #d8232a;



    color: #fff;



}



.recommended-cart-form {



    display: flex;



    flex: 0 0 auto;



    margin: 0;



}



.recommended-cart-button {



    display: inline-flex;



    align-items: center;



    justify-content: center;



    width: 40px;



    min-width: 40px;



    min-height: 38px;



    padding: 0;



    border: 1px solid #d8232a;



    background: #d8232a;



    color: #fff;



    font-size: 14px;



    text-decoration: none;



    cursor: pointer;



    transition: **background** .2s ease, color .2s ease;



}



.recommended-cart-button:hover {



    background: #b91c22;



    color: #fff;



}



.recommended-cart-button.is-disabled,



.recommended-cart-button:disabled {



    border-color: #ccc;



    background: #e5e5e5;



    color: #888;



    cursor: not-allowed;



}



/* PANAH SLIDER */



.recommended-arrow {



    position: absolute;



    top: 195px;



    z-index: 10;



    display: flex;



    align-items: center;



    justify-content: center;



    width: 44px;



    height: 44px;



    padding: 0;



    border: 1px solid #d5d5d5;



    border-radius: 50%;



    background: #fff;



    color: #111;



    font-size: 20px;



    line-height: 1;



    cursor: pointer;



    transform: translateY(-50%);



    transition: .2s ease;



}



.recommended-arrow:hover {



    border-color: #111;



    background: #111;



    color: #fff;



}



.recommended-arrow-left {



    left: 7px;



}



.recommended-arrow-right {



    right: 7px;



}



/* KOSONG */



.recommended-empty {



    width: 100%;



    padding: 50px 20px;



    color: #888;



    text-align: center;



}



/* TABLET BESAR */



@media (max-width: 1200px) {



    .recommended-slider-wrapper {



        padding: 0 48px;



    }



    .recommended-product-slider {



        gap: 20px;



    }



    .recommended-product-card {



        flex-basis: calc((100% - 60px) / 4);



        width: calc((100% - 60px) / 4);



    }



    .recommended-product-image {



        height: 330px;



    }



    .recommended-arrow {



        top: 165px;



    }



}



/* TABLET */



@media (max-width: 992px) {



    .recommended-section {



        margin: 60px 0;



        padding: 65px 0 60px;



    }



    .recommended-title {



        margin-bottom: 35px;



        font-size: 30px !important;



    }



    .recommended-slider-wrapper {



        padding: 0 45px;



    }



    .recommended-product-slider {



        gap: 18px;



    }



    .recommended-product-card {



        flex-basis: calc((100% - 36px) / 3);



        width: calc((100% - 36px) / 3);



    }



    .recommended-product-image {



        height: 300px;



    }



    .recommended-arrow {



        top: 150px;



        width: 40px;



        height: 40px;



        font-size: 18px;



    }



}



/* MOBILE */



@media (max-width: 700px) {



    .recommended-section {



        margin: 45px 0;



        padding: 55px 0 50px;



    }



    .recommended-title {



        margin-bottom: 28px;



        font-size: 27px !important;



        letter-spacing: 0.4px !important;



    }



    .recommended-slider-wrapper {



        padding: 0 28px;



    }



    .recommended-product-slider {



        gap: 16px;



    }



    .recommended-product-card {



        flex: 0 0 calc((100% - 16px) / 2);



        width: calc((100% - 16px) / 2);



    }



    .recommended-product-image {



        height: 280px;



    }



    .recommended-arrow {



        top: 140px;



        width: 38px;



        height: 38px;



        font-size: 16px;



    }



    .recommended-arrow-left {



        left: 5px;



    }



    .recommended-arrow-right {



        right: 5px;



    }



    .recommended-wishlist-button {



        width: 32px;



        height: 32px;



        font-size: 14px;



    }



    .recommended-badge {



        top: 7px;



        left: 7px;



        padding: 5px 7px;



        font-size: 8px;



    }



    .recommended-product-name {



        font-size: 11px;



    }



    .recommended-price-value {



        font-size: 12px;



    }



}



/* MOBILE KECIL */



@media (max-width: 480px) {



    .recommended-title {



        font-size: 24px !important;



    }



    .recommended-slider-wrapper {



        padding: 0 28px;



    }



    .recommended-product-slider {



        gap: 14px;



    }



    .recommended-product-card {



        flex: 0 0 100%;



        width: 100%;



    }



    .recommended-product-image {



        height: 360px;



    }



    .recommended-arrow {



        top: 180px;



    }



}




/* HOMEPAGE ONLY — samakan dimensi Recommended dengan New Arrivals */
.recommended-product-card {
    display: flex;
    flex-direction: column;
    border: 1px solid #e7e7e7;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 3px 14px rgba(0, 0, 0, .055);
}

.recommended-product-image {
    height: 390px;
    flex: 0 0 390px;
}

.recommended-product-info {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    min-height: 245px;
    padding: 15px 14px 14px;
}

.recommended-product-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin: 0 0 12px;
    color: #777;
    font-size: 8px;
}

.recommended-product-meta span {
    min-width: 0;
    white-space: nowrap;
}

.recommended-product-meta i {
    margin-right: 3px;
    font-size: 8px;
}

.recommended-product-actions {
    margin-top: auto;
}

@media (max-width: 1200px) {
    .recommended-product-image { height: 330px; flex-basis: 330px; }
}

@media (max-width: 992px) {
    .recommended-product-image { height: 300px; flex-basis: 300px; }
}

@media (max-width: 700px) {
    .recommended-product-image { height: 280px; flex-basis: 280px; }
    .recommended-product-info { min-height: 225px; }
}

@media (max-width: 480px) {
    .recommended-product-image { height: 360px; flex-basis: 360px; }
    .recommended-product-info { min-height: 215px; }
}



/* HOMEPAGE ONLY — Recommended mengikuti standar kartu New Arrivals */
.recommended-section .recommended-product-card {
    display: flex !important;
    flex: 0 0 calc((100% - 72px) / 4) !important;
    flex-direction: column !important;
    width: calc((100% - 72px) / 4) !important;
    min-width: 0 !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
    border: 1px solid #e7e7e7 !important;
    border-radius: 12px !important;
    background: #fff !important;
    box-shadow: 0 3px 14px rgba(0, 0, 0, .055) !important;
    box-sizing: border-box !important;
}

.recommended-section .recommended-product-image {
    flex: 0 0 390px !important;
    width: 100% !important;
    height: 390px !important;
    overflow: hidden !important;
    background: #f7f7f7 !important;
}

.recommended-section .recommended-product-image img {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
    object-position: center !important;
}

.recommended-section .recommended-product-info {
    display: flex !important;
    flex: 1 1 auto !important;
    flex-direction: column !important;
    min-height: 245px !important;
    padding: 15px 14px 14px !important;
    box-sizing: border-box !important;
}

.recommended-section .recommended-brand {
    margin: 0 0 6px !important;
    color: #999 !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: 1.2px !important;
    line-height: 1.4 !important;
}

.recommended-section .recommended-product-name {
    display: block !important;
    min-height: 38px !important;
    margin: 0 0 7px !important;
    color: #111 !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    line-height: 1.45 !important;
}

.recommended-section .recommended-price {
    margin: 0 0 10px !important;
    color: #111 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
}

.recommended-section .recommended-price-label {
    display: block !important;
    margin-bottom: 3px !important;
    color: #777 !important;
    font-size: 8px !important;
}

.recommended-section .recommended-member-info {
    width: 100% !important;
    min-height: 42px !important;
    margin: 0 0 10px !important;
    padding: 8px 10px !important;
    border: 1px solid #ededed !important;
    background: #fafafa !important;
    font-size: 8px !important;
    line-height: 1.45 !important;
    box-sizing: border-box !important;
}

.recommended-section .recommended-product-meta {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 8px !important;
    margin: 0 0 12px !important;
    color: #777 !important;
    font-size: 8px !important;
}

.recommended-section .recommended-product-meta span {
    min-width: 0 !important;
    white-space: nowrap !important;
}

.recommended-section .recommended-product-actions {
    display: flex !important;
    align-items: stretch !important;
    gap: 7px !important;
    margin-top: auto !important;
}

@media (max-width: 1200px) {
    .recommended-section .recommended-product-image { flex-basis: 330px !important; height: 330px !important; }
}
@media (max-width: 992px) {
    .recommended-section .recommended-product-card { flex-basis: calc((100% - 24px) / 2) !important; width: calc((100% - 24px) / 2) !important; }
    .recommended-section .recommended-product-image { flex-basis: 300px !important; height: 300px !important; }
}
@media (max-width: 700px) {
    .recommended-section .recommended-product-image { flex-basis: 280px !important; height: 280px !important; }
    .recommended-section .recommended-product-info { min-height: 225px !important; }
}
@media (max-width: 480px) {
    .recommended-section .recommended-product-card { flex-basis: 100% !important; width: 100% !important; }
    .recommended-section .recommended-product-image { flex-basis: 360px !important; height: 360px !important; }
    .recommended-section .recommended-product-info { min-height: 215px !important; }
}

</style>



<script>



document.addEventListener('DOMContentLoaded', function () {



    document.querySelectorAll('.recommended-slider-wrapper').forEach(function (wrapper) {



        const slider = wrapper.querySelector('.recommended-product-slider');



        const leftButton = wrapper.querySelector('.recommended-arrow-left');



        const rightButton = wrapper.querySelector('.recommended-arrow-right');



        if (!slider || !leftButton || !rightButton) {



            return;



        }



        leftButton.addEventListener('click', function () {



            slider.scrollBy({



                left: -slider.clientWidth * 0.8,



                behavior: 'smooth'



            });



        });



        rightButton.addEventListener('click', function () {



            slider.scrollBy({



                left: slider.clientWidth * 0.8,



                behavior: 'smooth'



            });



        });



    });



});



</script>