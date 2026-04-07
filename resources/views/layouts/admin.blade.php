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
            background:
                radial-gradient(circle at top right, rgba(123,58,237,0.05), transparent 25%),
                linear-gradient(180deg, #ffffff 0%, #fbf8ff 100%);
            min-height: 100vh;
        }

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

        .top-nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1rem;
            border-radius: 999px;
            border: 1px solid #E9D5FF;
            background: linear-gradient(135deg, #F8F5FF, #ffffff);
            color: #7B3AED;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 10px 20px rgba(123,58,237,0.08);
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

        .card {
            border: 1px solid rgba(233,213,255,0.9);
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(123,58,237,0.06);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(251,248,255,0.98));
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 40px rgba(123,58,237,0.10);
            border-color: rgba(192,132,252,0.6);
        }

        .card-header {
            background: linear-gradient(135deg, rgba(248,245,255,0.98), rgba(233,213,255,0.75));
            color: var(--text-primary);
            border-radius: 20px 20px 0 0 !important;
            font-weight: 600;
            border-bottom: 1px solid rgba(233,213,255,0.9);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--dark-brown), var(--coffee));
            border-color: transparent;
            box-shadow: 0 10px 24px rgba(123,58,237,0.18);
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--coffee), #5B21B6);
            border-color: transparent;
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: var(--dark-brown);
            border-color: rgba(123,58,237,0.25);
            border-radius: 12px;
            font-weight: 600;
            background: rgba(255,255,255,0.65);
        }

        .btn-outline-primary:hover {
            background: rgba(123,58,237,0.08);
            color: var(--dark-brown);
            border-color: rgba(123,58,237,0.4);
        }

        .btn-light {
            border-radius: 12px;
            font-weight: 600;
            border-color: rgba(233,213,255,0.8);
        }

        .btn-sm {
            border-radius: 10px;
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

        .table {
            --bs-table-striped-bg: rgba(248,245,255,0.65);
        }

        .table th {
            background: linear-gradient(135deg, rgba(233,213,255,0.8), rgba(248,245,255,0.9));
            color: var(--dark-brown);
            font-weight: 700;
            border-bottom: 1px solid rgba(233,213,255,0.9);
        }

        .table > :not(caption) > * > * {
            padding: 0.9rem 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: rgba(248,245,255,0.75);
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

        .nav-pills .nav-link {
            border-radius: 999px;
            font-weight: 700;
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--dark-brown), var(--coffee));
            box-shadow: 0 10px 18px rgba(123,58,237,0.18);
        }

        .modal-content {
            border: 1px solid rgba(233,213,255,0.85);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(123,58,237,0.14);
        }

        .list-group-item {
            background-color: transparent;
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
        <div class="container-fluid px-4 px-lg-5 d-flex flex-wrap align-items-center justify-content-between" style="height: 64px; max-width: 1440px;">
            <!-- Left: brand and toggle -->
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-link p-0 d-md-none text-decoration-none" onclick="toggleSidebar()" aria-label="Toggle sidebar">
                    <i class="bi bi-list fs-3" style="color:#7B3AED;"></i>
                </button>
            </div>

            <!-- Right: profile actions -->
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <div class="d-none d-md-flex align-items-center me-2">
                    <div class="me-2 text-end">
                        <div class="small fw-semibold" style="color: var(--text-primary);">{{ auth()->user()?->name ?? 'Admin' }}</div>
                        <div class="small" style="color: var(--brand-purple);">Admin</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;background:linear-gradient(135deg,#7B3AED,#A78BFA);color:white;box-shadow:0 10px 20px rgba(123,58,237,0.18);">
                        {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="top-nav-ghost">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </nav>
    <!-- Sidebar (shared partial) -->
    @include('partials.sidebar', ['role' => 'admin'])

    <!-- Main Content -->
    <div class="main-content">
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
            <a href="{{ route('admin.messages.index') }}" class="bottom-nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }} text-center text-decoration-none">
                <i class="bi bi-chat-dots fs-4"></i>
                <div class="small">Pesan</div>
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
    @include('partials.sweetalert')
    @stack('scripts')
</body>
</html>
