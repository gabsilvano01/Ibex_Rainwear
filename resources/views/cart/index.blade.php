@extends('layouts.app')

@section('content')

{{-- =========================================================
     CART CSS
========================================================= --}}

@vite('resources/css/cart.css')


@php

    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    $cart = $cart ?? session('cart', []);


    /*
    |--------------------------------------------------------------------------
    | TOTAL SEMUA PRODUK
    |--------------------------------------------------------------------------
    */

    $total = collect($cart)->sum(function ($item) {

        return
            ((float) ($item['price'] ?? 0))
            *
            ((int) ($item['quantity'] ?? 1));

    });


    /*
    |--------------------------------------------------------------------------
    | JUMLAH SEMUA ITEM
    |--------------------------------------------------------------------------
    */

    $itemCount = collect($cart)->sum(function ($item) {

        return (int) ($item['quantity'] ?? 0);

    });

@endphp



<div class="ibex-cart-page">

    <div class="ibex-cart-container">


        {{-- =====================================================
             HEADER
        ====================================================== --}}

        <div class="ibex-cart-header">

            <div>

                <span class="ibex-cart-eyebrow">
                    IBEX RAINWEAR
                </span>


                <h1>
                    Keranjang Belanja
                </h1>


                <p>
                    Pilih produk yang ingin kamu checkout.
                </p>

            </div>


            <a
                href="{{ route('new') }}"
                class="ibex-cart-continue"
            >
                ← Lanjut Belanja
            </a>

        </div>



        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div class="ibex-cart-alert ibex-cart-alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif



        {{-- =====================================================
             ERROR MESSAGE
        ====================================================== --}}

        @if(session('error'))

            <div class="ibex-cart-alert ibex-cart-alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    {{ session('error') }}
                </span>

            </div>

        @endif



        {{-- =====================================================
             CART KOSONG
        ====================================================== --}}

        @if(empty($cart))


            <div class="ibex-cart-empty">


                <div class="ibex-cart-empty-icon">

                    <i class="fa-solid fa-bag-shopping"></i>

                </div>


                <h2>
                    Keranjang Masih Kosong
                </h2>


                <p>
                    Belum ada produk yang kamu masukkan
                    ke dalam keranjang.
                </p>


                <a
                    href="{{ route('new') }}"
                    class="ibex-cart-shop-button"
                >
                    Mulai Belanja
                </a>


            </div>


        @else


            {{-- =================================================
                 CART CONTENT
            ================================================== --}}

            <div class="ibex-cart-layout">


                {{-- =================================================
                     LEFT : PRODUCT LIST
                ================================================== --}}

                <div class="ibex-cart-products">


                    {{-- =================================================
                         PRODUCT HEADER
                    ================================================== --}}

                    <div class="ibex-cart-products-header">


                        <div class="ibex-cart-select-all-wrapper">

                            {{-- CHECKBOX PILIH SEMUA --}}

                            <label class="ibex-select-all">

                                <input
                                    type="checkbox"
                                    id="selectAllCart"
                                >

                                <span class="ibex-custom-check"></span>

                                <span>
                                    Pilih Semua
                                </span>

                            </label>


                            <span class="ibex-cart-item-count">

                                {{ $itemCount }} item

                            </span>

                        </div>


                        {{-- CLEAR CART --}}

                        <form
                            action="{{ route('cart.clear') }}"
                            method="POST"
                            onsubmit="return confirm(
                                'Yakin ingin mengosongkan keranjang?'
                            );"
                        >

                            @csrf

                            @method('DELETE')


                            <button
                                type="submit"
                                class="ibex-cart-clear"
                            >
                                Kosongkan Keranjang
                            </button>

                        </form>

                    </div>



                    {{-- =================================================
                         PRODUCT LIST
                    ================================================== --}}

                    <div class="ibex-cart-list">


                        @foreach($cart as $slug => $item)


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
                                        ?? 100
                                    );


                                $subtotal =
                                    $price * $quantity;

                            @endphp



                            {{-- =================================================
                                 CART ITEM
                            ================================================== --}}

                            <div
                                class="ibex-cart-item"
                                data-cart-slug="{{ $slug }}"
                                data-cart-subtotal="{{ $subtotal }}"
                            >


                                {{-- =================================================
                                     CHECKBOX
                                ================================================== --}}

                                <div class="ibex-cart-checkbox">

                                    <label
                                        class="ibex-product-check"
                                        title="Pilih produk"
                                    >

                                        <input
                                            type="checkbox"
                                            class="cart-product-checkbox"
                                            value="{{ $slug }}"
                                            data-subtotal="{{ $subtotal }}"
                                        >

                                        <span class="ibex-custom-check"></span>

                                    </label>

                                </div>



                                {{-- =================================================
                                     IMAGE
                                ================================================== --}}

                                <div class="ibex-cart-item-image">

                                    <img
                                        src="{{ asset($image) }}"
                                        alt="{{ $name }}"
                                        onerror="
                                            this.onerror=null;
                                            this.src='{{ asset('images/product/jaket1.png') }}';
                                        "
                                    >

                                </div>



                                {{-- =================================================
                                     PRODUCT INFO
                                ================================================== --}}

                                <div class="ibex-cart-item-info">


                                    <span class="ibex-cart-brand">
                                        {{ $brand }}
                                    </span>


                                    <h3>
                                        {{ $name }}
                                    </h3>


                                    <div class="ibex-cart-price">

                                        Rp{{ number_format(
                                            $price,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </div>


                                    @if($stock > 0)

                                        <span class="ibex-cart-stock">
                                            Stok tersedia
                                        </span>

                                    @else

                                        <span
                                            class="
                                                ibex-cart-stock
                                                ibex-cart-stock-empty
                                            "
                                        >
                                            Stok habis
                                        </span>

                                    @endif

                                </div>



                                {{-- =================================================
                                     QUANTITY
                                ================================================== --}}

                                <div class="ibex-cart-quantity-section">


                                    <span>
                                        Kuantitas
                                    </span>


                                    <form
                                        action="{{ route(
                                            'cart.update',
                                            $slug
                                        ) }}"
                                        method="POST"
                                        class="ibex-cart-quantity-form"
                                    >

                                        @csrf


                                        <button
                                            type="button"
                                            class="ibex-quantity-button"
                                            onclick="changeCartQuantity(
                                                this,
                                                -1
                                            )"
                                        >
                                            −
                                        </button>


                                        <input
                                            type="number"
                                            name="quantity"
                                            value="{{ $quantity }}"
                                            min="1"
                                            max="{{ max(1, $stock) }}"
                                            class="ibex-quantity-input"
                                            readonly
                                        >


                                        <button
                                            type="button"
                                            class="ibex-quantity-button"
                                            onclick="changeCartQuantity(
                                                this,
                                                1
                                            )"
                                        >
                                            +
                                        </button>

                                    </form>

                                </div>



                                {{-- =================================================
                                     SUBTOTAL
                                ================================================== --}}

                                <div class="ibex-cart-item-total">

                                    <span>
                                        Subtotal
                                    </span>


                                    <strong>

                                        Rp{{ number_format(
                                            $subtotal,
                                            0,
                                            ',',
                                            '.'
                                        ) }}

                                    </strong>

                                </div>



                                {{-- =================================================
                                     DELETE
                                ================================================== --}}

                                <form
                                    action="{{ route(
                                        'cart.remove',
                                        $slug
                                    ) }}"
                                    method="POST"
                                    class="ibex-cart-remove-form"
                                    onsubmit="return confirm(
                                        'Hapus produk ini dari keranjang?'
                                    );"
                                >

                                    @csrf

                                    @method('DELETE')


                                    <button
                                        type="submit"
                                        class="ibex-cart-remove"
                                        title="Hapus produk"
                                    >

                                        <i class="fa-regular fa-trash-can"></i>

                                    </button>

                                </form>

                            </div>

                        @endforeach

                    </div>

                </div>



                {{-- =================================================
                     RIGHT : ORDER SUMMARY
                ================================================== --}}

                <aside class="ibex-cart-summary">


                    <div class="ibex-cart-summary-card">


                        <h2>
                            Ringkasan Pesanan
                        </h2>



                        {{-- =================================================
                             SELECTED PRODUCT COUNT
                        ================================================== --}}

                        <div class="ibex-summary-row">

                            <span>
                                Produk Dipilih
                            </span>


                            <strong id="selectedItemCount">
                                0 item
                            </strong>

                        </div>



                        {{-- =================================================
                             SELECTED SUBTOTAL
                        ================================================== --}}

                        <div class="ibex-summary-row">

                            <span>
                                Subtotal
                            </span>


                            <strong id="selectedSubtotal">

                                Rp0

                            </strong>

                        </div>



                        {{-- =================================================
                             DIVIDER
                        ================================================== --}}

                        <div class="ibex-summary-divider"></div>



                        {{-- =================================================
                             TOTAL
                        ================================================== --}}

                        <div class="ibex-summary-total">

                            <span>
                                Total
                            </span>


                            <strong id="selectedTotal">

                                Rp0

                            </strong>

                        </div>



                        {{-- =================================================
                             CHECKOUT BUTTON
                        ================================================== --}}

                        <button
                            type="button"
                            id="checkoutSelectedButton"
                            class="ibex-checkout-button"
                            disabled
                        >

                            Lanjut ke Checkout

                            <i class="fa-solid fa-arrow-right"></i>

                        </button>



                        {{-- =================================================
                             INFO
                        ================================================== --}}

                        <div class="ibex-payment-info">

                            <div>

                                <i class="fa-solid fa-circle-info"></i>

                            </div>


                            <p>
                                Pilih produk yang ingin kamu checkout.
                            </p>

                        </div>

                    </div>

                </aside>

            </div>

        @endif

    </div>

</div>



{{-- =========================================================
     JAVASCRIPT
========================================================= --}}

<script>


/*
|--------------------------------------------------------------------------
| FORMAT RUPIAH
|--------------------------------------------------------------------------
*/

function formatRupiah(number)
{

    return 'Rp' + Number(number).toLocaleString(
        'id-ID'
    );

}



/*
|--------------------------------------------------------------------------
| UPDATE SELECTED SUMMARY
|--------------------------------------------------------------------------
*/

function updateSelectedSummary()
{

    const checkboxes =
        document.querySelectorAll(
            '.cart-product-checkbox'
        );


    const checked =
        document.querySelectorAll(
            '.cart-product-checkbox:checked'
        );


    let total = 0;


    checked.forEach(function (checkbox) {

        total +=
            Number(
                checkbox.dataset.subtotal
            ) || 0;

    });


    /*
    |--------------------------------------------------------------------------
    | UPDATE JUMLAH
    |--------------------------------------------------------------------------
    */

    const selectedItemCount =
        document.getElementById(
            'selectedItemCount'
        );


    if (selectedItemCount)
    {

        selectedItemCount.textContent =
            checked.length + ' produk';

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE SUBTOTAL
    |--------------------------------------------------------------------------
    */

    const selectedSubtotal =
        document.getElementById(
            'selectedSubtotal'
        );


    if (selectedSubtotal)
    {

        selectedSubtotal.textContent =
            formatRupiah(total);

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE TOTAL
    |--------------------------------------------------------------------------
    */

    const selectedTotal =
        document.getElementById(
            'selectedTotal'
        );


    if (selectedTotal)
    {

        selectedTotal.textContent =
            formatRupiah(total);

    }


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT BUTTON
    |--------------------------------------------------------------------------
    */

    const checkoutButton =
        document.getElementById(
            'checkoutSelectedButton'
        );


    if (checkoutButton)
    {

        checkoutButton.disabled =
            checked.length === 0;

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE SELECT ALL
    |--------------------------------------------------------------------------
    */

    const selectAll =
        document.getElementById(
            'selectAllCart'
        );


    if (selectAll)
    {

        selectAll.checked =
            checkboxes.length > 0 &&
            checked.length === checkboxes.length;

    }

}



/*
|--------------------------------------------------------------------------
| SELECT ALL
|--------------------------------------------------------------------------
*/

const selectAllCart =
    document.getElementById(
        'selectAllCart'
    );


if (selectAllCart)
{

    selectAllCart.addEventListener(
        'change',
        function ()
        {

            const checkboxes =
                document.querySelectorAll(
                    '.cart-product-checkbox'
                );


            checkboxes.forEach(
                function (checkbox)
                {

                    checkbox.checked =
                        selectAllCart.checked;

                }
            );


            updateSelectedSummary();

        }
    );

}



/*
|--------------------------------------------------------------------------
| INDIVIDUAL CHECKBOX
|--------------------------------------------------------------------------
*/

document
    .querySelectorAll(
        '.cart-product-checkbox'
    )
    .forEach(
        function (checkbox)
        {

            checkbox.addEventListener(
                'change',
                function ()
                {

                    updateSelectedSummary();

                }
            );

        }
    );



/*
|--------------------------------------------------------------------------
| CHECKOUT SELECTED
|--------------------------------------------------------------------------
*/

const checkoutSelectedButton =
    document.getElementById(
        'checkoutSelectedButton'
    );


if (checkoutSelectedButton)
{

    checkoutSelectedButton.addEventListener(
        'click',
        function ()
        {

            const selected =
                document.querySelectorAll(
                    '.cart-product-checkbox:checked'
                );


            /*
            |--------------------------------------------------------------------------
            | BELUM PILIH PRODUK
            |--------------------------------------------------------------------------
            */

            if (selected.length === 0)
            {

                alert(
                    'Silakan pilih minimal 1 produk untuk checkout.'
                );

                return;

            }


            /*
            |--------------------------------------------------------------------------
            | BUAT URL CHECKOUT
            |--------------------------------------------------------------------------
            */

            const params =
                new URLSearchParams();


            selected.forEach(
                function (checkbox)
                {

                    params.append(
                        'selected[]',
                        checkbox.value
                    );

                }
            );


            const checkoutUrl =
                @json(route('checkout.cart'));


            window.location.href =
                checkoutUrl +
                '?' +
                params.toString();

        }
    );

}



/*
|--------------------------------------------------------------------------
| CHANGE CART QUANTITY
|--------------------------------------------------------------------------
*/

function changeCartQuantity(button, amount)
{

    const form =
        button.closest(
            '.ibex-cart-quantity-form'
        );


    if (!form)
    {
        return;
    }


    const input =
        form.querySelector(
            '.ibex-quantity-input'
        );


    if (!input)
    {
        return;
    }


    const min =
        parseInt(
            input.getAttribute('min')
        ) || 1;


    const max =
        parseInt(
            input.getAttribute('max')
        ) || 999;


    let value =
        parseInt(
            input.value
        ) || min;


    value += amount;


    if (value < min)
    {
        value = min;
    }


    if (value > max)
    {
        value = max;
    }


    input.value =
        value;


    form.submit();

}



/*
|--------------------------------------------------------------------------
| INITIAL SUMMARY
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        updateSelectedSummary();

    }
);

</script>

@endsection