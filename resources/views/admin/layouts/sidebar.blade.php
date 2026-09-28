<aside class="ibex-sidebar">

    {{-- =====================================================
         LOGO
    ====================================================== --}}
    <div class="sidebar-logo">

        <div class="logo-box">
            IBEX
        </div>

        <div class="logo-text">
            <strong>IBEX</strong>
            <span>Rainwear</span>
        </div>

    </div>


    {{-- =====================================================
         USER INFO
    ====================================================== --}}
    <div class="sidebar-user">

        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

        <div class="user-info">

            <strong>
                {{ auth()->user()->name }}
            </strong>

            <span>
                {{ auth()->user()->role === 'super_admin'
                    ? 'Super Admin'
                    : 'Admin'
                }}
            </span>

        </div>

    </div>


    {{-- =====================================================
         MENU
    ====================================================== --}}
    <nav class="sidebar-menu">


        {{-- =================================================
             DASHBOARD
        ================================================== --}}
        <a
            href="{{ route('admin.dashboard') }}"
            class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
        >
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>


        {{-- =================================================
             SUPER ADMIN
        ================================================== --}}
        @if(auth()->user()->role === 'super_admin')

            <div class="sidebar-title">
                MANAGEMENT
            </div>


            {{-- BANNER --}}
            <a
                href="{{ route('admin.banners.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"
            >
                <i class="bi bi-images"></i>
                <span>Banner</span>
            </a>


            {{-- FAQ --}}
            <a
                href="{{ route('admin.faqs.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"
            >
                <i class="bi bi-question-circle"></i>
                <span>FAQ</span>
            </a>


            {{-- INFORMATION --}}
            <a
                href="{{ route('admin.information.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.information.*') ? 'active' : '' }}"
            >
                <i class="bi bi-info-circle"></i>
                <span>Information</span>
            </a>


            {{-- CUSTOMER --}}
            <a
                href="{{ route('admin.customers.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
            >
                <i class="bi bi-people"></i>
                <span>Customer</span>
            </a>


            {{-- AGENT --}}
            <a
                href="{{ route('admin.agents.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}"
            >
                <i class="bi bi-person-badge"></i>
                <span>Agent</span>
            </a>


            {{-- ADMIN --}}
            <a
                href="{{ route('admin.admins.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}"
            >
                <i class="bi bi-shield-lock"></i>
                <span>Admin</span>
            </a>


            {{-- =================================================
                 STORE MANAGEMENT
            ================================================== --}}
            <div class="sidebar-title">
                STORE MANAGEMENT
            </div>


            {{-- PRODUCTS --}}
            <a
                href="{{ route('admin.products.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>


            {{-- CATEGORIES --}}
            <a
                href="{{ route('admin.categories.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            >
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>


            {{-- ORDERS --}}
            <a
                href="{{ route('admin.orders.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
            >
                <i class="bi bi-cart-check"></i>
                <span>Orders</span>
            </a>


            {{-- CONTACT --}}
            <a
                href="{{ route('admin.contacts.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
            >
                <i class="bi bi-envelope"></i>
                <span>Contact</span>
            </a>

        @endif

        {{-- =================================================
            ADMIN BIASA
        ================================================== --}}
        @if(auth()->user()->role === 'admin')

            <div class="sidebar-title">
                STORE MANAGEMENT
            </div>

            {{-- PRODUCTS --}}
            <a
                href="{{ route('admin.products.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>

            {{-- CATEGORIES --}}
            <a
                href="{{ route('admin.categories.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            >
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>

            {{-- ORDERS --}}
            <a
                href="{{ route('admin.orders.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
            >
                <i class="bi bi-cart-check"></i>
                <span>Orders</span>
            </a>

            {{-- CONTACT --}}
            <a
                href="{{ route('admin.contacts.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
            >
                <i class="bi bi-envelope"></i>
                <span>Contact</span>
            </a>

        @endif

        {{-- =================================================
             LOGOUT
        ================================================== --}}
        <div class="sidebar-divider"></div>

        <form
            method="POST"
            action="{{ route('logout') }}"
        >
            @csrf

            <button
                type="submit"
                class="sidebar-link sidebar-logout"
            >
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>

        </form>

    </nav>

</aside>


<style>

.ibex-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 238px;
    height: 100vh;
    background: #111111;
    color: #ffffff;
    z-index: 1000;
    overflow-y: auto;
}

.sidebar-logo {
    height: 80px;
    display: flex;
    align-items: center;
    padding: 0 22px;
    border-bottom: 1px solid rgba(255,255,255,.08);
}

.logo-box {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e30613;
    color: #ffffff;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 700;
}

.logo-text {
    display: flex;
    flex-direction: column;
    margin-left: 12px;
}

.logo-text strong {
    font-size: 17px;
}

.logo-text span {
    color: #999;
    font-size: 11px;
}

.sidebar-user {
    display: flex;
    align-items: center;
    padding: 20px 18px;
    border-bottom: 1px solid rgba(255,255,255,.08);
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e30613;
    color: white;
    font-weight: 600;
}

.user-info {
    margin-left: 10px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.user-info strong {
    font-size: 12px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-info span {
    margin-top: 3px;
    color: #999;
    font-size: 10px;
    text-transform: uppercase;
}

.sidebar-menu {
    padding: 18px 12px;
}

.sidebar-title {
    padding: 16px 12px 8px;
    color: #777;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1px;
}

.sidebar-link {
    width: 100%;
    display: flex;
    align-items: center;
    padding: 11px 13px;
    margin-bottom: 4px;
    border-radius: 8px;
    color: #bdbdbd;
    font-size: 13px;
    transition: .2s;
    border: 0;
    background: transparent;
    text-align: left;
}

.sidebar-link i {
    width: 22px;
    font-size: 15px;
}

.sidebar-link:hover {
    background: #202020;
    color: #ffffff;
}

.sidebar-link.active {
    background: #e30613;
    color: #ffffff;
}

.sidebar-divider {
    height: 1px;
    background: rgba(255,255,255,.08);
    margin: 15px 5px;
}

.sidebar-logout {
    cursor: pointer;
}

</style>