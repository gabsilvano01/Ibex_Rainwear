<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {

        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN ADMIN
        |--------------------------------------------------------------------------
        */

        if (!auth('admin')->check()) {

            return redirect()
                ->route('admin.login', [
                    'redirect' => $request->fullUrl(),
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL USER DARI GUARD ADMIN
        |--------------------------------------------------------------------------
        */

        $user = auth('admin')->user();

        /*
        |--------------------------------------------------------------------------
        | CEK ROLE
        |--------------------------------------------------------------------------
        */

        if (!in_array(
            $user->role,
            [
                'admin',
                'super_admin',
            ],
            true
        )) {

            auth('admin')->logout();

            abort(
                403,
                'Anda tidak memiliki akses ke halaman Admin.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | LANJUTKAN
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }
}