@extends('admin.layouts.app')

@section('title', 'Edit Customer')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Edit Customer</h1>
            <p class="text-muted mb-0">Perbarui informasi akun customer IBEX Rainwear.</p>
        </div>
        <a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-secondary">
            &larr; Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-1">Informasi Customer</h5>
            <small class="text-muted">User ID: #{{ $customer->id }}</small>
        </div>

        <div class="card-body p-4">
            <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $customer->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $customer->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="phone" id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $customer->cell_phone ?? optional($customer->member)->phone) }}"
                            placeholder="Masukkan nomor HP">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" class="form-control" value="Customer" readonly>
                        <small class="text-muted">Role tidak dapat diubah dari formulir ini.</small>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <input type="hidden" name="is_free_shipping" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                    name="is_free_shipping" id="is_free_shipping" value="1"
                                    {{ (string) old('is_free_shipping', $customer->is_free_shipping) === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_free_shipping">
                                    Gratis Ongkir
                                </label>
                            </div>
                            <small class="text-muted">Aktifkan fasilitas gratis ongkir customer.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <input type="hidden" name="is_verified" value="0">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox"
                                    name="is_verified" id="is_verified" value="1"
                                    {{ (string) old('is_verified', $customer->is_verified) === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_verified">
                                    Akun Terverifikasi
                                </label>
                            </div>
                            <small class="text-muted">Aktifkan jika akun sudah diverifikasi.</small>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.customers.show', $customer->id) }}"
                        class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-danger">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Informasi Akun</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">User ID</small>
                    <strong>#{{ $customer->id }}</strong>
                </div>
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Tanggal Terdaftar</small>
                    <strong>{{ $customer->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>
            </div>
            <div class="alert alert-info mb-0">
                Perubahan di halaman ini tidak mengubah paket atau riwayat membership.
            </div>
        </div>
    </div>

</div>
@endsection