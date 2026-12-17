<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\PremiumPageSetting;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class PremiumController extends Controller
{
    /**
     * Mengambil pengaturan halaman Premium.
     */
    private function getPremiumSetting(): PremiumPageSetting
    {
        return PremiumPageSetting::firstOrCreate(
            [],
            [
                'eyebrow' => 'IBEX RAINWEAR',
                'title' => 'IBEX PREMIUM',
                'description' => 'Upgrade akun kamu dan nikmati berbagai keuntungan eksklusif Premium IBEX Rainwear.',
                'membership_label' => 'PREMIUM MEMBERSHIP',
                'membership_name' => 'IBEX Premium',
                'price' => 10000,
                'duration_months' => 8,
                'benefits' => [
                    [
                        'icon' => 'bi-box-seam-fill',
                        'title' => 'Akses Cuci Gudang',
                        'description' => 'Dapat mengakses koleksi dan harga khusus Cuci Gudang IBEX Rainwear.',
                    ],
                    [
                        'icon' => 'bi-percent',
                        'title' => 'Diskon Premium',
                        'description' => 'Dapatkan keuntungan diskon khusus untuk member Premium.',
                    ],
                    [
                        'icon' => 'bi-award-fill',
                        'title' => 'Premium Member',
                        'description' => 'Dapatkan status Premium dan akses ke fitur eksklusif IBEX.',
                    ],
                    [
                        'icon' => 'bi-calendar-check-fill',
                        'title' => 'Masa Aktif Premium',
                        'description' => 'Membership aktif sesuai masa berlangganan yang dipilih.',
                    ],
                ],
                'button_text' => 'Upgrade Sekarang',
                'is_active' => true,
                'primary_color' => '#d71920',
                'secondary_color' => '#000000',
                'text_color' => '#222222',
                'background_color' => '#ffffff',
            ]
        );
    }

    /**
     * Menyiapkan dan menampilkan halaman pembayaran QRIS untuk membership.
     */
    private function showMembershipPayment(
        Membership $membership,
        PremiumPageSetting $setting,
        MidtransService $midtrans
    ) {
        $snapToken = $midtrans->createPremiumSnapToken($membership);

        return view('premium.payment', [
            'membership' => $membership,
            'snapToken' => $snapToken,
            'clientKey' => config('midtrans.client_key'),
            'isProduction' => (bool) config('midtrans.is_production', false),
            'setting' => $setting,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN UPGRADE PREMIUM
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->isMember()) {
            if ($user->isPremium()) {
                return redirect()
                    ->route('cuci-gudang')
                    ->with('info', 'Akun kamu sudah menjadi Premium.');
            }

            if ($user->isAgen()) {
                return redirect()
                    ->route('dashboard.agen')
                    ->with('info', 'Akun Agen tidak perlu melakukan upgrade Premium.');
            }

            return redirect()
                ->route('home')
                ->with('error', 'Akun kamu tidak dapat melakukan upgrade Premium.');
        }

        $setting = $this->getPremiumSetting();

        if (!$setting->is_active) {
            return redirect()
                ->route('home')
                ->with('info', 'Upgrade Premium sedang tidak tersedia.');
        }

        return view('premium.upgrade', [
            'setting' => $setting,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | MEMBUAT / MELANJUTKAN TRANSAKSI PREMIUM MIDTRANS QRIS
    |--------------------------------------------------------------------------
    */

    public function createPayment(
        Request $request,
        MidtransService $midtrans
    ) {
        $user = $request->user();

        if (!$user || !$user->isMember()) {
            return redirect()
                ->route('home')
                ->with('error', 'Hanya Member yang dapat melakukan upgrade ke Premium.');
        }

        $setting = $this->getPremiumSetting();

        if (!$setting->is_active) {
            return redirect()
                ->route('premium.upgrade')
                ->with('error', 'Upgrade Premium sedang tidak tersedia.');
        }

        $price = (int) $setting->price;
        $durationMonths = (int) $setting->duration_months;

        if ($price <= 0 || $durationMonths < 1) {
            return redirect()
                ->route('premium.upgrade')
                ->with('error', 'Pengaturan harga atau durasi Premium tidak valid.');
        }

        /*
         * Jika sudah ada transaksi pending, lanjutkan transaksi tersebut.
         * Jangan mengarahkan pengguna kembali ke halaman upgrade karena
         * transaksi yang sama masih harus dapat dibayar.
         */
        $pendingMembership = Membership::query()
            ->where('user_id', $user->id)
            ->where('plan', 'premium')
            ->where('status', 'pending')
            ->where('payment_status', 'pending')
            ->latest('id')
            ->first();

        if ($pendingMembership) {
            try {
                return $this->showMembershipPayment(
                    $pendingMembership,
                    $setting,
                    $midtrans
                );
            } catch (Throwable $exception) {
                Log::error('Gagal melanjutkan pembayaran Premium yang tertunda.', [
                    'membership_id' => $pendingMembership->id,
                    'order_id' => $pendingMembership->midtrans_order_id,
                    'error' => $exception->getMessage(),
                ]);

                return redirect()
                    ->route('premium.upgrade')
                    ->with(
                        'error',
                        'Transaksi Premium ditemukan, tetapi halaman pembayaran belum dapat dibuka. Silakan coba lagi atau hubungi admin.'
                    );
            }
        }

        $orderId = 'IBEX-PREMIUM-' .
            $user->id . '-' .
            now()->format('YmdHis') . '-' .
            Str::upper(Str::random(5));

        // Nilai plan mengikuti enum database: premium / agent.
        $membership = Membership::create([
            'user_id' => $user->id,
            'plan' => 'premium',
            'price' => $price,
            'duration_months' => $durationMonths,
            'status' => 'pending',
            'payment_status' => 'pending',
            'midtrans_order_id' => $orderId,
        ]);

        try {
            return $this->showMembershipPayment(
                $membership,
                $setting,
                $midtrans
            );
        } catch (Throwable $exception) {
            Log::error('Gagal membuat pembayaran Premium Midtrans.', [
                'membership_id' => $membership->id,
                'order_id' => $membership->midtrans_order_id,
                'error' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('premium.upgrade')
                ->with(
                    'error',
                    'Pembayaran Premium belum dapat dibuat. Silakan coba kembali atau hubungi admin.'
                );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN BERHASIL
    |--------------------------------------------------------------------------
    */

    public function paymentSuccess(Request $request, $membershipId)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $membership = Membership::query()
            ->where('id', $membershipId)
            ->where('user_id', $user->id)
            ->where('plan', 'premium')
            ->firstOrFail();

        // Callback Snap bukan bukti pembayaran.
        // Aktivasi hanya dilakukan oleh webhook terverifikasi.
        if (
            $membership->status !== 'active' ||
            $membership->payment_status !== 'paid'
        ) {
            return redirect()
                ->route('premium.upgrade')
                ->with(
                    'info',
                    'Pembayaran sedang menunggu konfirmasi resmi dari Midtrans. Membership akan aktif setelah pembayaran terverifikasi.'
                );
        }

        return view('premium.success', [
            'membership' => $membership,
        ]);
    }
}
