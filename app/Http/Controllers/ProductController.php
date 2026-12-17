<?php

namespace App\Http\Controllers;

use App\Models\AgentProductStock;
use App\Models\Product;
use App\Models\Review;
use App\Services\ProductPurchaseService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductPurchaseService $purchaseService;

    public function __construct(ProductPurchaseService $purchaseService)
    {
        $this->purchaseService = $purchaseService;
    }

    /**
     * Menampilkan detail produk berdasarkan slug.
     */
    public function show(Product $product)
    {
        // Produk yang sudah diarsipkan tidak boleh dibuka dari halaman publik.
        // Data produk tetap tersimpan dan dapat dipulihkan melalui halaman admin.
        if (!is_null($product->archived_at)) {
            abort(404);
        }

        // Memuat kategori, varian aktif, dan foto setiap varian.
        $product->load([
            'category',
            'variants' => function ($query) {
                $query->where('status', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');
            },
            'variants.images' => function ($query) {
                $query->orderBy('sort_order')
                    ->orderBy('id');
            },
        ]);

        $user = auth()->user();

        // Identifikasi jenis pengguna.
        $viewerIsAgent = $this->purchaseService->isAgent($user);
        $viewerIsPremium = $this->purchaseService->isPremium($user);

        // Inisialisasi stok Mitra.
        $agentStock = null;
        $agentStockBags = 0;
        $agentStockPcs = 0;
        $pcsPerBag = 1;

        if ($viewerIsAgent) {
            $agentStock = AgentProductStock::where(
                'product_id',
                $product->id
            )->first();

            $agentStockBags = max(
                0,
                (int) ($agentStock?->stock_bags ?? 0)
            );

            $pcsPerBag = $this->purchaseService->getPcsPerBag($product);

            $agentStockPcs = $agentStockBags * $pcsPerBag;
        }

        // Mengambil warna dari varian aktif.
        $colors = $product->variants
            ->pluck('name')
            ->filter()
            ->values();

        // Fallback untuk produk lama tanpa data varian.
        if ($colors->isEmpty() && !empty($product->color)) {
            $colors = collect(explode(',', $product->color))
                ->map(fn ($color) => trim($color))
                ->filter()
                ->values();
        }

        // Menentukan URL foto utama produk.
        $productImageUrl = $product->image
            ? (
                str_starts_with($product->image, 'http://') ||
                str_starts_with($product->image, 'https://')
                    ? $product->image
                    : (
                        str_starts_with($product->image, 'images/')
                            ? asset($product->image)
                            : asset('storage/' . $product->image)
                    )
            )
            : asset('images/product/jaket1.png');

        // Stok reguler.
        $stock = max(0, (int) ($product->stock ?? 0));

        // Membaca jenis pembelian dari URL.
        $purchaseType = strtolower(
            (string) request()->query('purchase_type', 'regular')
        );

        if (!in_array(
            $purchaseType,
            ['regular', 'clearance', 'flash_sale'],
            true
        )) {
            $purchaseType = 'regular';
        }

        // Mitra tidak dapat menggunakan stok promo.
        // Pengguna non-Premium hanya dapat membeli reguler.
        if (
            $viewerIsAgent ||
            (!$viewerIsPremium && $purchaseType !== 'regular')
        ) {
            $purchaseType = 'regular';
        }

        // Harga reguler berdasarkan jenis pengguna.
        $regularPrice = $this->purchaseService->getPrice(
            $product,
            $user,
            'regular'
        );

        // Harga Cuci Gudang dan Flash Sale.
        $clearancePrice = (float) ($product->clearance_price ?? 0);
        $flashSalePrice = (float) ($product->flash_sale_price ?? 0);

        // Ketersediaan Cuci Gudang.
        $clearanceAvailable =
            $viewerIsPremium &&
            !$viewerIsAgent &&
            $product->isClearanceActive() &&
            $product->hasClearanceStock() &&
            $clearancePrice > 0;

        // Ketersediaan Flash Sale.
        $flashSaleAvailable =
            $viewerIsPremium &&
            !$viewerIsAgent &&
            $product->isFlashSaleActive() &&
            (int) ($product->flash_sale_stock ?? 0) > 0 &&
            $flashSalePrice > 0;

        // Inisialisasi harga dan stok.
        $productPrice = $regularPrice;
        $availableQuantity = $stock;

        // Menentukan harga dan stok sesuai jenis pembelian.
        if ($purchaseType === 'clearance' && $clearanceAvailable) {
            $productPrice = $clearancePrice;

            $availableQuantity = max(
                0,
                (int) ($product->clearance_stock ?? 0)
            );
        } elseif ($purchaseType === 'flash_sale' && $flashSaleAvailable) {
            $productPrice = $flashSalePrice;

            $availableQuantity = max(
                0,
                (int) ($product->flash_sale_stock ?? 0)
            );
        } elseif ($viewerIsAgent) {
            $productPrice = $this->purchaseService->getPricePerBag(
                $product,
                $user
            );

            $availableQuantity = $agentStockBags;
        } else {
            $purchaseType = 'regular';
        }

        // Batas maksimal pembelian.
        $purchaseLimit = $product->getPurchaseLimit($user);

        // Mengambil rata-rata rating produk.
        $averageRating = (float) Review::where(
            'product_id',
            $product->id
        )->avg('rating');

        // Menghitung jumlah ulasan.
        $reviewCount = Review::where(
            'product_id',
            $product->id
        )->count();

        // Mengambil ulasan beserta pengguna dan media.
        $reviews = Review::with([
            'user:id,name',
            'media',
        ])
            ->where('product_id', $product->id)
            ->latest()
            ->paginate(10);

        return view('product.detail', compact(
            'product',
            'user',
            'viewerIsAgent',
            'viewerIsPremium',
            'agentStock',
            'agentStockBags',
            'agentStockPcs',
            'pcsPerBag',
            'colors',
            'productImageUrl',
            'stock',
            'purchaseType',
            'regularPrice',
            'clearancePrice',
            'flashSalePrice',
            'clearanceAvailable',
            'flashSaleAvailable',
            'productPrice',
            'availableQuantity',
            'purchaseLimit',
            'averageRating',
            'reviewCount',
            'reviews'
        ));
    }

    /**
     * Pencarian produk.
     */
    public function search(Request $request)
    {
        $keyword = trim(
            (string) (
                $request->input('q')
                ?? $request->input('keyword')
                ?? $request->input('search')
                ?? ''
            )
        );

        $products = Product::query()
            ->whereNull('archived_at')
            ->where('status', true)
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery
                        ->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('sku', 'like', '%' . $keyword . '%')
                        ->orWhere('description', 'like', '%' . $keyword . '%');
                });
            })
            ->with('category')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('product.search', compact(
            'products',
            'keyword'
        ));
    }
}
