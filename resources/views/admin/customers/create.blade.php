@extends('admin.layouts.app')

@section('title', 'Tambah Customer')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Tambah Customer</h1>
            <p class="text-muted mb-0">
                Customer baru otomatis terdaftar sebagai Member.
            </p>
        </div>

        <a href="{{ route('admin.customers.index') }}"
           class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Data Customer</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.customers.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            required
                        >

                        <small class="text-muted">
                            Minimal 8 karakter.
                        </small>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-semibold">
                            Nomor HP
                        </label>

                        <input
                            type="text"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone') }}"
                        >

                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                </div>

                <hr>

                <h6 class="fw-bold mb-3">Status Akun</h6>

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                name="is_verified"
                                value="1"
                                id="is_verified"
                                class="form-check-input"
                                {{ old('is_verified') ? 'checked' : '' }}
                            >

                            <label
                                for="is_verified"
                                class="form-check-label"
                            >
                                Akun terverifikasi
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="form-check">
                            <input
                                type="checkbox"
                                name="is_free_shipping"
                                value="1"
                                id="is_free_shipping"
                                class="form-check-input"
                                {{ old('is_free_shipping') ? 'checked' : '' }}
                            >

                            <label
                                for="is_free_shipping"
                                class="form-check-label"
                            >
                                Gratis ongkir
                            </label>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a
                        href="{{ route('admin.customers.index') }}"
                        class="btn btn-secondary"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn btn-dark px-4"
                    >
                        + Tambah Customer
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection