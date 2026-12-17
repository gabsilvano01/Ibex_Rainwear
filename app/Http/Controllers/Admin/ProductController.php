<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductVariantImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ProductController extends Controller
{
    /**
     * Folder penyimpanan gambar.
     */
    private function productImagePath(): string
    {
        return public_path('storage/products');
    }

    private function variantImagePath(): string
    {
        return public_path('storage/product-variants');
    }

    /**
     * Membuat folder jika belum tersedia.
     */
    private function ensureImageDirectories(): void
    {
        foreach ([
            $this->productImagePath(),
            $this->variantImagePath(),
        ] as $directory) {
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
        }
    }

    /**
     * Membuat nama file gambar yang unik.
     */
    private function makeImageName($file): string
    {
        return time() . '_' . Str::random(16) . '.' .
            strtolower($file->getClientOriginalExtension());
    }

    /**
     * Menyimpan gambar utama produk.
     */
    private function storeProductImage($file): string
    {
        $this->ensureImageDirectories();

        $filename = $this->makeImageName($file);

        $file->move($this->productImagePath(), $filename);

        return 'products/' . $filename;
    }

    /**
     * Menyimpan gambar varian.
     */
    private function storeVariantImage($file): string
    {
        $this->ensureImageDirectories();

        $filename = $this->makeImageName($file);

        $file->move($this->variantImagePath(), $filename);

        return 'product-variants/' . $filename;
    }

    /**
     * Menghapus file gambar berdasarkan path relatif storage.
     */
    private function deleteImageFile(?string $path): void
    {
        if (!$path) {
            return;
        }

        $fullPath = public_path('storage/' . ltrim($path, '/'));

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    /**
     * Membuat SKU produk otomatis.
     */
    private function generateProductSku(string $name): string
    {
        do {
            $sku = strtoupper(
                Str::slug(Str::limit($name, 20, ''), '') .
                '-' . Str::upper(Str::random(6))
            );
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    /**
     * Membuat SKU varian otomatis.
     */
    private function generateVariantSku(string $productName, string $variantName): string
    {
        do {
            $sku = strtoupper(
                Str::slug($productName, '') .
                '-' .
                Str::slug($variantName, '') .
                '-' .
                Str::upper(Str::random(5))
            );
        } while (ProductVariant::where('sku', $sku)->exists());

        return $sku;
    }

    /**
     * Validasi data produk.
     */
    private function productRules(?Product $product = null): array
    {
        $productId = $product?->id;

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'sku' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'discount_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'premium_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'premium_min_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'premium_max_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'agent_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'agent_min_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'agent_max_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'clearance_active' => [
                'required',
                'boolean',
            ],

            'clearance_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'flash_sale_active' => [
                'required',
                'boolean',
            ],

            'flash_sale_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'flash_sale_start' => [
                'nullable',
                'date',
            ],

            'flash_sale_end' => [
                'nullable',
                'date',
                'after_or_equal:flash_sale_start',
            ],

            'sold_count' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'size' => [
                'nullable',
                'string',
                'max:255',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'featured' => [
                'required',
                'boolean',
            ],

            'is_new' => [
                'required',
                'boolean',
            ],

            'is_bestseller' => [
                'required',
                'boolean',
            ],

            'status' => [
                'required',
                'boolean',
            ],

            'variants' => [
                'required',
                'array',
                'min:1',
            ],

            'variants.*.id' => [
                'nullable',
                'integer',
            ],

            'variants.*.name' => [
                'required',
                'string',
                'max:100',
            ],

            'variants.*.sku' => [
                'nullable',
                'string',
                'max:100',
            ],

            'variants.*.stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'variants.*.clearance_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'variants.*.flash_sale_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'variants.*.images' => [
                'nullable',
                'array',
                'max:3',
            ],

            'variants.*.images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'variants.*.delete_images' => [
                'nullable',
                'array',
            ],

            'variants.*.delete_images.*' => [
                'integer',
            ],
        ];
    }

    /**
     * INDEX
     */
    public function index()
    {
        $products = Product::with('category')
            ->whereNull('archived_at')
            ->latest()
            ->paginate(15);

        return view(
            'admin.products.index',
            compact('products')
        );
    }

    /**
     * Menampilkan produk yang sudah diarsipkan.
     * Arsip terpisah dari status aktif/nonaktif produk.
     */
    public function archived()
    {
        $products = Product::with('category')
            ->whereNotNull('archived_at')
            ->latest('archived_at')
            ->paginate(15);

        return view(
            'admin.products.archived',
            compact('products')
        );
    }

    /**
     * Mengarsipkan produk tanpa mengubah status, stok, harga,
     * promosi, varian, atau riwayat pesanan.
     */
    public function archive(Product $product)
    {
        if ($product->archived_at !== null) {
            return redirect()
                ->route('admin.products.archived')
                ->with('info', 'Produk sudah berada di dalam arsip.');
        }

        $product->forceFill([
            'archived_at' => now(),
        ])->save();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diarsipkan.');
    }

    /**
     * Memulihkan produk tanpa mengubah status aktif/nonaktif sebelumnya.
     */
    public function restore(Product $product)
    {
        if ($product->archived_at === null) {
            return redirect()
                ->route('admin.products.index')
                ->with('info', 'Produk tersebut tidak berada di dalam arsip.');
        }

        $product->forceFill([
            'archived_at' => null,
        ])->save();

        return redirect()
            ->route('admin.products.archived')
            ->with('success', 'Produk berhasil dipulihkan.');
    }

    /**
     * CREATE
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view(
            'admin.products.create',
            compact('categories')
        );
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->productRules()
        );

        $uploadedFiles = [];
        $mainImage = null;

        try {
            $this->ensureImageDirectories();

            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedFiles,
                &$mainImage
            ) {
                /*
                 * Simpan gambar utama jika tersedia.
                 */
                if ($request->hasFile('image')) {
                    $mainImage = $this->storeProductImage(
                        $request->file('image')
                    );

                    $uploadedFiles[] = $mainImage;
                }

                /*
                 * Hitung stok dari seluruh varian.
                 */
                $totalStock = 0;
                $totalClearanceStock = 0;
                $totalFlashSaleStock = 0;

                foreach ($validated['variants'] as $variantData) {
                    $totalStock += (int) $variantData['stock'];

                    $totalClearanceStock += (int) (
                        $variantData['clearance_stock'] ?? 0
                    );

                    $totalFlashSaleStock += (int) (
                        $variantData['flash_sale_stock'] ?? 0
                    );
                }

                /*
                 * Buat produk.
                 */
                $product = Product::create([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'sku' => $validated['sku']
                        ?: $this->generateProductSku($validated['name']),
                    'slug' => $this->makeUniqueSlug($validated['name']),

                    'description' => $validated['description'] ?? null,

                    'price' => $validated['price'],
                    'discount_price' => $validated['discount_price'] ?? null,

                    'premium_price' => $validated['premium_price'] ?? null,
                    'premium_min_qty' => $validated['premium_min_qty'] ?? null,
                    'premium_max_qty' => $validated['premium_max_qty'] ?? null,

                    'agent_price' => $validated['agent_price'] ?? null,
                    'agent_min_qty' => $validated['agent_min_qty'] ?? null,
                    'agent_max_qty' => $validated['agent_max_qty'] ?? null,

                    'clearance_active' => $validated['clearance_active'],
                    'clearance_price' => $validated['clearance_price'] ?? null,
                    'clearance_stock' => $totalClearanceStock,

                    'flash_sale_active' => $validated['flash_sale_active'],
                    'flash_sale_price' => $validated['flash_sale_price'] ?? null,
                    'flash_sale_start' => $validated['flash_sale_start'] ?? null,
                    'flash_sale_end' => $validated['flash_sale_end'] ?? null,
                    'flash_sale_stock' => $totalFlashSaleStock,

                    'stock' => $totalStock,
                    'sold_count' => $validated['sold_count'] ?? 0,

                    'size' => $validated['size'] ?? null,
                    'color' => collect($validated['variants'])
                        ->pluck('name')
                        ->filter()
                        ->unique()
                        ->implode(', '),

                    'image' => $mainImage,

                    'featured' => $validated['featured'],
                    'is_new' => $validated['is_new'],
                    'is_bestseller' => $validated['is_bestseller'],
                    'status' => $validated['status'],
                ]);

                /*
                 * Simpan varian dan foto masing-masing.
                 */
                foreach ($validated['variants'] as $index => $variantData) {
                    $variant = $product->variants()->create([
                        'name' => $variantData['name'],

                        'sku' => $variantData['sku']
                            ?: $this->generateVariantSku(
                                $product->name,
                                $variantData['name']
                            ),

                        'stock' => (int) $variantData['stock'],

                        'clearance_stock' => (int) (
                            $variantData['clearance_stock'] ?? 0
                        ),

                        'flash_sale_stock' => (int) (
                            $variantData['flash_sale_stock'] ?? 0
                        ),

                        'status' => true,
                        'sort_order' => $index,
                    ]);

                    $images = $request->file(
                        "variants.{$index}.images",
                        []
                    );

                    foreach ($images as $imageIndex => $imageFile) {
                        $imagePath = $this->storeVariantImage($imageFile);

                        $uploadedFiles[] = $imagePath;

                        $variant->images()->create([
                            'image' => $imagePath,
                            'sort_order' => $imageIndex,
                        ]);

                        /*
                         * Jika gambar utama belum dipilih,
                         * gunakan foto varian pertama sebagai gambar utama.
                         */
                        if (!$mainImage) {
                            $mainImage = $imagePath;

                            $product->update([
                                'image' => $mainImage,
                            ]);
                        }
                    }
                }
            });

        } catch (Throwable $e) {
            foreach ($uploadedFiles as $path) {
                $this->deleteImageFile($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'Produk gagal disimpan. Periksa kembali data dan foto yang diunggah.',
                ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * SHOW
     */
    public function show(Product $product)
    {
        $product->load([
            'category',
            'variants.images',
        ]);

        return view(
            'admin.products.show',
            compact('product')
        );
    }

    /**
     * EDIT
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        $product->load([
            'category',
            'variants.images',
        ]);

        return view(
            'admin.products.edit',
            compact('product', 'categories')
        );
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate(
            $this->productRules($product)
        );

        $uploadedFiles = [];
        $oldImagesToDelete = [];

        try {
            $this->ensureImageDirectories();

            DB::transaction(function () use (
                $request,
                $validated,
                $product,
                &$uploadedFiles,
                &$oldImagesToDelete
            ) {
                $product->load('variants.images');

                /*
                 * Gambar utama.
                 */
                $mainImage = $product->image;

                if ($request->hasFile('image')) {
                    $newMainImage = $this->storeProductImage(
                        $request->file('image')
                    );

                    $uploadedFiles[] = $newMainImage;

                    if ($mainImage) {
                        $oldImagesToDelete[] = $mainImage;
                    }

                    $mainImage = $newMainImage;
                }

                /*
                 * Hitung total stok berdasarkan data varian.
                 */
                $totalStock = 0;
                $totalClearanceStock = 0;
                $totalFlashSaleStock = 0;

                foreach ($validated['variants'] as $variantData) {
                    $totalStock += (int) $variantData['stock'];

                    $totalClearanceStock += (int) (
                        $variantData['clearance_stock'] ?? 0
                    );

                    $totalFlashSaleStock += (int) (
                        $variantData['flash_sale_stock'] ?? 0
                    );
                }

                /*
                 * Update informasi produk.
                 */
                $product->update([
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],

                    'sku' => $validated['sku']
                        ?: $product->sku
                        ?: $this->generateProductSku($validated['name']),

                    'slug' => $this->makeUniqueSlug(
                        $validated['name'],
                        $product->id
                    ),

                    'description' => $validated['description'] ?? null,

                    'price' => $validated['price'],
                    'discount_price' => $validated['discount_price'] ?? null,

                    'premium_price' => $validated['premium_price'] ?? null,
                    'premium_min_qty' => $validated['premium_min_qty'] ?? null,
                    'premium_max_qty' => $validated['premium_max_qty'] ?? null,

                    'agent_price' => $validated['agent_price'] ?? null,
                    'agent_min_qty' => $validated['agent_min_qty'] ?? null,
                    'agent_max_qty' => $validated['agent_max_qty'] ?? null,

                    'clearance_active' => $validated['clearance_active'],
                    'clearance_price' => $validated['clearance_price'] ?? null,
                    'clearance_stock' => $totalClearanceStock,

                    'flash_sale_active' => $validated['flash_sale_active'],
                    'flash_sale_price' => $validated['flash_sale_price'] ?? null,
                    'flash_sale_start' => $validated['flash_sale_start'] ?? null,
                    'flash_sale_end' => $validated['flash_sale_end'] ?? null,
                    'flash_sale_stock' => $totalFlashSaleStock,

                    'stock' => $totalStock,
                    'sold_count' => $validated['sold_count'] ?? 0,

                    'size' => $validated['size'] ?? null,
                    'color' => collect($validated['variants'])
                        ->pluck('name')
                        ->filter()
                        ->unique()
                        ->implode(', '),

                    'image' => $mainImage,

                    'featured' => $validated['featured'],
                    'is_new' => $validated['is_new'],
                    'is_bestseller' => $validated['is_bestseller'],
                    'status' => $validated['status'],
                ]);

                /*
                 * ID varian yang masih dikirim oleh form.
                 */
                $submittedVariantIds = collect($validated['variants'])
                    ->pluck('id')
                    ->filter()
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all();

                /*
                 * Hapus varian yang sudah dihilangkan dari form.
                 */
                $removedVariants = $product->variants()
                    ->when(
                        !empty($submittedVariantIds),
                        fn ($query) => $query->whereNotIn(
                            'id',
                            $submittedVariantIds
                        )
                    )
                    ->when(
                        empty($submittedVariantIds),
                        fn ($query) => $query
                    )
                    ->get();

                foreach ($removedVariants as $removedVariant) {
                    // Jangan menghapus varian yang sudah dipakai pada pesanan lama.
                    // Nonaktifkan saja agar riwayat transaksi tetap utuh.
                    if ($this->variantHasOrderHistory($removedVariant)) {
                        $removedVariant->update([
                            'status' => false,
                        ]);

                        continue;
                    }

                    foreach ($removedVariant->images as $image) {
                        $oldImagesToDelete[] = $image->image;
                    }

                    $removedVariant->delete();
                }

                /*
                 * Update atau buat varian.
                 */
                foreach ($validated['variants'] as $index => $variantData) {
                    $variantId = $variantData['id'] ?? null;

                    if ($variantId) {
                        $variant = $product->variants()
                            ->whereKey($variantId)
                            ->first();

                        if (!$variant) {
                            throw new \RuntimeException(
                                'Varian produk tidak ditemukan.'
                            );
                        }

                        $variant->update([
                            'name' => $variantData['name'],

                            'sku' => $variantData['sku']
                                ?: $variant->sku
                                ?: $this->generateVariantSku(
                                    $product->name,
                                    $variantData['name']
                                ),

                            'stock' => (int) $variantData['stock'],

                            'clearance_stock' => (int) (
                                $variantData['clearance_stock'] ?? 0
                            ),

                            'flash_sale_stock' => (int) (
                                $variantData['flash_sale_stock'] ?? 0
                            ),

                            'sort_order' => $index,
                        ]);
                    } else {
                        $variant = $product->variants()->create([
                            'name' => $variantData['name'],

                            'sku' => $variantData['sku']
                                ?: $this->generateVariantSku(
                                    $product->name,
                                    $variantData['name']
                                ),

                            'stock' => (int) $variantData['stock'],

                            'clearance_stock' => (int) (
                                $variantData['clearance_stock'] ?? 0
                            ),

                            'flash_sale_stock' => (int) (
                                $variantData['flash_sale_stock'] ?? 0
                            ),

                            'status' => true,
                            'sort_order' => $index,
                        ]);
                    }

                    /*
                     * Hapus foto yang dicentang admin.
                     */
                    $deleteImageIds = $variantData['delete_images'] ?? [];

                    if (!empty($deleteImageIds)) {
                        $imagesToRemove = $variant->images()
                            ->whereIn('id', $deleteImageIds)
                            ->get();

                        foreach ($imagesToRemove as $image) {
                            $oldImagesToDelete[] = $image->image;
                            $image->delete();
                        }
                    }

                    /*
                     * Tambahkan foto baru.
                     */
                    $newImages = $request->file(
                        "variants.{$index}.images",
                        []
                    );

                    $currentImageCount = $variant->images()->count();

                    if (
                        $currentImageCount + count($newImages) > 3
                    ) {
                        throw new \RuntimeException(
                            'Setiap varian maksimal memiliki 3 foto.'
                        );
                    }

                    foreach ($newImages as $imageFile) {
                        $imagePath = $this->storeVariantImage($imageFile);

                        $uploadedFiles[] = $imagePath;

                        $variant->images()->create([
                            'image' => $imagePath,
                            'sort_order' => $variant->images()->count(),
                        ]);

                        /*
                         * Jika produk belum memiliki gambar utama,
                         * gunakan foto varian pertama.
                         */
                        if (!$mainImage) {
                            $mainImage = $imagePath;

                            $product->update([
                                'image' => $mainImage,
                            ]);
                        }
                    }
                }
            });

        } catch (Throwable $e) {
            foreach ($uploadedFiles as $path) {
                $this->deleteImageFile($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'product' => 'Produk gagal diperbarui. Periksa kembali data, foto, dan jumlah foto setiap varian.',
                ]);
        }

        /*
         * Hapus file lama setelah transaksi berhasil.
         */
        foreach (array_unique($oldImagesToDelete) as $oldImage) {
            $this->deleteImageFile($oldImage);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Memeriksa apakah produk sudah pernah masuk ke riwayat pesanan.
     * Produk dengan riwayat pesanan tidak boleh dihapus permanen.
     */
    private function productHasOrderHistory(Product $product): bool
    {
        return DB::table('order_items')
            ->where('product_id', $product->id)
            ->exists();
    }

    /**
     * Memeriksa riwayat pesanan varian jika kolom relasinya tersedia.
     * Pemeriksaan schema mencegah query ke kolom yang belum ada.
     */
    private function variantHasOrderHistory(ProductVariant $variant): bool
    {
        if (!Schema::hasTable('order_items') ||
            !Schema::hasColumn('order_items', 'product_variant_id')) {
            return false;
        }

        return DB::table('order_items')
            ->where('product_variant_id', $variant->id)
            ->exists();
    }

    /**
     * DELETE
     */

    /**
     * Mengubah status aktif/nonaktif produk.
     * Tidak mengubah stok, harga, diskon, atau data promosi.
     */
    public function toggleStatus(Product $product)
    {
        $product->status = ! (bool) $product->status;
        $product->save();

        return redirect()
            ->back()
            ->with(
                'success',
                $product->status
                    ? 'Produk berhasil diaktifkan.'
                    : 'Produk berhasil dinonaktifkan.'
            );
    }
    public function destroy(Product $product)
    {
        /*
         * Produk yang sudah pernah dipesan harus dipertahankan agar
         * relasi order_items dan histori transaksi tidak rusak.
         */
        if ($this->productHasOrderHistory($product)) {
            return back()->with(
                'error',
                'Produk tidak dapat dihapus permanen karena sudah memiliki riwayat pesanan. Status dan data produk tetap dipertahankan.'
            );
        }

        $product->load('variants.images');

        $imagesToDelete = [];

        if ($product->image) {
            $imagesToDelete[] = $product->image;
        }

        foreach ($product->variants as $variant) {
            foreach ($variant->images as $image) {
                $imagesToDelete[] = $image->image;
            }
        }

        try {
            DB::transaction(function () use ($product) {
                // Hapus data turunan terlebih dahulu, baru produk.
                $product->variants()->each(function ($variant) {
                    $variant->images()->delete();
                    $variant->delete();
                });

                $product->delete();
            });
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Produk tidak dapat dihapus karena masih digunakan oleh data lain. Periksa relasi keranjang, wishlist, atau transaksi.'
            );
        }

        // File dihapus hanya setelah transaksi database berhasil.
        foreach (array_unique(array_filter($imagesToDelete)) as $image) {
            $this->deleteImageFile($image);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * Membuat slug unik.
     */
    private function makeUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
