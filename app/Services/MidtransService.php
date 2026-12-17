<?php

namespace App\Services;

use App\Models\Membership;
use App\Models\Order;
use Midtrans\Config;
use Midtrans\Snap;
use RuntimeException;

class MidtransService
{
    /**
     * Mengatur konfigurasi Midtrans Sandbox atau Production.
     */
    private function configure(): void
    {
        $serverKey = config('midtrans.server_key');

        if (empty($serverKey)) {
            throw new RuntimeException(
                'Midtrans Server Key belum diatur di file .env.'
            );
        }

        Config::$serverKey = $serverKey;

        Config::$isProduction = (bool) config(
            'midtrans.is_production',
            false
        );

        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * Membuat Snap Token untuk pembayaran pesanan reguler.
     *
     * Fungsi ini dipertahankan agar checkout yang sudah berjalan
     * tidak mengalami perubahan.
     */
    public function createSnapToken(Order $order): string
    {
        $this->configure();

        $order->loadMissing(['user', 'items.product']);

        $user = $order->user;

        if (!$user) {
            throw new RuntimeException(
                'Data pelanggan untuk pesanan ini tidak ditemukan.'
            );
        }

        $midtransOrderId = preg_replace(
            '/[^A-Za-z0-9._~-]+/',
            '-',
            trim((string) $order->order_number)
        );

        $midtransOrderId = trim((string) $midtransOrderId, '-');

        if (
            empty($midtransOrderId) ||
            strlen($midtransOrderId) > 50
        ) {
            throw new RuntimeException(
                'Nomor pesanan tidak valid untuk transaksi Midtrans.'
            );
        }

        $grossAmount = (int) round(
            (float) $order->grand_total
        );

        if ($grossAmount <= 0) {
            throw new RuntimeException(
                'Total pembayaran pesanan tidak valid.'
            );
        }

        $customerName = trim((string) $user->name);

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],

            'expiry' => [
                'start_time' => now('Asia/Jakarta')
                    ->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 15,
            ],

            'page_expiry' => [
                'duration' => 1,
                'unit' => 'days',
            ],

            'item_details' => [
                [
                    'id' => 'ORDER-' . $order->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Pesanan IBEX Rainwear',
                ],
            ],

            'customer_details' => [
                'first_name' => $customerName !== ''
                    ? $customerName
                    : 'Pelanggan IBEX',

                'email' => $user->email,
            ],

            'callbacks' => [
                'finish' => route('orders.show', $order),
            ],

            'enabled_payments' => [
                'other_qris',
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Membuat Snap Token untuk pembayaran Premium Membership.
     *
     * Pembayaran Premium hanya menggunakan QRIS.
     */
    public function createPremiumSnapToken(Membership $membership): string
    {
        $this->configure();

        $membership->loadMissing('user');

        $user = $membership->user;

        if (!$user) {
            throw new RuntimeException(
                'Data pengguna Premium tidak ditemukan.'
            );
        }

        if ($membership->status !== 'pending') {
            throw new RuntimeException(
                'Transaksi Premium ini tidak lagi berstatus pending.'
            );
        }

        if ($membership->payment_status !== 'pending') {
            throw new RuntimeException(
                'Status pembayaran Premium tidak valid.'
            );
        }

        $midtransOrderId = trim(
            (string) $membership->midtrans_order_id
        );

        if (
            empty($midtransOrderId) ||
            strlen($midtransOrderId) > 50 ||
            !preg_match('/^[A-Za-z0-9._~-]+$/', $midtransOrderId)
        ) {
            throw new RuntimeException(
                'Nomor transaksi Premium tidak valid untuk Midtrans.'
            );
        }

        $grossAmount = (int) round(
            (float) $membership->price
        );

        if ($grossAmount <= 0) {
            throw new RuntimeException(
                'Harga Premium tidak valid.'
            );
        }

        $durationMonths = max(
            1,
            (int) ($membership->duration_months ?: 8)
        );

        $customerName = trim((string) $user->name);

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],

            // Pembayaran berlaku selama 15 menit.
            'expiry' => [
                'start_time' => now('Asia/Jakarta')
                    ->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 15,
            ],

            'page_expiry' => [
                'duration' => 1,
                'unit' => 'days',
            ],

            'item_details' => [
                [
                    'id' => 'PREMIUM-' . $membership->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'IBEX Premium ' . $durationMonths . ' Bulan',
                ],
            ],

            'customer_details' => [
                'first_name' => $customerName !== ''
                    ? $customerName
                    : 'Member IBEX',

                'email' => $user->email,
            ],

            'callbacks' => [
                'finish' => route(
                    'premium.payment.success',
                    $membership->id
                ),
            ],

            // Hanya QRIS.
            'enabled_payments' => [
                'other_qris',
            ],
        ];

        return Snap::getSnapToken($params);
    }
}
