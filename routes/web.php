<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;

use App\Models\Product;
use App\Models\Agent;
use App\Models\User;


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| PUBLIC / HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


/*
|--------------------------------------------------------------------------
| PRODUCT DETAIL
|--------------------------------------------------------------------------
*/

Route::get('/product/{product}', function ($product) {

    // Cek produk dari database
    $productModel = Product::where('slug', $product)
        ->where('status', true)
        ->first();

    if ($productModel) {
        return view('product.detail', [
            'product' => $productModel,
        ]);
    }


    // Fallback dari config/new_arrivals.php
    $newArrivals = config('new_arrivals', []);

    $newArrival = collect($newArrivals)->first(function ($item) use ($product) {
        return strtolower($item['slug'] ?? '') === strtolower($product);
    });

    if (!$newArrival) {
        abort(404);
    }

    return view('product.detail', [
        'product' => (object) $newArrival,
    ]);

})->name('product.detail');


/*
|--------------------------------------------------------------------------
| PUBLIC NEW COLLECTION
|--------------------------------------------------------------------------
*/

Route::get('/new', function () {

    $products = config('new_arrivals', []);

    return view('new', [
        'products' => $products,
    ]);

})->name('new');


/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard-user', function () {
        return view('dashboard');
    })->name('user.dashboard');


    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    Route::get('/cart', [
        \App\Http\Controllers\CartController::class,
        'index',
    ])->name('cart.index');


    Route::post('/cart/add/{product}', [
        \App\Http\Controllers\CartController::class,
        'add',
    ])->name('cart.add');


    Route::patch('/cart/update/{product}', [
        \App\Http\Controllers\CartController::class,
        'update',
    ])->name('cart.update');


    Route::delete('/cart/remove/{product}', [
        \App\Http\Controllers\CartController::class,
        'remove',
    ])->name('cart.remove');


    Route::delete('/cart/clear', [
        \App\Http\Controllers\CartController::class,
        'clear',
    ])->name('cart.clear');

});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
|
| Admin biasa + Super Admin
|
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [
            \App\Http\Controllers\Admin\DashboardController::class,
            'index',
        ])->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'products',
            \App\Http\Controllers\Admin\ProductController::class
        );


        /*
        |--------------------------------------------------------------------------
        | CATEGORIES
        |--------------------------------------------------------------------------
        |
        | ADMIN BIASA + SUPER ADMIN
        |
        */

        Route::resource(
            'categories',
            \App\Http\Controllers\Admin\CategoryController::class
        );


        /*
        |--------------------------------------------------------------------------
        | ORDERS
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'orders',
            \App\Http\Controllers\Admin\OrderController::class
        )->only([
            'index',
            'show',
            'update',
        ]);


        /*
        |--------------------------------------------------------------------------
        | ORDER EXPORT
        |--------------------------------------------------------------------------
        |
        | Route:
        | admin.orders.export
        |
        */

        Route::get('/orders/export', function () {

            $orders = \App\Models\Order::with('user')
                ->orderBy('created_at', 'desc')
                ->get();

            $filename = 'orders-' . date('Y-m-d-H-i-s') . '.csv';

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function () use ($orders) {

                $file = fopen('php://output', 'w');

                fputcsv($file, [
                    'No',
                    'Order Number',
                    'Customer',
                    'Email',
                    'Total',
                    'Payment Method',
                    'Payment Status',
                    'Status',
                    'Created At',
                ]);

                foreach ($orders as $index => $order) {

                    fputcsv($file, [
                        $index + 1,
                        $order->order_number ?? '-',
                        $order->user->name ?? '-',
                        $order->user->email ?? '-',
                        $order->total_amount ?? 0,
                        $order->payment_method ?? '-',
                        $order->payment_status ?? '-',
                        $order->status ?? '-',
                        $order->created_at
                            ? $order->created_at->format('Y-m-d H:i:s')
                            : '-',
                    ]);
                }

                fclose($file);
            };

            return Response::stream(
                $callback,
                200,
                $headers
            );

        })->name('orders.export');


        /*
        |--------------------------------------------------------------------------
        | CONTACT
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'contacts',
            \App\Http\Controllers\Admin\ContactController::class
        )->only([
            'index',
            'show',
            'destroy',
        ]);


        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN AREA
        |--------------------------------------------------------------------------
        |
        | KHUSUS SUPER ADMIN
        |
        | JANGAN menggunakan:
        |
        | middleware('super_admin')
        |
        | karena akan menyebabkan:
        |
        | Target class [super_admin] does not exist.
        |
        | Gunakan class middleware secara langsung.
        |
        */

        Route::middleware([
            \App\Http\Middleware\SuperAdminMiddleware::class
        ])->group(function () {


            /*
            |--------------------------------------------------------------------------
            | CUSTOMERS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'customers',
                \App\Http\Controllers\Admin\CustomerController::class
            )->only([
                'index',
                'show',
            ]);


            /*
            |--------------------------------------------------------------------------
            | AGENTS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'agents',
                \App\Http\Controllers\Admin\AgentController::class
            );


            /*
            |--------------------------------------------------------------------------
            | AGENT RESET PASSWORD
            |--------------------------------------------------------------------------
            |
            | Route:
            | admin.agents.reset-password
            |
            */

            Route::post(
                '/agents/{agent}/reset-password',
                function (Agent $agent) {

                    $newPassword = 'Agent@12345';

                    if ($agent->user) {

                        $agent->user->update([
                            'password' => Hash::make($newPassword),
                            'password_changed_at' => now(),
                        ]);

                    } elseif (!empty($agent->user_id)) {

                        $user = User::find($agent->user_id);

                        if ($user) {

                            $user->update([
                                'password' => Hash::make($newPassword),
                                'password_changed_at' => now(),
                            ]);

                        }
                    }

                    return back()->with(
                        'success',
                        'Password agent berhasil direset. Password baru: ' . $newPassword
                    );

                }
            )->name('agents.reset-password');


            /*
            |--------------------------------------------------------------------------
            | ADMIN ACCOUNTS
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'admins',
                \App\Http\Controllers\Admin\AdminController::class
            );


            /*
            |--------------------------------------------------------------------------
            | ADMIN RESET PASSWORD
            |--------------------------------------------------------------------------
            |
            | Route:
            | admin.admins.reset-password
            |
            */

            Route::post(
                '/admins/{user}/reset-password',
                function (User $user) {

                    $newPassword = 'Admin@12345';

                    $user->update([
                        'password' => Hash::make($newPassword),
                        'password_changed_at' => now(),
                    ]);

                    return back()->with(
                        'success',
                        'Password admin berhasil direset. Password baru: ' . $newPassword
                    );

                }
            )->name('admins.reset-password');


            /*
            |--------------------------------------------------------------------------
            | BANNER
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'banners',
                \App\Http\Controllers\Admin\BannerController::class
            );


            /*
            |--------------------------------------------------------------------------
            | FAQ
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'faqs',
                \App\Http\Controllers\Admin\FAQController::class
            );


            /*
            |--------------------------------------------------------------------------
            | INFORMATION
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'information',
                \App\Http\Controllers\Admin\InformationPageController::class
            );


            /*
            |--------------------------------------------------------------------------
            | MEMBER
            |--------------------------------------------------------------------------
            |
            | DIHAPUS
            |
            | Customer sudah menjadi tempat pengelolaan pelanggan.
            |
            */


            /*
            |--------------------------------------------------------------------------
            | ADMIN CART
            |--------------------------------------------------------------------------
            */

            Route::resource(
                'cart',
                \App\Http\Controllers\Admin\CartController::class
            )->only([
                'index',
                'show',
                'destroy',
            ]);

        });

    });


/*
|--------------------------------------------------------------------------
| SHIPPING INFORMATION
|--------------------------------------------------------------------------
*/

Route::get('/shipping', function () {
    return view('footer.shipping');
})->name('shipping');


/*
|--------------------------------------------------------------------------
| FALLBACK
|--------------------------------------------------------------------------
*/

Route::fallback(function () {
    abort(404);
});