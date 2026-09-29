<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ProductPurchaseService
{
    /**
     * Validasi apakah quantity boleh dibeli oleh user.
     */
    public function validateQuantity(
        Product $product,
        ?User $user,
        int $quantity
    ): void {

        /*
        |--------------------------------------------------------------------------
        | QUANTITY DASAR
        |--------------------------------------------------------------------------
        */

        if ($quantity < 1) {

            throw ValidationException::withMessages([
                'quantity' => 'Jumlah produk minimal 1.',
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | BATAS PEMBELIAN
        |--------------------------------------------------------------------------
        */

        $limit =
            $product->getPurchaseLimit($user);


        if (
            !is_null($limit) &&
            $quantity > $limit
        ) {

            throw ValidationException::withMessages([
                'quantity' =>
                    "Maksimal pembelian produk ini adalah {$limit} pcs per transaksi.",
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | STOCK PRODUK
        |--------------------------------------------------------------------------
        */

        if ($quantity > $product->stock) {

            throw ValidationException::withMessages([
                'quantity' =>
                    "Stok produk hanya tersedia {$product->stock} pcs.",
            ]);

        }


        /*
        |--------------------------------------------------------------------------
        | STOCK CUCI GUDANG
        |--------------------------------------------------------------------------
        */

        if (
            $product->isClearanceActive() &&
            !is_null($product->clearance_stock)
        ) {

            if ($quantity > $product->clearance_stock) {

                throw ValidationException::withMessages([
                    'quantity' =>
                        "Stok Cuci Gudang hanya tersedia {$product->clearance_stock} pcs.",
                ]);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | STOCK FLASH SALE
        |--------------------------------------------------------------------------
        */

        if (
            $product->isFlashSaleAvailable() &&
            !is_null($product->flash_sale_stock)
        ) {

            if ($quantity > $product->flash_sale_stock) {

                throw ValidationException::withMessages([
                    'quantity' =>
                        "Stok Flash Sale hanya tersedia {$product->flash_sale_stock} pcs.",
                ]);

            }

        }

    }


    /**
     * Mengambil harga final produk.
     */
    public function getPrice(
        Product $product,
        ?User $user
    ): float {

        return (float) $product->getFinalPrice($user);

    }


    /**
     * Mengambil subtotal berdasarkan harga server.
     */
    public function getSubtotal(
        Product $product,
        ?User $user,
        int $quantity
    ): float {

        $this->validateQuantity(
            $product,
            $user,
            $quantity
        );


        $price =
            $this->getPrice(
                $product,
                $user
            );


        return $price * $quantity;

    }
}