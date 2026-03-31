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
            background-color: #ffffff;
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
            background-color: #F8F5FF;
            box-shadow: 0 1px 3px rgba(123,58,237,0.08);
            border-bottom: 1px solid var(--beige);
        }

        .main-content {
            margin-left: 260px;
            padding: 24px;
            background-color: #ffffff;
            min-h-screen;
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
            background-color: #ffffff;
            border-top: 1px solid #E9D5FF;
            box-shadow: 0 -2px 10px rgba(123, 58, 237, 0.08);
            z-index: 50;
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
        .bottom-nav-item.active { background-color: #E9D5FF; color: #7B3AED; }

        @media (max-width: 768px) { 
            .main-content { padding-bottom: 5rem !important; } 
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar-custom fixed-top">
        <div class="container d-flex align-items-center justify-content-between" style="height: 64px;">
            <!-- Left: brand -->
            <div class="d-flex align-items-center gap-3">
                
            </div>

            <!-- Right: profile actions -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-flex align-items-center">
                    <div class="me-2 text-end">
                        <div class="small fw-semibold" style="color: var(--text-primary);">{{ auth()->user()?->name ?? 'User' }}</div>
                        <div class="small" style="color: var(--dark-brown);">User</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="btn btn-sm btn-primary">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar & Main Content -->
    <div>
        <!-- Sidebar -->
        @include('partials.sidebar', ['role' => 'user'])

        <!-- Main Content -->
        <main class="main-content">
            <div class="container-fluid">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>http://127.0.0.1:8000/user/orders

    <!-- Bottom Navigation (Mobile Only) -->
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
