<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Memastikan redirect member hanya menuju halaman website sendiri.
     */
    private function isSafeUserRedirect(Request $request, ?string $url): bool
    {
        if (!$url || str_contains($url, '\\')) {
            return false;
        }

        $parsedUrl = parse_url($url);

        if ($parsedUrl === false) {
            return false;
        }

        if (
            isset($parsedUrl['host']) &&
            strcasecmp($parsedUrl['host'], $request->getHost()) !== 0
        ) {
            return false;
        }

        if (
            isset($parsedUrl['scheme']) &&
            !in_array(strtolower($parsedUrl['scheme']), ['http', 'https'], true)
        ) {
            return false;
        }

        $path = $parsedUrl['path'] ?? '/';

        // Member tidak boleh diarahkan ke area Admin.
        if (
            preg_match('#^/admin(?:/|$)#i', $path) ||
            preg_match('#^/login/admin(?:/|$)#i', $path)
        ) {
            return false;
        }

        return true;
    }

    /**
     * Redirect setelah login member.
     */
    private function redirectUserAfterLogin(Request $request)
    {
        $intendedUrl = $request->session()->get('url.intended');

        $request->session()->forget('url.intended');

        if ($this->isSafeUserRedirect($request, $intendedUrl)) {
            return redirect()->to($intendedUrl);
        }

        return redirect()->route('dashboard');
    }

    /**
     * Form login member.
     */
    public function showLoginForm(Request $request)
    {
        $redirectUrl = $request->query('redirect');

        if ($this->isSafeUserRedirect($request, $redirectUrl)) {
            $request->session()->put('url.intended', $redirectUrl);
        }

        return view('auth.login');
    }

    /**
     * Login member, premium, dan agen.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'login_type' => ['required', 'in:member,premium,agen'],
        ]);

        if (!Auth::guard('web')->attempt(
            [
                'email' => $request->email,
                'password' => $request->password,
            ],
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi yang kamu masukkan salah.',
                ])
                ->withInput($request->only('email', 'login_type'));
        }

        $user = Auth::guard('web')->user();

        /*
         * PENTING:
         * Jangan logout guard admin di sini.
         * Guard web dan admin harus bisa aktif bersamaan.
         */

        // MEMBER BIASA
        if ($request->login_type === 'member') {
            if (
                $user->role !== 'customer' ||
                $user->isPremium() ||
                $user->isAgen()
            ) {
                Auth::guard('web')->logout();

                return back()
                    ->withErrors([
                        'login_type' => 'Akun ini bukan Member biasa. Silakan pilih jenis akun yang sesuai.',
                    ])
                    ->withInput($request->only('email', 'login_type'));
            }
        }

        // PREMIUM
        elseif ($request->login_type === 'premium') {
            if (
                $user->role !== 'customer' ||
                !$user->isPremium()
            ) {
                Auth::guard('web')->logout();

                return back()
                    ->withErrors([
                        'login_type' => 'Akun ini belum memiliki Premium aktif atau masa Premium kamu sudah berakhir.',
                    ])
                    ->withInput($request->only('email', 'login_type'));
            }
        }

        // AGEN
        elseif ($request->login_type === 'agen') {
            if (!in_array($user->role, ['agen', 'agent'], true)) {
                Auth::guard('web')->logout();

                return back()
                    ->withErrors([
                        'login_type' => 'Akun ini bukan akun Agen. Silakan pilih jenis login yang sesuai.',
                    ])
                    ->withInput($request->only('email', 'login_type'));
            }
        }

        /*
         * SessionGuard Laravel sudah melakukan regenerasi
         * session ketika attempt berhasil.
         * Tidak perlu regenerate kedua kalinya di sini.
         */

        return $this->redirectUserAfterLogin($request)
            ->with(
                'success',
                'Selamat datang kembali, ' .
                ($user->full_name ?? $user->name) .
                '!'
            );
    }

    /**
     * Halaman login Admin.
     */
    public function showAdminLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    /**
     * Login Admin dan Super Admin.
     */
    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::guard('admin')->attempt(
            [
                'email' => $request->email,
                'password' => $request->password,
            ],
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi admin salah.',
                ])
                ->withInput($request->only('email'));
        }

        $user = Auth::guard('admin')->user();

        // Hanya Admin dan Super Admin yang diperbolehkan.
        if (!in_array($user->role, ['admin', 'super_admin'], true)) {
            Auth::guard('admin')->logout();

            return back()
                ->withErrors([
                    'email' => 'Akun ini tidak memiliki akses ke halaman Admin.',
                ])
                ->withInput($request->only('email'));
        }

        /*
         * Jangan logout guard web.
         * Member tetap boleh aktif bersamaan dengan Admin.
         */

        return redirect()
            ->route('admin.dashboard')
            ->with(
                'success',
                'Selamat datang, ' .
                ($user->full_name ?? $user->name) .
                '!'
            );
    }

    /**
     * Logout member saja.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        /*
         * Jangan invalidate seluruh session.
         * Guard admin mungkin masih aktif di browser ini.
         */

        $request->session()->forget('url.intended');

        return redirect()
            ->route('home')
            ->with('success', 'Kamu berhasil keluar dari akun.');
    }

    /**
     * Logout Admin saja.
     */
    public function adminLogout(Request $request)
    {
        Auth::guard('admin')->logout();

        /*
         * Jangan invalidate seluruh session.
         * Guard web mungkin masih aktif di browser ini.
         */

        return redirect()
            ->route('admin.login')
            ->with('success', 'Kamu berhasil keluar dari Admin.');
    }
}
