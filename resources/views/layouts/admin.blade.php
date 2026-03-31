<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - Bookly</title>
    
    <!-- Fonts -->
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
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Inter', sans-serif;
        }

        /* sidebar styles moved to shared partial */
        
        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        .main-content {
            margin-left: 260px;
            padding: 24px;
            background-color: #ffffff;
            min-height: 100vh;
        }

        .navbar-custom {
            background-color: #F8F5FF;
            box-shadow: 0 1px 3px rgba(123,58,237,0.08);
            border-bottom: 1px solid var(--beige);
        }

        .card {
            border: 1px solid #D7BC9C;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(60,42,33,0.06);
            transition: all 0.3s ease;
            background-color: white;
        }

        .card:hover {
            box-shadow: 0 2px 8px rgba(60,42,33,0.1);
        }

        .card-header {
            background-color: var(--beige);
            color: var(--text-primary);
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            border-bottom: 2px solid var(--beige);
        }

        .btn-primary {
            background-color: var(--dark-brown);
            border-color: var(--dark-brown);
        }

        .btn-primary:hover {
            background-color: var(--coffee);
            border-color: var(--coffee);
        }

        .table th {
            background-color: var(--beige);
            color: var(--dark-brown);
        }

        .badge-pending {
            background-color: #ffc107;
        }

        .badge-confirmed {
            background-color: #28a745;
        }

        .badge-completed {
            background-color: #17a2b8;
        }
    </style>
    {{-- Shared sidebar stylesheet (variables and base styles) --}}
    @include('partials._sidebar-styles')

    <style>
        /* When navbar is fixed, offset content & sidebar so they don't overlap */
        @media (min-width: 768px) {
            .navbar-custom { height: 64px; }
            .sidebar { top: 64px; }
            .main-content { padding-top: 88px; }
        }

        @media (max-width: 767px) {
            /* mobile: nav may be taller; give some breathing room */
            .main-content { padding-top: 72px; }
            .navbar-custom { height: 56px; }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Admin Top Navbar -->
    <nav class="navbar-custom fixed-top">
        <div class="container d-flex flex-wrap align-items-center justify-content-between" style="height: 64px;">
            <!-- Left: brand and toggle -->
            <div class="d-flex align-items-center gap-3">
                
            </div>

            <!-- Right: profile actions -->
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-flex align-items-center">
                    <div class="me-2 text-end">
                        <div class="small fw-semibold" style="color: var(--text-primary);">{{ auth()->user()?->name ?? 'Admin' }}</div>
                        <div class="small" style="color: var(--brand-purple);">Admin</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="btn btn-sm btn-primary">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <!-- Sidebar (shared partial) -->
    @include('partials.sidebar', ['role' => 'admin'])

    <!-- Main Content -->
    <div class="main-content">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Content -->
        @yield('content')
    </div>

    <!-- Bottom Navigation (Mobile Only) - Admin -->
    <nav class="bottom-nav d-md-none">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('admin.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-speedometer2 fs-4"></i>
                <div class="small">Dashboard</div>
            </a>
            <a href="{{ route('categories.index') }}" class="bottom-nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-folder fs-4"></i>
                <div class="small">Kategori</div>
            </a>
            <a href="{{ route('books.index') }}" class="bottom-nav-item {{ request()->routeIs('books.*') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-book fs-4"></i>
                <div class="small">Daftar Buku</div>
            </a>
            <a href="{{ route('admin.users') }}" class="bottom-nav-item {{ request()->routeIs('admin.users') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-people fs-4"></i>
                <div class="small">Pengguna</div>
            </a>
            <a href="{{ route('orders.index') }}" class="bottom-nav-item {{ request()->routeIs('orders.index') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-cart-check fs-4"></i>
                <div class="small">Pesanan</div>
            </a>
        </div>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // same toggle as user layout to open/close the sidebar on mobile
        function toggleSidebar() {
            var s = document.getElementById('sidebar');
            if (s) s.classList.toggle('open');
        }
    </script>
    @stack('scripts')
</body>
</html>
