<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Login ke 67 Garage — Portal Pelanggan Bengkel Otomotif Terpercaya">
    <title>Login — 67 Garage</title>

    <!-- PWA Primary Meta Tags -->
    <meta name="theme-color" content="#0A0A0A">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="67 Garage">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icons/icon-192x192.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/icons/icon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="auth-page">

    {{-- LEFT PANEL: Desktop Only (Industrial Workshop Identity) --}}
    <div class="auth-left desktop-only">
        <div class="auth-left-content">
            <a href="{{ route('home') }}" title="67 Garage">
                <img src="{{ asset('images/logo-67garage.png') }}" alt="67 Garage" class="auth-logo">
            </a>
            <h2>SELAMAT DATANG DI 67 GARAGE.</h2>
            <p>Platform manajemen bengkel terpercaya. Login untuk mengakses layanan servis berkala, panggilan montir darurat 24 jam, dan riwayat perawatan kendaraan Anda.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Data Anda aman &amp; terenkripsi</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Booking servis online 24 jam tanpa antre</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Riwayat servis &amp; struk invoice digital</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Lacak status montir &amp; progres pengerjaan</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL: Split Desktop Form + Full Mobile Instagram Flow --}}
    <div class="auth-right">

        {{-- Center Form Container --}}
        <div class="auth-form-wrap">

            {{-- Top Navigation Link --}}
            <div class="auth-top-nav">
                <a href="{{ route('home') }}" class="auth-back-link" title="Kembali ke Beranda">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            {{-- Mobile-Only Brand Header (Photo 2 / Instagram Style) --}}
            <div class="auth-mobile-brand mobile-only">
                <a href="{{ route('home') }}" title="67 Garage">
                    <img src="{{ asset('images/logo-67garage.png') }}" alt="67 Garage" class="auth-mobile-logo-img">
                </a>
                <h1 class="auth-mobile-brand-title">67 GARAGE</h1>
                <p class="auth-mobile-brand-sub">PORTAL LAYANAN &amp; PELANGGAN</p>
            </div>

            {{-- Desktop-Only Header --}}
            <div class="auth-form-header desktop-only">
                <h1>MASUK KE AKUN</h1>
                <p>Masukkan email dan password Anda</p>
            </div>

            {{-- Session Flash Alerts --}}
            @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 1.25rem; font-size: 13px; text-align: left;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom: 1.25rem; font-size: 13px; text-align: left;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Login Form --}}
            <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                @csrf

                {{-- Email Input --}}
                <div class="form-group">
                    <label for="email" class="desktop-only">Alamat Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon desktop-only"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Password Input --}}
                <div class="form-group">
                    <label for="password" class="desktop-only">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock input-icon desktop-only"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Masukkan password"
                            required
                            style="padding-right: 42px;"
                        >
                        <button type="button" class="toggle-pw" id="togglePw" aria-label="Lihat password">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Aux Row: Remember & SSL Badge --}}
                <div class="auth-aux-row">
                    <label class="form-check-label" for="remember">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya selama 30 hari</span>
                    </label>
                    <span class="auth-secure-tag">
                        <i class="fas fa-shield-alt"></i> Akses Aman
                    </span>
                </div>

                {{-- Primary Submit Button (67 Garage Gold) --}}
                <button type="submit" class="btn-auth" id="loginBtn">
                    Masuk Sekarang
                </button>
            </form>

            {{-- Divider: ATAU --}}
            <div class="auth-divider">
                <span class="auth-divider-line"></span>
                <span class="auth-divider-text">ATAU</span>
                <span class="auth-divider-line"></span>
            </div>

            <!-- {{-- Quick Demo Credentials (1-Tap Fill) --}}
            <div class="auth-demo-card">
                <div class="auth-demo-header">
                    <i class="fas fa-key"></i> Akun Demo (Klik untuk Isi Otomatis):
                </div>
                <div class="auth-demo-chips">
                    <button type="button" class="auth-demo-chip" onclick="fillCredentials('admin@67garage.id', 'Admin@67Garage')">
                        <i class="fas fa-user-shield" style="color: #854D0E;"></i>
                        <span>Admin</span>
                    </button>
                    <button type="button" class="auth-demo-chip" onclick="fillCredentials('user@67garage.id', 'User@67Garage')">
                        <i class="fas fa-user" style="color: #854D0E;"></i>
                        <span>Pelanggan</span>
                    </button>
                </div>
            </div> -->

            {{-- Desktop-Only Bottom Link --}}
            <div class="auth-link-row desktop-only" style="margin-top: 1.5rem;">
                <span>Belum punya akun?</span>
                <a href="{{ route('register') }}">Daftar Akun Baru &rarr;</a>
            </div>

        </div>

        {{-- Mobile-Only Docked Footer (Photo 2 / Instagram Style) --}}
        <div class="auth-mobile-footer mobile-only">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar Akun Baru</a></p>
        </div>

    </div>

    <script>
        // Password Visibility Toggle
        const togglePw = document.getElementById('togglePw');
        const pwInput  = document.getElementById('password');
        const eyeIcon  = document.getElementById('eyeIcon');

        if (togglePw && pwInput && eyeIcon) {
            togglePw.addEventListener('click', function () {
                const isPw = pwInput.getAttribute('type') === 'password';
                pwInput.setAttribute('type', isPw ? 'text' : 'password');
                eyeIcon.classList.toggle('fa-eye', !isPw);
                eyeIcon.classList.toggle('fa-eye-slash', isPw);
            });
        }

        // 1-Tap Fill Credentials
        function fillCredentials(email, password) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput && passwordInput) {
                emailInput.value = email;
                passwordInput.value = password;
                emailInput.focus();
            }
        }
    </script>
</body>
</html>
