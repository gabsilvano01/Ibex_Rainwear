<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReviewController extends Controller
{
    public function store(Request $request, int $order, int $product): RedirectResponse
    {
        // Validasi rating, komentar, foto, dan video.
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],

            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'video' => [
                'nullable',
                'file',
                'mimes:mp4,mov,webm',
                'max:51200',
            ],
        ], [
            'rating.required' => 'Silakan pilih rating bintang.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.max' => 'Ulasan maksimal 2000 karakter.',

            'photos.array' => 'Format foto tidak valid.',
            'photos.max' => 'Maksimal 5 foto untuk setiap ulasan.',
            'photos.*.image' => 'File yang diunggah harus berupa gambar.',
            'photos.*.mimes' => 'Foto hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 5 MB.',

            'video.file' => 'Video yang diunggah tidak valid.',
            'video.mimes' => 'Video hanya boleh MP4, MOV, atau WEBM.',
            'video.max' => 'Ukuran video maksimal 50 MB.',
        ]);

        $user = $request->user('web');

        // Pastikan pesanan benar-benar milik pengguna.
        $orderData = Order::query()
            ->where('user_id', $user->id)
            ->with('items')
            ->findOrFail($order);

        // Pertahankan aturan pesanan harus selesai dan lunas.
        if (
            $orderData->status !== 'completed' ||
            $orderData->payment_status !== 'paid'
        ) {
            throw ValidationException::withMessages([
                'rating' => 'Ulasan hanya dapat diberikan setelah pesanan selesai dan pembayaran berhasil.',
            ]);
        }

        // Pastikan produk terdapat dalam pesanan.
        $productExists = $orderData->items
            ->contains('product_id', $product);

        if (!$productExists) {
            abort(403, 'Produk ini tidak terdapat dalam pesanan Anda.');
        }

        // Cegah pengguna memberikan ulasan ganda.
        $alreadyReviewed = Review::query()
            ->where('user_id', $user->id)
            ->where('order_id', $orderData->id)
            ->where('product_id', $product)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with(
                'error',
                'Anda sudah memberikan ulasan untuk produk ini.'
            );
        }

        // Menyimpan daftar file agar dapat dibersihkan
        // jika proses database mengalami kegagalan.
        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $user,
                $orderData,
                $product,
                $validated,
                $request,
                &$storedFiles
            ) {
                // Simpan data utama ulasan.
                $review = Review::create([
                    'user_id' => $user->id,
                    'product_id' => $product,
                    'order_id' => $orderData->id,
                    'rating' => $validated['rating'],
                    'comment' => $validated['comment'] ?? null,
                ]);

                // Simpan maksimal 5 foto.
                foreach ($request->file('photos', []) as $photo) {
                    $path = $photo->store(
                        "reviews/{$review->id}/photos",
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan foto ulasan.'
                        );
                    }

                    $storedFiles[] = $path;

                    $review->media()->create([
                        'type' => 'photo',
                        'path' => $path,
                        'mime_type' => $photo->getMimeType(),
                        'file_size' => $photo->getSize(),
                    ]);
                }

                // Simpan maksimal 1 video.
                if ($request->hasFile('video')) {
                    $video = $request->file('video');

                    $path = $video->store(
                        "reviews/{$review->id}/videos",
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Gagal menyimpan video ulasan.'
                        );
                    }

                    $storedFiles[] = $path;

                    $review->media()->create([
                        'type' => 'video',
                        'path' => $path,
                        'mime_type' => $video->getMimeType(),
                        'file_size' => $video->getSize(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            // Bersihkan file jika transaksi database gagal.
            foreach ($storedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return back()->with(
            'success',
            'Terima kasih! Rating dan ulasan Anda berhasil dikirim.'
        );
    }
}
