{{-- =========================================================
     IBEX RAINWEAR NAVBAR
     resources/views/partials/navbar.blade.php
========================================================= --}}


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


        {{-- =====================================================
             LOGO
        ====================================================== --}}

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


        {{-- =====================================================
             DESKTOP MENU
        ====================================================== --}}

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
                 Guest    -> Login
                 Member   -> Premium
                 Premium  -> Cuci Gudang
                 Agen     -> Cuci Gudang
            ================================================== --}}

            <li class="navbar-ibex-item">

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

        </ul>


        {{-- =====================================================
             RIGHT ACTIONS
        ====================================================== --}}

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
                href="#"
                class="navbar-ibex-icon"
                title="Wishlist"
            >

                <i class="fa-regular fa-heart"></i>

                <span
                    class="
                        navbar-ibex-badge
                        wishlist-badge
                        {{ session('wishlist_count', 0) == 0 ? 'empty' : '' }}
                    "
                >
                    {{ session('wishlist_count', 0) }}
                </span>

            </a>


            {{-- =================================================
                 CART
            ================================================== --}}

            <a
                href="#"
                class="navbar-ibex-icon"
                title="Shopping Cart"
            >

                <i class="fa-solid fa-bag-shopping"></i>

                <span
                    class="
                        navbar-ibex-badge
                        cart-badge
                        {{ session('cart_count', 0) == 0 ? 'empty' : '' }}
                    "
                >
                    {{ session('cart_count', 0) }}
                </span>

            </a>


            {{-- =================================================
                 GUEST
            ================================================== --}}

            @guest

                {{-- =================================================
                     MEMBER DROPDOWN
                ================================================== --}}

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


                    {{-- MEMBER MENU --}}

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
                                    Beli biasa tanpa diskon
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
                                    Premium Bayar
                                </strong>

                                <span>
                                    Akses Cuci Gudang + diskon 10%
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
                                    Belanja Rp15.000.000 + diskon 25%
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     LOGIN DESKTOP
                ================================================== --}}

                <a
                    href="{{ route('login', ['redirect' => url()->full()]) }}"
                    class="navbar-auth-login"
                >
                    Login
                </a>


                {{-- =================================================
                     DAFTAR DESKTOP
                ================================================== --}}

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


                    {{-- =================================================
                         USER MENU
                    ================================================== --}}

                    <ul
                        class="navbar-ibex-dropdown-menu"
                        aria-labelledby="userDropdown"
                    >


                        {{-- =================================================
                             MY PROFILE
                        ================================================== --}}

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


                        {{-- =================================================
                             WISHLIST
                        ================================================== --}}

                        <li>

                            <a
                                href="#"
                                class="navbar-ibex-dropdown-item"
                            >

                                <i class="fa-regular fa-heart"></i>

                                <span>
                                    Wishlist
                                </span>

                            </a>

                        </li>


                        {{-- =================================================
                             MY ORDERS
                        ================================================== --}}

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


                        {{-- =================================================
                             DASHBOARD AGEN
                        ================================================== --}}

                        @if(Auth::user()->isAgen())

                            <li>

                                <a
                                    href="{{ route('dashboard.agen') }}"
                                    class="
                                        navbar-ibex-dropdown-item
                                        member-special
                                    "
                                >

                                    <i class="fa-solid fa-crown"></i>

                                    <span>
                                        Dashboard Agen
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- =================================================
                             CUCI GUDANG
                        ================================================== --}}

                        @if(Auth::user()->isPremium() || Auth::user()->isAgen())

                            <li>

                                <a
                                    href="{{ route('cuci-gudang') }}"
                                    class="
                                        navbar-ibex-dropdown-item
                                        member-special
                                    "
                                >

                                    <i class="fa-solid fa-box-open"></i>

                                    <span>
                                        Cuci Gudang
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- =================================================
                             UPGRADE KE PREMIUM
                        ================================================== --}}

                        @if(Auth::user()->isMember())

                            <li>

                                <a
                                    href="{{ route('premium.upgrade') }}"
                                    class="
                                        navbar-ibex-dropdown-item
                                        member-special
                                    "
                                >

                                    <i class="fa-solid fa-arrow-up"></i>

                                    <span>
                                        Upgrade ke Premium
                                    </span>

                                </a>

                            </li>

                        @endif


                        {{-- =================================================
                             DIVIDER
                        ================================================== --}}

                        <li>

                            <hr class="navbar-ibex-divider">

                        </li>


                        {{-- =================================================
                             LOGOUT
                        ================================================== --}}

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


        {{-- =====================================================
             MOBILE TOGGLE
        ====================================================== --}}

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
    ========================================================= --}}

    <div
        class="navbar-ibex-collapse collapse"
        id="navbarIbexMenu"
    >

        <ul class="navbar-ibex-mobile-menu">


            {{-- =================================================
                 NEW
            ================================================== --}}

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


            {{-- =================================================
                 PONCHOS
            ================================================== --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    PONCHOS
                </a>

            </li>


            {{-- =================================================
                 JACKET
            ================================================== --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    JACKET
                </a>

            </li>


            {{-- =================================================
                 BESTSELLER
            ================================================== --}}

            <li>

                <a
                    href="#"
                    class="navbar-ibex-mobile-link"
                >
                    BESTSELLER
                </a>

            </li>


            {{-- =================================================
                 CUCI GUDANG
                 Guest -> Login
                 Member -> Premium
                 Premium/Agen -> Cuci Gudang
            ================================================== --}}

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
                 DIVIDER
            ================================================== --}}

            <li>

                <hr class="navbar-ibex-divider">

            </li>


            {{-- =================================================
                 GUEST MOBILE
            ================================================== --}}

            @guest


                {{-- =================================================
                     MEMBER INFORMATION
                ================================================== --}}

                <li>

                    <div class="mobile-member-box">


                        {{-- MEMBER TITLE --}}

                        <div class="mobile-member-title">

                            <i class="fa-regular fa-user"></i>

                            <span>
                                Member
                            </span>

                        </div>


                        {{-- MEMBER GRATIS --}}

                        <div class="mobile-member-item">

                            <i class="fa-regular fa-user"></i>

                            <span>

                                <strong>
                                    Member Gratis
                                </strong>

                                <small>
                                    Beli biasa tanpa diskon
                                </small>

                            </span>

                        </div>


                        {{-- PREMIUM --}}

                        <div class="mobile-member-item">

                            <i class="fa-solid fa-star"></i>

                            <span>

                                <strong>
                                    Premium Bayar
                                </strong>

                                <small>
                                    Akses Cuci Gudang + Diskon 10%
                                </small>

                            </span>

                        </div>


                        {{-- AGEN --}}

                        <div class="mobile-member-item">

                            <i class="fa-solid fa-handshake"></i>

                            <span>

                                <strong>
                                    Agen Premium
                                </strong>

                                <small>
                                    Diskon 25%
                                </small>

                            </span>

                        </div>

                    </div>

                </li>


                {{-- =================================================
                     LOGIN MOBILE
                ================================================== --}}

                <li>

                    <a
                        href="{{ route('login', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-mobile-link"
                    >
                        Login
                    </a>

                </li>


                {{-- =================================================
                     DAFTAR MOBILE
                ================================================== --}}

                <li>

                    <a
                        href="{{ route('register', ['redirect' => url()->full()]) }}"
                        class="navbar-ibex-mobile-link"
                    >
                        Daftar
                    </a>

                </li>


            @else


                {{-- =================================================
                     MY PROFILE
                ================================================== --}}

                <li>

                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-regular fa-user"></i>

                        My Profile

                    </a>

                </li>


                {{-- =================================================
                     WISHLIST
                ================================================== --}}

                <li>

                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-regular fa-heart"></i>

                        Wishlist

                    </a>

                </li>


                {{-- =================================================
                     MY ORDERS
                ================================================== --}}

                <li>

                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                    >

                        <i class="fa-solid fa-bag-shopping"></i>

                        My Orders

                    </a>

                </li>


                {{-- =================================================
                     DASHBOARD AGEN
                ================================================== --}}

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


                {{-- =================================================
                     CUCI GUDANG
                ================================================== --}}

                @if(Auth::user()->isPremium() || Auth::user()->isAgen())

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


                {{-- =================================================
                     UPGRADE KE PREMIUM
                ================================================== --}}

                @if(Auth::user()->isMember())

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


                {{-- =================================================
                     DIVIDER
                ================================================== --}}

                <li>

                    <hr class="navbar-ibex-divider">

                </li>


                {{-- =================================================
                     LOGOUT MOBILE
                ================================================== --}}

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