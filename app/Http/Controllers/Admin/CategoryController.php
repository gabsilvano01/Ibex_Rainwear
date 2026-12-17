<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Folder penyimpanan gambar kategori
     */
    private function imagePath()
    {
        return public_path('storage/categories');
    }

    /**
     * INDEX
     */
    public function index()
    {
        $categories = Category::latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * CREATE
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan folder tersedia
        |--------------------------------------------------------------------------
        */

        $directory = $this->imagePath();

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        /*
        |--------------------------------------------------------------------------
        | Upload gambar
        |--------------------------------------------------------------------------
        */

        $image = null;

        if ($request->hasFile('image')) {

            $file = $request->file('image');

            $filename = time()
                . '_'
                . Str::random(10)
                . '.'
                . $file->getClientOriginalExtension();

            $file->move($directory, $filename);

            $image = $filename;
        }

        /*
        |--------------------------------------------------------------------------
        | Simpan kategori
        |--------------------------------------------------------------------------
        */

        Category::create([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image'       => $image,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * SHOW
     */
    public function show(Category $category)
    {
        return redirect()
            ->route('admin.categories.index');
    }

    /**
     * EDIT
     */
    public function edit(Category $category)
    {
        return view(
            'admin.categories.edit',
            compact('category')
        );
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan folder tersedia
        |--------------------------------------------------------------------------
        */

        $directory = $this->imagePath();

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        /*
        |--------------------------------------------------------------------------
        | Gunakan gambar lama
        |--------------------------------------------------------------------------
        */

        $image = $category->image;

        /*
        |--------------------------------------------------------------------------
        | Jika upload gambar baru
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('image')) {

            /*
            | Hapus gambar lama
            */

            if (
                $category->image &&
                File::exists($directory . '/' . $category->image)
            ) {
                File::delete(
                    $directory . '/' . $category->image
                );
            }

            /*
            | Upload gambar baru
            */

            $file = $request->file('image');

            $filename = time()
                . '_'
                . Str::random(10)
                . '.'
                . $file->getClientOriginalExtension();

            $file->move($directory, $filename);

            $image = $filename;
        }

        /*
        |--------------------------------------------------------------------------
        | Update kategori
        |--------------------------------------------------------------------------
        */

        $category->update([
            'name'        => $validated['name'],
            'slug'        => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
            'image'       => $image,
            'status'      => $validated['status'],
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * DELETE
     */
    public function destroy(Category $category)
    {
        /*
        |--------------------------------------------------------------------------
        | Hapus gambar
        |--------------------------------------------------------------------------
        */

        $directory = $this->imagePath();

        if (
            $category->image &&
            File::exists($directory . '/' . $category->image)
        ) {
            File::delete(
                $directory . '/' . $category->image
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Hapus kategori
        |--------------------------------------------------------------------------
        */

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}