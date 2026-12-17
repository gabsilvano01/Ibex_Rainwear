<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PremiumOrAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /*
        |--------------------------------------------------------------------------
        | BELUM LOGIN
        |--------------------------------------------------------------------------
        */

        if (!auth()->check()) {
            return redirect()
                ->route('login', [
                    'redirect' => $request->fullUrl(),
                ]);
        }

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | PREMIUM / AGENT BOLEH AKSES
        |--------------------------------------------------------------------------
        |
        | isAgen()  -> mengecek role agen/agent
        | isPremium() -> mengecek Premium aktif, paid, dan belum expired
        |
        */

        if ($user->isAgen() || $user->isPremium()) {
            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | MEMBER BIASA
        |--------------------------------------------------------------------------
        |
        | Member biasa tidak boleh membuka Flash Sale / Cuci Gudang.
        | Arahkan ke halaman upgrade Premium.
        |
        */

        return redirect()
            ->route('membership.upgrade')
            ->with(
                'warning',
                'Fitur ini hanya tersedia untuk Premium dan Agent. Silakan upgrade ke Premium.'
            );
    }
}