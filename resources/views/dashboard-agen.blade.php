{{-- resources/views/dashboard-agen.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">

            {{-- Welcome --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h2 class="fw-bold">Welcome, Mitra {{ Auth::user()->first_name }}! 🏆</h2>
                    <p class="text-secondary">Anda memiliki akses eksklusif sebagai Mitra IBEX Rainwear.</p>
                    <small class="text-muted">
                        Bergabung sejak:
                        {{ Auth::user()->agen_since ? Auth::user()->agen_since->format('d M Y') : '-' }}
                    </small>
                </div>
            </div>

            {{-- Stats --}}
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-secondary">Total Belanja</h5>
                            <h3 class="fw-bold">Rp {{ number_format(Auth::user()->total_spent, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-secondary">Diskon Aktif</h5>
                            <h3 class="fw-bold text-success">15%</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-secondary">Promo Eksklusif</h5>
                            <h3 class="fw-bold text-primary">5</h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center">
                            <h5 class="text-secondary">Status</h5>
                            <h3 class="fw-bold text-warning">⭐ MITRA</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Menu Eksklusif Mitra --}}
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <i class="fa-solid fa-tag fa-2x text-danger mb-3"></i>
                            <h5>Diskon Khusus Mitra</h5>
                            <p class="text-secondary small">Dapatkan diskon tambahan 15% untuk semua produk</p>
                            <a href="#" class="btn btn-dark btn-sm">Lihat Diskon</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <i class="fa-solid fa-gift fa-2x text-warning mb-3"></i>
                            <h5>Promo Eksklusif</h5>
                            <p class="text-secondary small">Akses promo khusus untuk mitra terdaftar</p>
                            <a href="#" class="btn btn-dark btn-sm">Lihat Promo</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <i class="fa-solid fa-warehouse fa-2x text-primary mb-3"></i>
                            <h5>Cuci Gudang</h5>
                            <p class="text-secondary small">Akses penuh ke produk cuci gudang</p>
                            <a href="#" class="btn btn-dark btn-sm">Lihat Produk</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
