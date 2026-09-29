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
        | CEK LOGIN
        |--------------------------------------------------------------------------
        |
        | Middleware hanya boleh digunakan oleh user yang sudah login.
        |
        */

        if (!auth()->check()) {

            return redirect()
                ->route('login', [
                    'redirect' => $request->fullUrl(),
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK ROLE ADMIN / SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | Admin biasa dan Super Admin boleh masuk.
        |
        */

        $user = auth()->user();

        if (!in_array($user->role, ['admin', 'super_admin'])) {

            abort(
                403,
                'Anda tidak memiliki akses ke halaman Admin.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | LANJUTKAN REQUEST
        |--------------------------------------------------------------------------
        */

        return $next($request);
    }
}