<aside class="admin-sidebar">

    @php
        /*
         * Admin menggunakan guard terpisah dari customer/member.
         * Semua identitas dan pengecekan role sidebar menggunakan guard admin.
         */
        $adminUser = auth('admin')->user();

        $isSuperAdmin = $adminUser
            && $adminUser->role === 'super_admin';

        $canManageStore = $adminUser
            && in_array($adminUser->role, ['admin', 'super_admin'], true);
    @endphp

    {{-- LOGO --}}
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-link">
            <div class="sidebar-logo">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="IBEX"
                    onerror="this.style.display='none';"
                >
                <span class="sidebar-logo-fallback">IB</span>
            </div>

            <div class="sidebar-brand-text">
                <strong>IBEX</strong>
                <span>Rainwear Admin</span>
            </div>
        </a>
    </div>

    {{-- USER PROFILE --}}
    @if ($adminUser)
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr($adminUser->name ?? 'A', 0, 1)) }}
            </div>

            <div class="sidebar-user-info">
                <strong>{{ $adminUser->name }}</strong>
                <span>{{ str_replace('_', ' ', $adminUser->role ?? 'admin') }}</span>
            </div>
        </div>
    @endif

    {{-- NAVIGATION --}}
    <nav class="sidebar-nav">

        {{-- DASHBOARD --}}
        @if (Route::has('admin.dashboard'))
            <a
                href="{{ route('admin.dashboard') }}"
                class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
            >
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
        @endif

        {{-- MANAGEMENT --}}
        <div class="sidebar-section-title">Management</div>

        {{-- HOMEPAGE --}}
        @if (Route::has('admin.homepage.index'))
            <a
                href="{{ route('admin.homepage.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.homepage.*') ? 'active' : '' }}"
            >
                <i class="bi bi-layout-text-window-reverse"></i>
                <span>Homepage</span>
            </a>
        @endif

        {{-- SUPER ADMIN ONLY --}}
        @if ($isSuperAdmin)

            <div class="sidebar-section-title">Super Admin</div>

            {{-- BANNER --}}
            @if (Route::has('admin.banners.index'))
                <a
                    href="{{ route('admin.banners.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-images"></i>
                    <span>Banner</span>
                </a>
            @endif

            {{-- MEMBER SLIDER --}}
            @if (Route::has('admin.member-sliders.index'))
                <a
                    href="{{ route('admin.member-sliders.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.member-sliders.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-images"></i>
                    <span>Member Slider</span>
                </a>
            @endif

            {{-- FAQ --}}
            @if (Route::has('admin.faqs.index'))
                <a
                    href="{{ route('admin.faqs.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-question-circle"></i>
                    <span>FAQ</span>
                </a>
            @endif

            {{-- FOOTER SETTINGS --}}
            @if (Route::has('admin.footer-settings.edit'))
                <a
                    href="{{ route('admin.footer-settings.edit') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.footer-settings.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-layout-text-window-reverse"></i>
                    <span>Pengaturan Footer</span>
                </a>
            @endif

            {{-- PREMIUM SETTINGS --}}
            @if (Route::has('admin.premium-settings.edit'))
                <a
                    href="{{ route('admin.premium-settings.edit') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.premium-settings.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-gem"></i>
                    <span>Pengaturan Premium</span>
                </a>
            @endif

            {{-- WEBSITE INFORMATION PAGES --}}
            @if (Route::has('admin.information-pages.index'))
                <a
                    href="{{ route('admin.information-pages.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.information-pages.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-file-earmark-richtext"></i>
                    <span>Isi Halaman Website</span>
                </a>
            @endif

            {{-- MANAJEMEN MENU --}}
            @if (Route::has('admin.navigation-menus.index'))
                <a
                    href="{{ route('admin.navigation-menus.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.navigation-menus.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-list-ul"></i>
                    <span>Manajemen Menu</span>
                </a>
            @endif


            {{-- CUSTOMERS --}}
            @if (Route::has('admin.customers.index'))
                <a
                    href="{{ route('admin.customers.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-people"></i>
                    <span>Customer</span>
                </a>
            @endif

            {{-- AGENTS --}}
            @if (Route::has('admin.agents.index'))
                <a
                    href="{{ route('admin.agents.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.agents.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-person-badge"></i>
                    <span>Mitra</span>
                </a>
            @endif

            {{-- ADMIN MANAGEMENT --}}
            @if (Route::has('admin.admins.index'))
                <a
                    href="{{ route('admin.admins.index') }}"
                    class="admin-nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}"
                >
                    <i class="bi bi-shield-lock"></i>
                    <span>Admin</span>
                </a>
            @endif

        @endif

        {{-- STORE MANAGEMENT --}}
        <div class="sidebar-section-title">Store Management</div>

        {{-- AGENT DISCOUNTS --}}
        @if ($canManageStore && Route::has('admin.agent-discounts.index'))
            <a
                href="{{ route('admin.agent-discounts.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.agent-discounts.*') ? 'active' : '' }}"
            >
                <i class="bi bi-percent"></i>
                <span>Diskon Mitra</span>
            </a>
        @endif

        {{-- PRODUCTS --}}
        @if (Route::has('admin.products.index'))
            <a
                href="{{ route('admin.products.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.archived') ? 'active' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Products</span>
            </a>
        @endif

        {{-- ARSIP PRODUK --}}
        @if (Route::has('admin.products.archived'))
            <a
                href="{{ route('admin.products.archived') }}"
                class="admin-nav-link {{ request()->routeIs('admin.products.archived') ? 'active' : '' }}"
            >
                <i class="bi bi-archive"></i>
                <span>Arsip Produk</span>
            </a>
        @endif

        {{-- CATEGORIES --}}
        @if (Route::has('admin.categories.index'))
            <a
                href="{{ route('admin.categories.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
            >
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>
        @endif

        {{-- ORDERS --}}
        @if (Route::has('admin.orders.index'))
            <a
                href="{{ route('admin.orders.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
            >
                <i class="bi bi-cart-check"></i>
                <span>Orders</span>
                <span
                    id="adminOrderNotificationBadge"
                    class="admin-order-notification-badge"
                    hidden
                    aria-label="Pesanan baru belum dibaca"
                >0</span>
            </a>
        @endif

        {{-- CUSTOMER FOLLOW UPS --}}
        @if ($canManageStore && Route::has('admin.customer-follow-ups.index'))
            <a
                href="{{ route('admin.customer-follow-ups.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.customer-follow-ups.*') ? 'active' : '' }}"
            >
                <i class="bi bi-headset"></i>
                <span>Tindak Lanjut CS</span>
            </a>
        @endif

        {{-- MEMBERS --}}
        @if (Route::has('admin.members.index'))
            <a
                href="{{ route('admin.members.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}"
            >
                <i class="bi bi-person-vcard"></i>
                <span>Members</span>
            </a>
        @endif

        {{-- AGENT STOCK --}}
        @if ($canManageStore && Route::has('admin.agent-stocks.index'))
            <a
                href="{{ route('admin.agent-stocks.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.agent-stocks.*') ? 'active' : '' }}"
            >
                <i class="bi bi-box-seam"></i>
                <span>Stok Mitra</span>
            </a>
        @endif

        {{-- CONTACT --}}
        @if (Route::has('admin.contacts.index'))
            <a
                href="{{ route('admin.contacts.index') }}"
                class="admin-nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"
            >
                <i class="bi bi-envelope"></i>
                <span>Contact</span>
            </a>
        @endif

    </nav>

    {{-- LOGOUT ADMIN --}}
    <div class="sidebar-footer">
        @if (Route::has('admin.logout'))
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf

                <button type="submit" class="admin-nav-link admin-logout-button">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        @endif
    </div>

</aside>
