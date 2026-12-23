@extends('layouts.app')

@section('title', 'Profil Pengguna & Riwayat Servis — 67 Garage')

@section('styles')
<style>
    .profile-page-wrapper {
        background: var(--bg);
        min-height: 90vh;
        padding: clamp(2rem, 4vw, 4rem) 1rem;
    }
    .profile-container {
        max-width: 1140px;
        margin: 0 auto;
    }

    /* Top User Hero Card */
    .profile-hero-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 24px 28px;
        box-shadow: 6px 6px 0px 0px var(--accent);
        margin-bottom: 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    .profile-avatar-circle {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: var(--ink);
        color: var(--accent);
        font-family: var(--font-sans);
        font-weight: 900;
        font-size: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid var(--ink);
        box-shadow: 3px 3px 0px 0px rgba(0,0,0,0.15);
    }
    .profile-stat-badge {
        background: var(--surface-tint);
        border: 1px solid var(--line);
        padding: 8px 14px;
        text-align: center;
        min-width: 95px;
    }
    .profile-stat-num {
        font-family: var(--font-sans);
        font-weight: 800;
        font-size: 18px;
        color: var(--ink);
        line-height: 1;
    }
    .profile-stat-lbl {
        font-size: 11px;
        color: var(--ink-secondary);
        text-transform: uppercase;
        font-weight: 700;
        margin-top: 3px;
        letter-spacing: 0.04em;
    }

    /* Grid Layout: Kiri Settings, Kanan Riwayat */
    .profile-grid-layout {
        display: grid;
        grid-template-columns: 420px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 992px) {
        .profile-grid-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Section Cards */
    .profile-section-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 24px;
        box-shadow: 4px 4px 0px 0px rgba(0,0,0,0.06);
        margin-bottom: 24px;
    }
    .profile-section-header {
        border-bottom: 2px solid var(--ink);
        padding-bottom: 12px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .profile-section-title {
        font-size: 16px;
        font-weight: 900;
        font-stretch: 75%;
        text-transform: uppercase;
        color: var(--ink);
        margin: 0;
        letter-spacing: 0.03em;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group-custom {
        margin-bottom: 16px;
    }
    .form-label-custom {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--ink);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }

    /* Riwayat Booking Cards */
    .booking-history-item {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 18px 20px;
        box-shadow: 4px 4px 0px 0px var(--accent);
        margin-bottom: 16px;
        transition: transform 0.15s ease;
    }
    .booking-history-item:hover {
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="profile-page-wrapper">
    <div class="profile-container">

        {{-- Top Title Breadcrumb --}}
        <div style="margin-bottom: 18px;">
            <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--accent);">
                PORTAL AKUN PELANGGAN
            </div>
            <h1 style="font-family: var(--font-sans); font-stretch: 70%; font-size: clamp(1.8rem, 3.5vw, 2.5rem); font-weight: 900; color: var(--ink); margin: 4px 0 0 0; line-height: 1;">
                PROFIL SAYA &amp; RIWAYAT SERVIS
            </h1>
        </div>

        {{-- Success / Error Alerts --}}
        @if(session('success'))
            <div style="background:#dcfce7;border:2px solid #16a34a;color:#166534;padding:12px 18px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-check-circle" style="font-size:16px;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('success_password'))
            <div style="background:#dcfce7;border:2px solid #16a34a;color:#166534;padding:12px 18px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-key" style="font-size:16px;"></i>
                <div>{{ session('success_password') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fee2e2;border:2px solid #dc2626;color:#991b1b;padding:12px 18px;margin-bottom:20px;font-size:13.5px;">
                <div style="font-weight:800;margin-bottom:6px;">
                    <i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan pada isian formulir:
                </div>
                <ul style="margin:0 0 0 18px;padding:0;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. USER HERO PROFILE BANNER --}}
        <div class="profile-hero-card">
            <div style="display:flex;align-items:center;gap:18px;">
                <div class="profile-avatar-circle">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <div style="font-family:var(--font-sans);font-weight:900;font-size:22px;color:var(--ink);letter-spacing:-0.01em;">
                        {{ $user->name }}
                    </div>
                    <div style="font-size:13px;color:var(--ink-secondary);margin-top:2px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                        <span><i class="fas fa-envelope"></i> {{ $user->email }}</span>
                        @if($user->phone)
                            <span><i class="fas fa-phone"></i> {{ $user->phone }}</span>
                        @endif
                    </div>
                    <div style="font-size:11px;color:var(--gray-500);margin-top:4px;">
                        Member sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }} &bull;
                        <span style="background:var(--ink);color:#ffffff;padding:1px 6px;font-weight:700;border-radius:2px;font-size:10px;text-transform:uppercase;">
                            {{ $user->role === 'admin' ? 'Administrator' : 'Pelanggan 67G' }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Stat Cards --}}
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <div class="profile-stat-badge">
                    <div class="profile-stat-num" id="statTotalCount">{{ $stats['total'] }}</div>
                    <div class="profile-stat-lbl">Total Servis</div>
                </div>
                <div class="profile-stat-badge">
                    <div class="profile-stat-num" id="statCompletedCount" style="color:#16a34a;">{{ $stats['completed'] }}</div>
                    <div class="profile-stat-lbl">Selesai</div>
                </div>
                <div class="profile-stat-badge">
                    <div class="profile-stat-num" id="statInProgressCount" style="color:#2563eb;">{{ $stats['in_progress'] }}</div>
                    <div class="profile-stat-lbl">Aktif</div>
                </div>
            </div>
        </div>

        {{-- 2. MAIN GRID (KIRI: PENGATURAN AKUN & PASSWORD, KANAN: RIWAYAT BOOKING) --}}
        <div class="profile-grid-layout">

            {{-- ==================== KOLOM KIRI ==================== --}}
            <div>

                {{-- CARD A: EDIT DATA DIRI (NAMA, NO TELP, ALAMAT) --}}
                <div class="profile-section-card">
                    <div class="profile-section-header">
                        <h2 class="profile-section-title">
                            <i class="fas fa-user-edit" style="color:var(--accent);"></i> Data Diri Pengguna
                        </h2>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama Lengkap --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profName">
                                Nama Lengkap <span style="color:var(--accent-red)">*</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="profName" name="name"
                                       class="form-input @error('name') error @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                            </div>
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Alamat Email (Read-only) --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profEmail">
                                Alamat Email
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="profEmail" class="form-input"
                                       value="{{ $user->email }}" disabled
                                       style="background:var(--bg-subtle);opacity:0.75;cursor:not-allowed;">
                            </div>
                            <span style="font-size:11px;color:var(--ink-secondary);margin-top:4px;display:block;">
                                Email digunakan untuk pengiriman tiket dan struk resmi servis.
                            </span>
                        </div>

                        {{-- Nomor WhatsApp / Telepon --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profPhone">
                                Nomor WhatsApp / HP Aktif
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-phone input-icon"></i>
                                <input type="text" id="profPhone" name="phone"
                                       class="form-input @error('phone') error @enderror"
                                       value="{{ old('phone', $user->phone) }}"
                                       placeholder="Contoh: 081234567890">
                            </div>
                            @error('phone')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Alamat Domisili --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profAddress">
                                Alamat Domisili (Opsional)
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-map-marker-alt input-icon" style="top:14px;"></i>
                                <textarea id="profAddress" name="address" rows="2"
                                          class="form-input @error('address') error @enderror"
                                          placeholder="Alamat rumah / domisili untuk patokan panggilan servis">{{ old('address', $user->address) }}</textarea>
                            </div>
                            @error('address')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-block" style="padding:0.75rem 1rem;">
                            <i class="fas fa-save" style="margin-right:6px;"></i> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>

                {{-- CARD B: GANTI KATA SANDI --}}
                <div class="profile-section-card">
                    <div class="profile-section-header">
                        <h2 class="profile-section-title">
                            <i class="fas fa-lock" style="color:var(--accent);"></i> Ganti Kata Sandi
                        </h2>
                    </div>

                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Password Saat Ini --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profCurrentPwd">
                                Kata Sandi Saat Ini <span style="color:var(--accent-red)">*</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-key input-icon"></i>
                                <input type="password" id="profCurrentPwd" name="current_password"
                                       class="form-input @error('current_password') error @enderror"
                                       required placeholder="Masukkan kata sandi lama">
                            </div>
                            @error('current_password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profNewPwd">
                                Kata Sandi Baru <span style="color:var(--accent-red)">*</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" id="profNewPwd" name="password"
                                       class="form-input @error('password') error @enderror"
                                       required placeholder="Minimal 8 karakter">
                            </div>
                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password Baru --}}
                        <div class="form-group-custom">
                            <label class="form-label-custom" for="profConfirmPwd">
                                Konfirmasi Kata Sandi Baru <span style="color:var(--accent-red)">*</span>
                            </label>
                            <div class="input-wrap">
                                <i class="fas fa-check-double input-icon"></i>
                                <input type="password" id="profConfirmPwd" name="password_confirmation"
                                       class="form-input" required placeholder="Ketik ulang kata sandi baru">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-outline btn-block" style="padding:0.75rem 1rem;background:#0A0A0A;color:#FFFFFF;border:2px solid #0A0A0A;">
                            <i class="fas fa-shield-alt" style="margin-right:6px;"></i> Perbarui Kata Sandi
                        </button>
                    </form>
                </div>

            </div>

            {{-- ==================== KOLOM KANAN ==================== --}}
            <div id="riwayat">

                <div class="profile-section-card" style="box-shadow:6px 6px 0px 0px var(--accent);">
                    <div class="profile-section-header" style="flex-wrap:wrap;gap:12px;">
                        <div>
                            <h2 class="profile-section-title">
                                <i class="fas fa-history" style="color:var(--accent);"></i> Riwayat Reservasi Kendaraan
                            </h2>
                            <span style="font-size:12px;color:var(--ink-secondary);">
                                Total {{ $bookings->total() }} pesanan servis tercatat di akun Anda
                            </span>
                        </div>
                        <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Reservasi Baru
                        </a>
                    </div>

                    @if($bookings->isEmpty())
                        <div style="background:var(--bg-subtle);border:2px dashed var(--line);padding:40px 20px;text-align:center;">
                            <i class="fas fa-calendar-times" style="font-size:36px;color:var(--ink-secondary);margin-bottom:12px;display:block;"></i>
                            <div style="font-family:var(--font-sans);font-weight:800;font-size:1.15rem;margin-bottom:6px;">
                                BELUM ADA RIWAYAT RESERVASI
                            </div>
                            <p style="font-size:13px;color:var(--ink-secondary);max-width:400px;margin:0 auto 16px auto;">
                                Anda belum memiliki jadwal servis berkala atau pemanggilan mekanik darurat di 67 Garage.
                            </p>
                            <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">
                                Buat Reservasi Servis Sekarang
                            </a>
                        </div>
                    @else
                        <div id="profileHistoryList">
                            @foreach($bookings as $b)
                                @php $st = $b->status_label; @endphp
                                <div class="booking-history-item" data-booking-id="{{ $b->id }}" data-status="{{ $b->status }}">
                                    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:10px;">
                                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                            <span style="font-family:var(--font-sans);font-weight:900;font-size:16px;color:{{ $b->booking_type === 'emergency' ? 'var(--accent-red)' : 'var(--ink)' }};">
                                                #{{ $b->booking_code }}
                                            </span>
                                            <span id="bookingStatusTag{{ $b->id }}" class="status-tag status-{{ $b->status }}">
                                                <i class="fas {{ $st['icon'] }}"></i> {{ $st['label'] }}
                                            </span>
                                            @if($b->booking_type === 'emergency')
                                                <span class="status-tag status-cancelled">
                                                    <i class="fas fa-ambulance"></i> DARURAT
                                                </span>
                                            @endif
                                            @if($b->receipt_number)
                                                <span style="background:#0f172a;color:#ffffff;padding:2px 7px;font-size:10.5px;font-family:monospace;font-weight:700;">
                                                    <i class="fas fa-receipt"></i> {{ $b->receipt_number }}
                                                </span>
                                            @endif
                                        </div>

                                        <div style="font-size:13px;font-weight:800;color:var(--ink);text-align:right;" class="tabular">
                                            {{ \Carbon\Carbon::parse($b->booking_date)->translatedFormat('d M Y') }} &bull; {{ $b->booking_time }} WIB
                                        </div>
                                    </div>

                                    <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:14px;border-top:1px dashed var(--line);padding-top:10px;">
                                        <div>
                                            <div style="font-size:15px;font-weight:800;color:var(--ink);">
                                                {{ $b->vehicle_brand }} {{ $b->vehicle_model }}
                                                <span class="tabular" style="font-size:12px;background:var(--surface-tint);border:1px solid var(--line);color:var(--ink);padding:1px 6px;font-weight:700;margin-left:4px;">
                                                    {{ $b->license_plate }}
                                                </span>
                                            </div>
                                            <div style="font-size:12.5px;color:var(--ink-secondary);margin-top:3px;">
                                                Layanan: <strong style="color:var(--ink);">{{ $b->service ? $b->service->name : 'Servis Umum / Darurat' }}</strong>
                                                @if($b->items->count() > 0)
                                                    <span style="color:#1d4ed8;font-weight:700;">(+{{ $b->items->count() }} sparepart tambahan)</span>
                                                @endif
                                            </div>
                                            <div style="font-size:12px;color:var(--accent);font-weight:800;margin-top:2px;">
                                                Total Biaya: <span id="bookingTotalPrice{{ $b->id }}">{{ $b->formatted_total_price }}</span>
                                                @if($b->voucher_code)
                                                    <span style="color:#16a34a;font-weight:600;font-size:11px;">(Hemat {{ $b->formatted_discount_amount }})</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div>
                                            <a href="{{ route('booking.show', $b) }}" class="btn btn-outline btn-sm">
                                                Buka Tiket Servis &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($bookings->hasPages())
                            <div style="margin-top:20px;">
                                {{ $bookings->links() }}
                            </div>
                        @endif
                    @endif
                </div>

            </div>

        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const historyList = document.getElementById('profileHistoryList');
    if (!historyList) return;

    function showStatusToast(text) {
        const toast = document.createElement('div');
        toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;background:#0f172a;color:#fff;border:2px solid #FF5A00;padding:10px 16px;font-size:13px;font-weight:700;box-shadow:4px 4px 0 #FF5A00;';
        toast.innerHTML = '<i class="fas fa-sync-alt" style="color:#FF5A00;margin-right:6px;"></i> ' + text;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    async function pollBookingStatuses() {
        try {
            const res = await fetch("{{ route('profile.bookings-status') }}", {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            if (data.stats) {
                const t = document.getElementById('statTotalCount');
                const c = document.getElementById('statCompletedCount');
                const p = document.getElementById('statInProgressCount');
                if (t) t.textContent = data.stats.total;
                if (c) c.textContent = data.stats.completed;
                if (p) p.textContent = data.stats.in_progress;
            }

            if (Array.isArray(data.bookings)) {
                data.bookings.forEach(b => {
                    const card = historyList.querySelector(`.booking-history-item[data-booking-id="${b.id}"]`);
                    if (!card) return;

                    const oldStatus = card.dataset.status;
                    const tag = document.getElementById('bookingStatusTag' + b.id);
                    if (tag && b.status_label) {
                        tag.className = 'status-tag status-' + b.status;
                        tag.innerHTML = `<i class="fas ${b.status_label.icon}"></i> ${b.status_label.label}`;
                    }

                    const priceEl = document.getElementById('bookingTotalPrice' + b.id);
                    if (priceEl && b.formatted_total_price) {
                        priceEl.textContent = b.formatted_total_price;
                    }

                    if (oldStatus && oldStatus !== b.status) {
                        card.dataset.status = b.status;
                        card.style.transition = 'background-color 0.4s ease';
                        card.style.backgroundColor = '#fffbeb';
                        setTimeout(() => { card.style.backgroundColor = ''; }, 2500);
                        showStatusToast(`Status #${b.booking_code} diperbarui: ${b.status_label.label}`);
                    }
                });
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    setInterval(pollBookingStatuses, 5000);
});
</script>
@endsection
