@extends('admin.layouts.app')

@section('title', 'Stok Produk Agen')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Stok Produk Agen</h1>
            <p class="text-muted mb-0">
                Informasi stok bersama yang tersedia untuk seluruh agen IBEX Rainwear.
            </p>
        </div>

        <a href="{{ route('admin.agents.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Daftar Agen
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- INFORMASI AGEN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="text-muted small mb-1">Nama Toko Agen</div>

                    <h2 class="h5 fw-bold mb-1">
                        {{ $agent->store_name ?: 'Nama toko belum diisi' }}
                    </h2>

                    <div class="text-muted">
                        {{ $agent->user?->name ?? 'Pengguna tidak ditemukan' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small mb-1">Kode Agen</div>

                    <span class="badge bg-dark fs-6">
                        {{ $agent->agent_code }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI STOK --}}
    <div class="alert alert-info border-0 mb-4">
        <div class="d-flex gap-2">
            <i class="bi bi-info-circle-fill fs-5"></i>

            <div>
                <strong>Sistem Stok Bersama</strong>

                <p class="mb-0 mt-1">
                    Stok pada halaman ini bukan stok khusus milik agen
                    {{ $agent->store_name ?: $agent->agent_code }}.
                    Semua agen menggunakan persediaan produk yang sama.
                    Perubahan stok hanya dapat dilakukan melalui halaman
                    Stok Bersama Agen.
                </p>
            </div>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Produk dengan stok bersama
                    </div>

                    <div class="h3 fw-bold mb-0">
                        {{ number_format($totalProducts, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Total stok karung
                    </div>

                    <div class="h3 fw-bold mb-0">
                        {{ number_format($totalBags, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">
                        Total stok satuan
                    </div>

                    <div class="h3 fw-bold mb-0">
                        {{ number_format($totalPcs, 0, ',', '.') }} pcs
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR STOK BERSAMA --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h3 class="h5 fw-bold mb-1">
                Daftar Stok Bersama
            </h3>

            <p class="text-muted small mb-0">
                Data persediaan yang digunakan oleh seluruh agen.
            </p>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Stok Karung</th>
                            <th class="text-end">PCS per Karung</th>
                            <th class="text-end">Total PCS</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stocks as $stock)

                            @php
                                $bags = (int) $stock->stock_bags;
                                $pcsPerBag = (int) $stock->pcs_per_bag;
                                $totalStock = $bags * $pcsPerBag;
                            @endphp

                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $stock->product?->name ?? 'Produk tidak ditemukan' }}
                                    </div>

                                    <div class="small text-muted">
                                        SKU:
                                        {{ $stock->product?->sku ?: '-' }}
                                    </div>
                                </td>

                                <td class="text-end">
                                    {{ number_format($bags, 0, ',', '.') }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($pcsPerBag, 0, ',', '.') }}
                                </td>

                                <td class="text-end fw-bold">
                                    {{ number_format($totalStock, 0, ',', '.') }} pcs
                                </td>

                                <td class="text-center">
                                    @if($bags > 0 && $totalStock > 0)
                                        <span class="badge bg-success">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Habis
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-box-seam fs-1 text-muted"></i>

                                    <div class="fw-semibold mt-2">
                                        Belum ada stok bersama
                                    </div>

                                    <div class="small text-muted">
                                        Silakan atur stok melalui menu Stok Bersama Agen.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    {{-- TOMBOL KE PENGELOLAAN STOK --}}
    <div class="mt-4">
        <a href="{{ route('admin.agent-stocks.index') }}"
           class="btn btn-danger">
            <i class="bi bi-box-seam me-1"></i>
            Kelola Stok Bersama Agen
        </a>
    </div>

</div>

@endsection
