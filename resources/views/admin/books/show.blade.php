@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="mb-1 fw-bold" style="color: #111827;">Detail Buku</h2>
                    <p class="mb-0" style="color: #6B7280;">Informasi lengkap buku</p>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil me-2"></i>Edit
                </a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                        <i class="bi bi-trash me-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4 text-center">
                @if($book->gambar)
                    <img src="{{ asset('storage/' . $book->gambar) }}" 
                         alt="{{ $book->judul }}"
                         class="rounded mb-3"
                         style="width: 100%; max-width: 250px; height: auto;">
                @else
                    <div class="rounded d-flex align-items-center justify-center mx-auto mb-3" 
                         style="width: 250px; height: 350px; background-color: #E9D5FF;">
                        <i class="bi bi-book" style="font-size: 4rem; color: #7B3AED;"></i>
                    </div>
                @endif
                
                <div class="mb-2">
                    @if($book->stok > 10)
                        <span class="badge bg-success">Stok: {{ $book->stok }}</span>
                    @elseif($book->stok > 0)
                        <span class="badge bg-warning">Stok: {{ $book->stok }}</span>
                    @else
                        <span class="badge bg-danger">Stok Habis</span>
                    @endif
                </div>
                
                <h3 class="fw-bold mb-1" style="color: #7B3AED;">
                    Rp {{ number_format($book->harga, 0, ',', '.') }}
                </h3>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-3" style="color: #111827;">{{ $book->judul }}</h3>
                
                <div class="row g-3 mb-4">
                    @if($book->isbn)
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">ISBN</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->isbn }}</p>
                    </div>
                    @endif
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Penulis</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->penulis }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Penerbit</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->penerbit }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Tahun Terbit</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->tahun }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Kategori</label>
                        <p class="mb-0">
                            <span class="badge" style="background-color: #E9D5FF; color: #7B3AED;">
                                {{ $book->kategori->nama ?? 'N/A' }}
                            </span>
                        </p>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold small" style="color: #6B7280;">Deskripsi</label>
                    <p style="color: #111827;">
                        {{ $book->deskripsi ?? 'Tidak ada deskripsi' }}
                    </p>
                </div>
                
                <hr>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Ditambahkan</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->created_at->format('d M Y H:i') }}</p>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small" style="color: #6B7280;">Terakhir Diupdate</label>
                        <p class="mb-0" style="color: #111827;">{{ $book->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
