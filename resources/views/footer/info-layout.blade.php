{{-- =========================================================
     IBEX INFORMATION LAYOUT
     resources/views/footer/info-layout.blade.php
========================================================= --}}

@extends('layouts.app')

@section('content')

<div class="ibex-info-page">

    <div class="ibex-info-container">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="ibex-info-header">

            <h1>
                @yield('page-title')
            </h1>

        </div>


        {{-- =====================================================
             INFORMATION LAYOUT
        ====================================================== --}}
        <div class="ibex-info-layout">

            {{-- =================================================
                 SIDEBAR KIRI
            ================================================== --}}
            <aside class="ibex-info-sidebar">

                <div class="ibex-info-sidebar-title">
                    INFORMATION
                </div>

                <nav class="ibex-info-menu">

                    {{-- SHIPPING --}}
                    <a
                        href="{{ route('shipping') }}"
                        class="{{ request()->routeIs('shipping') ? 'active' : '' }}"
                    >
                        Shipping Information
                    </a>


                    {{-- SIZE GUIDE --}}
                    <a
                        href="{{ route('size-guide') }}"
                        class="{{ request()->routeIs('size-guide') ? 'active' : '' }}"
                    >
                        Size Guide
                    </a>


                    {{-- TERMS --}}
                    <a
                        href="{{ route('terms') }}"
                        class="{{ request()->routeIs('terms') ? 'active' : '' }}"
                    >
                        Terms & Conditions
                    </a>


                    {{-- PRIVACY --}}
                    <a
                        href="{{ route('privacy') }}"
                        class="{{ request()->routeIs('privacy') ? 'active' : '' }}"
                    >
                        Privacy Policy
                    </a>


                    {{-- REFUND --}}
                    <a
                        href="{{ route('refund-policy') }}"
                        class="{{ request()->routeIs('refund-policy') ? 'active' : '' }}"
                    >
                        Cancellation / Return
                    </a>


                    {{-- FAQ --}}
                    <a
                        href="{{ route('faq') }}"
                        class="{{ request()->routeIs('faq') ? 'active' : '' }}"
                    >
                        FAQ
                    </a>

                </nav>

            </aside>


            {{-- =================================================
                 CONTENT KANAN
            ================================================== --}}
            <main class="ibex-info-content">

                @yield('info-content')

            </main>

        </div>

    </div>

</div>

@endsection