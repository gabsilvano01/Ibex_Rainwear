<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PremiumController;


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


/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

Route::get('/register', [
    RegisterController::class,
    'showRegistrationForm'
])->name('register');

Route::post('/register', [
    RegisterController::class,
    'register'
])->name('register.store');


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [
    LoginController::class,
    'showLoginForm'
])->name('login');

Route::post('/login', [
    LoginController::class,
    'login'
])->name('login.store');


/*
|--------------------------------------------------------------------------
| GOOGLE LOGIN / REGISTER
|--------------------------------------------------------------------------
|
| User dapat:
| - Login menggunakan Google
| - Register menggunakan Google
|
| Jika email belum terdaftar:
| otomatis dibuat sebagai member.
|
| Jika email sudah terdaftar:
| akun akan dihubungkan dengan Google.
|
*/

Route::get('/auth/google', [
    GoogleController::class,
    'redirect'
])->name('google.redirect');

Route::get('/auth/google/callback', [
    GoogleController::class,
    'callback'
])->name('google.callback');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
|
| Logout menggunakan POST untuk keamanan.
|
*/

Route::post('/logout', [
    LoginController::class,
    'logout'
])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| DASHBOARD UTAMA
|--------------------------------------------------------------------------
|
| DashboardController menentukan dashboard berdasarkan role.
|
*/

Route::get('/dashboard', [
    DashboardController::class,
    'index'
])
    ->middleware('auth')
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD MEMBER
|--------------------------------------------------------------------------
|
| Role yang diperbolehkan:
| - member
| - premium
|
*/

Route::get('/dashboard-member', function () {

    $user = Auth::user();

    if (
        $user->role !== 'member' &&
        $user->role !== 'premium'
    ) {
        return redirect()
            ->route('dashboard')
            ->with(
                'error',
                'Anda tidak memiliki akses ke halaman member.'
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
|
| Hanya Member yang dapat melakukan upgrade ke Premium.
|
| Harga : Rp10.000
| Durasi: 8 bulan
|
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | HALAMAN UPGRADE PREMIUM
    |--------------------------------------------------------------------------
    */

    Route::get('/premium/upgrade', [
        PremiumController::class,
        'show'
    ])->name('premium.upgrade');


    /*
    |--------------------------------------------------------------------------
    | PROSES PEMBAYARAN PREMIUM
    |--------------------------------------------------------------------------
    */

    Route::post('/premium/upgrade', [
        PremiumController::class,
        'createPayment'
    ])->name('premium.upgrade.payment');

});


/*
|--------------------------------------------------------------------------
| CUCI GUDANG
|--------------------------------------------------------------------------
|
| Akses:
|
| - Belum login → Login
| - Member      → Upgrade Premium
| - Premium     → Boleh masuk
| - Agen        → Boleh masuk
|
*/

Route::get('/cuci-gudang', function () {

    /*
    |--------------------------------------------------------------------------
    | BELUM LOGIN
    |--------------------------------------------------------------------------
    */

    if (!Auth::check()) {

        return redirect()
            ->route('login', [
                'redirect' => url()->full()
            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | USER LOGIN
    |--------------------------------------------------------------------------
    */

    $user = Auth::user();


    /*
    |--------------------------------------------------------------------------
    | CEK AKSES PREMIUM / AGEN
    |--------------------------------------------------------------------------
    */

    if (!$user->canAccessCuciGudang()) {

        return redirect()
            ->route('premium.upgrade')
            ->with(
                'info',
                'Cuci Gudang hanya dapat diakses oleh Member Premium. Silakan upgrade terlebih dahulu.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN CUCI GUDANG
    |--------------------------------------------------------------------------
    */

    return view('cuci-gudang');

})->name('cuci-gudang');


/*
|--------------------------------------------------------------------------
| DASHBOARD AGEN
|--------------------------------------------------------------------------
|
| Hanya role agen yang diperbolehkan.
|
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


/*
|--------------------------------------------------------------------------
| UPGRADE KE AGEN
|--------------------------------------------------------------------------
|
| Minimal total belanja:
| Rp15.000.000
|
*/

Route::post('/upgrade-to-agen', function () {

    $user = Auth::user();


    /*
    |--------------------------------------------------------------------------
    | SUDAH MENJADI AGEN
    |--------------------------------------------------------------------------
    */

    if ($user->isAgen()) {

        return back()->with(
            'info',
            'Anda sudah menjadi Agen!'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CEK TOTAL BELANJA
    |--------------------------------------------------------------------------
    */

    if (!$user->canUpgradeToAgen()) {

        $shortage = 15000000 - $user->total_spent;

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


    /*
    |--------------------------------------------------------------------------
    | UPGRADE
    |--------------------------------------------------------------------------
    */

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
*/

Route::get('/product/{product}', function ($product) {

    $products = [

        /*
        |--------------------------------------------------------------------------
        | PRODUK 1
        |--------------------------------------------------------------------------
        */

        'jaket-kirpto' => [

            'name' => 'JAKET KIRPTO',

            'price' => 299000,

            'image' => 'images/products/produk1.jpg',

            'images' => [
                'images/products/produk1.jpg',
            ],

            'colors' => [
                'Hitam',
                'Abu-abu',
                'Biru Navy',
            ],

            'description' =>
                'Jaket Kirpto IBEX dengan desain modern dan nyaman digunakan untuk aktivitas sehari-hari saat hujan.',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 2
        |--------------------------------------------------------------------------
        */

        'explorer' => [

            'name' => 'EXPLORER',

            'price' => 429000,

            'image' => 'images/products/produk2.jpg',

            'images' => [
                'images/products/produk2.jpg',
            ],

            'colors' => [
                'Hitam',
                'Abu-abu',
                'Biru Navy',
            ],

            'description' =>
                'Explorer rainwear dengan bahan premium dan desain modern.',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 3
        |--------------------------------------------------------------------------
        */

        'rain-poncho' => [

            'name' => 'RAIN PONCHO',

            'price' => 249000,

            'image' => 'images/products/produk3.jpg',

            'images' => [
                'images/products/produk3.jpg',
            ],

            'colors' => [
                'Hitam',
                'Abu-abu',
            ],

            'description' =>
                'Rain Poncho praktis untuk perlindungan dari hujan.',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 4
        |--------------------------------------------------------------------------
        */

        'rain-jacket' => [

            'name' => 'RAIN JACKET',

            'price' => 349000,

            'image' => 'images/products/produk4.jpg',

            'images' => [
                'images/products/produk4.jpg',
            ],

            'colors' => [
                'Hitam',
                'Pink',
                'Hijau',
            ],

            'description' =>
                'Rain Jacket IBEX dengan desain ringan dan nyaman.',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 5
        |--------------------------------------------------------------------------
        */

        'daily-raincoat' => [

            'name' => 'DAILY RAINCOAT',

            'price' => 389000,

            'image' => 'images/products/produk5.jpg',

            'images' => [
                'images/products/produk5.jpg',
            ],

            'colors' => [
                'Hitam',
                'Abu-abu',
                'Biru',
            ],

            'description' =>
                'Raincoat untuk penggunaan sehari-hari.',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 6
        |--------------------------------------------------------------------------
        */

        'travel-raincoat' => [

            'name' => 'TRAVEL RAINCOAT',

            'price' => 399000,

            'image' => 'images/products/produk6.jpg',

            'images' => [
                'images/products/produk6.jpg',
            ],

            'colors' => [
                'Hitam',
                'Biru',
                'Hijau',
            ],

            'description' =>
                'Raincoat praktis untuk perjalanan dan aktivitas outdoor.',
        ],

    ];


    /*
    |--------------------------------------------------------------------------
    | CEK PRODUK
    |--------------------------------------------------------------------------
    */

    if (!isset($products[$product])) {
        abort(404);
    }


    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN DETAIL PRODUK
    |--------------------------------------------------------------------------
    */

    return view('product.detail', [
        'product' => $products[$product],
    ]);

})->name('product.detail');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
|
| Checkout hanya dapat diakses setelah login.
|
| Jika user belum login:
|
| Product
|    ↓
| Checkout
|    ↓
| Login
|    ↓
| Kembali ke Checkout
|
*/

Route::get('/checkout/{product}', function ($product) {

    $products = [

        /*
        |--------------------------------------------------------------------------
        | PRODUK 1
        |--------------------------------------------------------------------------
        */

        'jaket-kirpto' => [

            'name' => 'JAKET KIRPTO',

            'price' => 299000,

            'image' => 'images/products/produk1.jpg',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 2
        |--------------------------------------------------------------------------
        */

        'explorer' => [

            'name' => 'EXPLORER',

            'price' => 429000,

            'image' => 'images/products/produk2.jpg',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 3
        |--------------------------------------------------------------------------
        */

        'rain-poncho' => [

            'name' => 'RAIN PONCHO',

            'price' => 249000,

            'image' => 'images/products/produk3.jpg',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 4
        |--------------------------------------------------------------------------
        */

        'rain-jacket' => [

            'name' => 'RAIN JACKET',

            'price' => 349000,

            'image' => 'images/products/produk4.jpg',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 5
        |--------------------------------------------------------------------------
        */

        'daily-raincoat' => [

            'name' => 'DAILY RAINCOAT',

            'price' => 389000,

            'image' => 'images/products/produk5.jpg',
        ],


        /*
        |--------------------------------------------------------------------------
        | PRODUK 6
        |--------------------------------------------------------------------------
        */

        'travel-raincoat' => [

            'name' => 'TRAVEL RAINCOAT',

            'price' => 399000,

            'image' => 'images/products/produk6.jpg',
        ],

    ];


    /*
    |--------------------------------------------------------------------------
    | CEK PRODUK
    |--------------------------------------------------------------------------
    */

    if (!isset($products[$product])) {
        abort(404);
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
    | TAMPILKAN CHECKOUT
    |--------------------------------------------------------------------------
    */

    return view('checkout', [
        'product' => $products[$product],
        'quantity' => $quantity,
    ]);

})
    ->middleware('auth')
    ->name('checkout');