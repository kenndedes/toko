<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $book->judul }} - Bookly</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .book-cover {
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: linear-gradient(135deg, #F3E8FF 0%, #E9D5FF 100%);
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>
</head>
<body class="bg-white font-['Inter'] antialiased">
    <nav class="bg-white border-b border-purple-100 fixed w-full top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <div class="flex items-center">
                    <h1 class="text-xl md:text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-purple-400 bg-clip-text text-transparent">Bookly</h1>
                </div>

                <div class="hidden md:flex items-center gap-5">
                    <a href="{{ route('welcome') }}#koleksi" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Koleksi</a>
                    <a href="{{ route('welcome') }}#fitur" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Fitur</a>
                    <a href="{{ route('welcome') }}#contact" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Kontak</a>
                    <div class="relative" id="navSearchWrap">
                        <form action="{{ route('user.catalog') }}" method="GET" class="relative">
                            <input
                                id="navSearchInput"
                                type="text"
                                name="search"
                                placeholder="Cari judul, penulis, penerbit..."
                                class="w-72 rounded-full border border-purple-200 bg-white py-2 pl-10 pr-4 text-sm text-gray-700 outline-none transition-all duration-300 focus:border-purple-400 focus:ring-2 focus:ring-purple-100"
                                autocomplete="off"
                            >
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"></path>
                            </svg>
                        </form>

                        <div id="navSearchDropdown" class="hidden absolute right-0 mt-3 w-[28rem] rounded-2xl border border-purple-100 bg-white p-2 shadow-2xl">
                            <div id="navSearchResults" class="max-h-[420px] overflow-y-auto"></div>
                            <a id="navSearchAllLink" href="{{ route('user.catalog') }}" class="mt-2 block rounded-xl border border-purple-100 px-4 py-2 text-center text-sm font-semibold text-purple-600 transition hover:bg-purple-50">
                                Lihat semua hasil di katalog
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Login</a>
                    <a href="{{ route('register') }}" class="bg-purple-600 text-white hover:bg-purple-700 px-6 py-2.5 rounded-lg font-semibold text-base transition-all duration-300 shadow-sm hover:shadow-md">Daftar</a>
                </div>

                <div class="md:hidden">
                    <button class="text-gray-900 hover:text-purple-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-24 md:pt-28 pb-14 px-4 md:px-6 lg:px-8 bg-gradient-to-br from-purple-50 via-white to-purple-50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            <div class="text-sm text-gray-500 mb-5 md:mb-7 flex items-center gap-2">
                <a href="{{ route('welcome') }}" class="hover:text-purple-600">Beranda</a>
                <span>/</span>
                <a href="{{ route('user.catalog') }}" class="hover:text-purple-600">Katalog</a>
                <span>/</span>
                <span class="text-gray-700">{{ Str::limit($book->judul, 36) }}</span>
            </div>

            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 mb-12">
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-2xl shadow-md p-4 md:p-6 sticky top-28">
                        <div class="book-cover rounded-xl mb-4">
                            @if($book->gambar)
                                <img src="{{ asset('storage/' . $book->gambar) }}" alt="{{ $book->judul }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-purple-500 text-6xl">&#128214;</div>
                            @endif
                        </div>

                        <div class="flex items-center justify-between mb-4 gap-3">
                            <div>
                                @if($book->stok > 10)
                                    <span class="text-xs font-semibold bg-green-100 text-green-700 px-3 py-1 rounded-full">Stok: {{ $book->stok }}</span>
                                @elseif($book->stok > 0)
                                    <span class="text-xs font-semibold bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">Stok: {{ $book->stok }}</span>
                                @else
                                    <span class="text-xs font-semibold bg-red-100 text-red-700 px-3 py-1 rounded-full">Stok Habis</span>
                                @endif
                            </div>
                            <span class="text-2xl font-bold text-purple-600">Rp {{ number_format($book->harga, 0, ',', '.') }}</span>
                        </div>

                        <div class="space-y-3">
                            @if($book->stok > 0)
                                <p class="text-sm text-blue-700 bg-blue-50 rounded-xl p-3">Login dulu untuk membeli buku ini.</p>
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('login') }}" class="text-center bg-purple-600 hover:bg-purple-700 text-white rounded-xl py-2.5 font-semibold">Login</a>
                                    <a href="{{ route('welcome') }}" class="text-center border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-xl py-2.5 font-semibold">Kembali</a>
                                </div>
                            @else
                                <button class="w-full bg-gray-300 text-gray-600 rounded-xl py-3 font-semibold cursor-not-allowed" disabled>Stok Tidak Tersedia</button>
                                <a href="{{ route('welcome') }}" class="block text-center border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-xl py-2.5 font-semibold">Kembali</a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div class="bg-white rounded-2xl shadow-md p-5 md:p-7">
                        <div class="mb-5">
                            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-3">{{ $book->judul }}</h1>
                            <span class="inline-block text-xs font-semibold bg-purple-100 text-purple-700 px-3 py-1 rounded-full">{{ $book->kategori->nama ?? 'Umum' }}</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @if($book->isbn)
                                <div>
                                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">ISBN</p>
                                    <p class="text-sm md:text-base text-gray-900">{{ $book->isbn }}</p>
                                </div>
                            @endif
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Penulis</p>
                                <p class="text-sm md:text-base text-gray-900">{{ $book->penulis }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Penerbit</p>
                                <p class="text-sm md:text-base text-gray-900">{{ $book->penerbit }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Tahun Terbit</p>
                                <p class="text-sm md:text-base text-gray-900">{{ $book->tahun }}</p>
                            </div>
                        </div>

                        @if($book->deskripsi)
                            <hr class="border-gray-200 mb-5">
                            <div>
                                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Deskripsi</p>
                                <p class="text-sm md:text-base text-gray-700 leading-relaxed">{{ $book->deskripsi }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            @if($relatedBooks->count() > 0)
                <section class="bg-white rounded-2xl shadow-md p-5 md:p-7">
                    <div class="mb-6">
                        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-1">Buku Terkait</h2>
                        <p class="text-gray-600">Buku lain yang mungkin Anda suka</p>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 md:gap-6">
                        @foreach($relatedBooks as $related)
                            <div class="group">
                                <a href="{{ route('user.catalog.show', $related->id) }}" class="block">
                                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 h-full overflow-hidden border border-gray-100">
                                        <div class="book-cover relative">
                                            @if($related->gambar)
                                                <img src="{{ asset('storage/' . $related->gambar) }}" alt="{{ $related->judul }}" class="transition-transform duration-500 group-hover:scale-110">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-purple-400 text-5xl">&#128214;</div>
                                            @endif
                                        </div>

                                        <div class="p-3 md:p-4">
                                            <h3 class="font-semibold text-gray-900 text-sm md:text-base mb-1 line-clamp-2 min-h-[2.5rem]">{{ $related->judul }}</h3>
                                            <p class="text-gray-500 text-xs md:text-sm mb-3 truncate">{{ $related->penulis }}</p>
                                            <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                                <span class="text-purple-600 font-bold text-sm">Rp {{ number_format($related->harga, 0, ',', '.') }}</span>
                                                <span class="text-xs font-semibold bg-purple-100 text-purple-700 px-2 py-1 rounded-full">Lihat</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>
</body>
<script>
    (function () {
        const input = document.getElementById('navSearchInput');
        const dropdown = document.getElementById('navSearchDropdown');
        const results = document.getElementById('navSearchResults');
        const wrap = document.getElementById('navSearchWrap');
        const allLink = document.getElementById('navSearchAllLink');

        if (!input || !dropdown || !results || !wrap || !allLink) {
            return;
        }

        let debounceTimer = null;

        function hideDropdown() {
            dropdown.classList.add('hidden');
        }

        function showDropdown() {
            dropdown.classList.remove('hidden');
        }

        function renderEmptyState(label) {
            results.innerHTML = '<div class="rounded-xl border border-purple-100 bg-purple-50 px-4 py-5 text-center text-sm text-gray-600">' + label + '</div>';
        }

        function renderBooks(items) {
            if (!items.length) {
                renderEmptyState('Buku tidak ditemukan, coba kata kunci lain.');
                return;
            }

            results.innerHTML = items.map(function (item) {
                const imageSection = item.gambar
                    ? '<img src="' + item.gambar + '" alt="' + item.judul.replace(/"/g, '&quot;') + '" class="h-full w-full object-cover">'
                    : '<div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-purple-100 to-purple-200"><svg class="h-6 w-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg></div>';

                return '<a href="' + item.url + '" class="group mb-2 flex items-center gap-3 rounded-xl border border-purple-100 bg-white p-3 transition hover:-translate-y-0.5 hover:shadow-md">'
                    + '<div class="h-16 w-12 shrink-0 overflow-hidden rounded-lg">' + imageSection + '</div>'
                    + '<div class="min-w-0 flex-1">'
                    + '<p class="truncate font-semibold text-gray-900 group-hover:text-purple-700">' + item.judul + '</p>'
                    + '<p class="truncate text-xs text-gray-500">' + item.penulis + '</p>'
                    + '<p class="mt-1 text-sm font-bold text-purple-600">Rp ' + item.harga + '</p>'
                    + '</div>'
                    + '</a>';
            }).join('');
        }

        function fetchSuggestions(keyword) {
            const endpoint = '{{ route('search.suggestions') }}?q=' + encodeURIComponent(keyword);

            fetch(endpoint, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(function (response) { return response.json(); })
                .then(function (data) {
                    renderBooks(Array.isArray(data) ? data : []);
                    showDropdown();
                })
                .catch(function () {
                    renderEmptyState('Terjadi kendala saat memuat hasil pencarian.');
                    showDropdown();
                });
        }

        input.addEventListener('input', function () {
            const keyword = input.value.trim();
            allLink.href = '{{ route('user.catalog') }}' + (keyword ? ('?search=' + encodeURIComponent(keyword)) : '');

            if (debounceTimer) {
                clearTimeout(debounceTimer);
            }

            if (keyword.length < 2) {
                if (keyword.length === 0) {
                    hideDropdown();
                } else {
                    renderEmptyState('Ketik minimal 2 huruf untuk mulai mencari.');
                    showDropdown();
                }
                return;
            }

            debounceTimer = setTimeout(function () {
                fetchSuggestions(keyword);
            }, 220);
        });

        document.addEventListener('click', function (event) {
            if (!wrap.contains(event.target)) {
                hideDropdown();
            }
        });

        input.addEventListener('focus', function () {
            if (input.value.trim().length >= 2) {
                fetchSuggestions(input.value.trim());
            }
        });
    })();
</script>
</html>
