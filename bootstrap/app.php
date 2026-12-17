<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

    $middleware->alias([
        'admin' => AdminMiddleware::class,
        'super_admin' => SuperAdminMiddleware::class,
    ]);

    // Pengecualian CSRF untuk notifikasi Midtrans.
    $middleware->validateCsrfTokens(except: [
        'midtrans/notification',
    ]);
    
        /*
         * Redirect pengguna yang belum login.
         */
        $middleware->redirectGuestsTo(function (Request $request) {

            if (
                $request->is('admin') ||
                $request->is('admin/*')
            ) {
                return route('admin.login');
            }

            return route('login');
        });

        /*
         * Redirect pengguna yang sudah login.
         * Guard Admin dan Member diperiksa secara terpisah.
         */
        $middleware->redirectUsersTo(function (Request $request) {

            $isAdminArea =
                $request->is('admin') ||
                $request->is('admin/*') ||
                $request->is('login/admin');

            if ($isAdminArea) {
                if (auth('admin')->check()) {
                    return route('admin.dashboard');
                }

                return route('admin.login');
            }

            if (auth('web')->check()) {
                return route('dashboard');
            }

            if (auth('admin')->check()) {
                return route('admin.dashboard');
            }

            return route('home');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

    })
    ->create();
