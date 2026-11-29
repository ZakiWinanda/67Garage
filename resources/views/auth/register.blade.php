<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Daftar Akun Baru — 67 Garage">
    <title>Daftar Akun — 67 Garage</title>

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
            <h2>GABUNG BERSAMA 67 GARAGE.</h2>
            <p>Nikmati kemudahan reservasi servis berkala, panggilan montir darurat 24 jam, dan pantau seluruh riwayat perawatan mobil Anda dalam satu dashboard terintegrasi.</p>

            <div class="auth-features">
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Pendaftaran cepat &amp; gratis 100%</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Akses prioritas booking servis berkala</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Panggilan montir darurat 24 jam di lokasi</span>
                </div>
                <div class="auth-feature">
                    <i class="fas fa-check-circle"></i>
                    <span>Garansi resmi suku cadang &amp; pengerjaan</span>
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
                <p class="auth-mobile-brand-sub">BUAT AKUN BARU PELANGGAN</p>
            </div>

            {{-- Desktop-Only Header --}}
            <div class="auth-form-header desktop-only">
                <h1>DAFTAR AKUN BARU</h1>
                <p>Lengkapi formulir di bawah ini untuk membuat akun baru.</p>
            </div>

            {{-- Session Flash Alerts --}}
            @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom: 1.25rem; font-size: 13px; text-align: left;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            {{-- Register Form --}}
            <form action="{{ route('register.process') }}" method="POST" id="registerForm">
                @csrf

                {{-- Name --}}
                <div class="form-group">
                    <label for="name" class="desktop-only">Nama Lengkap</label>
                    <div class="input-group">
                        <i class="fas fa-user input-icon desktop-only"></i>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                            placeholder="Nama Lengkap Anda"
                            value="{{ old('name') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('name')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label for="email" class="desktop-only">Alamat Email</label>
                    <div class="input-group">
                        <i class="fas fa-envelope input-icon desktop-only"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="Alamat Email Aktif"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                    @error('email')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="form-group">
                    <label for="phone" class="desktop-only">Nomor WhatsApp / HP (Opsional)</label>
                    <div class="input-group">
                        <i class="fab fa-whatsapp input-icon desktop-only"></i>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                            placeholder="Nomor WhatsApp (opsional)"
                            value="{{ old('phone') }}"
                        >
                    </div>
                    @error('phone')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label for="password" class="desktop-only">Kata Sandi</label>
                    <div class="input-group">
                        <i class="fas fa-lock input-icon desktop-only"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Kata Sandi (min. 8 karakter)"
                            required
                            style="padding-right: 42px;"
                        >
                        <button type="button" class="toggle-pw" id="togglePw1" aria-label="Lihat kata sandi">
                            <i class="fas fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="invalid-feedback" style="display: block; font-size: 12px; color: #DC2626; margin-top: 4px; text-align: left;">
                            <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div class="form-group">
                    <label for="password_confirmation" class="desktop-only">Ulangi Kata Sandi</label>
                    <div class="input-group">
                        <i class="fas fa-check-double input-icon desktop-only"></i>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi Kata Sandi Anda"
                            required
                            style="padding-right: 42px;"
                        >
                        <button type="button" class="toggle-pw" id="togglePw2" aria-label="Lihat konfirmasi kata sandi">
                            <i class="fas fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>

                {{-- Terms Hint --}}
                <p style="font-size: 11.5px; color: #71717A; line-height: 1.4; margin: 0.5rem 0 0.85rem 0; text-align: left;">
                    Dengan mendaftar, Anda menyetujui Ketentuan Layanan &amp; Kebijakan Privasi bengkel 67 Garage.
                </p>

                {{-- Submit Button (67 Garage Gold) --}}
                <button type="submit" class="btn-auth" id="registerBtn">
                    Daftar Sekarang
                </button>
            </form>

            {{-- Desktop-Only Bottom Link --}}
            <div class="auth-link-row desktop-only" style="margin-top: 1.5rem;">
                <span>Sudah punya akun?</span>
                <a href="{{ route('login') }}">Masuk Sekarang &rarr;</a>
            </div>

        </div>

        {{-- Mobile-Only Docked Footer (Photo 2 / Instagram Style) --}}
        <div class="auth-mobile-footer mobile-only">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk Sekarang</a></p>
        </div>

    </div>

    <script>
        function setupToggle(btnId, inputId, iconId) {
            const btn = document.getElementById(btnId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    const isPw = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPw ? 'text' : 'password');
                    icon.classList.toggle('fa-eye', !isPw);
                    icon.classList.toggle('fa-eye-slash', isPw);
                });
            }
        }
        setupToggle('togglePw1', 'password', 'eyeIcon1');
        setupToggle('togglePw2', 'password_confirmation', 'eyeIcon2');
    </script>
</body>
</html>
