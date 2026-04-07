@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
<div class="container-fluid">
    <div class="row border-0 mb-4 g-3 p-4 align-items-center justify-content-between" style="border-radius: 22px; background: linear-gradient(135deg, rgba(248,245,255,0.95), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9) !important; box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
        <div class="col-12 col-md-auto">
            <h2 class="fw-bold mb-1" style="color: #111827; letter-spacing: -0.02em;">Kelola Pengguna</h2>
            <p class="mb-0" style="color: #6B7280;">Manajemen data pengguna sistem</p>
        </div>
        <div class="col-12 col-md-auto text-md-end">
            <span class="badge" style="background: linear-gradient(135deg, #E9D5FF, #F8F5FF); color: #7B3AED; font-size: 0.85rem; padding: 8px 16px;">
                <i class="bi bi-people-fill me-1"></i> {{ $users->total() }} Pengguna Terdaftar
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <h5 class="mb-0 text-dark fw-bold"><i class="bi bi-people me-2" style="color: #7B3AED;"></i>Daftar User</h5>
            <form action="{{ route('admin.users') }}" method="GET" class="d-flex w-100" style="max-width: 320px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #E9D5FF;"><i class="bi bi-search" style="color: #A78BFA;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari nama, email, hp..." value="{{ request('search') }}" style="border-radius: 0 12px 12px 0; border-color: #E9D5FF;">
                </div>
            </form>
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

<!-- Modals are placed outside the main container to prevent z-index/rendering issues -->
@foreach($users as $user)
    <!-- Modal Detail User -->
    <div class="modal fade" id="userModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
@endsection
