<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    /**
     * Menampilkan halaman Flash Sale.
     * Hanya Member Premium yang dapat mengaksesnya.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Wajib login
        if (!$user) {
            return redirect()->guest(
                route('login', [
                    'redirect' => url()->full(),
                ])
            );
        }

        // Flash Sale hanya untuk Premium, bukan Agen.
        if (!$user->isPremium()) {
            return redirect()
                ->route('premium.upgrade')
                ->with(
                    'info',
                    'Flash Sale hanya tersedia untuk Member Premium. Silakan upgrade ke Premium untuk menikmati fitur ini.'
                );
        }

        // Waktu Indonesia
        $now = Carbon::now('Asia/Jakarta');

        // Ambil produk dengan stok Flash Sale khusus.
        // Tidak boleh menggunakan products.stock sebagai cadangan.
        $products = Product::query()
            ->where('status', true)
            ->where('flash_sale_active', true)
            ->whereNotNull('flash_sale_price')
            ->where('flash_sale_price', '>', 0)
            ->whereNotNull('flash_sale_start')
            ->whereNotNull('flash_sale_end')
            ->where('flash_sale_start', '<=', $now)
            ->where('flash_sale_end', '>=', $now)
            ->whereNotNull('flash_sale_stock')
            ->where('flash_sale_stock', '>', 0)
            ->orderBy('flash_sale_end', 'asc')
            ->get();

        return view('flash-sale.index', [
            'products' => $products,
        ]);
    }
}
