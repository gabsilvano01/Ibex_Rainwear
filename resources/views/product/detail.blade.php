@extends('layouts.app')

@section('content')

<style>

.product-detail-page {
    max-width: 1250px;
    margin: 0 auto;
    padding: 45px 30px 80px;
    font-family: Arial, sans-serif;
}

/* =========================
   MAIN PRODUCT
========================= */

.product-detail {
    display: grid;
    grid-template-columns: 52% 48%;
    gap: 50px;
}

/* =========================
   LEFT SIDE
========================= */

.product-gallery {
    display: flex;
    gap: 15px;
}

.product-thumbnails {
    width: 85px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.product-thumb {
    width: 80px;
    height: 80px;
    border: 1px solid #ddd;
    padding: 4px;
    cursor: pointer;
    background: white;
}

.product-thumb.active {
    border: 2px solid #ee4d2d;
}

.product-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-main-image {
    flex: 1;
    height: 520px;
    background: #f5f5f5;
    overflow: hidden;
}

.product-main-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* =========================
   RIGHT SIDE
========================= */

.product-info {
    padding: 5px 0;
}

.product-title {
    font-size: 27px;
    font-weight: 500;
    line-height: 1.4;
    margin: 0 0 15px;
    color: #222;
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.product-rating .stars {
    color: #ffb400;
    font-size: 19px;
    letter-spacing: 2px;
}

.product-rating span {
    color: #555;
    font-size: 14px;
}

.product-price {
    background: #fafafa;
    padding: 22px 20px;
    margin-bottom: 25px;
}

.product-price h2 {
    margin: 0;
    color: #ee4d2d;
    font-size: 34px;
}

/* =========================
   SHIPPING
========================= */

.product-row {
    display: flex;
    margin-bottom: 25px;
}

.product-label {
    width: 120px;
    color: #777;
    font-size: 15px;
}

.product-value {
    color: #333;
}

/* =========================
   COLOR
========================= */

.product-option {
    margin-bottom: 25px;
}

.option-title {
    display: inline-block;
    width: 120px;
    color: #777;
    font-size: 15px;
}

.color-buttons {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 10px;
}

.color-button {
    background: white;
    border: 1px solid #ccc;
    padding: 11px 18px;
    cursor: pointer;
    font-size: 14px;
    transition: .2s;
}

.color-button:hover {
    border-color: #ee4d2d;
}

.color-button.active {
    border: 2px solid #ee4d2d;
    color: #ee4d2d;
}

/* =========================
   QUANTITY
========================= */

.quantity-area {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
}

.quantity-title {
    width: 120px;
    color: #777;
}

.quantity-box {
    display: flex;
    border: 1px solid #ddd;
}

.quantity-box button {
    width: 40px;
    height: 38px;
    border: none;
    background: white;
    cursor: pointer;
    font-size: 20px;
}

.quantity-box input {
    width: 50px;
    height: 38px;
    text-align: center;
    border: none;
    border-left: 1px solid #ddd;
    border-right: 1px solid #ddd;
    font-size: 16px;
}

/* =========================
   BUTTON
========================= */

.product-actions {
    display: flex;
    gap: 15px;
}

.btn-cart,
.btn-buy {
    height: 52px;
    padding: 0 30px;
    font-size: 16px;
    cursor: pointer;
    transition: .2s;
}

.btn-cart {
    background: #fff;
    border: 1px solid #ee4d2d;
    color: #ee4d2d;
}

.btn-cart:hover {
    background: #fff4f1;
}

.btn-buy {
    background: #ee4d2d;
    border: 1px solid #ee4d2d;
    color: white;
    min-width: 190px;
}

.btn-buy:hover {
    background: #d93f21;
}

/* =========================
   GUARANTEE
========================= */

.product-guarantee {
    margin-top: 35px;
    padding-top: 25px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 25px;
    color: #555;
    font-size: 14px;
}

/* =========================
   DESCRIPTION
========================= */

.product-description {
    margin-top: 50px;
    padding: 30px;
    background: #fafafa;
}

.product-description h2 {
    font-size: 20px;
    margin-bottom: 20px;
}

.product-description p {
    color: #555;
    line-height: 1.8;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 800px) {

    .product-detail {
        grid-template-columns: 1fr;
    }

    .product-main-image {
        height: 400px;
    }

    .product-actions {
        flex-direction: column;
    }

    .btn-cart,
    .btn-buy {
        width: 100%;
    }

}

</style>


<div class="product-detail-page">

    <div class="product-detail">

        {{-- =========================
             FOTO PRODUK
        ========================== --}}

        <div class="product-gallery">

            <div class="product-thumbnails">

                @foreach($product['images'] as $index => $image)

                    <div
                        class="product-thumb {{ $index === 0 ? 'active' : '' }}"
                        onclick="changeImage('{{ asset($image) }}', this)"
                    >
                        <img src="{{ asset($image) }}">
                    </div>

                @endforeach

            </div>

            <div class="product-main-image">

                <img
                    id="mainProductImage"
                    src="{{ asset($product['image']) }}"
                    alt="{{ $product['name'] }}"
                >

            </div>

        </div>


        {{-- =========================
             INFORMASI PRODUK
        ========================== --}}

        <div class="product-info">

            <h1 class="product-title">
                {{ $product['name'] }}
            </h1>


            <div class="product-rating">

                <strong>5.0</strong>

                <span class="stars">
                    ★★★★★
                </span>

                <span>
                    0 Penilaian
                </span>

            </div>


            <div class="product-price">

                <h2>
                    Rp{{ number_format($product['price'], 0, ',', '.') }}
                </h2>

            </div>


            {{-- PENGIRIMAN --}}

            <div class="product-row">

                <div class="product-label">
                    Pengiriman
                </div>

                <div class="product-value">

                    🚚 Garansi pengiriman aman

                    <br>

                    <small style="color:#777;">
                        Estimasi pengiriman 2 - 5 hari
                    </small>

                </div>

            </div>


            {{-- JAMINAN --}}

            <div class="product-row">

                <div class="product-label">
                    Jaminan
                </div>

                <div class="product-value">

                    🛡️ Perlindungan Produk

                </div>

            </div>


            {{-- WARNA --}}

            <div class="product-option">

                <span class="option-title">
                    WARNA
                </span>

                <div class="color-buttons">

                    @foreach($product['colors'] as $index => $color)

                        <button
                            type="button"
                            class="color-button {{ $index === 0 ? 'active' : '' }}"
                            onclick="selectColor(this)"
                        >
                            {{ $color }}
                        </button>

                    @endforeach

                </div>

            </div>


            {{-- KUANTITAS --}}

            <div class="quantity-area">

                <div class="quantity-title">
                    Kuantitas
                </div>

                <div class="quantity-box">

                    <button
                        type="button"
                        onclick="decreaseQuantity()"
                    >
                        −
                    </button>

                    <input
                        type="number"
                        id="quantity"
                        value="1"
                        min="1"
                        readonly
                    >

                    <button
                        type="button"
                        onclick="increaseQuantity()"
                    >
                        +
                    </button>

                </div>

            </div>


            {{-- BUTTON --}}

            <div class="product-actions">

                <button
                    type="button"
                    class="btn-cart"
                    onclick="addToCart()"
                >
                    🛒 Masukkan Keranjang
                </button>

                <button
                    type="button"
                    class="btn-buy"
                    onclick="buyNow()"
                >
                    Beli Sekarang
                </button>

            </div>


            {{-- JAMINAN --}}

            <div class="product-guarantee">

                <span>✓ Produk Original</span>

                <span>✓ Pengiriman Aman</span>

                <span>✓ Customer Support</span>

            </div>

        </div>

    </div>


    {{-- =========================
         DESKRIPSI
    ========================== --}}

    <div class="product-description">

        <h2>
            DESKRIPSI PRODUK
        </h2>

        <p>
            {{ $product['description'] }}
        </p>

    </div>

</div>


<script>

function changeImage(image, element) {

    document.getElementById('mainProductImage').src = image;

    document.querySelectorAll('.product-thumb')
        .forEach(item => item.classList.remove('active'));

    element.classList.add('active');
}


function selectColor(button) {

    document.querySelectorAll('.color-button')
        .forEach(item => item.classList.remove('active'));

    button.classList.add('active');
}


function increaseQuantity() {

    let input = document.getElementById('quantity');

    input.value = parseInt(input.value) + 1;
}


function decreaseQuantity() {

    let input = document.getElementById('quantity');

    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }

}


function addToCart() {

    alert('Produk berhasil dimasukkan ke keranjang!');

}


function buyNow() {

    let quantity = document.getElementById('quantity').value;

    window.location.href =
        "{{ route('checkout', ['product' => request()->route('product')]) }}"
        + "?quantity=" + quantity;

}

</script>

@endsection