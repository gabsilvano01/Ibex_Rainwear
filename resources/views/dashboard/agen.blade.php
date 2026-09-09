@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h4>🌟 Dashboard Agen</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <h5>Selamat datang, {{ auth()->user()->first_name }}!</h5>
                        <p>Anda login sebagai <strong>Agen</strong> dengan akses khusus</p>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3>📈</h3>
                                    <h5>Total Penjualan</h5>
                                    <p class="display-6">Rp 0</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3>👥</h3>
                                    <h5>Total Member</h5>
                                    <p class="display-6">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h3>🏆</h3>
                                    <h5>Komisi</h5>
                                    <p class="display-6">Rp 0</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5>🔧 Menu Agen</h5>
                                    <hr>
                                    <ul class="list-unstyled">
                                        <li><a href="#" class="btn btn-outline-warning w-100 mb-2">📦 Kelola Produk</a></li>
                                        <li><a href="#" class="btn btn-outline-success w-100 mb-2">👥 Kelola Member</a></li>
                                        <li><a href="#" class="btn btn-outline-primary w-100 mb-2">📊 Laporan Penjualan</a></li>
                                        <li><a href="#" class="btn btn-outline-info w-100">💰 Komisi Saya</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <h5>📋 Statistik Agen</h5>
                                    <hr>
                                    <div class="progress mb-3">
                                        <div class="progress-bar bg-success" style="width: 75%">Target Penjualan 75%</div>
                                    </div>
                                    <div class="progress mb-3">
                                        <div class="progress-bar bg-info" style="width: 60%">Komisi Bulanan 60%</div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" style="width: 40%">Member Baru 40%</div>
                                    </div>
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