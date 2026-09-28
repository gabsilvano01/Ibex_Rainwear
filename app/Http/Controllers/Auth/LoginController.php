<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Membership;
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
     */
    public function showLoginForm(Request $request)
    {
        $redirectUrl = $request->query('redirect');

        if ($redirectUrl) {
            $parsedUrl = parse_url($redirectUrl);

            /*
             * Hanya izinkan URL dari website sendiri.
             * Ini mencegah open redirect ke website luar.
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

        return view('auth.login');
    }

    /**
     * =========================================================
     * PROSES LOGIN
     * =========================================================
     *
     * Jenis login:
     * - member
     * - premium
     * - agen
     *
     * CATATAN:
     * Premium TIDAK disimpan sebagai role di users.
     * Premium ditentukan dari membership aktif di tabel memberships.
     */
    public function login(Request $request)
    {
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

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        /*
         * =====================================================
         * CEK EMAIL + PASSWORD
         * =====================================================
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
         * Regenerate session setelah login berhasil.
         */
        $request->session()->regenerate();

        $user = Auth::user();

        /*
         * =====================================================
         * MEMBER
         * =====================================================
         *
         * Semua akun dengan role member tetap dapat login
         * sebagai Member, termasuk Member yang sudah Premium.
         */
        if ($request->login_type === 'member') {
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

            return redirect()
                ->intended(
                    route('dashboard.member')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, ' .
                    ($user->full_name ?? $user->name) .
                    '!'
                );
        }

        /*
         * =====================================================
         * PREMIUM
         * =====================================================
         *
         * PREMIUM TIDAK dicek melalui:
         *
         *     $user->role === 'premium'
         *
         * Karena role database hanya menyimpan:
         *
         *     member / agen
         *
         * Premium ditentukan dari membership yang:
         * - milik user tersebut
         * - status = active
         * - payment_status = paid
         * - expired_at masih lebih besar dari waktu sekarang
         */
        if ($request->login_type === 'premium') {
            $premiumMembership = Membership::query()
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->where('payment_status', 'paid')
                ->whereNotNull('expired_at')
                ->where('expired_at', '>', now())
                ->latest('expired_at')
                ->first();

            /*
             * Jika tidak ada membership aktif,
             * user bukan Premium atau Premium sudah expired.
             */
            if (!$premiumMembership) {
                Auth::logout();

                return back()
                    ->withErrors([
                        'login_type' =>
                            'Akun ini belum memiliki Premium aktif atau masa Premium kamu sudah berakhir.',
                    ])
                    ->withInput(
                        $request->only(
                            'email',
                            'login_type'
                        )
                    );
            }

            return redirect()
                ->intended(
                    route('dashboard.member')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, Premium Member ' .
                    ($user->full_name ?? $user->name) .
                    '!'
                );
        }

        /*
         * =====================================================
         * AGEN
         * =====================================================
         */
        if ($request->login_type === 'agen') {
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

            return redirect()
                ->intended(
                    route('dashboard.agen')
                )
                ->with(
                    'success',
                    'Selamat datang kembali, Agen ' .
                    ($user->full_name ?? $user->name) .
                    '!'
                );
        }

        /*
         * =====================================================
         * FALLBACK
         * =====================================================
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
        Auth::logout();

        /*
         * Hapus session lama.
         */
        $request->session()->invalidate();

        /*
         * Buat CSRF token baru.
         */
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Kamu berhasil keluar dari akun.'
            );
    }
}
