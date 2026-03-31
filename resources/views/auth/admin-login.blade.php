<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Bookly</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.4.19/dist/full.min.css" rel="stylesheet" type="text/css" />
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', sans-serif;
        }
        .bg-dark-brown { background-color: #3C2A21; }
        .bg-cream { background-color: #F8EDE3; }
        .bg-beige { background-color: #D7BC9C; }
        .text-dark-brown { color: #3C2A21; }
        .text-coffee { color: #664229; }
        .text-beige { color: #D7BC9C; }
        .border-beige { border-color: #D7BC9C; }
        .hover-beige:hover { background-color: #D7BC9C; }
    </style>
</head>
<body class="bg-cream">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full">
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="inline-block bg-dark-brown text-white px-4 py-2 rounded-full text-sm font-medium mb-4">
                        🔐 Admin Panel
                    </div>
                    <h2 class="text-3xl font-bold text-dark-brown mb-2">Login Administrator</h2>
                    <p class="text-coffee">Akses khusus untuk admin Bookly</p>
                </div>

                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-coffee mb-2">Email Administrator</label>
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                            autocomplete="username"
                            class="w-full px-4 py-3 bg-cream border-2 border-beige rounded-lg focus:outline-none focus:border-dark-brown transition-colors"
                            placeholder="admin@gmail.com">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-coffee mb-2">Password</label>
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            required 
                            autocomplete="current-password"
                            class="w-full px-4 py-3 bg-cream border-2 border-beige rounded-lg focus:outline-none focus:border-dark-brown transition-colors"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center mb-6">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                            class="h-4 w-4 text-dark-brown focus:ring-dark-brown border-beige rounded">
                        <label for="remember_me" class="ml-2 block text-sm text-coffee">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit"
                        class="w-full bg-dark-brown text-white py-3 rounded-lg font-semibold hover-beige transition-all duration-300 transform hover:scale-105">
                        Masuk ke Dashboard
                    </button>
                </form>

                <!-- Back to Home -->
                <div class="mt-6 text-center">
                    <a href="{{ route('welcome') }}" class="text-coffee hover:text-dark-brown text-sm font-medium">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>

            <!-- Security Notice -->
            <div class="mt-6 text-center">
                <p class="text-sm text-coffee">
                    🔒 Halaman ini hanya untuk administrator. <br>
                    Pengguna umum silakan <a href="{{ route('login') }}" class="text-dark-brown font-semibold hover:underline">login di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
