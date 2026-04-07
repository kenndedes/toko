<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Bookly - Toko Buku Online Terpercaya')</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .bg-dark-brown { background-color: #3C2A21; }
        .bg-cream { background-color: #F8EDE3; }
        .bg-beige { background-color: #D7BC9C; }
        .bg-coffee { background-color: #664229; }
        .text-dark-brown { color: #3C2A21; }
        .text-cream { color: #F8EDE3; }
        .text-beige { color: #D7BC9C; }
        .text-coffee { color: #664229; }
        .border-dark-brown { border-color: #3C2A21; }
        .border-beige { border-color: #D7BC9C; }
        .border-coffee { border-color: #664229; }
        .hover\:bg-coffee:hover { background-color: #6D28D9; }
        .hover\:border-dark-brown:hover { border-color: #7B3AED; }
        .hover\:border-coffee:hover { border-color: #7B3AED; }
    </style>
</head>
<body class="bg-white font-['Inter'] antialiased flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-white border-b border-purple-100 fixed w-full top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}">
                        <h1 class="text-xl md:text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-purple-400 bg-clip-text text-transparent">Bookly</h1>
                    </a>
                </div>
                
                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center gap-5">
                    <a href="{{ route('welcome') }}#koleksi" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Koleksi</a>
                    <a href="{{ route('welcome') }}#contact" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Kontak</a>
                    <div class="relative" id="navSearchWrap">
                        <form action="{{ route('welcome') }}#koleksi" method="GET" class="relative">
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
                            <a id="navSearchAllLink" href="{{ route('welcome') }}" class="mt-2 block rounded-xl border border-purple-100 px-4 py-2 text-center text-sm font-semibold text-purple-600 transition hover:bg-purple-50">
                                Lihat semua hasil
                            </a>
                        </div>
                    </div>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Login</a>
                        <a href="{{ route('register') }}" class="bg-purple-600 text-white hover:bg-purple-700 px-6 py-2.5 rounded-lg font-semibold text-base transition-all duration-300 shadow-sm hover:shadow-md">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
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

    <!-- Main Content -->
    <main class="pt-24 pb-16 flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 border-t border-gray-800 pt-16 pb-8 md:pt-20 md:pb-12 px-4 md:px-6 lg:px-8 mt-auto">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 mb-12 md:mb-16">
                <!-- Brand Info -->
                <div class="col-span-1 md:col-span-2 lg:col-span-1">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-purple-500 to-purple-300 bg-clip-text text-transparent mb-4 md:mb-6">Bookly</h2>
                    <p class="text-gray-400 text-sm md:text-base leading-relaxed mb-6">
                        Toko buku online terpercaya yang menyediakan berbagai macam buku dengan harga terbaik dan pengiriman cepat ke seluruh Indonesia.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-white font-semibold mb-4 md:mb-6 text-base md:text-lg">Jelajahi</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('welcome') }}#koleksi" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Katalog</a></li>
                        <li><a href="{{ route('welcome') }}#contact" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Tentang Kami</a></li>
                        <li><a href="{{ route('welcome') }}#contact" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Kontak</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h3 class="text-white font-semibold mb-4 md:mb-6 text-base md:text-lg">Kategori Populer</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('welcome') }}?search=" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Fiksi & Sastra</a></li>
                        <li><a href="{{ route('welcome') }}?search=" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Pengembangan Diri</a></li>
                        <li><a href="{{ route('welcome') }}?search=" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Bisnis & Ekonomi</a></li>
                        <li><a href="{{ route('welcome') }}?search=" class="text-gray-400 hover:text-purple-400 transition-colors text-sm md:text-base inline-flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Anak & Remaja</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-white font-semibold mb-4 md:mb-6 text-base md:text-lg">Hubungi Kami</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="mt-1 w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <span class="text-gray-400 text-sm leading-relaxed">Jl. Sudirman No. 123, Jakarta Pusat, Indonesia 10220</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <span class="text-gray-400 text-sm">support@bookly.com</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <span class="text-gray-400 text-sm">+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8 md:pt-10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-xs md:text-sm">&copy; {{ date('Y') }} Bookly. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-gray-500 hover:text-purple-400 transition-colors text-sm">Privasi</a>
                    <a href="#" class="text-gray-500 hover:text-purple-400 transition-colors text-sm">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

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
                allLink.href = '{{ route('welcome') }}' + (keyword ? ('?search=' + encodeURIComponent(keyword) + '#koleksi') : '#koleksi');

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
    @stack('scripts')
</body>
</html>
