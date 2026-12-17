<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\FAQ;
use App\Models\InformationPage;

/*
|--------------------------------------------------------------------------
| FRONTEND CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransPaymentController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FlashSaleController;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\AgentDiscountController;
use App\Http\Controllers\Admin\AgentStockController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\InformationPageController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MemberSliderController;
use App\Http\Controllers\Admin\NavigationMenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\OrderNotificationController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | FRONTEND LOGIN
    |--------------------------------------------------------------------------
    */

    Route::get('/login', [
        LoginController::class,
        'showLoginForm',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'login',
    ])->name('login.store');


    /*
    |--------------------------------------------------------------------------
    | REGISTER
    |--------------------------------------------------------------------------
    */

    Route::get('/register', [
        RegisterController::class,
        'showRegistrationForm',
    ])->name('register');

    Route::post('/register', [
        RegisterController::class,
        'register',
    ])->name('register.store');


    /*
    |--------------------------------------------------------------------------
    | GOOGLE LOGIN
    |--------------------------------------------------------------------------
    */

    Route::get('/auth/google', [
        GoogleController::class,
        'redirect',
    ])->name('google.redirect');

    Route::get('/auth/google/callback', [
        GoogleController::class,
        'callback',
    ])->name('google.callback');

});


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login/admin', [
    LoginController::class,
    'showAdminLoginForm',
])->name('admin.login');

Route::post('/login/admin', [
    LoginController::class,
    'adminLogin',
])->name('admin.login.store');


/*
|--------------------------------------------------------------------------
| HOME FRONTEND
|--------------------------------------------------------------------------
*/

Route::get('/', [HomepageController::class, 'home'])->name('home');


/*
|--------------------------------------------------------------------------
| PRODUCT DETAIL FRONTEND
|--------------------------------------------------------------------------
|
| FRONTEND MENGGUNAKAN SLUG
|
| Contoh:
| /product/jas-hujan-ponco-lengan-celana-modern
|
*/


/*
|--------------------------------------------------------------------------
| PENCARIAN PRODUK
|--------------------------------------------------------------------------
*/

Route::get('/search', function (Request $request) {

    $keyword = trim((string) $request->query('q', ''));

    $products = Product::query()
        ->active()
        ->when($keyword !== '', function ($query) use ($keyword) {
            $query->where(function ($search) use ($keyword) {
                $search->where('name', 'like', '%' . $keyword . '%')
                    ->orWhere('sku', 'like', '%' . $keyword . '%');
            });
        })
        ->latest('id')
        ->paginate(12)
        ->withQueryString();

    return view('product.search', compact('keyword', 'products'));

})->name('product.search');


Route::get('/product/{product:slug}', [
    ProductController::class,
    'show',
])->name('product.detail');


/*
|--------------------------------------------------------------------------
| CATEGORY FRONTEND
|--------------------------------------------------------------------------
*/


// CATEGORY FRONTEND - ROUTE UTAMA
Route::get('/kategori/{slug}', function ($slug) {

    $category = Category::query()
        ->where('slug', $slug)
        ->where('status', true)
        ->firstOrFail();

    $sort = request()->query('sort', 'latest');
    $allowedSorts = ['latest', 'name', 'price_low', 'price_high'];

    if (!in_array($sort, $allowedSorts, true)) {
        $sort = 'latest';
    }

    // Tentukan kolom harga sesuai jenis akun.
    $user = auth()->user();
    $priceColumn = 'price';

    if ($user && $user->isAgen()) {
        $priceColumn = 'agent_price';
    } elseif ($user && $user->isPremium()) {
        $priceColumn = 'premium_price';
    }

    $productsQuery = Product::query()
        ->active()
        ->where('category_id', $category->id)
        ->with('agentStocks');

    switch ($sort) {
        case 'name':
            $productsQuery
                ->orderBy('name', 'asc')
                ->orderBy('id', 'asc');
            break;

        case 'price_low':
            $productsQuery
                ->orderByRaw(
                    "CASE WHEN {$priceColumn} IS NULL OR {$priceColumn} <= 0 THEN 1 ELSE 0 END ASC"
                )
                ->orderBy($priceColumn, 'asc')
                ->orderBy('id', 'asc');
            break;

        case 'price_high':
            $productsQuery
                ->orderByRaw(
                    "CASE WHEN {$priceColumn} IS NULL OR {$priceColumn} <= 0 THEN 1 ELSE 0 END ASC"
                )
                ->orderBy($priceColumn, 'desc')
                ->orderBy('id', 'desc');
            break;

        default:
            $productsQuery
                ->latest('created_at')
                ->orderByDesc('id');
            break;
    }

    $products = $productsQuery
        ->paginate(12)
        ->withQueryString();

    // Prioritaskan banner khusus kategori berdasarkan slug.
    $pageBanners = Banner::active()
        ->where('target_page', 'category:' . $category->slug)
        ->ordered()
        ->get();

    // Jika belum ada banner khusus, gunakan banner kategori umum.
    if ($pageBanners->isEmpty()) {
        $pageBanners = Banner::active()
            ->where('target_page', 'category')
            ->ordered()
            ->get();
    }

    return view('category.show', compact(
        'category',
        'products',
        'pageBanners'
    ));

})->name('category.show');
// Kompatibilitas URL kategori lama
Route::get('/category/{slug}', function ($slug) {
    return redirect()->route(
        'category.show',
        array_merge(['slug' => $slug], request()->query())
    );
})->name('category.redirect');


/*
|--------------------------------------------------------------------------
| NEW COLLECTION
|--------------------------------------------------------------------------
*/

Route::get('/new', function () {
    return view('new.index');
})->name('new');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('home');

})->middleware('auth')->name('logout');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | ORDER HISTORY
    |--------------------------------------------------------------------------
    */

    Route::get('/orders', [
        OrderHistoryController::class,
        'index',
    ])->name('orders.index');

    // Kompatibilitas URL lama untuk menu Pesanan Saya.
    Route::get('/pesanan-saya', function () {
        return redirect()->route('orders.index');
    })->name('pesanan-saya');


    Route::get('/orders/{order}', [
        OrderHistoryController::class,
        'show',
    ])
        ->whereNumber('order')
        ->name('orders.show');

    Route::post('/orders/{order}/cancel', [
        OrderHistoryController::class,
        'cancel',
    ])
        ->whereNumber('order')
        ->name('orders.cancel');

    Route::post('/orders/{order}/confirm-received', [
        OrderHistoryController::class,
        'confirmReceived',
    ])
        ->whereNumber('order')
        ->name('orders.confirm-received');


    /*
    |--------------------------------------------------------------------------
    | PRODUCT REVIEWS
    |--------------------------------------------------------------------------
    | Ulasan dikirim oleh pemilik pesanan melalui ReviewController.
    */

    Route::post('/orders/{order}/products/{product}/reviews', [
        ReviewController::class,
        'store',
    ])
        ->whereNumber('order')
        ->whereNumber('product')
        ->name('reviews.store');


    /*
    |--------------------------------------------------------------------------
    | PREMIUM
    |--------------------------------------------------------------------------
    */

    Route::get('/premium/upgrade', [
        PremiumController::class,
        'show',
    ])->name('premium.upgrade');

    // Membuat atau melanjutkan transaksi pembayaran Premium melalui Midtrans.
    Route::post('/premium/upgrade/payment', [
        PremiumController::class,
        'createPayment',
    ])->name('premium.upgrade.payment');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile/autosave', [
        ProfileController::class,
        'autosave',
    ])->name('profile.autosave');

    Route::put('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::put('/profile/password', [
        ProfileController::class,
        'updatePassword',
    ])->name('profile.password.update');


    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | AGENT PERSONAL STOCK
    |--------------------------------------------------------------------------
    |
    | Halaman stok pribadi milik Agen yang sedang login.
    | Berbeda dengan stok bersama yang dikelola Admin.
    |
    */

    Route::get('/agent/stocks', [
        DashboardController::class,
        'agentStocks',
    ])->name('agent.stocks.index');


    /*
    |--------------------------------------------------------------------------
    | WISHLIST
    |--------------------------------------------------------------------------
    |
    | FRONTEND MENGGUNAKAN SLUG
    |
    */

    Route::get('/wishlist', [
        WishlistController::class,
        'index',
    ])->name('wishlist.index');

    Route::post('/wishlist/{product:slug}/toggle', [
        WishlistController::class,
        'toggle',
    ])->name('wishlist.toggle');

    Route::delete('/wishlist/{product:slug}', [
        WishlistController::class,
        'destroy',
    ])->name('wishlist.destroy');


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    |
    | FRONTEND MENGGUNAKAN SLUG
    |
    */

    Route::get('/cart', [
        CartController::class,
        'index',
    ])->name('cart.index');

    Route::post('/cart/{product:slug}', [
        CartController::class,
        'add',
    ])->name('cart.add');

    Route::put('/cart/{cart}', [
        CartController::class,
        'update',
    ])->name('cart.update');

    Route::delete('/cart/{cart}', [
        CartController::class,
        'remove',
    ])->name('cart.remove');

    Route::delete('/cart', [
        CartController::class,
        'clear',
    ])->name('cart.clear');


        /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout', [
        CheckoutController::class,
        'index',
    ])->name('checkout.index');

    Route::post('/checkout', [
        CheckoutController::class,
        'store',
    ])->name('checkout.store');


    /*
    |--------------------------------------------------------------------------
    | FLASH SALE
    |--------------------------------------------------------------------------
    | Hanya Member Premium aktif. Controller juga memeriksa isPremium().
    */

    Route::get('/flash-sale', [
        FlashSaleController::class,
        'index',
    ])->name('flash-sale.index');


    /*
    |--------------------------------------------------------------------------
    | MIDTRANS PAYMENT PAGE
    |--------------------------------------------------------------------------
    | Halaman pembayaran Snap hanya dapat diakses pemilik pesanan.
    */

    Route::get('/payment/midtrans/{order}', [
        MidtransPaymentController::class,
        'show',
    ])
        ->whereNumber('order')
        ->name('midtrans.payment.show');

      
/*
|--------------------------------------------------------------------------
| CUCI GUDANG
|--------------------------------------------------------------------------
| Hanya Member Premium aktif yang dapat mengakses halaman ini.
| Produk harus aktif, clearance aktif, memiliki harga dan stok tersedia.
| Banner diambil dari Admin Banner.
*/

Route::get('/cuci-gudang', function (Request $request) {

    $user = $request->user('web');

    // isPremium() memeriksa role customer, membership aktif,
    // pembayaran lunas, dan masa Premium belum kedaluwarsa.
    if (!$user || !$user->isPremium()) {
        return redirect()
            ->route('premium.upgrade')
            ->with(
                'warning',
                'Cuci Gudang hanya tersedia untuk Member Premium aktif. Silakan upgrade atau aktifkan kembali Premium.'
            );
    }

    $products = Product::query()
        ->where('status', true)
        ->where('clearance_active', true)
        ->whereNotNull('clearance_price')
        ->where('clearance_stock', '>', 0)
        ->orderByDesc('updated_at')
        ->get();

    $banner = Banner::query()
        ->where('target_page', 'cuci-gudang')
        ->where('type', 'hero')
        ->where('status', true)
        ->orderBy('sort_order')
        ->orderBy('id')
        ->first();

    return view('cuci-gudang', [
        'products' => $products,
        'banner' => $banner,
    ]);

})->name('cuci-gudang');

});


/*
|--------------------------------------------------------------------------
| PUBLIC INFORMATION PAGES
|--------------------------------------------------------------------------
*/

// Tentang Kami: data halaman dikelola melalui dashboard admin.
Route::get('/about', function () {
    $aboutInformation = InformationPage::query()
        ->active()
        ->where('slug', 'about')
        ->first();

    return view('pages.about', compact('aboutInformation'));
})->name('about');

// Panduan ukuran dan pengiriman menggunakan template informasi yang sama.
Route::get('/size-guide', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'size-guide')
        ->first();

    return view('pages.information', compact('information'));
})->name('size-guide');

Route::get('/shipping', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'shipping')
        ->first();

    return view('pages.information', compact('information'));
})->name('shipping');

// Kebijakan privasi dan syarat ketentuan memiliki Blade masing-masing.
Route::get('/privacy', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'privacy')
        ->first();

    return view('pages.privacy', compact('information'));
})->name('privacy');

Route::get('/terms', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'terms')
        ->first();

    return view('pages.terms', compact('information'));
})->name('terms');

// Kebijakan pengembalian: konten diambil dari CMS.
Route::get('/refund-policy', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'refund-policy')
        ->first();

    return view('pages.refund-policy', compact('information'));
})->name('refund-policy');

// Kebijakan Cookie IBEX Rainwear.
Route::get('/cookie-policy', function () {
    $information = InformationPage::query()
        ->active()
        ->where('slug', 'cookie-policy')
        ->first();

    return view('pages.cookie-policy', compact('information'));
})->name('cookie-policy');

// FAQ publik hanya menampilkan FAQ aktif dari database.
Route::get('/faq', function () {
    $faqs = FAQ::query()
        ->active()
        ->get();

    return view('pages.faq', compact('faqs'));
})->name('faq');

// Halaman kontak tetap menggunakan view yang sudah ada.
// Form submission POST /contact tetap didefinisikan di bawah.
Route::view('/contact', 'pages.contact')
    ->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN BACKEND
|--------------------------------------------------------------------------
*/

Route::middleware([
    'admin',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMIN LOGOUT
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [
            LoginController::class,
            'adminLogout',
        ])->name('logout');


        /*
        |--------------------------------------------------------------------------
        | STOK BERSAMA AGEN
        |--------------------------------------------------------------------------
        | Dapat diakses Admin dan Super Admin.
        */

        Route::get('/agent-stocks', [
            AgentStockController::class,
            'index',
        ])->name('agent-stocks.index');

        Route::put('/agent-stocks', [
            AgentStockController::class,
            'update',
        ])->name('agent-stocks.update');


        /*
        |--------------------------------------------------------------------------
        | DISKON AGEN
        |--------------------------------------------------------------------------
        | Dapat diakses Admin dan Super Admin.
        */

        Route::get('/agent-discounts', [
            AgentDiscountController::class,
            'index',
        ])->name('agent-discounts.index');

        Route::put('/agent-discounts/{agent}', [
            AgentDiscountController::class,
            'update',
        ])->name('agent-discounts.update');


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | HOMEPAGE
        |--------------------------------------------------------------------------
        */

        Route::get('/homepage', [
            HomepageController::class,
            'index',
        ])->name('homepage.index');

        Route::put('/homepage', [
            HomepageController::class,
            'update',
        ])->name('homepage.update');


        /*
        |--------------------------------------------------------------------------
        | ORDERS
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', [
            OrderNotificationController::class,
            'index',
        ])->name('notifications.index');

        Route::post('/notifications/{notification}/read', [
            OrderNotificationController::class,
            'markAsRead',
        ])->name('notifications.read');


        // Export harus didefinisikan sebelum resource agar tidak tertangkap
        // sebagai parameter {order} pada route admin.orders.show.

        Route::get('/orders/export', [
            OrderController::class,
            'export',
        ])->name('orders.export');

        // Update status pesanan dan pengiriman.
        Route::patch('/orders/{order}/status', [
            OrderController::class,
            'updateStatus',
        ])->name('orders.status');

        // Update status pembayaran secara terpisah dari status pesanan.
        Route::patch('/orders/{order}/payment-status', [
            OrderController::class,
            'updatePayment',
        ])->name('orders.payment-status');

        Route::resource(
            'orders',
            OrderController::class
        );


        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        |
        | ADMIN PRODUCT MENGGUNAKAN ID
        |
        | Contoh:
        |
        | /admin/products
        | /admin/products/create
        | /admin/products/2
        | /admin/products/2/edit
        |
        | Frontend tetap menggunakan SLUG.
        |
        */


        /*
        |--------------------------------------------------------------------------
        | PRODUCT INDEX
        |--------------------------------------------------------------------------
        */

        Route::get('/products', [
            AdminProductController::class,
            'index',
        ])->name('products.index');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT ARCHIVE
        |--------------------------------------------------------------------------
        | Arsip terpisah dari status aktif/nonaktif produk.
        */

        Route::get('/products/archived', [
            AdminProductController::class,
            'archived',
        ])->name('products.archived');

        Route::post('/products/{product:id}/archive', [
            AdminProductController::class,
            'archive',
        ])->name('products.archive');

        Route::post('/products/{product:id}/restore', [
            AdminProductController::class,
            'restore',
        ])->name('products.restore');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT CREATE
        |--------------------------------------------------------------------------
        */

        Route::get('/products/create', [
            AdminProductController::class,
            'create',
        ])->name('products.create');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT STORE
        |--------------------------------------------------------------------------
        */

        Route::post('/products', [
            AdminProductController::class,
            'store',
        ])->name('products.store');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT SHOW
        |--------------------------------------------------------------------------
        |
        | ADMIN MENGGUNAKAN ID
        |
        | /admin/products/2
        |
        */

        Route::get('/products/{product:id}', [
            AdminProductController::class,
            'show',
        ])->name('products.show');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT EDIT
        |--------------------------------------------------------------------------
        |
        | ADMIN MENGGUNAKAN ID
        |
        | /admin/products/2/edit
        |
        */

        Route::get('/products/{product:id}/edit', [
            AdminProductController::class,
            'edit',
        ])->name('products.edit');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT UPDATE
        |--------------------------------------------------------------------------
        |
        | PUT
        |
        */

        Route::put('/products/{product:id}', [
            AdminProductController::class,
            'update',
        ])->name('products.update');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT UPDATE
        |--------------------------------------------------------------------------
        |
        | PATCH
        |
        */

        Route::patch('/products/{product:id}', [
            AdminProductController::class,
            'update',
        ])->name('products.update');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT STATUS
        |--------------------------------------------------------------------------
        | Mengaktifkan atau menonaktifkan produk secara terpisah dari hapus.
        */

        Route::post('/products/{product:id}/toggle-status', [
            AdminProductController::class,
            'toggleStatus',
        ])->name('products.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | PRODUCT DELETE
        |--------------------------------------------------------------------------
        */

        Route::delete('/products/{product:id}', [
            AdminProductController::class,
            'destroy',
        ])->name('products.destroy');


        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'categories',
            CategoryController::class
        );


        /*
        |--------------------------------------------------------------------------
        | CONTACT
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'contacts',
            ContactController::class
        )->only([
            'index',
            'show',
            'destroy',
        ]);


        /*
        |--------------------------------------------------------------------------
        | MEMBERS
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'members',
            MemberController::class
        )->only([
            'index',
            'show',
            'destroy',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | Bagian ini hanya bisa diakses super_admin.
        |
        */

        Route::middleware('super_admin')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | BANNERS
            |--------------------------------------------------------------------------
            */

            // Route untuk membalas pesan pelanggan
            Route::post('/contacts/{contact}/reply', [
                \App\Http\Controllers\Admin\ContactController::class,
                'reply',
            ])->name('contacts.reply');

            Route::resource(
                'banners',
                BannerController::class
            );


            /*
            |--------------------------------------------------------------------------
            | NAVIGATION MENUS
            |--------------------------------------------------------------------------
            | Pengelolaan navbar hanya untuk Super Admin.
            */

            Route::resource(
                'navigation-menus',
                NavigationMenuController::class
            )->except([
                'show',
            ]);


            /*
            |--------------------------------------------------------------------------
            | MEMBER SLIDERS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'member-sliders',
                MemberSliderController::class
            )->except([
                'show',
            ]);


            /*
            |--------------------------------------------------------------------------
            | FAQ
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | FAQ IMAGE UPLOAD
            |--------------------------------------------------------------------------
            | Endpoint upload gambar untuk editor Trix pada halaman FAQ.
            */

            Route::post('/faqs/upload-image', [
                FAQController::class,
                'uploadImage',
            ])->name('faqs.upload-image');


            Route::resource(
                'faqs',
                FAQController::class
            );


            /*
            |--------------------------------------------------------------------------
            | INFORMATION PAGES
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'information-pages',
                InformationPageController::class
            );


            /*
            |--------------------------------------------------------------------------
            | CUSTOMERS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'customers',
                CustomerController::class
            );


            /*
            |--------------------------------------------------------------------------
            | AGENTS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'agents',
                AgentController::class
            );

            Route::post('/agents/{agent}/reset-password', [
                AgentController::class,
                'resetPassword',
            ])->name('agents.reset-password');


            /*
            |--------------------------------------------------------------------------
            | ADMIN MANAGEMENT
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'admins',
                AdminController::class
            );


            /*
            |--------------------------------------------------------------------------
            | PREMIUM PAGE SETTINGS
            |--------------------------------------------------------------------------
            | Pengaturan banner dan konten halaman Upgrade Premium.
            | Hanya dapat dikelola oleh Super Admin.
            */

            Route::get('/premium-settings', [
                \App\Http\Controllers\Admin\PremiumPageSettingController::class,
                'edit',
            ])->name('premium-settings.edit');

            Route::put('/premium-settings', [
                \App\Http\Controllers\Admin\PremiumPageSettingController::class,
                'update',
            ])->name('premium-settings.update');

        });

    });


/*
|--------------------------------------------------------------------------
| MIDTRANS WEBHOOK NOTIFICATION
|--------------------------------------------------------------------------
| Endpoint publik untuk notifikasi pembayaran dari server Midtrans.
| Tidak memakai middleware auth; validasi dilakukan oleh controller.
*/

Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle',
])->name('midtrans.notification');


/*
|--------------------------------------------------------------------------
| CONTACT FORM SUBMISSION
|--------------------------------------------------------------------------
*/

Route::post('/contact', [
    ContactController::class,
    'store',
])->name('contact.store');




/*
|--------------------------------------------------------------------------
| HALAMAN BESTSELLER
|--------------------------------------------------------------------------
*/

Route::get('/bestseller', function () {

    $paidOrderFilter = function ($orderQuery) {
        $orderQuery
            ->where('payment_status', 'paid')
            ->where('status', '!=', 'cancelled');
    };

    $products = Product::query()
        ->where('status', true)
        ->whereNull('archived_at')

        // Hanya produk yang benar-benar memiliki transaksi berhasil dibayar.
        ->whereHas('orderItems', function ($itemQuery) use ($paidOrderFilter) {
            $itemQuery->whereHas('order', $paidOrderFilter);
        })

        // Jumlah PCS dari seluruh transaksi yang memenuhi filter.
        ->withSum([
            'orderItems as total_sold' => function ($itemQuery) use ($paidOrderFilter) {
                $itemQuery->whereHas('order', $paidOrderFilter);
            },
        ], 'quantity')

        ->with('agentStocks')
        ->orderByDesc('total_sold')
        ->orderByDesc('products.id')
        ->get();

    $banner = Banner::query()
        ->active()
        ->where('target_page', 'bestseller')
        ->ordered()
        ->first();

    return view('new.index', [
        'isBestseller' => true,
        'products' => $products,
        'banner' => $banner,
    ]);

})->name('bestseller');

/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    abort(404);
});
