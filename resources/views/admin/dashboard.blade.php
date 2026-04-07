@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-4" style="border-radius: 22px; background: linear-gradient(135deg, rgba(248,245,255,0.95), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9); box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
            <div>
                <h2 class="mb-1 fw-bold" style="color: #111827; letter-spacing: -0.02em;">
                    Dashboard Admin
                </h2>
                <p class="mb-0" style="color: #6B7280;">Kelola sistem Bookly dengan efisien</p>
            </div>
            <div>
                <span class="badge" style="background: linear-gradient(135deg, #E9D5FF, #F8F5FF); color: #7B3AED; font-size: 0.85rem; padding: 8px 16px;">
                    <i class="bi bi-calendar3"></i> {{ now()->format('d M Y') }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 g-md-4 mb-4">
    <!-- Total Users -->
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-radius: 12px; border: 1px solid rgba(233,213,255,0.6) !important;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" 
                         style="width: 48px; height: 48px; background-color: #7B3AED; box-shadow: 0 4px 10px rgba(123,58,237,0.2);">
                        <i class="bi bi-people text-white fs-5"></i>
                    </div>
                    <span class="badge" style="background-color: #E9D5FF; color: #6D28D9; font-size: 0.7rem;">Total</span>
                </div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">{{ $totalUsers }}</h2>
                <p class="mb-0 small fw-semibold" style="color: #6B7280;">Pengguna</p>
            </div>
        </div>
    </div>

    <!-- Total Books -->
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-radius: 12px; border: 1px solid rgba(233,213,255,0.6) !important;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" 
                         style="width: 48px; height: 48px; background-color: #10B981; box-shadow: 0 4px 10px rgba(16,185,129,0.2);">
                        <i class="bi bi-book text-white fs-5"></i>
                    </div>
                    <span class="badge" style="background-color: #D1FAE5; color: #065F46; font-size: 0.7rem;">Aktif</span>
                </div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">{{ $totalBooks }}</h2>
                <p class="mb-0 small fw-semibold" style="color: #6B7280;">Buku</p>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-radius: 12px; border: 1px solid rgba(233,213,255,0.6) !important;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" 
                         style="width: 48px; height: 48px; background-color: #3B82F6; box-shadow: 0 4px 10px rgba(59,130,246,0.2);">
                        <i class="bi bi-cart-check text-white fs-5"></i>
                    </div>
                    <span class="badge" style="background-color: #DBEAFE; color: #1E40AF; font-size: 0.7rem;">Semua</span>
                </div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">{{ $totalOrders }}</h2>
                <p class="mb-0 small fw-semibold" style="color: #6B7280;">Pesanan</p>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(to bottom right, #F8F5FF, white); border-radius: 12px; border: 1px solid rgba(233,213,255,0.6) !important;">
            <div class="card-body p-4">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="rounded d-flex align-items-center justify-content-center" 
                         style="width: 48px; height: 48px; background-color: #F59E0B; box-shadow: 0 4px 10px rgba(245,158,11,0.2);">
                        <i class="bi bi-clock-history text-white fs-5"></i>
                    </div>
                    <span class="badge" style="background-color: #FEF3C7; color: #92400E; font-size: 0.7rem;">Proses</span>
                </div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">{{ $pendingOrders }}</h2>
                <p class="mb-0 small fw-semibold" style="color: #6B7280;">Pending</p>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border: 1px solid rgba(233,213,255,0.9); border-radius: 20px;">
            <div class="card-body p-4">
                <h5 class="mb-4 fw-bold" style="color: #111827;">Aksi Cepat</h5>
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <a href="{{ route('categories.create') }}" class="btn w-100 py-3 shadow-sm" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white; border: none; border-radius: 14px;">
                            <i class="bi bi-folder-plus fs-5 d-block mb-2"></i>
                            <span class="fw-semibold small">Tambah Kategori</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="{{ route('books.create') }}" class="btn w-100 py-3 shadow-sm" style="background: linear-gradient(135deg, #10B981, #059669); color: white; border: none; border-radius: 14px;">
                            <i class="bi bi-book-half fs-5 d-block mb-2"></i>
                            <span class="fw-semibold small">Tambah Buku</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="{{ route('orders.index') }}" class="btn w-100 py-3 shadow-sm" style="background: linear-gradient(135deg, #F59E0B, #D97706); color: white; border: none; border-radius: 14px;">
                            <i class="bi bi-clipboard-check fs-5 d-block mb-2"></i>
                            <span class="fw-semibold small">Kelola Pesanan</span>
                        </a>
                    </div>
                    <div class="col-6 col-md-3">
                        <a href="{{ route('admin.users') }}" class="btn w-100 py-3 shadow-sm" style="background: linear-gradient(135deg, #3B82F6, #2563EB); color: white; border: none; border-radius: 14px;">
                            <i class="bi bi-people-fill fs-5 d-block mb-2"></i>
                            <span class="fw-semibold small">Kelola Pengguna</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Management Overview -->
<div class="row g-3 g-md-4">
    <!-- Recent Activity -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border: 1px solid #E9D5FF; border-radius: 12px;">
            <div class="card-header" style="background: linear-gradient(to right, #F8F5FF, #E9D5FF); border-bottom: 1px solid #E9D5FF; border-radius: 12px 12px 0 0;">
                <h6 class="mb-0 fw-bold" style="color: #111827;">
                    <i class="bi bi-activity me-2" style="color: #7B3AED;"></i>Aktivitas Terbaru
                </h6>
            </div>
            <div class="card-body">
                @forelse($recentActivities as $activity)
                    <div class="d-flex align-items-start gap-3 pb-3 mb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #7B3AED, #A78BFA); color: white;">
                            <i class="bi bi-receipt"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <h6 class="mb-0 fw-semibold" style="font-size: 0.9rem; color: #111827;">
                                    Pesanan #{{ $activity->id }}
                                </h6>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    {{ $activity->created_at->diffForHumans() }}
                                </small>
                            </div>
                            <p class="mb-1 text-muted" style="font-size: 0.85rem;">
                                <i class="bi bi-person me-1"></i>{{ $activity->user->name }}
                            </p>
                            <div class="d-flex align-items-center gap-2">
                                @if($activity->status === 'pending')
                                    <span class="badge" style="background: #FEF3C7; color: #92400E; font-size: 0.7rem;">Pending</span>
                                @elseif($activity->status === 'confirmed')
                                    <span class="badge" style="background: #DBEAFE; color: #1E40AF; font-size: 0.7rem;">Dikonfirmasi</span>
                                @elseif($activity->status === 'completed')
                                    <span class="badge" style="background: #D1FAE5; color: #065F46; font-size: 0.7rem;">Selesai</span>
                                @else
                                    <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ ucfirst($activity->status) }}</span>
                                @endif
                                <span class="text-muted" style="font-size: 0.75rem;">•</span>
                                <span class="fw-semibold" style="color: #7B3AED; font-size: 0.85rem;">
                                    Rp {{ number_format($activity->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-clock-history display-4" style="color: #A78BFA;"></i>
                        <p class="mt-3 mb-0" style="color: #6B7280;">Belum ada aktivitas terbaru</p>
                    </div>
                @endforelse
                
                @if($recentActivities->count() > 0)
                    <div class="text-center mt-3">
                        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua Pesanan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border: 1px solid #E9D5FF; border-radius: 12px;">
            <div class="card-header" style="background-color: #E9D5FF; border-bottom: 1px solid #E9D5FF; border-radius: 12px 12px 0 0;">
                <h6 class="mb-0 fw-bold" style="color: #111827;">
                    <i class="bi bi-graph-up me-2"></i>Menu Manajemen
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3">
                        <span style="color: #6B7280;">
                            <i class="bi bi-folder me-2" style="color: #7B3AED;"></i>Kategori Buku
                        </span>
                        <a href="{{ route('categories.index') }}" class="badge rounded-pill" style="background-color: #E9D5FF; color: #7B3AED; text-decoration: none; padding: 6px 12px;">
                            Kelola <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3">
                        <span style="color: #6B7280;">
                            <i class="bi bi-book me-2" style="color: #7B3AED;"></i>Daftar Buku
                        </span>
                        <a href="{{ route('books.index') }}" class="badge rounded-pill" style="background-color: #E9D5FF; color: #7B3AED; text-decoration: none; padding: 6px 12px;">
                            Kelola <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3">
                        <span style="color: #6B7280;">
                            <i class="bi bi-people me-2" style="color: #7B3AED;"></i>Pengguna Sistem
                        </span>
                        <a href="{{ route('admin.users') }}" class="badge rounded-pill" style="background-color: #E9D5FF; color: #7B3AED; text-decoration: none; padding: 6px 12px;">
                            Lihat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3">
                        <span style="color: #6B7280;">
                            <i class="bi bi-cart-check me-2" style="color: #7B3AED;"></i>Pesanan Masuk
                        </span>
                        <a href="{{ route('orders.index') }}" class="badge rounded-pill" style="background-color: #E9D5FF; color: #7B3AED; text-decoration: none; padding: 6px 12px;">
                            Proses <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
