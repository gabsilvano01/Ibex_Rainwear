<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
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
        | CEK SUPER ADMIN
        |--------------------------------------------------------------------------
        */

        $user = auth('admin')->user();

        if ($user->role !== 'super_admin') {

            abort(
                403,
                'Halaman ini hanya dapat diakses oleh Super Admin.'
            );
        }

        return $next($request);
    }
}