<?php

namespace App\Services;

use App\Models\AgentOwnedProductStock;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AgentStockTransferService
{
    /**
     * Memindahkan stok pembelian Agen ke stok pribadi Agen.
     *
     * WAJIB dipanggil dalam DB transaction.
     */
    public function transfer(Order $order): void
    {
        if (DB::transactionLevel() < 1) {
            throw new RuntimeException(
                'Pemindahan stok Agen harus dilakukan dalam database transaction.'
            );
        }

        // Ambil ulang dan kunci pesanan.
        $lockedOrder = Order::query()
            ->whereKey($order->getKey())
            ->lockForUpdate()
            ->first();

        if (!$lockedOrder) {
            throw new RuntimeException('Pesanan tidak ditemukan.');
        }

        // Hanya pesanan yang sudah lunas boleh dipindahkan.
        if ($lockedOrder->payment_status !== 'paid') {
            throw new RuntimeException(
                'Stok Agen hanya dapat dipindahkan setelah pembayaran lunas.'
            );
        }

        // Pesanan batal atau stok telah dikembalikan tidak boleh dipindahkan.
        if (
            $lockedOrder->status === 'cancelled' ||
            $lockedOrder->stock_restored_at !== null
        ) {
            throw new RuntimeException(
                'Pesanan dibatalkan atau stoknya sudah dikembalikan.'
            );
        }

        if (!$lockedOrder->agent_id) {
            throw new RuntimeException(
                'Pesanan tidak memiliki identitas Agen.'
            );
        }

        // Pengaman pemindahan ganda.
        if ($lockedOrder->agent_stock_transferred_at !== null) {
            return;
        }

        $lockedOrder->load('items');

        $agentItems = $lockedOrder->items->where(
            'stock_source',
            'agent'
        );

        if ($agentItems->isEmpty()) {
            throw new RuntimeException(
                'Pesanan Agen tidak memiliki item dengan sumber stok agent.'
            );
        }

        foreach ($agentItems as $item) {
            $stockBags = (int) $item->stock_quantity;
            $pcsPerBag = (int) $item->pcs_per_bag;

            if ($stockBags <= 0 || $pcsPerBag <= 0) {
                throw new RuntimeException(
                    'Metadata jumlah karung atau pcs per karung tidak valid. '
                    . 'Order item ID: ' . $item->id
                );
            }

            /*
             * Buat baris awal jika belum ada.
             * Unique constraint agent_id + product_id melindungi
             * dari catatan stok ganda.
             */
            DB::table('agent_owned_product_stocks')->insertOrIgnore([
                'agent_id' => $lockedOrder->agent_id,
                'product_id' => $item->product_id,
                'stock_bags' => 0,
                'pcs_per_bag' => $pcsPerBag,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Kunci stok milik Agen untuk produk tersebut.
            $ownedStock = AgentOwnedProductStock::query()
                ->where('agent_id', $lockedOrder->agent_id)
                ->where('product_id', $item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$ownedStock) {
                throw new RuntimeException(
                    'Gagal membuat catatan stok pribadi Agen untuk produk ID '
                    . $item->product_id
                );
            }

            // Jangan mencampur stok dengan satuan pcs per karung berbeda.
            if ((int) $ownedStock->pcs_per_bag !== $pcsPerBag) {
                throw new RuntimeException(
                    'Konfigurasi pcs per karung berbeda untuk produk ID '
                    . $item->product_id
                    . '. Stok perlu diperiksa sebelum digabungkan.'
                );
            }

            $ownedStock->stock_bags =
                (int) $ownedStock->stock_bags + $stockBags;

            $ownedStock->save();
        }

        // Penanda disimpan dalam transaksi yang sama dengan stok.
        $lockedOrder->agent_stock_transferred_at = now();
        $lockedOrder->save();

        $order->agent_stock_transferred_at =
            $lockedOrder->agent_stock_transferred_at;
    }
}
