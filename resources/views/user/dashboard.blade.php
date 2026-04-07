@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Section -->
<div class="mb-4 p-4 p-md-5" style="border-radius: 24px; background: linear-gradient(135deg, rgba(248,245,255,0.98), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9); box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
    <h1 class="fw-bold mb-2" style="color: #111827; font-size: 2rem; letter-spacing: -0.02em;">
        Selamat Datang, {{ auth()->user()->name }}!
    </h1>
    <p class="mb-0" style="color: #6B7280;">Jelajahi koleksi buku terbaik dan kelola pesanan Anda</p>
</div>

<!-- Promo Banner Slider -->
<div class="mb-4">
    <div id="promoBannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="promo-banner position-relative overflow-hidden">
                    <div class="row align-items-center h-100 g-0">
                        <div class="col-lg-6 col-md-7">
                            <div class="p-4 p-md-5">
                                <span class="badge mb-3" style="background: rgba(255,255,255,0.2); color: white; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 600; border-radius: 20px;">
                                    <i class="bi bi-percent me-1"></i> Special Offer
                                </span>
                                <h2 class="fw-bold text-white mb-3" style="font-size: 2.5rem; line-height: 1.2;">
                                    Diskon hingga<br>
                                    <span style="font-size: 2.5rem; background: linear-gradient(135deg, #FDE68A, #FFF); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">70%</span>
                                </h2>
                                <p class="text-white mb-4 opacity-90" style="font-size: 1.1rem;">
                                    untuk Buku dan Brand Pilihan
                                </p>
                                <a href="{{ route('user.catalog') }}" class="btn btn-light btn-lg px-4 py-2 fw-semibold" style="border-radius: 12px;">
                                    Lihat Semua Promo
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-5 d-none d-md-block">
                            <div class="promo-decoration">
                                <i class="bi bi-percent decoration-icon" style="position: absolute; top: 20%; right: 15%; font-size: 2.5rem; color: rgba(255,255,255,0.15); transform: rotate(-15deg);"></i>
                                <i class="bi bi-star-fill decoration-icon" style="position: absolute; top: 35%; right: 25%; font-size: 1.8rem; color: rgba(253,230,138,0.4);"></i>
                                <i class="bi bi-stars decoration-icon" style="position: absolute; bottom: 25%; right: 20%; font-size: 2rem; color: rgba(255,255,255,0.2);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="promo-banner position-relative overflow-hidden" style="background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 50%, #A855F7 100%);">
                    <div class="row align-items-center h-100 g-0">
                        <div class="col-lg-6 col-md-7">
                            <div class="p-4 p-md-5">
                                <span class="badge mb-3" style="background: rgba(255,255,255,0.2); color: white; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 600; border-radius: 20px;">
                                    <i class="bi bi-lightning-charge-fill me-1"></i> Flash Sale
                                </span>
                                <h2 class="fw-bold text-white mb-3" style="font-size: 2.5rem; line-height: 1.2;">
                                    Buku Terbaru<br>
                                    <span style="font-size: 2.5rem; background: linear-gradient(135deg, #FDE68A, #FFF); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Harga Spesial</span>
                                </h2>
                                <p class="text-white mb-4 opacity-90" style="font-size: 1.1rem;">
                                    Koleksi terbaru dengan diskon menarik
                                </p>
                                <a href="{{ route('user.catalog') }}" class="btn btn-light btn-lg px-4 py-2 fw-semibold" style="border-radius: 12px;">
                                    Belanja Sekarang
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-5 d-none d-md-block">
                            <div class="promo-decoration">
                                <i class="bi bi-percent decoration-icon" style="position: absolute; top: 20%; right: 15%; font-size: 2.5rem; color: rgba(255,255,255,0.15); transform: rotate(15deg);"></i>
                                <i class="bi bi-star-fill decoration-icon" style="position: absolute; top: 35%; right: 25%; font-size: 1.8rem; color: rgba(253,230,138,0.4);"></i>
                                <i class="bi bi-stars decoration-icon" style="position: absolute; bottom: 25%; right: 20%; font-size: 2rem; color: rgba(255,255,255,0.2);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="promo-banner position-relative overflow-hidden" style="background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #D946EF 100%);">
                    <div class="row align-items-center h-100 g-0">
                        <div class="col-lg-6 col-md-7">
                            <div class="p-4 p-md-5">
                                <span class="badge mb-3" style="background: rgba(255,255,255,0.2); color: white; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 600; border-radius: 20px;">
                                    <i class="bi bi-gift-fill me-1"></i> Year End Sale
                                </span>
                                <h2 class="fw-bold text-white mb-3" style="font-size: 2.5rem; line-height: 1.2;">
                                    Akhiri Tahun<br>
                                    <span style="font-size: 2.5rem; background: linear-gradient(135deg, #FFF, #FDE68A); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">dengan Cerita!</span>
                                </h2>
                                <p class="text-white mb-4 opacity-90" style="font-size: 1.1rem;">
                                    Mulai tahun baru dengan rencana baru
                                </p>
                                <a href="{{ route('user.catalog') }}" class="btn btn-light btn-lg px-4 py-2 fw-semibold" style="border-radius: 12px;">
                                    Jelajahi Katalog
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-5 d-none d-md-block">
                            <div class="promo-decoration">
                                <i class="bi bi-star-fill decoration-icon" style="position: absolute; top: 20%; right: 15%; font-size: 2.5rem; color: rgba(253,230,138,0.5);"></i>
                                <i class="bi bi-gift-fill decoration-icon" style="position: absolute; top: 35%; right: 25%; font-size: 1.8rem; color: rgba(253,230,138,0.4);"></i>
                                <i class="bi bi-stars decoration-icon" style="position: absolute; bottom: 25%; right: 20%; font-size: 2rem; color: rgba(255,255,255,0.2);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Indicators -->
        <div class="carousel-indicators" style="bottom: 1rem;">
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#promoBannerCarousel" data-bs-slide-to="2"></button>
        </div>
    </div>
</div>

<style>
    .promo-banner {
        background: linear-gradient(135deg, #7C3AED 0%, #6D28D9 50%, #5B21B6 100%);
        border-radius: 24px;
        min-height: 320px;
        box-shadow: 0 20px 60px rgba(124, 58, 237, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .promo-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .promo-banner::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(168,85,247,0.4) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .promo-banner .row {
        position: relative;
        z-index: 1;
    }
    
    .decoration-icon {
        animation: float 3s ease-in-out infinite;
    }
    
    .decoration-icon:nth-child(2) {
        animation-delay: 0.5s;
    }
    
    .decoration-icon:nth-child(3) {
        animation-delay: 1s;
    }
    
    .decoration-icon:nth-child(4) {
        animation-delay: 1.5s;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0) rotate(0deg);
        }
        50% {
            transform: translateY(-20px) rotate(10deg);
        }
    }
    
    .carousel-indicators button {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 2px solid white;
        background-color: transparent;
        opacity: 0.5;
        transition: all 0.3s ease;
    }
    
    .carousel-indicators button.active {
        width: 30px;
        border-radius: 5px;
        background-color: white;
        opacity: 1;
    }
    
    @media (max-width: 768px) {
        .promo-banner {
            min-height: 280px;
            border-radius: 16px;
        }
        
        .promo-banner .p-md-5 {
            padding: 2rem !important;
        }
    }
</style>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Total Orders -->
    <div class="col-md-4">
        <div class="card border shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-color: #E9D5FF !important; border-radius: 20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #7B3AED;">
                        <i class="bi bi-bag-check text-white" style="font-size: 1.5rem;"></i>
                    </div>
                    <span class="badge bg-white" style="color: #7B3AED;">Total</span>
                </div>
                <h3 class="display-5 fw-bold mb-1" style="color: #111827;">{{ $totalOrders }}</h3>
                <p class="small mb-0" style="color: #6B7280;">Total Pesanan</p>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-md-4">
        <div class="card border shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-color: #E9D5FF !important; border-radius: 20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #F59E0B;">
                        <i class="bi bi-clock-history text-white" style="font-size: 1.5rem;"></i>
                    </div>
                    <span class="badge" style="background-color: #FEF3C7; color: #92400E;">Proses</span>
                </div>
                <h3 class="display-5 fw-bold mb-1" style="color: #111827;">{{ $pendingOrders }}</h3>
                <p class="small mb-0" style="color: #6B7280;">Menunggu Konfirmasi</p>
            </div>
        </div>
    </div>

    <!-- Completed Orders -->
    <div class="col-md-4">
        <div class="card border shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-color: #E9D5FF !important; border-radius: 20px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: #10B981;">
                        <i class="bi bi-check-circle text-white" style="font-size: 1.5rem;"></i>
                    </div>
                    <span class="badge" style="background-color: #D1FAE5; color: #065F46;">Selesai</span>
                </div>
                <h3 class="display-5 fw-bold mb-1" style="color: #111827;">{{ $completedOrders }}</h3>
                <p class="small mb-0" style="color: #6B7280;">Pesanan Selesai</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card border shadow-sm mb-4" style="border-color: #E9D5FF !important; border-radius: 12px;">
    <div class="card-body p-4">
        <h2 class="h4 fw-bold mb-4" style="color: #111827;">Aksi Cepat</h2>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="{{ route('user.catalog') }}" class="text-decoration-none">
                    <div class="text-center p-3 border rounded" style="border-color: #E9D5FF; transition: all 0.3s;" onmouseover="this.style.borderColor='#7B3AED'; this.style.backgroundColor='#F8F5FF'" onmouseout="this.style.borderColor='#E9D5FF'; this.style.backgroundColor='transparent'">
                        <div class="rounded d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: linear-gradient(135deg, #F8F5FF, #E9D5FF);">
                            <i class="bi bi-book" style="font-size: 1.75rem; color: #7B3AED;"></i>
                        </div>
                        <h6 class="fw-semibold mb-1" style="color: #111827; font-size: 0.875rem;">Katalog</h6>
                        <p class="small mb-0" style="color: #6B7280; font-size: 0.75rem;">Jelajahi buku</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('user.cart') }}" class="text-decoration-none">
                    <div class="text-center p-3 border rounded" style="border-color: #E9D5FF; transition: all 0.3s;" onmouseover="this.style.borderColor='#7B3AED'; this.style.backgroundColor='#F8F5FF'" onmouseout="this.style.borderColor='#E9D5FF'; this.style.backgroundColor='transparent'">
                        <div class="rounded d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: linear-gradient(135deg, #F8F5FF, #E9D5FF);">
                            <i class="bi bi-cart3" style="font-size: 1.75rem; color: #7B3AED;"></i>
                        </div>
                        <h6 class="fw-semibold mb-1" style="color: #111827; font-size: 0.875rem;">Keranjang</h6>
                        <p class="small mb-0" style="color: #6B7280; font-size: 0.75rem;">Belanjaan</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('user.orders') }}" class="text-decoration-none">
                    <div class="text-center p-3 border rounded" style="border-color: #E9D5FF; transition: all 0.3s;" onmouseover="this.style.borderColor='#7B3AED'; this.style.backgroundColor='#F8F5FF'" onmouseout="this.style.borderColor='#E9D5FF'; this.style.backgroundColor='transparent'">
                        <div class="rounded d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: linear-gradient(135deg, #F8F5FF, #E9D5FF);">
                            <i class="bi bi-receipt" style="font-size: 1.75rem; color: #7B3AED;"></i>
                        </div>
                        <h6 class="fw-semibold mb-1" style="color: #111827; font-size: 0.875rem;">Pesanan</h6>
                        <p class="small mb-0" style="color: #6B7280; font-size: 0.75rem;">Lacak status</p>
                    </div>
                </a>
            </div>

            <div class="col-6 col-md-3">
                <a href="{{ route('user.catalog') }}" class="text-decoration-none">
                    <div class="text-center p-3 border rounded" style="border-color: #E9D5FF; transition: all 0.3s;" onmouseover="this.style.borderColor='#7B3AED'; this.style.backgroundColor='#F8F5FF'" onmouseout="this.style.borderColor='#E9D5FF'; this.style.backgroundColor='transparent'">
                        <div class="rounded d-inline-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: linear-gradient(135deg, #F8F5FF, #E9D5FF);">
                            <i class="bi bi-search" style="font-size: 1.75rem; color: #7B3AED;"></i>
                        </div>
                        <h6 class="fw-semibold mb-1" style="color: #111827; font-size: 0.875rem;">Cari Buku</h6>
                        <p class="small mb-0" style="color: #6B7280; font-size: 0.75rem;">Temukan</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- New Arrivals Section -->
<div class="mb-4">
    <div class="card border shadow-sm" style="border-color: #E9D5FF !important; border-radius: 12px;">
        <div class="card-body p-4">
            <!-- Section Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="h4 fw-bold mb-1" style="color: #111827;">Buku Terbaru</h2>
                    <p class="text-muted mb-0" style="font-size: 0.95rem;">Temukan koleksi buku terbaru kami</p>
                </div>
                <a href="{{ route('user.catalog') }}" class="btn btn-link text-decoration-none fw-semibold d-flex align-items-center gap-2" style="color: #7B3AED;">
                    Lihat Semua
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <!-- Books Grid -->
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @forelse($newBooks as $book)
                    <div class="col">
                        <a href="{{ route('user.catalog.show', $book->id) }}" class="text-decoration-none d-block h-100">
                            <div class="card border-0 shadow-sm h-100 book-card-dashboard" style="border-radius: 16px; transition: all 0.3s ease;">
                                <!-- Book Cover -->
                                <div class="position-relative overflow-hidden" style="aspect-ratio: 3/4; background: linear-gradient(135deg, #F3E8FF 0%, #E9D5FF 100%); border-radius: 16px 16px 0 0;">
                                    @if($book->gambar)
                                        <img src="{{ asset('storage/' . $book->gambar) }}" 
                                             alt="{{ $book->judul }}" 
                                             class="w-100 h-100 object-fit-cover book-cover-img-dashboard"
                                             style="transition: transform 0.5s ease;">
                                    @else
                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                                            <i class="bi bi-book" style="font-size: 3rem; color: #C084FC;"></i>
                                        </div>
                                    @endif
                                    <!-- NEW Badge -->
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge text-white fw-bold px-2 py-1 shadow-sm" style="background-color: #7B3AED; border-radius: 20px; font-size: 0.7rem;">
                                            NEW
                                        </span>
                                    </div>
                                </div>

                                <!-- Book Info -->
                                <div class="card-body p-3 d-flex flex-column">
                                    <h6 class="fw-semibold mb-2" style="color: #111827; font-size: 0.9rem; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.6rem;">
                                        {{ $book->judul }}
                                    </h6>
                                    <p class="text-muted small mb-2 text-truncate" style="font-size: 0.8rem;">{{ $book->penulis }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top">
                                        <span class="fw-bold" style="color: #7B3AED; font-size: 0.95rem;">
                                            Rp {{ number_format($book->harga, 0, ',', '.') }}
                                        </span>
                                        @if($book->stok > 0)
                                            <span class="badge bg-success-subtle text-success" style="font-size: 0.7rem;">Tersedia</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger" style="font-size: 0.7rem;">Habis</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light mb-3" style="width: 64px; height: 64px;">
                                <i class="bi bi-book" style="font-size: 2rem; color: #9CA3AF;"></i>
                            </div>
                            <p class="text-muted fw-medium">Belum ada buku tersedia</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    /* Book Card Hover Effects for Dashboard */
    .book-card-dashboard {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .book-card-dashboard:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 30px rgba(124, 58, 237, 0.2) !important;
    }
    
    .book-card-dashboard:hover .book-cover-img-dashboard {
        transform: scale(1.1);
    }
</style>

<!-- CTA Banner -->
<div class="card border-0 overflow-hidden position-relative" style="background: linear-gradient(135deg, #7B3AED 0%, #6D28D9 100%); border-radius: 12px;">
    <div class="card-body p-4 p-md-5 position-relative" style="z-index: 10;">
        <span class="badge bg-white mb-3" style="color: #7B3AED;">
            📚 Koleksi Lengkap
        </span>
        <h2 class="h3 fw-bold text-white mb-3">
            Temukan Buku Favoritmu
        </h2>
        <p class="text-white mb-4" style="opacity: 0.9; max-width: 600px;">
            Ribuan judul buku menanti Anda. Belanja mudah dengan harga terbaik dan pengiriman cepat ke seluruh Indonesia.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('user.catalog') }}" class="btn btn-light fw-semibold" style="color: #7B3AED;">
                Jelajahi Katalog
                <i class="bi bi-arrow-right ms-2"></i>
            </a>
            <a href="{{ route('user.orders') }}" class="btn btn-outline-light fw-semibold">
                Lihat Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
