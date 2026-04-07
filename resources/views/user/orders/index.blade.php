@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <h1 class="fw-bold mb-2" style="color: #111827;">Pesanan Saya</h1>
        <p class="text-muted mb-0">Lihat dan lacak status pesanan Anda</p>
    </div>

    <!-- Status Filter Tabs -->
    <div class="mb-4">
        <div class="d-flex gap-2 flex-wrap">
            <!-- Tab Semua -->
            <a href="{{ route('user.orders') }}" 
               class="status-tab {{ !request('status') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                <span>Semua</span>
            </a>

            <!-- Tab Pending -->
            <a href="{{ route('user.orders', ['status' => 'pending']) }}" 
               class="status-tab {{ request('status') === 'pending' ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Pending</span>
            </a>

            <!-- Tab Dikonfirmasi -->
            <a href="{{ route('user.orders', ['status' => 'confirmed']) }}" 
               class="status-tab {{ request('status') === 'confirmed' ? 'active' : '' }}">
                <i class="bi bi-check-circle"></i>
                <span>Dikonfirmasi</span>
            </a>

            <!-- Tab Diproses -->
            <a href="{{ route('user.orders', ['status' => 'processing']) }}" 
               class="status-tab {{ request('status') === 'processing' ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Diproses</span>
            </a>

            <!-- Tab Dikirim -->
            <a href="{{ route('user.orders', ['status' => 'shipping']) }}" 
               class="status-tab {{ request('status') === 'shipping' ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Dikirim</span>
            </a>

            <!-- Tab Selesai -->
            <a href="{{ route('user.orders', ['status' => 'completed']) }}" 
               class="status-tab {{ request('status') === 'completed' ? 'active' : '' }}">
                <i class="bi bi-check-all"></i>
                <span>Selesai</span>
            </a>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="row g-4">
            @foreach($orders as $order)
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row g-3">
                                <!-- Order Info -->
                                <div class="col-md-8">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-1">Pesanan #{{ $order->id }}</h5>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-calendar me-1"></i>
                                                {{ $order->created_at->format('d F Y, H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-end">
                                            @if($order->status === 'pending')
                                                <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-clock-history me-1"></i>Menunggu Konfirmasi
                                                </span>
                                            @elseif($order->status === 'confirmed')
                                                <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-check-circle me-1"></i>Dikonfirmasi
                                                </span>
                                            @elseif($order->status === 'processing')
                                                <span class="badge" style="background: #E0E7FF; color: #4338CA; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-gear me-1"></i>Sedang Diproses
                                                </span>
                                            @elseif($order->status === 'packed')
                                                <span class="badge" style="background: #DDD6FE; color: #5B21B6; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-box-seam me-1"></i>Sedang Dikemas
                                                </span>
                                            @elseif($order->status === 'shipping')
                                                <span class="badge" style="background: #BFDBFE; color: #1E40AF; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-truck me-1"></i>Sedang Dikirim
                                                </span>
                                            @elseif($order->status === 'completed')
                                                <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-check-all me-1"></i>Selesai
                                                </span>
                                            @else
                                                <span class="badge" style="background: #FEE2E2; color: #991B1B; padding: 8px 14px; font-size: 0.875rem;">
                                                    <i class="bi bi-x-circle me-1"></i>Dibatalkan
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Progress Tracker -->
                                    @if($order->status !== 'cancelled')
                                    <div class="mb-4 mt-3">
                                        <div class="d-flex justify-content-between align-items-center position-relative" style="padding: 0 10px;">
                                            <!-- Progress Line -->
                                            <div class="position-absolute" style="top: 15px; left: 10px; right: 10px; height: 3px; background: #E5E7EB; z-index: 0;"></div>
                                            <div class="position-absolute" style="top: 15px; left: 10px; height: 3px; background: #7B3AED; z-index: 0; 
                                                width: {{ $order->status === 'pending' ? '0%' : ($order->status === 'confirmed' ? '25%' : ($order->status === 'processing' ? '40%' : ($order->status === 'packed' ? '60%' : ($order->status === 'shipping' ? '80%' : '100%')))) }};
                                                transition: width 0.5s;"></div>
                                            
                                            <!-- Step 1: Confirmed -->
                                            <div class="text-center" style="z-index: 1; flex: 1;">
                                                <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px; 
                                                            background: {{ in_array($order->status, ['confirmed', 'processing', 'packed', 'shipping', 'completed']) ? '#7B3AED' : '#E5E7EB' }};
                                                            border: 3px solid white;
                                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <i class="bi bi-check" style="color: white; font-size: 0.875rem;"></i>
                                                </div>
                                                <small class="d-block" style="color: {{ in_array($order->status, ['confirmed', 'processing', 'packed', 'shipping', 'completed']) ? '#7B3AED' : '#9CA3AF' }}; font-size: 0.7rem; font-weight: 600;">Dikonfirmasi</small>
                                            </div>

                                            <!-- Step 2: Processing -->
                                            <div class="text-center" style="z-index: 1; flex: 1;">
                                                <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px; 
                                                            background: {{ in_array($order->status, ['processing', 'packed', 'shipping', 'completed']) ? '#7B3AED' : '#E5E7EB' }};
                                                            border: 3px solid white;
                                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <i class="bi bi-gear" style="color: white; font-size: 0.875rem;"></i>
                                                </div>
                                                <small class="d-block" style="color: {{ in_array($order->status, ['processing', 'packed', 'shipping', 'completed']) ? '#7B3AED' : '#9CA3AF' }}; font-size: 0.7rem; font-weight: 600;">Diproses</small>
                                            </div>

                                            <!-- Step 3: Packed -->
                                            <div class="text-center" style="z-index: 1; flex: 1;">
                                                <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px; 
                                                            background: {{ in_array($order->status, ['packed', 'shipping', 'completed']) ? '#7B3AED' : '#E5E7EB' }};
                                                            border: 3px solid white;
                                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <i class="bi bi-box-seam" style="color: white; font-size: 0.875rem;"></i>
                                                </div>
                                                <small class="d-block" style="color: {{ in_array($order->status, ['packed', 'shipping', 'completed']) ? '#7B3AED' : '#9CA3AF' }}; font-size: 0.7rem; font-weight: 600;">Dikemas</small>
                                            </div>

                                            <!-- Step 4: Shipping -->
                                            <div class="text-center" style="z-index: 1; flex: 1;">
                                                <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px; 
                                                            background: {{ in_array($order->status, ['shipping', 'completed']) ? '#7B3AED' : '#E5E7EB' }};
                                                            border: 3px solid white;
                                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <i class="bi bi-truck" style="color: white; font-size: 0.875rem;"></i>
                                                </div>
                                                <small class="d-block" style="color: {{ in_array($order->status, ['shipping', 'completed']) ? '#7B3AED' : '#9CA3AF' }}; font-size: 0.7rem; font-weight: 600;">Dikirim</small>
                                            </div>

                                            <!-- Step 5: Completed -->
                                            <div class="text-center" style="z-index: 1; flex: 1;">
                                                <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center" 
                                                     style="width: 30px; height: 30px; 
                                                            background: {{ $order->status === 'completed' ? '#10B981' : '#E5E7EB' }};
                                                            border: 3px solid white;
                                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                                    <i class="bi bi-check-all" style="color: white; font-size: 0.875rem;"></i>
                                                </div>
                                                <small class="d-block" style="color: {{ $order->status === 'completed' ? '#10B981' : '#9CA3AF' }}; font-size: 0.7rem; font-weight: 600;">Selesai</small>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Order Items -->
                                    <div class="mb-3">
                                        @foreach($order->detailPesanan as $detail)
                                            <div class="d-flex gap-3 mb-2 pb-2 border-bottom">
                                                @if($detail->buku->gambar)
                                                    <img src="{{ asset('storage/' . $detail->buku->gambar) }}" 
                                                         alt="{{ $detail->buku->judul }}"
                                                         class="rounded"
                                                         style="width: 60px; height: 80px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 80px;">
                                                        <i class="bi bi-book text-secondary"></i>
                                                    </div>
                                                @endif
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold mb-1" style="font-size: 0.9rem;">{{ $detail->buku->judul }}</h6>
                                                    <p class="text-muted small mb-1">{{ $detail->buku->penulis }}</p>
                                                    <p class="small mb-0">
                                                        <span class="text-muted">{{ $detail->jumlah }} x</span>
                                                        <span class="fw-semibold" style="color: #7B3AED;">
                                                            Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                                        </span>
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted d-block mb-1">Alamat Pengiriman:</small>
                                            <p class="mb-0" style="font-size: 0.9rem;">{{ $order->alamat_pengiriman }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div class="col-md-4">
                                    <div class="bg-light rounded p-3">
                                        <h6 class="fw-bold mb-3">Ringkasan</h6>
                                        
                                        @if($order->pembayaran)
                                            <div class="mb-2">
                                                <small class="text-muted d-block">Metode Pembayaran</small>
                                                <p class="mb-0 fw-semibold text-capitalize">{{ $order->pembayaran->metode_pembayaran }}</p>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <small class="text-muted d-block">Status Pembayaran</small>
                                                @if($order->pembayaran->status === 'pending' || ($order->pembayaran->metode_pembayaran === 'cod' && $order->status !== 'completed'))
                                                    <span class="badge bg-warning">Menunggu Verifikasi</span>
                                                @elseif($order->pembayaran->status === 'confirmed')
                                                    <span class="badge bg-success">Lunas</span>
                                                @else
                                                    <span class="badge bg-danger">Gagal</span>
                                                @endif
                                            </div>
                                        @endif

                                        <hr>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted small">Total Item</span>
                                            <span class="fw-semibold">{{ $order->detailPesanan->sum('jumlah') }} item</span>
                                        </div>

                                        <div class="d-flex justify-content-between mb-3">
                                            <span class="fw-bold">Total Harga</span>
                                            <span class="h5 fw-bold mb-0" style="color: #7B3AED;">
                                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        @if($order->pembayaran && $order->pembayaran->bukti_transfer && $order->pembayaran->metode_pembayaran !== 'cod')
                                            <button type="button" 
                                                    class="btn btn-outline-primary btn-sm w-100 mb-2" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#buktiModal{{ $order->id }}">
                                                <i class="bi bi-image me-2"></i>Lihat Bukti Transfer
                                            </button>

                                            <!-- Modal Bukti Transfer -->
                                            <div class="modal fade" id="buktiModal{{ $order->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Bukti Transfer</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <img src="{{ asset('storage/' . $order->pembayaran->bukti_transfer) }}" 
                                                                 alt="Bukti Transfer" 
                                                                 class="img-fluid rounded">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <!-- WhatsApp Contact Button -->
                                        <a href="https://wa.me/6285691200569?text=Halo,%20saya%20ingin%20bertanya%20tentang%20Pesanan%20%23{{ $order->id }}" 
                                           target="_blank"
                                           class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2 mb-2"
                                           style="background-color: #25D366; color: white; border: none; border-radius: 8px; padding: 10px;">
                                            <i class="bi bi-whatsapp" style="font-size: 1.2rem;"></i>
                                            <span class="fw-semibold">Tanya Status Pesanan</span>
                                        </a>

                                        <!-- Cancel Order Button -->
                                        @if(!in_array($order->status, ['shipping', 'completed', 'cancelled']))
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm w-100"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#cancelModal{{ $order->id }}"
                                                    style="border-radius: 8px;">
                                                <i class="bi bi-x-circle me-1"></i>Batalkan Pesanan
                                            </button>

                                            <!-- Modal Cancel Order -->
                                            <div class="modal fade" id="cancelModal{{ $order->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content" style="border-radius: 16px;">
                                                        <div class="modal-header border-0">
                                                            <h5 class="modal-title fw-bold">Batalkan Pesanan?</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center px-4">
                                                            <div class="mb-3">
                                                                <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 4rem;"></i>
                                                            </div>
                                                            <p class="text-muted mb-4">
                                                                Apakah Anda yakin ingin membatalkan Pesanan #{{ $order->id }}?<br>
                                                                <strong>Tindakan ini tidak dapat dibatalkan.</strong>
                                                            </p>
                                                            <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST">
                                                                @csrf
                                                                <div class="d-grid gap-2">
                                                                    <button type="submit" class="btn btn-danger">
                                                                        <i class="bi bi-x-circle me-2"></i>Ya, Batalkan Pesanan
                                                                    </button>
                                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                                                        Tidak, Kembali
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-receipt text-secondary" style="font-size: 5rem;"></i>
            <h3 class="h4 fw-semibold mt-4 mb-2">Belum Ada Pesanan</h3>
            <p class="text-muted mb-4">Anda belum memiliki riwayat pesanan</p>
            <a href="{{ route('user.catalog') }}" class="btn btn-primary">
                <i class="bi bi-book me-2"></i>Mulai Belanja
            </a>
        </div>
    @endif
</div>

<!-- Custom Styles for Status Tabs -->
<style>
    .status-tab {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #F3F4F6;
        color: #6B7280;
        border: 2px solid transparent;
    }

    .status-tab i {
        font-size: 1.1rem;
    }

    .status-tab:hover {
        background: #E5E7EB;
        color: #374151;
        transform: translateY(-2px);
    }

    .status-tab.active {
        background: linear-gradient(135deg, #7B3AED 0%, #9333EA 100%);
        color: white;
        border-color: #7B3AED;
        box-shadow: 0 4px 12px rgba(123, 58, 237, 0.3);
    }

    .status-tab.active:hover {
        background: linear-gradient(135deg, #6D28D9 0%, #7E22CE 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(123, 58, 237, 0.4);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .status-tab {
            padding: 10px 16px;
            font-size: 0.85rem;
        }
        
        .status-tab span {
            display: none;
        }
        
        .status-tab i {
            font-size: 1.2rem;
        }
    }
</style>
@endsection
