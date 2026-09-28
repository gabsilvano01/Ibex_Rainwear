<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    |
    | Menampilkan semua wishlist milik user yang sedang login.
    |
    */

    public function index(): View
    {
        $wishlists = Wishlist::query()
            ->with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view(
            'wishlist.index',
            compact('wishlists')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | TOGGLE
    |--------------------------------------------------------------------------
    |
    | Jika produk belum ada di wishlist:
    |     → tambahkan
    |
    | Jika produk sudah ada:
    |     → hapus
    |
    | Product otomatis dicari berdasarkan slug karena
    | Product::getRouteKeyName() menggunakan "slug".
    |
    */

    public function toggle(Product $product): RedirectResponse
    {
        $userId = auth()->id();


        /*
        |--------------------------------------------------------------------------
        | CARI WISHLIST
        |--------------------------------------------------------------------------
        */

        $wishlist = Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();


        /*
        |--------------------------------------------------------------------------
        | JIKA SUDAH ADA → HAPUS
        |--------------------------------------------------------------------------
        */

        if ($wishlist) {

            $wishlist->delete();

            return back()->with(
                'wishlist_removed',
                $product->name . ' dihapus dari wishlist.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | JIKA BELUM ADA → TAMBAHKAN
        |--------------------------------------------------------------------------
        */

        Wishlist::create([
            'user_id' => $userId,
            'product_id' => $product->id,
        ]);


        return back()->with(
            'wishlist_added',
            $product->name . ' ditambahkan ke wishlist.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    |
    | Menghapus produk tertentu dari wishlist user yang sedang login.
    |
    */

    public function destroy(Product $product): RedirectResponse
    {
        Wishlist::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->delete();

        return back()->with(
            'wishlist_removed',
            $product->name . ' dihapus dari wishlist.'
        );
    }
}