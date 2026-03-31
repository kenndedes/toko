@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
<div class="container-fluid px-3 px-lg-4" style="max-width: 1400px;">
    <!-- Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none" style="color: #7B3AED;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('user.cart') }}" class="text-decoration-none" style="color: #7B3AED;">Keranjang</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold mb-1" style="color: #111827;">Checkout</h1>
        <p class="text-muted small mb-0">Lengkapi informasi pengiriman untuk menyelesaikan pemesanan</p>
    </div>

    <form action="{{ route('user.checkout.process') }}" method="POST" enctype="multipart/form-data" id="checkoutForm">
        @csrf
        <div class="row g-3 g-lg-4">
            <!-- Left Column - Form Data -->
            <div class="col-lg-7 col-xl-8">
                <!-- Data Penerima -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #111827;">
                            <i class="bi bi-person-circle me-2" style="color: #7B3AED;"></i>
                            Data Penerima
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Nama Lengkap</label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ auth()->user()->name }}" 
                                       readonly
                                       style="border-radius: 10px; border: 1px solid #E5E7EB; background: #F9FAFB;">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="tel" 
                                       name="phone" 
                                       class="form-control @error('phone') is-invalid @enderror" 
                                       placeholder="08xxxxxxxxxx"
                                       value="{{ old('phone') }}"
                                       style="border-radius: 10px; border: 1px solid #E5E7EB;">
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #111827;">
                            <i class="bi bi-geo-alt-fill me-2" style="color: #7B3AED;"></i>
                            Alamat Pengiriman
                        </h6>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted mb-1">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat_pengiriman" 
                                          class="form-control @error('alamat_pengiriman') is-invalid @enderror" 
                                          rows="3" 
                                          placeholder="Nama jalan, nomor rumah, RT/RW"
                                          style="border-radius: 10px; border: 1px solid #E5E7EB;">{{ old('alamat_pengiriman') }}</textarea>
                                @error('alamat_pengiriman')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Provinsi <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="provinsi" 
                                       class="form-control @error('provinsi') is-invalid @enderror" 
                                       placeholder="Contoh: Jawa Timur"
                                       value="{{ old('provinsi') }}"
                                       style="border-radius: 10px; border: 1px solid #E5E7EB;">
                                @error('provinsi')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Kota/Kabupaten <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="kota" 
                                       class="form-control @error('kota') is-invalid @enderror" 
                                       placeholder="Contoh: Surabaya"
                                       value="{{ old('kota') }}"
                                       style="border-radius: 10px; border: 1px solid #E5E7EB;">
                                @error('kota')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Kecamatan <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="kecamatan" 
                                       class="form-control @error('kecamatan') is-invalid @enderror" 
                                       placeholder="Contoh: Gubeng"
                                       value="{{ old('kecamatan') }}"
                                       style="border-radius: 10px; border: 1px solid #E5E7EB;">
                                @error('kecamatan')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted mb-1">Kode Pos <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="kodepos" 
                                       class="form-control @error('kodepos') is-invalid @enderror" 
                                       placeholder="Contoh: 60281"
                                       value="{{ old('kodepos') }}"
                                       maxlength="5"
                                       style="border-radius: 10px; border: 1px solid #E5E7EB;">
                                @error('kodepos')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-muted mb-1">Catatan Pengiriman (Opsional)</label>
                                <textarea name="catatan" 
                                          class="form-control" 
                                          rows="2" 
                                          placeholder="Contoh: Rumah cat hijau, sebelah toko kelontong"
                                          style="border-radius: 10px; border: 1px solid #E5E7EB;">{{ old('catatan') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metode Pengiriman -->
                <div class="card border-0 shadow-sm mb-3" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #111827;">
                            <i class="bi bi-truck me-2" style="color: #7B3AED;"></i>
                            Metode Pengiriman
                        </h6>
                        
                        <div class="d-grid gap-2">
                            <label class="shipping-option p-3 border rounded d-flex align-items-center" style="border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                                <input type="radio" name="shipping" value="regular" class="form-check-input me-3" checked style="width: 20px; height: 20px;">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="fw-bold mb-0">Reguler (JNE/J&T/SiCepat)</p>
                                            <small class="text-muted">Estimasi 3-5 hari kerja</small>
                                        </div>
                                        <span class="fw-bold" style="color: #7B3AED;">Rp 15.000</span>
                                    </div>
                                </div>
                            </label>
                            <label class="shipping-option p-3 border rounded d-flex align-items-center" style="border-radius: 12px; cursor: pointer; transition: all 0.2s;">
                                <input type="radio" name="shipping" value="express" class="form-check-input me-3" style="width: 20px; height: 20px;">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="fw-bold mb-0">Express (Same Day)</p>
                                            <small class="text-muted">Estimasi sampai hari ini</small>
                                        </div>
                                        <span class="fw-bold" style="color: #7B3AED;">Rp 35.000</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3" style="color: #111827;">
                            <i class="bi bi-credit-card-fill me-2" style="color: #7B3AED;"></i>
                            Metode Pembayaran
                        </h6>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Pilih Metode <span class="text-danger">*</span></label>
                            <div class="d-grid gap-3">
                                <!-- GoPay -->
                                <div class="form-check p-0">
                                    <input class="form-check-input d-none" 
                                           type="radio" 
                                           name="metode_pembayaran" 
                                           id="gopay" 
                                           value="gopay" 
                                           checked
                                           onchange="togglePaymentMethod()">
                                    <label class="card mb-0 w-100 cursor-pointer payment-option active" for="gopay" style="border-radius: 12px; cursor: pointer; border: 2px solid #00AA13;">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #00AA13, #00D930);">
                                                    <i class="bi bi-wallet2 text-white" style="font-size: 1.3rem;"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold mb-1" style="color: #00AA13;">GoPay</h6>
                                                    <p class="small text-muted mb-0">Scan QR untuk membayar</p>
                                                </div>
                                                <i class="bi bi-check-circle-fill payment-check" style="font-size: 1.5rem; color: #00AA13;"></i>
                                            </div>
                                        </div>
                                    </label>
                                </div>

                                <!-- Transfer Bank -->
                                <div class="form-check p-0">
                                    <input class="form-check-input d-none" 
                                           type="radio" 
                                           name="metode_pembayaran" 
                                           id="transfer" 
                                           value="transfer"
                                           onchange="togglePaymentMethod()">
                                    <label class="card mb-0 w-100 cursor-pointer payment-option" for="transfer" style="border-radius: 12px; cursor: pointer;">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #7B3AED, #A78BFA);">
                                                    <i class="bi bi-bank text-white" style="font-size: 1.3rem;"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold mb-1">Transfer Bank</h6>
                                                    <p class="small text-muted mb-0">Transfer melalui rekening bank</p>
                                                </div>
                                                <i class="bi bi-check-circle-fill text-success payment-check d-none" style="font-size: 1.5rem;"></i>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- GoPay QR Info -->
                        <div id="gopayInfo" class="alert" style="background: linear-gradient(135deg, #E8F8ED, #D4F4DD); border: 2px solid #00AA13; border-radius: 12px;">
                            <h6 class="fw-bold mb-3" style="color: #00AA13;">
                                <i class="bi bi-qr-code me-2"></i>Scan QR Code GoPay
                            </h6>
                            
                            <div class="text-center mb-4">
                                <div class="p-3 bg-white rounded d-inline-block shadow-sm" style="border: 3px solid #00AA13;">
                                    <img src="{{ asset('images/qr-gopay.svg') }}" 
                                         alt="QR GoPay" 
                                         style="width: 200px; height: 200px; object-fit: contain;">
                                </div>
                                <p class="small text-muted mt-2 mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Ganti dengan QR GoPay asli Anda di <code>public/images/qr-gopay.svg</code>
                                </p>
                            </div>

                            <div class="alert alert-light" style="border-radius: 10px; border-left: 4px solid #00AA13;">
                                <h6 class="fw-bold mb-2" style="color: #00AA13;">
                                    <i class="bi bi-info-circle me-2"></i>Cara Pembayaran:
                                </h6>
                                <ol class="mb-0 ps-3" style="line-height: 1.8;">
                                    <li>Buka aplikasi <strong>GoPay</strong> di smartphone Anda</li>
                                    <li>Pilih menu <strong>"Bayar"</strong> atau <strong>"Scan"</strong></li>
                                    <li>Scan <strong>QR Code</strong> di atas</li>
                                    <li>Masukkan nominal: <strong class="text-success" id="gopayAmount">Rp 0</strong></li>
                                    <li>Konfirmasi dan selesaikan pembayaran</li>
                                    <li><strong class="text-danger">Screenshot</strong> bukti transaksi</li>
                                    <li>Upload bukti pembayaran di form di bawah</li>
                                </ol>
                            </div>
                            
                            <div class="alert alert-warning mt-3 mb-0" style="border-radius: 8px;">
                                <small>
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Penting:</strong> Pastikan Anda membayar sesuai total yang tertera dan upload screenshot bukti pembayaran yang jelas untuk verifikasi admin.
                                </small>
                            </div>
                        </div>

                        <!-- Bank Account Info (for Transfer) -->
                        <div id="bankAccountInfo" class="alert d-none" style="background: linear-gradient(135deg, #F3E8FF, #E9D5FF); border: 2px solid #DDD6FE; border-radius: 12px;">
                            <h6 class="fw-bold mb-3" style="color: #6D28D9;">
                                <i class="bi bi-building me-2"></i>Informasi Rekening Tujuan
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-bank2" style="color: #7B3AED;"></i>
                                        <small class="text-muted">Bank</small>
                                    </div>
                                    <p class="fw-bold mb-0" style="color: #111827;">Bank BCA</p>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-credit-card-2-front" style="color: #7B3AED;"></i>
                                        <small class="text-muted">Nomor Rekening</small>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <p class="fw-bold mb-0 font-monospace" style="color: #111827; font-size: 1.1rem;">1234567890</p>
                                        <button type="button" class="btn btn-sm btn-light" onclick="copyToClipboard('1234567890')" title="Salin nomor rekening">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-person" style="color: #7B3AED;"></i>
                                        <small class="text-muted">Atas Nama</small>
                                    </div>
                                    <p class="fw-bold mb-0" style="color: #111827;">Bookly Store</p>
                                </div>
                            </div>
                            <div class="alert alert-warning mt-3 mb-0" style="border-radius: 8px;">
                                <small>
                                    <i class="bi bi-exclamation-triangle me-2"></i>
                                    <strong>Penting:</strong> Transfer sesuai total pembayaran dan upload bukti transfer untuk verifikasi admin.
                                </small>
                            </div>
                        </div>

                        <!-- Upload Bukti Pembayaran -->
                        <div id="buktiTransferSection">
                            <label for="bukti_transfer" class="form-label fw-semibold">
                                <span id="uploadLabel">Upload Bukti Pembayaran</span> <span class="text-danger">*</span>
                            </label>
                            <div class="alert alert-info mb-3" style="border-radius: 10px;">
                                <small>
                                    <i class="bi bi-info-circle me-2"></i>
                                    Upload screenshot bukti pembayaran (JPG/PNG, max 2MB)
                                </small>
                            </div>
                            <div class="mb-3">
                                <div class="upload-area p-4 border rounded text-center" style="border: 2px dashed #DDD6FE; border-radius: 12px; background: #FAFAFA; cursor: pointer;" onclick="document.getElementById('bukti_transfer').click();">
                                    <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #7B3AED;"></i>
                                    <p class="fw-semibold mb-1 mt-3" style="color: #111827;">Klik untuk upload bukti pembayaran</p>
                                    <p class="small text-muted mb-0">Format: JPG, JPEG, PNG (Max 2MB)</p>
                                </div>
                                <input type="file" 
                                       name="bukti_transfer" 
                                       id="bukti_transfer" 
                                       class="d-none @error('bukti_transfer') is-invalid @enderror"
                                       accept="image/jpeg,image/png,image/jpg"
                                       onchange="previewImage(event)">
                                @error('bukti_transfer')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Image Preview -->
                            <div id="imagePreview" class="d-none">
                                <label class="form-label fw-semibold">Preview Bukti Transfer</label>
                                <div class="position-relative d-inline-block">
                                    <img id="previewImg" src="" alt="Preview" class="img-fluid rounded shadow-sm" style="max-height: 300px; border: 3px solid #E9D5FF;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" onclick="removeImage()" style="border-radius: 50%; width: 32px; height: 32px; padding: 0;">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="col-lg-5 col-xl-4">
                <div class="sticky-top" style="top: 90px;">
                    <!-- Ringkasan Pesanan -->
                    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3 pb-3 border-bottom" style="color: #111827;">
                                <i class="bi bi-receipt me-2" style="color: #7B3AED;"></i>
                                Ringkasan Pesanan
                            </h6>
                            
                            <!-- Items List -->
                            <div class="mb-3" style="max-height: 240px; overflow-y: auto;">
                                @foreach($cartItems as $item)
                                    <div class="d-flex gap-2 mb-3">
                                        @if($item->buku->gambar)
                                            <img src="{{ asset('storage/' . $item->buku->gambar) }}" 
                                                 alt="{{ $item->buku->judul }}"
                                                 class="rounded"
                                                 style="width: 50px; height: 65px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 65px;">
                                                <i class="bi bi-book text-secondary small"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <p class="fw-semibold mb-1 small" style="line-height: 1.3;">{{ Str::limit($item->buku->judul, 35) }}</p>
                                            <p class="text-muted mb-1" style="font-size: 0.75rem;">{{ $item->jumlah }} x Rp {{ number_format($item->buku->harga, 0, ',', '.') }}</p>
                                            <p class="fw-bold mb-0 small" style="color: #7B3AED;">Rp {{ number_format($item->buku->harga * $item->jumlah, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="border-top pt-3">
                                <!-- Subtotal -->
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Subtotal ({{ $cartItems->sum('jumlah') }} Buku)</span>
                                    <span class="fw-semibold small">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>

                                <!-- Ongkir -->
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted small">Ongkos Kirim</span>
                                    <span class="fw-semibold small" id="shippingCost">Rp 15.000</span>
                                </div>

                                <!-- Total -->
                                <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, #F3E8FF, #E9D5FF);">
                                    <span class="fw-bold">Total Pembayaran</span>
                                    <span class="h5 fw-bold mb-0" style="color: #7B3AED;" id="totalPayment">
                                        Rp {{ number_format($total + 15000, 0, ',', '.') }}
                                    </span>
                                </div>

                                <!-- Submit Button -->
                                <button type="submit" class="btn w-100 py-3 fw-bold text-white shadow-sm" style="background: linear-gradient(135deg, #7B3AED, #6D28D9); border: none; border-radius: 12px; transition: all 0.3s;">
                                    <i class="bi bi-check-circle me-2"></i>Buat Pesanan
                                </button>

                                <div class="d-flex align-items-center justify-content-center gap-2 mt-3 text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-shield-check"></i>
                                    <span>Pembayaran aman & terpercaya</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- WhatsApp Help -->
                    <div class="card border-0 shadow-sm mt-3" style="border-radius: 16px; background: linear-gradient(135deg, #10B981, #059669);">
                        <div class="card-body p-3 text-white text-center">
                            <i class="bi bi-whatsapp" style="font-size: 2.5rem;"></i>
                            <p class="small mb-2 mt-2 fw-semibold">Butuh bantuan pemesanan?</p>
                            <a href="https://wa.me/6281234567890?text=Halo%20admin,%20saya%20butuh%20bantuan%20untuk%20checkout" 
                               target="_blank" 
                               class="btn btn-light btn-sm w-100 fw-semibold" 
                               style="border-radius: 8px;">
                                <i class="bi bi-whatsapp me-1"></i>Chat Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .payment-option {
        border: 2px solid #E5E7EB;
        transition: all 0.3s ease;
    }

    .payment-option:hover {
        border-color: #7B3AED;
        box-shadow: 0 4px 12px rgba(124, 58, 237, 0.15);
    }

    input[type="radio"]:checked + label.payment-option {
        border-color: #7B3AED;
        background: linear-gradient(135deg, #F3E8FF, #FAFAFA);
    }

    input[type="radio"]:checked + label.payment-option .payment-check {
        display: inline-block !important;
    }

    .upload-area:hover {
        border-color: #7B3AED;
        background: #F9FAFB;
    }

    .shipping-option {
        border: 2px solid #E5E7EB !important;
        transition: all 0.2s ease;
    }

    .shipping-option:has(input:checked) {
        border-color: #7B3AED !important;
        background: linear-gradient(135deg, #F3E8FF, #FAFAFA);
    }

    .shipping-option:hover {
        border-color: #7B3AED !important;
    }

    /* Submit Button Hover */
    button[type="submit"]:hover {
        background: linear-gradient(135deg, #6D28D9, #5B21B6) !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(124, 58, 237, 0.3) !important;
    }

    /* Scrollbar Styling */
    .card-body::-webkit-scrollbar {
        width: 6px;
    }

    .card-body::-webkit-scrollbar-track {
        background: #F3F4F6;
        border-radius: 10px;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: #D1D5DB;
        border-radius: 10px;
    }

    .card-body::-webkit-scrollbar-thumb:hover {
        background: #9CA3AF;
    }
</style>

<script>
    // Update GoPay amount when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const total = {{ $total }};
        document.getElementById('gopayAmount').textContent = 'Rp ' + total.toLocaleString('id-ID');
    });

    function togglePaymentMethod() {
        const gopayRadio = document.getElementById('gopay');
        const transferRadio = document.getElementById('transfer');
        const gopayInfo = document.getElementById('gopayInfo');
        const bankInfo = document.getElementById('bankAccountInfo');
        const buktiInput = document.getElementById('bukti_transfer');
        
        // Update payment option styling
        document.querySelectorAll('.payment-option').forEach(option => {
            option.classList.remove('active');
            option.style.border = '1px solid #E5E7EB';
            option.querySelector('.payment-check').classList.add('d-none');
        });
        
        if (gopayRadio.checked) {
            gopayInfo.classList.remove('d-none');
            bankInfo.classList.add('d-none');
            buktiInput.required = true;
            
            // Style active
            const gopayOption = document.querySelector('label[for="gopay"]');
            gopayOption.classList.add('active');
            gopayOption.style.border = '2px solid #00AA13';
            gopayOption.querySelector('.payment-check').classList.remove('d-none');
            
        } else if (transferRadio.checked) {
            gopayInfo.classList.add('d-none');
            bankInfo.classList.remove('d-none');
            buktiInput.required = true;
            
            // Style active
            const transferOption = document.querySelector('label[for="transfer"]');
            transferOption.classList.add('active');
            transferOption.style.border = '2px solid #7B3AED';
            transferOption.querySelector('.payment-check').classList.remove('d-none');
        }
    }

    function previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('imagePreview').classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        }
    }

    function removeImage() {
        document.getElementById('bukti_transfer').value = '';
        document.getElementById('imagePreview').classList.add('d-none');
        document.getElementById('previewImg').src = '';
    }

    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Show temporary notification
            const btn = event.target.closest('button');
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check"></i>';
            btn.classList.add('btn-success');
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('btn-success');
            }, 1500);
        });
    }

    // Update shipping cost dynamically
    const shippingRadios = document.querySelectorAll('input[name="shipping"]');
    const baseTotal = {{ $total }};
    
    shippingRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            const shippingCost = this.value === 'express' ? 35000 : 15000;
            const totalPayment = baseTotal + shippingCost;
            
            document.getElementById('shippingCost').textContent = 'Rp ' + shippingCost.toLocaleString('id-ID');
            document.getElementById('totalPayment').textContent = 'Rp ' + totalPayment.toLocaleString('id-ID');
        });
    });

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleBuktiTransfer();
    });

    // Form validation before submit
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Mohon lengkapi semua data yang wajib diisi!');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });
</script>
@endsection
