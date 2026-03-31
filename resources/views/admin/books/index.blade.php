@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">Kelola Buku</h2>
                <p class="mb-0" style="color: #6B7280;">Daftar semua buku dalam sistem</p>
            </div>
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Tambah Buku
            </a>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Books Table -->
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead style="background-color: #F8F5FF;">
                    <tr>
                        <th class="px-4 py-3" style="color: #111827;">Cover</th>
                        <th class="px-4 py-3" style="color: #111827;">Judul</th>
                        <th class="px-4 py-3" style="color: #111827;">Penulis</th>
                        <th class="px-4 py-3" style="color: #111827;">Kategori</th>
                        <th class="px-4 py-3" style="color: #111827;">Harga</th>
                        <th class="px-4 py-3" style="color: #111827;">Stok</th>
                        <th class="px-4 py-3 text-center" style="color: #111827;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td class="px-4 py-3">
                            @if($book->gambar)
                                <img src="{{ asset('storage/' . $book->gambar) }}" 
                                     alt="{{ $book->judul }}" 
                                     class="rounded"
                                     style="width: 50px; height: 70px; object-fit: cover;">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 70px; background-color: #E9D5FF;">
                                    <i class="bi bi-book" style="color: #7B3AED;"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-semibold" style="color: #111827;">{{ $book->judul }}</div>
                            <small style="color: #6B7280;">{{ $book->penerbit }} ({{ $book->tahun }})</small>
                        </td>
                        <td class="px-4 py-3" style="color: #6B7280;">{{ $book->penulis }}</td>
                        <td class="px-4 py-3">
                            <span class="badge" style="background-color: #E9D5FF; color: #7B3AED;">
                                {{ $book->kategori->nama ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 fw-semibold" style="color: #111827;">
                            Rp {{ number_format($book->harga, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3">
                            @if($book->stok > 10)
                                <span class="badge bg-success">{{ $book->stok }}</span>
                            @elseif($book->stok > 0)
                                <span class="badge bg-warning">{{ $book->stok }}</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('books.show', $book->id) }}" 
                                   class="btn btn-outline-secondary" 
                                   title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('books.edit', $book->id) }}" 
                                   class="btn btn-outline-primary" 
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-outline-danger" 
                                        onclick="confirmDelete({{ $book->id }})"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            
                            <form id="delete-form-{{ $book->id }}" 
                                  action="{{ route('books.destroy', $book->id) }}" 
                                  method="POST" 
                                  class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="text-center">
                                <i class="bi bi-inbox fs-1" style="color: #E9D5FF;"></i>
                                <p class="mt-3 mb-0" style="color: #6B7280;">Belum ada buku</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($books->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        <div class="d-flex justify-content-between align-items-center">
            <small style="color: #6B7280;">
                Menampilkan {{ $books->firstItem() }} - {{ $books->lastItem() }} dari {{ $books->total() }} buku
            </small>
            {{ $books->links() }}
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus buku ini?')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endpush
@endsection
