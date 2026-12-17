<?php

namespace App\Services;

use App\Models\AgentProductStock;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderStockRestorationService
{
    /**
     * Mengembalikan stok pesanan berdasarkan sumber stok.
     *
     * WAJIB dipanggil dalam DB transaction.
     */
    public function restore(Order $order): void
    {
        if (DB::transactionLevel() < 1) {
            throw new RuntimeException(
                'Pengembalian stok harus dilakukan dalam database transaction.'
            );
        }

        /*
         * Ambil ulang dan kunci pesanan.
         * Ini melindungi proses dari pemanggilan bersamaan.
         */
        $lockedOrder = Order::query()
            ->whereKey($order->getKey())
            ->lockForUpdate()
            ->first();

        if (!$lockedOrder) {
            throw new RuntimeException(
                'Pesanan tidak ditemukan.'
            );
        }

        /*
         * PENGAMAN PENGEMBALIAN GANDA
         */
        if ($lockedOrder->stock_restored_at !== null) {
            return;
        }

        $lockedOrder->load('items');

        if ($lockedOrder->items->isEmpty()) {
            throw new RuntimeException(
                'Pesanan '
                . $lockedOrder->order_number
                . ' tidak memiliki item untuk dikembalikan.'
            );
        }

        foreach ($lockedOrder->items as $item) {
            if (
                empty($item->stock_source) ||
                $item->stock_quantity === null
            ) {
                throw new RuntimeException(
                    'Metadata stok pesanan '
                    . $lockedOrder->order_number
                    . ' tidak lengkap.'
                );
            }

            $quantity = (int) $item->stock_quantity;

            if ($quantity <= 0) {
                throw new RuntimeException(
                    'Jumlah pengembalian stok tidak valid pada pesanan '
                    . $lockedOrder->order_number
                );
            }

            /*
             * STOK MITRA
             * stock_quantity menggunakan satuan karung.
             */
            if ($item->stock_source === 'agent') {
                $agentStock = AgentProductStock::query()
                    ->where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$agentStock) {
                    throw new RuntimeException(
                        'Stok Mitra untuk produk ID '
                        . $item->product_id
                        . ' tidak ditemukan.'
                    );
                }

                $agentStock->increment(
                    'stock_bags',
                    $quantity
                );

                continue;
            }

            /*
             * STOK VARIAN
             *
             * Pesanan yang memiliki product_variant_id mengembalikan
             * stok ke varian yang sama. Pesanan lama tanpa ID varian
             * tetap dikembalikan ke stok utama produk.
             */
            if (!empty($item->product_variant_id)) {
                $variant = ProductVariant::query()
                    ->whereKey($item->product_variant_id)
                    ->where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$variant) {
                    throw new RuntimeException(
                        'Varian ID '
                        . $item->product_variant_id
                        . ' untuk produk ID '
                        . $item->product_id
                        . ' tidak ditemukan saat pengembalian stok.'
                    );
                }

                $column = match ($item->stock_source) {
                    'regular' => 'stock',
                    'flash_sale' => 'flash_sale_stock',
                    'clearance' => 'clearance_stock',
                    default => null,
                };

                if ($column === null) {
                    throw new RuntimeException(
                        'Sumber stok varian tidak dikenal: '
                        . $item->stock_source
                    );
                }

                $variant->increment($column, $quantity);

                continue;
            }

            /*
             * STOK PRODUK TANPA VARIAN
             */
            $product = Product::query()
                ->whereKey($item->product_id)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw new RuntimeException(
                    'Produk ID '
                    . $item->product_id
                    . ' tidak ditemukan saat pengembalian stok.'
                );
            }

            $column = match ($item->stock_source) {
                'clearance' => 'clearance_stock',
                'flash_sale' => 'flash_sale_stock',
                'regular' => 'stock',
                default => null,
            };

            if ($column === null) {
                throw new RuntimeException(
                    'Sumber stok tidak dikenal: '
                    . $item->stock_source
                );
            }

            $product->increment($column, $quantity);
        }

        /*
         * Tandai setelah seluruh stok berhasil dikembalikan.
         * Jika transaksi gagal, perubahan stok dan penanda
         * ini ikut dibatalkan.
         */
        $lockedOrder->stock_restored_at = now();
        $lockedOrder->save();

        // Sinkronkan objek pesanan yang dikirim oleh pemanggil.
        $order->stock_restored_at = $lockedOrder->stock_restored_at;
    }
}
