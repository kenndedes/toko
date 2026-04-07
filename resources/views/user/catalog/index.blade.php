@extends('layouts.user')

@section('title', 'Katalog Buku')

@push('styles')
<style>
    .catalog-book-card {
        background-color: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        height: 100%;
        overflow: hidden;
        border: 1px solid rgba(233,213,255,0.5);
        text-decoration: none;
    }
    .catalog-book-card:hover {
        transform: translateY(-0.5rem);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: rgba(147, 51, 234, 0.4);
    }
    .catalog-cover-wrap {
        position: relative;
        padding-top: 133.33%; /* 3:4 aspect ratio */
        background: linear-gradient(to bottom right, #f3e8ff, #e9d5ff);
        overflow: hidden;
        display: block;
    }
    .catalog-cover-wrap img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .catalog-book-card:hover .catalog-cover-wrap img {
        transform: scale(1.1);
    }
    .catalog-placeholder {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #d8b4fe;
        font-size: 3rem;
    }
    .catalog-badge-category {
        position: absolute;
        top: 0.75rem;
        right: 0.75rem;
        background-color: #9333ea;
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 10;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .catalog-card-body {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .catalog-title {
        font-weight: 600;
        color: #111827;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.25;
        min-height: 2.5rem;
        text-decoration: none;
    }
    .catalog-book-card:hover .catalog-title {
        color: #7e22ce;
    }
    .catalog-author {
        color: #6b7280;
        font-size: 0.75rem;
        margin-bottom: 0.75rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .catalog-footer {
        margin-top: auto;
        padding-top: 0.75rem;
        border-top: 1px solid #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .catalog-price {
        color: #9333ea;
        font-weight: 700;
        font-size: 0.875rem;
    }
    .catalog-stock-badge {
        font-size: 0.7rem;
        font-weight: 600;
        padding: 0.2rem 0.5rem;
        border-radius: 9999px;
    }
    .stock-available {
        background-color: #dcfce7;
        color: #15803d;
    }
    .stock-empty {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .pagination { display: flex; padding-left: 0; list-style: none; border-radius: 0.5rem; }
    .page-link { position: relative; display: block; color: #7e22ce; text-decoration: none; background-color: #fff; border: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out; }
    .page-link:hover { z-index: 2; color: #581c87; background-color: #f3f4f6; border-color: #e5e7eb; }
    .page-link:focus { z-index: 3; color: #581c87; background-color: #f3f4f6; outline: 0; box-shadow: 0 0 0 0.25rem rgba(147, 51, 234, 0.25); }
    .page-item:not(:first-child) .page-link { margin-left: -1px; }
    .page-item.active .page-link { z-index: 3; color: #fff; background-color: #9333ea; border-color: #9333ea; }
    .page-item.disabled .page-link { color: #9ca3af; pointer-events: none; background-color: #fff; border-color: #e5e7eb; }
    .page-item:first-child .page-link { border-top-left-radius: 0.5rem; border-bottom-left-radius: 0.5rem; }
    .page-item:last-child .page-link { border-top-right-radius: 0.5rem; border-bottom-right-radius: 0.5rem; }

    .catalog-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
    .catalog-btn { flex: 1; display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem; font-size: 0.875rem; font-weight: 600; border-radius: 0.5rem; transition: all 0.2s; border: none; cursor: pointer; text-decoration: none; }
    .catalog-btn-primary { background-color: #f3e8ff; color: #7e22ce; }
    .catalog-btn-primary:hover { background-color: #e9d5ff; color: #6b21a8; }
    .catalog-btn-cart { background-color: #9333ea; color: white; width: 2.5rem; flex: none; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.5rem; transition: all 0.2s; text-decoration: none; border: none; }
    .catalog-btn-cart:hover { background-color: #7e22ce; color: white; }
    .catalog-btn-disabled { background-color: #f3f4f6; color: #9ca3af; cursor: not-allowed; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="fw-bold mb-2" style="color: #111827;">Katalog Buku</h1>
        <p class="text-muted mb-0">Temukan buku favorit Anda dari koleksi kami</p>
    </div>

    <!-- Search & Filter -->
    <div class="card shadow-sm mb-4" style="border-radius: 20px; border: 1px solid #E9D5FF; overflow: hidden;">
        <div class="card-body" style="background: linear-gradient(180deg, #FBF8FF 0%, #FFFFFF 100%);">
            <form method="GET" action="{{ route('user.catalog') }}">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Cari judul, penulis, atau penerbit..."
                                   class="form-control">
                            @if(request('search'))
                                <a href="{{ route('user.catalog', ['kategori' => request('kategori')]) }}" class="btn btn-outline-secondary d-flex align-items-center" style="border-color: #dee2e6;">
                                    <i class="bi bi-x"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="col-md-4">
                        <select name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ request('kategori') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }} ({{ $category->buku_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-2"></i>Cari
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Books Grid -->
    @if($books->count() > 0)
        <div class="row g-4 mb-4 catalog-grid">
            @foreach($books as $book)
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="catalog-book-card">
                        <a href="{{ route('user.catalog.show', $book->id) }}" class="catalog-cover-wrap">
                            @if($book->gambar)
                                <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}" loading="lazy">
                            @else
                                <div class="catalog-placeholder">
                                    <i class="bi bi-book"></i>
                                </div>
                            @endif
                            <div class="catalog-badge-category">
                                {{ Str::limit($book->kategori->nama ?? 'Umum', 12) }}
                            </div>
                            @if($book->stok > 0 && $book->stok <= 5)
                                <div class="catalog-badge-category" style="top: 2.2rem; background-color: #ef4444;">
                                    Sisa {{ $book->stok }}
                                </div>
                            @endif
                        </a>
                        <div class="catalog-card-body">
                            <a href="{{ route('user.catalog.show', $book->id) }}" class="text-decoration-none">
                                <h3 class="catalog-title">{{ $book->judul }}</h3>
                            </a>
                            <p class="catalog-author">{{ $book->penulis }}</p>
                            
                            <div class="catalog-footer">
                                <span class="catalog-price">Rp {{ number_format($book->harga, 0, ',', '.') }}</span>
                                @if($book->stok > 0)
                                    <span class="catalog-stock-badge stock-available">Tersedia</span>
                                @else
                                    <span class="catalog-stock-badge stock-empty">Habis</span>
                                @endif
                            </div>

                            <div class="catalog-actions">
                                <a href="{{ route('user.catalog.show', $book->id) }}" class="catalog-btn catalog-btn-primary">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>

                                @if($book->stok > 0)
                                    @auth
                                        <form action="{{ route('user.cart.add', $book->id) }}" method="POST" onsubmit="return handleQuickAdd(event, '{{ $book->judul }}')" class="m-0">
                                            @csrf
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="catalog-btn-cart" aria-label="Tambah ke keranjang" title="Tambah ke keranjang">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="catalog-btn-cart" aria-label="Login untuk menambahkan ke keranjang" title="Login untuk menambahkan ke keranjang">
                                            <i class="bi bi-person-lock"></i>
                                        </a>
                                    @endauth
                                @else
                                    <button class="catalog-btn-cart catalog-btn-disabled" disabled aria-label="Stok habis">
                                        <i class="bi bi-cart-x"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $books->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-inbox text-secondary" style="font-size: 4rem;"></i>
            <h3 class="h5 fw-semibold mt-4 mb-2">Tidak ada buku ditemukan</h3>
            <p class="text-muted mb-4">Coba ubah kata kunci pencarian atau filter kategori</p>
            <a href="{{ route('user.catalog') }}" class="btn btn-primary">
                <i class="bi bi-arrow-clockwise me-2"></i>Reset Pencarian
            </a>
        </div>
    @endif
</div>
@endsection