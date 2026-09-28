{{-- =========================================================
     IBEX RAINWEAR NAVBAR
     resources/views/partials/navbar.blade.php
========================================================= --}}

@php

    /*
    |--------------------------------------------------------------------------
    | CART COUNT
    |--------------------------------------------------------------------------
    */

    $cart = session('cart', []);

    $cartCount = collect($cart)->sum(function ($item) {
        return (int) ($item['quantity'] ?? 0);
    });


    /*
    |--------------------------------------------------------------------------
    | WISHLIST COUNT
    |--------------------------------------------------------------------------
    */

    $wishlistCount = 0;

    if (Auth::check()) {
        $wishlistCount = Auth::user()
            ->wishlists()
            ->count();
    }

@endphp


{{-- =========================================================
     TOP BAR
========================================================= --}}

<div class="topbar-ibex">

    <div class="topbar-ibex-container">

        <span class="topbar-ibex-text">
            Free Standard Delivery &amp; 30-Day Free Returns
        </span>

        @guest

            <a
                href="{{ route('register', ['redirect' => url()->full()]) }}"
                class="topbar-ibex-link"
            >
                Join Now
            </a>

        @else

            <span class="topbar-ibex-link">
                Welcome, {{ Auth::user()->name }}
            </span>

        @endguest

    </div>

</div>


{{-- =========================================================
     MAIN NAVBAR
========================================================= --}}

<nav class="navbar-ibex">

    <div class="navbar-ibex-container">


        {{-- =================================================
             LOGO
        ================================================== --}}

        <a
            href="{{ route('home') }}"
            class="navbar-ibex-brand"
        >

            <img
                src="{{ asset('images/logo-ibex.png') }}"
                alt="IBEX Rainwear"
                class="navbar-ibex-logo"
            >

        </a>


        {{-- =================================================
             DESKTOP MENU
        ================================================== --}}

        <ul class="navbar-ibex-menu">


            {{-- =================================================
                 NEW
            ================================================== --}}

            <li class="navbar-ibex-item">

                <a
                    href="{{ route('new') }}"
                    class="navbar-ibex-link {{ request()->routeIs('new') ? 'active' : '' }}"
                >
                    NEW
                </a>

            </li>


            {{-- =================================================
                 PONCHOS
            ================================================== --}}

            <li class="navbar-ibex-item">

                <a
                    href="#"
                    class="navbar-ibex-link"
                >
                    PONCHOS
                </a>

            </li>


            {{-- =================================================
                 JACKET
            ================================================== --}}

            <li class="navbar-ibex-item">

                <a
                    href="#"
                    class="navbar-ibex-link"
                >
                    JACKET
                </a>

            </li>


            {{-- =================================================
                 BESTSELLER
            ================================================== --}}

            <li class="navbar-ibex-item">

                <a
                    href="#"
                    class="navbar-ibex-link"
                >
                    BESTSELLER
                </a>

            </li>


            {{-- =================================================
                 CUCI GUDANG
            ================================================== --}}

            <li class="navbar-ibex-item navbar-clearance-item">

                @guest

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-link navbar-ibex-clearance"
                    >
                        CUCI GUDANG
                    </a>

                @else

                    <a
                        href="{{ route('cuci-gudang') }}"
                        class="navbar-ibex-link navbar-ibex-clearance"
                    >
                        CUCI GUDANG
                    </a>

                @endguest

            </li>


            {{-- =================================================
                 FLASH SALE
                 MENU UTAMA NAVBAR
            ================================================== --}}

            <li class="navbar-ibex-item navbar-flash-sale-item">

                @guest

                    {{-- Guest → Login --}}

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-link navbar-ibex-flash-sale"
                    >
                        <i class="fa-solid fa-bolt"></i>
                        <span>FLASH SALE</span>
                    </a>

                @else

                    @if(Auth::user()->isPremium())

                        {{-- Premium → Flash Sale --}}

                        <a
                            href="{{ url('/flash-sale') }}"
                            class="navbar-ibex-link navbar-ibex-flash-sale {{ request()->is('flash-sale') ? 'active' : '' }}"
                        >
                            <i class="fa-solid fa-bolt"></i>
                            <span>FLASH SALE</span>
                        </a>

                    @else

                        {{-- Member biasa → Upgrade Premium --}}

                        <a
                            href="{{ route('premium.upgrade') }}"
                            class="navbar-ibex-link navbar-ibex-flash-sale"
                        >
                            <i class="fa-solid fa-bolt"></i>
                            <span>FLASH SALE</span>
                        </a>

                    @endif

                @endguest

            </li>

        </ul>


        {{-- =================================================
             RIGHT ACTIONS
        ================================================== --}}

        <div class="navbar-ibex-actions">


            {{-- =================================================
                 SEARCH
            ================================================== --}}

            <div class="navbar-ibex-search">

                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Search"
                    class="navbar-ibex-search-input"
                    autocomplete="off"
                >

            </div>


            {{-- =================================================
                 WISHLIST
            ================================================== --}}

            <a
                href="{{ route('wishlist.index') }}"
                class="navbar-ibex-icon navbar-wishlist-link"
                title="Wishlist"
                aria-label="Wishlist"
            >

                <i class="fa-regular fa-heart"></i>

                <span
                    class="
                        navbar-ibex-badge
                        wishlist-badge
                        {{ $wishlistCount == 0 ? 'empty' : '' }}
                    "
                >
                    {{ $wishlistCount }}
                </span>

            </a>


            {{-- =================================================
                 CART
            ================================================== --}}

            @auth

                <a
                    href="{{ route('cart.index') }}"
                    class="navbar-ibex-icon navbar-cart-link"
                    title="Shopping Cart"
                    aria-label="Shopping Cart"
                >

                    <i class="fa-solid fa-bag-shopping"></i>

                    <span
                        class="
                            navbar-ibex-badge
                            cart-badge
                            {{ $cartCount == 0 ? 'empty' : '' }}
                        "
                    >
                        {{ $cartCount }}
                    </span>

                </a>

            @else

                <a
                    href="{{ route('login', ['redirect' => url()->full()]) }}"
                    class="navbar-ibex-icon navbar-cart-link"
                    title="Login untuk melihat keranjang"
                    aria-label="Login untuk melihat keranjang"
                >

                    <i class="fa-solid fa-bag-shopping"></i>

                    <span
                        class="
                            navbar-ibex-badge
                            cart-badge
                            empty
                        "
                    >
                        0
                    </span>

                </a>

            @endauth


            {{-- =================================================
                 GUEST
            ================================================== --}}

            @guest

                <div class="member-dropdown">

                    <button
                        type="button"
                        class="member-dropdown-button"
                        aria-label="Member"
                    >

                        <i class="fa-regular fa-user"></i>

                        <span>
                            Member
                        </span>

                        <i class="fa-solid fa-chevron-down member-chevron"></i>

                    </button>


                    <div class="member-dropdown-menu">


                        {{-- MEMBER GRATIS --}}

                        <div class="member-dropdown-option">

                            <div class="member-dropdown-icon">

                                <i class="fa-regular fa-user"></i>

                            </div>

                            <div class="member-dropdown-content">

                                <strong>
                                    Member Gratis
                                </strong>

                                <span>
                                    Beli dengan harga normal
                                </span>

                            </div>

                        </div>


                        {{-- PREMIUM --}}

                        <div class="member-dropdown-option">

                            <div class="member-dropdown-icon premium">

                                <i class="fa-solid fa-star"></i>

                            </div>

                            <div class="member-dropdown-content">

                                <strong>
                                    Premium
                                </strong>

                                <span>
                                    Akses Flash Sale &amp; Cuci Gudang
                                </span>

                            </div>

                        </div>


                        {{-- AGEN --}}

                        <div class="member-dropdown-option">

                            <div class="member-dropdown-icon agent">

                                <i class="fa-solid fa-handshake"></i>

                            </div>

                            <div class="member-dropdown-content">

                                <strong>
                                    Agen Premium
                                </strong>

                                <span>
                                    Harga khusus Agen
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- LOGIN --}}

                <a
                    href="{{ route('login', ['redirect' => url()->full()]) }}"
                    class="navbar-auth-login"
                >
                    Login
                </a>


                {{-- DAFTAR --}}

                <a
                    href="{{ route('register', ['redirect' => url()->full()]) }}"
                    class="navbar-auth-register"
                >
                    Daftar
                </a>


            @else


                {{-- =================================================
                     USER DROPDOWN
                ================================================== --}}

                <div class="navbar-ibex-dropdown">

                    <button
                        type="button"
                        class="navbar-ibex-user-button"
                        id="userDropdown"
                        aria-label="User menu"
                    >

                        <i class="fa-regular fa-user"></i>

                        <span class="navbar-user-name">
                            {{ \Illuminate\Support\Str::limit(Auth::user()->name, 12) }}
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>

                    </button>


                    <ul
                        class="navbar-ibex-dropdown-menu"
                        aria-labelledby="userDropdown"
                    >


                        {{-- PROFILE --}}

                        <li>

                            <a
                                href="#"
                                class="navbar-ibex-dropdown-item"
                            >

                                <i class="fa-regular fa-user"></i>

                                <span>
                                    My Profile
                                </span>

                            </a>

                        </li>


                        {{-- WISHLIST --}}

                        <li>

                            <a
                                href="{{ route('wishlist.index') }}"
                                class="navbar-ibex-dropdown-item"
                            >

                                <i class="fa-regular fa-heart"></i>

                                <span>
                                    Wishlist
                                </span>

                            </a>

                        </li>


                        {{-- ORDERS --}}

                        <li>

                            <a
                                href="#"
                                class="navbar-ibex-dropdown-item"
                            >

                                <i class="fa-solid fa-bag-shopping"></i>

                                <span>
                                    My Orders
                                </span>

                            </a>

                        </li>


                        {{-- CART --}}

                        <li>

                            <a
                                href="{{ route('cart.index') }}"
                                class="navbar-ibex-dropdown-item"
                            >

                                <i class="fa-solid fa-cart-shopping"></i>

                                <span>
                                    Keranjang
                                </span>

                                @if($cartCount > 0)

                                    <span class="navbar-dropdown-cart-count">
                                        {{ $cartCount }}
                                    </span>

                                @endif

                            </a>

                        </li>


                        {{-- DASHBOARD AGEN --}}

                        @if(Auth::user()->isAgen())

                            <li>

                                <a
                                    href="{{ route('dashboard.agen') }}"
                                    class="navbar-ibex-dropdown-item member-special"
                                >

                                    <i class="fa-solid fa-crown"></i>

                                    <span>
                                        Dashboard Agen
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- CUCI GUDANG --}}

                        @if(
                            Auth::user()->isPremium()
                            ||
                            Auth::user()->isAgen()
                        )

                            <li>

                                <a
                                    href="{{ route('cuci-gudang') }}"
                                    class="navbar-ibex-dropdown-item member-special"
                                >

                                    <i class="fa-solid fa-box-open"></i>

                                    <span>
                                        Cuci Gudang
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- PREMIUM STATUS --}}

                        @if(Auth::user()->isPremium())

                            <li>

                                <div class="navbar-ibex-dropdown-item member-special">

                                    <i class="fa-solid fa-star"></i>

                                    <span>
                                        Premium Aktif
                                    </span>

                                </div>

                            </li>

                        @elseif(
                            Auth::user()->isMember()
                            &&
                            !Auth::user()->isAgen()
                        )

                            <li>

                                <a
                                    href="{{ route('premium.upgrade') }}"
                                    class="navbar-ibex-dropdown-item member-special"
                                >

                                    <i class="fa-solid fa-arrow-up"></i>

                                    <span>
                                        Upgrade ke Premium
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- DIVIDER --}}

                        <li>

                            <hr class="navbar-ibex-divider">

                        </li>


                        {{-- LOGOUT --}}

                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="
                                        navbar-ibex-dropdown-item
                                        logout-item
                                    "
                                >

                                    <i class="fa-solid fa-right-from-bracket"></i>

                                    <span>
                                        Logout
                                    </span>

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            @endguest

        </div>


        {{-- =================================================
             MOBILE TOGGLE
        ================================================== --}}

        <button
            class="navbar-ibex-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarIbexMenu"
            aria-controls="navbarIbexMenu"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >

            <i class="fa-solid fa-bars"></i>

        </button>

    </div>


    {{-- =========================================================
         MOBILE MENU
    ========================================================== --}}

    <div
        class="navbar-ibex-collapse collapse"
        id="navbarIbexMenu"
    >

        <ul class="navbar-ibex-mobile-menu">


            {{-- NEW --}}

            <li>

                <a
                    href="{{ route('new') }}"
                    class="
                        navbar-ibex-mobile-link
                        {{ request()->routeIs('new') ? 'active' : '' }}
                    "
                >
                    NEW
                </a>

            </li>


            {{-- PONCHOS --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    PONCHOS
                </a>

            </li>


            {{-- JACKET --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    JACKET
                </a>

            </li>


            {{-- BESTSELLER --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    BESTSELLER
                </a>

            </li>


            {{-- CUCI GUDANG --}}

            <li>

                @guest

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="
                            navbar-ibex-mobile-link
                            navbar-ibex-mobile-clearance
                        "
                    >
                        CUCI GUDANG
                    </a>

                @else

                    <a
                        href="{{ route('cuci-gudang') }}"
                        class="
                            navbar-ibex-mobile-link
                            navbar-ibex-mobile-clearance
                        "
                    >
                        CUCI GUDANG
                    </a>

                @endguest

            </li>


            {{-- =================================================
                 FLASH SALE MOBILE
            ================================================== --}}

            <li>

                @guest

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="
                            navbar-ibex-mobile-link
                            navbar-ibex-mobile-flash-sale
                        "
                    >

                        <i class="fa-solid fa-bolt"></i>

                        FLASH SALE

                    </a>

                @else

                    @if(Auth::user()->isPremium())

                        <a
                            href="{{ url('/flash-sale') }}"
                            class="
                                navbar-ibex-mobile-link
                                navbar-ibex-mobile-flash-sale
                                {{ request()->is('flash-sale') ? 'active' : '' }}
                            "
                        >

                            <i class="fa-solid fa-bolt"></i>

                            FLASH SALE

                        </a>

                    @else

                        <a
                            href="{{ route('premium.upgrade') }}"
                            class="
                                navbar-ibex-mobile-link
                                navbar-ibex-mobile-flash-sale
                            "
                        >

                            <i class="fa-solid fa-bolt"></i>

                            FLASH SALE

                        </a>

                    @endif

                @endguest

            </li>


            {{-- CART MOBILE --}}

            <li>

                @auth

                    <a
                        href="{{ route('cart.index') }}"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-solid fa-bag-shopping"></i>

                        Keranjang

                        @if($cartCount > 0)

                            <span class="mobile-cart-count">
                                {{ $cartCount }}
                            </span>

                        @endif

                    </a>

                @else

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-solid fa-bag-shopping"></i>

                        Keranjang

                    </a>

                @endauth

            </li>


            {{-- DIVIDER --}}

            <li>

                <hr class="navbar-ibex-divider">

            </li>


            {{-- =================================================
                 GUEST MOBILE
            ================================================== --}}

            @guest

                <li>

                    <div class="mobile-member-box">


                        <div class="mobile-member-title">

                            <i class="fa-regular fa-user"></i>

                            <span>
                                Member
                            </span>

                        </div>


                        <div class="mobile-member-item">

                            <i class="fa-regular fa-user"></i>

                            <span>

                                <strong>
                                    Member Gratis
                                </strong>

                                <small>
                                    Beli dengan harga normal
                                </small>

                            </span>

                        </div>


                        <div class="mobile-member-item">

                            <i class="fa-solid fa-star"></i>

                            <span>

                                <strong>
                                    Premium
                                </strong>

                                <small>
                                    Akses Flash Sale &amp; Cuci Gudang
                                </small>

                            </span>

                        </div>


                        <div class="mobile-member-item">

                            <i class="fa-solid fa-handshake"></i>

                            <span>

                                <strong>
                                    Agen Premium
                                </strong>

                                <small>
                                    Harga khusus Agen
                                </small>

                            </span>

                        </div>

                    </div>

                </li>


                {{-- LOGIN --}}

                <li>

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-mobile-link"
                    >
                        Login
                    </a>

                </li>


                {{-- DAFTAR --}}

                <li>

                    <a
                        href="{{ route('register', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-mobile-link"
                    >
                        Daftar
                    </a>

                </li>


            @else


                {{-- PROFILE --}}

                <li>

                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-regular fa-user"></i>

                        My Profile

                    </a>

                </li>


                {{-- WISHLIST --}}

                <li>

                    <a
                        href="{{ route('wishlist.index') }}"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-regular fa-heart"></i>

                        Wishlist

                    </a>

                </li>


                {{-- ORDERS --}}

                <li>

                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-solid fa-bag-shopping"></i>

                        My Orders

                    </a>

                </li>


                {{-- CART --}}

                <li>

                    <a
                        href="{{ route('cart.index') }}"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-solid fa-cart-shopping"></i>

                        Keranjang

                        @if($cartCount > 0)

                            <span class="mobile-cart-count">
                                {{ $cartCount }}
                            </span>

                        @endif

                    </a>

                </li>


                {{-- DASHBOARD AGEN --}}

                @if(Auth::user()->isAgen())

                    <li>

                        <a
                            href="{{ route('dashboard.agen') }}"
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                            "
                        >

                            <i class="fa-solid fa-crown"></i>

                            Dashboard Agen

                        </a>

                    </li>

                @endif


                {{-- CUCI GUDANG --}}

                @if(
                    Auth::user()->isPremium()
                    ||
                    Auth::user()->isAgen()
                )

                    <li>

                        <a
                            href="{{ route('cuci-gudang') }}"
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                            "
                        >

                            <i class="fa-solid fa-box-open"></i>

                            Cuci Gudang

                        </a>

                    </li>

                @endif


                {{-- FLASH SALE MOBILE USER --}}

                @if(Auth::user()->isPremium())

                    <li>

                        <a
                            href="{{ url('/flash-sale') }}"
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                                {{ request()->is('flash-sale') ? 'active' : '' }}
                            "
                        >

                            <i class="fa-solid fa-bolt"></i>

                            Flash Sale

                        </a>

                    </li>

                @endif


                {{-- PREMIUM STATUS --}}

                @if(Auth::user()->isPremium())

                    <li>

                        <div
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                            "
                        >

                            <i class="fa-solid fa-star"></i>

                            Premium Aktif

                        </div>

                    </li>

                @elseif(
                    Auth::user()->isMember()
                    &&
                    !Auth::user()->isAgen()
                )

                    <li>

                        <a
                            href="{{ route('premium.upgrade') }}"
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                            "
                        >

                            <i class="fa-solid fa-arrow-up"></i>

                            Upgrade ke Premium

                        </a>

                    </li>

                @endif


                {{-- DIVIDER --}}

                <li>

                    <hr class="navbar-ibex-divider">

                </li>


                {{-- LOGOUT --}}

                <li>

                    <form
                        method="POST"
                        action="{{ route('logout') }}"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="
                                navbar-ibex-mobile-link
                                mobile-logout
                            "
                        >

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Logout

                        </button>

                    </form>

                </li>

            @endguest

        </ul>

    </div>

</nav>


{{-- =========================================================
     FLASH SALE NAVBAR STYLE
========================================================= --}}

<style>

    /* ---------------------------------------------------------
       JARAK CUCI GUDANG → FLASH SALE
    --------------------------------------------------------- */

    .navbar-ibex-menu .navbar-clearance-item {
        margin-right: 4px;
    }

    .navbar-ibex-menu .navbar-flash-sale-item {
        margin-left: 4px;
    }


    /* ---------------------------------------------------------
       FLASH SALE DESKTOP
    --------------------------------------------------------- */

    .navbar-ibex-menu .navbar-ibex-flash-sale {

        display: inline-flex !important;

        align-items: center;
        justify-content: center;

        gap: 7px;

        padding: 10px 15px !important;

        min-height: 42px;

        border: 1px solid #ef233c !important;

        border-radius: 24px !important;

        background: #fff !important;

        color: #ef233c !important;

        text-decoration: none !important;

        font-size: 13px;

        font-weight: 600;

        line-height: 1;

        white-space: nowrap;

        transition:
            background-color .2s ease,
            color .2s ease,
            border-color .2s ease,
            transform .2s ease;
    }


    /* ICON PETIR */

    .navbar-ibex-menu .navbar-ibex-flash-sale i {

        color: #ef233c;

        font-size: 11px;

        line-height: 1;

    }


    /* HOVER */

    .navbar-ibex-menu .navbar-ibex-flash-sale:hover {

        background: #ef233c !important;

        border-color: #ef233c !important;

        color: #fff !important;

        transform: translateY(-1px);

    }


    .navbar-ibex-menu .navbar-ibex-flash-sale:hover i {

        color: #fff;

    }


    /* ACTIVE */

    .navbar-ibex-menu .navbar-ibex-flash-sale.active {

        background: #ef233c !important;

        border-color: #ef233c !important;

        color: #fff !important;

    }


    .navbar-ibex-menu .navbar-ibex-flash-sale.active i {

        color: #fff;

    }


    /* ---------------------------------------------------------
       MOBILE FLASH SALE
    --------------------------------------------------------- */

    .navbar-ibex-mobile-flash-sale {

        display: flex !important;

        align-items: center;

        gap: 8px;

        color: #ef233c !important;

        border: 1px solid #ef233c;

        border-radius: 8px;

        margin: 5px 12px;

        padding: 11px 14px !important;

        font-weight: 600;

        text-decoration: none;

    }


    .navbar-ibex-mobile-flash-sale i {

        color: #ef233c;

    }


    .navbar-ibex-mobile-flash-sale:hover,

    .navbar-ibex-mobile-flash-sale.active {

        background: #ef233c !important;

        color: #fff !important;

    }


    .navbar-ibex-mobile-flash-sale:hover i,

    .navbar-ibex-mobile-flash-sale.active i {

        color: #fff;

    }


    /* ---------------------------------------------------------
       RESPONSIVE
    --------------------------------------------------------- */

    @media (max-width: 1150px) {

        .navbar-ibex-menu .navbar-clearance-item {
            margin-right: 3px;
        }

        .navbar-ibex-menu .navbar-flash-sale-item {
            margin-left: 3px;
        }

        .navbar-ibex-menu .navbar-ibex-flash-sale {

            gap: 5px;

            padding-left: 12px !important;
            padding-right: 12px !important;

            font-size: 12px;

        }

    }


    @media (max-width: 991px) {

        .navbar-ibex-menu .navbar-clearance-item,
        .navbar-ibex-menu .navbar-flash-sale-item {

            margin-left: 0;
            margin-right: 0;

        }

    }

</style>