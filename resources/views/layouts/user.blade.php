<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Bookly</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">

    <style>
        :root {
            --dark-brown: #7B3AED;
            --cream: #F8F5FF;
            --beige: #E9D5FF;
            --coffee: #6D28D9;
            --text-primary: #111827;
            --text-secondary: #6B7280;
        }

        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at top right, rgba(123,58,237,0.05), transparent 25%),
                linear-gradient(180deg, #ffffff 0%, #fbf8ff 100%);
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', sans-serif;
        }
    </style>

    {{-- Shared sidebar stylesheet (variables and base styles) --}}
    @include('partials._sidebar-styles')

    <style>
        /* User-specific navbar and sidebar offset */
        .navbar-custom {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(123,58,237,0.08);
            border-bottom: 1px solid #E9D5FF;
        }

        .nav-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .nav-brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, #7B3AED 0%, #A78BFA 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 10px 24px rgba(123,58,237,0.18);
            flex-shrink: 0;
        }

        .nav-brand-title {
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            background: linear-gradient(90deg, #7B3AED, #A855F7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-brand-subtitle {
            display: block;
            margin-top: 0.15rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #6B7280;
            text-transform: uppercase;
        }

        .top-nav-link {
            color: #4B5563;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .top-nav-link:hover {
            color: #7B3AED;
        }

        .top-nav-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.55rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(123,58,237,0.18);
            background: rgba(255,255,255,0.82);
            color: #7B3AED;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .top-nav-pill:hover {
            background: rgba(123,58,237,0.08);
            border-color: rgba(123,58,237,0.32);
            color: #6D28D9;
        }

        .top-nav-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            padding: 0.55rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(123,58,237,0.18);
            background: rgba(255,255,255,0.72);
            color: #7B3AED;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .top-nav-ghost:hover {
            background: rgba(123,58,237,0.08);
            border-color: rgba(123,58,237,0.32);
            color: #6D28D9;
        }

        .main-content {
            margin-left: 260px;
            padding: 24px;
            background: transparent;
            min-height: 100vh;
        }

        .main-content-guest {
            margin-left: 0;
        }

        @media (min-width: 768px) {
            .navbar-custom { height: 64px; }
            .sidebar { top: 64px; }
            .main-content { padding-top: 88px; }
        }

        @media (max-width: 767px) {
            .main-content { padding-top: 72px; margin-left: 0; }
            .navbar-custom { height: 56px; }
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            background: rgba(255,255,255,0.92);
            border-top: 1px solid rgba(233,213,255,0.9);
            box-shadow: 0 -10px 30px rgba(123, 58, 237, 0.08);
            z-index: 50;
            backdrop-filter: blur(14px);
        }

        .bottom-nav-item { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            padding: 0.75rem 0.5rem; 
            color: #6B7280; 
            text-decoration: none; 
            transition: all 0.3s; 
        }
        .bottom-nav-item:hover { background-color: #F8F5FF; color: #7B3AED; }
        .bottom-nav-item.active { background: linear-gradient(135deg, rgba(233,213,255,0.95), rgba(248,245,255,0.95)); color: #7B3AED; }

        .card {
            border: 1px solid rgba(233,213,255,0.9);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(123,58,237,0.06);
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(251,248,255,0.98));
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(123,58,237,0.10);
            border-color: rgba(192,132,252,0.6);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(248,245,255,0.98), rgba(233,213,255,0.75));
            border-bottom: 1px solid rgba(233,213,255,0.9);
            border-radius: 20px 20px 0 0 !important;
            font-weight: 700;
        }

        .btn-primary {
            background: linear-gradient(135deg, #7B3AED, #6D28D9);
            border-color: transparent;
            box-shadow: 0 10px 24px rgba(123,58,237,0.18);
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #6D28D9, #5B21B6);
            border-color: transparent;
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: #7B3AED;
            border-color: rgba(123,58,237,0.25);
            border-radius: 12px;
            font-weight: 600;
            background: rgba(255,255,255,0.65);
        }

        .btn-outline-primary:hover {
            background: rgba(123,58,237,0.08);
            color: #7B3AED;
            border-color: rgba(123,58,237,0.4);
        }

        .form-control,
        .form-select,
        .input-group-text {
            border-radius: 12px;
            border-color: #E9D5FF;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #C084FC;
            box-shadow: 0 0 0 0.2rem rgba(192,132,252,0.18);
        }

        .alert {
            border-radius: 16px;
            border: 1px solid rgba(233,213,255,0.9);
            box-shadow: 0 12px 30px rgba(123,58,237,0.06);
        }

        .badge {
            border-radius: 999px;
            padding: 0.45rem 0.75rem;
            font-weight: 700;
        }

        .pagination .page-link {
            border-radius: 12px;
            border-color: #E9D5FF;
            color: #7B3AED;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #7B3AED, #6D28D9);
            border-color: transparent;
        }

        @media (max-width: 768px) { 
            .main-content { padding-bottom: 5rem !important; } 
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar-custom fixed-top">
        <div class="container-fluid px-4 px-lg-5 d-flex align-items-center justify-content-between" style="height: 64px; max-width: 1440px;">
            <!-- Left space for alignment -->
            <div class="d-flex align-items-center gap-3">
            </div>

            <!-- Right: profile actions -->
            <div class="d-flex align-items-center gap-2 gap-md-3">
                @auth
                    @php
                        $cartCount = \App\Models\Keranjang::where('user_id', auth()->id())->sum('jumlah');
                    @endphp
                    <a href="{{ route('user.cart') }}" class="position-relative text-decoration-none me-2" title="Keranjang Belanja">
                        <div class="top-nav-ghost" style="padding: 0.5rem; width: 40px; height: 40px;">
                            <i class="bi bi-cart3 fs-5"></i>
                        </div>
                        @if($cartCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white" style="font-size: 0.65rem; padding: 0.35rem 0.5rem; transform: translate(-30%, -20%) !important;">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                                <span class="visually-hidden">items in cart</span>
                            </span>
                        @endif
                    </a>

                    <div class="d-none d-md-flex align-items-center me-1 me-md-2">
                        <div class="me-2 text-end">
                            <div class="small fw-semibold" style="color: var(--text-primary);">{{ auth()->user()?->name ?? 'User' }}</div>
                            <div class="small" style="color: var(--dark-brown);">User</div>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;box-shadow:0 10px 20px rgba(123,58,237,0.18);">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="top-nav-ghost">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="top-nav-link">Login</a>
                    <a href="{{ route('register') }}" class="top-nav-pill">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Sidebar & Main Content -->
    <div>
        <!-- Sidebar -->
        @auth
            @include('partials.sidebar', ['role' => 'user'])
        @endauth

        <!-- Main Content -->
        <main class="main-content {{ auth()->check() ? '' : 'main-content-guest' }}">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bottom Navigation (Mobile Only) -->
    @auth
        <nav class="bottom-nav d-md-none">
            <div class="d-flex justify-content-around">
                <a href="{{ route('user.dashboard') }}" class="bottom-nav-item">
                    <i class="bi bi-house-door" style="font-size: 1.25rem;"></i>
                    <span style="font-size: 0.75rem;">Home</span>
                </a>
                <a href="{{ route('user.catalog') }}" class="bottom-nav-item">
                    <i class="bi bi-book" style="font-size: 1.25rem;"></i>
                    <span style="font-size: 0.75rem;">Katalog</span>
                </a>
                <a href="{{ route('user.cart') }}" class="bottom-nav-item">
                    <i class="bi bi-cart3" style="font-size: 1.25rem;"></i>
                    <span style="font-size: 0.75rem;">Keranjang</span>
                </a>
                <a href="{{ route('user.orders') }}" class="bottom-nav-item">
                    <i class="bi bi-receipt" style="font-size: 1.25rem;"></i>
                    <span style="font-size: 0.75rem;">Pesanan</span>
                </a>
            </div>
        </nav>
    @endauth

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.sweetalert')
</body>
</html>
