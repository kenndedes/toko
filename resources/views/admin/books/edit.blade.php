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
                        <div class="mb-3" id="currentImage">
                            @if($book->gambar)
                                <div class="position-relative d-inline-block">
                                    <img src="{{ asset('storage/' . $book->gambar) }}" 
                                         alt="{{ $book->judul }}"
                                         class="rounded shadow-sm"
                                         style="width: 150px; height: 210px; object-fit: cover; border: 1px solid #E5E7EB;">
                                    <div class="badge bg-success position-absolute top-0 start-0 m-2">Current</div>
                                </div>
                            @else
                                <div class="alert alert-info mb-2">Belum ada gambar</div>
                            @endif
                        </div>
                        
                        <!-- Drag & Drop Area -->
                        <div id="drop-area" class="border rounded p-4 text-center mt-2 position-relative" style="border: 2px dashed #D1D5DB !important; background: #F9FAFB; cursor: pointer; transition: all 0.3s ease;">
                            <input type="file" 
                                   name="gambar" 
                                   id="gambar"
                                   class="form-control position-absolute w-100 h-100 opacity-0 @error('gambar') is-invalid @enderror"
                                   style="top: 0; left: 0; z-index: 2; cursor: pointer;"
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   onchange="previewImage(event)">
                            <div class="icon-container mb-2">
                                <i class="bi bi-cloud-arrow-up fs-1" style="color: #9CA3AF;"></i>
                            </div>
                            <p class="mb-1 fw-semibold" style="color: #4B5563;">Drag & Drop gambar di sini atau klik untuk memilih</p>
                            <small class="form-text" style="color: #6B7280;">Format: JPG, PNG, WEBP</small>
                            @error('gambar')
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- New Image Preview -->
                        <div id="imagePreview" class="mt-3 text-center" style="display: none;">
                            <div class="position-relative d-inline-block">
                                <img id="preview" src="" alt="Preview" class="rounded shadow-sm" style="max-width: 200px; max-height: 280px; object-fit: cover; border: 1px solid #E5E7EB;">
                                <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: -10px; right: -10px; border-radius: 50%; width: 30px; height: 30px; padding: 0;" onclick="removePreview()">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                    const dropArea = document.getElementById('drop-area');
                    const fileInput = document.getElementById('gambar');
                    const preview = document.getElementById('preview');
                    const previewContainer = document.getElementById('imagePreview');

                    // Highlight drop area when dragging over it
                    ['dragenter', 'dragover'].forEach(eventName => {
                        dropArea.addEventListener(eventName, highlight, false);
                    });
                    ['dragleave', 'drop'].forEach(eventName => {
                        dropArea.addEventListener(eventName, unhighlight, false);
                    });

                    function highlight(e) {
                        e.preventDefault();
                        dropArea.style.borderColor = '#7B3AED';
                        dropArea.style.backgroundColor = '#F3E8FF';
                    }

                    function unhighlight(e) {
                        e.preventDefault();
                        dropArea.style.borderColor = '#D1D5DB';
                        dropArea.style.backgroundColor = '#F9FAFB';
                    }

                    // Handle dropped files
                    dropArea.addEventListener('drop', handleDrop, false);

                    function handleDrop(e) {
                        const dt = e.dataTransfer;
                        const files = dt.files;

                        if (files.length > 0) {
                            const file = files[0];
                            if (validateFile(file)) {
                                fileInput.files = files; // Assign files to input
                                handleFiles(file); // Preview first file
                            }
                        }
                    }

                    // Handle click/selection via input
                    function previewImage(event) {
                        const file = event.target.files[0];
                        if (file) {
                            if (validateFile(file)) {
                                handleFiles(file);
                            } else {
                                removePreview();
                            }
                        }
                    }
                    
                    function validateFile(file) {
                        const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                        if (!validTypes.includes(file.type)) {
                            alert('Format file tidak didukung! Silakan upload gambar JPG, PNG, atau WEBP. ('+file.name+')');
                            return false;
                        }
                        
                        // Validasi ukuran max 2MB di javascript sebelum di-post ke laravel
                        if (file.size > 2 * 1024 * 1024) {
                            alert('Ukuran file terlalu besar! Maksimal gambar adalah 2MB.');
                            return false;
                        }
                        return true;
                    }

                    function handleFiles(file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            previewContainer.style.display = 'block';
                            dropArea.style.display = 'none'; // Hide drop area when previewing
                        }
                        reader.readAsDataURL(file);
                    }

                    function removePreview() {
                        fileInput.value = ''; // Clear input
                        preview.src = '';
                        previewContainer.style.display = 'none';
                        dropArea.style.display = 'block'; // Show drop area again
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
