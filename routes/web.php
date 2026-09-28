<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PremiumController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FlashSaleController;

use App\Http\Controllers\Admin\ProductController as AdminProductController;

use App\Models\Product;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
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


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [
    LoginController::class,
    'logout',
])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [
    DashboardController::class,
    'index',
])
    ->middleware('auth')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| MEMBER DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard-member', function () {

    $user = Auth::user();

    if (!$user->isMemberOrPremium()) {
        return redirect()
            ->route('dashboard')
            ->with(
                'error',
                'Anda tidak memiliki akses ke halaman Member.'
            );
    }

    return view('dashboard.member');

})
    ->middleware('auth')
    ->name('dashboard.member');


/*
|--------------------------------------------------------------------------
| PREMIUM
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/premium/upgrade', [
        PremiumController::class,
        'show',
    ])->name('premium.upgrade');

    Route::post('/premium/upgrade', [
        PremiumController::class,
        'createPayment',
    ])->name('premium.upgrade.payment');

    Route::post('/premium/payment/process', [
        PremiumController::class,
        'processDemoPayment',
    ])->name('premium.payment.process');

    Route::get('/premium/payment/success/{membershipId}', [
        PremiumController::class,
        'paymentSuccess',
    ])->name('premium.payment.success');

});


/*
|--------------------------------------------------------------------------
| CUCI GUDANG
|--------------------------------------------------------------------------
*/

Route::get('/cuci-gudang', function () {

    if (!Auth::check()) {
        return redirect()
            ->route('login', [
                'redirect' => url()->full(),
            ]);
    }

    $user = Auth::user();

    if (!$user->canAccessCuciGudang()) {
        return redirect()
            ->route('premium.upgrade')
            ->with(
                'info',
                'Cuci Gudang hanya dapat diakses oleh Member Premium. Silakan upgrade terlebih dahulu.'
            );
    }

    return view('cuci-gudang');

})->name('cuci-gudang');


/*
|--------------------------------------------------------------------------
| FLASH SALE
|--------------------------------------------------------------------------
|
| Flash Sale hanya dapat digunakan oleh Premium.
|
| Guest:
|   Navbar mengarahkan ke Login.
|
| Member biasa:
|   Navbar mengarahkan ke Upgrade Premium.
|
| Premium:
|   Masuk ke halaman Flash Sale.
|
*/

Route::get('/flash-sale', [
    FlashSaleController::class,
    'index',
])
    ->middleware('auth')
    ->name('flash-sale');


/*
|--------------------------------------------------------------------------
| AGEN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard-agen', function () {

    $user = Auth::user();

    if (!$user->isAgen()) {
        return redirect()
            ->route('dashboard')
            ->with(
                'error',
                'Anda tidak memiliki akses ke halaman Agen.'
            );
    }

    return view('dashboard-agen');

})
    ->middleware('auth')
    ->name('dashboard.agen');


Route::post('/upgrade-to-agen', function () {

    $user = Auth::user();

    if ($user->isAgen()) {
        return back()->with(
            'info',
            'Anda sudah menjadi Agen!'
        );
    }

    if (!$user->canUpgradeToAgen()) {

        $shortage = $user->getRemainingToAgen();

        return back()->with(
            'error',
            'Minimal belanja Rp 15.000.000 untuk menjadi Agen. ' .
            'Kurang Rp ' .
            number_format(
                $shortage,
                0,
                ',',
                '.'
            )
        );
    }

    $user->upgradeToAgen();

    return redirect()
        ->route('dashboard.agen')
        ->with(
            'success',
            'Selamat! Anda sekarang adalah Agen IBEX Rainwear! 🎉'
        );

})
    ->middleware('auth')
    ->name('upgrade.agen');


/*
|--------------------------------------------------------------------------
| ADMIN - PRODUCTS
|--------------------------------------------------------------------------
|
| Admin dapat:
| - Melihat produk
| - Menambah produk
| - Melihat detail produk
| - Edit produk
| - Menghapus produk
| - Toggle NEW
| - Toggle status
| - Restock
| - Mengatur Flash Sale Premium
|
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'products',
            AdminProductController::class
        );


        /*
        |--------------------------------------------------------------------------
        | TOGGLE NEW
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/products/{product}/toggle-new',
            [
                AdminProductController::class,
                'toggleNew',
            ]
        )->name('products.toggle-new');


        /*
        |--------------------------------------------------------------------------
        | TOGGLE STATUS
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/products/{product}/toggle-status',
            [
                AdminProductController::class,
                'toggleStatus',
            ]
        )->name('products.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | RESTOCK
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/products/{product}/restock',
            [
                AdminProductController::class,
                'restock',
            ]
        )->name('products.restock');

    });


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
| PRODUCT DETAIL
|--------------------------------------------------------------------------
|
| Database menjadi sumber utama produk dan stok.
| Config new_arrivals hanya menjadi fallback.
|
*/

Route::get('/product/{product}', function ($product) {

    /*
    |--------------------------------------------------------------------------
    | DATABASE
    |--------------------------------------------------------------------------
    */

    $productModel = Product::query()
        ->where('slug', $product)
        ->where('status', true)
        ->first();

    if ($productModel) {
        return view('product.detail', [
            'product' => $productModel,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | FALLBACK CONFIG
    |--------------------------------------------------------------------------
    */

    $newArrival = collect(
        config('new_arrivals', [])
    )->first(function ($item) use ($product) {

        return strtolower(
            $item['slug'] ?? ''
        ) === strtolower($product);

    });


    if (!$newArrival) {
        abort(404);
    }


    /*
    |--------------------------------------------------------------------------
    | MODEL SEMENTARA
    |--------------------------------------------------------------------------
    */

    $productModel = new Product();

    $productModel->id = null;

    $productModel->name =
        $newArrival['name']
        ?? 'Produk IBEX Rainwear';

    $productModel->slug =
        $newArrival['slug']
        ?? strtolower($product);

    $productModel->price =
        $newArrival['price']
        ?? 0;

    $productModel->image =
        $newArrival['image']
        ?? 'images/product/jaket1.png';

    $productModel->description =
        $newArrival['description']
        ?? '';

    $productModel->stock =
        $newArrival['stock']
        ?? 100;

    $productModel->size =
        $newArrival['size']
        ?? 'All Size';

    $productModel->color =
        $newArrival['color']
        ?? 'Tersedia';

    $productModel->status = true;

    $productModel->is_new = true;


    return view('product.detail', [
        'product' => $productModel,
    ]);

})->name('product.detail');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED SHOPPING
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | WISHLIST
    |--------------------------------------------------------------------------
    */

    Route::get('/wishlist', [
        WishlistController::class,
        'index',
    ])->name('wishlist.index');


    Route::post('/wishlist/{product}/toggle', [
        WishlistController::class,
        'toggle',
    ])->name('wishlist.toggle');


    Route::delete('/wishlist/{product}', [
        WishlistController::class,
        'destroy',
    ])->name('wishlist.destroy');


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    Route::get('/cart', function () {

        $user = Auth::user();

        $cartModel = $user->cart()->first();

        if (!$cartModel) {
            $cartModel = $user->cart()->create([
                'items' => [],
            ]);
        }

        $cart = $cartModel->items ?? [];


        /*
        |--------------------------------------------------------------------------
        | SINKRONKAN STOK CART
        |--------------------------------------------------------------------------
        */

        foreach ($cart as $slug => &$item) {

            $product = Product::query()
                ->where('slug', $slug)
                ->where('status', true)
                ->first();

            if ($product) {

                $item['stock'] =
                    (int) $product->stock;

                $item['price'] =
                    (float) $product->price;

                $item['name'] =
                    $product->name;
            }
        }

        unset($item);


        $cartModel->update([
            'items' => $cart,
        ]);

        session()->put('cart', $cart);


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        $total = collect($cart)->sum(function ($item) {

            return
                ((float) ($item['price'] ?? 0))
                *
                ((int) ($item['quantity'] ?? 1));

        });


        $itemCount = collect($cart)->sum(function ($item) {

            return (int) ($item['quantity'] ?? 1);

        });


        return view(
            'cart.index',
            compact(
                'cart',
                'total',
                'itemCount'
            )
        );

    })->name('cart.index');


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */

    Route::post('/cart/add/{product}', function ($product) {

        $user = Auth::user();

        $quantity = max(
            1,
            (int) request('quantity', 1)
        );


        /*
        |--------------------------------------------------------------------------
        | DATABASE
        |--------------------------------------------------------------------------
        */

        $productModel = Product::query()
            ->where('slug', $product)
            ->where('status', true)
            ->first();


        /*
        |--------------------------------------------------------------------------
        | FALLBACK CONFIG
        |--------------------------------------------------------------------------
        */

        if ($productModel) {

            $slug = $productModel->slug;

            $name = $productModel->name;

            $brand = 'IBEX Rainwear';

            $image =
                $productModel->image
                ?: 'images/product/jaket1.png';

            $price =
                (float) $productModel->price;

            $stock =
                (int) $productModel->stock;

        } else {

            $newArrival = collect(
                config('new_arrivals', [])
            )->first(function ($item) use ($product) {

                return strtolower(
                    $item['slug'] ?? ''
                ) === strtolower($product);

            });


            if (!$newArrival) {
                abort(404);
            }


            $slug =
                $newArrival['slug']
                ?? strtolower($product);

            $name =
                $newArrival['name']
                ?? 'Produk IBEX Rainwear';

            $brand =
                $newArrival['brand']
                ?? 'IBEX Rainwear';

            $image =
                $newArrival['image']
                ?? 'images/product/jaket1.png';

            $price =
                (float) ($newArrival['price'] ?? 0);

            $stock =
                (int) ($newArrival['stock'] ?? 100);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK STOK
        |--------------------------------------------------------------------------
        */

        if ($stock <= 0) {

            return back()->with(
                'error',
                'Stok produk sedang habis.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CART
        |--------------------------------------------------------------------------
        */

        $cartModel = $user->cart()->first();

        if (!$cartModel) {

            $cartModel = $user->cart()->create([
                'items' => [],
            ]);
        }

        $cart = $cartModel->items ?? [];


        /*
        |--------------------------------------------------------------------------
        | QUANTITY
        |--------------------------------------------------------------------------
        */

        $currentQuantity =
            isset($cart[$slug])
                ? (int) ($cart[$slug]['quantity'] ?? 0)
                : 0;

        $newQuantity =
            $currentQuantity + $quantity;


        if ($newQuantity > $stock) {

            return back()->with(
                'error',
                'Jumlah produk melebihi stok yang tersedia.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE ITEM
        |--------------------------------------------------------------------------
        */

        if (isset($cart[$slug])) {

            $cart[$slug]['quantity'] =
                $newQuantity;

            $cart[$slug]['stock'] =
                $stock;

            $cart[$slug]['price'] =
                $price;

            $cart[$slug]['name'] =
                $name;

            $cart[$slug]['image'] =
                $image;

        } else {

            $cart[$slug] = [
                'slug' => $slug,
                'name' => $name,
                'brand' => $brand,
                'image' => $image,
                'price' => $price,
                'stock' => $stock,
                'quantity' => $quantity,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        $cartModel->update([
            'items' => $cart,
        ]);

        session()->put(
            'cart',
            $cart
        );


        return back()->with(
            'success',
            $name . ' berhasil dimasukkan ke keranjang.'
        );

    })->name('cart.add');


    /*
    |--------------------------------------------------------------------------
    | UPDATE CART
    |--------------------------------------------------------------------------
    */

    Route::post('/cart/update/{product}', function ($product) {

        $user = Auth::user();

        $quantity = max(
            1,
            (int) request('quantity', 1)
        );

        $cartModel = $user->cart()->first();

        if (!$cartModel) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Keranjang tidak ditemukan.'
                );
        }

        $cart = $cartModel->items ?? [];

        if (!isset($cart[$product])) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Produk tidak ditemukan di keranjang.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | DATABASE
        |--------------------------------------------------------------------------
        */

        $productModel = Product::query()
            ->where('slug', $product)
            ->where('status', true)
            ->first();


        if ($productModel) {

            $stock =
                (int) $productModel->stock;

            $cart[$product]['stock'] =
                $stock;

            $cart[$product]['price'] =
                (float) $productModel->price;

            $cart[$product]['name'] =
                $productModel->name;

        } else {

            /*
            |--------------------------------------------------------------------------
            | FALLBACK CONFIG
            |--------------------------------------------------------------------------
            */

            $newArrival = collect(
                config('new_arrivals', [])
            )->first(function ($item) use ($product) {

                return strtolower(
                    $item['slug'] ?? ''
                ) === strtolower($product);

            });


            if (!$newArrival) {

                unset($cart[$product]);

                $cartModel->update([
                    'items' => $cart,
                ]);

                session()->put(
                    'cart',
                    $cart
                );

                return redirect()
                    ->route('cart.index')
                    ->with(
                        'error',
                        'Produk sudah tidak tersedia.'
                    );
            }

            $stock =
                (int) ($newArrival['stock'] ?? 100);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK STOK
        |--------------------------------------------------------------------------
        */

        if ($stock <= 0) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Stok produk sedang habis.'
                );
        }


        if ($quantity > $stock) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Jumlah melebihi stok yang tersedia.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $cart[$product]['quantity'] =
            $quantity;

        $cart[$product]['stock'] =
            $stock;


        $cartModel->update([
            'items' => $cart,
        ]);

        session()->put(
            'cart',
            $cart
        );


        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Jumlah produk berhasil diperbarui.'
            );

    })->name('cart.update');


    /*
    |--------------------------------------------------------------------------
    | REMOVE PRODUCT
    |--------------------------------------------------------------------------
    */

    Route::delete('/cart/remove/{product}', function ($product) {

        $user = Auth::user();

        $cartModel = $user->cart()->first();

        if (!$cartModel) {
            return redirect()
                ->route('cart.index');
        }

        $cart = $cartModel->items ?? [];

        unset($cart[$product]);

        $cartModel->update([
            'items' => $cart,
        ]);

        session()->put(
            'cart',
            $cart
        );


        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );

    })->name('cart.remove');


    /*
    |--------------------------------------------------------------------------
    | CLEAR CART
    |--------------------------------------------------------------------------
    */

    Route::delete('/cart/clear', function () {

        $user = Auth::user();

        $cartModel = $user->cart()->first();

        if ($cartModel) {

            $cartModel->update([
                'items' => [],
            ]);
        }

        session()->forget('cart');


        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Keranjang berhasil dikosongkan.'
            );

    })->name('cart.clear');


    /*
    |--------------------------------------------------------------------------
    | CHECKOUT CART
    |--------------------------------------------------------------------------
    */

    Route::get('/checkout-cart', function () {

        $user = Auth::user();

        $cartModel = $user->cart()->first();

        if (!$cartModel) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Keranjang kamu masih kosong.'
                );
        }

        $cart = $cartModel->items ?? [];

        if (empty($cart)) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Keranjang kamu masih kosong.'
                );
        }


        $selected = request()->input(
            'selected',
            []
        );

        if (!is_array($selected)) {
            $selected = [];
        }


        $selected = collect($selected)
            ->map(
                fn ($slug) => (string) $slug
            )
            ->filter(
                fn ($slug) => $slug !== ''
            )
            ->unique()
            ->values();


        if ($selected->isEmpty()) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Silakan pilih minimal 1 produk untuk checkout.'
                );
        }


        $selectedCart = [];


        foreach ($selected as $slug) {

            if (isset($cart[$slug])) {

                $selectedCart[$slug] =
                    $cart[$slug];
            }
        }


        if (empty($selectedCart)) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Produk yang dipilih tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE STOK DAN DATA PRODUK
        |--------------------------------------------------------------------------
        */

        foreach ($selectedCart as $slug => &$item) {

            $product = Product::query()
                ->where('slug', $slug)
                ->where('status', true)
                ->first();

            if ($product) {

                $item['stock'] =
                    (int) $product->stock;

                $item['price'] =
                    (float) $product->price;

                $item['name'] =
                    $product->name;
            }
        }

        unset($item);


        /*
        |--------------------------------------------------------------------------
        | TOTAL
        |--------------------------------------------------------------------------
        */

        $total = collect($selectedCart)
            ->sum(function ($item) {

                return
                    ((float) ($item['price'] ?? 0))
                    *
                    ((int) ($item['quantity'] ?? 1));

            });


        $itemCount = collect($selectedCart)
            ->sum(function ($item) {

                return (int) ($item['quantity'] ?? 1);

            });


        return view('checkout-cart', [
            'cart' => $selectedCart,
            'total' => $total,
            'itemCount' => $itemCount,
        ]);

    })->name('checkout.cart');


    /*
    |--------------------------------------------------------------------------
    | CREATE ORDER
    |--------------------------------------------------------------------------
    */

    Route::post('/checkout-cart', [
        OrderController::class,
        'store',
    ])->name('orders.store');


    /*
    |--------------------------------------------------------------------------
    | CANCEL ORDER
    |--------------------------------------------------------------------------
    */

    Route::post('/orders/{order}/cancel', [
        OrderController::class,
        'cancel',
    ])->name('orders.cancel');

});


/*
|--------------------------------------------------------------------------
| CHECKOUT PRODUCT
|--------------------------------------------------------------------------
*/

Route::get('/checkout/{product}', function ($product) {

    /*
    |--------------------------------------------------------------------------
    | DATABASE
    |--------------------------------------------------------------------------
    */

    $productModel = Product::query()
        ->where('slug', $product)
        ->where('status', true)
        ->first();


    /*
    |--------------------------------------------------------------------------
    | FALLBACK CONFIG
    |--------------------------------------------------------------------------
    */

    if (!$productModel) {

        $newArrival = collect(
            config('new_arrivals', [])
        )->first(function ($item) use ($product) {

            return strtolower(
                $item['slug'] ?? ''
            ) === strtolower($product);

        });


        if (!$newArrival) {
            abort(404);
        }


        $productModel = new Product();

        $productModel->id = null;

        $productModel->name =
            $newArrival['name']
            ?? 'Produk IBEX Rainwear';

        $productModel->slug =
            $newArrival['slug']
            ?? strtolower($product);

        $productModel->price =
            $newArrival['price']
            ?? 0;

        $productModel->image =
            $newArrival['image']
            ?? 'images/product/jaket1.png';

        $productModel->description =
            $newArrival['description']
            ?? '';

        $productModel->stock =
            $newArrival['stock']
            ?? 100;

        $productModel->size =
            $newArrival['size']
            ?? 'All Size';

        $productModel->color =
            $newArrival['color']
            ?? 'Tersedia';

        $productModel->status = true;

        $productModel->is_new = true;
    }


    /*
    |--------------------------------------------------------------------------
    | QUANTITY
    |--------------------------------------------------------------------------
    */

    $quantity = max(
        1,
        (int) request('quantity', 1)
    );


    /*
    |--------------------------------------------------------------------------
    | CEK STOK
    |--------------------------------------------------------------------------
    */

    if ($productModel->stock < $quantity) {

        return back()->with(
            'error',
            'Jumlah produk melebihi stok yang tersedia.'
        );
    }


    return view('checkout', [
        'product' => $productModel,
        'quantity' => $quantity,
    ]);

})
    ->middleware('auth')
    ->name('checkout');


/*
|--------------------------------------------------------------------------
| FOOTER PAGES
|--------------------------------------------------------------------------
*/

Route::get('/shipping', function () {
    return view('footer.shipping');
})->name('shipping');


Route::get('/size-guide', function () {
    return view('footer.size-guide');
})->name('size-guide');


Route::get('/terms', function () {
    return view('footer.terms');
})->name('terms');


Route::get('/privacy-policy', function () {
    return view('footer.privacy');
})->name('privacy');


Route::get('/refund-policy', function () {
    return view('footer.refund-policy');
})->name('refund-policy');


Route::get('/faq', function () {
    return view('footer.faq');
})->name('faq');