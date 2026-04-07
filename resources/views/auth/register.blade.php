<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Bookly</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    @if(\App\Services\RecaptchaV2::enabled())
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    @endif
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .bg-dark-brown {
            background-color: #7B3AED;
        }
        .bg-cream {
            background-color: #F8F5FF;
        }
        .bg-beige {
            background-color: #E9D5FF;
        }
        .bg-coffee {
            background-color: #6D28D9;
        }
        .text-dark-brown {
            color: #111827;
        }
        .text-cream {
            color: #F8F5FF;
        }
        .text-coffee {
            color: #7B3AED;
        }
        .border-dark-brown {
            border-color: #7B3AED;
        }
        .border-beige {
            border-color: #E9D5FF;
        }
        .border-coffee {
            border-color: #7B3AED;
        }
        .hover\:bg-coffee:hover {
            background-color: #6D28D9;
        }
        .focus\:border-dark-brown:focus {
            border-color: #7B3AED;
        }
        .focus\:ring-coffee:focus {
            --tw-ring-color: #A78BFA;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 via-white to-purple-50 font-['Inter'] antialiased">
    
    <!-- Navbar -->
    <nav class="bg-white border-b border-purple-100 fixed w-full top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <a href="/" class="text-2xl md:text-3xl font-bold bg-gradient-to-r from-purple-600 to-purple-400 bg-clip-text text-transparent">Bookly</a>
                </div>
                
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Beranda</a>
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-purple-600 transition-colors duration-300 font-medium text-base">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Register Section -->
    <section class="pt-32 pb-24 px-6 lg:px-8 bg-gradient-to-br from-purple-50 via-white to-purple-50 min-h-screen flex items-center">
        <div class="max-w-7xl mx-auto w-full">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">
                
                <!-- Left Column - Illustration & Info -->
                <div class="hidden lg:block space-y-8">
                    <div class="space-y-6">
                        <div class="inline-flex">
                            <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold border border-purple-200">
                                🎉 Bergabung Sekarang
                            </span>
                        </div>
                        <h2 class="text-5xl md:text-6xl font-bold text-gray-900 leading-tight tracking-tight">
                            Belanja Buku
                            <span class="block text-purple-600 mt-2">Jadi Lebih</span>
                            <span class="block mt-2">Mudah</span>
                        </h2>
                        <p class="text-lg text-gray-600 leading-relaxed max-w-md">
                            Daftar sekarang dan nikmati kemudahan berbelanja dengan berbagai keuntungan eksklusif.
                        </p>
                    </div>

                    <!-- Benefits List -->
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Gratis Ongkir</p>
                                <p class="text-sm text-gray-600">Untuk pembelian pertama dan promo spesial</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Poin Reward</p>
                                <p class="text-sm text-gray-600">Kumpulkan poin setiap pembelian untuk diskon</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">Notifikasi Promo</p>
                                <p class="text-sm text-gray-600">Dapatkan info diskon dan flash sale terbaru</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Register Form -->
                <div class="w-full max-w-md mx-auto lg:mx-0 lg:ml-auto">
                    <div class="bg-white rounded-2xl shadow-lg border border-purple-100 p-10">
                        <div class="mb-8">
                            <h3 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h3>
                            <p class="text-gray-600">Lengkapi formulir untuk memulai</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="space-y-5">
                            @csrf

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                                    class="w-full px-4 py-3 border-2 border-purple-200 rounded-xl focus:border-purple-600 focus:ring-2 focus:ring-purple-200 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                    placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                    class="w-full px-4 py-3 border-2 border-purple-200 rounded-xl focus:border-purple-600 focus:ring-2 focus:ring-purple-200 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                    placeholder="nama@email.com">
                                @error('email')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">Password</label>
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                    class="w-full px-4 py-3 border-2 border-purple-200 rounded-xl focus:border-purple-600 focus:ring-2 focus:ring-purple-200 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                    placeholder="Minimal 8 karakter">
                                @error('password')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-semibold text-gray-900 mb-2">Konfirmasi Password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                    class="w-full px-4 py-3 border-2 border-purple-200 rounded-xl focus:border-purple-600 focus:ring-2 focus:ring-purple-200 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                    placeholder="Ulangi password">
                                @error('password_confirmation')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            @if(\App\Services\RecaptchaV2::enabled())
                                <div class="flex justify-center pt-1">
                                    <div class="g-recaptcha" data-sitekey="{{ \App\Services\RecaptchaV2::siteKey() }}"></div>
                                </div>
                                @error('g-recaptcha-response')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            @endif

                            <button type="submit" class="w-full bg-purple-600 text-white hover:bg-purple-700 py-3.5 rounded-xl font-semibold text-base transition-all duration-300 shadow-md hover:shadow-lg hover:scale-[1.02] mt-6">
                                Daftar Sekarang
                            </button>

                            <!-- Login Link -->
                            <div class="text-center pt-4 border-t border-purple-100">
                                <p class="text-gray-600 text-sm">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}" class="text-purple-600 hover:text-purple-700 font-semibold transition-colors ml-1">
                                        Masuk di sini
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>

                    <!-- Back to Home -->
                    <div class="text-center mt-6">
                        <a href="/" class="inline-flex items-center text-gray-600 hover:text-purple-600 text-sm font-medium transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke beranda
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

</body>
</html>
