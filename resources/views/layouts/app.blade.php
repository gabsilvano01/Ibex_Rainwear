<!DOCTYPE html>
<html lang="id">

<head>

    {{-- =====================================================
         META
    ====================================================== --}}

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >


    {{-- =====================================================
         TITLE
    ====================================================== --}}

    <title>
        @yield('title', 'IBEX Rainwear')
    </title>


    {{-- =====================================================
         GOOGLE FONT - MONTSERRAT
    ====================================================== --}}

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >


    {{-- =====================================================
         BOOTSTRAP ICONS
         Digunakan untuk icon navbar, cart, wishlist,
         search, social media, dll.
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    {{-- =====================================================
         FONT AWESOME
         Dipertahankan karena beberapa bagian navbar/footer
         lama IBEX masih menggunakan class fa-*
    ====================================================== --}}

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >


    {{-- =====================================================
         FRONTEND CSS
         KHUSUS WEBSITE CUSTOMER
    ====================================================== --}}

    @vite([
        'resources/css/app.css'
    ])


    {{-- =====================================================
         PAGE SPECIFIC CSS
    ====================================================== --}}

    @stack('styles')

</head>


<body>


    {{-- =====================================================
         FRONTEND NAVBAR / HEADER
    ====================================================== --}}

    @include('partials.navbar')

@if (trim($__env->yieldContent('page-banner-key')) !== '')
    @include('partials.page-banner', [
        'pageKey' => trim($__env->yieldContent('page-banner-key')),
    ])
@endif

<main>
    @yield('content')
</main>

    {{-- =====================================================
         FRONTEND FOOTER
    ====================================================== --}}

    @include('partials.footer')


    {{-- =====================================================
         FRONTEND JAVASCRIPT
    ====================================================== --}}

    @vite([
        'resources/js/app.js'
    ])


    {{-- =====================================================
         BOOTSTRAP JAVASCRIPT
         Untuk dropdown / component Bootstrap jika digunakan
    ====================================================== --}}

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    ></script>


    {{-- =====================================================
         PAGE SPECIFIC JAVASCRIPT
    ====================================================== --}}

    @stack('scripts')


</body>

</html>