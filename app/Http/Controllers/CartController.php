<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Services\ProductPurchaseService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected ProductPurchaseService $purchaseService;

    public function __construct(ProductPurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }


    /*
    |--------------------------------------------------------------------------
    | CART INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $user = auth()->user();

        $cartItems = Cart::with('product.category')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $total = 0;

        foreach ($cartItems as $item) {
            $total += $item->getSubtotal($user);
        }

        return view('cart.index', compact(
            'cartItems',
            'total'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART
    |--------------------------------------------------------------------------
    */

    public function add(Request $request, Product $product)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $quantity = (int) $validated['quantity'];

        $cart = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = $quantity;

        if ($cart) {
            $newQuantity = $cart->quantity + $quantity;
        }

        $this->purchaseService->validateQuantity(
            $product,
            $user,
            $newQuantity
        );

        if ($cart) {

            $cart->update([
                'quantity' => $newQuantity,
            ]);

        } else {

            Cart::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan ke keranjang.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE QUANTITY
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Cart $cart)
    {
        $user = auth()->user();

        abort_unless(
            $cart->user_id === $user->id,
            403
        );

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $quantity = (int) $validated['quantity'];

        $product = $cart->product;

        if (!$product) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Produk sudah tidak tersedia.'
                );
        }

        $this->purchaseService->validateQuantity(
            $product,
            $user,
            $quantity
        );

        $cart->update([
            'quantity' => $quantity,
        ]);

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Jumlah produk berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | REMOVE FROM CART
    |--------------------------------------------------------------------------
    */

    public function remove(Cart $cart)
    {
        $user = auth()->user();

        abort_unless(
            $cart->user_id === $user->id,
            403
        );

        $cart->delete();

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Produk berhasil dihapus dari keranjang.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CLEAR CART
    |--------------------------------------------------------------------------
    */

    public function clear()
    {
        $user = auth()->user();

        Cart::where('user_id', $user->id)
            ->delete();

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Keranjang berhasil dikosongkan.'
            );
    }
}
