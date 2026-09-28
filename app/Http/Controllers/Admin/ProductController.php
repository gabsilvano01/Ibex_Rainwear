<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view(
            'admin.products.index',
            compact('products')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::latest()->get();

        return view(
            'admin.products.create',
            compact('categories')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            /*
            |--------------------------------------------------------------------------
            | PRODUCT
            |--------------------------------------------------------------------------
            */

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'sku' => [
                'required',
                'string',
                'max:50',
                'unique:products,sku',
            ],

            'description' => [
                'nullable',
                'string',
            ],


            /*
            |--------------------------------------------------------------------------
            | HARGA
            |--------------------------------------------------------------------------
            */

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'discount_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'premium_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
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
                'lte:price',
            ],

            'agent_max_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],


            /*
            |--------------------------------------------------------------------------
            | CUCI GUDANG
            |--------------------------------------------------------------------------
            */

            'clearance_active' => [
                'nullable',
                'boolean',
            ],

            'clearance_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'clearance_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],


            /*
            |--------------------------------------------------------------------------
            | FLASH SALE
            |--------------------------------------------------------------------------
            */

            'flash_sale_active' => [
                'nullable',
                'boolean',
            ],

            'flash_sale_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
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


            /*
            |--------------------------------------------------------------------------
            | STOCK
            |--------------------------------------------------------------------------
            */

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | JUMLAH TERJUAL
            |--------------------------------------------------------------------------
            |
            | DIISI MANUAL OLEH ADMIN
            |
            */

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

            'color' => [
                'nullable',
                'string',
                'max:255',
            ],


            /*
            |--------------------------------------------------------------------------
            | IMAGE
            |--------------------------------------------------------------------------
            */

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],


            /*
            |--------------------------------------------------------------------------
            | SETTINGS
            |--------------------------------------------------------------------------
            */

            'featured' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        $image = null;

        if ($request->hasFile('image')) {

            $image = $request
                ->file('image')
                ->store(
                    'products',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | CREATE
        |--------------------------------------------------------------------------
        */

        Product::create([

            // Product
            'category_id' => $validated['category_id'],

            'name' => $validated['name'],

            'sku' => strtoupper(
                trim($validated['sku'])
            ),

            'slug' => $this->generateUniqueSlug(
                $validated['name']
            ),

            'description' =>
                $validated['description'] ?? null,


            // Harga
            'price' =>
                $validated['price'],

            'discount_price' =>
                $validated['discount_price'] ?? null,

            'premium_price' =>
                $validated['premium_price'] ?? null,

            'premium_max_qty' =>
                $validated['premium_max_qty'] ?? null,

            'agent_price' =>
                $validated['agent_price'] ?? null,

            'agent_max_qty' =>
                $validated['agent_max_qty'] ?? null,


            // Clearance
            'clearance_active' =>
                $request->boolean(
                    'clearance_active'
                ),

            'clearance_price' =>
                $validated['clearance_price'] ?? null,

            'clearance_stock' =>
                $validated['clearance_stock'] ?? null,


            // Flash Sale
            'flash_sale_active' =>
                $request->boolean(
                    'flash_sale_active'
                ),

            'flash_sale_price' =>
                $validated['flash_sale_price'] ?? null,

            'flash_sale_start' =>
                $validated['flash_sale_start'] ?? null,

            'flash_sale_end' =>
                $validated['flash_sale_end'] ?? null,

            'flash_sale_stock' =>
                $validated['flash_sale_stock'] ?? null,


            // Stock
            'stock' =>
                $validated['stock'],

            // MANUAL SOLD
            'sold_count' =>
                $validated['sold_count'] ?? 0,


            // Variant
            'size' =>
                $validated['size'] ?? null,

            'color' =>
                $validated['color'] ?? null,


            // Image
            'image' => $image,


            // Settings
            'featured' =>
                $request->boolean('featured'),

            'status' =>
                $request->boolean('status'),
        ]);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        $categories = Category::latest()->get();

        return view(
            'admin.products.edit',
            compact(
                'product',
                'categories'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Product $product
    ) {
        $validated = $request->validate([

            'category_id' => [
                'required',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'products',
                    'sku'
                )->ignore($product->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],


            /*
            |--------------------------------------------------------------------------
            | HARGA
            |--------------------------------------------------------------------------
            */

            'price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'discount_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'premium_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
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
                'lte:price',
            ],

            'agent_max_qty' => [
                'nullable',
                'integer',
                'min:1',
            ],


            /*
            |--------------------------------------------------------------------------
            | CLEARANCE
            |--------------------------------------------------------------------------
            */

            'clearance_active' => [
                'nullable',
                'boolean',
            ],

            'clearance_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
            ],

            'clearance_stock' => [
                'nullable',
                'integer',
                'min:0',
            ],


            /*
            |--------------------------------------------------------------------------
            | FLASH SALE
            |--------------------------------------------------------------------------
            */

            'flash_sale_active' => [
                'nullable',
                'boolean',
            ],

            'flash_sale_price' => [
                'nullable',
                'numeric',
                'min:0',
                'lte:price',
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


            /*
            |--------------------------------------------------------------------------
            | STOCK
            |--------------------------------------------------------------------------
            */

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | SOLD COUNT
            |--------------------------------------------------------------------------
            */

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

            'color' => [
                'nullable',
                'string',
                'max:255',
            ],


            /*
            |--------------------------------------------------------------------------
            | IMAGE
            |--------------------------------------------------------------------------
            */

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],


            /*
            |--------------------------------------------------------------------------
            | SETTINGS
            |--------------------------------------------------------------------------
            */

            'featured' => [
                'nullable',
                'boolean',
            ],

            'status' => [
                'nullable',
                'boolean',
            ],
        ]);


        /*
        |--------------------------------------------------------------------------
        | IMAGE
        |--------------------------------------------------------------------------
        */

        $image = $product->image;

        if ($request->hasFile('image')) {

            if (
                $product->image &&
                Storage::disk('public')->exists(
                    $product->image
                )
            ) {
                Storage::disk('public')->delete(
                    $product->image
                );
            }

            $image = $request
                ->file('image')
                ->store(
                    'products',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE
        |--------------------------------------------------------------------------
        */

        $product->update([

            // Product
            'category_id' =>
                $validated['category_id'],

            'name' =>
                $validated['name'],

            'sku' =>
                strtoupper(
                    trim($validated['sku'])
                ),

            'slug' =>
                $this->generateUniqueSlug(
                    $validated['name'],
                    $product->id
                ),

            'description' =>
                $validated['description'] ?? null,


            // Harga
            'price' =>
                $validated['price'],

            'discount_price' =>
                $validated['discount_price'] ?? null,

            'premium_price' =>
                $validated['premium_price'] ?? null,

            'premium_max_qty' =>
                $validated['premium_max_qty'] ?? null,

            'agent_price' =>
                $validated['agent_price'] ?? null,

            'agent_max_qty' =>
                $validated['agent_max_qty'] ?? null,


            // Clearance
            'clearance_active' =>
                $request->boolean(
                    'clearance_active'
                ),

            'clearance_price' =>
                $validated['clearance_price'] ?? null,

            'clearance_stock' =>
                $validated['clearance_stock'] ?? null,


            // Flash Sale
            'flash_sale_active' =>
                $request->boolean(
                    'flash_sale_active'
                ),

            'flash_sale_price' =>
                $validated['flash_sale_price'] ?? null,

            'flash_sale_start' =>
                $validated['flash_sale_start'] ?? null,

            'flash_sale_end' =>
                $validated['flash_sale_end'] ?? null,

            'flash_sale_stock' =>
                $validated['flash_sale_stock'] ?? null,


            // Stock
            'stock' =>
                $validated['stock'],

            // MANUAL SOLD
            'sold_count' =>
                $validated['sold_count'] ?? 0,


            // Variant
            'size' =>
                $validated['size'] ?? null,

            'color' =>
                $validated['color'] ?? null,


            // Image
            'image' => $image,


            // Settings
            'featured' =>
                $request->boolean('featured'),

            'status' =>
                $request->boolean('status'),
        ]);


        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(Product $product)
    {
        $product->load('category');

        return view(
            'admin.products.show',
            compact('product')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(Product $product)
    {
        if (
            $product->image &&
            Storage::disk('public')->exists(
                $product->image
            )
        ) {
            Storage::disk('public')->delete(
                $product->image
            );
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                'Produk berhasil dihapus.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SLUG
    |--------------------------------------------------------------------------
    */

    private function generateUniqueSlug(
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
                    fn ($query) =>
                        $query->where(
                            'id',
                            '!=',
                            $ignoreId
                        )
                )
                ->exists()
        ) {

            $slug =
                $baseSlug .
                '-' .
                $counter;

            $counter++;
        }

        return $slug;
    }
}