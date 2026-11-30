<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Admin Panel') — 67 Garage</title>

    <!-- PWA Primary Meta Tags -->
    <meta name="theme-color" content="#0A0A0A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="67 Garage Admin">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/icon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @yield('styles')
</head>
<body class="admin-body">

{{-- Mobile Drawer Backdrop Overlay --}}
<div class="admin-drawer-overlay mobile-only" id="adminDrawerOverlay" onclick="closeAdminDrawer()"></div>

<div class="admin-layout">

    {{-- SIDEBAR: Desktop Persistent Left Bar + Mobile Off-Canvas Drawer --}}
    <aside class="admin-sidebar" id="adminSidebar">

        {{-- Brand --}}
        <div class="sidebar-brand">
            <div class="sidebar-brand-left">
                <img src="{{ asset('images/logo-67garage.png') }}" alt="67 Garage">
                <div class="sidebar-brand-text">
                    <div class="brand-name">67 GARAGE</div>
                    <div class="brand-sub">Admin Panel</div>
                </div>
            </div>
            {{-- Mobile Close Button --}}
            <button type="button" class="sidebar-close-btn mobile-only" id="sidebarCloseBtn" aria-label="Tutup Menu" onclick="closeAdminDrawer()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Navigation Links --}}
        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               id="navDashboard">
                <i class="fas fa-th-large"></i> <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}"
               id="navBooking">
                <i class="fas fa-calendar-check"></i> <span>Data Booking</span>
            </a>

            <a href="{{ route('admin.services.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}"
               id="navServices">
                <i class="fas fa-wrench"></i> <span>Paket Servis</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}"
               id="navProducts">
                <i class="fas fa-boxes"></i> <span>Inventaris &amp; Omset</span>
            </a>

            <div class="sidebar-section-label">Pemasaran &amp; Media</div>

            <a href="{{ route('admin.vouchers.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.vouchers*', 'admin.promo*') ? 'active' : '' }}"
               id="navPromoVouchers">
                <i class="fas fa-tags"></i> <span>Promo &amp; Voucher</span>
            </a>

            <a href="{{ route('admin.gallery') }}"
               class="sidebar-link {{ request()->routeIs('admin.gallery*', 'admin.banners*', 'admin.capabilities*', 'admin.hero*') ? 'active' : '' }}"
               id="navMedia">
                <i class="fas fa-camera"></i> <span>Galeri &amp; Media</span>
            </a>

            <div class="sidebar-section-label">Sistem &amp; Akun</div>

            <a href="{{ route('admin.users') }}"
               class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}"
               id="navUsers">
                <i class="fas fa-users"></i> <span>Manajemen Pengguna</span>
            </a>

            <a href="{{ route('admin.profile') }}"
               class="sidebar-link {{ request()->routeIs('admin.profile*') ? 'active' : '' }}"
               id="navProfile">
                <i class="fas fa-user-cog"></i> <span>Profil Admin</span>
            </a>
        </nav>

        {{-- Mobile Drawer Footer (User Info & Logout) --}}
        <div class="sidebar-mobile-account mobile-only">
            <div class="sidebar-user-pill">
                <i class="fas fa-user-shield" style="color:var(--accent);"></i>
                <div style="line-height:1.2;">
                    <div style="font-weight:700;font-size:13px;color:#fff;">{{ auth()->check() ? auth()->user()->name : 'Administrator' }}</div>
                    <div style="font-size:11px;color:#a39e93;">Admin Bengkel</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout Sistem
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="admin-main">

        {{-- Topbar --}}
        <header class="admin-topbar">
            <div class="topbar-left">
                {{-- Mobile Hamburger Toggle Button --}}
                <button type="button" class="admin-menu-toggle mobile-only" id="adminMenuToggle" aria-label="Buka Menu Admin" onclick="openAdminDrawer()">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="topbar-right">
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="topbar-btn danger" id="topbarLogout" title="Logout dari sistem">
                        <i class="fas fa-sign-out-alt"></i> <span class="desktop-only">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="admin-flash-wrap">
            @if(session('success'))
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="admin-content">
            @yield('content')
        </main>

    </div>

</div>

{{-- Mobile Bottom Navigation Bar (PWA Style - Quick 1-Tap Access) --}}
<nav class="admin-bottom-nav mobile-only" aria-label="Navigasi Cepat Admin">
    <a href="{{ route('admin.dashboard') }}"
       class="admin-bottom-tab {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-th-large"></i>
        <span>Dashboard</span>
    </a>
    <a href="{{ route('admin.bookings.index') }}"
       class="admin-bottom-tab {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
        <i class="fas fa-calendar-check"></i>
        <span>Booking</span>
    </a>
    <a href="{{ route('admin.products.index') }}"
       class="admin-bottom-tab {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
        <i class="fas fa-boxes"></i>
        <span>Inventaris</span>
    </a>
    <a href="{{ route('admin.users') }}"
       class="admin-bottom-tab {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <i class="fas fa-users"></i>
        <span>Pengguna</span>
    </a>
    <button type="button" class="admin-bottom-tab" id="adminBottomMenuBtn" onclick="openAdminDrawer()">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>
</nav>

<script>
    // Responsive Off-Canvas Drawer Logic
    function openAdminDrawer() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminDrawerOverlay');
        if (sidebar) sidebar.classList.add('open');
        if (overlay) overlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeAdminDrawer() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('adminDrawerOverlay');
        if (sidebar) sidebar.classList.remove('open');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    window.openAdminDrawer = openAdminDrawer;
    window.closeAdminDrawer = closeAdminDrawer;

    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('adminMenuToggle');
        const closeBtn = document.getElementById('sidebarCloseBtn');
        const bottomMenuBtn = document.getElementById('adminBottomMenuBtn');
        const overlay = document.getElementById('adminDrawerOverlay');

        if (toggleBtn) toggleBtn.addEventListener('click', openAdminDrawer);
        if (bottomMenuBtn) bottomMenuBtn.addEventListener('click', openAdminDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeAdminDrawer);
        if (overlay) overlay.addEventListener('click', closeAdminDrawer);

        // Close on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeAdminDrawer();
        });
    });
</script>

@yield('scripts')

</body>
</html>
