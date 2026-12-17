<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\OrderStockRestorationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Membuat order dari produk yang dipilih di cart.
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

            // Ambil cart user.
            $cartModel = $user->cart()->first();

            if (!$cartModel) {
                abort(422, 'Keranjang tidak ditemukan.');
            }

            $cart = $cartModel->items ?? [];

            // Siapkan produk yang dipilih.
            $selectedProducts = [];

            foreach ($validated['selected'] as $slug) {

                if (!isset($cart[$slug])) {
                    abort(
                        422,
                        'Produk yang dipilih tidak ditemukan di keranjang.'
                    );
                }

                $cartItem = $cart[$slug];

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

                $quantity = (int) ($cartItem['quantity'] ?? 1);

                if ($quantity < 1) {
                    abort(422, 'Jumlah produk tidak valid.');
                }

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

            // Hitung total order.
            $totalAmount = 0;

            foreach ($selectedProducts as $item) {
                $product = $item['product'];
                $quantity = $item['quantity'];

                $totalAmount +=
                    (float) $product->price * $quantity;
            }

            // Buat order.
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'total_amount' => $totalAmount,
                'payment_method' => null,
                'payment_status' => 'pending',
                'status' => 'pending',
                'shipping_address' => null,
            ]);

            // Buat order items dan kurangi stok.
            foreach ($selectedProducts as $item) {

                $product = $item['product'];
                $quantity = $item['quantity'];

                $price = (float) $product->price;
                $subtotal = $price * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'discount' => 0,
                    'is_agent_discount' => false,
                    'purchase_type' => 'regular',

                    // Metadata untuk pengembalian stok.
                    'stock_source' => 'regular',
                    'stock_quantity' => $quantity,
                    'pcs_per_bag' => null,

                    'subtotal' => $subtotal,
                ]);

                // Kurangi stok database.
                $product->decrement('stock', $quantity);

                // Hapus produk dari cart.
                unset($cart[$product->slug]);
            }

            // Simpan cart ke database.
            $cartModel->update([
                'items' => $cart,
            ]);

            // Update session cart.
            session()->put('cart', $cart);

            return $order;
        });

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
     * Membatalkan order milik user yang sedang login.
     *
     * Pengembalian stok dilakukan melalui
     * OrderStockRestorationService agar sumber stok
     * tetap sesuai dengan jenis pembeliannya.
     */
    public function cancel(
        Order $order,
        OrderStockRestorationService $stockRestoration
    ): RedirectResponse {

        DB::transaction(function () use (
            $order,
            $stockRestoration
        ) {

            // Kunci order agar tidak diproses bersamaan.
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            // Pastikan order milik user yang login.
            abort_unless(
                (int) $lockedOrder->user_id === (int) auth()->id(),
                403
            );

            // Cegah pembatalan berulang.
            if ($lockedOrder->isCancelled()) {
                abort(422, 'Pesanan sudah dibatalkan.');
            }

            // Pesanan selesai tidak dapat dibatalkan.
            if ($lockedOrder->isCompleted()) {
                abort(
                    422,
                    'Pesanan yang sudah selesai tidak dapat dibatalkan.'
                );
            }

            /*
             * Kembalikan stok berdasarkan stock_source
             * dan stock_quantity setiap order item.
             *
             * Service juga memiliki perlindungan agar
             * stok tidak dikembalikan dua kali.
             */
            $stockRestoration->restore($lockedOrder);

            // Pembayaran pending tidak boleh diproses
            // kembali sebagai pembayaran aktif.
            if ($lockedOrder->payment_status === 'pending') {
                $lockedOrder->payment_status = 'failed';
            }

            // Jika sudah paid, status pembayaran tetap paid.
            // Proses refund harus dilakukan secara terpisah.
            $lockedOrder->status = 'cancelled';
            $lockedOrder->save();
        });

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
                strtoupper(Str::random(5));

        } while (
            Order::where(
                'order_number',
                $orderNumber
            )->exists()
        );

        return $orderNumber;
    }
}
