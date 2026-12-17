<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberSlider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class MemberSliderController extends Controller
{
    public function index()
    {
        $sliders = MemberSlider::with('images')
            ->latest('id')
            ->get();

        return view('admin.member-sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('admin.member-sliders.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['required', 'array', 'min:3', 'max:4'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'images.required' => 'Pilih 3 sampai 4 gambar untuk slider.',
            'images.min' => 'Minimal harus mengunggah 3 gambar.',
            'images.max' => 'Maksimal hanya 4 gambar.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedPaths
            ) {
                $slider = MemberSlider::create([
                    'name' => $validated['name'],
                    'is_active' => $request->boolean('is_active'),
                ]);

                foreach ($request->file('images') as $index => $image) {
                    $path = $image->store('member-sliders', 'public');

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan salah satu gambar slider.'
                        );
                    }

                    $uploadedPaths[] = $path;

                    $slider->images()->create([
                        'image' => $path,
                        'sort_order' => $index + 1,
                    ]);
                }
            });
        } catch (Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'images' => 'Slider gagal disimpan. Periksa kembali gambar dan database.',
                ]);
        }

        return redirect()
            ->route('admin.member-sliders.index')
            ->with('success', 'Member Slider berhasil ditambahkan.');
    }

    public function edit(MemberSlider $member_slider)
    {
        $slider = $member_slider->load('images');

        return view('admin.member-sliders.edit', compact('slider'));
    }

    public function update(Request $request, MemberSlider $member_slider)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['sometimes', 'array', 'min:3', 'max:4'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ], [
            'images.min' => 'Jika mengganti gambar, unggah minimal 3 gambar.',
            'images.max' => 'Maksimal hanya 4 gambar.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ]);

        $newFiles = $request->file('images', []);

        if (!is_array($newFiles)) {
            $newFiles = [];
        }

        $newFiles = array_values(array_filter($newFiles));

        if (count($newFiles) === 1 || count($newFiles) === 2) {
            throw ValidationException::withMessages([
                'images' => 'Unggah 3 atau 4 gambar sekaligus untuk mengganti gambar slider.',
            ]);
        }

        $oldPaths = $member_slider->images()
            ->pluck('image')
            ->all();

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $member_slider,
                $newFiles,
                &$uploadedPaths
            ) {
                $member_slider->update([
                    'name' => $validated['name'],
                    'is_active' => $request->boolean('is_active'),
                ]);

                // Jika tidak memilih gambar baru, gambar lama tetap digunakan.
                if (count($newFiles) === 0) {
                    return;
                }

                foreach ($newFiles as $index => $image) {
                    $path = $image->store('member-sliders', 'public');

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan salah satu gambar slider.'
                        );
                    }

                    $uploadedPaths[] = $path;
                }

                $member_slider->images()->delete();

                foreach ($uploadedPaths as $index => $path) {
                    $member_slider->images()->create([
                        'image' => $path,
                        'sort_order' => $index + 1,
                    ]);
                }
            });
        } catch (Throwable $e) {
            foreach ($uploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'images' => 'Perubahan slider gagal disimpan. Silakan periksa kembali.',
                ]);
        }

        // Hapus gambar lama hanya setelah transaksi berhasil.
        if (count($newFiles) > 0) {
            foreach ($oldPaths as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.member-sliders.index')
            ->with('success', 'Member Slider berhasil diperbarui.');
    }

    public function destroy(MemberSlider $member_slider)
    {
        $paths = $member_slider->images()
            ->pluck('image')
            ->all();

        try {
            DB::transaction(function () use ($member_slider) {
                $member_slider->delete();
            });
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.member-sliders.index')
                ->with('error', 'Member Slider gagal dihapus.');
        }

        foreach ($paths as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->route('admin.member-sliders.index')
            ->with('success', 'Member Slider berhasil dihapus.');
    }
}