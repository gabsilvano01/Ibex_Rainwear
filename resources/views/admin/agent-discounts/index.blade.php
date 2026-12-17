@extends('admin.layouts.app')

@section('title', 'Diskon Mitra')

@section('content')
<style>
    .discount-page {
        max-width: 1200px;
        margin: 0 auto;
        color: #171717;
    }

    .discount-card {
        background: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 14px;
        overflow: hidden;
    }

    .discount-header {
        padding: 22px;
        border-bottom: 1px solid #eee;
    }

    .discount-body {
        padding: 22px;
    }

    .discount-title {
        font-size: 22px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .discount-muted {
        color: #777;
        font-size: 13px;
    }

    .discount-table th {
        color: #777;
        font-size: 11px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .discount-table td {
        vertical-align: middle;
        font-size: 13px;
    }

    .discount-input {
        width: 130px;
    }

    .btn-ibex {
        background: #b00000;
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 9px 13px;
        font-weight: 600;
        font-size: 12px;
    }

    .btn-ibex:hover {
        background: #8f0000;
        color: #fff;
    }

    .discount-badge {
        display: inline-block;
        padding: 5px 9px;
        background: #fff0f0;
        color: #a00000;
        border-radius: 6px;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .discount-header,
        .discount-body {
            padding: 14px;
        }
    }
</style>

<div class="discount-page">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="discount-title">Pengaturan Diskon Mitra</h4>
            <p class="discount-muted mb-0">
                Atur persentase diskon masing-masing mitra.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border rounded-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- VALIDATION ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Diskon gagal disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- MITRA LIST --}}
    <div class="discount-card">
        <div class="discount-header">
            <form method="GET"
                  action="{{ route('admin.agent-discounts.index') }}"
                  class="row g-2">
                <div class="col-md-8">
                    <input
                        type="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="Cari nama, email, toko, atau kode mitra..."
                    >
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-dark rounded-3">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.agent-discounts.index') }}"
                       class="btn btn-light border rounded-3">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="discount-body">
            <div class="table-responsive">
                <table class="table discount-table align-middle">
                    <thead>
                        <tr>
                            <th>Mitra</th>
                            <th>Kode Mitra</th>
                            <th>Nama Toko</th>
                            <th>Status</th>
                            <th>Diskon Saat Ini</th>
                            <th>Ubah Diskon</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($agents as $agent)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $agent->user->name ?? 'Nama tidak tersedia' }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ $agent->user->email ?? '-' }}
                                    </div>
                                </td>

                                <td>{{ $agent->agent_code }}</td>
                                <td>{{ $agent->store_name ?: '-' }}</td>

                                <td>
                                    @if ($agent->status)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="discount-badge">
                                        {{ number_format(
                                            (float) ($agent->discount_percentage ?? 0),
                                            2,
                                            ',',
                                            '.'
                                        ) }}%
                                    </span>
                                </td>

                                <td>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.agent-discounts.update', $agent) }}"
                                        class="d-flex flex-wrap align-items-center gap-2"
                                    >
                                        @csrf
                                        {{-- Route update di routes/web.php menggunakan PUT. --}}
                                        @method('PUT')

                                        <input
                                            type="hidden"
                                            name="search"
                                            value="{{ $search }}"
                                        >

                                        <div class="input-group input-group-sm discount-input">
                                            <input
                                                type="number"
                                                name="discount_percentage"
                                                class="form-control"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ old(
                                                    'discount_percentage',
                                                    $agent->discount_percentage ?? 0
                                                ) }}"
                                                required
                                            >
                                            <span class="input-group-text">%</span>
                                        </div>

                                        <button type="submit" class="btn btn-ibex">
                                            <i class="bi bi-check-lg me-1"></i>
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    Belum ada mitra yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                <div class="text-muted small">
                    Menampilkan {{ $agents->firstItem() ?? 0 }}–{{ $agents->lastItem() ?? 0 }}
                    dari {{ $agents->total() }} mitra
                </div>

                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
