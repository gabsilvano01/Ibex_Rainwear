<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class MidtransPaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran Midtrans.
     */
    public function show(Request $request, Order $order)
    {
        // Pastikan pelanggan sudah login dan memiliki pesanan.
        abort_unless(
            $request->user()
            && (int) $order->user_id === (int) $request->user()->id,
            404
        );

        // Pastikan pesanan menggunakan Midtrans QRIS.
        abort_unless(
            $order->payment_type === 'midtrans'
            && $order->payment_method === 'qris',
            404
        );

        // Jika pembayaran sudah berhasil.
        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Pembayaran pesanan sudah berhasil.');
        }

        // Jika status pembayaran bukan pending.
        if ($order->payment_status !== 'pending') {
            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Pesanan ini tidak dapat dibayar karena status pembayaran sudah berubah.'
                );
        }

        // Periksa masa berlaku pembayaran.
        // Jangan mengubah status atau stok di sini karena
        // perubahan tersebut harus ditangani secara aman
        // melalui proses webhook/penanganan kedaluwarsa.
        if (
            $order->payment_expires_at
            && now()->greaterThanOrEqualTo($order->payment_expires_at)
        ) {
            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Waktu pembayaran telah berakhir. Silakan periksa status pesanan Anda.'
                );
        }

        // Pastikan Snap Token tersedia.
        if (empty($order->snap_token)) {
            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Token pembayaran tidak ditemukan. Silakan hubungi admin.'
                );
        }

        // Pastikan Client Key tersedia.
        $clientKey = config('midtrans.client_key');

        if (empty($clientKey)) {
            report(new \RuntimeException(
                'Midtrans Client Key belum dikonfigurasi.'
            ));

            return redirect()
                ->route('orders.show', $order)
                ->with(
                    'error',
                    'Layanan pembayaran sedang mengalami gangguan. Silakan coba kembali nanti.'
                );
        }

        // Ambil detail pesanan.
        $order->loadMissing('items.product');

        return view('payments.midtrans', [
            'order' => $order,
            'snapToken' => $order->snap_token,
            'clientKey' => $clientKey,
            'isProduction' => (bool) config(
                'midtrans.is_production',
                false
            ),
        ]);
    }
}
