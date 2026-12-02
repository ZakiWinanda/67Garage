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
            <div class="topbar-right" style="display:flex;align-items:center;gap:10px;">
                {{-- Tombol Aktifkan Push Notification PWA --}}
                <button type="button" id="adminPushBtn" onclick="toggleAdminPush()" class="topbar-btn"
                        style="display:inline-flex;align-items:center;gap:6px;background:#f8fafc;border:1.5px solid #cbd5e1;color:#0f172a;padding:7px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;"
                        title="Aktifkan Notifikasi Push PWA (seperti WhatsApp/Instagram)">
                    <i class="fas fa-bell-slash" id="adminPushIcon"></i>
                    <span class="desktop-only" id="adminPushText">Aktifkan Notif PWA</span>
                </button>

                {{-- Lonceng Notifikasi Pesanan Pending --}}
                <div style="position:relative;" id="adminNotifWrapper">
                    <button type="button" id="adminNotifBtn" onclick="toggleAdminNotifDropdown()"
                            style="position:relative;background:#ffffff;border:1.5px solid #cbd5e1;color:#0f172a;width:38px;height:38px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;font-size:15px;"
                            title="Pesanan Booking & Darurat Menunggu">
                        <i class="fas fa-bell"></i>
                        <span id="adminNotifBadge" style="display:none;position:absolute;top:-6px;right:-6px;background:#dc2626;color:#ffffff;font-size:10px;font-weight:900;min-width:18px;height:18px;border-radius:100px;align-items:center;justify-content:center;padding:0 5px;border:2px solid #ffffff;">0</span>
                    </button>

                    <div id="adminNotifDropdown" style="display:none;position:absolute;right:0;top:46px;width:320px;max-width:88vw;background:#ffffff;border:2px solid var(--ink);border-radius:10px;box-shadow:6px 6px 0 rgba(0,0,0,0.12);z-index:9999;overflow:hidden;">
                        <div style="padding:12px 14px;background:var(--surface-tint);border-bottom:1.5px solid var(--ink);display:flex;justify-content:space-between;align-items:center;">
                            <strong style="font-size:12.5px;text-transform:uppercase;">Pesanan Masuk (Pending)</strong>
                            <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" style="font-size:11.5px;font-weight:700;color:#2563eb;text-decoration:none;">Lihat Semua</a>
                        </div>
                        <div id="adminNotifList" style="max-height:280px;overflow-y:auto;">
                            <div style="padding:18px;text-align:center;font-size:12px;color:#64748b;">Memuat notifikasi...</div>
                        </div>
                        <div style="padding:10px 14px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center;gap:8px;">
                            <button type="button" onclick="sendTestPushFromServer()" style="background:#0f172a;color:#ffffff;border:none;padding:6px 10px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;width:100%;">
                                <i class="fas fa-paper-plane"></i> Tes Kirim Push ke HP
                            </button>
                        </div>
                    </div>
                </div>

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

        // Close notif dropdown when clicking outside
        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('adminNotifWrapper');
            const dd = document.getElementById('adminNotifDropdown');
            if (wrap && dd && !wrap.contains(e.target)) {
                dd.style.display = 'none';
            }
        });

        initAdminPushAndNotifications();
    });

    // =========================================================================
    // PWA WEB PUSH & REAL-TIME ADMIN NOTIFICATIONS
    // =========================================================================
    const VAPID_PUBLIC_KEY = @json(config('webpush.public_key'));
    const CSRF_TOKEN = @json(csrf_token());
    let lastSeenBookingId = 0;

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);
        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    function updatePushButtonUI(subscribed) {
        const btn = document.getElementById('adminPushBtn');
        const icon = document.getElementById('adminPushIcon');
        const text = document.getElementById('adminPushText');
        if (!btn || !icon || !text) return;

        if (subscribed) {
            btn.style.background = '#dcfce7';
            btn.style.borderColor = '#86efac';
            btn.style.color = '#166534';
            icon.className = 'fas fa-bell';
            text.textContent = 'Notif PWA Aktif';
        } else {
            btn.style.background = '#f8fafc';
            btn.style.borderColor = '#cbd5e1';
            btn.style.color = '#0f172a';
            icon.className = 'fas fa-bell-slash';
            text.textContent = 'Aktifkan Notif PWA';
        }
    }

    async function initAdminPushAndNotifications() {
        if ('serviceWorker' in navigator && 'PushManager' in window && VAPID_PUBLIC_KEY) {
            try {
                const reg = await navigator.serviceWorker.register('/sw.js');
                await reg.update();
                const readyReg = await navigator.serviceWorker.ready;
                const sub = await readyReg.pushManager.getSubscription();
                updatePushButtonUI(!!sub);
            } catch (e) {
                console.warn('SW init error:', e);
            }
        }
        pollAdminNotifications();
        setInterval(pollAdminNotifications, 15000);
    }

    async function sendTestPushFromServer() {
        try {
            const res = await fetch("{{ route('admin.push.test') }}", {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
            });
            const data = await res.json();
            if (data.ok) {
                alert(`Push terkirim ke ${data.sent}/${data.total} perangkat!`);
            } else {
                alert(`Gagal kirim push: ${data.reason || (data.errors && data.errors.join(', ')) || 'Periksa VAPID & subscription.'} (Total sub: ${data.total ?? 0})`);
            }
        } catch (err) {
            alert('Error tes push: ' + err.message);
        }
    }

    async function toggleAdminPush() {
        if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
            alert('Browser ini belum mendukung Web Push Notification.');
            return;
        }
        if (!VAPID_PUBLIC_KEY) {
            alert('VAPID_PUBLIC_KEY belum dikonfigurasi di server.');
            return;
        }

        try {
            const reg = await navigator.serviceWorker.ready;
            const existing = await reg.pushManager.getSubscription();

            if (existing) {
                await fetch("{{ route('admin.push.unsubscribe') }}", {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                    body: JSON.stringify({ endpoint: existing.endpoint })
                });
                await existing.unsubscribe();
                updatePushButtonUI(false);
                showAdminToast('Notifikasi PWA Dinonaktifkan', 'Perangkat ini tidak lagi menerima push notifikasi.', '/admin/bookings');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                alert('Izin notifikasi ditolak browser. Aktifkan izin Notifikasi di pengaturan situs browser Anda.');
                return;
            }

            const sub = await reg.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY)
            });

            const res = await fetch("{{ route('admin.push.subscribe') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify(sub.toJSON())
            });

            if (res.ok) {
                updatePushButtonUI(true);
                reg.showNotification('67 Garage — Notif PWA Aktif!', {
                    body: 'Setiap booking servis & panggilan mekanik baru akan langsung muncul di sini.',
                    icon: '/images/icons/icon-192x192.png',
                    badge: '/images/icons/icon-192x192.png',
                    tag: '67garage-test'
                });
            }
        } catch (err) {
            console.error('Push subscribe error:', err);
            alert('Gagal mengaktifkan notifikasi PWA: ' + err.message);
        }
    }

    function toggleAdminNotifDropdown() {
        const dd = document.getElementById('adminNotifDropdown');
        if (dd) dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
    }

    function showAdminToast(title, body, url) {
        let toast = document.getElementById('adminLiveToast');
        if (!toast) {
            toast = document.createElement('a');
            toast.id = 'adminLiveToast';
            toast.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:10000;background:#0f172a;color:#ffffff;padding:14px 18px;border-radius:10px;border:2px solid #f59e0b;box-shadow:0 10px 25px rgba(0,0,0,0.25);max-width:340px;text-decoration:none;display:none;';
            document.body.appendChild(toast);
        }
        toast.href = url || '/admin/bookings';
        toast.innerHTML = `<div style="font-weight:800;font-size:13px;color:#fbbf24;margin-bottom:4px;">${title}</div><div style="font-size:12px;color:#e2e8f0;line-height:1.4;">${body}</div>`;
        toast.style.display = 'block';
        setTimeout(() => { toast.style.display = 'none'; }, 7000);
    }

    async function pollAdminNotifications() {
        try {
            const res = await fetch(`{{ route('admin.notifications.check') }}?after_id=${lastSeenBookingId}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            const badge = document.getElementById('adminNotifBadge');
            if (badge) {
                if (data.pending_count > 0) {
                    badge.textContent = data.pending_count;
                    badge.style.display = 'inline-flex';
                } else {
                    badge.style.display = 'none';
                }
            }

            const list = document.getElementById('adminNotifList');
            if (list) {
                if (data.latest_pending && data.latest_pending.length > 0) {
                    list.innerHTML = data.latest_pending.map(item => `
                        <a href="/admin/bookings?search=${encodeURIComponent(item.booking_code)}"
                           style="display:block;padding:11px 14px;border-bottom:1px solid #e2e8f0;text-decoration:none;color:#0f172a;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2px;">
                                <strong style="font-size:12px;">${item.booking_type === 'emergency' ? '🚨 Darurat' : '📅 Servis'} #${item.booking_code}</strong>
                                <span style="font-size:10.5px;color:#64748b;">${item.created_at || ''}</span>
                            </div>
                            <div style="font-size:12px;color:#334155;">${item.customer} • <strong>${item.plate}</strong></div>
                            <div style="font-size:11px;color:#64748b;">${item.service}</div>
                        </a>
                    `).join('');
                } else {
                    list.innerHTML = '<div style="padding:18px;text-align:center;font-size:12px;color:#64748b;">Tidak ada pesanan menunggu konfirmasi.</div>';
                }
            }

            if (lastSeenBookingId > 0 && data.new_bookings && data.new_bookings.length > 0) {
                data.new_bookings.forEach(nb => {
                    const t = nb.booking_type === 'emergency' ? '🚨 Panggilan Mekanik Darurat!' : '📅 Booking Servis Baru!';
                    showAdminToast(t, `${nb.customer} (${nb.plate}) — ${nb.service}`, '/admin/bookings?status=pending');
                });
            }

            if (data.max_id > lastSeenBookingId) {
                lastSeenBookingId = data.max_id;
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }
</script>

@yield('scripts')

</body>
</html>
