{{-- resources/views/admin/members/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'Manajemen Pelanggan')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0"><i class="fas fa-users me-2"></i>Manajemen Pelanggan</h4>
            <small class="text-muted">Kelola data pelanggan IBEX Rainwear</small>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>PELANGGAN</th>
                            <th>E-MAIL</th>
                            <th>TELEPON</th>
                            <th>ROLE</th>
                            <th>STATUS</th>
                            <th>BERGABUNG</th>
                            <th>TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $key => $user)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    {{ $user->name }}
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>
                                @if($user->role === 'agent')
                                    <span class="badge bg-warning">AGENT</span>
                                @else
                                    <span class="badge bg-info">MEMBER</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $user->member->status ?? 'secondary' }}">
                                    {{ strtoupper($user->member->status ?? 'N/A') }}
                                </span>
                            </td>
                            <td>{{ $user->member->joined_date ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.members.show', $user) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                <i class="fas fa-inbox me-2"></i> Belum ada pelanggan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection