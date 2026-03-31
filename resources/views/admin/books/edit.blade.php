@extends('layouts.admin')

@section('title', 'Edit Buku')

@section('content')
<!-- Header -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center">
            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="mb-1 fw-bold" style="color: #111827;">Edit Buku</h2>
                <p class="mb-0" style="color: #6B7280;">{{ $book->judul }}</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body p-4">
                <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #111827;">ISBN</label>
                        <input type="text" 
                               name="isbn" 
                               class="form-control @error('isbn') is-invalid @enderror" 
                               value="{{ old('isbn', $book->isbn) }}"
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
                               value="{{ old('judul', $book->judul) }}"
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
                                   value="{{ old('penulis', $book->penulis) }}"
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
                                   value="{{ old('penerbit', $book->penerbit) }}"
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
                                   value="{{ old('tahun', $book->tahun) }}"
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
                                   value="{{ old('harga', $book->harga) }}"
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
                                   value="{{ old('stok', $book->stok) }}"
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
                                        {{ old('kategori_id', $book->kategori_id) == $category->id ? 'selected' : '' }}>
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
                                  rows="4">{{ old('deskripsi', $book->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="color: #111827;">Cover Buku</label>
                        
                        <!-- Current Image -->
                        <div class="mb-2" id="currentImage">
                            @if($book->gambar)
                                <div class="position-relative d-inline-block">
                                    <img src="{{ asset('storage/' . $book->gambar) }}" 
                                         alt="{{ $book->judul }}"
                                         class="rounded"
                                         style="width: 150px; height: 210px; object-fit: cover;">
                                    <div class="badge bg-success position-absolute top-0 start-0 m-2">Current</div>
                                </div>
                            @else
                                <div class="alert alert-info">Belum ada gambar</div>
                            @endif
                        </div>
                        
                        <input type="file" 
                               name="gambar" 
                               id="gambar"
                               class="form-control @error('gambar') is-invalid @enderror"
                               accept="image/jpeg,image/png,image/jpg,image/webp"
                               onchange="previewImage(event)">
                        <small class="form-text" style="color: #6B7280;">Format: JPG, PNG, WEBP. Kosongkan jika tidak ingin mengubah</small>
                        @error('gambar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <!-- New Image Preview -->
                        <div id="imagePreview" class="mt-3" style="display: none;">
                            <div class="position-relative d-inline-block">
                                <img id="preview" src="" alt="Preview" class="rounded" style="width: 150px; height: 210px; object-fit: cover;">
                                <div class="badge bg-primary position-absolute top-0 start-0 m-2">New</div>
                            </div>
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
                        } else {
                            previewContainer.style.display = 'none';
                        }
                    }
                    </script>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Update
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
