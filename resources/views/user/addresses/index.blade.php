@extends('layouts.user')

@section('title', 'Alamat Saya')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #111827;">Alamat Saya</h1>
            <p class="text-muted small mb-0">Kelola alamat pengiriman Anda</p>
        </div>
        <a href="{{ route('user.addresses.create') }}" class="btn btn-primary shadow-sm" style="border-radius: 10px;">
            <i class="bi bi-plus-lg me-2"></i>Tambah Alamat Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($addresses->count() > 0)
        <div class="row g-3">
            @foreach($addresses as $address)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 address-card {{ $address->is_primary ? 'border-primary' : '' }}" style="border-radius: 16px; {{ $address->is_primary ? 'border: 2px solid #7B3AED !important;' : '' }}">
                        <div class="card-body p-4">
                            <!-- Header with Label and Primary Badge -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bold mb-1" style="color: #111827;">
                                        <i class="bi bi-geo-alt-fill me-2" style="color: #7B3AED;"></i>
                                        {{ $address->label }}
                                    </h6>
                                    @if($address->is_primary)
                                        <span class="badge text-white" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); font-size: 0.7rem; border-radius: 20px;">
                                            <i class="bi bi-star-fill me-1"></i>Alamat Utama
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Action Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" style="border-radius: 8px;">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 10px;">
                                        @if(!$address->is_primary)
                                            <li>
                                                <form action="{{ route('user.addresses.setPrimary', $address->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item">
                                                        <i class="bi bi-star me-2 text-warning"></i>Jadikan Utama
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                        <li>
                                            <a class="dropdown-item" href="{{ route('user.addresses.edit', $address->id) }}">
                                                <i class="bi bi-pencil me-2 text-primary"></i>Edit
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('user.addresses.destroy', $address->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Recipient Info -->
                            <div class="mb-3 pb-3 border-bottom">
                                <p class="fw-semibold mb-1">{{ $address->nama_penerima }}</p>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-telephone me-1"></i>{{ $address->nomor_telepon }}
                                </p>
                            </div>

                            <!-- Address -->
                            <div class="text-muted small">
                                <p class="mb-1">{{ $address->alamat_lengkap }}</p>
                                <p class="mb-1">{{ $address->kecamatan }}, {{ $address->kota }}</p>
                                <p class="mb-1">{{ $address->provinsi }} {{ $address->kode_pos }}</p>
                                @if($address->catatan)
                                    <p class="mb-0 fst-italic" style="color: #9CA3AF;">
                                        <i class="bi bi-chat-left-text me-1"></i>{{ $address->catatan }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-geo text-secondary" style="font-size: 5rem;"></i>
            <h3 class="h4 fw-semibold mt-4 mb-2">Belum Ada Alamat Tersimpan</h3>
            <p class="text-muted mb-4">Tambahkan alamat untuk mempermudah proses checkout</p>
            <a href="{{ route('user.addresses.create') }}" class="btn btn-primary btn-lg" style="border-radius: 12px;">
                <i class="bi bi-plus-lg me-2"></i>Tambah Alamat Pertama
            </a>
        </div>
    @endif
</div>

<style>
    .address-card {
        transition: all 0.3s ease;
    }

    .address-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(124, 58, 237, 0.15) !important;
    }
</style>
@endsection
