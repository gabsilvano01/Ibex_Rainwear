<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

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
        | HANYA MEMBER BIASA YANG BOLEH UPGRADE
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
    | BUAT PEMBAYARAN PREMIUM
    |--------------------------------------------------------------------------
    */

    public function createPayment(Request $request)
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | HANYA MEMBER YANG BOLEH MEMBELI PREMIUM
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
        |
        | Rp10.000
        | Masa aktif 8 bulan
        |
        */

        $price = 10000;


        /*
        |--------------------------------------------------------------------------
        | ORDER ID UNIK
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

            'midtrans_order_id' => $orderId,

        ]);


        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI MIDTRANS
        |--------------------------------------------------------------------------
        */

        Config::$serverKey = config('midtrans.server_key');

        Config::$isProduction = config(
            'midtrans.is_production',
            false
        );

        Config::$isSanitized = true;

        Config::$is3ds = true;


        /*
        |--------------------------------------------------------------------------
        | DATA CUSTOMER
        |--------------------------------------------------------------------------
        */

        $firstName = $user->first_name
            ?: $user->name
            ?: 'IBEX';

        $lastName = $user->last_name ?: '';


        /*
        |--------------------------------------------------------------------------
        | PARAMETER MIDTRANS
        |--------------------------------------------------------------------------
        */

        $params = [

            'transaction_details' => [

                'order_id' => $orderId,

                'gross_amount' => $price,

            ],

            'customer_details' => [

                'first_name' => $firstName,

                'last_name' => $lastName,

                'email' => $user->email,

                'phone' => $user->cell_phone,

            ],

            'item_details' => [

                [

                    'id' => 'IBEX-PREMIUM-8-MONTHS',

                    'price' => $price,

                    'quantity' => 1,

                    'name' => 'IBEX Premium Membership 8 Bulan',

                ],

            ],

        ];


        /*
        |--------------------------------------------------------------------------
        | BUAT SNAP TOKEN
        |--------------------------------------------------------------------------
        */

        try {

            $snapToken = Snap::getSnapToken($params);

        } catch (\Throwable $e) {

            $membership->update([

                'status' => 'cancelled',

                'payment_status' => 'failed',

            ]);

            return back()
                ->with(
                    'error',
                    'Gagal membuat pembayaran. Silakan coba lagi.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN HALAMAN PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        return view('premium.payment', [

            'snapToken' => $snapToken,

            'membership' => $membership,

        ]);
    }
}