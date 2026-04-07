@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="container-fluid">
    <div class="row border-0 mb-4 g-3 p-4 align-items-center justify-content-between" style="border-radius: 22px; background: linear-gradient(135deg, rgba(248,245,255,0.95), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9) !important; box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
        <div class="col-12 col-md-auto">
            <h2 class="fw-bold mb-1" style="color: #111827; letter-spacing: -0.02em;">Kelola Kategori</h2>
            <p class="mb-0" style="color: #6B7280;">Manajemen data kategori buku</p>
        </div>
        <div class="col-12 col-md-auto text-md-end">
            <a href="{{ route('categories.create') }}" class="btn shadow-sm" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white; border: none; border-radius: 12px; padding: 10px 20px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </a>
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
            <h5 class="mb-0 text-dark fw-bold"><i class="bi bi-tags me-2" style="color: #7B3AED;"></i>Daftar Kategori</h5>
            <form action="{{ route('categories.index') }}" method="GET" class="d-flex w-100" style="max-width: 320px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #E9D5FF;"><i class="bi bi-search" style="color: #A78BFA;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari nama kategori..." value="{{ request('search') }}" style="border-radius: 0 12px 12px 0; border-color: #E9D5FF;">
                </div>
            </form>
        </div>
        <div class="card-body">
            @if($categories->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>Nama Kategori</th>
                                <th style="width: 15%;">Jumlah Buku</th>
                                <th style="width: 15%;">Tanggal Dibuat</th>
                                <th style="width: 15%;" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $index => $category)
                                <tr>
                                    <td>{{ $categories->firstItem() + $index }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $category->nama }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $category->buku_count }} Buku</span>
                                    </td>
                                    <td>{{ $category->created_at->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('categories.edit', $category->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-outline-danger" 
                                                        title="Hapus"
                                                        {{ $category->buku_count > 0 ? 'disabled' : '' }}>
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Menampilkan {{ $categories->firstItem() }} - {{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
                    </div>
                    <div>
                        {{ $categories->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 4rem; color: #D1D5DB;"></i>
                    <h5 class="mt-3 mb-2">Belum Ada Kategori</h5>
                    <p class="text-muted mb-4">Mulai dengan menambahkan kategori baru untuk buku Anda</p>
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kategori Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
