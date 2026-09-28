<!DOCTYPE html>
<html lang="en">

<head>

    {{-- =========================================================
         META
    ========================================================== --}}

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >


    {{-- =========================================================
         TITLE
    ========================================================== --}}

    <title>
        @yield('title', 'IBEX Rainwear')
    </title>


    {{-- =========================================================
         VITE
    ========================================================== --}}

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    {{-- =========================================================
         BOOTSTRAP CSS
    ========================================================== --}}

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- =========================================================
         FONT AWESOME
    ========================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    {{-- =========================================================
         PAGE SPECIFIC CSS
         Contoh:
         @push('styles')
             <link rel="stylesheet" href="...">
         @endpush
    ========================================================== --}}

    @stack('styles')

</head>


<body>

    {{-- =========================================================
         NAVBAR
    ========================================================== --}}

    @include('partials.navbar')


    {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}

    <main>

        @yield('content')

    </main>


    {{-- =========================================================
         FOOTER
    ========================================================== --}}

    @include('partials.footer')


    {{-- =========================================================
         BOOTSTRAP JAVASCRIPT
    ========================================================== --}}

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    ></script>


    {{-- =========================================================
         PAGE SPECIFIC JAVASCRIPT
    ========================================================== --}}

    @stack('scripts')


    {{-- =========================================================
         IBEX CART LINK SAFETY
         ---------------------------------------------------------
         Jika link cart masih menggunakan href="#", script ini
         akan mengarahkannya ke:

         - Cart jika user sudah login
         - Login jika user belum login

         Script ini tidak mengubah link cart yang sudah memiliki
         URL yang benar.
    ========================================================== --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | URL CART
            |--------------------------------------------------------------------------
            */

            const cartUrl = @json(route('cart.index'));


            /*
            |--------------------------------------------------------------------------
            | URL LOGIN
            |--------------------------------------------------------------------------
            */

            const loginUrl = @json(route('login'));


            /*
            |--------------------------------------------------------------------------
            | CARI SEMUA LINK
            |--------------------------------------------------------------------------
            */

            const links = document.querySelectorAll('a');


            links.forEach(function (link) {

                const href = link.getAttribute('href');

                const className = (
                    link.className || ''
                ).toString().toLowerCase();

                const html = (
                    link.innerHTML || ''
                ).toLowerCase();


                /*
                |--------------------------------------------------------------------------
                | DETEKSI LINK CART YANG MASIH "#"
                |--------------------------------------------------------------------------
                */

                const isCartLink =
                    href === '#' &&
                    (
                        className.includes('cart') ||
                        className.includes('bag') ||
                        html.includes('fa-cart') ||
                        html.includes('fa-bag') ||
                        html.includes('shopping-bag') ||
                        html.includes('shopping_cart') ||
                        html.includes('🛒') ||
                        html.includes('🛍')
                    );


                /*
                |--------------------------------------------------------------------------
                | JIKA MERUPAKAN LINK CART
                |--------------------------------------------------------------------------
                */

                if (!isCartLink) {
                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | USER LOGIN
                |--------------------------------------------------------------------------
                */

                @auth

                    link.setAttribute(
                        'href',
                        cartUrl
                    );

                    link.setAttribute(
                        'title',
                        'Keranjang'
                    );

                @else

                    link.setAttribute(
                        'href',
                        loginUrl
                    );

                    link.setAttribute(
                        'title',
                        'Login untuk melihat keranjang'
                    );

                @endauth

            });

        });

    </script>


</body>

</html>