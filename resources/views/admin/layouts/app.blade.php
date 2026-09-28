<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        @yield('title', 'IBEX Admin')
    </title>


    {{-- =====================================================
         VITE
    ====================================================== --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])


    {{-- =====================================================
         BOOTSTRAP
    ====================================================== --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         GOOGLE FONT
    ====================================================== --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet"
    >


    {{-- =====================================================
         GLOBAL ADMIN STYLE
    ====================================================== --}}
    <style>

        /* =====================================================
           RESET
        ====================================================== */

        *,
        *::before,
        *::after {

            margin: 0;
            padding: 0;

            box-sizing: border-box;

        }


        /* =====================================================
           HTML / BODY
        ====================================================== */

        html,
        body {

            width: 100%;
            min-height: 100%;

        }


        body {

            font-family: 'Poppins', sans-serif;

            background: #f4f6f9;

            color: #171717;

            overflow-x: hidden;

        }


        /* =====================================================
           LINKS
        ====================================================== */

        a {

            text-decoration: none;

        }


        /* =====================================================
           MAIN CONTENT

           Sidebar IBEX = 238px
        ====================================================== */

        .main-content {

            width: calc(100% - 238px);

            min-height: 100vh;

            margin-left: 238px;

            background: #f4f6f9;

        }


        /* =====================================================
           ADMIN NAVBAR
        ====================================================== */

        .navbar-admin {

            width: 100%;

            min-height: 70px;

            background: #ffffff;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 30px;

            border-bottom: 1px solid #eeeeee;

            box-shadow:
                0 2px 12px rgba(0, 0, 0, 0.03);

        }


        /* =====================================================
           PAGE CONTENT

           Jarak dari navbar:
           30px

           Jarak kiri/kanan:
           36px
        ====================================================== */

        .page-content {

            width: 100%;

            min-height: calc(100vh - 70px);

            padding: 30px 36px 50px;

            background: #f4f6f9;

        }


        /* =====================================================
           DASHBOARD CARD
        ====================================================== */

        .card-dashboard {

            background: #ffffff;

            border: none;

            border-radius: 15px;

            box-shadow:
                0 3px 15px rgba(0, 0, 0, 0.05);

        }


        /* =====================================================
           BOOTSTRAP / IMAGE FIX
        ====================================================== */

        img {

            max-width: 100%;

        }


        /* =====================================================
           TABLE FIX
        ====================================================== */

        table {

            max-width: 100%;

        }


        /* =====================================================
           DESKTOP LARGE
        ====================================================== */

        @media (min-width: 1200px) {

            .page-content {

                padding-left: 36px;

                padding-right: 36px;

            }

        }


        /* =====================================================
           TABLET
        ====================================================== */

        @media (max-width: 991px) {

            .main-content {

                width: calc(100% - 218px);

                margin-left: 218px;

            }


            .page-content {

                padding: 25px 25px 40px;

            }

        }


        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 768px) {

            .main-content {

                width: calc(100% - 218px);

                margin-left: 218px;

            }


            .navbar-admin {

                padding: 0 20px;

            }


            .page-content {

                padding: 20px 20px 35px;

            }

        }

    </style>

</head>


<body>


    {{-- =====================================================
         SIDEBAR

         PENTING:
         Tidak ada lagi <div class="sidebar">
         agar tidak muncul celah 22px.
    ====================================================== --}}

    @include('admin.layouts.sidebar')


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <div class="main-content">


        {{-- =================================================
             NAVBAR
        ================================================== --}}

        @include('admin.layouts.navbar')


        {{-- =================================================
             PAGE CONTENT
        ================================================== --}}

        <main class="page-content">

            @yield('content')

        </main>


    </div>


    {{-- =====================================================
         BOOTSTRAP JAVASCRIPT
    ====================================================== --}}

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    ></script>


    {{-- =====================================================
         PAGE-SPECIFIC SCRIPT
    ====================================================== --}}

    @stack('scripts')


</body>

</html>