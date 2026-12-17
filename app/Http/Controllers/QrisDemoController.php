<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStockRestorationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QrisDemoController extends Controller
{
    /**
     * Dependency injection untuk pengembalian stok.
     */
    public function __construct(
        private OrderStockRestorationService $stockRestoration
    ) {
    }

    /**
     * Memastikan QRIS DEMO hanya berjalan di local/testing.
     */
    private function ensureDemoEnvironment(): void
    {
        abort_unless(
            app()->environment(['local', 'testing']),
            404
        );
    }

    /**
     * Memastikan pesanan merupakan milik pengguna yang login.
     */
    private function ensureOrderOwner(Order $order): void
    {
        abort_unless(
            (int) $order->user_id === (int) Auth::id(),
            403
        );

        abort_unless(
            $order->payment_type === 'demo',
            404
        );

        abort_unless(
            $order->payment_method === 'qris',
            404
        );
    }

    /**
     * Tampilkan halaman pembayaran QRIS DEMO.
     */
    public function show(Order $order)
    {
        $this->ensureDemoEnvironment();
        $this->ensureOrderOwner($order);

        // Periksa apakah pembayaran sudah kedaluwarsa.
        if (
            $order->payment_status === 'pending' &&
            $order->payment_expires_at &&
            now()->greaterThanOrEqualTo($order->payment_expires_at)
        ) {
            $this->finishPayment($order, 'expired');

            $order->refresh();
        }

        // Jika pembayaran sudah diproses, jangan tampilkan QR kembali.
        if ($order->payment_status !== 'pending') {
            return redirect()
                ->route('checkout.index')
                ->with(
                    'info',
                    'Pembayaran pesanan ini sudah diproses.'
                );
        }

        $order->load('items.product');

        return view('payments.qris-demo', compact('order'));
    }

    /**
     * Simulasi pembayaran berhasil atau gagal.
     */
    public function simulate(Request $request, Order $order)
    {
        $this->ensureDemoEnvironment();
        $this->ensureOrderOwner($order);

        $validated = $request->validate([
            'result' => [
                'required',
                'in:success,failed',
            ],
        ]);

        $result = $this->finishPayment(
            $order,
            $validated['result']
        );

        // Pembayaran berhasil: langsung menuju Pesanan Saya.
        if ($result === 'success') {
            return redirect()
                ->route('orders.index')
                ->with(
                    'success',
                    'Pembayaran berhasil! Pesanan kamu sedang diproses.'
                );
        }

        // Pembayaran kedaluwarsa.
        if ($result === 'expired') {
            return redirect()
                ->route('orders.index')
                ->with(
                    'error',
                    'Waktu pembayaran telah habis. Pesanan dibatalkan.'
                );
        }

        // Pembayaran gagal.
        return redirect()
            ->route('orders.index')
            ->with(
                'error',
                'Simulasi pembayaran gagal. Silakan periksa riwayat pesanan.'
            );
    }

    /**
     * Memproses status pembayaran secara aman.
     *
     * Menggunakan database transaction dan lockForUpdate
     * untuk mencegah pembayaran diproses bersamaan.
     */
    private function finishPayment(
        Order $order,
        string $result
    ): string {
        return DB::transaction(function () use ($order, $result) {

            $lockedOrder = Order::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan transaksi masih merupakan QRIS DEMO.
            if (
                $lockedOrder->payment_type !== 'demo' ||
                $lockedOrder->payment_method !== 'qris'
            ) {
                abort(404);
            }

            // Mencegah transaksi diproses lebih dari satu kali.
            if ($lockedOrder->payment_status !== 'pending') {
                return $lockedOrder->payment_status === 'paid'
                    ? 'success'
                    : 'failed';
            }

            // Periksa batas waktu sebelum memproses pembayaran.
            // Pembayaran tidak boleh berhasil setelah kedaluwarsa.
            if (
                $lockedOrder->payment_expires_at &&
                now()->greaterThanOrEqualTo(
                    $lockedOrder->payment_expires_at
                )
            ) {
                $result = 'expired';
            }

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN BERHASIL
            |--------------------------------------------------------------------------
            */

            if ($result === 'success') {
                $lockedOrder->payment_status = 'paid';
                $lockedOrder->paid_at = now();
                $lockedOrder->status = 'processing';

                $lockedOrder->save();

                // Stok tetap berkurang karena pembayaran berhasil.
                return 'success';
            }

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN GAGAL / KEDALUWARSA
            |--------------------------------------------------------------------------
            */

            // Gunakan service pusat untuk mengembalikan stok.
            // Jika gagal, seluruh transaksi akan rollback.
            $this->stockRestoration->restore($lockedOrder);

            $lockedOrder->payment_status = 'failed';
            $lockedOrder->status = 'cancelled';

            $lockedOrder->save();

            return $result;
        });
    }
}
