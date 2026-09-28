<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FlashSaleController extends Controller
{
    /**
     * Menampilkan halaman Flash Sale.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN
        |--------------------------------------------------------------------------
        */

        if (!$user) {
            return redirect()
                ->route('login', [
                    'redirect' => url()->full(),
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK PREMIUM
        |--------------------------------------------------------------------------
        */

        if (!$user->isPremium()) {
            return redirect()
                ->route('premium.upgrade')
                ->with(
                    'info',
                    'Flash Sale hanya tersedia untuk Member Premium. Silakan upgrade ke Premium terlebih dahulu.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | WAKTU INDONESIA
        |--------------------------------------------------------------------------
        */

        $now = Carbon::now('Asia/Jakarta');


        /*
        |--------------------------------------------------------------------------
        | AMBIL PRODUK FLASH SALE
        |--------------------------------------------------------------------------
        */

        $products = Product::query()

            // Produk harus aktif
            ->where('status', true)

            // Flash Sale harus diaktifkan
            ->where('flash_sale_active', true)

            // Harus mempunyai harga Flash Sale
            ->whereNotNull('flash_sale_price')

            // Harus mempunyai waktu mulai
            ->whereNotNull('flash_sale_start')

            // Harus mempunyai waktu berakhir
            ->whereNotNull('flash_sale_end')

            // Flash Sale sudah dimulai
            ->where('flash_sale_start', '<=', $now)

            // Flash Sale belum berakhir
            ->where('flash_sale_end', '>=', $now)

            // Stok produk normal masih tersedia
            ->where('stock', '>', 0)

            // Stok Flash Sale masih tersedia
            ->where(function ($query) {
                $query
                    ->whereNull('flash_sale_stock')
                    ->orWhere('flash_sale_stock', '>', 0);
            })

            // Yang paling dekat berakhir ditampilkan dahulu
            ->orderBy('flash_sale_end', 'asc')

            ->get();


        /*
        |--------------------------------------------------------------------------
        | KIRIM KE VIEW
        |--------------------------------------------------------------------------
        */

        return view('flash-sale.index', [
            'products' => $products,
        ]);
    }
}