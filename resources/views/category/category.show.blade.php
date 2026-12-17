@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <p class="text-uppercase text-muted small mb-1">Kategori Produk</p>
        <h1 class="fw-bold">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-muted">{{ $category->description }}</p>
        @endif
    </div>

    @if($products->isEmpty())
        <div class="py-5 text-center">
            <h4>Belum ada produk di kategori ini</h4>
            <p class="text-muted mb-0">Pilih kategori ini pada formulir tambah/edit produk di Admin agar produk muncul di sini.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        @php
                            $imagePath = $product->image;
                            if ($imagePath && !str_starts_with($imagePath, 'http')) {
                                if (str_starts_with($imagePath, 'storage/')) {
                                    $imageUrl = asset($imagePath);
                                } elseif (str_starts_with($imagePath, 'images/')) {
                                    $imageUrl = asset($imagePath);
                                } else {
                                    $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath);
                                }
                            } else {
                                $imageUrl = $imagePath;
                            }
                        @endphp

                        @if($imageUrl)
                            <img src="{{ $imageUrl }}" class="card-img-top" alt="{{ $product->name }}" style="height:260px; object-fit:contain;" onerror="this.style.display='none'">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:260px;">
                                <span class="text-muted small">Gambar belum tersedia</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <p class="text-muted small text-uppercase mb-1">IBEX Rainwear</p>
                            <h6 class="card-title">{{ $product->name }}</h6>
                            <p class="fw-bold mb-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            <a href="{{ route('product.detail', ['product' => $product->slug]) }}" class="btn btn-outline-dark mt-auto">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
