<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FlashSaleController extends Controller
{
    /**
     * Menampilkan halaman Flash Sale.
     *
     * Flash Sale hanya dapat diakses oleh Premium.
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | CEK LOGIN
        |--------------------------------------------------------------------------
        */

        if (!auth()->check()) {
            abort(401);
        }


        /*
        |--------------------------------------------------------------------------
        | CEK PREMIUM
        |--------------------------------------------------------------------------
        */

        if (!auth()->user()->isPremium()) {
            abort(403, 'Flash Sale hanya tersedia untuk member Premium.');
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL PRODUK FLASH SALE
        |--------------------------------------------------------------------------
        |
        | Produk harus:
        | - aktif
        | - flash sale aktif
        | - mempunyai harga flash sale
        | - mempunyai waktu mulai
        | - mempunyai waktu selesai
        | - waktu sekarang berada di dalam periode Flash Sale
        |
        */

        $products = Product::query()
            ->where('status', true)
            ->where('flash_sale_active', true)
            ->whereNotNull('flash_sale_price')
            ->whereNotNull('flash_sale_start')
            ->whereNotNull('flash_sale_end')
            ->where('flash_sale_start', '<=', now())
            ->where('flash_sale_end', '>=', now())
            ->where(function ($query) {
                $query
                    ->whereNull('flash_sale_stock')
                    ->orWhere('flash_sale_stock', '>', 0);
            })
            ->orderBy('flash_sale_end')
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'flash-sale.index',
            compact('products')
        );
    }
}