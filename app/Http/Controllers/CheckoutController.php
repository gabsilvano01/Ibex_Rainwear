<?php

namespace App\Http\Controllers;

use App\Models\AgentProductStock;
use App\Models\Order;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\MidtransService;
use App\Services\ProductPurchaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    private const PROVINCES = [
        'Aceh',
        'Sumatera Utara',
        'Sumatera Barat',
        'Riau',
        'Kepulauan Riau',
        'Jambi',
        'Sumatera Selatan',
        'Kepulauan Bangka Belitung',
        'Bengkulu',
        'Lampung',
        'DKI Jakarta',
        'Banten',
        'Jawa Barat',
        'Jawa Tengah',
        'DI Yogyakarta',
        'Jawa Timur',
        'Bali',
        'Nusa Tenggara Barat',
        'Nusa Tenggara Timur',
        'Kalimantan Barat',
        'Kalimantan Tengah',
        'Kalimantan Selatan',
        'Kalimantan Timur',
        'Kalimantan Utara',
        'Sulawesi Utara',
        'Gorontalo',
        'Sulawesi Tengah',
        'Sulawesi Barat',
        'Sulawesi Selatan',
        'Sulawesi Tenggara',
        'Maluku',
        'Maluku Utara',
        'Papua Barat',
        'Papua Barat Daya',
        'Papua',
        'Papua Tengah',
        'Papua Pegunungan',
        'Papua Selatan',
    ];

    /**
     * Wilayah Pulau Jawa yang mendapatkan gratis ongkir khusus Agen.
     */
    private const JAVA_PROVINCES = [
        'DKI Jakarta',
        'Banten',
        'Jawa Barat',
        'Jawa Tengah',
        'DI Yogyakarta',
        'Jawa Timur',
    ];

    /**
     * Memeriksa akun Agen.
     */
    private function isAgentUser($user): bool
    {
        return app(ProductPurchaseService::class)->isAgent($user);
    }

    /**
     * Mengambil slug asli dari kunci item keranjang.
     *
     * Item reguler lama tetap menggunakan slug.
     * Item Flash Sale menggunakan slug__flash_sale.
     * Item clearance menggunakan slug__clearance.
     */
    private function getCartItemSlug(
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
     * Mengambil jenis pembelian dari item keranjang.
     */
    private function getPurchaseType(array $item): string
    {
        $purchaseType = strtolower(trim(
            (string) ($item['purchase_type'] ?? 'regular')
        ));

        return in_array(
            $purchaseType,
            ['regular', 'flash_sale', 'clearance'],
            true
        ) ? $purchaseType : 'regular';
    }

    /**
     * Mengambil harga sesuai peran dan jenis pembelian.
     *
     * Semua harga unit merupakan harga per pcs.
     * Kuantitas Agen dikonversi dari karung menjadi pcs sebelum subtotal.
     */
    private function getUnitPurchasePrice(
        Product $product,
        $user,
        string $purchaseType,
        ProductPurchaseService $purchaseService
    ): float {
        return $purchaseService->getPrice(
            $product,
            $user,
            $purchaseType
        );
    }

    /**
     * Menghitung harga dasar sebelum diskon.
     *
     * Harga dasar hanya dipakai untuk pencatatan diskon,
     * bukan sebagai sumber harga yang dibayar pelanggan.
     */
    private function getBasePrice(
        Product $product,
        bool $isAgent
    ): float {
        if ($isAgent) {
            return max(
                0,
                (float) $product->getAgentOriginalPrice()
            );
        }

        return max(0, (float) $product->price);
    }

    /**
     * Mengambil foto pertama dari varian berdasarkan warna.
     * Jika warna/varian/foto tidak ditemukan, gunakan foto utama produk.
     */
    private function getVariantImage(Product $product, ?string $color = null): ?string
    {
        if ($color !== null && trim($color) !== '') {
            $selectedVariant = collect($product->variants ?? [])->first(
                fn ($variant) => mb_strtolower(trim((string) ($variant->name ?? '')))
                    === mb_strtolower(trim($color))
            );

            $variantImage = collect($selectedVariant?->images ?? [])->first();

            if (!empty($variantImage?->image)) {
                return (string) $variantImage->image;
            }
        }

        return null;
    }

    /**
     * Mengambil varian berdasarkan warna yang dipilih.
     *
     * Varian dibatasi berdasarkan product_id dan status aktif.
     * Saat store(), baris varian dikunci agar stok tidak berubah bersamaan.
     */
    private function resolveProductVariant(
        Product $product,
        ?string $color,
        bool $lockForUpdate = false
    ): ?ProductVariant {
        $color = trim((string) $color);

        if ($color === '') {
            return null;
        }

        $query = ProductVariant::query()
            ->where('product_id', $product->id)
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($color)])
            ->where('status', true);

        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $variant = $query->first();

        if (!$variant) {
            throw ValidationException::withMessages([
                'color' => 'Warna/varian yang dipilih tidak tersedia untuk produk ini.',
            ]);
        }

        return $variant;
    }

    /**
     * Menyiapkan satu item checkout.
     */
    private function makeCheckoutItem(
        Product $product,
        $user,
        int $quantity,
        string $purchaseType,
        ProductPurchaseService $purchaseService,
        ?string $cartKey = null,
        ?string $color = null,
        ?string $image = null
    ): array {
        $isAgent = $purchaseService->isAgent($user);

        if ($isAgent) {
            $purchaseType = 'regular';
            $color = null;
        }

        $pcsPerBag = $isAgent
            ? $purchaseService->getPcsPerBag($product)
            : 1;

        $unitPurchasePrice = $this->getUnitPurchasePrice(
            $product,
            $user,
            $purchaseType,
            $purchaseService
        );

        $quantityPcs = $isAgent
            ? $quantity * $pcsPerBag
            : $quantity;

        /*
         * Semua jenis harga disimpan per pcs.
         * Kuantitas Agen dikonversi dari karung menjadi total pcs.
         */
        $lineSubtotal = round(
            $unitPurchasePrice * $quantityPcs,
            2
        );

        return [
            'product' => $product,
            'cart_key' => $cartKey,
            'image' => $this->getVariantImage($product, $color)
                ?: ($image !== null && trim($image) !== ''
                    ? trim($image)
                    : ($product->image ?: 'images/product/jaket1.png')),
            'quantity' => $quantity,
            'quantity_pcs' => $quantityPcs,
            'pcs_per_bag' => $pcsPerBag,
            'is_agent' => $isAgent,
            'purchase_type' => $purchaseType,
            'color' => $color !== null && trim($color) !== ''
                ? trim($color)
                : null,
            'price' => $unitPurchasePrice,
            'price_per_piece' => $unitPurchasePrice,
            'line_subtotal' => $lineSubtotal,
        ];
    }

    /**
     * Menampilkan halaman checkout.
     */
    public function index(
        Request $request,
        ProductPurchaseService $purchaseService
    ) {
        $user = $request->user();

        $cartModel = $user->cart()->first();

        $cartItems = is_array($cartModel?->items)
            ? $cartModel->items
            : [];

        $requestedProduct = trim(
            (string) $request->query('product', '')
        );

        $selectedKeys = $request->input('selected', []);

        if (!is_array($selectedKeys)) {
            $selectedKeys = [];
        }

        $selectedKeys = array_values(array_unique(array_filter(
            $selectedKeys,
            'is_string'
        )));

        $isAgent = $purchaseService->isAgent($user);
        $checkoutItems = collect();

        /*
         * MODE 1: BELI SEKARANG.
         */
        if ($requestedProduct !== '') {
            $product = Product::query()
                ->where('slug', $requestedProduct)
                ->where('status', true)
                ->firstOrFail();

            $quantity = max(
                1,
                (int) $request->query('quantity', 1)
            );

            $purchaseType = $request->query(
                'purchase_type',
                'regular'
            );

            if (!in_array(
                $purchaseType,
                ['regular', 'flash_sale', 'clearance'],
                true
            )) {
                $purchaseType = 'regular';
            }

            if ($isAgent) {
                $purchaseType = 'regular';
            }

            try {
                // Ubah nama warna menjadi objek ProductVariant sebelum validasi.
                // Dengan begitu, CheckoutController selalu mengirim tipe data
                // yang sama dengan proses store(), termasuk saat service lama
                // masih menggunakan parameter ?ProductVariant.
                $selectedVariant = $purchaseService->isAgent($user)
                    ? null
                    : $this->resolveProductVariant(
                        $product,
                        $request->query('color') ?: null
                    );

                $purchaseService->validateQuantity(
                    $product,
                    $user,
                    $quantity,
                    $purchaseType,
                    $selectedVariant
                );
            } catch (ValidationException $exception) {
                return redirect()
                    ->back()
                    ->withErrors($exception->errors())
                    ->withInput();
            }

            $checkoutItems->push(
                $this->makeCheckoutItem(
                    $product,
                    $user,
                    $quantity,
                    $purchaseType,
                    $purchaseService,
                    null,
                    $request->query('color')
                )
            );
        } else {
            /*
             * MODE 2: CHECKOUT ITEM YANG DIPILIH DARI KERANJANG.
             */
            if (empty($selectedKeys)) {
                return redirect()
                    ->route('cart.index')
                    ->with(
                        'error',
                        'Pilih minimal satu produk untuk checkout.'
                    );
            }

            foreach ($selectedKeys as $cartKey) {
                if (
                    !isset($cartItems[$cartKey])
                    || !is_array($cartItems[$cartKey])
                ) {
                    return redirect()
                        ->route('cart.index')
                        ->with(
                            'error',
                            'Ada produk pilihan yang tidak ditemukan di keranjang.'
                        );
                }

                $storedItem = $cartItems[$cartKey];

                $slug = $this->getCartItemSlug(
                    $cartKey,
                    $storedItem
                );

                $purchaseType = $this->getPurchaseType(
                    $storedItem
                );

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
                        ->with(
                            'error',
                            'Salah satu produk sudah tidak tersedia.'
                        );
                }

                $quantity = max(
                    1,
                    (int) ($storedItem['quantity'] ?? 1)
                );

                try {
                    $purchaseService->validateQuantity(
                        $product,
                        $user,
                        $quantity,
                        $purchaseType,
                        $isAgent
                            ? null
                            : ($storedItem['color'] ?? null)
                    );
                } catch (ValidationException $exception) {
                    return redirect()
                        ->route('cart.index')
                        ->with(
                            'error',
                            'Stok, harga, atau jumlah '
                            . $product->name
                            . ' tidak memenuhi ketentuan pembelian.'
                        );
                }

                $checkoutItems->push(
                    $this->makeCheckoutItem(
                        $product,
                        $user,
                        $quantity,
                        $purchaseType,
                        $purchaseService,
                        $cartKey,
                        isset($storedItem['color'])
                            ? (string) $storedItem['color']
                            : null,
                        isset($storedItem['image'])
                            ? (string) $storedItem['image']
                            : null
                    )
                );
            }
        }

        $subtotal = (float) $checkoutItems->sum(
            fn ($item) => (float) $item['line_subtotal']
        );

        /*
         * Agen memiliki kuantitas pembelian dalam karung.
         * Pengiriman menggunakan berat/pcs produk.
         */
        $totalQuantity = (int) $checkoutItems->sum(
            fn ($item) => (int) $item['quantity_pcs']
        );

        return view('checkout', [
            'checkoutItems' => $checkoutItems,
            'subtotal' => $subtotal,
            'checkoutMode' => $requestedProduct !== ''
                ? 'direct'
                : 'cart',
            'selectedSlugs' => $selectedKeys,
            'provinces' => self::PROVINCES,
            'isAgent' => $isAgent,
            'totalQuantity' => $totalQuantity,
        ]);
    }

    /**
     * Menghitung simulasi ongkos kirim.
     *
     * Berat sementara: 1 kg per pcs.
     */
    private function calculateShippingCost(
        string $city,
        string $province,
        int $totalQuantity
    ): int {
        $cityNormalized = mb_strtolower(trim($city));

        $soloRayaCities = [
            'karanganyar',
            'surakarta',
            'solo',
            'surakarta kota',
            'sukoharjo',
            'boyolali',
            'klaten',
            'sragen',
            'wonogiri',
        ];

        $isSoloRaya = $province === 'Jawa Tengah'
            && collect($soloRayaCities)->contains(
                fn ($name) => str_contains(
                    $cityNormalized,
                    $name
                )
            );

        $weightKg = max(1, $totalQuantity);

        if ($isSoloRaya) {
            $baseCost = 8000;
            $costPerKg = 2000;
        } elseif ($province === 'Jawa Tengah') {
            $baseCost = 12000;
            $costPerKg = 3000;
        } elseif (in_array($province, [
            'DKI Jakarta',
            'Banten',
            'Jawa Barat',
            'DI Yogyakarta',
            'Jawa Timur',
        ], true)) {
            $baseCost = 18000;
            $costPerKg = 4000;
        } else {
            $baseCost = 30000;
            $costPerKg = 7000;
        }

        return $baseCost + ($costPerKg * $weightKg);
    }

    /**
     * Memvalidasi dan membuat pesanan.
     */
    public function store(
        Request $request,
        ProductPurchaseService $purchaseService,
        MidtransService $midtransService
    ) {
        $validated = $request->validate([
            'recipient_name' => [
                'required',
                'string',
                'max:150',
            ],
            'recipient_phone' => [
                'required',
                'string',
                'max:30',
            ],
            'shipping_address' => [
                'required',
                'string',
                'max:2000',
            ],
            'destination_city' => [
                'required',
                'string',
                'max:150',
            ],
            'destination_province' => [
                'required',
                'string',
                'in:' . implode(',', self::PROVINCES),
            ],
            'postal_code' => [
                'nullable',
                'string',
                'max:10',
            ],
            'payment_method' => [
                'required',
                'in:qris',
            ],
            'checkout_mode' => [
                'required',
                'in:direct,cart',
            ],
            'product' => [
                'nullable',
                'string',
                'max:255',
            ],
            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'purchase_type' => [
                'nullable',
                'string',
                'in:regular,flash_sale,clearance',
            ],
            'color' => ['nullable', 'string', 'max:100'],
            'selected' => [
                'nullable',
                'array',
            ],
            'selected.*' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $user = $request->user();

        try {
            $order = DB::transaction(function () use (
                $validated,
                $user,
                $purchaseService,
                $midtransService
            ) {
                /*
                 * Kunci keranjang selama transaksi untuk mengurangi
                 * risiko dua checkout memproses item yang sama.
                 */
                $cartModel = $user->cart()
                    ->lockForUpdate()
                    ->first();

                $cartItems = is_array($cartModel?->items)
                    ? $cartModel->items
                    : [];

                /*
                 * Setiap baris berisi cart key, slug, kuantitas,
                 * dan jenis pembelian.
                 */
                $requestedItems = [];

                if ($validated['checkout_mode'] === 'direct') {
                    $slug = trim(
                        (string) ($validated['product'] ?? '')
                    );

                    if ($slug === '') {
                        throw ValidationException::withMessages([
                            'product' =>
                                'Produk yang akan dibeli tidak ditemukan.',
                        ]);
                    }

                    $purchaseType = $validated['purchase_type']
                        ?? 'regular';

                    if ($purchaseService->isAgent($user)) {
                        $purchaseType = 'regular';
                    }

                    $requestedItems[] = [
                        'cart_key' => null,
                        'slug' => $slug,
                        'quantity' => (int) (
                            $validated['quantity'] ?? 1
                        ),
                        'purchase_type' => $purchaseType,
                        'color' => $purchaseService->isAgent($user)
                            ? null
                            : (isset($validated['color'])
                                ? trim((string) $validated['color'])
                                : null),
                    ];
                } else {
                    $selectedKeys = array_values(array_unique(
                        $validated['selected'] ?? []
                    ));

                    if (empty($selectedKeys)) {
                        throw ValidationException::withMessages([
                            'selected' =>
                                'Pilih minimal satu produk untuk checkout.',
                        ]);
                    }

                    foreach ($selectedKeys as $cartKey) {
                        if (
                            !isset($cartItems[$cartKey])
                            || !is_array($cartItems[$cartKey])
                        ) {
                            throw ValidationException::withMessages([
                                'selected' =>
                                    'Ada produk yang sudah tidak ada di keranjang.',
                            ]);
                        }

                        $storedItem = $cartItems[$cartKey];

                        $slug = $this->getCartItemSlug(
                            $cartKey,
                            $storedItem
                        );

                        $purchaseType = $this->getPurchaseType(
                            $storedItem
                        );

                        if ($purchaseService->isAgent($user)) {
                            $purchaseType = 'regular';
                        }

                        $requestedItems[] = [
                            'cart_key' => $cartKey,
                            'slug' => $slug,
                            'quantity' => max(
                                1,
                                (int) ($storedItem['quantity'] ?? 1)
                            ),
                            'purchase_type' => $purchaseType,
                            'color' => $purchaseService->isAgent($user)
                                ? null
                                : (isset($storedItem['color'])
                                    ? trim((string) $storedItem['color'])
                                    : null),
                        ];
                    }
                }

                $orderLines = [];
                $subtotal = 0.0;
                $totalDiscount = 0.0;
                $totalQuantityPcs = 0;
                $firstSku = null;

                foreach ($requestedItems as $requestedItem) {
                    $slug = $requestedItem['slug'];
                    $quantity = (int) $requestedItem['quantity'];
                    $purchaseType = $requestedItem['purchase_type'];

                    /*
                     * Kunci baris produk untuk mencegah perubahan stok
                     * bersamaan selama proses transaksi.
                     */
                    $product = Product::query()
                        ->where('slug', $slug)
                        ->where('status', true)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'product' =>
                                'Produk ' . $slug . ' tidak tersedia.',
                        ]);
                    }

                    $isAgent = $purchaseService->isAgent($user);

                    /*
                     * Ambil varian yang benar-benar dipilih pelanggan.
                     * Mitra tetap menggunakan stok AgentProductStock.
                     */
                    $variant = $isAgent
                        ? null
                        : $this->resolveProductVariant(
                            $product,
                            $requestedItem['color'] ?? null,
                            true
                        );

                    /*
                     * Validasi ulang role, harga, stok, batas pembelian,
                     * dan jenis pembelian menggunakan varian terpilih.
                     */
                    $purchaseService->validateQuantity(
                        $product,
                        $user,
                        $quantity,
                        $purchaseType,
                        $variant
                    );

                    $pcsPerBag = $isAgent
                        ? $purchaseService->getPcsPerBag($product)
                        : 1;

                    $quantityPcs = $isAgent
                        ? $quantity * $pcsPerBag
                        : $quantity;

                    /*
                     * getPrice() selalu menghasilkan harga per pcs,
                     * termasuk untuk Agen. Kuantitas Agen sudah dikonversi
                     * dari karung menjadi pcs untuk menghitung subtotal.
                     */
                    $purchaseUnitPrice = (float) $purchaseService->getPrice(
                        $product,
                        $user,
                        $purchaseType
                    );

                    /*
                     * Harga item selalu dicatat sebelum diskon.
                     * Diskon Agen baru dihitung setelah seluruh subtotal
                     * pesanan selesai dijumlahkan.
                     */
                    $baseUnitPrice = $isAgent
                        ? $this->getBasePrice($product, true)
                        : $purchaseUnitPrice;

                    if ($baseUnitPrice <= 0) {
                        throw ValidationException::withMessages([
                            'price' => 'Harga produk ' . $product->name
                                . ' belum tersedia untuk akun ini.',
                        ]);
                    }

                    $orderItemPrice = $baseUnitPrice;

                    $baseLineSubtotal = round(
                        $baseUnitPrice * $quantityPcs,
                        2
                    );

                    $lineDiscount = 0.0;
                    $lineSubtotal = $baseLineSubtotal;
                    $isAgentDiscount = false;

                    $agentStock = null;

                    if ($isAgent) {
                        $agentStock = AgentProductStock::query()
                            ->where('product_id', $product->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$agentStock
                            || (int) $agentStock->stock_bags < $quantity
                        ) {
                            throw ValidationException::withMessages([
                                'quantity' =>
                                    'Stok karung Agen untuk '
                                    . $product->name
                                    . ' tidak mencukupi.',
                            ]);
                        }
                    }

                    $orderLines[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'quantity' => $quantityPcs,
                        'quantity_bags' => $isAgent
                            ? $quantity
                            : null,
                        'pcs_per_bag' => $pcsPerBag,
                        'agent_stock' => $agentStock,
                        'price' => $orderItemPrice,
                        'discount' => $lineDiscount,
                        'is_agent_discount' => $isAgentDiscount,
                        'subtotal' => $lineSubtotal,
                        'purchase_type' => $purchaseType,
                        'color' => $requestedItem['color'] ?? null,
                        'cart_key' => $requestedItem['cart_key'],
                    ];

                    $subtotal += $lineSubtotal;
                    $totalDiscount += $lineDiscount;
                    $totalQuantityPcs += $quantityPcs;

                    if (!$firstSku) {
                        $firstSku = $product->sku ?? null;
                    }
                }

                /*
                 * Diskon Agen dihitung dari total subtotal seluruh item,
                 * bukan dari harga satuan produk.
                 */
                $isAgentOrder = $purchaseService->isAgent($user);

                if ($isAgentOrder && $subtotal > 0) {
                    $discountPercentage = $purchaseService
                        ->getAgentDiscountPercentage($user);

                    $totalDiscount = round(
                        $subtotal * ($discountPercentage / 100),
                        2
                    );

                    // Distribusikan nilai diskon ke order_items. Jumlah
                    // seluruh diskon baris akan sama persis dengan total.
                    $remainingDiscount = $totalDiscount;
                    $lineCount = count($orderLines);

                    foreach ($orderLines as $index => &$line) {
                        if ($index === $lineCount - 1) {
                            $lineDiscount = $remainingDiscount;
                        } else {
                            $lineDiscount = round(
                                $line['subtotal'] * ($discountPercentage / 100),
                                2
                            );
                            $lineDiscount = min($lineDiscount, $remainingDiscount);
                        }

                        $line['discount'] = $lineDiscount;
                        $line['is_agent_discount'] = $lineDiscount > 0;
                        $remainingDiscount = round(
                            $remainingDiscount - $lineDiscount,
                            2
                        );
                    }
                    unset($line);
                }

                /*
                 * Gratis ongkir hanya berlaku untuk Agen dengan tujuan
                 * di Pulau Jawa. Agen di luar Jawa dan seluruh role lain
                 * tetap menggunakan perhitungan ongkir normal.
                 */
                $isFreeShipping = $isAgentOrder
                    && in_array(
                        $validated['destination_province'],
                        self::JAVA_PROVINCES,
                        true
                    );

                $shippingCost = $isFreeShipping
                    ? 0
                    : $this->calculateShippingCost(
                        $validated['destination_city'],
                        $validated['destination_province'],
                        $totalQuantityPcs
                    );

                $fullShippingAddress = implode("\n", array_filter([
                    'Nama penerima: ' . $validated['recipient_name'],
                    'Nomor telepon: ' . $validated['recipient_phone'],
                    'Alamat: ' . $validated['shipping_address'],
                    'Kota/Kabupaten: ' . $validated['destination_city'],
                    'Provinsi: ' . $validated['destination_province'],
                    !empty($validated['postal_code'])
                        ? 'Kode pos: ' . $validated['postal_code']
                        : null,
                ]));

                $agent = $isAgentOrder
                    ? $user->agent
                    : null;

                $order = Order::create([
                    'user_id' => $user->id,
                    'agent_id' => $agent?->id,
                    'order_number' => Order::generateOrderNumber($firstSku),

                    'total_amount' => $subtotal,
                    'discount_amount' => $totalDiscount,
                    'shipping_cost' => $shippingCost,
                    'is_free_shipping' => $isFreeShipping,
                    'grand_total' => max(0, $subtotal - $totalDiscount) + $shippingCost,

                    'payment_method' => 'qris',
                    'payment_type' => 'midtrans',
                    'payment_status' => 'pending',
                    'payment_expires_at' => now()->addMinutes(10),

                    'status' => 'pending',
                    'shipping_address' => $fullShippingAddress,
                    'courier' => null,
                ]);
                /*
                 * Simpan alamat terakhir ke profil pengguna.
                 * Alamat di pesanan tetap berupa snapshot.
                 */
                $user->forceFill([
                    'shipping_recipient_name' =>
                        $validated['recipient_name'],
                    'shipping_phone' =>
                        $validated['recipient_phone'],
                    'shipping_address' =>
                        $validated['shipping_address'],
                    'shipping_city' =>
                        $validated['destination_city'],
                    'shipping_province' =>
                        $validated['destination_province'],
                    'shipping_postal_code' =>
                        $validated['postal_code'] ?? null,
                ])->save();

                foreach ($orderLines as $line) {

                    /*
                    |--------------------------------------------------------------------------
                    | TENTUKAN SUMBER STOK
                    |--------------------------------------------------------------------------
                    */

                    if ($line['agent_stock']) {
                        // Agen menggunakan stok karung.
                        $stockSource = 'agent';
                        $stockQuantity = (int) $line['quantity_bags'];
                    } elseif ($line['purchase_type'] === 'flash_sale') {
                        // Flash Sale menggunakan flash_sale_stock.
                        $stockSource = 'flash_sale';
                        $stockQuantity = (int) $line['quantity'];
                    } elseif ($line['purchase_type'] === 'clearance') {
                        // Cuci Gudang menggunakan clearance_stock.
                        $stockSource = 'clearance';
                        $stockQuantity = (int) $line['quantity'];
                    } else {
                        // Pembelian reguler menggunakan products.stock.
                        $stockSource = 'regular';
                        $stockQuantity = (int) $line['quantity'];
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | SIMPAN DETAIL PESANAN
                    |--------------------------------------------------------------------------
                    */

                    $order->items()->create([
                        'product_id' => $line['product']->id,
                        'product_variant_id' => $line['variant']?->id,
                        'color' => $line['color'] ?? null,
                        'quantity' => $line['quantity'],
                        'price' => $line['price'],
                        'discount' => $line['discount'],
                        'is_agent_discount' => $line['is_agent_discount'],
                        'purchase_type' => $line['purchase_type'],
                        'subtotal' => $line['subtotal'],

                        // Metadata untuk pengembalian stok.
                        'stock_source' => $stockSource,
                        'stock_quantity' => $stockQuantity,
                        'pcs_per_bag' => (int) $line['pcs_per_bag'],
                    ]);

                    /*
                    |--------------------------------------------------------------------------
                    | KURANGI STOK AGEN
                    |--------------------------------------------------------------------------
                    */

                    if ($line['agent_stock']) {
                        $line['agent_stock']->decrement(
                            'stock_bags',
                            (int) $line['quantity_bags']
                        );

                        continue;
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | KURANGI STOK CLEARANCE
                    |--------------------------------------------------------------------------
                    */

                    /*
                     * Jika pelanggan memilih varian, kurangi stok pada
                     * product_variants. Tanpa varian, gunakan stok produk
                     * seperti mekanisme lama.
                     */
                    if ($line['variant']) {
                        $variant = $line['variant'];

                        if (!$variant->decreaseStock(
                            (int) $line['quantity'],
                            $line['purchase_type']
                        )) {
                            throw ValidationException::withMessages([
                                'quantity' =>
                                    'Stok varian '
                                    . $variant->name
                                    . ' untuk produk '
                                    . $line['product']->name
                                    . ' tidak mencukupi.',
                            ]);
                        }

                    } elseif ($line['purchase_type'] === 'flash_sale') {

                        $flashSaleStock = $line['product']->flash_sale_stock;

                        if (
                            $flashSaleStock === null ||
                            (int) $flashSaleStock < (int) $line['quantity']
                        ) {
                            throw ValidationException::withMessages([
                                'quantity' =>
                                    'Stok Flash Sale '
                                    . $line['product']->name
                                    . ' tidak mencukupi.',
                            ]);
                        }

                        $line['product']->decrement(
                            'flash_sale_stock',
                            (int) $line['quantity']
                        );

                    } elseif ($line['purchase_type'] === 'clearance') {

                        $clearanceStock = $line['product']->clearance_stock;

                        if (
                            $clearanceStock === null ||
                            (int) $clearanceStock < (int) $line['quantity']
                        ) {
                            throw ValidationException::withMessages([
                                'quantity' =>
                                    'Stok Cuci Gudang '
                                    . $line['product']->name
                                    . ' tidak mencukupi.',
                            ]);
                        }

                        $line['product']->decrement(
                            'clearance_stock',
                            (int) $line['quantity']
                        );

                    } else {

                        /*
                         * KURANGI STOK REGULER PRODUK TANPA VARIAN
                         */
                        if (
                            (int) $line['product']->stock <
                            (int) $line['quantity']
                        ) {
                            throw ValidationException::withMessages([
                                'quantity' =>
                                    'Stok reguler '
                                    . $line['product']->name
                                    . ' tidak mencukupi.',
                            ]);
                        }

                        $line['product']->decrement(
                            'stock',
                            (int) $line['quantity']
                        );
                    }
                }
                /*
                 * Hapus hanya item yang berhasil di-checkout.
                 */
                if (
                    $validated['checkout_mode'] === 'cart'
                    && $cartModel
                ) {
                    foreach ($requestedItems as $requestedItem) {
                        if ($requestedItem['cart_key'] !== null) {
                            unset(
                                $cartItems[$requestedItem['cart_key']]
                            );
                        }
                    }

                    $cartModel->items = $cartItems;
                    $cartModel->save();
                }

                /*
                 * Buat Snap Token sebelum transaksi database selesai.
                 * Jika Midtrans gagal membuat token, seluruh transaksi
                 * dibatalkan sehingga stok dan keranjang tidak berubah.
                 */
                $snapToken = $midtransService->createSnapToken($order);

                $order->snap_token = $snapToken;
                $order->save();

                return $order;
            });
        } catch (ValidationException $exception) {
            if ($validated['checkout_mode'] === 'cart') {
                return redirect()
                    ->route('cart.index')
                    ->with(
                        'error',
                        collect($exception->errors())
                            ->flatten()
                            ->first()
                            ?? 'Produk tidak memenuhi ketentuan pembelian.'
                    );
            }

            throw $exception;
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('checkout.index')
                ->with(
                    'error',
                    'Pesanan belum dapat diproses ke pembayaran Midtrans. '
                    . 'Silakan coba kembali. Stok dan keranjang tidak dikurangi.'
                );
        }

        /*
         * Beri tahu Admin dan Super Admin setelah order dan Snap Token berhasil.
         * Kegagalan notifikasi tidak membatalkan checkout yang sudah berhasil.
         */
        try {
            $order->loadMissing('user');

            User::query()
                ->whereIn('role', ['admin', 'super_admin'])
                ->get()
                ->each(function (User $adminUser) use ($order) {
                    $adminUser->notify(new NewOrderNotification($order));
                });
        } catch (\Throwable $notificationException) {
            report($notificationException);
        }

        /*
         * Sinkronkan session keranjang setelah transaksi database berhasil.
         * Jika pembuatan Snap Token gagal, bagian ini tidak dijalankan dan
         * session keranjang tetap seperti semula.
         */
        if ($validated['checkout_mode'] === 'cart') {
            $remainingCart = $user->cart()->first();

            $remainingCartItems = is_array($remainingCart?->items)
                ? $remainingCart->items
                : [];

            session()->put('cart', $remainingCartItems);
        }

        // Arahkan pelanggan ke halaman pembayaran Midtrans Snap.
        return redirect()->route('midtrans.payment.show', [
            'order' => $order->id,
        ]);
    }
}
