<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\ProductPurchaseService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(
        protected ProductPurchaseService $purchaseService
    ) {
    }

    /**
     * Memeriksa apakah pengguna merupakan Agent.
     */
    private function isAgent($user): bool
    {
        return $this->purchaseService->isAgent($user);
    }

    /**
     * Memeriksa apakah pengguna merupakan Premium.
     */
    private function isPremium($user): bool
    {
        return $this->purchaseService->isPremium($user);
    }

    /**
     * Mengambil atau membuat keranjang milik pengguna.
     */
    private function cartForUser($user): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['items' => []]
        );
    }

    /**
     * Membuat kunci berdasarkan jenis pembelian.
     */
    private function makeCartKey(
        string $slug,
        string $purchaseType,
        ?string $color = null
    ): string {
        $key = match ($purchaseType) {
            'flash_sale' => $slug . '__flash_sale',
            'clearance' => $slug . '__clearance',
            default => $slug,
        };

        // Warna berbeda harus menjadi item keranjang yang terpisah.
        if ($color !== null && trim($color) !== '') {
            $key .= '__color_' . rawurlencode(trim($color));
        }

        return $key;
    }

    /**
     * Mengambil slug asli dari kunci keranjang.
     */
    private function getItemSlug(
        string $cartKey,
        array $item
    ): string {
        if (!empty($item['slug'])) {
            return (string) $item['slug'];
        }

        foreach (['__flash_sale', '__clearance'] as $suffix) {
            if (str_ends_with($cartKey, $suffix)) {
                return substr($cartKey, 0, -strlen($suffix));
            }
        }

        return $cartKey;
    }

    /**
     * Menentukan jenis pembelian dari item keranjang.
     */
    private function getPurchaseType(array $item): string
    {
        $type = strtolower(trim(
            (string) ($item['purchase_type'] ?? 'regular')
        ));

        return in_array(
            $type,
            ['regular', 'flash_sale', 'clearance'],
            true
        ) ? $type : 'regular';
    }

    /**
     * Mengambil harga sesuai jenis pembelian dan pengguna.
     */
    private function getCartPrice(
        Product $product,
        $user,
        string $purchaseType
    ): float {
        return $this->purchaseService->getPrice(
            $product,
            $user,
            $purchaseType
        );
    }

    /**
     * Mengambil stok dari sumber yang sesuai.
     */
    private function getAvailableStock(
        Product $product,
        $user,
        string $purchaseType,
        ?ProductVariant $variant = null
    ): int {
        if ($this->isAgent($user)) {
            return (int) (
                $product->agentStocks()->first()?->stock_bags ?? 0
            );
        }

        // Varian terpilih memakai stok milik varian, bukan stok produk utama.
        if ($variant !== null) {
            return $variant->availableStock($purchaseType);
        }

        if ($purchaseType === 'flash_sale') {
            if (
                !$this->isPremium($user)
                || !$product->isFlashSaleAvailable()
                || $product->flash_sale_stock === null
            ) {
                return 0;
            }

            return max(0, (int) $product->flash_sale_stock);
        }

        if ($purchaseType === 'clearance') {
            if (
                !$this->isPremium($user)
                || !$product->isClearanceActive()
                || !$product->hasClearanceStock()
                || $product->clearance_stock === null
            ) {
                return 0;
            }

            return max(0, (int) $product->clearance_stock);
        }

        return max(0, (int) ($product->stock ?? 0));
    }

    /**
     * Mengambil objek varian berdasarkan nama warna yang dipilih.
     *
     * validateQuantity() menerima ProductVariant, bukan teks warna.
     * Warna tetap disimpan sebagai string di data keranjang.
     */
    private function findVariantByColor(
        Product $product,
        ?string $color
    ): ?ProductVariant {
        $color = $color !== null ? trim($color) : null;

        if ($color === null || $color === '') {
            return null;
        }

        $variant = collect($product->variants ?? [])->first(
            fn ($item) => $item instanceof ProductVariant
                && mb_strtolower(trim((string) ($item->name ?? '')))
                    === mb_strtolower($color)
        );

        if (!$variant) {
            throw ValidationException::withMessages([
                'color' => 'Warna atau varian produk yang dipilih tidak tersedia.',
            ]);
        }

        return $variant;
    }

    /**
     * Menyimpan item keranjang dengan harga dan stok terbaru.
     */
    private function saveCartItem(
        Cart $cart,
        Product $product,
        int $quantity,
        string $purchaseType = 'regular',
        ?string $color = null,
        ?ProductVariant $selectedVariant = null
    ): void {
        $user = auth()->user();

        $items = is_array($cart->items)
            ? $cart->items
            : [];

        $isAgent = $this->isAgent($user);

        // Agent hanya menggunakan pembelian reguler.
        if ($isAgent) {
            $purchaseType = 'regular';
        }

        $color = $color !== null ? trim($color) : null;
        $color = $color === '' ? null : $color;

        // Agen tidak memilih varian warna; foto tetap dapat dilihat di galeri.
        if ($isAgent) {
            $color = null;
        }

        $cartKey = $this->makeCartKey(
            $product->slug,
            $purchaseType,
            $color
        );

        $pcsPerBag = $isAgent
            ? $this->purchaseService->getPcsPerBag($product)
            : 1;

        $price = $this->getCartPrice(
            $product,
            $user,
            $purchaseType
        );

        if ($selectedVariant === null && $color !== null) {
            $selectedVariant = $this->findVariantByColor($product, $color);
        }

        $availableStock = $this->getAvailableStock(
            $product,
            $user,
            $purchaseType,
            $selectedVariant
        );

        // Ambil foto pertama dari varian yang sesuai dengan warna pilihan.
        // Jika varian/fotonya tidak tersedia, gunakan foto utama produk.
        $selectedVariant = null;

        if ($color !== null) {
            $selectedVariant = collect($product->variants ?? [])->first(
                fn ($variant) => mb_strtolower(trim((string) ($variant->name ?? '')))
                    === mb_strtolower($color)
            );
        }

        $variantImage = collect($selectedVariant?->images ?? [])
            ->first();

        $cartImage = $variantImage?->image
            ?: $product->image
            ?: 'images/product/jaket1.png';

        $items[$cartKey] = [
            'name' => $product->name,
            'slug' => $product->slug,
            'brand' => 'IBEX Rainwear',
            'image' => $cartImage,

            'purchase_type' => $purchaseType,
            'color' => $color,

            'price' => $price,

            'normal_price' => $isAgent
                ? (float) ($product->agent_price ?? 0)
                : (float) $product->price,

            'price_per_piece' => $isAgent
                ? $price / max(1, $pcsPerBag)
                : $price,

            'stock' => $availableStock,
            'quantity' => $quantity,
            'subtotal' => round(
                $price * $quantity * $pcsPerBag,
                2
            ),

            'is_agent' => $isAgent,
            'pcs_per_bag' => $pcsPerBag,
            'quantity_pcs' => $quantity * $pcsPerBag,
            'quantity_type' => $isAgent ? 'karung' : 'pcs',
        ];

        $cart->items = $items;
        $cart->save();
    }

    /**
     * Menampilkan isi keranjang.
     */
    public function index()
    {
        $user = auth()->user();

        $cartModel = $this->cartForUser($user);

        $storedItems = is_array($cartModel->items)
            ? $cartModel->items
            : [];

        $isAgent = $this->isAgent($user);

        $total = 0.0;
        $itemCount = 0;
        $validItems = [];

        foreach ($storedItems as $cartKey => $storedItem) {
            if (!is_array($storedItem)) {
                continue;
            }

            $cartKey = (string) $cartKey;

            $slug = $this->getItemSlug(
                $cartKey,
                $storedItem
            );

            $purchaseType = $this->getPurchaseType($storedItem);

            if ($isAgent) {
                $purchaseType = 'regular';
            }

            $product = Product::query()
                ->where('slug', $slug)
                ->where('status', true)
                ->first();

            if (!$product) {
                continue;
            }

            $quantity = max(
                1,
                (int) ($storedItem['quantity'] ?? 1)
            );

            $pcsPerBag = $isAgent
                ? $this->purchaseService->getPcsPerBag($product)
                : 1;

            $storedColor = $isAgent
                ? null
                : (isset($storedItem['color']) ? trim((string) $storedItem['color']) : null);

            $storedVariant = $storedColor !== null && $storedColor !== ''
                ? collect($product->variants ?? [])->first(
                    fn ($variant) => $variant instanceof ProductVariant
                        && mb_strtolower(trim((string) ($variant->name ?? '')))
                            === mb_strtolower($storedColor)
                )
                : null;

            $availableStock = $this->getAvailableStock(
                $product,
                $user,
                $purchaseType,
                $storedVariant
            );

            $price = $this->getCartPrice(
                $product,
                $user,
                $purchaseType
            );

            $subtotal = round(
                $price * $quantity * $pcsPerBag,
                2
            );

            $item = $storedItem;

            $item['slug'] = $product->slug;
            $item['name'] = $product->name;
            // Pertahankan foto varian yang sudah disimpan saat produk
            // ditambahkan ke keranjang. Jangan timpa dengan foto utama.
            if (empty($item['image'])) {
                $item['image'] = $product->image
                    ?: 'images/product/jaket1.png';
            }

            $item['purchase_type'] = $purchaseType;

            // Bersihkan warna lama pada keranjang Agen tanpa mengubah foto galeri produk.
            if ($isAgent) {
                $item['color'] = null;
            }

            $item['price'] = $price;

            $item['normal_price'] = $isAgent
                ? (float) ($product->agent_price ?? 0)
                : (float) $product->price;

            $item['price_per_piece'] = $isAgent
                ? $price / max(1, $pcsPerBag)
                : $price;

            $item['stock'] = $availableStock;
            $item['quantity'] = $quantity;
            $item['subtotal'] = $subtotal;

            $item['is_agent'] = $isAgent;
            $item['pcs_per_bag'] = $pcsPerBag;
            $item['quantity_pcs'] = $quantity * $pcsPerBag;
            $item['quantity_type'] = $isAgent
                ? 'karung'
                : 'pcs';

            $item['cart_key'] = $cartKey;

            if ($isAgent && $price <= 0) {
                $item['price_error'] =
                    'Harga Agen belum diatur. Hubungi administrator.';
            } elseif (
                $purchaseType === 'flash_sale'
                && (
                    !$product->isFlashSaleAvailable()
                    || $product->flash_sale_stock === null
                    || $price <= 0
                )
            ) {
                $item['price_error'] =
                    'Stok atau harga Flash Sale tidak tersedia.';
            } elseif (
                $purchaseType === 'clearance'
                && (
                    !$product->isClearanceActive()
                    || !$product->hasClearanceStock()
                    || $price <= 0
                )
            ) {
                $item['price_error'] =
                    'Stok atau harga Cuci Gudang tidak tersedia.';
            } elseif ($price <= 0) {
                $item['price_error'] =
                    'Harga produk belum diatur dengan benar.';
            } else {
                unset($item['price_error']);
            }

            $purchaseLimit = $product->getPurchaseLimit(
                $user,
                $purchaseType
            );

            $item['purchase_limit'] = $purchaseLimit;

            $item['purchase_minimum'] = $isAgent
                ? max(1, (int) ($product->agent_min_qty ?? 1))
                : 1;

            $item['exceeds_limit'] = $purchaseLimit !== null
                && $quantity > (int) $purchaseLimit;

            $item['exceeds_stock'] = $quantity > $availableStock;

            $validItems[$cartKey] = $item;

            $total += $subtotal;
            $itemCount += $quantity;
        }

        if ($cartModel->items !== $validItems) {
            $cartModel->items = $validItems;
            $cartModel->save();
        }

        $cart = $validItems;

        $agentDiscountPercentage = $this->purchaseService
            ->getAgentDiscountPercentage($user);

        return view('cart.index', compact(
            'cart',
            'cartModel',
            'total',
            'itemCount',
            'agentDiscountPercentage'
        ));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function add(Request $request, Product $product)
    {
        $user = $request->user();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_type' => [
                'nullable',
                'string',
                'in:regular,flash_sale,clearance',
            ],
            'color' => ['nullable', 'string', 'max:100'],
        ]);

        $quantity = (int) $validated['quantity'];

        $purchaseType = $validated['purchase_type'] ?? 'regular';
        $color = isset($validated['color'])
            ? trim($validated['color'])
            : null;
        $color = $color === '' ? null : $color;

        $isAgent = $this->isAgent($user);

        // Agen hanya membeli produk tanpa pilihan varian warna.
        if ($isAgent) {
            $color = null;
        }

        // Agent tidak diperbolehkan membeli Flash Sale
        // maupun Cuci Gudang.
        if (
            $isAgent
            && in_array($purchaseType, ['flash_sale', 'clearance'], true)
        ) {
            throw ValidationException::withMessages([
                'purchase_type' =>
                    'Flash Sale dan Cuci Gudang tidak tersedia untuk pembelian Agen.',
            ]);
        }

        // Pastikan harga Agent sudah tersedia.
        if (
            $isAgent
            && (
                is_null($product->agent_price)
                || (float) $product->agent_price <= 0
            )
        ) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Harga Agen untuk produk ini belum tersedia.',
            ]);
        }

        // Agent hanya menggunakan pembelian reguler.
        if ($isAgent) {
            $purchaseType = 'regular';
        }

        $cart = $this->cartForUser($user);

        $items = is_array($cart->items)
            ? $cart->items
            : [];

        $cartKey = $this->makeCartKey(
            $product->slug,
            $purchaseType,
            $color
        );

        $currentQuantity = (int) (
            $items[$cartKey]['quantity'] ?? 0
        );

        $newQuantity = $currentQuantity + $quantity;

        // Minimum Agent mengikuti pengaturan Admin.
        // Minimum diterapkan pada total jumlah di keranjang,
        // bukan ditambahkan berulang kali pada setiap klik.
        if ($isAgent) {
            $minimumBags = max(
                1,
                (int) ($product->agent_min_qty ?? 1)
            );

            $newQuantity = max(
                $newQuantity,
                $minimumBags
            );
        }

        // Ambil objek varian dari warna yang dipilih.
        // Warna tetap disimpan sebagai teks pada item keranjang.
        $selectedVariant = $this->findVariantByColor(
            $product,
            $color
        );

        // Validasi stok, minimum, maksimum, dan harga.
        // Aturan Customer dan Premium tetap mengikuti service.
        $this->purchaseService->validateQuantity(
            $product,
            $user,
            $newQuantity,
            $purchaseType,
            $selectedVariant
        );

        $this->saveCartItem(
            $cart,
            $product,
            $newQuantity,
            $purchaseType,
            $color,
            $selectedVariant
        );

        $message = match ($purchaseType) {
            'flash_sale' =>
                'Produk Flash Sale berhasil ditambahkan ke keranjang.',

            'clearance' =>
                'Produk Cuci Gudang berhasil ditambahkan ke keranjang.',

            default => $isAgent
                ? "Produk berhasil ditambahkan sebanyak {$newQuantity} karung."
                : 'Produk berhasil ditambahkan ke keranjang.',
        };

        if ($request->expectsJson()) {
            $cart->refresh();

            $cartItems = is_array($cart->items)
                ? $cart->items
                : [];

            $cartCount = collect($cartItems)->sum(
                fn ($item) => (int) ($item['quantity'] ?? 0)
            );

            return response()->json([
                'success' => true,
                'count' => $cartCount,
                'message' => $message,
                'product' => [
                    'name' => $product->name,
                    'image' => $product->image
                        ? asset('storage/' . $product->image)
                        : asset('images/product/jaket1.png'),
                ],
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $message);
    }

    /**
     * Mengubah jumlah item di keranjang.
     */
    public function update(Request $request, $cart)
    {
        $user = $request->user();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartKey = (string) $cart;

        $cartModel = $this->cartForUser($user);

        $items = is_array($cartModel->items)
            ? $cartModel->items
            : [];

        if (
            !isset($items[$cartKey])
            || !is_array($items[$cartKey])
        ) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        $storedItem = $items[$cartKey];

        $slug = $this->getItemSlug(
            $cartKey,
            $storedItem
        );

        $purchaseType = $this->getPurchaseType($storedItem);

        $isAgent = $this->isAgent($user);

        if ($isAgent) {
            $purchaseType = 'regular';
        }

        $product = Product::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->first();

        if (!$product) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk sudah tidak tersedia.');
        }

        if (
            $isAgent
            && (
                is_null($product->agent_price)
                || (float) $product->agent_price <= 0
            )
        ) {
            throw ValidationException::withMessages([
                'quantity' =>
                    'Harga Agen untuk produk ini belum tersedia.',
            ]);
        }

        $quantity = (int) $validated['quantity'];

        // Pastikan jumlah Agent tidak kurang dari minimum Admin.
        if ($isAgent) {
            $minimumBags = max(
                1,
                (int) ($product->agent_min_qty ?? 1)
            );

            $quantity = max(
                $quantity,
                $minimumBags
            );
        }

        $selectedColor = $isAgent
            ? null
            : (isset($storedItem['color'])
                ? (string) $storedItem['color']
                : null);

        // Ambil objek varian berdasarkan warna yang tersimpan.
        $selectedVariant = $this->findVariantByColor(
            $product,
            $selectedColor
        );

        $this->purchaseService->validateQuantity(
            $product,
            $user,
            $quantity,
            $purchaseType,
            $selectedVariant
        );

        $this->saveCartItem(
            $cartModel,
            $product,
            $quantity,
            $purchaseType,
            $selectedColor,
            $selectedVariant
        );

        return redirect()
            ->route('cart.index')
            ->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    /**
     * Menghapus satu item dari keranjang.
     */
    public function remove($cart)
    {
        $user = auth()->user();

        $cartKey = (string) $cart;

        $cartModel = $this->cartForUser($user);

        $items = is_array($cartModel->items)
            ? $cartModel->items
            : [];

        if (!array_key_exists($cartKey, $items)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Produk tidak ditemukan di keranjang.');
        }

        unset($items[$cartKey]);

        $cartModel->items = $items;
        $cartModel->save();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    /**
     * Mengosongkan seluruh keranjang.
     */
    public function clear()
    {
        $user = auth()->user();

        $cartModel = $this->cartForUser($user);

        $cartModel->items = [];
        $cartModel->save();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
