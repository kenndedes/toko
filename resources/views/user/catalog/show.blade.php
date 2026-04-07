@extends('layouts.user')

@section('title', $book->judul)

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('user.catalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($book->judul, 30) }}</li>
        </ol>
    </nav>

    <!-- Book Detail -->
    <div class="row g-4 align-items-start">
        <!-- Book Cover -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm detail-cover-card" style="border-radius: 12px;">
                <div class="card-body p-4 text-center">
                    @if($book->gambar)
                        <div class="detail-cover-frame mb-3 mx-auto">
                            <img src="{{ asset('storage/' . $book->gambar) }}" 
                                 alt="{{ $book->judul }}"
                                 class="detail-cover-image rounded">
                        </div>
                    @else
                        <div class="detail-cover-frame rounded d-flex align-items-center justify-content-center mx-auto mb-3 detail-cover-placeholder">
                            <i class="bi bi-book" style="font-size: 5rem; color: #7B3AED;"></i>
                        </div>
                    @endif
                    
                    <div class="mb-3">
                        @if($book->stok > 10)
                            <span class="badge bg-success">Stok: {{ $book->stok }}</span>
                        @elseif($book->stok > 0)
                            <span class="badge bg-warning text-dark">Stok: {{ $book->stok }}</span>
                        @else
                            <span class="badge bg-danger">Stok Habis</span>
                        @endif
                    </div>
                    
                    <h3 class="fw-bold mb-0" style="color: #7B3AED; font-size: 1.75rem;">
                        Rp {{ number_format($book->harga, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>
        
        <!-- Book Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <!-- Title & Category -->
                    <div class="space-y-2 mb-4">
                        <h1 class="fw-bold mb-2 leading-snug" style="color: #111827; font-size: 1.875rem; line-height: 1.2;">
                            {{ $book->judul }}
                        </h1>
                        <span class="badge mb-2" style="background-color: #E9D5FF; color: #7B3AED; font-size: 0.75rem; padding: 0.4rem 0.75rem; border-radius: 8px;">
                            {{ $book->kategori->nama ?? 'Umum' }}
                        </span>
                    </div>
                    
                    <!-- Book Details Grid -->
                    <div class="row g-3 mb-4">
                        @if($book->isbn)
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #6B7280; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.025em;">ISBN</label>
                            <p class="mb-0" style="color: #111827; font-size: 0.9375rem;">{{ $book->isbn }}</p>
                        </div>
                        @endif
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #6B7280; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.025em;">Penulis</label>
                            <p class="mb-0" style="color: #111827; font-size: 0.9375rem;">{{ $book->penulis }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #6B7280; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.025em;">Penerbit</label>
                            <p class="mb-0" style="color: #111827; font-size: 0.9375rem;">{{ $book->penerbit }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #6B7280; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.025em;">Tahun Terbit</label>
                            <p class="mb-0" style="color: #111827; font-size: 0.9375rem;">{{ $book->tahun }}</p>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    @if($book->deskripsi)
                    <hr class="my-4">
                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-2" style="color: #6B7280; font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.025em;">Deskripsi</label>
                        <p class="leading-relaxed" style="color: #111827; font-size: 0.9375rem; line-height: 1.625;">
                            {{ $book->deskripsi }}
                        </p>
                    </div>
                    @endif
                    
                    <!-- Purchase Section -->
                    <hr class="my-4">
                    
                    @if($book->stok > 0)
                        <form action="{{ route('user.cart.add', $book->id) }}" method="POST" id="addToCartForm">
                            @csrf
                            <div class="row g-3 align-items-end">
                                <div class="col-auto">
                                    <label class="form-label fw-semibold mb-2" style="color: #111827; font-size: 0.9375rem;">Jumlah</label>
                                    <div class="d-flex align-items-center gap-2">
                                        <button type="button" 
                                                class="btn btn-outline-secondary d-flex align-items-center justify-content-center"
                                                onclick="decrementQuantity()"
                                                style="width: 40px; height: 40px; border-radius: 8px; border-width: 1.5px;">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>
                                        <input type="number" 
                                               id="quantityInput"
                                               name="jumlah" 
                                               value="1" 
                                               min="1" 
                                               max="{{ $book->stok }}"
                                               class="form-control text-center fw-semibold"
                                               style="width: 70px; height: 40px; border-radius: 8px; font-size: 1rem; border-width: 1.5px; color: #111827;"
                                               onchange="validateQuantity()"
                                               readonly>
                                        <button type="button" 
                                                class="btn btn-outline-secondary d-flex align-items-center justify-content-center"
                                                onclick="incrementQuantity()"
                                                style="width: 40px; height: 40px; border-radius: 8px; border-width: 1.5px;">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Max: {{ $book->stok }} tersedia</small>
                                </div>
                                
                                <div class="col">
                                    <button type="submit" class="btn btn-primary w-100 shadow-sm" 
                                            style="height: 40px; border-radius: 8px; font-weight: 600; background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%); border: none;">
                                        <i class="bi bi-cart-plus me-2"></i>
                                        Tambah ke Keranjang
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <button class="btn btn-secondary w-100" disabled style="height: 40px; border-radius: 8px; font-weight: 600;">
                            <i class="bi bi-x-circle me-2"></i>
                            Stok Tidak Tersedia
                        </button>
                    @endif

                    <div class="row g-2 mt-3">
                        <div class="col-12">
                            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary w-100" 
                               style="height: 40px; border-radius: 8px; border-width: 1.5px; font-weight: 600;">
                                <i class="bi bi-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Books -->
    @if($relatedBooks->count() > 0)
        <div class="mb-4 mt-2">
            <h2 class="h4 fw-bold mb-3">Buku Terkait</h2>
            <p class="text-muted mb-3" style="font-size: 0.875rem;">Buku lain yang mungkin Anda suka</p>
            <div class="row g-3">
                @foreach($relatedBooks as $related)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm related-book-card">
                            <div class="related-cover-wrap">
                                @if($related->gambar)
                                    <img src="{{ asset('storage/' . $related->gambar) }}" 
                                         alt="{{ $related->judul }}"
                                         class="card-img-top h-100 w-100 related-cover-image" 
                                         style="object-fit: cover;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100 related-cover-placeholder">
                                        <i class="bi bi-book text-secondary" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-2 related-book-title" style="font-size: 0.875rem; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                    {{ $related->judul }}
                                </h6>
                                <p class="text-muted mb-2 related-book-author" style="font-size: 0.75rem;">{{ $related->penulis }}</p>
                                <p class="h6 fw-bold mb-3" style="color: #7B3AED;">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                                <a href="{{ route('user.catalog.show', $related->id) }}" 
                                   class="btn btn-primary btn-sm w-100 related-book-btn">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
    const maxStock = {{ $book->stok }};
    
    function incrementQuantity() {
        const input = document.getElementById('quantityInput');
        const currentValue = parseInt(input.value);
        if (currentValue < maxStock) {
            input.value = currentValue + 1;
            // Add visual feedback
            input.style.transform = 'scale(1.1)';
            setTimeout(() => { input.style.transform = 'scale(1)'; }, 150);
        } else {
            // Show feedback when at max
            input.style.borderColor = '#EF4444';
            setTimeout(() => { input.style.borderColor = ''; }, 500);
        }
    }
    
    function decrementQuantity() {
        const input = document.getElementById('quantityInput');
        const currentValue = parseInt(input.value);
        if (currentValue > 1) {
            input.value = currentValue - 1;
            // Add visual feedback
            input.style.transform = 'scale(1.1)';
            setTimeout(() => { input.style.transform = 'scale(1)'; }, 150);
        } else {
            // Show feedback when at min
            input.style.borderColor = '#EF4444';
            setTimeout(() => { input.style.borderColor = ''; }, 500);
        }
    }
    
    function validateQuantity() {
        const input = document.getElementById('quantityInput');
        let value = parseInt(input.value);
        
        if (isNaN(value) || value < 1) {
            input.value = 1;
        } else if (value > maxStock) {
            input.value = maxStock;
            alert(`Jumlah maksimal adalah ${maxStock} (sesuai stok tersedia)`);
        }
    }
    
    // Add smooth transition
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('quantityInput');
        if (input) {
            input.style.transition = 'all 0.15s ease';
        }
    });
</script>

<style>
    /* Disable spinner in number input */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
    }

    .detail-cover-card {
        position: sticky;
        top: 88px;
    }

    .detail-cover-frame {
        width: 100%;
        max-width: 280px;
        aspect-ratio: 3 / 4;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }

    .detail-cover-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .detail-cover-card:hover .detail-cover-image {
        transform: scale(1.03);
    }

    .detail-cover-placeholder {
        background: linear-gradient(135deg, #E9D5FF 0%, #DDD6FE 100%);
    }
    
    /* Utility classes */
    .space-y-2 > * + * {
        margin-top: 0.5rem;
    }
    
    .leading-snug {
        line-height: 1.375;
    }
    
    .leading-relaxed {
        line-height: 1.625;
    }
    
    /* Button hover effects */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }
    
    .btn:active {
        transform: translateY(0);
    }
    
    /* Card hover effect */
    .card {
        transition: box-shadow 0.2s ease;
    }
    
    .card:hover {
        box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
    
    /* Image hover effect */
    .card-body img {
        transition: transform 0.3s ease;
    }
    
    .card-body:hover img {
        transform: scale(1.02);
    }

    .related-book-card {
        border: 1px solid rgba(233,213,255,0.8);
        border-radius: 12px;
        overflow: hidden;
    }

    .related-cover-wrap {
        aspect-ratio: 3 / 4;
        overflow: hidden;
        background: linear-gradient(135deg, #f3e8ff 0%, #ede9fe 100%);
    }

    .related-cover-image {
        transition: transform 0.35s ease;
    }

    .related-book-card:hover .related-cover-image {
        transform: scale(1.06);
    }

    .related-cover-placeholder {
        background: linear-gradient(135deg, #f3e8ff 0%, #ede9fe 100%);
    }

    .related-book-title {
        min-height: 2.5rem;
    }

    .related-book-author {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .related-book-btn {
        background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%);
        border: none;
        font-weight: 600;
    }

    .related-book-btn:hover {
        background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%);
    }

    @media (max-width: 991.98px) {
        .detail-cover-card {
            position: static;
        }
    }
</style>
@endsection
