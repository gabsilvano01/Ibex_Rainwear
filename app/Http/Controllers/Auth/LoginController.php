<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * =========================================================
     * TAMPILKAN HALAMAN LOGIN
     * =========================================================
     *
     * Jika user datang dari tombol Login pada halaman tertentu,
     * parameter ?redirect=... akan disimpan sebagai intended URL.
     *
     * Contoh:
     *
     * /product/explorer
     *      ↓
     * /login?redirect=http://127.0.0.1:8000/product/explorer
     *      ↓
     * login berhasil
     *      ↓
     * /product/explorer
     *
     */
    public function showLoginForm(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL REDIRECT URL
        |--------------------------------------------------------------------------
        */

        $redirectUrl = $request->query('redirect');


        /*
        |--------------------------------------------------------------------------
        | SIMPAN HALAMAN TERAKHIR
        |--------------------------------------------------------------------------
        */

        if ($redirectUrl) {

            $parsedUrl = parse_url($redirectUrl);


            /*
            |--------------------------------------------------------------------------
            | CEK URL
            |--------------------------------------------------------------------------
            |
            | Hanya izinkan URL dari website sendiri.
            | Ini untuk mencegah redirect ke website luar.
            |
            */

            $isValidRedirect =
                !isset($parsedUrl['host']) ||
                $parsedUrl['host'] === $request->getHost();


            if ($isValidRedirect) {

                $request->session()->put(
                    'url.intended',
                    $redirectUrl
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN LOGIN
        |--------------------------------------------------------------------------
        */

        return view('auth.login');
    }


    /**
     * =========================================================
     * PROSES LOGIN
     * =========================================================
     */
    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
            ],

            'login_type' => [
                'required',
                'in:member,premium,agen',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | CREDENTIALS
        |--------------------------------------------------------------------------
        */

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];


        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN
        |--------------------------------------------------------------------------
        */

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {

            return back()
                ->withErrors([
                    'email' =>
                        'Email atau kata sandi yang kamu masukkan salah.',
                ])
                ->withInput(
                    $request->only(
                        'email',
                        'login_type'
                    )
                );
        }


        /*
        |--------------------------------------------------------------------------
        | REGENERATE SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | AMBIL USER
        |--------------------------------------------------------------------------
        */

        $user = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | =====================================================
        | MEMBER
        | =====================================================
        |--------------------------------------------------------------------------
        */

        if ($request->login_type === 'member') {

            /*
            |--------------------------------------------------------------------------
            | CEK ROLE
            |--------------------------------------------------------------------------
            */

            if ($user->role !== 'member') {

                Auth::logout();

                return back()
                    ->withErrors([
                        'login_type' =>
                            'Akun ini bukan akun Member. Silakan pilih jenis login yang sesuai.',
                    ])
                    ->withInput(
                        $request->only(
                            'email',
                            'login_type'
                        )
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | REDIRECT
            |--------------------------------------------------------------------------
            |
            | Jika ada halaman terakhir:
            |     kembali ke halaman tersebut.
            |
            | Jika tidak ada:
            |     masuk Dashboard Member.
            |
            */

            return redirect()
                ->intended(
                    route('dashboard.member')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, ' .
                    $user->full_name .
                    '!'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | =====================================================
        | PREMIUM
        | =====================================================
        |--------------------------------------------------------------------------
        */

        if ($request->login_type === 'premium') {

            /*
            |--------------------------------------------------------------------------
            | CEK ROLE
            |--------------------------------------------------------------------------
            */

            if ($user->role !== 'premium') {

                Auth::logout();

                return back()
                    ->withErrors([
                        'login_type' =>
                            'Akun ini bukan akun Premium. Silakan pilih jenis login yang sesuai.',
                    ])
                    ->withInput(
                        $request->only(
                            'email',
                            'login_type'
                        )
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | REDIRECT
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->intended(
                    route('dashboard.member')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, Premium Member ' .
                    $user->full_name .
                    '!'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | =====================================================
        | AGEN
        | =====================================================
        |--------------------------------------------------------------------------
        */

        if ($request->login_type === 'agen') {

            /*
            |--------------------------------------------------------------------------
            | CEK ROLE
            |--------------------------------------------------------------------------
            */

            if ($user->role !== 'agen') {

                Auth::logout();

                return back()
                    ->withErrors([
                        'login_type' =>
                            'Akun ini bukan akun Agen. Silakan pilih jenis login yang sesuai.',
                    ])
                    ->withInput(
                        $request->only(
                            'email',
                            'login_type'
                        )
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | REDIRECT
            |--------------------------------------------------------------------------
            */

            return redirect()
                ->intended(
                    route('dashboard.agen')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, Agen ' .
                    $user->full_name .
                    '!'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | FALLBACK
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        return back()
            ->withErrors([
                'login_type' =>
                    'Jenis login tidak valid.',
            ])
            ->withInput();
    }


    /**
     * =========================================================
     * LOGOUT
     * =========================================================
     */
    public function logout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | LOGOUT USER
        |--------------------------------------------------------------------------
        */

        Auth::logout();


        /*
        |--------------------------------------------------------------------------
        | HAPUS SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();


        /*
        |--------------------------------------------------------------------------
        | BUAT TOKEN CSRF BARU
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerateToken();


        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE HOME
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Kamu berhasil keluar dari akun.'
            );
    }
}