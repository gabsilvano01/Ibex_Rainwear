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

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBEX Admin - @yield('title')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { min-height: 100vh; background: #2c3e50; padding: 20px 0; }
        .sidebar .brand { color: white; font-size: 20px; font-weight: bold; padding: 0 20px 20px; border-bottom: 1px solid #34495e; margin-bottom: 20px; }
        .sidebar .nav-link { color: #ecf0f1; padding: 10px 20px; margin: 2px 10px; border-radius: 8px; }
        .sidebar .nav-link:hover { background: #34495e; }
        .sidebar .nav-link.active { background: #3498db; color: white; }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .main-content { padding: 20px; }
        .topbar { background: white; padding: 15px 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }
    </style>

    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-0 sidebar d-none d-md-block">
                <div class="brand"><i class="fas fa-umbrella"></i> IBEX Admin</div>
                <nav class="nav flex-column">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="#" class="nav-link"><i class="fas fa-box"></i> Produk</a>
                    <a href="#" class="nav-link"><i class="fas fa-tags"></i> Kategori</a>
                    <a href="#" class="nav-link"><i class="fas fa-shopping-cart"></i> Pesanan</a>
                    <a href="#" class="nav-link"><i class="fas fa-users"></i> Pelanggan</a>
                    <a href="#" class="nav-link"><i class="fas fa-user-tie"></i> Agent</a>
                    <hr class="border-secondary mx-3">
                    <a href="#" class="nav-link"><i class="fas fa-cog"></i> Pengaturan</a>
                    <a href="{{ route('logout') }}" class="nav-link text-danger" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Topbar -->
                <div class="topbar d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">@yield('title')</h5>
                        <small class="text-muted">Selamat datang kembali, {{ Auth::user()->name ?? 'Admin' }}</small>
                    </div>
                    <div>
                        <span class="badge bg-primary me-3">{{ Auth::user()->role ?? 'Admin' }}</span>
                        <i class="fas fa-user-circle fa-2x text-secondary"></i>
                    </div>
                </div>

                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>