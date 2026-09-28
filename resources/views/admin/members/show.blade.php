{{-- resources/views/admin/members/show.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Detail Pelanggan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-user me-2"></i>Detail Pelanggan</h4>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 32px;">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                    <p class="text-muted">{{ $user->phone ?? '-' }}</p>
                    <hr>
                    <p class="mb-1"><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                    <p class="mb-0"><strong>Status:</strong> 
                        <span class="badge bg-{{ $user->member->status ?? 'secondary' }}">
                            {{ strtoupper($user->member->status ?? 'N/A') }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Detail -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Lengkap</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <p><strong>Nama:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Telepon:</strong> {{ $user->phone ?? '-' }}</p>
                            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
                        </div>
                        <div class="col-sm-6">
                            <p><strong>Alamat:</strong> {{ $user->member->address ?? '-' }}</p>
                            <p><strong>Kota:</strong> {{ $user->member->city ?? '-' }}</p>
                            <p><strong>Provinsi:</strong> {{ $user->member->province ?? '-' }}</p>
                            <p><strong>Kode Pos:</strong> {{ $user->member->postal_code ?? '-' }}</p>
                        </div>
                    </div>
                    <hr>
                    <p><strong>Bergabung:</strong> {{ $user->member->joined_date ?? '-' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $user->member->status ?? 'secondary' }}">
                            {{ strtoupper($user->member->status ?? 'N/A') }}
                        </span>
                    </p>
                </div>
            </div>

            <!-- Order History -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Riwayat Pesanan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Pesanan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->orders ?? [] as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge bg-{{ ['pending' => 'warning', 'processing' => 'info', 'shipped' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'][$order->status] ?? 'secondary' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">
                                        <i class="fas fa-inbox me-2"></i> Belum ada pesanan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection