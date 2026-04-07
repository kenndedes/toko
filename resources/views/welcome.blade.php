<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bookly - Toko Buku Online Terpercaya</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .bg-dark-brown {
            background-color: #3C2A21;
        }
        .bg-cream {
            background-color: #F8EDE3;
        }
        .bg-beige {
            background-color: #D7BC9C;
        }
        .bg-coffee {
            background-color: #664229;
        }
        .text-dark-brown {
            color: #3C2A21;
        }
        .text-cream {
            color: #F8EDE3;
        }
        .text-beige {
            color: #D7BC9C;
        }
        .text-coffee {
            color: #664229;
        }
        .border-dark-brown {
            border-color: #3C2A21;
        }
        .border-beige {
            border-color: #D7BC9C;
        }
        .border-coffee {
            border-color: #664229;
        }
        .hover\:bg-coffee:hover {
            background-color: #6D28D9;
        }
        .hover\:border-dark-brown:hover {
            border-color: #7B3AED;
        }
        .hover\:border-coffee:hover {
            border-color: #7B3AED;
        }
    </style>
</head>
<body class="bg-white font-['Inter'] antialiased">
    
    <!-- Navbar -->
    <nav class="bg-white border-b border-purple-100 fixed w-full top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 md:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 md:h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <h1 class="text-xl md:text-2xl lg:text-3xl font-bold bg-gradient-to-r from-purple-600 to-purple-400 bg-clip-text text-transparent">Bookly</h1>
                </div>
                
                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center gap-5">
                    <a href="#koleksi" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Koleksi</a>
                    <a href="#contact" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Kontak</a>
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
                            <a id="navSearchAllLink" href="{{ route('welcome') }}#koleksi" class="mt-2 block rounded-xl border border-purple-100 px-4 py-2 text-center text-sm font-semibold text-purple-600 transition hover:bg-purple-50">
                                Lihat semua hasil pencarian
                            </a>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Login</a>
                    <a href="{{ route('register') }}" class="bg-purple-600 text-white hover:bg-purple-700 px-6 py-2.5 rounded-lg font-semibold text-base transition-all duration-300 shadow-sm hover:shadow-md">Daftar</a>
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

    <!-- Hero Section -->
    <section class="pt-24 md:pt-32 pb-16 md:pb-24 px-4 md:px-6 lg:px-8 bg-gradient-to-br from-purple-50 via-white to-purple-50 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto w-full">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 md:gap-16 lg:gap-20 items-center">
                
                <!-- Left Column - Main Content -->
                <div class="space-y-8 max-w-xl">
                    <!-- Badge -->
                    <div class="inline-flex">
                        <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold border border-purple-200">
                            📚 Toko Buku Online Terpercaya
                        </span>
                    </div>

                    <!-- Main Heading -->
                    <div class="space-y-4 md:space-y-6">
                        <h2 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold text-gray-900 leading-[1.15] md:leading-[1.1] tracking-tight">
                            Temukan Dunia
                            <span class="block text-purple-600 mt-1 md:mt-2">dalam Setiap</span>
                            <span class="block mt-1 md:mt-2">Halaman</span>
                        </h2>
                        <p class="text-base md:text-lg lg:text-xl text-gray-600 leading-relaxed font-normal">
                            Toko buku online terpercaya dengan koleksi lengkap dan harga terbaik. 
                            Belanja mudah, pengiriman cepat ke seluruh Indonesia.
                        </p>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-purple-600 text-white hover:bg-purple-700 px-8 md:px-10 py-3 md:py-4 text-sm md:text-base font-semibold rounded-xl transition-all duration-300 shadow-md hover:shadow-lg active:scale-95 sm:hover:scale-[1.02]">
                            Belanja Sekarang
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center bg-transparent text-purple-600 border-2 border-purple-200 hover:border-purple-600 hover:bg-purple-50 px-8 md:px-10 py-3 md:py-4 text-sm md:text-base font-semibold rounded-xl transition-all duration-300">
                            Login
                        </a>
                    </div>

                    <!-- Statistics -->
                    <div class="grid grid-cols-3 gap-3 md:gap-6 pt-4 md:pt-6">
                        <div class="space-y-1">
                            <div class="flex items-center gap-1 md:gap-2 mb-1 md:mb-2">
                                <div class="w-7 h-7 md:w-8 md:h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900">{{ number_format($stats['books']) }}+</p>
                            <p class="text-gray-600 text-xs sm:text-sm font-medium">Buku Tersedia</p>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900">{{ number_format($stats['customers']) }}+</p>
                            <p class="text-gray-600 text-xs sm:text-sm font-medium">Pelanggan Puas</p>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900">{{ number_format($stats['categories']) }}+</p>
                            <p class="text-gray-600 text-xs sm:text-sm font-medium">Kategori</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Illustration -->
                <div class="relative lg:pl-8 hidden md:block">
                    <!-- Reading Corner Illustration -->
                    <div class="relative w-full aspect-square max-w-md lg:max-w-lg mx-auto lg:mx-0 lg:ml-auto">
                        <!-- Background Circle -->
                        <div class="absolute inset-0 bg-purple-100/40 rounded-full"></div>
                        
                        <!-- Main Illustration Container -->
                        <div class="absolute inset-0 flex items-center justify-center p-12">
                            <div class="relative w-full h-full">
                                
                                <!-- Bookshelf with Chair -->
                                <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-4/5">
                                    <!-- Shelf -->
                                    <div class="bg-purple-700 h-3 rounded-sm shadow-lg mb-2"></div>
                                    
                                    <!-- Books on Shelf -->
                                    <div class="flex justify-center items-end space-x-2 mb-8">
                                        <div class="bg-purple-600 w-12 h-32 rounded-t-sm shadow-md"></div>
                                        <div class="bg-purple-500 w-10 h-28 rounded-t-sm shadow-md"></div>
                                        <div class="bg-purple-700 w-14 h-36 rounded-t-sm shadow-md"></div>
                                        <div class="bg-purple-300 w-11 h-30 rounded-t-sm shadow-md"></div>
                                        <div class="bg-purple-600 w-13 h-34 rounded-t-sm shadow-md"></div>
                                    </div>
                                    
                                    <!-- Simple Chair -->
                                    <div class="absolute -bottom-4 left-4">
                                        <!-- Chair Back -->
                                        <div class="bg-purple-500 w-16 h-24 rounded-t-lg shadow-md relative">
                                            <div class="absolute inset-2 bg-purple-200/40 rounded-t-lg"></div>
                                        </div>
                                        <!-- Chair Seat -->
                                        <div class="bg-purple-500 w-20 h-3 -mt-8 rounded shadow-md relative -left-2"></div>
                                        <!-- Chair Legs -->
                                        <div class="flex justify-between w-20 relative -left-2">
                                            <div class="bg-purple-700 w-2 h-8"></div>
                                            <div class="bg-purple-700 w-2 h-8"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Open Book (Center) -->
                                <div class="absolute top-1/3 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                    <div class="relative">
                                        <!-- Book Base -->
                                        <div class="bg-white w-48 h-32 rounded-lg shadow-2xl border-4 border-purple-200">
                                            <!-- Left Page -->
                                            <div class="absolute left-0 top-0 w-1/2 h-full p-4 border-r-2 border-purple-200/50">
                                                <div class="space-y-1">
                                                    <div class="bg-purple-400/30 h-1 w-3/4 rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-full rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-5/6 rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-4/5 rounded"></div>
                                                </div>
                                            </div>
                                            <!-- Right Page -->
                                            <div class="absolute right-0 top-0 w-1/2 h-full p-4">
                                                <div class="space-y-1">
                                                    <div class="bg-purple-400/30 h-1 w-full rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-4/5 rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-5/6 rounded"></div>
                                                    <div class="bg-purple-400/30 h-1 w-3/4 rounded"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Floor Lamp -->
                                <div class="absolute bottom-8 right-4">
                                    <div class="relative">
                                        <!-- Lamp Shade -->
                                        <div class="bg-purple-500 w-12 h-16 rounded-t-full shadow-lg relative overflow-hidden">
                                            <div class="absolute bottom-0 w-full h-2 bg-purple-700"></div>
                                        </div>
                                        <!-- Lamp Neck -->
                                        <div class="bg-purple-700 w-2 h-32 mx-auto"></div>
                                        <!-- Lamp Base -->
                                        <div class="bg-purple-500 w-8 h-2 mx-auto rounded-full shadow-md"></div>
                                        <!-- Light Effect -->
                                        <div class="absolute top-12 left-1/2 transform -translate-x-1/2 w-32 h-40 bg-gradient-to-b from-purple-200/40 to-transparent rounded-full blur-2xl"></div>
                                    </div>
                                </div>

                                <!-- Coffee Cup on Small Table -->
                                <div class="absolute bottom-24 right-12">
                                    <div class="relative">
                                        <!-- Cup -->
                                        <div class="bg-purple-500 w-12 h-14 rounded-b-lg shadow-lg relative">
                                            <!-- Coffee Inside -->
                                            <div class="absolute top-1 left-1 right-1 h-12 bg-purple-700 rounded-b-lg"></div>
                                        </div>
                                        <!-- Handle -->
                                        <div class="absolute -right-2 top-3 w-4 h-6 border-4 border-purple-500 rounded-full border-l-0"></div>
                                        <!-- Steam -->
                                        <div class="absolute -top-6 left-1/2 transform -translate-x-1/2 space-y-1">
                                            <div class="w-1 h-4 bg-purple-200/70 rounded-full blur-sm animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Decorative Elements -->
                                <div class="absolute top-12 left-8 w-6 h-6 bg-purple-300 rounded-full shadow-md"></div>
                                <div class="absolute bottom-32 left-4 w-4 h-4 bg-purple-500 rounded-full shadow-md"></div>
                                <div class="absolute top-20 right-4 w-5 h-5 bg-purple-600 rounded-full shadow-md"></div>
                                
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section id="koleksi" class="py-16 md:py-20 px-4 md:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <x-new-arrivals-section 
                :books="$newBooks" 
                title="{{ $title ?? 'Buku Terbaru' }}" 
                desc="{{ $desc ?? 'Temukan koleksi buku terbaru kami' }}"
                :viewAllLink="route('welcome')"
            />
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="cara-baca" class="py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-gradient-to-br from-purple-50 via-white to-purple-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 md:mb-20">
                <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 md:mb-5 tracking-tight">
                    Cara Berbelanja
                </h3>
                <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed px-4">
                    Belanja buku favorit Anda hanya dalam tiga langkah mudah
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 lg:gap-10">
                <!-- Step 1 -->
                <div class="bg-white p-8 md:p-10 rounded-2xl border border-purple-100 relative hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-8 md:left-10">
                        <span class="bg-purple-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg shadow-lg">1</span>
                    </div>
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6 mt-4">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl md:text-2xl font-bold text-gray-900 mb-3 md:mb-4 tracking-tight">Cari & Pilih Buku</h4>
                    <ul class="space-y-2 text-sm md:text-base text-gray-600 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Jelajahi koleksi berdasarkan kategori</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Lihat detail, harga, dan review</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Tambahkan ke keranjang belanja</span>
                        </li>
                    </ul>
                </div>

                <!-- Step 2 -->
                <div class="bg-white p-8 md:p-10 rounded-2xl border border-purple-100 relative hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-8 md:left-10">
                        <span class="bg-purple-500 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg shadow-lg">2</span>
                    </div>
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6 mt-4">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl md:text-2xl font-bold text-gray-900 mb-3 md:mb-4 tracking-tight">Checkout & Bayar</h4>
                    <ul class="space-y-2 text-sm md:text-base text-gray-600 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Isi alamat pengiriman dengan lengkap</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Pilih metode pembayaran favorit</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Konfirmasi pesanan dan lakukan pembayaran</span>
                        </li>
                    </ul>
                </div>

                <!-- Step 3 -->
                <div class="bg-white p-8 md:p-10 rounded-2xl border border-purple-100 relative hover:shadow-lg transition-all duration-300">
                    <div class="absolute -top-4 left-8 md:left-10">
                        <span class="bg-purple-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg shadow-lg">3</span>
                    </div>
                    <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-6 mt-4">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl md:text-2xl font-bold text-gray-900 mb-3 md:mb-4 tracking-tight">Terima Pesanan</h4>
                    <ul class="space-y-2 text-sm md:text-base text-gray-600 leading-relaxed">
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Pesanan dikemas dengan rapi dan aman</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Lacak status pengiriman secara real-time</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-purple-600 mt-1">•</span>
                            <span>Buku sampai dengan kondisi sempurna</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-gradient-to-r from-purple-600 to-purple-700">
        <div class="max-w-4xl mx-auto text-center">
            <h3 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-5 md:mb-6 tracking-tight leading-tight">
                Siap Berbelanja Buku Favorit?
            </h3>
            <p class="text-base md:text-lg lg:text-xl text-white/90 mb-8 md:mb-10 leading-relaxed max-w-2xl mx-auto px-4">
                Bergabunglah dengan ribuan pelanggan setia dan dapatkan buku impian Anda hari ini
            </p>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-white text-purple-600 hover:bg-purple-50 px-10 md:px-12 py-4 md:py-5 text-base md:text-lg font-bold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl active:scale-95 sm:hover:scale-105">
                Belanja Sekarang
                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 md:py-24 px-4 md:px-6 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12 md:mb-16">
                <h3 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 tracking-tight">Hubungi Tim Bookly</h3>
                <p class="text-base md:text-lg text-gray-600 max-w-2xl mx-auto">Punya pertanyaan atau butuh bantuan? Kirim pesan langsung lewat form ini.</p>
            </div>

            @if (session('success'))
                <div class="max-w-3xl mx-auto mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="max-w-3xl mx-auto mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-700">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 md:gap-10">
                <div class="lg:col-span-2 bg-gradient-to-br from-purple-50 to-white border border-purple-100 rounded-2xl p-6 md:p-8">
                    <h4 class="text-2xl font-bold text-gray-900 mb-4">Kontak Cepat</h4>
                    <div class="space-y-4 text-gray-700">
                        <p><span class="font-semibold">Email:</span> info@bookly.com</p>
                        <p><span class="font-semibold">Telepon:</span> (021) 1234-5678</p>
                        <p><span class="font-semibold">Jam Operasional:</span> Senin - Sabtu, 08:00 - 21:00</p>
                    </div>
                    <div class="mt-6 p-4 rounded-xl bg-white border border-purple-100">
                        <p class="text-sm text-gray-600">Rata-rata respon tim support</p>
                        <p class="text-2xl font-bold text-purple-600">&lt; 2 Jam</p>
                    </div>
                </div>

                <form action="{{ route('contact.messages.store') }}" method="POST" class="lg:col-span-3 bg-white border border-purple-100 rounded-2xl p-6 md:p-8 shadow-sm">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subjek</label>
                        <input type="text" name="subject" value="{{ old('subject') }}" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                        <textarea name="message" rows="5" class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center bg-purple-600 text-white hover:bg-purple-700 px-8 py-3 rounded-lg font-semibold transition-all duration-300 shadow-sm hover:shadow-md">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 py-12 md:py-16 px-4 md:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8 md:gap-10 mb-10 md:mb-12">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <h2 class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-purple-400 to-purple-300 bg-clip-text text-transparent mb-4 md:mb-5">Bookly</h2>
                    <p class="text-gray-400 leading-relaxed max-w-md text-sm md:text-base mb-4 md:mb-6">
                        Toko buku online terpercaya dengan koleksi lengkap, harga terbaik, dan pengiriman cepat ke seluruh Indonesia.
                    </p>
                </div>

                <!-- Produk -->
                <div>
                    <h5 class="font-semibold text-purple-400 mb-4 md:mb-5 text-xs md:text-sm uppercase tracking-wider">Produk</h5>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Koleksi Buku</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Kategori</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Best Seller</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Buku Baru</a></li>
                    </ul>
                </div>

                <!-- Perusahaan -->
                <div>
                    <h5 class="font-semibold text-purple-400 mb-5 text-sm uppercase tracking-wider">Perusahaan</h5>
                    <ul class="space-y-3">
                        <li><a href="#tentang" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Karir</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Blog</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-purple-400 transition-colors text-base">Partnership</a></li>
                    </ul>
                </div>

                <!-- Bantuan -->
                <div>
                    <h5 class="font-semibold text-purple-400 mb-5 text-sm uppercase tracking-wider">Bantuan</h5>
                    <ul class="space-y-3 text-gray-400 text-base mb-4">
                        <li><a href="#" class="hover:text-purple-400 transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition-colors">Panduan</a></li>
                        <li><a href="#contact" class="hover:text-purple-400 transition-colors">Kontak</a></li>
                    </ul>
                    <div class="space-y-2 text-gray-400 text-sm">
                        <p>info@bookly.com</p>
                        <p>(021) 1234-5678</p>
                    </div>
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
                allLink.href = '{{ route('welcome') }}' + (keyword ? ('?search=' + encodeURIComponent(keyword)) : '') + '#koleksi';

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
</body>
</html>

