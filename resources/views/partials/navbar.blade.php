{{-- =========================================================
     IBEX RAINWEAR NAVBAR
     resources/views/partials/navbar.blade.php
========================================================= --}}
@php
    if (Auth::check()) {
        $cartRecord = \App\Models\Cart::query()->where('user_id', Auth::id())->first();
        $cartItems = $cartRecord?->items ?? [];

        if (is_string($cartItems)) {
            $decodedCartItems = json_decode($cartItems, true);
            $cartItems = is_array($decodedCartItems) ? $decodedCartItems : [];
        }

        $cartItems = is_array($cartItems) ? $cartItems : [];
    } else {
        $cartItems = session('cart', []);
    }

    $cartCount = collect($cartItems)->sum(function ($item) {
        return is_array($item) ? (int) ($item['quantity'] ?? 0) : 0;
    });

    $wishlistCount = Auth::check() ? Auth::user()->wishlists()->count() : 0;

    $premiumUpgradeUrl = \Illuminate\Support\Facades\Route::has('premium.upgrade')
        ? route('premium.upgrade')
        : route('home');

    $navigationMenus = \App\Models\NavigationMenu::query()
        ->with('category')
        ->active()
        ->ordered()
        ->get()
        ->filter(function ($menu) {
            if ($menu->destination_type === 'category') {
                return $menu->category && (bool) $menu->category->status;
            }

            return true;
        })
        ->values();

    $menuRouteMap = [
        'home' => 'home',
        'new' => 'new',
        'bestseller' => 'bestseller',
        'about' => 'about',
        'size-guide' => 'size-guide',
        'shipping' => 'shipping',
        'privacy' => 'privacy',
        'terms' => 'terms',
        'refund-policy' => 'refund-policy',
        'faq' => 'faq',
        'contact' => 'contact',
        'cuci-gudang' => 'cuci-gudang',
    ];

    // Route kategori pada proyek dapat memakai parameter {slug} atau {category}.
    $currentCategory = request()->route('slug') ?? request()->route('category');
    $currentCategorySlug = $currentCategory instanceof \App\Models\Category
        ? $currentCategory->slug
        : (is_string($currentCategory) ? $currentCategory : null);

    $isNewPage = request()->routeIs('new');
    $isBestsellerPage = request()->routeIs('bestseller');
    $isClearancePage = request()->routeIs('cuci-gudang') || request()->is('cuci-gudang');
    $isFlashSalePage = request()->is('flash-sale') || request()->is('flash-sale/*');

    $resolveNavigationMenuUrl = function ($menu) use ($menuRouteMap) {
        if ($menu->destination_type === 'category') {
            if (!$menu->category || !$menu->category->status
                || !\Illuminate\Support\Facades\Route::has('category.show')) {
                return null;
            }

            return route('category.show', $menu->category->slug);
        }

        if ($menu->destination_key === 'flash-sale') {
            return url('/flash-sale');
        }

        $routeName = $menuRouteMap[$menu->destination_key] ?? null;

        if (!$routeName || !\Illuminate\Support\Facades\Route::has($routeName)) {
            return null;
        }

        return route($routeName);
    };

    $isAgentUser = Auth::check() && Auth::user()->isAgen();
    $isPremiumUser = Auth::check() && Auth::user()->isPremium();
@endphp

{{-- =========================================================
     TOP BAR
========================================================= --}}
<div class="topbar-ibex">
    <div class="topbar-ibex-container">
        <span class="topbar-ibex-text">
            Trial Error
        </span>

        @guest
            <a
                href="#"
                class="topbar-ibex-link"
                aria-disabled="true"
                tabindex="-1"
                onclick="return false;"
                style="cursor: not-allowed;"
                title="Pendaftaran sementara dinonaktifkan"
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
            @foreach ($navigationMenus as $navigationMenu)
                @php
                    $menuKey = $navigationMenu->menu_key;
                    $isClearanceMenu = in_array($menuKey, ['clearance', 'cuci-gudang'], true)
                        || $navigationMenu->destination_key === 'cuci-gudang';
                    $isFlashSaleMenu = in_array($menuKey, ['flash_sale', 'flash-sale'], true)
                        || $navigationMenu->destination_key === 'flash-sale';

                    if ($isAgentUser && ($isClearanceMenu || $isFlashSaleMenu)) {
                        continue;
                    }

                    $menuUrl = $resolveNavigationMenuUrl($navigationMenu);

                    if (!$menuUrl) {
                        continue;
                    }

                    if ($isClearanceMenu && !Auth::check()) {
                        $menuUrl = route('login', ['redirect' => url()->full()]);
                    } elseif ($isFlashSaleMenu && !Auth::check()) {
                        $menuUrl = route('login', ['redirect' => url()->full()]);
                    } elseif ($isFlashSaleMenu && Auth::check() && !$isPremiumUser) {
                        $menuUrl = $premiumUpgradeUrl;
                    }

                    if ($isClearanceMenu) {
                        $isMenuActive = $isClearancePage;
                    } elseif ($isFlashSaleMenu) {
                        $isMenuActive = $isFlashSalePage;
                    } elseif ($navigationMenu->destination_type === 'category') {
                        $isMenuActive = request()->routeIs('category.show')
                            && $currentCategorySlug === $navigationMenu->category?->slug;
                    } elseif ($navigationMenu->destination_key === 'new') {
                        $isMenuActive = $isNewPage;
                    } elseif ($navigationMenu->destination_key === 'bestseller') {
                        $isMenuActive = $isBestsellerPage;
                    } else {
                        $isMenuActive = request()->url() === $menuUrl;
                    }

                    $menuClasses = 'navbar-ibex-link';
                    if ($isMenuActive) $menuClasses .= ' active';
                    if ($isClearanceMenu) $menuClasses .= ' navbar-ibex-clearance';
                    if ($isFlashSaleMenu) $menuClasses .= ' navbar-ibex-flash-sale';
                @endphp

                <li class="navbar-ibex-item {{ $isClearanceMenu ? 'navbar-clearance-item' : '' }} {{ $isFlashSaleMenu ? 'navbar-flash-sale-item' : '' }}">
                    <a href="{{ $menuUrl }}" class="{{ $menuClasses }}">
                        @if ($isFlashSaleMenu)
                            <i class="fa-solid fa-bolt"></i>
                            <span>{{ mb_strtoupper($navigationMenu->label) }}</span>
                        @else
                            {{ mb_strtoupper($navigationMenu->label) }}
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- =================================================
             RIGHT ACTIONS
        ================================================== --}}
        <div class="navbar-ibex-actions">

            <form
    action="{{ route('product.search') }}"
    method="GET"
    class="navbar-ibex-search"
    role="search"
>
    <i class="fa-solid fa-magnifying-glass"></i>

    <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari produk..."
        class="navbar-ibex-search-input"
        autocomplete="off"
        aria-label="Cari produk"
    >
</form>

            {{-- =================================================
                 WISHLIST
            ================================================== --}}
            <a
                href="{{ route('wishlist.index') }}"
                class="navbar-ibex-icon navbar-wishlist-link"
                title="Daftar Keinginan"
                aria-label="Daftar Keinginan"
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
                    title="Keranjang Belanja"
                    aria-label="Keranjang Belanja"
                >
                    <i class="fa-solid fa-cart-shopping"></i>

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

                        {{-- MITRA --}}
                        <div class="member-dropdown-option">
                            <div class="member-dropdown-icon agent">
                                <i class="fa-solid fa-handshake"></i>
                            </div>

                            <div class="member-dropdown-content">
                                <strong>
                                    Mitra Premium
                                </strong>

                                <span>
                                    Harga khusus Mitra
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

                {{-- DAFTAR DESKTOP: TAMPIL, TETAPI NONAKTIF SEMENTARA --}}
                <a
                    href="#"
                    class="navbar-auth-register"
                    aria-disabled="true"
                    tabindex="-1"
                    onclick="return false;"
                    style="cursor: not-allowed;"
                    title="Pendaftaran sementara dinonaktifkan"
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
                        aria-expanded="false"
                        aria-controls="userDropdownMenu"
                    >
                        <i class="fa-regular fa-user"></i>

                        <span class="navbar-user-name">
                            {{ \Illuminate\Support\Str::limit(Auth::user()->name, 12) }}
                        </span>

                        <i class="fa-solid fa-chevron-down"></i>
                    </button>

                    <ul
                        class="navbar-ibex-dropdown-menu"
                        id="userDropdownMenu"
                        aria-labelledby="userDropdown"
                    >

                        {{-- PROFILE --}}
                        <li>
                            <a
                                href="{{ route('profile.edit') }}"
                                class="navbar-ibex-dropdown-item"
                            >
                                <i class="fa-regular fa-user"></i>

                                <span>
                                    Akun Saya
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
                                    Daftar Keinginan
                                </span>
                            </a>
                        </li>

                        {{-- PESANAN SAYA --}}
                        <li>
                            <a
                                href="{{ route('orders.index') }}"
                                class="navbar-ibex-dropdown-item"
                            >
                                <i class="fa-solid fa-receipt"></i>
                                <span>Pesanan Saya</span>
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

                       {{-- DASHBOARD MITRA --}}
@if(Auth::user()->isAgen())
    <li>
        <a
            href="{{ route('dashboard') }}"
            class="navbar-ibex-dropdown-item member-special"
        >
            <i class="fa-solid fa-crown"></i>

            <span>
                Dashboard Mitra
            </span>
        </a>
    </li>
@endif

                        {{-- CUCI GUDANG --}}
                        @if(Auth::user()->isPremium())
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
                                <div class="navbar-ibex-dropdown-item premium-status-indicator" aria-label="Status akun: Premium Aktif">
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
                                    href="{{ $premiumUpgradeUrl }}"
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
            @foreach ($navigationMenus as $navigationMenu)
                @php
                    $menuKey = $navigationMenu->menu_key;
                    $isClearanceMenu = in_array($menuKey, ['clearance', 'cuci-gudang'], true)
                        || $navigationMenu->destination_key === 'cuci-gudang';
                    $isFlashSaleMenu = in_array($menuKey, ['flash_sale', 'flash-sale'], true)
                        || $navigationMenu->destination_key === 'flash-sale';

                    if ($isAgentUser && ($isClearanceMenu || $isFlashSaleMenu)) {
                        continue;
                    }

                    $menuUrl = $resolveNavigationMenuUrl($navigationMenu);
                    if (!$menuUrl) continue;

                    if ($isClearanceMenu && !Auth::check()) {
                        $menuUrl = route('login', ['redirect' => url()->full()]);
                    } elseif ($isFlashSaleMenu && !Auth::check()) {
                        $menuUrl = route('login', ['redirect' => url()->full()]);
                    } elseif ($isFlashSaleMenu && Auth::check() && !$isPremiumUser) {
                        $menuUrl = $premiumUpgradeUrl;
                    }

                    if ($isClearanceMenu) {
                        $isMenuActive = $isClearancePage;
                    } elseif ($isFlashSaleMenu) {
                        $isMenuActive = $isFlashSalePage;
                    } elseif ($navigationMenu->destination_type === 'category') {
                        $isMenuActive = request()->routeIs('category.show')
                            && $currentCategorySlug === $navigationMenu->category?->slug;
                    } elseif ($navigationMenu->destination_key === 'new') {
                        $isMenuActive = $isNewPage;
                    } elseif ($navigationMenu->destination_key === 'bestseller') {
                        $isMenuActive = $isBestsellerPage;
                    } else {
                        $isMenuActive = request()->url() === $menuUrl;
                    }

                    $mobileMenuClasses = 'navbar-ibex-mobile-link';
                    if ($isMenuActive) $mobileMenuClasses .= ' active';
                    if ($isClearanceMenu) $mobileMenuClasses .= ' navbar-ibex-mobile-clearance';
                    if ($isFlashSaleMenu) $mobileMenuClasses .= ' navbar-ibex-mobile-flash-sale';
                @endphp

                <li>
                    <a href="{{ $menuUrl }}" class="{{ $mobileMenuClasses }}">
                        @if ($isFlashSaleMenu)
                            <i class="fa-solid fa-bolt"></i>
                        @endif
                        {{ mb_strtoupper($navigationMenu->label) }}
                    </a>
                </li>
            @endforeach

            {{-- CART MOBILE --}}
            <li>
                @auth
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
                                    Mitra Premium
                                </strong>

                                <small>
                                    Harga khusus Mitra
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

                {{-- DAFTAR MOBILE: TAMPIL, TETAPI NONAKTIF SEMENTARA --}}
                <li>
                    <a
                        href="#"
                        class="navbar-ibex-mobile-link"
                        aria-disabled="true"
                        tabindex="-1"
                        onclick="return false;"
                        style="cursor: not-allowed;"
                        title="Pendaftaran sementara dinonaktifkan"
                    >
                        Daftar
                    </a>
                </li>

            @else

                {{-- PROFILE --}}
                <li>
                    <a
                        href="{{ route('profile.edit') }}"
                        class="navbar-ibex-mobile-link"
                    >
                        <i class="fa-regular fa-user"></i>
                        Akun Saya
                    </a>
                </li>

                {{-- WISHLIST --}}
                <li>
                    <a
                        href="{{ route('wishlist.index') }}"
                        class="navbar-ibex-mobile-link"
                    >
                        <i class="fa-regular fa-heart"></i>
                        Daftar Keinginan
                    </a>
                </li>

                {{-- PESANAN SAYA --}}
                <li>
                    <a
                        href="{{ route('orders.index') }}"
                        class="navbar-ibex-mobile-link"
                    >
                        <i class="fa-solid fa-receipt"></i>
                        Pesanan Saya
                    </a>
                </li>

                {{-- DASHBOARD MITRA --}}
                @if(Auth::user()->isAgen())
                    <li>
                        <a
                            href="{{ route('dashboard') }}"
                            class="
                                navbar-ibex-mobile-link
                                mobile-special
                            "
                        >
                            <i class="fa-solid fa-crown"></i>
                            Dashboard Mitra
                        </a>
                    </li>
                @endif

                {{-- PREMIUM STATUS --}}
                @if(Auth::user()->isPremium())
                    <li>
                        <div
                            class="
                                navbar-ibex-mobile-link
                                premium-status-indicator
                            "
                            aria-label="Status akun: Premium Aktif"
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
                            href="{{ $premiumUpgradeUrl }}"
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
       JARAK CUCI GUDANG â†’ FLASH SALE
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
    .navbar-ibex-menu .navbar-ibex-flash-sale.active,
    .navbar-ibex-menu .navbar-ibex-flash-sale.active span,
    .navbar-ibex-menu .navbar-ibex-flash-sale.active i {
        background-color: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .navbar-ibex-menu .navbar-ibex-flash-sale:hover,
    .navbar-ibex-menu .navbar-ibex-flash-sale:hover span,
    .navbar-ibex-menu .navbar-ibex-flash-sale:hover i {
        color: #ffffff !important;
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
        border-color: #ef233c !important;
        color: #ffffff !important;
        opacity: 1 !important;
    }

    .navbar-ibex-mobile-flash-sale:hover span,
    .navbar-ibex-mobile-flash-sale:hover i,
    .navbar-ibex-mobile-flash-sale.active span,
    .navbar-ibex-mobile-flash-sale.active i {
        color: #ffffff !important;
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

    /* ---------------------------------------------------------
       CUCI GUDANG AKTIF — DESKTOP
       Menu menjadi merah ketika halaman /cuci-gudang dibuka.
    --------------------------------------------------------- */
    .navbar-ibex-menu .navbar-ibex-clearance.active,
    .navbar-ibex-menu .navbar-ibex-clearance.active span,
    .navbar-ibex-menu .navbar-ibex-clearance.active i {
        background-color: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .navbar-ibex-menu .navbar-ibex-clearance:hover,
    .navbar-ibex-menu .navbar-ibex-clearance:hover span,
    .navbar-ibex-menu .navbar-ibex-clearance:hover i {
        background-color: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
    }

    /* ---------------------------------------------------------
       CUCI GUDANG AKTIF — MOBILE
    --------------------------------------------------------- */
    .navbar-ibex-mobile-clearance.active,
    .navbar-ibex-mobile-clearance.active span,
    .navbar-ibex-mobile-clearance.active i {
        background-color: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    .navbar-ibex-mobile-clearance:hover,
    .navbar-ibex-mobile-clearance:hover span,
    .navbar-ibex-mobile-clearance:hover i {
        background-color: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
    }

    /* FIX KONTRAS MENU CUCI GUDANG AKTIF */
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active,
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active:link,
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active:visited,
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active:hover,
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active:focus {
        background: #ef233c !important;
        background-color: #ef233c !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        border-color: #ef233c !important;
        opacity: 1 !important;
    }

    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active *,
    .navbar-ibex-menu li.navbar-clearance-item > a.navbar-ibex-clearance.active:hover * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    .navbar-ibex-mobile-clearance.active,
    .navbar-ibex-mobile-clearance.active:hover,
    .navbar-ibex-mobile-clearance.active:focus {
        background: #ef233c !important;
        background-color: #ef233c !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        border-color: #ef233c !important;
        opacity: 1 !important;
    }

    .navbar-ibex-mobile-clearance.active *,
    .navbar-ibex-mobile-clearance.active:hover * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }

    /* PREMIUM AKTIF: penanda status akun, bukan tautan */
    .premium-status-indicator,
    .premium-status-indicator:hover,
    .premium-status-indicator:focus,
    .premium-status-indicator:active {
        cursor: default !important;
        pointer-events: none !important;
        text-decoration: none !important;
        transition: none !important;
        transform: none !important;
        filter: none !important;
        box-shadow: none !important;
        opacity: 1 !important;
    }

    .navbar-ibex-dropdown-item.premium-status-indicator,
    .navbar-ibex-dropdown-item.premium-status-indicator:hover,
    .navbar-ibex-mobile-link.premium-status-indicator,
    .navbar-ibex-mobile-link.premium-status-indicator:hover {
        color: #c90019 !important;
        background: #f5f5f5 !important;
    }

    .premium-status-indicator i {
        color: #c90019 !important;
    }

    /* ---------------------------------------------------------
       PERAPIAN MENU MOBILE: FLASH SALE, PREMIUM, DAN LOGOUT
       Hanya mengatur tampilan; route dan hak akses tetap sama.
    --------------------------------------------------------- */
    .navbar-ibex-mobile-menu > li {
        min-width: 0;
    }

    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 9px !important;
        width: calc(100% - 24px) !important;
        min-height: 44px !important;
        margin: 6px 12px 8px !important;
        padding: 11px 16px !important;
        box-sizing: border-box !important;
        border: 1px solid #ef233c !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #ef233c !important;
        font-family: inherit;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        letter-spacing: .25px;
        text-align: center !important;
        text-decoration: none !important;
        white-space: nowrap;
    }

    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale i {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        flex: 0 0 16px;
        width: 16px;
        margin: 0 !important;
        color: #ef233c !important;
        font-size: 14px !important;
        line-height: 1 !important;
    }

    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale:hover,
    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale:focus-visible,
    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale.active {
        background: #ef233c !important;
        border-color: #ef233c !important;
        color: #ffffff !important;
        outline: none;
    }

    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale:hover i,
    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale:focus-visible i,
    .navbar-ibex-mobile-menu li > .navbar-ibex-mobile-flash-sale.active i {
        color: #ffffff !important;
    }

    .navbar-ibex-mobile-menu .premium-status-indicator {
        display: flex !important;
        align-items: center;
        gap: 9px;
        width: calc(100% - 24px);
        min-height: 42px;
        margin: 4px 12px;
        padding: 10px 14px !important;
        box-sizing: border-box;
        border: 1px solid #eeeeee;
        border-radius: 7px;
        background: #f7f7f7 !important;
        color: #c90019 !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
    }

    .navbar-ibex-mobile-menu .premium-status-indicator i {
        flex: 0 0 16px;
        width: 16px;
        color: #c90019 !important;
        text-align: center;
        font-size: 14px;
    }

    .navbar-ibex-mobile-menu form {
        width: 100%;
        margin: 0;
    }

    .navbar-ibex-mobile-menu .mobile-logout {
        display: flex !important;
        align-items: center;
        justify-content: flex-start;
        gap: 9px;
        width: calc(100% - 24px);
        min-height: 42px;
        margin: 4px 12px 10px;
        padding: 10px 14px !important;
        border: 1px solid #ef233c !important;
        border-radius: 7px;
        background: #ffffff !important;
        color: #ef233c !important;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        text-align: left;
        cursor: pointer;
        box-sizing: border-box;
        appearance: none;
        -webkit-appearance: none;
        box-shadow: none !important;
    }

    .navbar-ibex-mobile-menu .mobile-logout i {
        flex: 0 0 16px;
        width: 16px;
        color: #ef233c !important;
        text-align: center;
        font-size: 14px;
    }

    .navbar-ibex-mobile-menu .mobile-logout:hover,
    .navbar-ibex-mobile-menu .mobile-logout:focus-visible {
        background: #ef233c !important;
        color: #ffffff !important;
        outline: none;
    }

    .navbar-ibex-mobile-menu .mobile-logout:hover i,
    .navbar-ibex-mobile-menu .mobile-logout:focus-visible i {
        color: #ffffff !important;
    }

    .navbar-ibex-dropdown-menu .logout-item {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        border: 0;
        background: transparent;
        color: #ef233c;
        font: inherit;
        text-align: left;
        cursor: pointer;
    }

    .navbar-ibex-dropdown-menu .logout-item:hover,
    .navbar-ibex-dropdown-menu .logout-item:focus-visible {
        background: #fff1f2;
        color: #c90019;
        outline: none;
    }

</style>

{{-- =========================================================
     USER DROPDOWN INTERACTION
     Klik tombol akun untuk membuka/menutup menu.
========================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdownButton = document.getElementById('userDropdown');
    const dropdownMenu = document.getElementById('userDropdownMenu');

    if (!dropdownButton || !dropdownMenu) {
        return;
    }

    function openDropdown() {
        dropdownMenu.classList.add('show');
        dropdownButton.setAttribute('aria-expanded', 'true');
    }

    function closeDropdown() {
        dropdownMenu.classList.remove('show');
        dropdownButton.setAttribute('aria-expanded', 'false');
    }

    dropdownButton.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();

        if (dropdownMenu.classList.contains('show')) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });

    dropdownMenu.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function (event) {
        if (
            !dropdownButton.contains(event.target) &&
            !dropdownMenu.contains(event.target)
        ) {
            closeDropdown();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdown();
            dropdownButton.focus();
        }
    });
});
</script>
