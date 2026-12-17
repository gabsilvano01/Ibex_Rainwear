<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Menampilkan semua Wishlist milik user yang login.
     */
    public function index(): View
    {
        $userId = Auth::guard('web')->id();

        $wishlists = Wishlist::query()
            ->with('product')
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * Toggle Wishlist: tambah jika belum ada, hapus jika sudah ada.
     */
    public function toggle(Product $product): JsonResponse|RedirectResponse
    {
        $userId = Auth::guard('web')->id();

        $wishlist = Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            $added = false;
            $message = $product->name . ' dihapus dari Wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $product->id,
            ]);

            $added = true;
            $message = $product->name . ' ditambahkan ke Wishlist.';
        }

        $count = Wishlist::query()
            ->where('user_id', $userId)
            ->count();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with(
            $added ? 'wishlist_added' : 'wishlist_removed',
            $message
        );
    }

    /**
     * Menghapus produk tertentu dari Wishlist.
     */
    public function destroy(Product $product): JsonResponse|RedirectResponse
    {
        $userId = Auth::guard('web')->id();

        $deleted = Wishlist::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->delete();

        $count = Wishlist::query()
            ->where('user_id', $userId)
            ->count();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'removed' => $deleted > 0,
                'count' => $count,
                'message' => $deleted
                    ? $product->name . ' dihapus dari Wishlist.'
                    : 'Produk tidak ditemukan di Wishlist.',
            ]);
        }

        if ($deleted) {
            return back()->with(
                'wishlist_removed',
                $product->name . ' berhasil dihapus dari Wishlist.'
            );
        }

        return back()->with(
            'info',
            'Produk tersebut tidak ditemukan di Wishlist.'
        );
    }
}
