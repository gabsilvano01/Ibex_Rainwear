<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PremiumController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN UPGRADE PREMIUM
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | CEK ROLE USER
        |--------------------------------------------------------------------------
        */

        if (!$user->isMember()) {

            if ($user->isPremium()) {
                return redirect()
                    ->route('cuci-gudang')
                    ->with(
                        'info',
                        'Akun kamu sudah menjadi Premium.'
                    );
            }

            if ($user->isAgen()) {
                return redirect()
                    ->route('dashboard.agen')
                    ->with(
                        'info',
                        'Akun Agen tidak perlu melakukan upgrade Premium.'
                    );
            }

            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Akun kamu tidak dapat melakukan upgrade Premium.'
                );
        }

        return view('premium.upgrade');
    }


    /*
    |--------------------------------------------------------------------------
    | MEMBUAT PEMBAYARAN DEMO
    |--------------------------------------------------------------------------
    |
    | Untuk sementara belum menggunakan Midtrans.
    | Transaksi hanya disimpan sebagai pending.
    |
    */

    public function createPayment(Request $request)
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | HANYA MEMBER
        |--------------------------------------------------------------------------
        */

        if (!$user->isMember()) {

            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Hanya Member yang dapat melakukan upgrade ke Premium.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | HARGA PREMIUM
        |--------------------------------------------------------------------------
        */

        $price = 10000;


        /*
        |--------------------------------------------------------------------------
        | ORDER ID DEMO
        |--------------------------------------------------------------------------
        */

        $orderId =
            'IBEX-PREMIUM-' .
            $user->id . '-' .
            now()->format('YmdHis') . '-' .
            Str::upper(Str::random(5));


        /*
        |--------------------------------------------------------------------------
        | SIMPAN MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        $membership = Membership::create([

            'user_id' => $user->id,

            'plan' => 'IBEX Premium',

            'price' => $price,

            'status' => 'pending',

            'payment_status' => 'pending',

            /*
             * Untuk sementara field ini digunakan
             * sebagai nomor transaksi demo.
             *
             * Nanti ketika Midtrans resmi digunakan,
             * field ini akan menjadi Midtrans Order ID.
             */
            'midtrans_order_id' => $orderId,

        ]);


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN PAYMENT DEMO
        |--------------------------------------------------------------------------
        */

        return view('premium.payment', [

            'membership' => $membership,

        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES PEMBAYARAN DEMO
    |--------------------------------------------------------------------------
    |
    | Simulasi pembayaran berhasil.
    |
    */

    public function processDemoPayment(Request $request)
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'membership_id' => [
                'required',
                'integer',
            ],

            'payment_method' => [
                'required',
                'in:qris,va,ewallet,card',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | CARI MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        $membership = Membership::where('id', $validated['membership_id'])
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();


        if (!$membership) {

            return redirect()
                ->route('premium.upgrade')
                ->with(
                    'error',
                    'Data pembayaran tidak ditemukan atau sudah diproses.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | AKTIFKAN PREMIUM
        |--------------------------------------------------------------------------
        */

        $membership->update([

            'status' => 'active',

            'payment_status' => 'paid',

            'started_at' => now(),

            'expired_at' => now()->addMonths(8),

        ]);


        /*
        |--------------------------------------------------------------------------
        | REDIRECT KE SUCCESS
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'premium.payment.success',
                $membership->id
            )
            ->with(
                'success',
                'Pembayaran Premium berhasil.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN BERHASIL
    |--------------------------------------------------------------------------
    */

    public function paymentSuccess($membershipId)
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | CARI MEMBERSHIP
        |--------------------------------------------------------------------------
        */

        $membership = Membership::where('id', $membershipId)
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->firstOrFail();


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN SUCCESS
        |--------------------------------------------------------------------------
        */

        return view('premium.success', [

            'membership' => $membership,

        ]);
    }
}