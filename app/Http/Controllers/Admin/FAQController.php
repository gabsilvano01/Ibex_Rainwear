<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FAQController extends Controller
{
    /**
     * Kategori FAQ yang tersedia.
     */
    private const CATEGORIES = [
        'registration',
        'order',
        'product',
        'payment',
        'shipping',
        'refund',
        'membership',
        'others',
    ];

    /**
     * Menampilkan daftar FAQ.
     */
    public function index(Request $request)
    {
        $query = FAQ::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                    ->orWhere('answer', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $faqs = $query
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.faqs.index', compact('faqs'));
    }

    /**
     * Form tambah FAQ.
     */
    public function create()
    {
        $categories = self::CATEGORIES;

        return view('admin.faqs.create', compact('categories'));
    }

    /**
     * Menyimpan FAQ baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'category' => [
                'required',
                'string',
                Rule::in(self::CATEGORIES),
            ],
            'status' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        FAQ::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil ditambahkan.');
    }

    /**
     * Form edit FAQ.
     */
    public function edit(FAQ $faq)
    {
        $categories = self::CATEGORIES;

        return view('admin.faqs.edit', compact('faq', 'categories'));
    }

    /**
     * Memperbarui FAQ.
     */
    public function update(Request $request, FAQ $faq)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'category' => [
                'required',
                'string',
                Rule::in(self::CATEGORIES),
            ],
            'status' => ['required', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $faq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'category' => $validated['category'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil diperbarui.');
    }

    /**
     * Upload gambar untuk editor Trix.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp,gif',
                'max:5120',
            ],
        ]);

        $path = $request->file('image')->store(
            'faqs',
            'public'
        );

        if (!$path) {
            return response()->json([
                'message' => 'Gambar gagal disimpan ke server.',
            ], 500);
        }

        return response()->json([
            'message' => 'Gambar berhasil diunggah.',
            'url' => Storage::disk('public')->url($path),
            'path' => $path,
        ], 201);
    }

    /**
     * Menghapus FAQ.
     */
    public function destroy(FAQ $faq)
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index')
            ->with('success', 'FAQ berhasil dihapus.');
    }
}