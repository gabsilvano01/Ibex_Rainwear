<!DOCTYPE html>
<html lang="id">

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
        @yield('title', 'IBEX Rainwear')
    </title>


    {{-- =====================================================
         BOOTSTRAP CSS
    ====================================================== --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    {{-- =====================================================
         BOOTSTRAP ICONS
    ====================================================== --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    {{-- =====================================================
         FONT AWESOME
         Dipakai dashboard dan beberapa halaman admin
    ====================================================== --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >


    {{-- =====================================================
         ADMIN CSS
         PENTING:
         JANGAN gunakan resources/css/app.css di admin
    ====================================================== --}}
    @vite('resources/css/admin.css')


    @stack('styles')

</head>


<body class="admin-body">

    <div class="admin-wrapper">


        {{-- =================================================
             SIDEBAR
        ================================================== --}}
        @include('admin.layouts.sidebar')


        {{-- =================================================
             MAIN
        ================================================== --}}
        <div class="admin-main">


            {{-- =================================================
                 NAVBAR
            ================================================== --}}
            @include('admin.layouts.navbar')


            {{-- =================================================
                 CONTENT
            ================================================== --}}
            <main class="admin-content">

                @yield('content')

            </main>


        </div>

    </div>


    {{-- =====================================================
         ADMIN JAVASCRIPT
         BUKAN app.js FRONTEND
    ====================================================== --}}
    @vite('resources/js/admin.js')


    @stack('scripts')

</body>

</html>