@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>👤 Dashboard Member</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <h5>Selamat datang, {{ auth()->user()->first_name }}!</h5>
                        <p>Anda login sebagai <strong>Member</strong></p>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5>📊 Informasi Akun</h5>
                                    <hr>
                                    <p><strong>Nama:</strong> {{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</p>
                                    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                                    <p><strong>Total Belanja:</strong> Rp {{ number_format(auth()->user()->total_spent, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5>🛍️ Menu Member</h5>
                                    <hr>
                                    <ul class="list-unstyled">
                                        <li><a href="#" class="btn btn-outline-primary w-100 mb-2">Lihat Produk</a></li>
                                        <li><a href="#" class="btn btn-outline-success w-100 mb-2">Keranjang Belanja</a></li>
                                        <li><a href="#" class="btn btn-outline-info w-100">Riwayat Transaksi</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection