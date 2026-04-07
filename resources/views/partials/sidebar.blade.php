@php
    $role = $role ?? 'user';
    $adminMenu = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'bi bi-speedometer2'],
        ['label' => 'Kategori', 'route' => 'categories.index', 'match' => 'categories.*', 'icon' => 'bi bi-folder'],
        ['label' => 'Daftar Buku', 'route' => 'books.index', 'match' => 'books.*', 'icon' => 'bi bi-book'],
        ['label' => 'Pengguna', 'route' => 'admin.users', 'match' => 'admin.users', 'icon' => 'bi bi-people'],
        ['label' => 'Inbox Pesan', 'route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'bi bi-chat-dots'],
        ['label' => 'Pesanan', 'route' => 'orders.index', 'match' => 'orders.index', 'icon' => 'bi bi-cart-check'],
    ];

    $userMenu = [
        ['label' => 'Dashboard', 'route' => 'user.dashboard', 'match' => 'user.dashboard', 'icon' => 'bi bi-speedometer2'],
        ['label' => 'Katalog', 'route' => 'user.catalog', 'match' => 'user.catalog*', 'icon' => 'bi bi-book'],
        ['label' => 'Keranjang', 'route' => 'user.cart', 'match' => 'user.cart*', 'icon' => 'bi bi-cart'],
        ['label' => 'Pesanan', 'route' => 'user.orders', 'match' => 'user.orders*', 'icon' => 'bi bi-receipt'],
    ];

    $menu = $role === 'admin' ? $adminMenu : $userMenu;
@endphp

<aside class="sidebar" id="sidebar">
    <div class="p-4 brand-area">
        <div class="brand">
            <div class="logo">
                <i class="bi bi-book-half"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold" style="color: var(--text-primary);">Bookly</h5>
                <small style="color: var(--brand-purple);">{{ $role === 'admin' ? 'Admin Panel' : 'Reading Corner' }}</small>
            </div>
        </div>
    </div>

    <div class="px-3">
        <small class="text-uppercase menu-title">Menu Utama</small>
    </div>

    <nav class="nav flex-column mt-2">
        @foreach($menu as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route($item['route']) }}">
                <i class="{{ $item['icon'] }}"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="position-absolute bottom-0 w-100 p-3 sidebar-footer">
        <div class="tips-card mb-3">
           
        
    </div>
</aside>
