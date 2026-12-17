{{-- =========================================================
     IBEX INFORMATION LAYOUT
     File: resources/views/footer/info-layout.blade.php
========================================================= --}}

@extends('layouts.app')

@section('content')

<div class="ibex-info-page">

    <div class="ibex-info-container">

        {{-- =====================================================
             HEADER HALAMAN
        ====================================================== --}}
        <header class="ibex-info-header">

            <h1>
                @yield('page-title')
            </h1>

        </header>


        {{-- =====================================================
             LAYOUT INFORMASI
        ====================================================== --}}
        <div class="ibex-info-layout">

            {{-- =================================================
                 SIDEBAR INFORMASI
            ================================================== --}}
            <aside class="ibex-info-sidebar">

                <div class="ibex-info-sidebar-title">
                    INFORMASI
                </div>

                <nav
                    class="ibex-info-menu"
                    aria-label="Navigasi halaman informasi"
                >

                    {{-- INFORMASI PENGIRIMAN --}}
                    <a
                        href="{{ route('shipping') }}"
                        class="{{ request()->routeIs('shipping') ? 'active' : '' }}"
                        @if(request()->routeIs('shipping'))
                            aria-current="page"
                        @endif
                    >
                        Informasi Pengiriman
                    </a>


                    {{-- PANDUAN UKURAN --}}
                    <a
                        href="{{ route('size-guide') }}"
                        class="{{ request()->routeIs('size-guide') ? 'active' : '' }}"
                        @if(request()->routeIs('size-guide'))
                            aria-current="page"
                        @endif
                    >
                        Panduan Ukuran
                    </a>


                    {{-- SYARAT DAN KETENTUAN --}}
                    <a
                        href="{{ route('terms') }}"
                        class="{{ request()->routeIs('terms') ? 'active' : '' }}"
                        @if(request()->routeIs('terms'))
                            aria-current="page"
                        @endif
                    >
                        Syarat dan Ketentuan
                    </a>


                    {{-- KEBIJAKAN PRIVASI --}}
                    <a
                        href="{{ route('privacy') }}"
                        class="{{ request()->routeIs('privacy') ? 'active' : '' }}"
                        @if(request()->routeIs('privacy'))
                            aria-current="page"
                        @endif
                    >
                        Kebijakan Privasi
                    </a>


                    {{-- PEMBATALAN DAN PENGEMBALIAN --}}
                    <a
                        href="{{ route('refund-policy') }}"
                        class="{{ request()->routeIs('refund-policy') ? 'active' : '' }}"
                        @if(request()->routeIs('refund-policy'))
                            aria-current="page"
                        @endif
                    >
                        Pembatalan dan Pengembalian
                    </a>


                    {{-- PERTANYAAN UMUM --}}
                    <a
                        href="{{ route('faq') }}"
                        class="{{ request()->routeIs('faq') ? 'active' : '' }}"
                        @if(request()->routeIs('faq'))
                            aria-current="page"
                        @endif
                    >
                        Pertanyaan Umum (FAQ)
                    </a>

                </nav>

            </aside>


            {{-- =================================================
                 KONTEN UTAMA
            ================================================== --}}
            <main class="ibex-info-content">

                @yield('info-content')

            </main>

        </div>

    </div>

</div>

@endsection