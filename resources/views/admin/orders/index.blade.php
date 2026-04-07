@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<div class="container-fluid">
    <div class="row border-0 mb-4 g-3 p-4 align-items-center justify-content-between" style="border-radius: 22px; background: linear-gradient(135deg, rgba(248,245,255,0.95), rgba(255,255,255,0.98)); border: 1px solid rgba(233,213,255,0.9) !important; box-shadow: 0 16px 40px rgba(123,58,237,0.08);">
        <div class="col-12 col-md-auto">
            <h2 class="fw-bold mb-1" style="color: #111827; letter-spacing: -0.02em;">Kelola Pesanan</h2>
            <p class="mb-0" style="color: #6B7280;">Manajemen data pemesanan pelanggan</p>
        </div>
        <div class="col-12 col-md-auto text-md-end">
            <span class="badge" style="background: linear-gradient(135deg, #E9D5FF, #F8F5FF); color: #7B3AED; font-size: 0.85rem; padding: 8px 16px;">
                <i class="bi bi-cart-check-fill me-1"></i> {{ $orders->total() }} Total Pesanan
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border-left: 4px solid #10B981;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px; border-left: 4px solid #EF4444;">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Searching & Filter -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <!-- Filter Tabs -->
        <ul class="nav nav-pills gap-2" style="background: #F9FAFB; padding: 8px; border-radius: 12px; display: inline-flex; border: 1px solid #E5E7EB; flex-wrap: wrap;">
            <li class="nav-item">
                <a class="nav-link {{ request('status') == null ? 'active shadow-sm fw-bold' : 'fw-semibold' }}" 
                href="{{ route('orders.index', ['search' => request('search')]) }}"
                style="border-radius: 8px; {{ request('status') == null ? 'background: linear-gradient(135deg, #7B3AED, #6D28D9); color: white;' : 'color: #6B7280;' }}">
                <i class="bi bi-list-ul me-1"></i>Semua
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}" 
               href="{{ route('orders.index', ['status' => 'pending', 'search' => request('search')]) }}"
               style="border-radius: 8px; {{ request('status') == 'pending' ? 'background: #7B3AED; color: white;' : 'color: #6B7280;' }}">
                <i class="bi bi-clock-history me-1"></i>Pending
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'confirmed' ? 'active' : '' }}" 
               href="{{ route('orders.index', ['status' => 'confirmed', 'search' => request('search')]) }}"
               style="border-radius: 8px; {{ request('status') == 'confirmed' ? 'background: #7B3AED; color: white;' : 'color: #6B7280;' }}">
                <i class="bi bi-check-circle me-1"></i>Dikonfirmasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'shipping' ? 'active' : '' }}" 
               href="{{ route('orders.index', ['status' => 'shipping', 'search' => request('search')]) }}"
               style="border-radius: 8px; {{ request('status') == 'shipping' ? 'background: #7B3AED; color: white;' : 'color: #6B7280;' }}">
                <i class="bi bi-truck me-1"></i>Dikirim
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('status') == 'completed' ? 'active' : '' }}" 
               href="{{ route('orders.index', ['status' => 'completed', 'search' => request('search')]) }}"
               style="border-radius: 8px; {{ request('status') == 'completed' ? 'background: #7B3AED; color: white;' : 'color: #6B7280;' }}">
                <i class="bi bi-check-all me-1"></i>Selesai
            </a>
        </li>
        </ul>

        <!-- Search Form -->
        <form action="{{ route('orders.index') }}" method="GET" class="d-flex position-relative flex-grow-1" style="max-width: 400px;">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-radius: 12px 0 0 12px;">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari ID pesanan atau Nama..." value="{{ request('search') }}" style="border-radius: 0 12px 12px 0; padding-left: 0;">
            </div>
            @if(request('search'))
                <a href="{{ route('orders.index', ['status' => request('status')]) }}" class="btn position-absolute top-50 translate-middle-y end-0 me-2 p-0 text-muted" aria-label="Clear search">
                    <i class="bi bi-x-circle-fill"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-body p-0">
            @if($orders->count() > 0)
                @foreach($orders as $order)
                    <div class="border-bottom p-4 hover-bg" style="transition: all 0.2s;">
                        <div class="row align-items-center">
                            <!-- Order ID & Customer -->
                            <div class="col-md-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width:48px;height:48px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;font-weight:600;flex-shrink:0;">
                                        {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold mb-1" style="color: #111827;">{{ $order->user->name }}</div>
                                        <div class="small text-muted">Order #{{ $order->id }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Info -->
                            <div class="col-md-3">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-calendar3 me-1"></i>{{ $order->created_at->format('d M Y, H:i') }}
                                </div>
                                <div class="fw-bold" style="color: #7B3AED; font-size: 1.1rem;">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-3">
                                <div class="mb-2">
                                    @if($order->status === 'pending')
                                        <span class="badge" style="background: #FEF3C7; color: #92400E; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-clock-history me-1"></i>Pending
                                        </span>
                                    @elseif($order->status === 'confirmed')
                                        <span class="badge" style="background: #DBEAFE; color: #1E40AF; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-check-circle me-1"></i>Dikonfirmasi
                                        </span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge" style="background: #E0E7FF; color: #4338CA; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-gear me-1"></i>Diproses
                                        </span>
                                    @elseif($order->status === 'packed')
                                        <span class="badge" style="background: #DDD6FE; color: #5B21B6; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-box-seam me-1"></i>Dikemas
                                        </span>
                                    @elseif($order->status === 'shipping')
                                        <span class="badge" style="background: #BFDBFE; color: #1E40AF; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-truck me-1"></i>Dikirim
                                        </span>
                                    @elseif($order->status === 'completed')
                                        <span class="badge" style="background: #D1FAE5; color: #065F46; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-check-all me-1"></i>Selesai
                                        </span>
                                    @else
                                        <span class="badge" style="background: #FEE2E2; color: #991B1B; padding: 6px 12px; border-radius: 8px;">
                                            <i class="bi bi-x-circle me-1"></i>Dibatalkan
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    @if($order->pembayaran)
                                        @if($order->pembayaran->status === 'pending' || ($order->pembayaran->metode_pembayaran === 'cod' && $order->status !== 'completed'))
                                            <span class="badge bg-warning" style="padding: 4px 10px; border-radius: 6px;">
                                                <i class="bi bi-hourglass-split me-1"></i>Belum Bayar
                                            </span>
                                        @elseif($order->pembayaran->status === 'confirmed')
                                            <span class="badge bg-success" style="padding: 4px 10px; border-radius: 6px;">
                                                <i class="bi bi-check2-circle me-1"></i>Lunas
                                            </span>
                                        @else
                                            <span class="badge bg-danger" style="padding: 4px 10px; border-radius: 6px;">
                                                <i class="bi bi-x-circle me-1"></i>Ditolak
                                            </span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary" style="padding: 4px 10px; border-radius: 6px;">-</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="col-md-3 text-end">
                                <div class="d-flex gap-2 justify-content-end flex-wrap">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#orderModal{{ $order->id }}"
                                            style="border-radius: 8px;">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </button>
                                    
                                    @if($order->status === 'pending')
                                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#acceptOrderModal{{ $order->id }}" style="border-radius: 8px;">
                                            <i class="bi bi-check-lg me-1"></i>Terima
                                        </button>
                                        <button type="button" 
                                                class="btn btn-sm btn-danger" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectOrderModal{{ $order->id }}"
                                                style="border-radius: 8px;">
                                            <i class="bi bi-x-lg me-1"></i>Tolak
                                        </button>
                                    @endif

                                    @if(in_array($order->status, ['confirmed', 'processing', 'packed', 'shipping']))
                                        <button type="button" 
                                                class="btn btn-sm btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#updateStatusModal{{ $order->id }}"
                                                style="border-radius: 8px;">
                                            <i class="bi bi-arrow-repeat me-1"></i>Update Status
                                        </button>
                                    @endif
                                    
                                    @if($order->pembayaran && $order->pembayaran->status === 'pending' && $order->pembayaran->metode_pembayaran !== 'cod')
                                        <button type="button" 
                                                class="btn btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#approveModal{{ $order->id }}"
                                                style="border-radius: 8px; background: #10B981; color: white; border: none;">
                                            <i class="bi bi-credit-card-2-front me-1"></i>Approve Bayar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="p-4 border-top bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan
                        </div>
                        <div>
                            {{ $orders->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>

            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-inbox" style="font-size: 5rem; color: #D1D5DB;"></i>
                    </div>
                    <h5 class="fw-bold mb-2" style="color: #6B7280;">Belum Ada Pesanan</h5>
                    <p class="text-muted mb-0">Pesanan dari pelanggan akan muncul di sini</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Definitions Outside Loop Card Container -->
@if($orders->count() > 0)
    @foreach($orders as $order)
        <!-- Modal Detail Order -->
        <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content" style="border-radius: 16px; border: none;">
                    <div class="modal-header" style="background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%); color: white; border-radius: 16px 16px 0 0;">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-receipt me-2"></i>Detail Pesanan #{{ $order->id }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <h6 class="fw-bold mb-3">Informasi Pelanggan</h6>
                                                        <div class="mb-2">
                                                            <small class="text-muted">Nama:</small>
                                                            <p class="mb-1">{{ $order->user->name }}</p>
                                                        </div>
                                                        <div class="mb-2">
                                                            <small class="text-muted">Email:</small>
                                                            <p class="mb-1">{{ $order->user->email }}</p>
                                                        </div>
                                                        <div>
                                                            <small class="text-muted">Alamat Pengiriman:</small>
                                                            <p class="mb-0">{{ $order->alamat_pengiriman }}</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="fw-bold mb-3">Informasi Pesanan</h6>
                                                        <div class="mb-2">
                                                            <small class="text-muted">Tanggal Pesanan:</small>
                                                            <p class="mb-1">{{ $order->created_at->format('d F Y, H:i') }}</p>
                                                        </div>
                                                        <div class="mb-2">
                                                            <small class="text-muted">Status:</small>
                                                            <p class="mb-1">
                                                                @if($order->status === 'pending')
                                                                    <span class="badge bg-warning">Pending</span>
                                                                @elseif($order->status === 'confirmed')
                                                                    <span class="badge bg-info">Dikonfirmasi</span>
                                                                @elseif($order->status === 'processing')
                                                                    <span class="badge" style="background: #6366F1; color: white;">Diproses</span>
                                                                @elseif($order->status === 'packed')
                                                                    <span class="badge" style="background: #7C3AED; color: white;">Dikemas</span>
                                                                @elseif($order->status === 'shipping')
                                                                    <span class="badge bg-primary">Dikirim</span>
                                                                @elseif($order->status === 'completed')
                                                                    <span class="badge bg-success">Selesai</span>
                                                                @else
                                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                                @endif
                                                            </p>
                                                        </div>
                                                        @if($order->pembayaran)
                                                            <div class="mb-2">
                                                                <small class="text-muted">Metode Pembayaran:</small>
                                                                <p class="mb-1 text-capitalize">{{ $order->pembayaran->metode_pembayaran }}</p>
                                                            </div>
                                                            <div>
                                                                <small class="text-muted">Status Pembayaran:</small>
                                                                <p class="mb-0">
                                                                    @if($order->pembayaran->status === 'pending' || ($order->pembayaran->metode_pembayaran === 'cod' && $order->status !== 'completed'))
                                                                        <span class="badge bg-warning">Menunggu</span>
                                                                    @else
                                                                        <span class="badge bg-success">Lunas</span>
                                                                    @endif
                                                                </p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <h6 class="fw-bold mb-3">Detail Item</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Buku</th>
                                                                <th>Harga</th>
                                                                <th>Jumlah</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($order->detailPesanan as $detail)
                                                                <tr>
                                                                    <td>{{ $detail->buku->judul }}</td>
                                                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                                                    <td>{{ $detail->jumlah }}</td>
                                                                    <td>Rp {{ number_format($detail->harga * $detail->jumlah, 0, ',', '.') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="3" class="text-end">Total:</th>
                                                                <th>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</th>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light" style="border-radius: 0 0 16px 16px;">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">
                                                    <i class="bi bi-x-lg me-2"></i>Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Approve -->
                                <div class="modal fade" id="approveModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; border: none;">
                                            <div class="modal-header border-0 pb-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center px-5 pb-5">
                                                <div class="mb-4">
                                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px; background: #D1FAE5;">
                                                        <i class="bi bi-check-circle-fill" style="font-size: 3rem; color: #10B981;"></i>
                                                    </div>
                                                </div>
                                                <h5 class="fw-bold mb-2">Setujui Pembayaran?</h5>
                                                <p class="text-muted mb-4">
                                                    Pesanan #{{ $order->id }} akan dikonfirmasi dan status berubah menjadi "Dikonfirmasi"
                                                </p>
                                                <form action="{{ route('orders.confirm', $order->id) }}" method="POST">
                                                    @csrf
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 10px;">
                                                            <i class="bi bi-check-circle me-2"></i>Ya, Setujui Pembayaran
                                                        </button>
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Reject Payment -->
                                <div class="modal fade" id="rejectModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; border: none;">
                                            <div class="modal-header border-0 pb-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center px-5 pb-5">
                                                <div class="mb-4">
                                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px; background: #FEE2E2;">
                                                        <i class="bi bi-x-circle-fill" style="font-size: 3rem; color: #EF4444;"></i>
                                                    </div>
                                                </div>
                                                <h5 class="fw-bold mb-2">Tolak Pembayaran?</h5>
                                                <p class="text-muted mb-4">
                                                    Pesanan #{{ $order->id }} akan ditolak dan pembayaran harus diulang
                                                </p>
                                                <form action="{{ route('orders.reject', $order->id) }}" method="POST">
                                                    @csrf
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" class="btn btn-danger btn-lg" style="border-radius: 10px;">
                                                            <i class="bi bi-x-circle me-2"></i>Ya, Tolak Pembayaran
                                                        </button>
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Accept Order -->
                                <div class="modal fade" id="acceptOrderModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; border: none;">
                                            <div class="modal-header border-0 pb-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center px-5 pb-5">
                                                <div class="mb-4">
                                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px; background: #D1FAE5;">
                                                        <i class="bi bi-check-lg" style="font-size: 3rem; color: #10B981;"></i>
                                                    </div>
                                                </div>
                                                <h5 class="fw-bold mb-2">Terima Pesanan?</h5>
                                                <p class="text-muted mb-4">
                                                    Pesanan #{{ $order->id }} dari <strong>{{ $order->user->name }}</strong> akan diterima.<br>
                                                    Status pesanan akan berubah menjadi <strong>"Dikonfirmasi"</strong>.
                                                </p>
                                                <form action="{{ route('orders.accept', $order->id) }}" method="POST">
                                                    @csrf
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" class="btn btn-success btn-lg" style="border-radius: 10px;">
                                                            <i class="bi bi-check-lg me-2"></i>Ya, Terima Pesanan
                                                        </button>
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Reject Order -->
                                <div class="modal fade" id="rejectOrderModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; border: none;">
                                            <div class="modal-header border-0 pb-0">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-center px-5 pb-5">
                                                <div class="mb-4">
                                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center" 
                                                         style="width: 80px; height: 80px; background: #FEE2E2;">
                                                        <i class="bi bi-x-octagon-fill" style="font-size: 3rem; color: #DC2626;"></i>
                                                    </div>
                                                </div>
                                                <h5 class="fw-bold mb-2">Tolak Pesanan?</h5>
                                                <p class="text-muted mb-4">
                                                    Pesanan #{{ $order->id }} dari <strong>{{ $order->user->name }}</strong> akan ditolak.<br>
                                                    Status pesanan akan berubah menjadi <strong>"Dibatalkan"</strong> dan pelanggan akan melihat pembaruan ini.
                                                </p>
                                                <form action="{{ route('orders.reject.order', $order->id) }}" method="POST">
                                                    @csrf
                                                    <div class="d-grid gap-2">
                                                        <button type="submit" class="btn btn-danger btn-lg" style="border-radius: 10px;">
                                                            <i class="bi bi-x-octagon me-2"></i>Ya, Tolak Pesanan
                                                        </button>
                                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 10px;">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modal Update Status -->
                                <div class="modal fade" id="updateStatusModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 16px; border: none;">
                                            <div class="modal-header" style="background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%); color: white; border-radius: 16px 16px 0 0;">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="bi bi-arrow-repeat me-2"></i>Update Status Pesanan
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-4 text-center">
                                                    <div class="mb-3">
                                                        <h6 class="fw-semibold">Pesanan #{{ $order->id }}</h6>
                                                        <small class="text-muted">{{ $order->user->name }}</small>
                                                    </div>
                                                    <div class="alert alert-info" style="border-radius: 10px;">
                                                        <i class="bi bi-info-circle me-2"></i>
                                                        Status saat ini: <strong class="text-capitalize">{{ $order->status }}</strong>
                                                    </div>
                                                </div>

                                                <form action="{{ route('orders.update.status', $order->id) }}" method="POST">
                                                    @csrf
                                                    <div class="mb-4">
                                                        <label class="form-label fw-semibold">Pilih Status Baru:</label>
                                                        <div class="d-grid gap-2">
                                                            @if($order->status === 'confirmed')
                                                                <button type="submit" name="status" value="processing" class="btn btn-lg text-start" style="background: #E0E7FF; color: #4338CA; border: 2px solid #C7D2FE; border-radius: 10px;">
                                                                    <i class="bi bi-gear me-2"></i>
                                                                    <strong>Diproses</strong>
                                                                    <small class="d-block text-muted">Pesanan sedang diproses</small>
                                                                </button>
                                                            @endif

                                                            @if(in_array($order->status, ['confirmed', 'processing']))
                                                                <button type="submit" name="status" value="packed" class="btn btn-lg text-start" style="background: #DDD6FE; color: #5B21B6; border: 2px solid #C4B5FD; border-radius: 10px;">
                                                                    <i class="bi bi-box-seam me-2"></i>
                                                                    <strong>Dikemas</strong>
                                                                    <small class="d-block text-muted">Pesanan sudah dikemas</small>
                                                                </button>
                                                            @endif

                                                            @if(in_array($order->status, ['confirmed', 'processing', 'packed']))
                                                                <button type="submit" name="status" value="shipping" class="btn btn-lg text-start" style="background: #BFDBFE; color: #1E40AF; border: 2px solid #93C5FD; border-radius: 10px;">
                                                                    <i class="bi bi-truck me-2"></i>
                                                                    <strong>Dikirim</strong>
                                                                    <small class="d-block text-muted">Pesanan sedang dalam pengiriman</small>
                                                                </button>
                                                            @endif

                                                            @if(in_array($order->status, ['confirmed', 'processing', 'packed', 'shipping']))
                                                                <button type="submit" name="status" value="completed" class="btn btn-lg text-start" style="background: #D1FAE5; color: #065F46; border: 2px solid #A7F3D0; border-radius: 10px;">
                                                                    <i class="bi bi-check-all me-2"></i>
                                                                    <strong>Selesai</strong>
                                                                    <small class="d-block text-muted">Pesanan sudah diterima pelanggan</small>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-bg:hover {
        background: #F9FAFB;
    }
    .nav-pills .nav-link {
        transition: all 0.2s;
    }
    .nav-pills .nav-link:hover:not(.active) {
        background: #E5E7EB;
        color: #374151 !important;
    }
</style>
@endsection
