<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Membership;
use App\Services\OrderStockRestorationService;
use App\Services\AgentStockTransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use RuntimeException;
use Throwable;

class MidtransWebhookController extends Controller
{
    /**
     * Normalisasi nomor pesanan.
     *
     * Spasi dan tanda hubung tidak dianggap sebagai bagian identitas
     * nomor pesanan, karena format dari aplikasi dan Midtrans bisa berbeda.
     */
    private function normalizeOrderId(string $orderNumber): string
    {
        return (string) preg_replace(
            '/[\\s-]+/',
            '',
            strtoupper(trim($orderNumber))
        );
    }

    /**
     * Normalisasi nominal untuk perbandingan.
     */
    private function normalizeAmount($amount): string
    {
        if (
            !is_scalar($amount) ||
            !is_numeric($amount) ||
            !is_finite((float) $amount) ||
            (float) $amount <= 0
        ) {
            throw new RuntimeException('Nominal pembayaran tidak valid.');
        }

        return number_format((float) $amount, 2, '.', '');
    }

    /**
     * Verifikasi transaksi langsung melalui Status API Midtrans.
     *
     * Digunakan sebagai alternatif apabila signature webhook
     * tidak cocok. Status API diautentikasi menggunakan Server Key.
     */
    private function verifyWithStatusApi(
        string $orderId,
        string $serverKey,
        object $notification
    ): object {
        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config(
            'midtrans.is_production',
            false
        );
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $response = Transaction::status($orderId);

        $status = is_object($response)
            ? $response
            : (object) $response;

        // Pastikan API mengembalikan transaksi yang diminta.
        if (
            empty($status->order_id) ||
            $this->normalizeOrderId((string) $status->order_id)
                !== $this->normalizeOrderId($orderId)
        ) {
            throw new RuntimeException(
                'Order ID Status API tidak cocok.'
            );
        }

        // Pastikan data transaksi dan metode pembayaran tersedia.
        if (
            !isset($status->gross_amount) ||
            !isset($status->transaction_status) ||
            !isset($status->status_code) ||
            !isset($status->payment_type)
        ) {
            throw new RuntimeException(
                'Data Status API tidak lengkap.'
            );
        }

        // Seluruh transaksi IBEX melalui Midtrans wajib menggunakan QRIS.
        if ((string) $status->payment_type !== 'qris') {
            throw new RuntimeException(
                'Metode pembayaran Status API bukan QRIS.'
            );
        }

        // Cocokkan transaction ID jika keduanya tersedia.
        $notificationTransactionId =
            (string) ($notification->transaction_id ?? '');

        $apiTransactionId =
            (string) ($status->transaction_id ?? '');

        if (
            $notificationTransactionId !== '' &&
            $apiTransactionId !== '' &&
            $notificationTransactionId !== $apiTransactionId
        ) {
            throw new RuntimeException(
                'Transaction ID Status API tidak cocok.'
            );
        }

        // Cocokkan merchant ID jika tersedia di kedua respons.
        $notificationMerchantId =
            (string) ($notification->merchant_id ?? '');

        $apiMerchantId =
            (string) ($status->merchant_id ?? '');

        if (
            $notificationMerchantId !== '' &&
            $apiMerchantId !== '' &&
            $notificationMerchantId !== $apiMerchantId
        ) {
            throw new RuntimeException(
                'Merchant ID Status API tidak cocok.'
            );
        }

        // Pastikan nominal Status API numerik dan lebih besar dari nol.
        $this->normalizeAmount($status->gross_amount);

        Log::info(
            'Verifikasi pembayaran berhasil melalui Midtrans Status API.',
            [
                'order_id' => $orderId,
                'transaction_id' => $apiTransactionId,
                'transaction_status' => $status->transaction_status,
            ]
        );

        return $status;
    }

    /**
     * Memproses notifikasi pembayaran Premium Membership.
     *
     * Return true jika order ID merupakan transaksi Premium.
     * Return false jika bukan transaksi Premium.
     */
    private function processMembershipNotification(
        string $orderId,
        string $transactionStatus,
        string $fraudStatus,
        string $transactionId,
        string $paymentType,
        string $grossAmount
    ): bool {
        return DB::transaction(function () use (
            $orderId,
            $transactionStatus,
            $fraudStatus,
            $transactionId,
            $paymentType,
            $grossAmount
        ) {
            $membership = Membership::query()
                ->where('midtrans_order_id', $orderId)
                ->lockForUpdate()
                ->first();

            // Bukan transaksi Premium. Lanjutkan ke proses Order.
            if (!$membership) {
                return false;
            }

            // Pastikan nominal pembayaran sesuai transaksi.
            try {
                $expectedAmount = $this->normalizeAmount($membership->price);
                $receivedAmount = $this->normalizeAmount($grossAmount);
            } catch (RuntimeException $exception) {
                Log::error('Nominal pembayaran Premium tidak valid.', [
                    'membership_id' => $membership->id,
                    'order_id' => $orderId,
                    'error' => $exception->getMessage(),
                ]);

                return true;
            }

            if ($expectedAmount !== $receivedAmount) {
                Log::error('Nominal pembayaran Premium tidak cocok.', [
                    'membership_id' => $membership->id,
                    'order_id' => $orderId,
                    'expected_amount' => $expectedAmount,
                    'received_amount' => $receivedAmount,
                ]);

                return true;
            }

            // Transaksi Premium ini hanya boleh dibayar dengan QRIS.
            if ($paymentType !== 'qris') {
                Log::warning('Metode pembayaran Premium bukan QRIS.', [
                    'membership_id' => $membership->id,
                    'order_id' => $orderId,
                    'payment_type' => $paymentType,
                ]);

                return true;
            }

            // Simpan ID transaksi Midtrans jika tersedia.
            if ($transactionId !== '') {
                $membership->midtrans_transaction_id = $transactionId;
            }

            // Cegah notifikasi berulang mengaktifkan ulang membership.
            if (
                $membership->status === 'active' &&
                $membership->payment_status === 'paid'
            ) {
                $membership->save();

                return true;
            }

            // Hanya transaksi pending yang dapat diproses.
            if (
                $membership->status !== 'pending' ||
                $membership->payment_status !== 'pending'
            ) {
                $membership->save();

                return true;
            }

            // Pembayaran berhasil.
            $paymentSuccessful =
                $transactionStatus === 'settlement' ||
                (
                    $transactionStatus === 'capture' &&
                    $fraudStatus === 'accept'
                );

            if ($paymentSuccessful) {
                $startedAt = now();

                $durationMonths = max(
                    1,
                    (int) ($membership->duration_months ?: 8)
                );

                $membership->status = 'active';
                $membership->payment_status = 'paid';
                $membership->started_at = $startedAt;
                $membership->expired_at = $startedAt
                    ->copy()
                    ->addMonths($durationMonths);

                $membership->save();

                Log::info('Premium Membership berhasil diaktifkan melalui Midtrans.', [
                    'membership_id' => $membership->id,
                    'user_id' => $membership->user_id,
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                    'duration_months' => $durationMonths,
                ]);

                return true;
            }

            // Pembayaran masih menunggu.
            if ($transactionStatus === 'pending') {
                $membership->save();

                return true;
            }

            // Pembayaran gagal, dibatalkan, atau kedaluwarsa.
            if (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {
                $membership->status = 'cancelled';
                $membership->payment_status = 'failed';
                $membership->save();

                Log::warning('Pembayaran Premium gagal atau kedaluwarsa.', [
                    'membership_id' => $membership->id,
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);

                return true;
            }

            // Refund tidak otomatis mengubah status membership.
            if (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
                Log::warning('Refund transaksi Premium memerlukan pemeriksaan admin.', [
                    'membership_id' => $membership->id,
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);

                return true;
            }

            $membership->save();

            return true;
        });
    }

    /**
     * Menerima dan memproses notifikasi pembayaran Midtrans.
     */
    public function handle(
    Request $request,
    OrderStockRestorationService $stockRestoration,
    AgentStockTransferService $agentStockTransfer
) {
        try {
            /*
             * 1. AMBIL SERVER KEY
             */
            $serverKey = trim(
                (string) config('midtrans.server_key', '')
            );

            if ($serverKey === '') {
                Log::error(
                    'Midtrans Server Key belum dikonfigurasi.'
                );

                return response()->json([
                    'message' => 'Midtrans configuration error.',
                ], 500);
            }

            /*
             * 2. BACA PAYLOAD
             */
            $rawPayload = $request->getContent();

            $notification = json_decode($rawPayload);

            if (
                !is_object($notification) ||
                json_last_error() !== JSON_ERROR_NONE
            ) {
                Log::warning(
                    'Payload notifikasi Midtrans tidak valid.'
                );

                return response()->json([
                    'message' => 'Invalid notification payload.',
                ], 400);
            }

            /*
             * 3. AMBIL DATA NOTIFIKASI
             */
            $transactionStatus = (string) (
                $notification->transaction_status ?? ''
            );

            $fraudStatus = (string) (
                $notification->fraud_status ?? ''
            );

            $transactionId = (string) (
                $notification->transaction_id ?? ''
            );

            $midtransOrderId = (string) (
                $notification->order_id ?? ''
            );

            $paymentType = (string) (
                $notification->payment_type ?? ''
            );

            $statusCode = (string) (
                $notification->status_code ?? ''
            );

            $grossAmount = (string) (
                $notification->gross_amount ?? ''
            );

            $signatureKey = (string) (
                $notification->signature_key ?? ''
            );

            /*
             * 4. VALIDASI DATA WAJIB
             */
            if (
                $midtransOrderId === '' ||
                $statusCode === '' ||
                $grossAmount === '' ||
                $signatureKey === ''
            ) {
                Log::warning(
                    'Data notifikasi Midtrans tidak lengkap.',
                    [
                        'order_id' => $midtransOrderId,
                    ]
                );

                return response()->json([
                    'message' => 'Incomplete notification data.',
                ], 400);
            }

            /*
             * 5. VERIFIKASI SIGNATURE
             *
             * SHA512(order_id + status_code + gross_amount + Server Key)
             */
            $expectedSignature = hash(
                'sha512',
                $midtransOrderId .
                $statusCode .
                $grossAmount .
                $serverKey
            );

            $signatureValid = hash_equals(
                $expectedSignature,
                trim($signatureKey)
            );

            /*
             * 6. FALLBACK STATUS API
             *
             * Jika signature tidak cocok, periksa transaksi
             * langsung ke Midtrans menggunakan Server Key.
             */
            if (!$signatureValid) {
                Log::warning(
                    'Signature webhook tidak cocok. Mencoba Status API.',
                    [
                        'order_id' => $midtransOrderId,
                        'status_code' => $statusCode,
                    ]
                );

                try {
                    $apiStatus = $this->verifyWithStatusApi(
                        $midtransOrderId,
                        $serverKey,
                        $notification
                    );
                } catch (Throwable $apiException) {
                    Log::error(
                        'Verifikasi Midtrans Status API gagal.',
                        [
                            'order_id' => $midtransOrderId,
                            'error' => $apiException->getMessage(),
                        ]
                    );

                    // Beri kesempatan Midtrans mengirim ulang notifikasi.
                    return response()->json([
                        'message' => 'Payment verification temporarily failed.',
                    ], 503);
                }

                /*
                 * Gunakan data resmi dari Status API,
                 * bukan data status yang belum terverifikasi.
                 */
                $transactionStatus = (string) (
                    $apiStatus->transaction_status
                );

                $fraudStatus = (string) (
                    $apiStatus->fraud_status ?? ''
                );

                $transactionId = (string) (
                    $apiStatus->transaction_id ?? ''
                );

                $paymentType = (string) (
                    $apiStatus->payment_type ?? ''
                );

                $statusCode = (string) (
                    $apiStatus->status_code
                );

                $grossAmount = (string) (
                    $apiStatus->gross_amount
                );
            }

            /*
             * 7. CEK TRANSAKSI PREMIUM
             *
             * Jika order ID ditemukan pada tabel memberships, proses
             * sebagai pembayaran Premium dan jangan lanjut ke Order.
             */
            $isPremiumTransaction = $this->processMembershipNotification(
                $midtransOrderId,
                $transactionStatus,
                $fraudStatus,
                $transactionId,
                $paymentType,
                $grossAmount
            );

            if ($isPremiumTransaction) {
                return response()->json([
                    'message' => 'Premium notification processed.',
                ], 200);
            }

            /*
             * 8. PROSES TRANSAKSI ORDER
             */
           DB::transaction(function () use (
    $midtransOrderId,
    $transactionStatus,
    $fraudStatus,
    $transactionId,
    $paymentType,
    $grossAmount,
    $stockRestoration,
    $agentStockTransfer
) {
                /*
                 * Cari dan kunci pesanan yang sesuai.
                 */
                $normalizedOrderId = $this->normalizeOrderId(
                    $midtransOrderId
                );

                $order = Order::query()
                    ->where('payment_type', 'midtrans')
                    ->where('payment_method', 'qris')
                    ->whereRaw(
                        "REPLACE(REPLACE(UPPER(order_number), ' ', ''), '-', '') = ?",
                        [$normalizedOrderId]
                    )
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    Log::warning(
                        'Pesanan Midtrans tidak ditemukan.',
                        [
                            'order_id' => $midtransOrderId,
                        ]
                    );

                    return;
                }

                /*
                 * 8. VALIDASI METODE PEMBAYARAN
                 */
                if (
                    $order->payment_type !== 'midtrans' ||
                    $order->payment_method !== 'qris'
                ) {
                    Log::warning(
                        'Notifikasi bukan pesanan Midtrans QRIS.',
                        [
                            'order_id' => $midtransOrderId,
                        ]
                    );

                    return;
                }

                /*
                 * 9. VALIDASI METODE DAN NOMINAL
                 */
                if ($paymentType !== 'qris') {
                    Log::warning(
                        'Metode pembayaran dari Midtrans bukan QRIS.',
                        [
                            'order_id' => $midtransOrderId,
                            'payment_type' => $paymentType,
                        ]
                    );

                    return;
                }

                try {
                    $expectedAmount = $this->normalizeAmount($order->grand_total);
                    $receivedAmount = $this->normalizeAmount($grossAmount);
                } catch (RuntimeException $exception) {
                    Log::error(
                        'Nominal pembayaran Midtrans tidak valid.',
                        [
                            'order_id' => $midtransOrderId,
                            'error' => $exception->getMessage(),
                        ]
                    );

                    return;
                }

                if ($expectedAmount !== $receivedAmount) {
                    Log::error(
                        'Nominal pembayaran Midtrans tidak cocok.',
                        [
                            'order_id' => $midtransOrderId,
                            'expected_amount' => $expectedAmount,
                            'received_amount' => $receivedAmount,
                        ]
                    );

                    return;
                }

                /*
                 * 10. PENANGANAN REFUND
                 */
                if (in_array(
                    $transactionStatus,
                    ['refund', 'partial_refund'],
                    true
                )) {
                    Log::warning(
                        'Notifikasi refund Midtrans diterima. Perlu pemeriksaan manual.',
                        [
                            'order_id' => $midtransOrderId,
                            'transaction_id' => $transactionId,
                            'transaction_status' => $transactionStatus,
                        ]
                    );

                    return;
                }

                /*
                 * 11. SIMPAN TRANSACTION ID
                 */
                if ($transactionId !== '') {
                    $order->midtrans_transaction_id = $transactionId;
                }

                /*
                 * 12. CEGAH PEMROSESAN BERULANG
                 */
                if ($order->payment_status === 'paid') {
                    if ($transactionId !== '') {
                        $order->save();
                    }

                    Log::info(
                        'Notifikasi diabaikan karena pesanan sudah dibayar.',
                        [
                            'order_id' => $midtransOrderId,
                        ]
                    );

                    return;
                }

                /*
                 * 13. TENTUKAN STATUS PEMBAYARAN BERHASIL
                 */
                $paymentSuccessful =
                    $transactionStatus === 'settlement' ||
                    (
                        $transactionStatus === 'capture' &&
                        $fraudStatus === 'accept'
                    );

                if ($paymentSuccessful) {
                    /*
                     * PEMBAYARAN TERLAMBAT / PESANAN SUDAH DIBATALKAN
                     *
                     * Pembayaran terlambat tetap diterima jika pesanan belum
                     * dibatalkan, status pembayaran masih pending, dan stok
                     * belum pernah dikembalikan.
                     *
                     * Jika pesanan sudah dibatalkan atau stok telah kembali,
                     * jangan aktifkan ulang pesanan dan jangan mengubah stok.
                     * Kasus tersebut harus direkonsiliasi oleh admin.
                     */
                    $stockWasRestored = $order->stock_restored_at !== null;
                    $orderWasCancelled = $order->status === 'cancelled';

                    if ($stockWasRestored || $orderWasCancelled) {
                        if ($transactionId !== '') {
                            $order->save();
                        }

                        Log::critical(
                            'Pembayaran berhasil diterima setelah pesanan dibatalkan atau stok dikembalikan. Perlu rekonsiliasi/refund manual.',
                            [
                                'order_id' => $midtransOrderId,
                                'transaction_id' => $transactionId,
                                'payment_status' => $order->payment_status,
                                'order_status' => $order->status,
                                'stock_restored_at' => $order->stock_restored_at,
                                'gross_amount' => $grossAmount,
                            ]
                        );

                        return;
                    }

                    // Jangan mengaktifkan ulang status pembayaran selain pending.
                    if ($order->payment_status !== 'pending') {
                        if ($transactionId !== '') {
                            $order->save();
                        }

                        Log::critical(
                            'Pembayaran berhasil tetapi status pembayaran pesanan bukan pending. Perlu pemeriksaan admin.',
                            [
                                'order_id' => $midtransOrderId,
                                'transaction_id' => $transactionId,
                                'payment_status' => $order->payment_status,
                                'order_status' => $order->status,
                                'stock_restored_at' => $order->stock_restored_at,
                            ]
                        );

                        return;
                    }

                    // Pesanan belum dibatalkan dan stok belum dikembalikan.
                    // Pembayaran boleh diterima meskipun melewati batas 10 menit.
                    $wasLate = $order->payment_expires_at
                        && now()->greaterThanOrEqualTo(
                            $order->payment_expires_at
                        );

                   $order->payment_status = 'paid';
$order->paid_at = $order->paid_at ?? now();
$order->status = 'processing';
$order->save();

/*
 * PEMINDAHAN STOK PRIBADI AGEN
 *
 * Hanya pesanan Agen yang memiliki item dengan
 * stock_source = agent yang diproses.
 */
if (
    $order->agent_id &&
    $order->items()
        ->where('stock_source', 'agent')
        ->exists()
) {
    $agentStockTransfer->transfer($order);
}
                    Log::info(
                        $wasLate
                            ? 'Pembayaran Midtrans terlambat diterima karena pesanan belum dibatalkan dan stok belum dikembalikan.'
                            : 'Pembayaran Midtrans berhasil.',
                        [
                            'order_id' => $midtransOrderId,
                            'transaction_id' => $transactionId,
                            'payment_type' => $paymentType,
                            'gross_amount' => $grossAmount,
                            'payment_was_late' => (bool) $wasLate,
                        ]
                    );

                    return;
                }

                // Status bukan pending tidak boleh diproses ulang untuk transaksi non-success.
                if ($order->payment_status !== 'pending') {
                    Log::info(
                        'Notifikasi diabaikan karena status pembayaran bukan pending.',
                        [
                            'order_id' => $midtransOrderId,
                            'payment_status' => $order->payment_status,
                            'transaction_status' => $transactionStatus,
                        ]
                    );

                    return;
                }

                /*
                 * 14. PEMBAYARAN MASIH MENUNGGU
                 */
                if ($transactionStatus === 'pending') {
                    $order->save();

                    Log::info(
                        'Pembayaran Midtrans masih pending.',
                        [
                            'order_id' => $midtransOrderId,
                        ]
                    );

                    return;
                }

                /*
                 * 15. PEMBAYARAN GAGAL / DIBATALKAN / EXPIRED
                 */
                if (in_array(
                    $transactionStatus,
                    ['deny', 'cancel', 'expire'],
                    true
                )) {
                    // Kembalikan stok hanya jika belum pernah dikembalikan.
                    if ($order->stock_restored_at === null) {
                        $stockRestoration->restore($order);
                    }

                    $order->payment_status = 'failed';
                    $order->status = 'cancelled';
                    $order->save();

                    Log::warning(
                        'Pembayaran Midtrans gagal atau kedaluwarsa.',
                        [
                            'order_id' => $midtransOrderId,
                            'transaction_id' => $transactionId,
                            'transaction_status' => $transactionStatus,
                        ]
                    );

                    return;
                }



                /*
                 * 16. STATUS LAIN
                 */
                if ($transactionId !== '') {
                    $order->save();
                }

                Log::info(
                    'Status transaksi Midtrans belum ditangani.',
                    [
                        'order_id' => $midtransOrderId,
                        'transaction_status' => $transactionStatus,
                        'fraud_status' => $fraudStatus,
                        'payment_type' => $paymentType,
                    ]
                );
            });

            return response()->json([
                'message' => 'Notification processed.',
            ], 200);

        } catch (Throwable $exception) {
            Log::error(
                'Gagal memproses notifikasi Midtrans.',
                [
                    'error' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                ]
            );

            return response()->json([
                'message' => 'Notification processing failed.',
            ], 500);
        }
    }
}
