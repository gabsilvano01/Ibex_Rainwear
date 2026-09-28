<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * LIST PRODUCTS
     */
    public function index(Request $request): View
    {
        $query = Product::query();

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER NEW
        |--------------------------------------------------------------------------
        */
        if ($request->filled('is_new')) {
            $query->where('is_new', $request->is_new);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STOCK
        |--------------------------------------------------------------------------
        */
        if ($request->filled('stock')) {
            if ($request->stock === 'available') {
                $query->where('stock', '>', 0);
            }

            if ($request->stock === 'empty') {
                $query->where('stock', '<=', 0);
            }
        }

        $products = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    /**
     * FORM CREATE
     */
    public function create(): View
    {
        return view('admin.products.create');
    }

    /**
     * SIMPAN PRODUCT
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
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

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'size' => [
                'nullable',
                'string',
                'max:255',
            ],

            'color' => [
                'nullable',
                'string',
                'max:255',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'is_new' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | FLASH SALE
            |--------------------------------------------------------------------------
            */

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
                'after:flash_sale_start',
            ],

            'flash_sale_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TAMBAHAN FLASH SALE
        |--------------------------------------------------------------------------
        */

        $flashSaleActive = $request->boolean('flash_sale_active');

        if ($flashSaleActive) {
            if (
                empty($validated['flash_sale_price']) ||
                empty($validated['flash_sale_start']) ||
                empty($validated['flash_sale_end'])
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'flash_sale_active' =>
                            'Jika Flash Sale diaktifkan, harga, waktu mulai, dan waktu berakhir wajib diisi.',
                    ]);
            }

            if (
                (float) $validated['flash_sale_price']
                >= (float) $validated['price']
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'flash_sale_price' =>
                            'Harga Flash Sale harus lebih murah dari harga normal.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GENERATE UNIQUE SLUG
        |--------------------------------------------------------------------------
        */

        $slug = $this->generateUniqueSlug($validated['name']);

        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request
                ->file('image')
                ->store('products', 'public');
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE PRODUCT
        |--------------------------------------------------------------------------
        */

        Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'size' => $validated['size'] ?? null,
            'color' => $validated['color'] ?? null,
            'image' => $imagePath,
            'is_new' => $request->boolean('is_new'),
            'status' => $request->boolean('status', true),

            /*
            |--------------------------------------------------------------------------
            | FLASH SALE
            |--------------------------------------------------------------------------
            */

            'flash_sale_active' => $flashSaleActive,
            'flash_sale_price' => $flashSaleActive
                ? ($validated['flash_sale_price'] ?? null)
                : null,
            'flash_sale_start' => $flashSaleActive
                ? ($validated['flash_sale_start'] ?? null)
                : null,
            'flash_sale_end' => $flashSaleActive
                ? ($validated['flash_sale_end'] ?? null)
                : null,
            'flash_sale_stock' => $flashSaleActive
                ? ($validated['flash_sale_stock'] ?? null)
                : null,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * FORM EDIT
     */
    public function edit(Product $product): View
    {
        return view(
            'admin.products.edit',
            compact('product')
        );
    }

    /**
     * UPDATE PRODUCT
     */
    public function update(
        Request $request,
        Product $product
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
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

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'size' => [
                'nullable',
                'string',
                'max:255',
            ],

            'color' => [
                'nullable',
                'string',
                'max:255',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'is_new' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | FLASH SALE
            |--------------------------------------------------------------------------
            */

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
                'after:flash_sale_start',
            ],

            'flash_sale_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FLASH SALE
        |--------------------------------------------------------------------------
        */

        $flashSaleActive = $request->boolean('flash_sale_active');

        if ($flashSaleActive) {
            if (
                empty($validated['flash_sale_price']) ||
                empty($validated['flash_sale_start']) ||
                empty($validated['flash_sale_end'])
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'flash_sale_active' =>
                            'Jika Flash Sale diaktifkan, harga, waktu mulai, dan waktu berakhir wajib diisi.',
                    ]);
            }

            if (
                (float) $validated['flash_sale_price']
                >= (float) $validated['price']
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'flash_sale_price' =>
                            'Harga Flash Sale harus lebih murah dari harga normal.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GENERATE UNIQUE SLUG
        |--------------------------------------------------------------------------
        */

        $slug = $this->generateUniqueSlug(
            $validated['name'],
            $product->id
        );

        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA
        |--------------------------------------------------------------------------
        */

        $product->name = $validated['name'];
        $product->slug = $slug;
        $product->description = $validated['description'] ?? null;
        $product->price = $validated['price'];
        $product->stock = $validated['stock'];
        $product->size = $validated['size'] ?? null;
        $product->color = $validated['color'] ?? null;
        $product->is_new = $request->boolean('is_new');
        $product->status = $request->boolean('status', true);

        /*
        |--------------------------------------------------------------------------
        | FLASH SALE
        |--------------------------------------------------------------------------
        */

        $product->flash_sale_active = $flashSaleActive;

        $product->flash_sale_price = $flashSaleActive
            ? ($validated['flash_sale_price'] ?? null)
            : null;

        $product->flash_sale_start = $flashSaleActive
            ? ($validated['flash_sale_start'] ?? null)
            : null;

        $product->flash_sale_end = $flashSaleActive
            ? ($validated['flash_sale_end'] ?? null)
            : null;

        $product->flash_sale_stock = $flashSaleActive
            ? ($validated['flash_sale_stock'] ?? null)
            : null;

        /*
        |--------------------------------------------------------------------------
        | IMAGE BARU
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {
            $product->image = $request
                ->file('image')
                ->store('products', 'public');
        }

        $product->save();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * DELETE PRODUCT
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * TOGGLE NEW
     */
    public function toggleNew(Product $product): RedirectResponse
    {
        $product->update([
            'is_new' => !$product->is_new,
        ]);

        return back()->with(
            'success',
            $product->is_new
                ? 'Produk sekarang masuk NEW.'
                : 'Produk dihapus dari NEW.'
        );
    }

    /**
     * TOGGLE STATUS
     */
    public function toggleStatus(Product $product): RedirectResponse
    {
        $product->update([
            'status' => !$product->status,
        ]);

        return back()->with(
            'success',
            $product->status
                ? 'Produk diaktifkan.'
                : 'Produk dinonaktifkan.'
        );
    }

    /**
     * TAMBAH STOK / RESTOCK
     */
    public function restock(
        Request $request,
        Product $product
    ): RedirectResponse {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product->increaseStock(
            (int) $validated['quantity']
        );

        return back()->with(
            'success',
            'Stok produk berhasil ditambahkan.'
        );
    }

    /**
     * GENERATE UNIQUE SLUG
     */
    private function generateUniqueSlug(
        string $name,
        ?int $ignoreProductId = null
    ): string {
        $slug = Str::slug($name);

        $originalSlug = $slug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when(
                    $ignoreProductId,
                    fn ($query) => $query->where(
                        'id',
                        '!=',
                        $ignoreProductId
                    )
                )
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}