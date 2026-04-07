<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Bookly</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-white via-purple-50 to-white min-h-screen" style="font-family: Inter, sans-serif;">
    <header class="border-b border-purple-100 bg-white/90 backdrop-blur-sm sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('welcome') }}" class="text-2xl font-extrabold bg-gradient-to-r from-purple-700 to-purple-500 bg-clip-text text-transparent">Bookly</a>
            <div class="flex items-center gap-3">
                <a href="{{ route('user.catalog') }}" class="px-4 py-2 rounded-lg border border-purple-200 text-purple-700 font-semibold hover:bg-purple-50 transition">Katalog</a>
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">Login</a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-12 md:py-16">
        <section class="grid lg:grid-cols-2 gap-8 md:gap-10 items-center mb-12">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-sm font-semibold">About Bookly</span>
                <h1 class="mt-4 text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">Toko Buku Online yang Mengutamakan Pengalaman Baca</h1>
                <p class="mt-4 text-lg text-gray-600 leading-relaxed">
                    Bookly hadir untuk memudahkan siapa saja menemukan buku favorit dengan cepat, aman, dan nyaman.
                    Kami menggabungkan koleksi buku berkualitas, alur belanja sederhana, dan dukungan pelanggan responsif.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">Mulai Belanja</a>
                    <a href="{{ route('welcome') }}#contact" class="px-5 py-3 rounded-xl border border-purple-200 text-purple-700 font-semibold hover:bg-purple-50 transition">Hubungi Kami</a>
                </div>
            </div>
            <div class="bg-white border border-purple-100 rounded-3xl p-6 shadow-lg">
                <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1200&q=80" alt="Rak buku di perpustakaan" class="w-full h-72 object-cover rounded-2xl">
                <p class="mt-3 text-sm text-gray-500">Foto dari Unsplash (lisensi bebas pakai).</p>
            </div>
        </section>

        <section class="grid md:grid-cols-3 gap-4 md:gap-6 mb-12">
            <article class="bg-white border border-purple-100 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Visi</h2>
                <p class="text-gray-600">Menjadi platform bookstore digital terpercaya di Indonesia untuk semua kalangan pembaca.</p>
            </article>
            <article class="bg-white border border-purple-100 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Misi</h2>
                <p class="text-gray-600">Menyediakan akses buku yang mudah, harga bersahabat, dan layanan pembelian yang transparan.</p>
            </article>
            <article class="bg-white border border-purple-100 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Nilai</h2>
                <p class="text-gray-600">Kecepatan, kejujuran, dan kepuasan pelanggan adalah fondasi setiap layanan kami.</p>
            </article>
        </section>

        <section class="bg-white border border-purple-100 rounded-3xl p-6 md:p-8 shadow-sm">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Kenapa Memilih Bookly?</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                    <h3 class="font-bold text-gray-900 mb-1">Koleksi Terkurasi</h3>
                    <p class="text-gray-600">Kategori lengkap dari fiksi hingga referensi akademik dengan update rutin.</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                    <h3 class="font-bold text-gray-900 mb-1">Checkout Fleksibel</h3>
                    <p class="text-gray-600">Mendukung transfer bank, e-wallet, dan COD untuk kebutuhan pembeli yang berbeda.</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                    <h3 class="font-bold text-gray-900 mb-1">Dukungan Cepat</h3>
                    <p class="text-gray-600">Tim admin siap membantu pertanyaan produk, pesanan, dan kendala pembayaran.</p>
                </div>
                <div class="p-4 rounded-xl bg-purple-50 border border-purple-100">
                    <h3 class="font-bold text-gray-900 mb-1">Pengiriman Aman</h3>
                    <p class="text-gray-600">Proses pengepakan rapi dan pelacakan pesanan agar buku sampai dengan baik.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
