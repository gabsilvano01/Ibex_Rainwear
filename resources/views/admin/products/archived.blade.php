@extends('admin.layouts.app')

@section('title', 'Arsip Produk')

@section('content')
<style>
    .archive-card{background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden}
    .archive-head{padding:22px 24px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;gap:12px}
    .archive-head h4{margin:0;color:#111827;font-size:20px;font-weight:750}
    .archive-head p{margin:5px 0 0;color:#6b7280;font-size:12px}
    .archive-table-wrap{width:100%;overflow-x:auto}
    .archive-table{width:100%;margin:0;min-width:650px}
    .archive-table th{background:#f8f9fb;color:#6b7280;font-size:10px;text-transform:uppercase;letter-spacing:.04em}
    .archive-table th,.archive-table td{padding:13px 14px;vertical-align:middle;border-bottom:1px solid #f0f1f3}
    .archive-product{display:flex;align-items:center;gap:10px;min-width:220px}
    .archive-product img,.archive-placeholder{width:48px;height:48px;object-fit:contain;border:1px solid #e5e7eb;border-radius:8px;padding:3px}
    .archive-placeholder{display:grid;place-items:center;color:#9ca3af}
    .archive-name{font-weight:700;color:#111827;font-size:12px}
    .archive-meta{font-size:10px;color:#9ca3af}
    .archive-actions{display:flex;gap:6px;align-items:center}
    .archive-btn{border:1px solid #e5e7eb;background:#fff;border-radius:7px;padding:7px 10px;font-size:11px;font-weight:700;text-decoration:none;color:#374151;white-space:nowrap}
    .archive-btn:hover{background:#f3f4f6;color:#111827}
    .archive-btn.restore{background:#b00000;color:#fff;border-color:#b00000}
    .archive-btn.restore:hover{background:#8f0000;color:#fff}
    .archive-alert{padding:12px 15px;border:1px solid #e5e7eb;border-radius:8px;font-size:13px}
</style>

<div class="archive-card">
    <div class="archive-head">
        <div>
            <h4>Arsip Produk</h4>
            <p>Produk di sini disembunyikan dari katalog, tetapi data dan riwayatnya tetap disimpan.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="archive-btn">Kembali ke Produk</a>
    </div>

    <div class="p-3">
        @if (session('success'))
            <div class="alert alert-success archive-alert">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger archive-alert">{{ session('error') }}</div>
        @endif
    </div>

    <div class="archive-table-wrap">
        <table class="table archive-table align-middle">
            <thead>
                <tr>
                    <th style="width:60px">No.</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Status Sebelum Arsip</th>
                    <th>Tanggal Diarsipkan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $products->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="archive-product">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                @else
                                    <div class="archive-placeholder"><i class="bi bi-image"></i></div>
                                @endif
                                <div>
                                    <div class="archive-name">{{ $product->name }}</div>
                                    <div class="archive-meta">SKU: {{ $product->sku ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $product->status ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->status ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $product->archived_at?->format('d-m-Y H:i') ?? '-' }}</td>
                        <td>
                            <div class="archive-actions">
                                <form method="POST" action="{{ route('admin.products.restore', $product->id) }}"
                                      onsubmit="return confirm('Pulihkan produk ini ke daftar Produk?')">
                                    @csrf
                                    <button type="submit" class="archive-btn restore">
                                        <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                                      onsubmit="return confirm('Hapus permanen produk ini? Produk dengan riwayat pesanan akan ditolak.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="archive-btn">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-archive fs-3 d-block mb-2"></i>
                            Belum ada produk yang diarsipkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">
        {{ $products->links() }}
    </div>
</div>
@endsection
