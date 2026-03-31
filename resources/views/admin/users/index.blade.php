@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-primary);">Kelola User</h2>
            <p class="mb-0" style="color: var(--text-secondary);">Manajemen data pengguna sistem</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Daftar User</h5>
        </div>
        <div class="card-body">
            @if($users->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th style="width: 15%;">Role</th>
                                <th style="width: 15%;">Terdaftar</th>
                                <th style="width: 10%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $index => $user)
                                <tr>
                                    <td>{{ $users->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                 style="width:32px;height:32px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;font-size:0.875rem;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <span class="fw-semibold">{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @else
                                            <span class="badge bg-primary">User</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <button class="btn btn-outline-primary" 
                                                    title="Detail"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#userModal{{ $user->id }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Detail User -->
                                <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="text-muted small">Nama Lengkap</label>
                                                    <p class="fw-semibold mb-0">{{ $user->name }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="text-muted small">Email</label>
                                                    <p class="fw-semibold mb-0">{{ $user->email }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="text-muted small">Role</label>
                                                    <p class="fw-semibold mb-0">
                                                        @if($user->role === 'admin')
                                                            <span class="badge bg-danger">Admin</span>
                                                        @else
                                                            <span class="badge bg-primary">User</span>
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="text-muted small">Terdaftar Sejak</label>
                                                    <p class="fw-semibold mb-0">{{ $user->created_at->format('d F Y, H:i') }}</p>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
                    </div>
                    <div>
                        {{ $users->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-people" style="font-size: 4rem; color: #D1D5DB;"></i>
                    <h5 class="mt-3 mb-2">Belum Ada User</h5>
                    <p class="text-muted">Tidak ada data user yang tersedia</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
