<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect user ke Google
     */
    public function redirect(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | SIMPAN HALAMAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        $redirect = $request->query('redirect');

        if ($redirect) {
            $parsedUrl = parse_url($redirect);

            $isValidRedirect =
                !isset($parsedUrl['host']) ||
                $parsedUrl['host'] === $request->getHost();

            if ($isValidRedirect) {
                $request->session()->put(
                    'url.intended',
                    $redirect
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECT KE GOOGLE
        |--------------------------------------------------------------------------
        */

        return Socialite::driver('google')
            ->scopes([
                'openid',
                'profile',
                'email',
            ])
            ->redirect();
    }

    /**
     * Callback dari Google
     */
    public function callback(Request $request)
    {
        try {
            /*
            |--------------------------------------------------------------------------
            | AMBIL DATA GOOGLE
            |--------------------------------------------------------------------------
            */

            $googleUser = Socialite::driver('google')->user();

            /*
            |--------------------------------------------------------------------------
            | CARI USER BERDASARKAN GOOGLE ID
            |--------------------------------------------------------------------------
            */

            $user = User::where(
                'google_id',
                $googleUser->getId()
            )->first();

            /*
            |--------------------------------------------------------------------------
            | JIKA GOOGLE ID BELUM ADA
            |--------------------------------------------------------------------------
            */

            if (!$user) {
                /*
                |--------------------------------------------------------------------------
                | CARI USER BERDASARKAN EMAIL
                |--------------------------------------------------------------------------
                */

                $user = User::where(
                    'email',
                    $googleUser->getEmail()
                )->first();

                /*
                |--------------------------------------------------------------------------
                | EMAIL SUDAH TERDAFTAR
                |--------------------------------------------------------------------------
                */

                if ($user) {
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'google_avatar' => $googleUser->getAvatar(),
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | USER BARU
                |--------------------------------------------------------------------------
                */

                else {
                    /*
                    |--------------------------------------------------------------------------
                    | AMBIL NAMA DARI GOOGLE
                    |--------------------------------------------------------------------------
                    */

                    $fullName = $googleUser->getName();

                    if (!$fullName) {
                        $fullName = 'Google User';
                    }

                    $fullName = trim($fullName);

                    /*
                    |--------------------------------------------------------------------------
                    | PECAH NAMA DEPAN DAN BELAKANG
                    |--------------------------------------------------------------------------
                    */

                    $nameParts = preg_split(
                        '/\s+/',
                        $fullName
                    );

                    $firstName = $nameParts[0] ?? 'Google';

                    $lastName = count($nameParts) > 1
                        ? implode(
                            ' ',
                            array_slice($nameParts, 1)
                        )
                        : null;

                    /*
                    |--------------------------------------------------------------------------
                    | BUAT USER BARU
                    |--------------------------------------------------------------------------
                    */

                    $user = User::create([
                        /*
                        | Kolom name wajib di database
                        */
                        'name' => $fullName,

                        'first_name' => $firstName,

                        'last_name' => $lastName,

                        'email' => $googleUser->getEmail(),

                        /*
                        | Password random karena login menggunakan Google
                        */
                        'password' => bcrypt(
                            Str::random(32)
                        ),

                        'google_id' => $googleUser->getId(),

                        'google_avatar' => $googleUser->getAvatar(),

                        /*
                        | User Google baru otomatis menjadi member
                        */
                        'role' => 'member',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | LOGIN USER
            |--------------------------------------------------------------------------
            */

            Auth::login(
                $user,
                true
            );

            /*
            |--------------------------------------------------------------------------
            | REGENERATE SESSION
            |--------------------------------------------------------------------------
            */

            $request->session()->regenerate();

            /*
            |--------------------------------------------------------------------------
            | TENTUKAN HALAMAN DEFAULT BERDASARKAN ROLE
            |--------------------------------------------------------------------------
            */

            $fallbackRoute = match ($user->role) {
                'agen' => route('dashboard.agen'),

                'premium' => route('dashboard.member'),

                'member' => route('dashboard.member'),

                default => route('home'),
            };

            /*
            |--------------------------------------------------------------------------
            | KEMBALI KE HALAMAN SEBELUMNYA
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->intended($fallbackRoute)
                ->with(
                    'success',
                    'Selamat datang kembali, ' .
                    ($user->first_name ?? $user->name ?? 'Member') .
                    '!'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | ERROR HANDLING
        |--------------------------------------------------------------------------
        */

        catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | DEVELOPMENT
            |--------------------------------------------------------------------------
            */

            if (config('app.debug')) {
                return redirect()
                    ->route('login')
                    ->with(
                        'error',
                        'Google Login Error: ' .
                        $e->getMessage()
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | PRODUCTION
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Login dengan Google gagal. Silakan coba lagi.'
                );
        }
    }
}