<header class="site-header" id="mainNavbar">
    <div class="header-inner">
        <!-- Brand Mark (Pojok Kiri) -->
        <a href="{{ url('/') }}" class="brand-mark" id="navLogo">
            <img src="{{ asset('images/logo-67garage.png') }}" alt="67 Garage">
            <div class="brand-text">
                <span class="brand-title">67 GARAGE</span>
                <span class="brand-sub">Workshop &amp; Roadside Service</span>
            </div>
        </a>

        <!-- Center Nav Links (Desktop) -->
        <nav class="header-nav" id="navMenu">
            <a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Beranda</a>
            <a href="{{ url('/#promo') }}" class="nav-link" style="color:var(--accent);font-weight:700;">Promo</a>
            <a href="{{ url('/#layanan') }}" class="nav-link">Layanan</a>
            <a href="{{ url('/#itinerary') }}" class="nav-link">Prosedur Kerja</a>
            <a href="{{ url('/#galeri') }}" class="nav-link">Dokumentasi Pit</a>
            <a href="{{ url('/#lokasi') }}" class="nav-link">Lokasi Bengkel</a>
        </nav>

        <!-- Actions (Pojok Kanan) -->
        <div class="header-actions">
            {{-- Tombol Darurat --}}
            <a href="{{ route('booking.emergency') }}" class="header-emergency-call" id="btnEmergencyNav" title="Panggil Montir Darurat">
                <i class="fas fa-phone-volume"></i>
                <span class="lbl-text">Panggil Montir Darurat</span>
            </a>

            {{-- Tombol Booking Servis (Desktop / Tablet) --}}
            <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm nav-booking-btn" id="navBookingBtn">
                Booking Servis
            </a>

            {{-- Login / Logout --}}
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm nav-auth-btn" id="navLoginBtn">
                    Masuk
                </a>
            @else
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('profile') }}" class="btn btn-outline btn-sm nav-auth-btn" id="navUserBtn" title="Profil Akun & Riwayat">
                    <i class="fas fa-user-circle"></i>
                    <span>{{ Str::limit(Auth::user()->name, 12) }}</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" style="display:inline-flex;margin:0;" class="nav-logout-form">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" style="background:#0A0A0A;color:#FFFFFF;border:2px solid #0A0A0A;" title="Keluar / Logout" id="navLogoutBtn">
                        Keluar
                    </button>
                </form>
            @endguest

            {{-- Mobile Hamburger Button --}}
            <button class="mobile-nav-toggle" id="hamburgerBtn" aria-label="Buka Menu" aria-expanded="false" type="button">
                <span class="bar-line"></span>
                <span class="bar-line"></span>
                <span class="bar-line"></span>
            </button>
        </div>
    </div>
</header>
<div class="header-spacer" id="headerSpacer"></div>

{{-- ========================================================
     OFF-CANVAS MOBILE NAVIGATION DRAWER
     Sliding drawer with 67 Garage brutalist workshop styling
     ======================================================== --}}
<div class="mobile-sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

<aside class="mobile-sidebar" id="mobileSidebar" role="dialog" aria-modal="true" aria-label="Menu Navigasi Mobile">
    <div class="mobile-sidebar-header">
        <div class="mobile-brand">
            <img src="{{ asset('images/logo-67garage.png') }}" alt="67 Garage" class="mobile-brand-logo">
            <div class="mobile-brand-text">
                <div class="mobile-brand-name">67 GARAGE</div>
                <div class="mobile-brand-tag">PIT &amp; WORKSHOP SURABAYA</div>
            </div>
        </div>
        <button type="button" class="mobile-sidebar-close" id="sidebarClose" aria-label="Tutup Menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    {{-- Workshop Live Status Tag --}}
    <div class="mobile-status-strip">
        <span class="pulse-indicator"></span>
        <span>PIT UTAMA SIAGA • LAYANAN DARURAT 24 JAM</span>
    </div>

    {{-- Main Mobile Navigation Links --}}
    <nav class="mobile-sidebar-nav">
        <div class="mobile-nav-group-label">DAFTAR MENU</div>

        <a href="{{ url('/') }}" class="mobile-nav-link {{ request()->is('/') ? 'active' : '' }}">
            <span class="nav-index">01</span>
            <span class="nav-title">Beranda Utama</span>
            <i class="fas fa-arrow-right nav-arrow"></i>
        </a>

        <a href="{{ url('/#promo') }}" class="mobile-nav-link link-promo">
            <span class="nav-index">02</span>
            <span class="nav-title">Voucher &amp; Promo</span>
            <span class="nav-chip">HEMAT</span>
        </a>

        <a href="{{ url('/#layanan') }}" class="mobile-nav-link">
            <span class="nav-index">03</span>
            <span class="nav-title">Kapabilitas Layanan</span>
            <i class="fas fa-arrow-right nav-arrow"></i>
        </a>

        <a href="{{ url('/#itinerary') }}" class="mobile-nav-link">
            <span class="nav-index">04</span>
            <span class="nav-title">Prosedur Standar Pit</span>
            <i class="fas fa-arrow-right nav-arrow"></i>
        </a>

        <a href="{{ url('/#galeri') }}" class="mobile-nav-link">
            <span class="nav-index">05</span>
            <span class="nav-title">Dokumentasi Pit</span>
            <i class="fas fa-arrow-right nav-arrow"></i>
        </a>

        <a href="{{ url('/#lokasi') }}" class="mobile-nav-link">
            <span class="nav-index">06</span>
            <span class="nav-title">Lokasi &amp; Jam Buka</span>
            <i class="fas fa-arrow-right nav-arrow"></i>
        </a>
    </nav>

    {{-- Quick Action CTA Buttons --}}
    <div class="mobile-sidebar-actions">
        <a href="{{ route('booking.emergency') }}" class="btn btn-emergency btn-block mobile-action-btn">
            <i class="fas fa-bolt"></i> Panggil Montir Darurat
        </a>
        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-block mobile-action-btn">
            <i class="fas fa-calendar-check"></i> Booking Servis Pit
        </a>
    </div>

    {{-- User Account or Auth Box --}}
    <div class="mobile-sidebar-account">
        @auth
            <div class="mobile-user-card">
                <div class="user-avatar-badge">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">{{ Auth::user()->role === 'admin' ? 'Administrator' : 'Pelanggan Terdaftar' }}</div>
                </div>
            </div>
            <div class="user-actions-row">
                <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('profile') }}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">
                    <i class="fas {{ Auth::user()->isAdmin() ? 'fa-th-large' : 'fa-user' }}"></i> {{ Auth::user()->isAdmin() ? 'Dashboard Admin' : 'Profil' }}
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;flex:1;">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%;color:var(--accent-red);border-color:var(--accent-red);justify-content:center;">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </button>
                </form>
            </div>
        @else
            <div class="mobile-guest-row">
                <a href="{{ route('login') }}" class="btn btn-outline btn-block">
                    <i class="fas fa-sign-in-alt"></i> Masuk Akun
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Daftar Baru
                </a>
            </div>
        @endauth
    </div>

    {{-- Direct Emergency Call Strip --}}
    <div class="mobile-hotline-strip">
        <div class="hotline-label">HOTLINE MEKANIK SIAGA:</div>
        <a href="tel:081297306767" class="hotline-phone">
            <i class="fas fa-phone-alt"></i> 0812-9730-6767
        </a>
    </div>

    {{-- PWA Install in Drawer --}}
    <div class="mobile-pwa-drawer-box" id="pwaDrawerBox" style="display:none;">
        <button type="button" class="btn btn-outline btn-block" id="pwaDrawerInstallBtn">
            <i class="fas fa-download"></i> Pasang Aplikasi 67 Garage
        </button>
    </div>
</aside>

