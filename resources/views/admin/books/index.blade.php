@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('content')
<div class="container-fluid">
    <div class="row border-0 mb-4 g-3 p-4 align-items-center justify-content-between" style="border-radius: 22px; background: linear-gradient(135deg, rgba(248,245,255,0.95), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9) !important; box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
        <div class="col-12 col-md-auto">
            <h2 class="fw-bold mb-1" style="color: #111827; letter-spacing: -0.02em;">Kelola Buku</h2>
            <p class="mb-0" style="color: #6B7280;">Manajemen data katalog buku</p>
        </div>
        <div class="col-12 col-md-auto text-md-end">
            <a href="{{ route('books.create') }}" class="btn shadow-sm fw-semibold" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white; border: none; border-radius: 12px; padding: 10px 20px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border-left: 4px solid #10B981;">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Search & Filter Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <h5 class="mb-0 text-dark fw-bold" style="white-space: nowrap;"><i class="bi bi-book me-2" style="color: #7B3AED;"></i>Daftar Katalog Buku</h5>
            
            <form action="{{ route('books.index') }}" method="GET" class="d-flex flex-column flex-md-row gap-2 w-100 justify-content-md-end">
                <select name="kategori_id" class="form-select shadow-none" style="max-width: 220px; border-radius: 12px; border-color: #E9D5FF;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ optional($category)->id }}" {{ request('kategori_id') == optional($category)->id ? 'selected' : '' }}>{{ optional($category)->nama }}</option>
                    @endforeach
                </select>
                
                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px; border-color: #E9D5FF;"><i class="bi bi-search" style="color: #A78BFA;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0 shadow-none" placeholder="Cari judul, penulis, ISBN..." value="{{ request('search') }}" style="border-radius: 0 12px 12px 0; border-color: #E9D5FF;">
                </div>
                
                @if(request('search') || request('kategori_id'))
                    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary" style="border-radius: 12px; white-space: nowrap;">Reset</a>
                @endif
                <button type="submit" class="btn fw-semibold shadow-sm d-none d-md-block" style="background: #F3E8FF; color: #7B3AED; border-radius: 12px; border: 1px solid #E9D5FF;">Cari</button>
            </form>
        </div>
    </div>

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
                                <i class="bi bi-journal-x fs-1" style="color: #E9D5FF;"></i>
                                <p class="mt-3 mb-0 fw-semibold" style="color: #6B7280;">Tidak ada buku ditemukan</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($books->hasPages())
    <div class="card-footer bg-white border-top border-light py-3 px-4" style="border-radius: 0 0 12px 12px;">
        {{ $books->links('pagination::bootstrap-5') }}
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
