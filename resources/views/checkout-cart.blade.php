@extends('layouts.app')

@section('content')

@vite('resources/css/checkout-cart.css')

@php
    $cart = $cart ?? [];

    $total = (float) ($total ?? 0);

    $itemCount = (int) ($itemCount ?? 0);
@endphp


<div class="checkout-cart-page">

    {{-- HEADER --}}
    <div class="checkout-cart-header">

        <h1>
            CHECKOUT
        </h1>

        <p>
            Periksa produk yang kamu pilih sebelum membuat pesanan.
        </p>

    </div>


    {{-- ERROR VALIDATION --}}
    @if ($errors->any())

        <div class="checkout-error">

            @foreach ($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif


    {{-- SESSION ERROR --}}
    @if (session('error'))

        <div class="checkout-error">
            {{ session('error') }}
        </div>

    @endif


    {{-- CART KOSONG --}}
    @if (empty($cart))

        <div class="checkout-cart-box">

            <h2>
                Tidak ada produk untuk checkout.
            </h2>

            <a
                href="{{ route('cart.index') }}"
                class="checkout-back"
            >
                ← Kembali ke Keranjang
            </a>

        </div>

    @else

        <div class="checkout-cart-layout">

            {{-- ==============================================
                 PRODUK
            =============================================== --}}

            <div class="checkout-cart-box">

                <h2>
                    PRODUK YANG DIPESAN
                </h2>


                @foreach ($cart as $slug => $item)

                    @php
                        $image =
                            $item['image']
                            ?? 'images/product/jaket1.png';

                        $name =
                            $item['name']
                            ?? 'Produk IBEX Rainwear';

                        $brand =
                            $item['brand']
                            ?? 'IBEX Rainwear';

                        $price =
                            (float) (
                                $item['price']
                                ?? 0
                            );

                        $quantity =
                            max(
                                1,
                                (int) (
                                    $item['quantity']
                                    ?? 1
                                )
                            );

                        $stock =
                            (int) (
                                $item['stock']
                                ?? 0
                            );

                        $subtotal =
                            $price * $quantity;
                    @endphp


                    <div class="checkout-cart-product">

                        {{-- IMAGE --}}

                        <div class="checkout-cart-image">

                            <img
                                src="{{ asset($image) }}"
                                alt="{{ $name }}"
                                onerror="
                                    this.onerror=null;
                                    this.src='{{ asset('images/product/jaket1.png') }}';
                                "
                            >

                        </div>


                        {{-- INFO --}}

                        <div class="checkout-cart-info">

                            <div class="checkout-cart-brand">
                                {{ $brand }}
                            </div>

                            <div class="checkout-cart-name">
                                {{ $name }}
                            </div>

                            <div class="checkout-cart-price">

                                Rp{{ number_format(
                                    $price,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>


                            <div class="checkout-cart-detail">

                                <span>
                                    Qty: {{ $quantity }}
                                </span>

                                <span>
                                    Stok: {{ $stock }}
                                </span>

                            </div>


                            @if ($stock < $quantity)

                                <div class="checkout-stock-warning">
                                    Stok produk tidak mencukupi.
                                </div>

                            @endif


                            <div class="checkout-cart-subtotal">

                                Subtotal:

                                <strong>
                                    Rp{{ number_format(
                                        $subtotal,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- ==============================================
                 SUMMARY
            =============================================== --}}

            <aside class="checkout-cart-summary">

                <div class="checkout-cart-box">

                    <h2>
                        RINGKASAN PESANAN
                    </h2>


                    {{-- JUMLAH PRODUK --}}

                    <div class="checkout-summary-row">

                        <span>
                            Produk
                        </span>

                        <span>
                            {{ $itemCount }} item
                        </span>

                    </div>


                    {{-- SUBTOTAL --}}

                    <div class="checkout-summary-row">

                        <span>
                            Subtotal
                        </span>

                        <span>
                            Rp{{ number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            ) }}
                        </span>

                    </div>


                    {{-- PENGIRIMAN --}}

                    <div class="checkout-summary-row">

                        <span>
                            Pengiriman
                        </span>

                        <span>
                            Belum dihitung
                        </span>

                    </div>


                    <div class="checkout-summary-divider"></div>


                    {{-- TOTAL --}}

                    <div class="checkout-summary-total">

                        <span>
                            Total
                        </span>

                        <strong>
                            Rp{{ number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            ) }}
                        </strong>

                    </div>


                    {{-- PEMBAYARAN --}}

                    <div class="checkout-payment">

                        <h3>
                            METODE PEMBAYARAN
                        </h3>


                        <div class="payment-option">

                            <label>

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="qris"
                                    checked
                                    form="orderForm"
                                >

                                <span>
                                    QRIS
                                </span>

                            </label>

                        </div>


                        <div class="payment-option">

                            <label>

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="bank_transfer"
                                    form="orderForm"
                                >

                                <span>
                                    Virtual Account / Bank Transfer
                                </span>

                            </label>

                        </div>


                        <div class="payment-option">

                            <label>

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="ewallet"
                                    form="orderForm"
                                >

                                <span>
                                    E-Wallet
                                </span>

                            </label>

                        </div>


                        {{-- FORM ORDER --}}

                        <form
                            id="orderForm"
                            action="{{ route('orders.store') }}"
                            method="POST"
                            onsubmit="return confirmOrder()"
                        >

                            @csrf


                            {{-- PRODUK YANG DIPILIH --}}

                            @foreach ($cart as $slug => $item)

                                <input
                                    type="hidden"
                                    name="selected[]"
                                    value="{{ $slug }}"
                                >

                            @endforeach


                            <button
                                type="submit"
                                class="checkout-submit"
                            >
                                Buat Pesanan
                            </button>

                        </form>


                        {{-- KEMBALI KE CART --}}

                        <a
                            href="{{ route('cart.index') }}"
                            class="checkout-back"
                        >
                            ← Kembali ke Keranjang
                        </a>


                        <div class="checkout-info">

                            <strong>
                                Informasi:
                            </strong>

                            <br>

                            Total saat ini hanya menghitung
                            harga produk. Ongkos kirim dan
                            pembayaran dapat diproses pada
                            tahap berikutnya.

                        </div>

                    </div>

                </div>

            </aside>

        </div>

    @endif

</div>


<script>

function confirmOrder()
{
    const payment =
        document.querySelector(
            'input[name="payment_method"]:checked'
        );

    if (!payment) {

        alert(
            'Silakan pilih metode pembayaran.'
        );

        return false;
    }

    return confirm(
        'Buat pesanan sekarang?'
    );
}

</script>

@endsection