@extends('layouts.admin')

@section('title', 'Tambah Buku')

@section('content')
<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center">
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">Tambah Buku Baru</h2>
                <p class="mb-0" style="color: #6B7280;">Lengkapi form untuk menambah buku</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #111827;">ISBN</label>
                        <input type="text" 
                               name="isbn" 
                               class="form-control @error('isbn') is-invalid @enderror" 
                               value="{{ old('isbn') }}"
                               placeholder="Opsional">
                        @error('isbn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #111827;">Judul Buku</label>
                        <input type="text" 
                               name="judul" 
                               class="form-control @error('judul') is-invalid @enderror" 
                               value="{{ old('judul') }}"
                               required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="color: #111827;">Penulis</label>
                            <input type="text" 
                                   name="penulis" 
                                   class="form-control @error('penulis') is-invalid @enderror" 
                                   value="{{ old('penulis') }}"
                                   required>
                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold" style="color: #111827;">Penerbit</label>
                            <input type="text" 
                                   name="penerbit" 
                                   class="form-control @error('penerbit') is-invalid @enderror" 
                                   value="{{ old('penerbit') }}"
                                   required>
                            @error('penerbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold" style="color: #111827;">Tahun Terbit</label>
                            <input type="number" 
                                   name="tahun" 
                                   class="form-control @error('tahun') is-invalid @enderror" 
                                   value="{{ old('tahun') }}"
                                   min="1900"
                                   max="{{ date('Y') }}"
                                   required>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold" style="color: #111827;">Harga</label>
                            <input type="number" 
                                   name="harga" 
                                   class="form-control @error('harga') is-invalid @enderror" 
                                   value="{{ old('harga') }}"
                                   min="0"
                                   required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold" style="color: #111827;">Stok</label>
                            <input type="number" 
                                   name="stok" 
                                   class="form-control @error('stok') is-invalid @enderror" 
                                   value="{{ old('stok') }}"
                                   min="0"
                                   required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #111827;">Kategori</label>
                        <select name="kategori_id" 
                                class="form-select @error('kategori_id') is-invalid @enderror" 
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('kategori_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #111827;">Deskripsi</label>
                        <textarea name="deskripsi" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="4">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="color: #111827;">Cover Buku</label>
                        <input type="file" 
                               name="gambar" 
                               id="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               onchange="previewImage(event)">
                        <small class="form-text" style="color: #6B7280;">Format: JPG, PNG, WEBP</small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- Image Preview -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <img id="preview" src="" alt="Preview" class="rounded" style="max-width: 200px; max-height: 280px; object-fit: cover;">
                        </div>
                    </div>

                    <script>
                    function previewImage(event) {
                        const preview = document.getElementById('preview');
                        const previewContainer = document.getElementById('imagePreview');
                        const file = event.target.files[0];
                        
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                preview.src = e.target.result;
                                previewContainer.style.display = 'block';
                            }
                            reader.readAsDataURL(file);
                        }
                    }
                    </script>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan
                        </button>
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
