<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>IBEX Rainwear</title>

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    {{-- Stack untuk CSS tambahan per halaman --}}
    @stack('styles')
</head>

<body>

    {{-- =========================
         NAVBAR - HANYA SATU!
    ========================= --}}
    @include('partials.navbar')


    {{-- =========================
         MAIN CONTENT
    ========================= --}}
    <main>
        @yield('content')
    </main>


    {{-- =========================
         FOOTER
    ========================= --}}
    @include('partials.footer')


    {{-- =========================
         BOOTSTRAP JS
    ========================= --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Stack untuk JS tambahan per halaman --}}
    @stack('scripts')

</body>

</html>