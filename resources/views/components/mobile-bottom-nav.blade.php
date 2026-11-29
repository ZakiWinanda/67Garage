{{-- ========================================================
     PWA MOBILE BOTTOM NAVIGATION BAR
     Docked to bottom on mobile viewport (< 769px)
     ======================================================== --}}
<nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Navigasi Bawah">
    <div class="bottom-nav-inner">

        {{-- 1. Beranda --}}
        <a href="{{ url('/') }}" class="bottom-nav-item {{ request()->is('/') && !request()->has('pwa_tab') ? 'active' : '' }}" id="bnavHome">
            <div class="bottom-nav-icon">
                <i class="fas fa-home"></i>
            </div>
            <span class="bottom-nav-label">Beranda</span>
        </a>

        {{-- 2. Layanan --}}
        <a href="{{ url('/#layanan') }}" class="bottom-nav-item" id="bnavServices">
            <div class="bottom-nav-icon">
                <i class="fas fa-wrench"></i>
            </div>
            <span class="bottom-nav-label">Layanan</span>
        </a>

        {{-- 3. Center Hero: PANGGIL MEKANIK DARURAT (Elevated Action) --}}
        <a href="{{ route('booking.emergency') }}" class="bottom-nav-item item-emergency {{ request()->routeIs('booking.emergency') ? 'active' : '' }}" id="bnavEmergency" title="Panggil Montir Darurat">
            <div class="emergency-badge-glow"></div>
            <div class="emergency-icon-circle">
                <i class="fas fa-bolt"></i>
            </div>
            <span class="bottom-nav-label">Darurat</span>
        </a>

        {{-- 4. Booking --}}
        <a href="{{ route('booking.create') }}" class="bottom-nav-item {{ request()->routeIs('booking.create') ? 'active' : '' }}" id="bnavBooking">
            <div class="bottom-nav-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <span class="bottom-nav-label">Booking</span>
        </a>

        {{-- 5. Akun / Profil / Masuk --}}
        @auth
            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('profile') }}" 
               class="bottom-nav-item {{ request()->routeIs('profile') || request()->routeIs('admin.*') ? 'active' : '' }}" 
               id="bnavAccount">
                <div class="bottom-nav-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <span class="bottom-nav-label">{{ Auth::user()->isAdmin() ? 'Admin' : 'Akun' }}</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="bottom-nav-item {{ request()->routeIs('login') ? 'active' : '' }}" id="bnavLogin">
                <div class="bottom-nav-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <span class="bottom-nav-label">Masuk</span>
            </a>
        @endauth

    </div>
</nav>

{{-- PWA Install Banner (Slides up if eligible) --}}
<div class="pwa-install-banner" id="pwaInstallBanner" style="display:none;" role="dialog" aria-labelledby="pwaBannerTitle">
    <div class="pwa-banner-card">
        <div class="pwa-banner-left">
            <img src="{{ asset('images/icons/icon-192x192.png') }}" alt="67 Garage Icon" class="pwa-banner-icon">
            <div class="pwa-banner-text">
                <strong id="pwaBannerTitle">Pasang Aplikasi 67 Garage</strong>
                <span>Akses montir darurat &amp; riwayat servis lebih cepat dari layar utama</span>
            </div>
        </div>
        <div class="pwa-banner-actions">
            <button type="button" class="btn btn-primary btn-sm" id="pwaBannerInstallBtn">
                <i class="fas fa-download"></i> Pasang
            </button>
            <button type="button" class="pwa-banner-close" id="pwaBannerCloseBtn" aria-label="Tutup Banner">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
</div>
