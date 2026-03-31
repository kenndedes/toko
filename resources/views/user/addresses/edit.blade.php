@extends('layouts.user')

@section('title', 'Edit Alamat')

@section('content')
<div class="container-fluid" style="max-width: 800px;">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('user.addresses.index') }}" class="btn btn-light btn-sm mb-3" style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <h1 class="h3 fw-bold mb-1" style="color: #111827;">Edit Alamat</h1>
        <p class="text-muted small mb-0">Perbarui informasi alamat Anda</p>
    </div>

    <form action="{{ route('user.addresses.update', $address->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4">
                <div class="row g-3">
                    <!-- Label Alamat -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Label Alamat <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach(['Rumah', 'Kantor', 'Kos', 'Apartemen'] as $labelOption)
                                <input type="radio" class="btn-check" name="label" id="label{{ $labelOption }}" value="{{ $labelOption }}" {{ old('label', $address->label) == $labelOption ? 'checked' : '' }}>
                                <label class="btn btn-outline-primary" for="label{{ $labelOption }}" style="border-radius: 10px;">
                                    {{ $labelOption }}
                                </label>
                            @endforeach
                        </div>
                        @error('label')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Nama Penerima -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Penerima <span class="text-danger">*</span></label>
                        <input type="text" name="nama_penerima" class="form-control @error('nama_penerima') is-invalid @enderror" value="{{ old('nama_penerima', $address->nama_penerima) }}" placeholder="Nama lengkap penerima" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('nama_penerima')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" name="nomor_telepon" class="form-control @error('nomor_telepon') is-invalid @enderror" value="{{ old('nomor_telepon', $address->nomor_telepon) }}" placeholder="08xxxxxxxxxx" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('nomor_telepon')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="alamat_lengkap" class="form-control @error('alamat_lengkap') is-invalid @enderror" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW" style="border-radius: 10px; border: 1px solid #E5E7EB;">{{ old('alamat_lengkap', $address->alamat_lengkap) }}</textarea>
                        @error('alamat_lengkap')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Provinsi -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Provinsi <span class="text-danger">*</span></label>
                        <input type="text" name="provinsi" class="form-control @error('provinsi') is-invalid @enderror" value="{{ old('provinsi', $address->provinsi) }}" placeholder="Contoh: Jawa Timur" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('provinsi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Kota -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kota/Kabupaten <span class="text-danger">*</span></label>
                        <input type="text" name="kota" class="form-control @error('kota') is-invalid @enderror" value="{{ old('kota', $address->kota) }}" placeholder="Contoh: Surabaya" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('kota')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Kecamatan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" name="kecamatan" class="form-control @error('kecamatan') is-invalid @enderror" value="{{ old('kecamatan', $address->kecamatan) }}" placeholder="Contoh: Gubeng" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('kecamatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Kode Pos -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Pos <span class="text-danger">*</span></label>
                        <input type="text" name="kode_pos" class="form-control @error('kode_pos') is-invalid @enderror" value="{{ old('kode_pos', $address->kode_pos) }}" placeholder="Contoh: 60281" maxlength="5" style="border-radius: 10px; border: 1px solid #E5E7EB;">
                        @error('kode_pos')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Catatan -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Pengiriman (Opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Rumah cat hijau, sebelah toko kelontong" style="border-radius: 10px; border: 1px solid #E5E7EB;">{{ old('catatan', $address->catatan) }}</textarea>
                    </div>

                    <!-- Set as Primary -->
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_primary" id="is_primary" value="1" {{ old('is_primary', $address->is_primary) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_primary">
                                <strong>Jadikan sebagai alamat utama</strong>
                                <small class="d-block text-muted">Alamat ini akan otomatis terpilih saat checkout</small>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 p-4" style="border-radius: 0 0 16px 16px;">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('user.addresses.index') }}" class="btn btn-light px-4" style="border-radius: 10px;">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4" style="border-radius: 10px;">
                        <i class="bi bi-save me-2"></i>Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .btn-check:checked + .btn-outline-primary {
        background-color: #7B3AED;
        border-color: #7B3AED;
    }
</style>
@endsection
