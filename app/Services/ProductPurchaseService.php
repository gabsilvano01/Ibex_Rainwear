<?php

namespace App\Services;

use App\Models\AgentProductStock;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ProductPurchaseService
{
    public function isAgent(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        foreach (['isAgen', 'isAgent', 'isMembershipAgent'] as $method) {
            if (method_exists($user, $method) && $user->{$method}()) {
                return true;
            }
        }

        return in_array(
            strtolower((string) $user->role),
            ['agent', 'agen'],
            true
        );
    }

    public function isPremium(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'isPremium')) {
            return (bool) $user->isPremium();
        }

        return strtolower((string) $user->role) === 'premium';
    }

    /**
     * Persentase diskon Agen.
     */
    public function getAgentDiscountPercentage(?User $user): float
    {
        if (!$this->isAgent($user)) {
            return 0.0;
        }

        $percentage = (float) ($user?->agent?->discount_percentage ?? 0);

        return max(0.0, min(100.0, $percentage));
    }

    public function getPcsPerBag(Product $product): int
    {
        $stock = AgentProductStock::query()
            ->where('product_id', $product->id)
            ->first();

        return max(1, (int) ($stock?->pcs_per_bag ?? 10));
    }

    public function quantityInPieces(
        Product $product,
        ?User $user,
        int $quantity
    ): int {
        return $this->isAgent($user)
            ? $quantity * $this->getPcsPerBag($product)
            : $quantity;
    }

    /**
     * Mengambil harga berdasarkan jenis pembelian.
     */
    public function getPrice(
        Product $product,
        ?User $user,
        string $purchaseType = 'regular'
    ): float {
        $purchaseType = strtolower(trim($purchaseType));

        if ($purchaseType === 'flash_sale') {
            if (!$this->isPremium($user)) {
                return 0;
            }

            return (float) ($product->flash_sale_price ?? 0);
        }

        return (float) $product->getFinalPrice(
            $user,
            $purchaseType
        );
    }

    /**
     * Harga satu karung Agen.
     */
    public function getPricePerBag(
        Product $product,
        ?User $user
    ): float {
        if (!$this->isAgent($user)) {
            return $this->getPrice($product, $user, 'regular');
        }

        return round(
            $this->getPrice($product, $user, 'regular')
                * $this->getPcsPerBag($product),
            2
        );
    }

    /**
     * Mengambil stok sesuai sumber pembelian.
     *
     * Jika varian diberikan, stok diambil dari product_variants.
     * Jika tidak, tetap menggunakan stok produk lama.
     */
    public function getAvailableStock(
        Product $product,
        ?User $user,
        string $purchaseType = 'regular',
        ?ProductVariant $variant = null
    ): int {
        if ($this->isAgent($user)) {
            $agentStock = AgentProductStock::query()
                ->where('product_id', $product->id)
                ->first();

            return max(0, (int) ($agentStock?->stock_bags ?? 0));
        }

        if ($variant !== null) {
            return $variant->availableStock($purchaseType);
        }

        return match ($purchaseType) {
            'flash_sale' => max(
                0,
                (int) ($product->flash_sale_stock ?? 0)
            ),
            'clearance' => max(
                0,
                (int) ($product->clearance_stock ?? 0)
            ),
            default => max(
                0,
                (int) ($product->stock ?? 0)
            ),
        };
    }

    /**
     * Memastikan varian benar-benar milik produk.
     */
    private function validateVariant(
        Product $product,
        ProductVariant $variant
    ): void {
        if ((int) $variant->product_id !== (int) $product->id) {
            throw ValidationException::withMessages([
                'product_variant_id' =>
                    'Varian tidak sesuai dengan produk yang dipilih.',
            ]);
        }

        if (!$variant->status) {
            throw ValidationException::withMessages([
                'product_variant_id' =>
                    'Varian produk ini sedang tidak tersedia.',
            ]);
        }
    }

    /**
     * Validasi jumlah pembelian berdasarkan jenis transaksi.
     */
    public function validateQuantity(
        Product $product,
        ?User $user,
        int $quantity,
        string $purchaseType = 'regular',
        ProductVariant|string|null $variant = null
    ): void {
        /*
         * Kompatibilitas pemanggil lama:
         * CartController/CheckoutController dapat mengirim nama warna
         * (contoh: "Biru"), sedangkan validasi stok membutuhkan objek
         * ProductVariant. Ubah nama warna menjadi objek varian di sini.
         */
        if (is_string($variant)) {
            $color = trim($variant);

            if ($color === '') {
                $variant = null;
            } else {
                $variant = ProductVariant::query()
                    ->where('product_id', $product->id)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($color)])
                    ->first();

                if (!$variant) {
                    throw ValidationException::withMessages([
                        'color' => 'Warna/varian yang dipilih tidak tersedia untuk produk ini.',
                    ]);
                }
            }
        }

        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah pembelian minimal 1.',
            ]);
        }

        $purchaseType = strtolower(trim($purchaseType));

        if (!in_array(
            $purchaseType,
            ['regular', 'flash_sale', 'clearance'],
            true
        )) {
            throw ValidationException::withMessages([
                'purchase_type' => 'Tipe pembelian tidak valid.',
            ]);
        }

        /*
         * VALIDASI AGEN
         *
         * Agen tetap menggunakan stok AgentProductStock.
         * Varian tidak mengubah mekanisme stok Agen.
         */
        if ($this->isAgent($user)) {
            if ($purchaseType !== 'regular') {
                throw ValidationException::withMessages([
                    'purchase_type' =>
                        'Flash Sale dan Cuci Gudang tidak tersedia untuk pembelian Agen.',
                ]);
            }

            $agentStock = AgentProductStock::query()
                ->where('product_id', $product->id)
                ->first();

            $availableBags = (int) ($agentStock?->stock_bags ?? 0);

            if ($quantity > $availableBags) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Stok Agen hanya tersedia {$availableBags} karung.",
                ]);
            }

            $minimum = $product->agent_min_qty;

            if ($minimum !== null && $quantity < (int) $minimum) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Minimal pembelian Agen adalah {$minimum} karung.",
                ]);
            }

            $maximum = (int) ($product->agent_max_qty ?? 0);

            if ($maximum > 0 && $quantity > $maximum) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Maksimal pembelian Agen adalah {$maximum} karung per transaksi.",
                ]);
            }

            if ((float) ($product->agent_price ?? 0) <= 0) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'Harga Agen belum diatur untuk produk ini.',
                ]);
            }

            return;
        }

        /*
         * VALIDASI VARIAN
         */
        if ($variant !== null) {
            $this->validateVariant($product, $variant);
        }

        /*
         * FLASH SALE DAN CUCI GUDANG KHUSUS PREMIUM
         */
        if (in_array($purchaseType, ['flash_sale', 'clearance'], true)) {
            if (!$this->isPremium($user)) {
                throw ValidationException::withMessages([
                    'purchase_type' =>
                        'Flash Sale dan Cuci Gudang hanya tersedia untuk pengguna Premium.',
                ]);
            }

            if ($purchaseType === 'flash_sale') {
                $this->validateFlashSale(
                    $product,
                    $quantity,
                    $variant
                );

                return;
            }

            $this->validateClearance(
                $product,
                $quantity,
                $variant
            );

            return;
        }

        /*
         * VALIDASI PEMBELIAN REGULER
         */
        $regularStock = $this->getAvailableStock(
            $product,
            $user,
            'regular',
            $variant
        );

        if ($quantity > $regularStock) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Stok produk reguler hanya tersedia {$regularStock} pcs.",
            ]);
        }

        $isPremium = $this->isPremium($user);

        if ($isPremium) {
            $minimum = $product->premium_min_qty;

            if ($minimum !== null && $quantity < (int) $minimum) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Minimal pembelian Premium adalah {$minimum} pcs.",
                ]);
            }

            $maximum = $product->premium_max_qty;

            if ($maximum !== null && $quantity > (int) $maximum) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        "Maksimal pembelian Premium adalah {$maximum} pcs per transaksi.",
                ]);
            }
        }

        if ($this->getPrice($product, $user, 'regular') <= 0) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Harga produk belum diatur dengan benar.',
            ]);
        }
    }

    /**
     * Validasi khusus Flash Sale.
     */
    private function validateFlashSale(
        Product $product,
        int $quantity,
        ?ProductVariant $variant = null
    ): void {
        if (!$product->isFlashSaleActive()) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Flash Sale produk ini sedang tidak aktif.',
            ]);
        }

        $flashStock = $variant !== null
            ? max(0, (int) ($variant->flash_sale_stock ?? 0))
            : max(0, (int) ($product->flash_sale_stock ?? 0));

        if ($flashStock <= 0) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Stok Flash Sale habis atau belum diatur.',
            ]);
        }

        if ($quantity > $flashStock) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Stok Flash Sale hanya tersedia {$flashStock} pcs.",
            ]);
        }

        $minimum = $product->premium_min_qty;

        if ($minimum !== null && $quantity < (int) $minimum) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Minimal pembelian Premium adalah {$minimum} pcs.",
            ]);
        }

        $maximum = $product->premium_max_qty;

        if ($maximum !== null && $quantity > (int) $maximum) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Maksimal pembelian Flash Sale adalah {$maximum} pcs per transaksi.",
            ]);
        }

        if ((float) ($product->flash_sale_price ?? 0) <= 0) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Harga Flash Sale belum diatur dengan benar.',
            ]);
        }
    }

    /**
     * Validasi khusus Cuci Gudang.
     */
    private function validateClearance(
        Product $product,
        int $quantity,
        ?ProductVariant $variant = null
    ): void {
        if (!$product->isClearanceActive()) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Produk ini tidak sedang tersedia untuk Cuci Gudang.',
            ]);
        }

        if ($variant !== null) {
            $clearanceStock = max(
                0,
                (int) ($variant->clearance_stock ?? 0)
            );
        } else {
            if (
                !$product->hasClearanceStock()
                || $product->clearance_stock === null
            ) {
                throw ValidationException::withMessages([
                    'quantity' =>
                        'Stok Cuci Gudang habis atau belum diatur.',
                ]);
            }

            $clearanceStock = max(
                0,
                (int) $product->clearance_stock
            );
        }

        if ($clearanceStock <= 0) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Stok Cuci Gudang habis atau belum diatur.',
            ]);
        }

        if ($quantity > $clearanceStock) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Stok Cuci Gudang hanya tersedia {$clearanceStock} pcs.",
            ]);
        }

        $minimum = $product->premium_min_qty;

        if ($minimum !== null && $quantity < (int) $minimum) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Minimal pembelian Premium adalah {$minimum} pcs.",
            ]);
        }

        $maximum = $product->premium_max_qty;

        if ($maximum !== null && $quantity > (int) $maximum) {
            throw ValidationException::withMessages([
                'quantity' =>
                    "Maksimal pembelian Cuci Gudang adalah {$maximum} pcs per transaksi.",
            ]);
        }

        if ((float) ($product->clearance_price ?? 0) <= 0) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Harga Cuci Gudang belum diatur dengan benar.',
            ]);
        }
    }

    /**
     * Menghitung subtotal.
     */
    public function getSubtotal(
        Product $product,
        ?User $user,
        int $quantity,
        string $purchaseType = 'regular',
        ?ProductVariant $variant = null
    ): float {
        $this->validateQuantity(
            $product,
            $user,
            $quantity,
            $purchaseType,
            $variant
        );

        $unitPrice = $this->getPrice(
            $product,
            $user,
            $purchaseType
        );

        $quantityInPieces = $this->quantityInPieces(
            $product,
            $user,
            $quantity
        );

        return round($unitPrice * $quantityInPieces, 2);
    }
}
