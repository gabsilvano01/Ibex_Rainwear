<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Membuat order dari produk yang dipilih di cart.
     *
     * Alur:
     * Cart
     * → pilih produk
     * → cek produk & stok database
     * → buat Order
     * → buat Order Items
     * → kurangi stok
     * → hapus produk dari cart
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'selected' => [
                'required',
                'array',
                'min:1',
            ],

            'selected.*' => [
                'required',
                'string',
            ],
        ]);

        $user = auth()->user();

        $order = DB::transaction(function () use ($validated, $user) {

            /*
            |--------------------------------------------------------------------------
            | AMBIL CART USER
            |--------------------------------------------------------------------------
            */

            $cartModel = $user->cart()->first();

            if (!$cartModel) {
                abort(422, 'Keranjang tidak ditemukan.');
            }

            $cart = $cartModel->items ?? [];

            /*
            |--------------------------------------------------------------------------
            | SIAPKAN PRODUK YANG DIPILIH
            |--------------------------------------------------------------------------
            */

            $selectedProducts = [];

            foreach ($validated['selected'] as $slug) {

                if (!isset($cart[$slug])) {
                    abort(
                        422,
                        'Produk yang dipilih tidak ditemukan di keranjang.'
                    );
                }

                $cartItem = $cart[$slug];

                /*
                |--------------------------------------------------------------------------
                | AMBIL PRODUK DARI DATABASE
                |--------------------------------------------------------------------------
                */

                $product = Product::query()
                    ->where('slug', $slug)
                    ->where('status', true)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    abort(
                        422,
                        'Produk "' .
                        ($cartItem['name'] ?? $slug) .
                        '" sudah tidak tersedia.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | JUMLAH PRODUK
                |--------------------------------------------------------------------------
                */

                $quantity = (int) ($cartItem['quantity'] ?? 1);

                if ($quantity < 1) {
                    abort(
                        422,
                        'Jumlah produk tidak valid.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | CEK STOK DATABASE
                |--------------------------------------------------------------------------
                */

                if ($product->stock < $quantity) {
                    abort(
                        422,
                        "Stok {$product->name} tidak mencukupi. " .
                        "Sisa stok: {$product->stock}."
                    );
                }

                $selectedProducts[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | HITUNG TOTAL ORDER
            |--------------------------------------------------------------------------
            */

            $totalAmount = 0;

            foreach ($selectedProducts as $item) {

                $product = $item['product'];
                $quantity = $item['quantity'];

                $totalAmount +=
                    (float) $product->price * $quantity;
            }

            /*
            |--------------------------------------------------------------------------
            | BUAT ORDER
            |--------------------------------------------------------------------------
            */

            $order = Order::create([
                'user_id' => $user->id,

                'order_number' => $this->generateOrderNumber(),

                'total_amount' => $totalAmount,

                'payment_method' => null,

                'payment_status' => 'pending',

                'status' => 'pending',

                'shipping_address' => null,
            ]);

            /*
            |--------------------------------------------------------------------------
            | BUAT ORDER ITEMS + KURANGI STOK
            |--------------------------------------------------------------------------
            */

            foreach ($selectedProducts as $item) {

                $product = $item['product'];
                $quantity = $item['quantity'];

                $price = (float) $product->price;

                $subtotal = $price * $quantity;

                /*
                | Simpan detail produk yang dibeli
                */

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                /*
                | Kurangi stok database
                */

                $product->decrement(
                    'stock',
                    $quantity
                );

                /*
                | Hapus produk dari cart
                */

                unset($cart[$product->slug]);
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN CART KE DATABASE
            |--------------------------------------------------------------------------
            */

            $cartModel->update([
                'items' => $cart,
            ]);

            /*
            |--------------------------------------------------------------------------
            | UPDATE SESSION CART
            |--------------------------------------------------------------------------
            */

            session()->put(
                'cart',
                $cart
            );

            return $order;
        });

        /*
        |--------------------------------------------------------------------------
        | REDIRECT SETELAH ORDER BERHASIL
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Pesanan ' .
                $order->order_number .
                ' berhasil dibuat.'
            );
    }

    /**
     * Membatalkan order.
     *
     * Jika order dibatalkan:
     * → stok dikembalikan
     * → status order menjadi cancelled
     */
    public function cancel(Order $order): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | PASTIKAN ORDER MILIK USER YANG LOGIN
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $order->user_id === auth()->id(),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | CEK STATUS ORDER
        |--------------------------------------------------------------------------
        */

        if ($order->isCancelled()) {
            return back()->with(
                'error',
                'Pesanan sudah dibatalkan.'
            );
        }

        if ($order->isCompleted()) {
            return back()->with(
                'error',
                'Pesanan yang sudah selesai tidak dapat dibatalkan.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | KEMBALIKAN STOK
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($order) {

            $order->load('items');

            foreach ($order->items as $item) {

                Product::query()
                    ->where('id', $item->product_id)
                    ->lockForUpdate()
                    ->increment(
                        'stock',
                        $item->quantity
                    );
            }

            /*
            | Ubah status order
            */

            $order->update([
                'status' => 'cancelled',
            ]);
        });

        /*
        |--------------------------------------------------------------------------
        | KEMBALI KE HALAMAN SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Pesanan dibatalkan dan stok produk dikembalikan.'
        );
    }

    /**
     * Generate nomor order unik.
     *
     * Contoh:
     * IBEX-20260923123045-X7K9P
     */
    private function generateOrderNumber(): string
    {
        do {

            $orderNumber =
                'IBEX-' .
                now()->format('YmdHis') .
                '-' .
                strtoupper(
                    Str::random(5)
                );

        } while (
            Order::where(
                'order_number',
                $orderNumber
            )->exists()
        );

        return $orderNumber;
    }
}