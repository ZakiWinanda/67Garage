/* ==========================================
   67 GARAGE — MAIN JAVASCRIPT
   ========================================== */

document.addEventListener('DOMContentLoaded', function () {

    // ===========================
    // ===========================
    // LENIS SMOOTH SCROLL INITIALIZATION (Smooth & Responsive)
    // ===========================
    let lenis = null;
    if (typeof Lenis !== 'undefined') {
        lenis = new Lenis({
            duration: 0.9,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 1,
            touchMultiplier: 1.5,
            infinite: false,
        });

        window.lenis = lenis;

        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }

        requestAnimationFrame(raf);

        // Smooth scroll untuk link jangkar (anchor navigation)
        document.querySelectorAll('a[href*="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href === '#' || href.startsWith('javascript:')) return;

                try {
                    const url = new URL(href, window.location.href);
                    if (url.pathname === window.location.pathname && url.hash) {
                        const targetEl = document.querySelector(url.hash);
                        if (targetEl) {
                            e.preventDefault();
                            if (typeof closeSidebar === 'function' && mobileSidebar && mobileSidebar.classList.contains('open')) {
                                closeSidebar();
                            }
                            lenis.scrollTo(targetEl, {
                                offset: -70,
                                duration: 1.0
                            });
                        }
                    }
                } catch (err) {
                    // Abaikan format URL yang tidak valid
                }
            });
        });
    }

    // ===========================
    // NAVBAR & MOBILE SIDEBAR
    // ===========================
    const navbar = document.getElementById('mainNavbar') || document.getElementById('mainHeader') || document.querySelector('.site-header');
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileSidebar = document.getElementById('mobileSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const sidebarClose = document.getElementById('sidebarClose');

    // Smart Navbar: Diam di halaman saat scroll ke bawah (scrolling naturally with document),
    // Muncul melayang seketika saat scroll ke atas sedikit, ZERO JUMP saat mentok ke atas.
    let lastScrollY = Math.max(0, window.pageYOffset || document.documentElement.scrollTop);
    let isFloating = false;

    window.addEventListener('scroll', () => {
        if (!navbar) return;

        const currentScrollY = Math.max(0, window.pageYOffset || document.documentElement.scrollTop);

        // Jangan sembunyikan jika menu mobile sedang terbuka
        if (mobileSidebar && mobileSidebar.classList.contains('open')) {
            navbar.classList.remove('nav-hidden');
            return;
        }

        // 1. MENTOK DI PALING ATAS (currentScrollY === 0):
        if (currentScrollY <= 0) {
            navbar.classList.remove('is-fixed', 'nav-hidden', 'at-top');
            navbar.style.transition = '';
            isFloating = false;
            lastScrollY = 0;
            return;
        }

        const diff = currentScrollY - lastScrollY;

        // 2. KETIKA DI DEKAT PUNCAK (<= 84px):
        if (currentScrollY <= 84) {
            if (diff > 0) {
                // Scroll ke bawah dari puncak: lepaskan fixed agar ikut scroll alami dengan halaman
                navbar.classList.remove('is-fixed', 'nav-hidden', 'at-top');
                navbar.style.transition = '';
                isFloating = false;
            } else if (navbar.classList.contains('is-fixed')) {
                // Scroll ke atas dan mendekati puncak: hilangkan bayangan agar menyatu alami tanpa lompat
                navbar.classList.add('at-top');
            }
            lastScrollY = currentScrollY;
            return;
        }

        // Toleransi micro-scroll (< 4px) untuk mencegah tremor
        if (Math.abs(diff) < 4) return;

        // 3. SCROLL KE ATAS (diff < 0) DI TENGAH HALAMAN (> 84px):
        if (diff < 0) {
            if (!navbar.classList.contains('is-fixed')) {
                // Pasang di posisi off-screen lalu animate masuk tanpa reflow paksa
                if (!isFloating) {
                    isFloating = true;
                    navbar.style.transition = 'none';
                    navbar.classList.add('is-fixed', 'nav-hidden');
                    navbar.classList.remove('at-top');

                    window.requestAnimationFrame(() => {
                        navbar.style.transition = '';
                        navbar.classList.remove('nav-hidden');
                    });
                }
            } else {
                navbar.classList.remove('nav-hidden', 'at-top');
            }
        }
        // 4. SCROLL KE BAWAH (diff > 0):
        else if (diff > 0 && navbar.classList.contains('is-fixed')) {
            navbar.classList.add('nav-hidden');
        }

        lastScrollY = currentScrollY;
    }, { passive: true });

    function openSidebar() {
        if (navbar) {
            navbar.classList.remove('nav-hidden');
        }
        if (mobileSidebar) mobileSidebar.classList.add('open');
        if (sidebarOverlay) sidebarOverlay.classList.add('show');
        if (hamburgerBtn) {
            hamburgerBtn.classList.add('active');
            hamburgerBtn.setAttribute('aria-expanded', 'true');
        }
        document.body.style.overflow = 'hidden';
        if (window.lenis) window.lenis.stop();
    }

    function closeSidebar() {
        if (mobileSidebar) mobileSidebar.classList.remove('open');
        if (sidebarOverlay) sidebarOverlay.classList.remove('show');
        if (hamburgerBtn) {
            hamburgerBtn.classList.remove('active');
            hamburgerBtn.setAttribute('aria-expanded', 'false');
        }
        document.body.style.overflow = '';
        if (window.lenis) window.lenis.start();
    }

    if (hamburgerBtn) hamburgerBtn.addEventListener('click', openSidebar);
    if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
    if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

    // Close drawer when any mobile nav link is clicked
    if (mobileSidebar) {
        mobileSidebar.querySelectorAll('.mobile-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                closeSidebar();
            });
        });
    }

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && mobileSidebar && mobileSidebar.classList.contains('open')) {
            closeSidebar();
        }
    });

    // ===========================
    // PWA SERVICE WORKER & INSTALL PROMPT
    // ===========================
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => {
                    console.log('[PWA] Service Worker registered with scope:', reg.scope);
                })
                .catch(err => {
                    console.warn('[PWA] Service Worker registration failed:', err);
                });
        });
    }

    let deferredPrompt = null;
    const pwaBanner = document.getElementById('pwaInstallBanner');
    const pwaBannerBtn = document.getElementById('pwaBannerInstallBtn');
    const pwaBannerClose = document.getElementById('pwaBannerCloseBtn');
    const pwaDrawerBox = document.getElementById('pwaDrawerBox');
    const pwaDrawerBtn = document.getElementById('pwaDrawerInstallBtn');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;

        if (pwaDrawerBox) pwaDrawerBox.style.display = 'block';

        const dismissed = sessionStorage.getItem('67g_pwa_banner_dismissed');
        if (!dismissed && pwaBanner) {
            setTimeout(() => {
                pwaBanner.classList.add('visible');
                pwaBanner.style.display = 'block';
            }, 3000);
        }
    });

    function triggerPwaInstall() {
        if (!deferredPrompt) return;
        deferredPrompt.prompt();
        deferredPrompt.userChoice.then((choiceResult) => {
            if (choiceResult.outcome === 'accepted') {
                console.log('[PWA] Pengguna memasang aplikasi 67 Garage');
            }
            deferredPrompt = null;
            if (pwaBanner) pwaBanner.style.display = 'none';
            if (pwaDrawerBox) pwaDrawerBox.style.display = 'none';
        });
    }

    if (pwaBannerBtn) pwaBannerBtn.addEventListener('click', triggerPwaInstall);
    if (pwaDrawerBtn) pwaDrawerBtn.addEventListener('click', triggerPwaInstall);

    if (pwaBannerClose) {
        pwaBannerClose.addEventListener('click', () => {
            if (pwaBanner) pwaBanner.style.display = 'none';
            sessionStorage.setItem('67g_pwa_banner_dismissed', '1');
        });
    }

    window.addEventListener('appinstalled', () => {
        console.log('[PWA] 67 Garage terpasang!');
        deferredPrompt = null;
        if (pwaBanner) pwaBanner.style.display = 'none';
        if (pwaDrawerBox) pwaDrawerBox.style.display = 'none';
    });


    // ===========================
    // COUNTER ANIMATION (Hero Stats)
    // ===========================
    function animateCounter(el, target, duration = 2000) {
        let start = 0;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Easing: ease-out-cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);
            el.textContent = current.toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = target.toLocaleString('id-ID');
            }
        }

        requestAnimationFrame(update);
    }

    // Observer for counter triggers
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('[data-target]');
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-target'));
                    animateCounter(counter, target, 1800);
                });
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    const heroStats = document.querySelector('.hero-stats');
    if (heroStats) counterObserver.observe(heroStats);


    // ===========================
    // SCROLL ANIMATIONS
    // ===========================
    // Add animate class to elements
    const animatableSelectors = [
        '.service-card',
        '.why-feature',
        '.process-step',
        '.testimonial-card',
        '.blog-card',
        '.rating-platform',
        '.promo-container',
        '.rating-summary',
    ];

    animatableSelectors.forEach(selector => {
        document.querySelectorAll(selector).forEach((el, i) => {
            el.classList.add('animate-on-scroll');
            el.style.transitionDelay = `${i * 0.08}s`;
        });
    });

    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                scrollObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        scrollObserver.observe(el);
    });


    // ===========================
    // SMOOTH ACTIVE NAV LINK
    // ===========================
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    const activeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                navLinks.forEach(link => link.classList.remove('active'));
                const activeLink = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
                if (activeLink) activeLink.classList.add('active');
            }
        });
    }, { threshold: 0.5 });

    sections.forEach(section => activeObserver.observe(section));


    // ===========================
    // HOVER EFFECTS ON SERVICE CARDS
    // ===========================
    document.querySelectorAll('.service-card').forEach(card => {
        card.addEventListener('mouseenter', function (e) {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });


    // ===========================
    // STICKY CTA WHATSAPP BUTTON
    // ===========================
    const waBtn = document.createElement('a');
    waBtn.href = 'https://wa.me/6281297306767';
    waBtn.target = '_blank';
    waBtn.id = 'floatingWA';
    waBtn.innerHTML = '<i class="fab fa-whatsapp"></i>';
    waBtn.setAttribute('aria-label', 'Chat WhatsApp');
    waBtn.style.cssText = `
        position: fixed;
        bottom: 28px;
        right: 28px;
        width: 60px;
        height: 60px;
        background: #25D366;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        z-index: 9999;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.5);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        animation: waPulse 2s ease-in-out infinite;
    `;

    // Inject keyframe for WA pulse
    const style = document.createElement('style');
    style.textContent = `
        @keyframes waPulse {
            0%, 100% { box-shadow: 0 4px 20px rgba(37,211,102,0.5), 0 0 0 0 rgba(37,211,102,0.4); }
            50% { box-shadow: 0 4px 30px rgba(37,211,102,0.6), 0 0 0 12px rgba(37,211,102,0); }
        }
        #floatingWA:hover {
            transform: scale(1.12) translateY(-3px);
            background: #20bd5a !important;
        }
    `;
    document.head.appendChild(style);
    document.body.appendChild(waBtn);

    // Show/hide WA button based on scroll
    window.addEventListener('scroll', () => {
        waBtn.style.opacity = window.scrollY > 300 ? '1' : '0';
        waBtn.style.pointerEvents = window.scrollY > 300 ? 'auto' : 'none';
    }, { passive: true });
    waBtn.style.opacity = '0';


    console.log('✅ 67 Garage scripts loaded.');
});

// Helper Copy Voucher Code
window.copyVoucherCode = function (code, btn) {
    if (!code) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(code).then(() => {
            if (btn) {
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                btn.style.background = '#16a34a';
                btn.style.color = '#ffffff';
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = '';
                    btn.style.color = '';
                }, 2000);
            }
        }).catch(() => fallbackCopy(code, btn));
    } else {
        fallbackCopy(code, btn);
    }
};

function fallbackCopy(code, btn) {
    const el = document.createElement('textarea');
    el.value = code;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
    if (btn) {
        btn.innerText = 'Tersalin!';
        setTimeout(() => { btn.innerText = 'Salin'; }, 2000);
    }
}
