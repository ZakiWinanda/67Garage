@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'DASHBOARD MANAJEMEN PIT')

@section('content')

{{-- Quiet KPI Row: Type over Tiles (app-screens.md §1 & §2) --}}
<div class="kpi-row">
    <div class="kpi-card" id="statUsers">
        <div class="kpi-label">TOTAL PELANGGAN TERDAFTAR</div>
        <div class="kpi-number tabular">{{ $stats['total_users'] }}</div>
    </div>
    <div class="kpi-card" id="statBookings">
        <div class="kpi-label">TOTAL RESERVASI MASUK</div>
        <div class="kpi-number tabular">{{ $stats['total_bookings'] }}</div>
    </div>
    <div class="kpi-card" id="statPending">
        <div class="kpi-label">MENUNGGU KONFIRMASI</div>
        <div class="kpi-number tabular" style="color:var(--accent);">{{ $stats['pending_bookings'] }}</div>
    </div>
    <div class="kpi-card" id="statCompleted">
        <div class="kpi-label">SERVIS SELESAI</div>
        <div class="kpi-number tabular" style="color:var(--accent-green);">{{ $stats['completed_bookings'] }}</div>
    </div>
</div>

{{-- Main Grid --}}
<div class="admin-dashboard-grid">

    {{-- Recent Users Table --}}
    <div style="background:#FFFFFF;border:1px solid var(--line);">
        <div style="padding:1rem 1.25rem;border-bottom:2px solid var(--ink);display:flex;justify-content:space-between;align-items:center;">
            <span style="font-weight:800;font-stretch:75%;font-size:0.9rem;text-transform:uppercase;color:var(--ink);">PENGGUNA TERBARU</span>
            <a href="{{ route('admin.users') }}" class="btn btn-outline btn-sm" id="seeAllUsersBtn">
                Lihat Semua Pengguna &rarr;
            </a>
        </div>
        <div class="data-table-wrap" style="border:none;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NAMA PELANGGAN</th>
                        <th>ROLE AKSES</th>
                        <th style="text-align:right;">TANGGAL DAFTAR</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_users as $user)
                    <tr>
                        <td>
                            <div style="font-weight:700;color:var(--ink);">{{ $user->name }}</div>
                            <div style="font-size:12px;color:var(--ink-muted);" class="tabular">{{ $user->email }}</div>
                        </td>
                        <td>
                            <span class="status-tag {{ $user->role === 'admin' ? 'status-confirmed' : 'status-pending' }}">
                                {{ $user->role === 'admin' ? 'ADMINISTRATOR' : 'CUSTOMER' }}
                            </span>
                        </td>
                        <td style="text-align:right;" class="tabular">
                            {{ $user->created_at->format('d/m/Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align:center;color:var(--ink-muted);padding:32px;">
                            Belum ada pengguna terdaftar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        <div style="background:#FFFFFF;border:1px solid var(--line);">
            <div style="padding:1rem 1.25rem;border-bottom:2px solid var(--ink);">
                <span style="font-weight:800;font-stretch:75%;font-size:0.9rem;text-transform:uppercase;color:var(--ink);">AKSI DISPATCH CEPAT</span>
            </div>
            <div style="padding:1.25rem;display:flex;flex-direction:column;gap:8px;">
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-primary btn-block" style="justify-content:flex-start;" id="quickManageBookingsBtn">
                    <i class="fas fa-clipboard-list" style="color:var(--accent);"></i> Buka Data Booking & Panggilan Darurat
                </a>
                <a href="{{ route('admin.users.create') }}" class="btn btn-outline btn-block" style="justify-content:flex-start;" id="quickAddUserBtn">
                    <i class="fas fa-user-plus"></i> Tambah Pelanggan Baru
                </a>
                <a href="{{ route('admin.banners') }}" class="btn btn-outline btn-block" style="justify-content:flex-start;" id="quickHeroBtn">
                    <i class="fas fa-images"></i> Kelola Foto Banner Slider Beranda
                </a>
                <a href="{{ route('admin.gallery') }}" class="btn btn-outline btn-block" style="justify-content:flex-start;" id="quickGalleryBtn">
                    <i class="fas fa-camera"></i> Kelola Foto Dokumentasi Pit
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-outline btn-block" style="justify-content:flex-start;" id="quickViewSiteBtn">
                    <i class="fas fa-external-link-alt"></i> Buka Tampilan Website
                </a>
            </div>
        </div>

        {{-- Workshop Status Log --}}
        <div style="background:#FFFFFF;border:1px solid var(--line);padding:1.25rem;">
            <div style="font-weight:800;font-stretch:75%;font-size:0.85rem;text-transform:uppercase;color:var(--ink);margin-bottom:0.75rem;border-bottom:1px solid var(--line);padding-bottom:0.5rem;">
                STATUS KONTROL PIT 67G
            </div>
            <div style="font-size:var(--text-xs);color:var(--ink-secondary);display:flex;flex-direction:column;gap:0.4rem;">
                <div style="display:flex;justify-content:space-between;">
                    <span>Sistem Dispatch:</span>
                    <strong style="color:var(--accent-green);">ONLINE / SIAP</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Unit Lift Aktif:</span>
                    <strong class="tabular">6 / 6 STALL</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Hotline Darurat:</span>
                    <strong class="tabular">0812-9730-6767</strong>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
