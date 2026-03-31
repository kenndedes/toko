@extends('layouts.user')

@section('title', 'Katalog Buku')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="fw-bold mb-2" style="color: #111827;">Katalog Buku</h1>
        <p class="text-muted mb-0">Temukan buku favorit Anda dari koleksi kami</p>
    </div>

    <!-- Search & Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('user.catalog') }}">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-5">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Cari judul, penulis, atau penerbit..."
                               class="form-control">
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
        <div class="row g-4 mb-4">
            @foreach($books as $book)
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <div class="card book-card h-100 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden; transition: all 0.3s ease;">
                        <!-- Clickable Image Area -->
                        <a href="{{ route('user.catalog.show', $book->id) }}" class="text-decoration-none position-relative" style="display: block;">
                            <div class="book-image-wrapper" style="height: 280px; overflow: hidden; position: relative;">
                                @if($book->gambar)
                                    <img src="{{ asset('storage/' . $book->gambar) }}" 
                                         alt="{{ $book->judul }}"
                                         class="w-100 h-100 book-image" 
                                         style="object-fit: cover; transition: transform 0.4s ease;">
                                @else
                                    <div class="d-flex align-items-center justify-content-center h-100" style="background: linear-gradient(135deg, #F3E8FF 0%, #E9D5FF 100%);">
                                        <i class="bi bi-book text-secondary" style="font-size: 4.5rem; opacity: 0.4;"></i>
                                    </div>
                                @endif
                                
                                <!-- Category Badge Overlay -->
                                <div class="position-absolute top-0 start-0 m-3">
                                    <span class="badge text-white px-3 py-2 shadow-sm" style="background-color: #7B3AED; font-size: 0.7rem; border-radius: 20px; font-weight: 600; letter-spacing: 0.3px;">
                                        {{ $book->kategori->nama ?? 'Umum' }}
                                    </span>
                                </div>
                                
                                <!-- Stock Badge (if low stock) -->
                                @if($book->stok > 0 && $book->stok <= 5)
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-warning text-dark px-2 py-1 shadow-sm" style="font-size: 0.65rem; border-radius: 12px; font-weight: 600;">
                                            Stok Terbatas
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </a>
                        
                        <div class="card-body d-flex flex-column p-3 bg-white" style="flex: 1;">
                            <!-- Title (Clickable) -->
                            <a href="{{ route('user.catalog.show', $book->id) }}" class="text-decoration-none">
                                <h5 class="card-title fw-bold mb-2 text-dark" style="font-size: 0.95rem; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; transition: color 0.2s;">
                                    {{ $book->judul }}
                                </h5>
                            </a>
                            
                            <!-- Author & Publisher -->
                            <p class="text-muted mb-1" style="font-size: 0.8rem; font-weight: 500;">{{ $book->penulis }}</p>
                            <p class="text-muted mb-3" style="font-size: 0.7rem; opacity: 0.7;">{{ $book->penerbit }} • {{ $book->tahun }}</p>
                            
                            <!-- Price & Stock -->
                            <div class="d-flex justify-content-between align-items-center mb-3 mt-auto pt-2 border-top">
                                <div>
                                    <span class="h5 fw-bold mb-0 d-block" style="color: #7B3AED; font-size: 1.15rem;">
                                        Rp {{ number_format($book->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                                @if($book->stok > 0)
                                    <span class="badge bg-success-subtle text-success" style="font-size: 0.7rem; padding: 0.35rem 0.6rem; border-radius: 8px; font-weight: 600;">
                                        <i class="bi bi-check-circle-fill me-1" style="font-size: 0.65rem;"></i>Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger" style="font-size: 0.7rem; padding: 0.35rem 0.6rem; border-radius: 8px; font-weight: 600;">
                                        <i class="bi bi-x-circle-fill me-1" style="font-size: 0.65rem;"></i>Habis
                                    </span>
                                @endif
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <a href="{{ route('user.catalog.show', $book->id) }}" 
                                   class="btn btn-detail flex-grow-1 shadow-sm" 
                                   style="background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white; border: none; border-radius: 10px; padding: 0.6rem 1rem; font-weight: 600; font-size: 0.85rem; transition: all 0.3s ease;">
                                    <i class="bi bi-eye me-1"></i>Lihat Detail
                                </a>
                                
                                @if($book->stok > 0)
                                    <form action="{{ route('user.cart.add', $book->id) }}" method="POST" class="d-inline" onsubmit="return handleQuickAdd(event, '{{ $book->judul }}')">
                                        @csrf
                                        <input type="hidden" name="jumlah" value="1">
                                        <button type="submit" 
                                                class="btn btn-cart shadow-sm d-flex align-items-center justify-content-center" 
                                                style="background: linear-gradient(135deg, #3B82F6, #2563EB); color: white; border: none; width: 44px; height: 44px; border-radius: 10px; padding: 0; transition: all 0.3s ease;">
                                            <i class="bi bi-cart-plus" style="font-size: 1.1rem;"></i>
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary shadow-sm d-flex align-items-center justify-content-center" 
                                            style="width: 44px; height: 44px; border-radius: 10px; padding: 0; cursor: not-allowed;" 
                                            disabled>
                                        <i class="bi bi-cart-x" style="font-size: 1.1rem;"></i>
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

<style>
    /* Book Card Hover Effects */
    .book-card {
        position: relative;
        background: white;
    }
    
    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(124, 58, 237, 0.15) !important;
    }
    
    .book-card:hover .book-image {
        transform: scale(1.08);
    }
    
    .book-card a:hover .card-title {
        color: #7B3AED !important;
    }
    
    /* Button Hover Effects */
    .btn-detail:hover {
        background: linear-gradient(135deg, #6D28D9, #5B21B6) !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 58, 237, 0.3) !important;
    }
    
    .btn-cart:hover {
        background: linear-gradient(135deg, #2563EB, #1D4ED8) !important;
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4) !important;
    }
    
    /* Image Container */
    .book-image-wrapper {
        position: relative;
        background: #F9FAFB;
    }
    
    .book-image-wrapper::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: linear-gradient(to top, rgba(0,0,0,0.05), transparent);
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .book-card:hover .book-image-wrapper::after {
        opacity: 1;
    }
    
    /* Badge Animations */
    .badge {
        transition: transform 0.2s ease;
    }
    
    .book-card:hover .badge {
        transform: scale(1.05);
    }
    
    /* Smooth transitions for all interactive elements */
    .book-card * {
        transition: all 0.3s ease;
    }
    
    /* Price highlight on hover */
    .book-card:hover .h5.fw-bold {
        transform: scale(1.05);
    }
</style>

<script>
    function handleQuickAdd(event, bookTitle) {
        event.preventDefault();
        const form = event.target;
        const button = form.querySelector('button');
        const originalHTML = button.innerHTML;
        
        // Show loading state
        button.innerHTML = '<i class="bi bi-hourglass-split"></i>';
        button.disabled = true;
        
        // Submit form
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: new FormData(form)
        })
        .then(response => {
            if (response.ok) {
                // Show success
                button.innerHTML = '<i class="bi bi-check-lg"></i>';
                button.style.background = 'linear-gradient(135deg, #10B981, #059669)';
                
                // Show toast notification
                showToast(`"${bookTitle}" berhasil ditambahkan ke keranjang!`, 'success');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    button.innerHTML = originalHTML;
                    button.style.background = '';
                    button.disabled = false;
                }, 2000);
            } else {
                throw new Error('Failed to add to cart');
            }
        })
        .catch(error => {
            // Show error
            button.innerHTML = '<i class="bi bi-x-lg"></i>';
            button.style.background = 'linear-gradient(135deg, #EF4444, #DC2626)';
            
            showToast('Gagal menambahkan ke keranjang. Silakan coba lagi.', 'error');
            
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.style.background = '';
                button.disabled = false;
            }, 2000);
        });
        
        return false;
    }
    
    function showToast(message, type) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed bottom-0 end-0 m-4 shadow-lg`;
        toast.style.cssText = 'z-index: 9999; min-width: 300px; border-radius: 12px; animation: slideInUp 0.3s ease;';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2" style="font-size: 1.2rem;"></i>
                <div>${message}</div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Remove toast after 3 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOutDown 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Add CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutDown {
            from {
                transform: translateY(0);
                opacity: 1;
            }
            to {
                transform: translateY(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection
