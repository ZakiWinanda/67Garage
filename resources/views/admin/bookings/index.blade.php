@extends('admin.layout')

@section('title', 'Manajemen Booking Servis')
@section('page-title', 'Data Booking Servis')

@section('styles')
{{-- Leaflet.js CSS untuk Peta OpenStreetMap di Modal --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    /* Input Stepper Qty Tambah Barang */
    #addItemQtyInput::-webkit-outer-spin-button,
    #addItemQtyInput::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    #addItemQtyInput {
        -moz-appearance: textfield;
    }

    /* Modal Backdrop & Container */
    .booking-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(18, 18, 18, 0.7);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.15s ease;
    }
    .booking-modal-overlay.active {
        display: flex;
        opacity: 1;
    }
    .booking-modal-card {
        background: #ffffff;
        border: 2px solid var(--ink);
        border-radius: 0;
        width: 100%;
        max-width: 820px;
        max-height: 92vh;
        overflow-y: auto;
        box-shadow: 8px 8px 0px 0px rgba(0, 0, 0, 0.15);
        position: relative;
        display: flex;
        flex-direction: column;
    }
    .booking-modal-header {
        padding: 16px 24px;
        border-bottom: 2px solid var(--ink);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: var(--surface-tint);
        position: sticky;
        top: 0;
        z-index: 20;
    }
    .booking-modal-body {
        padding: 24px;
        flex: 1;
    }
    .modal-close-btn {
        background: transparent;
        border: none;
        font-size: 20px;
        color: var(--gray-400);
        cursor: pointer;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .modal-close-btn:hover {
        background: var(--gray-200);
        color: var(--gray-800);
    }

    /* Map inside Modal */
    #modalEmergencyMap {
        height: 280px;
        width: 100%;
        border-radius: 10px;
        border: 2px solid #ef4444;
        margin-top: 10px;
        z-index: 5;
    }
    .modal-breakdown-icon {
        background: #dc2626;
        color: #ffffff;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        font-size: 15px;
    }

    /* Table Row Action Buttons */
    .btn-action-manage {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #1e3a8a;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 7px 15px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(30, 58, 138, 0.25);
        white-space: nowrap;
    }
    .btn-action-manage:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.35);
    }
    .btn-action-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .btn-action-delete:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    /* Status Action Buttons (NO DROPDOWN) */
    .status-action-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    .btn-status-confirm {
        background: #16a34a;
        color: #ffffff;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.3);
    }
    .btn-status-confirm:hover {
        background: #15803d;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(22, 163, 74, 0.4);
    }
    .btn-status-completed {
        background: #2563eb;
        color: #ffffff;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
    }
    .btn-status-completed:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
    }
    .btn-status-progress {
        background: #7c3aed;
        color: #ffffff;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-status-progress:hover {
        background: #6d28d9;
        transform: translateY(-1px);
    }
    .btn-status-cancel {
        background: #fee2e2;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .btn-status-cancel:hover {
        background: #fecaca;
        color: #b91c1c;
    }

    /* Booking Stepper */
    .booking-stepper {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 18px;
        position: relative;
    }
    .stepper-step {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 8px;
        text-align: center;
        position: relative;
        transition: all 0.2s ease;
    }
    .stepper-num {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 6px;
    }
    .stepper-title {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        line-height: 1.2;
    }
    .stepper-step.done {
        background: #f0fdf4;
        border-color: #86efac;
    }
    .stepper-step.done .stepper-num {
        background: #16a34a;
        color: #ffffff;
    }
    .stepper-step.done .stepper-title {
        color: #166534;
    }
    .stepper-step.active {
        background: #eff6ff;
        border: 2px solid #2563eb;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
    }
    .stepper-step.active .stepper-num {
        background: #2563eb;
        color: #ffffff;
    }
    .stepper-step.active .stepper-title {
        color: #1e3a8a;
    }
    .stepper-step.cancelled {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .stepper-step.cancelled .stepper-num {
        background: #dc2626;
        color: #ffffff;
    }
    .stepper-step.cancelled .stepper-title {
        color: #991b1b;
    }
    @media (max-width: 576px) {
        .booking-stepper {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    #printOnlyWrapper {
        display: none;
    }

    @media print {
        @page {
            margin: 10mm;
        }
        body > *:not(#printOnlyWrapper) {
            display: none !important;
        }
        #printOnlyWrapper {
            display: block !important;
            width: 100% !important;
            background: #ffffff !important;
        }
        #printOnlyWrapper #printableReceiptPaper {
            max-width: 380px !important;
            margin: 0 auto !important;
            border: 2px solid #111827 !important;
            box-shadow: none !important;
        }
    }
</style>
@endsection

@section('content')

{{-- Header / Action Bar --}}
<div class="admin-action-bar">
    <div>
        <h2 class="admin-page-heading">
            Daftar Booking Servis Online
        </h2>
        <p class="admin-page-sub">
            Total: {{ $counts['all'] }} reservasi masuk dari pelanggan
        </p>
    </div>
    <div class="admin-action-search">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="search-box">
            @if($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <i class="fas fa-search"></i>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode, plat, pelanggan...">
            @if($search)
                <a href="{{ route('admin.bookings.index', array_filter(['status' => $status])) }}" style="color:var(--gray-400); font-size:12px;"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>
</div>

{{-- Status Filter Badges Track --}}
<div class="admin-filter-track" id="adminFilterChips">
    <a href="{{ route('admin.bookings.index') }}"
       class="filter-chip {{ empty($status) ? 'active' : '' }}">
        Semua ({{ $counts['all'] }})
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
       class="filter-chip chip-pending {{ $status === 'pending' ? 'active' : '' }}">
        Menunggu ({{ $counts['pending'] }})
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}"
       class="filter-chip chip-confirmed {{ $status === 'confirmed' ? 'active' : '' }}">
        Dikonfirmasi ({{ $counts['confirmed'] }})
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'in_progress']) }}"
       class="filter-chip chip-progress {{ $status === 'in_progress' ? 'active' : '' }}">
        Dikerjakan ({{ $counts['in_progress'] }})
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}"
       class="filter-chip chip-completed {{ $status === 'completed' ? 'active' : '' }}">
        Selesai ({{ $counts['completed'] }})
    </a>
    <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}"
       class="filter-chip chip-cancelled {{ $status === 'cancelled' ? 'active' : '' }}">
        Dibatalkan ({{ $counts['cancelled'] }})
    </a>
</div>

{{-- Bookings Table Card --}}
<div class="admin-card" id="adminBookingsCard">
    <div class="admin-card-header">
        <div>
            <div class="admin-card-title">Tabel Reservasi Servis</div>
            <div class="admin-card-subtitle">Klik baris reservasi atau tombol aksi untuk membuka pop up detail & update status</div>
        </div>
        @if($search)
            <span class="badge badge-user">Filter: "{{ $search }}"</span>
        @endif
    </div>

    {{-- Mobile Scroll Hint --}}
    <div class="table-scroll-hint mobile-only" style="padding:8px 14px;background:#f8fafc;border-bottom:1px dashed var(--line);font-size:11.5px;color:#64748b;display:flex;align-items:center;gap:6px;">
        <i class="fas fa-arrows-left-right" style="color:#2563eb;"></i> <span>Geser tabel ke samping untuk melihat seluruh kolom data &amp; tombol aksi</span>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:40px;">#</th>
                    <th>Kode & Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Kendaraan</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $index => $b)
                @php $st = $b->status_label; @endphp
                <tr style="cursor:pointer;" onclick="openBookingModalByIndex({{ $index }})">
                    <td style="color:var(--gray-400); font-weight:600;">
                        {{ $bookings->firstItem() + $index }}
                    </td>
                    <td>
                        <a href="javascript:void(0)" onclick="openBookingModalByIndex({{ $index }}); event.stopPropagation();"
                           style="font-family:monospace;font-weight:800;color:{{ $b->booking_type === 'emergency' ? '#dc2626' : '#1e3a8a' }};text-decoration:none;">
                            {{ $b->booking_code }}
                        </a>
                        @if($b->booking_type === 'emergency')
                            <span style="display:inline-block;margin-left:4px;font-size:10px;font-weight:800;background:#fee2e2;color:#dc2626;padding:2px 6px;border-radius:4px;">
                                <i class="fas fa-ambulance"></i> DARURAT
                            </span>
                        @endif
                        <div style="font-size:11px;color:var(--gray-500);margin-top:2px;display:flex;align-items:center;gap:6px;">
                            <span><i class="fas fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($b->booking_date)->format('d/m/Y') }} &bull; {{ $b->booking_time }}</span>
                            @if($b->ticket_sent_at)
                                <span title="Tiket email terkirim: {{ $b->ticket_sent_at->format('d/m H:i') }}" style="color:#16a34a;font-size:11px;">
                                    <i class="fas fa-envelope-circle-check"></i>
                                </span>
                            @endif
                            @if($b->reminder_sent_at)
                                <span title="Reminder H-1 terkirim: {{ $b->reminder_sent_at->format('d/m H:i') }}" style="color:#f59e0b;font-size:11px;">
                                    <i class="fas fa-bell"></i>
                                </span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--gray-900);">{{ $b->user->name }}</div>
                        <div style="font-size:11px;color:var(--gray-500);">{{ $b->user->phone ?? $b->user->email }}</div>
                    </td>
                    <td>
                        <div style="font-weight:600;color:var(--gray-800);">{{ $b->vehicle_brand }} {{ $b->vehicle_model }}</div>
                        <span style="font-family:monospace;font-size:11px;background:#f3f4f6;padding:1px 6px;border-radius:4px;font-weight:700;">
                            {{ $b->license_plate }}
                        </span>
                    </td>
                    <td>
                        <div style="font-weight:600;font-size:13px;color:var(--gray-800);">
                            {{ $b->service ? $b->service->name : 'Kustom' }}
                        </div>
                        <div style="font-size:11px;color:#b45309;font-weight:700;">
                            {{ $b->formatted_total_price }}
                            @if($b->items->count() > 0)
                                <span style="color:#1d4ed8;font-weight:600;"> (+{{ $b->items->count() }} item)</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span style="display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:700;padding:3px 10px;border-radius:100px;background:{{ $st['bg'] }};color:{{ $st['color'] }};">
                            <i class="fas {{ $st['icon'] }}"></i> {{ $st['label'] }}
                        </span>
                    </td>
                    <td style="text-align:right;" onclick="event.stopPropagation();">
                        <div style="display:flex;justify-content:flex-end;align-items:center;gap:8px;">
                            @if($b->status === 'completed')
                                <button type="button"
                                        onclick="openReceiptModalByIndex({{ $index }})"
                                        style="display:inline-flex;align-items:center;gap:6px;background:#0f172a;color:#ffffff;font-size:12px;font-weight:700;padding:7px 12px;border-radius:6px;border:none;cursor:pointer;white-space:nowrap;"
                                        title="Lihat Struk &amp; Kirim ke Email Pelanggan">
                                    <i class="fas fa-receipt"></i> Struk
                                </button>
                            @endif
                            <button type="button" class="btn-action-manage" onclick="openBookingModalByIndex({{ $index }})" title="Buka Detail & Kelola Status">
                                <i class="fas fa-eye"></i> Detail & Kelola
                            </button>
                            <form action="{{ route('admin.bookings.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus data booking #{{ $b->booking_code }}?');" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action-delete" title="Hapus Data Reservasi">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:var(--gray-400);">
                        <i class="fas fa-calendar-times" style="font-size:32px;margin-bottom:12px;display:block;"></i>
                        Belum ada data booking yang sesuai filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div style="padding:16px 24px;border-top:1px solid var(--gray-200);">
            {{ $bookings->links() }}
        </div>
    @endif
</div>

{{-- ========================================================
     MODAL / POP UP DETAIL BOOKING & GANTI STATUS (TANPA DROPDOWN)
======================================================== --}}
<div class="booking-modal-overlay" id="bookingModalOverlay" onclick="handleOverlayClick(event)">
    <div class="booking-modal-card" id="bookingModalCard">

        {{-- Modal Header --}}
        <div class="booking-modal-header">
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <div>
                    <span style="font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:var(--gray-500);display:block;">
                        Detail Reservasi Pelanggan
                    </span>
                    <h3 style="margin:0;font-family:monospace;font-size:20px;font-weight:900;color:#1e3a8a;" id="modalBookingCode">
                        -
                    </h3>
                </div>
                <div id="modalStatusBadge"></div>
                <div id="modalEmergencyBadge"></div>
            </div>

            <button type="button" class="modal-close-btn" onclick="closeBookingModal()" title="Tutup Pop Up">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="booking-modal-body">

            {{-- 1. Emergency Section (Jika booking darurat di Surabaya) --}}
            <div id="modalEmergencySection" style="display:none;background:#fef2f2;border:1px solid #fee2e2;border-radius:12px;padding:18px;margin-bottom:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:10px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span style="background:#dc2626;color:#fff;font-size:11px;font-weight:800;padding:3px 8px;border-radius:4px;letter-spacing:0.5px;">
                            <i class="fas fa-ambulance"></i> PANGGILAN DARURAT
                        </span>
                        <strong style="color:#991b1b;font-size:14px;">Lokasi Mogok di Surabaya</strong>
                    </div>

                    <div style="display:flex;gap:8px;align-items:center;">
                        <a href="#" id="modalWaBtn" target="_blank"
                           style="background:#16a34a;color:#fff;font-size:12px;font-weight:700;padding:6px 12px;border-radius:6px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fab fa-whatsapp"></i> Chat WhatsApp
                        </a>
                        <a href="#" id="modalNavBtn" target="_blank"
                           style="background:#2563eb;color:#fff;font-size:12px;font-weight:700;padding:6px 12px;border-radius:6px;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-location-arrow"></i> Rute Maps
                        </a>
                    </div>
                </div>

                <div style="font-size:13px;color:#7f1d1d;line-height:1.4;margin-bottom:6px;">
                    <strong>Alamat / Patokan Jemput:</strong> <span id="modalEmergencyAddress">-</span>
                </div>
                <div style="font-size:13px;color:#1e3a8a;font-weight:600;margin-bottom:10px;">
                    <i class="fas fa-phone-alt"></i> Kontak Darurat: <span id="modalEmergencyPhone">-</span>
                </div>

                {{-- Map Container --}}
                <div id="modalEmergencyMap"></div>
                <div style="font-size:11px;color:var(--gray-500);font-family:monospace;margin-top:6px;">
                    Koordinat GPS: <span id="modalCoordsText">-</span> (OpenStreetMap)
                </div>
            </div>

            {{-- 2. Detail Pelanggan & Kendaraan (2 Kolom) --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;margin-bottom:20px;">
                {{-- Data Pelanggan --}}
                <div style="background:#f8fafc;padding:16px;border-radius:10px;border:1px solid var(--gray-200);">
                    <div style="font-size:11px;font-weight:800;color:var(--gray-400);text-transform:uppercase;margin-bottom:8px;">
                        Data Pelanggan
                    </div>
                    <div style="font-size:15px;font-weight:700;color:var(--gray-900);" id="modalCustomerName">-</div>
                    <div style="font-size:13px;color:var(--gray-600);" id="modalCustomerEmail">-</div>
                    <div style="font-size:13px;color:var(--gray-700);margin-top:4px;">
                        <i class="fas fa-phone" style="color:var(--gray-400);"></i> <span id="modalCustomerPhone">-</span>
                    </div>
                </div>

                {{-- Data Kendaraan & Waktu --}}
                <div style="background:#f8fafc;padding:16px;border-radius:10px;border:1px solid var(--gray-200);">
                    <div style="font-size:11px;font-weight:800;color:var(--gray-400);text-transform:uppercase;margin-bottom:8px;">
                        Data Kendaraan & Waktu
                    </div>
                    <div style="font-size:15px;font-weight:700;color:var(--gray-900);" id="modalVehicle">-</div>
                    <div style="margin:4px 0;">
                        <span style="font-family:monospace;font-weight:800;font-size:12px;background:#000;color:#fff;padding:2px 8px;border-radius:4px;" id="modalPlate">-</span>
                    </div>
                    <div style="font-size:12px;color:var(--gray-500);margin-top:4px;">
                        <i class="fas fa-clock"></i> <span id="modalDateTime">-</span>
                    </div>
                </div>
            </div>

            {{-- 3. Paket Layanan & Catatan Keluhan --}}
            <div style="background:#f8fafc;padding:16px;border-radius:10px;border:1px solid var(--gray-200);margin-bottom:24px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:8px;">
                    <div>
                        <span style="font-size:11px;font-weight:800;color:var(--gray-400);text-transform:uppercase;">Paket Servis</span>
                        <div style="font-size:15px;font-weight:700;color:var(--gray-900);" id="modalServiceName">-</div>
                    </div>
                    <div style="font-size:16px;font-weight:800;color:#b45309;" id="modalServicePrice">-</div>
                </div>

                {{-- Box Voucher jika ada --}}
                <div id="modalVoucherBox" style="display:none;background:#fef3c7;border:1px dashed #f59e0b;padding:8px 12px;border-radius:6px;font-size:13px;color:#92400e;margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span><i class="fas fa-ticket-alt"></i> Voucher Promo: <strong id="modalVoucherCode">-</strong></span>
                        <span style="font-weight:800;color:#dc2626;" id="modalVoucherDiscount">-</span>
                    </div>
                </div>

                {{-- Total Tagihan --}}
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px;padding-top:8px;border-top:1px solid #e2e8f0;font-size:14px;font-weight:800;">
                    <span style="color:var(--gray-700);">Total Tagihan Pelanggan:</span>
                    <span style="color:#b45309;font-size:16px;" id="modalTotalPrice">-</span>
                </div>

                <div id="modalComplaintBox" style="background:#fefce8;padding:10px 14px;border-radius:6px;font-size:13px;color:#713f12;margin-top:10px;border-left:3px solid #facc15;">
                    <strong>Keluhan / Kendala Pelanggan:</strong><br>
                    <span id="modalComplaintText">-</span>
                </div>
            </div>

            {{-- 4. STEPPER ALUR PENGERJAAN & STATUS BOOKING --}}
            <div style="background:#ffffff;border:2px solid var(--gray-200);border-radius:12px;padding:20px;">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                    <div>
                        <h4 style="margin:0;font-size:15px;font-weight:800;color:var(--gray-900);">
                            <i class="fas fa-tasks" style="color:#2563eb;"></i> Tahapan Pengerjaan Servis
                        </h4>
                        <span style="font-size:12px;color:var(--gray-500);">
                            Ikuti langkah bertahap dari konfirmasi hingga servis selesai
                        </span>
                    </div>
                    <span id="modalCurrentStatusBadge"></span>
                </div>

                {{-- 4-Step Visual Stepper --}}
                <div class="booking-stepper" id="modalBookingStepper">
                    <div class="stepper-step" data-step="pending">
                        <div class="stepper-num">1</div>
                        <div class="stepper-title">Menunggu</div>
                    </div>
                    <div class="stepper-step" data-step="confirmed">
                        <div class="stepper-num">2</div>
                        <div class="stepper-title">Dikonfirmasi</div>
                    </div>
                    <div class="stepper-step" data-step="in_progress">
                        <div class="stepper-num">3</div>
                        <div class="stepper-title">Sedang Diproses</div>
                    </div>
                    <div class="stepper-step" data-step="completed">
                        <div class="stepper-num">4</div>
                        <div class="stepper-title">Selesai</div>
                    </div>
                </div>

                {{-- BARANG / SPAREPART TAMBAHAN (Aktif saat Sedang Diproses, ringkasan saat Selesai) --}}
                <div id="modalItemsSection" style="display:none;background:#f8fafc;border:1.5px solid #cbd5e1;border-radius:10px;padding:16px;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                        <div>
                            <h5 style="margin:0;font-size:13.5px;font-weight:800;color:var(--gray-900);">
                                <i class="fas fa-boxes" style="color:#f59e0b;"></i> Barang / Sparepart Tambahan (Di Luar Paket)
                            </h5>
                            <span id="modalItemsSubtitle" style="font-size:11.5px;color:var(--gray-500);">
                                Tambahkan sparepart yang digunakan selama proses pengerjaan
                            </span>
                        </div>
                        <button type="button" id="modalReceiptBtn" onclick="switchToReceiptModal()"
                           style="background:#0f172a;color:#ffffff;padding:7px 12px;border-radius:6px;border:none;font-size:11.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-receipt"></i> Pratinjau &amp; Kirim Struk Email
                        </button>
                    </div>

                    {{-- Daftar Barang Tambahan --}}
                    <div id="modalItemsList" style="margin-bottom:10px;"></div>

                    {{-- Form Tambah Barang Baru (Hanya tampil saat status in_progress) --}}
                    <form id="modalAddItemForm" method="POST" action="" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;background:#ffffff;padding:10px;border-radius:8px;border:1px dashed #cbd5e1;">
                        @csrf
                        <input type="hidden" name="from_modal" value="detail">

                        <select name="product_id" required style="flex:2;min-width:200px;height:38px;padding:6px 12px;font-size:12.5px;border:1.5px solid #cbd5e1;border-radius:6px;background:#ffffff;color:#0f172a;outline:none;">
                            <option value="">-- Pilih Produk Tambahan --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ $prod->stock <= 0 ? 'disabled' : '' }}>
                                    {{ $prod->name }} ({{ $prod->formatted_price }} | Stok: {{ $prod->stock }})
                                </option>
                            @endforeach
                        </select>

                        <div style="display:inline-flex;align-items:center;background:#ffffff;border:1.5px solid #cbd5e1;border-radius:6px;overflow:hidden;height:38px;" title="Jumlah Barang">
                            <button type="button" onclick="adjustItemQty(-1)" style="border:none;background:#f1f5f9;color:#0f172a;width:32px;height:100%;font-size:13px;font-weight:900;cursor:pointer;display:flex;align-items:center;justify-content:center;" title="Kurangi">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="addItemQtyInput" name="quantity" value="1" min="1" max="100" required
                                   style="width:50px;height:100%;text-align:center;border:none;font-size:13.5px;font-weight:800;color:#0f172a;padding:0;outline:none;background:#ffffff;"
                                   title="Klik untuk ketik jumlah secara manual">
                            <button type="button" onclick="adjustItemQty(1)" style="border:none;background:#f1f5f9;color:#0f172a;width:32px;height:100%;font-size:13px;font-weight:900;cursor:pointer;display:flex;align-items:center;justify-content:center;" title="Tambah">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>

                        <button type="submit" style="background:#1e3a8a;color:#ffffff;border:none;height:38px;padding:0 16px;border-radius:6px;font-size:12.5px;font-weight:700;cursor:pointer;white-space:nowrap;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-plus"></i> Tambah
                        </button>
                    </form>
                </div>

                {{-- Form Update Status & Catatan --}}
                <form id="modalStatusForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" id="modalHiddenStatus">

                    <div id="modalAdminNotesGroup" style="margin-bottom:14px;">
                        <label for="modalAdminNotesInput" style="display:block;font-size:12px;font-weight:700;color:var(--gray-700);margin-bottom:4px;">
                            Catatan Bengkel untuk Pelanggan (Opsional)
                        </label>
                        <textarea name="admin_notes" id="modalAdminNotesInput" rows="2" class="form-input"
                                  placeholder="Contoh: Mekanik sedang menuju lokasi / Estimasi selesai 45 menit" style="width:100%;font-size:13px;"></textarea>
                    </div>

                    {{-- Aksi Stepper Kontekstual (Diisi dinamis oleh JS sesuai status aktif) --}}
                    <div id="modalStepActions"></div>
                </form>
            </div>

            {{-- 5. KELOLA PENGIRIMAN EMAIL (TIKET & REMINDER H-1) --}}
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:18px;margin-top:20px;">
                <div style="font-size:12px;font-weight:800;color:var(--gray-500);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-envelope" style="color:var(--accent);"></i> Status & Uji Coba Pengiriman Email
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));gap:12px;margin-bottom:14px;">
                    <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:12px;">
                        <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;">Tiket Booking Email</div>
                        <div style="font-size:12.5px;font-weight:700;margin-top:3px;" id="modalTicketEmailStatus">-</div>
                    </div>

                    <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:12px;">
                        <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;">Pengingat H-1 (Reminder)</div>
                        <div style="font-size:12.5px;font-weight:700;margin-top:3px;" id="modalReminderEmailStatus">-</div>
                    </div>

                    <div style="background:#fff;border:1px solid #cbd5e1;border-radius:8px;padding:12px;">
                        <div style="font-size:11px;font-weight:800;color:#64748b;text-transform:uppercase;">Struk Servis Email</div>
                        <div style="font-size:12.5px;font-weight:700;margin-top:3px;" id="modalReceiptEmailStatus">-</div>
                    </div>
                </div>

                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <form id="modalResendTicketForm" method="POST" action="" style="margin:0;">
                        @csrf
                        <button type="submit" style="background:#0f172a;color:#ffffff;border:none;padding:10px 16px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-paper-plane"></i> Kirim Ulang Tiket Email
                        </button>
                    </form>

                    <form id="modalSendReminderForm" method="POST" action="" style="margin:0;">
                        @csrf
                        <button type="submit" style="background:#f59e0b;color:#ffffff;border:none;padding:10px 16px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-bell"></i> Uji Kirim Reminder H-1 Sekarang
                        </button>
                    </form>

                    <form id="modalSendReceiptForm" method="POST" action="" style="margin:0;">
                        @csrf
                        <button type="submit" style="background:#16a34a;color:#ffffff;border:none;padding:10px 16px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                            <i class="fas fa-receipt"></i> Kirim Struk ke Email
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- ========================================================
     MODAL / POP UP STRUK SERVIS & TAMBAH BARANG (EMAIL)
======================================================== --}}
<div class="booking-modal-overlay" id="receiptModalOverlay" onclick="if(event.target === this) closeReceiptModal()">
    <div class="booking-modal-card" style="max-width: 920px;">

        {{-- Modal Header --}}
        <div class="booking-modal-header">
            <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <div>
                    <span style="font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:var(--gray-500);display:block;">
                        Struk Pembayaran &amp; Servis Resmi
                    </span>
                    <h3 style="margin:0;font-family:monospace;font-size:19px;font-weight:900;color:#0f172a;" id="receiptModalNumber">
                        -
                    </h3>
                </div>
                <div id="receiptModalEmailBadge"></div>
            </div>

            <button type="button" class="modal-close-btn" onclick="closeReceiptModal()" title="Tutup Pop Up Struk">
                <i class="fas fa-times"></i>
            </button>
        </div>

        {{-- Modal Body --}}
        <div class="booking-modal-body">
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));gap:20px;align-items:start;">

                {{-- KOLOM KIRI: PRATINJAU STRUK --}}
                <div id="printableReceiptPaper" style="background:#ffffff;border:2px solid var(--ink);padding:20px;font-family:'Courier New', Courier, monospace;font-size:12.5px;color:#111827;">
                    <div style="text-align:center;border-bottom:2px dashed #111827;padding-bottom:12px;margin-bottom:12px;">
                        <div style="font-family:'Archivo', sans-serif;font-size:20px;font-weight:900;letter-spacing:1px;">67 GARAGE</div>
                        <div style="font-size:11px;font-weight:700;">WORKSHOP &amp; ROADSIDE SERVICE</div>
                        <div style="font-size:11px;color:#4b5563;margin-top:2px;">Jl. Jemursari XIX E No.16, Surabaya &bull; 0817-376-767</div>
                    </div>

                    <div style="line-height:1.6;border-bottom:1px dashed #9ca3af;padding-bottom:10px;margin-bottom:10px;">
                        <div style="display:flex;justify-content:space-between;gap:8px;">
                            <span><strong>No. Struk:</strong> <span id="rcpInvNo">-</span></span>
                            <span><strong>Kode:</strong> <span id="rcpCode">-</span></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:8px;">
                            <span><strong>Pelanggan:</strong> <span id="rcpCustomer">-</span></span>
                            <span><strong>Tgl:</strong> <span id="rcpDate">-</span></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;gap:8px;">
                            <span><strong>Kendaraan:</strong> <span id="rcpVehicle">-</span></span>
                            <span><strong>Nopol:</strong> <span id="rcpPlate">-</span></span>
                        </div>
                    </div>

                    <table style="width:100%;border-collapse:collapse;font-size:12px;margin-bottom:12px;">
                        <thead>
                            <tr style="border-bottom:1.5px solid #111827;">
                                <th style="text-align:left;padding:5px 2px;">Item / Jasa</th>
                                <th style="text-align:center;padding:5px 2px;">Qty</th>
                                <th style="text-align:right;padding:5px 2px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="rcpItemsTableBody"></tbody>
                    </table>

                    <div style="border-top:2px dashed #111827;padding-top:10px;font-size:12.5px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                            <span>Subtotal Paket Servis</span>
                            <span id="rcpSubtotalService">Rp 0</span>
                        </div>
                        <div id="rcpDiscountRow" style="display:none;justify-content:space-between;margin-bottom:4px;color:#b91c1c;">
                            <span>Diskon Voucher (<span id="rcpVoucherCode">-</span>)</span>
                            <span id="rcpDiscountAmount">- Rp 0</span>
                        </div>
                        <div id="rcpExtraRow" style="display:none;justify-content:space-between;margin-bottom:4px;">
                            <span>Total Barang Tambahan</span>
                            <span id="rcpExtraTotal">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:900;border-top:2px solid #111827;border-bottom:2px solid #111827;padding:8px 0;margin-top:6px;">
                            <span>TOTAL TAGIHAN</span>
                            <span id="rcpGrandTotal">Rp 0</span>
                        </div>
                    </div>

                    <div id="rcpNotesBox" style="display:none;margin-top:10px;padding:8px;border:1px dashed #6b7280;font-size:11.5px;">
                        <strong>Catatan:</strong> <span id="rcpNotesText"></span>
                    </div>
                </div>

                {{-- KOLOM KANAN: STATUS & PENGIRIMAN STRUK KE EMAIL PELANGGAN (READ-ONLY) --}}
                <div class="receipt-sidebar-actions" style="display:flex;flex-direction:column;gap:14px;">

                    {{-- Panel Pengiriman Email --}}
                    <div style="background:#ffffff;border:2px solid #0f172a;border-radius:10px;padding:18px;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                            <i class="fas fa-envelope" style="color:#0f172a;font-size:16px;"></i>
                            <h4 style="margin:0;font-size:14px;font-weight:800;color:#0f172a;text-transform:uppercase;">
                                Kirim Struk ke Pelanggan
                            </h4>
                        </div>
                        <p style="font-size:12px;color:#64748b;line-height:1.5;margin:0 0 14px 0;">
                            Kirim dokumen struk rincian servis dan total tagihan resmi ini ke alamat email pelanggan.
                        </p>

                        <div style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:12px;margin-bottom:14px;">
                            <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:3px;">
                                Email Tujuan Pelanggan:
                            </div>
                            <strong id="rcpCustomerEmail" style="color:#0f172a;font-size:13.5px;word-break:break-all;">-</strong>
                        </div>

                        <form id="rcpSendEmailForm" method="POST" action="" style="margin:0;">
                            @csrf
                            <button type="submit" id="rcpSendEmailBtn" style="width:100%;background:#16a34a;color:#ffffff;border:none;padding:12px 16px;border-radius:8px;font-size:13.5px;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;box-shadow:0 2px 4px rgba(22,163,74,0.2);">
                                <i class="fas fa-paper-plane"></i> Kirim Struk ke Email Pelanggan
                            </button>
                        </form>
                    </div>

                    {{-- Info Mode Baca Saja & Link ke Detail & Kelola --}}
                    <div style="background:#fffbeb;border:1.5px dashed #f59e0b;border-radius:10px;padding:14px;">
                        <div style="font-size:12px;font-weight:800;color:#92400e;margin-bottom:4px;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-info-circle"></i> Ingin Ubah / Tambah Sparepart?
                        </div>
                        <p style="font-size:11.5px;color:#78350f;margin:0 0 10px 0;line-height:1.45;">
                            Tampilan struk ini bersifat <strong>pratinjau siap kirim (read-only)</strong>. Untuk menambah atau menghapus barang tambahan di luar paket, silakan kelola pada pop-up <strong>Detail &amp; Kelola</strong>.
                        </p>
                        <button type="button" onclick="switchToDetailModal()" style="width:100%;background:#ffffff;color:#0f172a;border:1.5px solid #d97706;padding:8px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                            <i class="fas fa-edit"></i> Edit Barang di Detail &amp; Kelola
                        </button>
                    </div>

                    {{-- Tombol Cetak Fisik --}}
                    <button type="button" onclick="printReceiptOnly()" style="width:100%;background:#ffffff;color:#334155;border:1.5px solid #cbd5e1;padding:8px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;">
                        <i class="fas fa-print"></i> Cetak / Simpan Fisik
                    </button>

                </div>

            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
{{-- Leaflet.js JS untuk OpenStreetMap --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script id="bookingsDataJson" type="application/json">@json($bookings->items())</script>

<script>
// Data Bookings dari Controller
let bookingsData = JSON.parse(document.getElementById('bookingsDataJson').textContent || '[]');
let modalMap = null;
let modalMarker = null;
let currentBookingIndex = null;

function formatDateTime(dateStr) {
    if (!dateStr) return '-';
    try {
        const d = new Date(dateStr);
        if (isNaN(d.getTime())) return dateStr;
        return d.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    } catch (e) {
        return dateStr;
    }
}

function openBookingModalByIndex(index) {
    currentBookingIndex = index;
    const b = bookingsData[index];
    if (!b) return;

    // 1. Set Header
    document.getElementById('modalBookingCode').textContent = '#' + b.booking_code;

    const statusBadge = document.getElementById('modalStatusBadge');
    if (b.status_label) {
        statusBadge.innerHTML = `<span style="display:inline-flex;align-items:center;gap:6px;background:${b.status_label.bg};color:${b.status_label.color};padding:4px 12px;border-radius:100px;font-size:12px;font-weight:700;"><i class="fas ${b.status_label.icon}"></i> ${b.status_label.label}</span>`;
    }

    const currentBadge = document.getElementById('modalCurrentStatusBadge');
    if (b.status_label) {
        currentBadge.innerHTML = `<span style="font-size:11px;color:var(--gray-500);">Status saat ini: <strong style="color:${b.status_label.color}">${b.status_label.label}</strong></span>`;
    }

    const emgBadge = document.getElementById('modalEmergencyBadge');
    if (b.booking_type === 'emergency') {
        emgBadge.innerHTML = `<span style="background:#fee2e2;color:#dc2626;font-size:11px;font-weight:800;padding:4px 10px;border-radius:6px;"><i class="fas fa-ambulance"></i> DARURAT</span>`;
    } else {
        emgBadge.innerHTML = '';
    }

    // 2. Set Emergency Section & OpenStreetMap
    const emgSection = document.getElementById('modalEmergencySection');
    if (b.booking_type === 'emergency' && b.latitude && b.longitude) {
        emgSection.style.display = 'block';
        document.getElementById('modalEmergencyAddress').textContent = b.emergency_address || 'Tidak ada alamat teks';
        document.getElementById('modalEmergencyPhone').textContent = b.emergency_phone || (b.user ? b.user.phone : '-');
        document.getElementById('modalCoordsText').textContent = `${b.latitude}, ${b.longitude}`;

        // WhatsApp link
        const rawPhone = (b.emergency_phone || (b.user ? b.user.phone : '')).replace(/[^0-9]/g, '');
        const formattedPhone = rawPhone.replace(/^0/, '62');
        const waBtn = document.getElementById('modalWaBtn');
        waBtn.href = `https://wa.me/${formattedPhone}?text=Halo,%20kami%20dari%20tim%20mekanik%2067%20Garage%20terkait%20panggilan%20darurat%20${b.booking_code}`;

        // Navigation Link (Google Maps)
        const navBtn = document.getElementById('modalNavBtn');
        navBtn.href = `https://www.google.com/maps/dir/?api=1&destination=${b.latitude},${b.longitude}`;

        // Render Leaflet Map
        const lat = parseFloat(b.latitude);
        const lng = parseFloat(b.longitude);

        setTimeout(() => {
            if (!modalMap) {
                modalMap = L.map('modalEmergencyMap').setView([lat, lng], 15);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(modalMap);

                const emergencyIcon = L.divIcon({
                    className: 'custom-emergency-div',
                    html: '<div class="modal-breakdown-icon"><i class="fas fa-wrench"></i></div>',
                    iconSize: [34, 34],
                    iconAnchor: [17, 17],
                    popupAnchor: [0, -18]
                });

                modalMarker = L.marker([lat, lng], { icon: emergencyIcon }).addTo(modalMap);
            } else {
                modalMap.setView([lat, lng], 15);
                modalMarker.setLatLng([lat, lng]);
            }

            modalMarker.bindPopup(`<b>Titik Mogok Pelanggan:</b><br><small>${b.emergency_address || ''}</small>`).openPopup();
            modalMap.invalidateSize();
        }, 200);

    } else {
        emgSection.style.display = 'none';
    }

    // 3. Set Pelanggan & Kendaraan
    document.getElementById('modalCustomerName').textContent = b.user ? b.user.name : '-';
    document.getElementById('modalCustomerEmail').textContent = b.user ? b.user.email : '-';
    document.getElementById('modalCustomerPhone').textContent = b.user && b.user.phone ? b.user.phone : 'Belum diatur';

    document.getElementById('modalVehicle').textContent = `${b.vehicle_brand} ${b.vehicle_model}`;
    document.getElementById('modalPlate').textContent = b.license_plate;
    let cleanDate = b.booking_date;
    if (cleanDate && cleanDate.includes('T')) {
        const parts = cleanDate.substring(0, 10).split('-');
        cleanDate = `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
    document.getElementById('modalDateTime').textContent = `${cleanDate} | ${b.booking_time} WIB`;

    // 4. Set Layanan & Keluhan
    document.getElementById('modalServiceName').textContent = b.service ? b.service.name : 'Layanan Kustom / Servis Umum';
    document.getElementById('modalServicePrice').textContent = b.service ? (b.service.formatted_price || 'Rp ' + Number(b.service.price).toLocaleString('id-ID')) : '-';

    // Set Voucher & Total
    const vBox = document.getElementById('modalVoucherBox');
    if (b.voucher_code) {
        vBox.style.display = 'block';
        document.getElementById('modalVoucherCode').textContent = b.voucher_code;
        document.getElementById('modalVoucherDiscount').textContent = '- Rp ' + Number(b.discount_amount || 0).toLocaleString('id-ID');
    } else {
        vBox.style.display = 'none';
    }
    const finalPrice = b.total_price > 0 ? b.total_price : (b.service ? b.service.price : 0);
    document.getElementById('modalTotalPrice').textContent = 'Rp ' + Number(finalPrice).toLocaleString('id-ID');

    const complaintBox = document.getElementById('modalComplaintBox');
    if (b.complaint) {
        complaintBox.style.display = 'block';
        document.getElementById('modalComplaintText').textContent = b.complaint;
    } else {
        complaintBox.style.display = 'none';
    }

    // 4B. Set Barang Tambahan & Tombol Struk
    const receiptBtn = document.getElementById('modalReceiptBtn');
    receiptBtn.href = `/admin/bookings/${b.id}/receipt`;

    const addItemForm = document.getElementById('modalAddItemForm');
    addItemForm.action = `/admin/bookings/${b.id}/items`;
    const qtyInput = document.getElementById('addItemQtyInput');
    if (qtyInput) qtyInput.value = 1;

    const itemsListEl = document.getElementById('modalItemsList');
    const items = b.items || [];
    if (items.length > 0) {
        let html = '';
        items.forEach(item => {
            const unitPrice = Number(item.unit_price || 0).toLocaleString('id-ID');
            const subTotal = Number(item.subtotal || 0).toLocaleString('id-ID');
            html += `
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;margin-bottom:6px;font-size:12.5px;">
                    <div>
                        <strong style="color:#0f172a;">${item.product_name}</strong>
                        <span style="color:#64748b;margin-left:6px;">(${item.quantity} x Rp ${unitPrice})</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <strong style="color:#b45309;">Rp ${subTotal}</strong>
                        <form method="POST" action="/admin/bookings/${b.id}/items/${item.id}" onsubmit="return confirm('Hapus item ${item.product_name}?');" style="margin:0;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="from_modal" value="detail">
                            <button type="submit" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;padding:3px 7px;border-radius:4px;cursor:pointer;font-size:11px;" title="Hapus & Kembalikan Stok">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            `;
        });
        itemsListEl.innerHTML = html;
    } else {
        itemsListEl.innerHTML = `<div style="font-size:12px;color:#94a3b8;padding:6px 0;">Belum ada barang tambahan pada servis ini.</div>`;
    }

    // 5. Set Form Action, Admin Notes & Render Stepper
    const form = document.getElementById('modalStatusForm');
    form.action = `/admin/bookings/${b.id}/status`;
    document.getElementById('modalAdminNotesInput').value = b.admin_notes || '';
    renderBookingStepper(b);

    // 6. Set Form Action Email & Status
    const resendForm = document.getElementById('modalResendTicketForm');
    resendForm.action = `/admin/bookings/${b.id}/resend-ticket`;

    const reminderForm = document.getElementById('modalSendReminderForm');
    reminderForm.action = `/admin/bookings/${b.id}/send-reminder`;

    const receiptForm = document.getElementById('modalSendReceiptForm');
    receiptForm.action = `/admin/bookings/${b.id}/send-receipt`;

    document.getElementById('modalTicketEmailStatus').innerHTML = b.ticket_sent_at
        ? `<span style="color:#16a34a;"><i class="fas fa-check-circle"></i> Terkirim (${formatDateTime(b.ticket_sent_at)})</span>`
        : `<span style="color:#64748b;"><i class="fas fa-clock"></i> Belum terkirim</span>`;

    document.getElementById('modalReminderEmailStatus').innerHTML = b.reminder_sent_at
        ? `<span style="color:#16a34a;"><i class="fas fa-check-circle"></i> Sudah Terkirim (${formatDateTime(b.reminder_sent_at)})</span>`
        : `<span style="color:#f59e0b;"><i class="fas fa-hourglass-half"></i> Menunggu Jadwal H-1</span>`;

    document.getElementById('modalReceiptEmailStatus').innerHTML = b.receipt_printed_at
        ? `<span style="color:#16a34a;"><i class="fas fa-check-circle"></i> Terkirim (${formatDateTime(b.receipt_printed_at)})</span>`
        : `<span style="color:#64748b;"><i class="fas fa-clock"></i> Belum dikirim</span>`;

    // Buka Overlay Modal
    const overlay = document.getElementById('bookingModalOverlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeBookingModal() {
    const overlay = document.getElementById('bookingModalOverlay');
    overlay.classList.remove('active');
    document.body.style.overflow = 'auto';
}

function handleOverlayClick(event) {
    if (event.target === document.getElementById('bookingModalOverlay')) {
        closeBookingModal();
    }
}

// Shortcut keyboard Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeBookingModal();
        closeReceiptModal();
    }
});

// ========================================================
// MODAL STRUK SERVIS & TAMBAH BARANG (TANPA BUKA HALAMAN BARU)
// ========================================================
function openReceiptModalByIndex(index) {
    currentBookingIndex = index;
    const b = bookingsData[index];
    if (!b) return;

    const invNo = b.receipt_number || ('INV-67G-' + String(b.id).padStart(4, '0'));
    document.getElementById('receiptModalNumber').textContent = invNo;
    document.getElementById('rcpInvNo').textContent = invNo;
    document.getElementById('rcpCode').textContent = '#' + b.booking_code;
    document.getElementById('rcpCustomer').textContent = b.user ? b.user.name : 'Pelanggan';
    document.getElementById('rcpCustomerEmail').textContent = (b.user && b.user.email) ? b.user.email : 'Email tidak tersedia';
    document.getElementById('rcpDate').textContent = new Date().toLocaleDateString('id-ID');
    document.getElementById('rcpVehicle').textContent = `${b.vehicle_brand} ${b.vehicle_model}`;
    document.getElementById('rcpPlate').textContent = b.license_plate;

    // Badge Status Email Struk
    const badgeEl = document.getElementById('receiptModalEmailBadge');
    if (b.receipt_printed_at) {
        badgeEl.innerHTML = `<span style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:4px 10px;border-radius:100px;font-size:11px;font-weight:700;"><i class="fas fa-envelope-circle-check"></i> Terkirim (${formatDateTime(b.receipt_printed_at)})</span>`;
        document.getElementById('rcpSendEmailBtn').innerHTML = `<i class="fas fa-paper-plane"></i> Kirim Ulang Struk ke Email`;
    } else {
        badgeEl.innerHTML = `<span style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;padding:4px 10px;border-radius:100px;font-size:11px;font-weight:700;"><i class="fas fa-clock"></i> Belum Dikirim</span>`;
        document.getElementById('rcpSendEmailBtn').innerHTML = `<i class="fas fa-paper-plane"></i> Kirim Struk ke Email Pelanggan`;
    }

    // Tabel Rincian Item Struk
    const serviceName = b.service ? b.service.name : 'Layanan Servis / Darurat';
    const servicePrice = Number(b.subtotal_price || (b.service ? b.service.price : 0));
    let tbodyHtml = `
        <tr style="border-bottom:1px dotted #d1d5db;">
            <td style="padding:6px 2px;">
                <strong>${serviceName}</strong>
                <div style="font-size:10.5px;color:#4b5563;">Paket Servis Utama</div>
            </td>
            <td style="text-align:center;padding:6px 2px;">1</td>
            <td style="text-align:right;padding:6px 2px;"><strong>${servicePrice.toLocaleString('id-ID')}</strong></td>
        </tr>
    `;

    const items = b.items || [];
    let extraTotal = 0;

    if (items.length > 0) {
        items.forEach(item => {
            const qty = Number(item.quantity || 1);
            const unitPrice = Number(item.unit_price || 0);
            const sub = Number(item.subtotal || (qty * unitPrice));
            extraTotal += sub;

            tbodyHtml += `
                <tr style="border-bottom:1px dotted #d1d5db;">
                    <td style="padding:6px 2px;">
                        <strong>${item.product_name}</strong>
                        <div style="font-size:10.5px;color:#4b5563;">Tambahan @ Rp ${unitPrice.toLocaleString('id-ID')}</div>
                    </td>
                    <td style="text-align:center;padding:6px 2px;">${qty}</td>
                    <td style="text-align:right;padding:6px 2px;"><strong>${sub.toLocaleString('id-ID')}</strong></td>
                </tr>
            `;
        });
    }

    document.getElementById('rcpItemsTableBody').innerHTML = tbodyHtml;

    // Ringkasan Harga
    const discount = Number(b.discount_amount || 0);
    const grandTotal = Math.max(0, servicePrice - discount) + extraTotal;

    document.getElementById('rcpSubtotalService').textContent = 'Rp ' + servicePrice.toLocaleString('id-ID');
    if (discount > 0 && b.voucher_code) {
        document.getElementById('rcpDiscountRow').style.display = 'flex';
        document.getElementById('rcpVoucherCode').textContent = b.voucher_code;
        document.getElementById('rcpDiscountAmount').textContent = '- Rp ' + discount.toLocaleString('id-ID');
    } else {
        document.getElementById('rcpDiscountRow').style.display = 'none';
    }

    if (extraTotal > 0) {
        document.getElementById('rcpExtraRow').style.display = 'flex';
        document.getElementById('rcpExtraTotal').textContent = 'Rp ' + extraTotal.toLocaleString('id-ID');
    } else {
        document.getElementById('rcpExtraRow').style.display = 'none';
    }

    document.getElementById('rcpGrandTotal').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');

    if (b.admin_notes) {
        document.getElementById('rcpNotesBox').style.display = 'block';
        document.getElementById('rcpNotesText').textContent = b.admin_notes;
    } else {
        document.getElementById('rcpNotesBox').style.display = 'none';
    }

    // Form Actions
    document.getElementById('rcpSendEmailForm').action = `/admin/bookings/${b.id}/send-receipt`;

    // Tampilkan Modal Struk
    const overlay = document.getElementById('receiptModalOverlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeReceiptModal() {
    const overlay = document.getElementById('receiptModalOverlay');
    if (overlay) {
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

function printReceiptOnly() {
    const paper = document.getElementById('printableReceiptPaper');
    if (!paper) return;

    const oldWrap = document.getElementById('printOnlyWrapper');
    if (oldWrap) oldWrap.remove();

    const wrap = document.createElement('div');
    wrap.id = 'printOnlyWrapper';
    wrap.appendChild(paper.cloneNode(true));
    document.body.appendChild(wrap);

    const cleanup = () => {
        const w = document.getElementById('printOnlyWrapper');
        if (w) w.remove();
        window.removeEventListener('afterprint', cleanup);
    };
    window.addEventListener('afterprint', cleanup);
    window.print();
}

function switchToReceiptModal() {
    const idx = currentBookingIndex;
    closeBookingModal();
    if (idx !== null) {
        openReceiptModalByIndex(idx);
    }
}

function switchToDetailModal() {
    const idx = currentBookingIndex;
    closeReceiptModal();
    if (idx !== null) {
        openBookingModalByIndex(idx);
    }
}

// Stepper Jumlah Barang Tambahan
function adjustItemQty(delta) {
    const el = document.getElementById('addItemQtyInput');
    if (!el) return;
    let val = parseInt(el.value, 10) || 1;
    val += delta;
    if (val < 1) val = 1;
    if (val > 100) val = 100;
    el.value = val;
}

// Auto-reopen modal setelah tambah/hapus barang tambahan
@if(session('open_receipt_booking_id'))
document.addEventListener('DOMContentLoaded', function() {
    const targetId = {{ (int) session('open_receipt_booking_id') }};
    const idx = bookingsData.findIndex(item => item.id === targetId);
    if (idx !== -1) openReceiptModalByIndex(idx);
});
@elseif(session('open_detail_booking_id'))
document.addEventListener('DOMContentLoaded', function() {
    const targetId = {{ (int) session('open_detail_booking_id') }};
    const idx = bookingsData.findIndex(item => item.id === targetId);
    if (idx !== -1) openBookingModalByIndex(idx);
});
@endif

// Render Stepper & Tombol Aksi Kontekstual
function renderBookingStepper(b) {
    const order = ['pending', 'confirmed', 'in_progress', 'completed'];
    const currentIdx = order.indexOf(b.status);
    const isCancelled = b.status === 'cancelled';

    document.querySelectorAll('#modalBookingStepper .stepper-step').forEach((el, idx) => {
        el.classList.remove('done', 'active', 'cancelled');
        const numEl = el.querySelector('.stepper-num');
        if (isCancelled) {
            if (idx === 0) {
                el.classList.add('cancelled');
                numEl.innerHTML = '<i class="fas fa-times"></i>';
            } else {
                numEl.textContent = idx + 1;
            }
        } else if (currentIdx !== -1) {
            if (idx < currentIdx || (b.status === 'completed' && idx === 3)) {
                el.classList.add('done');
                numEl.innerHTML = '<i class="fas fa-check"></i>';
            } else if (idx === currentIdx) {
                el.classList.add('active');
                numEl.textContent = idx + 1;
            } else {
                numEl.textContent = idx + 1;
            }
        }
    });

    // Tampilkan section Barang Tambahan saat "in_progress" (bisa tambah/hapus)
    // atau saat "completed" jika sudah ada item tambahan (ringkasan saja)
    const itemsSection = document.getElementById('modalItemsSection');
    const addItemForm = document.getElementById('modalAddItemForm');
    const itemsSubtitle = document.getElementById('modalItemsSubtitle');
    const hasItems = (b.items || []).length > 0;

    if (b.status === 'in_progress') {
        itemsSection.style.display = 'block';
        addItemForm.style.display = 'flex';
        itemsSubtitle.textContent = 'Tambahkan sparepart/produk yang dibutuhkan selama proses pengerjaan';
    } else if (b.status === 'completed' && hasItems) {
        itemsSection.style.display = 'block';
        addItemForm.style.display = 'none';
        itemsSubtitle.textContent = 'Daftar barang tambahan yang tercatat pada servis ini';
    } else {
        itemsSection.style.display = 'none';
    }

    // Tampilkan hanya tombol untuk langkah saat ini (tidak menumpuk)
    const notesGroup = document.getElementById('modalAdminNotesGroup');
    const actionsEl = document.getElementById('modalStepActions');
    notesGroup.style.display = (b.status === 'completed' || isCancelled) ? 'none' : 'block';

    if (b.status === 'pending') {
        actionsEl.innerHTML = `
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                <button type="button" class="btn-status-confirm" onclick="submitBookingStatus('confirmed')" style="flex:2;min-width:220px;padding:13px 18px;text-align:left;justify-content:flex-start;">
                    <i class="fas fa-check-circle" style="font-size:20px;"></i>
                    <div>
                        <div style="font-size:14.5px;font-weight:800;">Konfirmasi Booking</div>
                        <div style="font-size:11px;font-weight:500;opacity:0.9;">Lanjut ke tahap Dikonfirmasi</div>
                    </div>
                </button>
                <button type="button" class="btn-status-cancel" onclick="submitBookingStatus('cancelled')" style="flex:1;min-width:130px;height:52px;">
                    <i class="fas fa-times-circle"></i> Batalkan
                </button>
            </div>
        `;
    } else if (b.status === 'confirmed') {
        actionsEl.innerHTML = `
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                <button type="button" class="btn-status-progress" onclick="submitBookingStatus('in_progress')" style="flex:2;min-width:220px;padding:13px 18px;justify-content:center;font-size:14.5px;">
                    <i class="fas fa-wrench"></i> Mulai Kerjakan (Sedang Diproses)
                </button>
                <button type="button" class="btn-status-cancel" onclick="submitBookingStatus('cancelled')" style="flex:1;min-width:130px;height:48px;">
                    <i class="fas fa-times-circle"></i> Batalkan
                </button>
            </div>
        `;
    } else if (b.status === 'in_progress') {
        actionsEl.innerHTML = `
            <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
                <button type="button" class="btn-status-completed" onclick="submitBookingStatus('completed')" style="flex:2;min-width:220px;padding:13px 18px;text-align:left;justify-content:flex-start;">
                    <i class="fas fa-flag-checkered" style="font-size:20px;"></i>
                    <div>
                        <div style="font-size:14.5px;font-weight:800;">Selesaikan Servis</div>
                        <div style="font-size:11px;font-weight:500;opacity:0.9;">Tandai pekerjaan rampung &amp; finalisasi tagihan</div>
                    </div>
                </button>
                <button type="button" class="btn-status-cancel" onclick="submitBookingStatus('cancelled')" style="flex:1;min-width:130px;height:52px;">
                    <i class="fas fa-times-circle"></i> Batalkan
                </button>
            </div>
        `;
    } else if (b.status === 'completed') {
        actionsEl.innerHTML = `
            <div style="background:#f0fdf4;border:1.5px solid #86efac;border-radius:8px;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div style="color:#166534;font-size:13px;font-weight:700;">
                    <i class="fas fa-check-circle"></i> Servis telah selesai! Anda dapat melihat atau mengirim struk resmi ke pelanggan.
                </div>
                <button type="button" onclick="switchToReceiptModal()" style="background:#16a34a;color:#fff;border:none;padding:9px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                    <i class="fas fa-receipt"></i> Lihat &amp; Kirim Struk
                </button>
            </div>
        `;
    } else {
        actionsEl.innerHTML = `
            <div style="background:#fef2f2;border:1.5px solid #fecaca;border-radius:8px;padding:14px 16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div style="color:#991b1b;font-size:13px;font-weight:700;">
                    <i class="fas fa-ban"></i> Booking ini telah dibatalkan.
                </div>
                <button type="button" onclick="submitBookingStatus('pending')" style="background:#ffffff;color:#0f172a;border:1.5px solid #cbd5e1;padding:8px 14px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">
                    <i class="fas fa-undo"></i> Aktifkan Ulang
                </button>
            </div>
        `;
    }
}

// Submit Status langsung dari tombol pilihan (Tanpa Dropdown!)
function submitBookingStatus(newStatus) {
    const statusNames = {
        'pending': 'Menunggu Konfirmasi',
        'confirmed': 'Konfirmasi Booking',
        'completed': 'Sudah Selesai',
        'in_progress': 'Sedang Dikerjakan',
        'cancelled': 'Batalkan Booking'
    };

    const confirmMsg = `Yakin ingin mengubah status booking ini menjadi "${statusNames[newStatus] || newStatus}"?`;
    if (!confirm(confirmMsg)) {
        return;
    }

    document.getElementById('modalHiddenStatus').value = newStatus;
    document.getElementById('modalStatusForm').submit();
}

// ========================================================
// LIVE AJAX POLLING (OTOMATIS MUAT BOOKING BARU TANPA REFRESH)
// ========================================================
(function () {
    let lastSignature = null;
    let lastLatestId = null;

    function showAdminLiveToast(msg) {
        const toast = document.createElement('div');
        toast.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;background:#0f172a;color:#fff;border:2px solid #f59e0b;padding:10px 16px;border-radius:8px;font-size:13px;font-weight:700;box-shadow:0 8px 24px rgba(0,0,0,0.25);';
        toast.innerHTML = '<i class="fas fa-bell" style="color:#f59e0b;margin-right:6px;"></i> ' + msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4500);
    }

    function isAnyModalOpen() {
        const m1 = document.getElementById('bookingModalOverlay');
        const m2 = document.getElementById('receiptModalOverlay');
        return (m1 && m1.classList.contains('active')) || (m2 && m2.classList.contains('active'));
    }

    async function pollAdminBookings() {
        try {
            const params = new URLSearchParams(window.location.search);
            const pollUrl = `{{ route('admin.bookings.poll') }}?${params.toString()}`;
            const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            if (lastSignature === null) {
                lastSignature = data.signature;
                lastLatestId = data.latest_id;
                return;
            }

            if (data.signature !== lastSignature && !isAnyModalOpen()) {
                const pageRes = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!pageRes.ok) return;
                const html = await pageRes.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');

                const newChips = doc.getElementById('adminFilterChips');
                const curChips = document.getElementById('adminFilterChips');
                if (newChips && curChips) curChips.innerHTML = newChips.innerHTML;

                const newCard = doc.getElementById('adminBookingsCard');
                const curCard = document.getElementById('adminBookingsCard');
                if (newCard && curCard) curCard.innerHTML = newCard.innerHTML;

                const newJsonEl = doc.getElementById('bookingsDataJson');
                if (newJsonEl) {
                    bookingsData = JSON.parse(newJsonEl.textContent || '[]');
                }

                if (lastLatestId !== null && data.latest_id > lastLatestId) {
                    showAdminLiveToast('Booking baru masuk! Tabel diperbarui otomatis.');
                } else {
                    showAdminLiveToast('Data booking diperbarui otomatis.');
                }

                lastSignature = data.signature;
                lastLatestId = data.latest_id;
            }
        } catch (e) {
            // Abaikan error jaringan sementara
        }
    }

    setInterval(pollAdminBookings, 5000);
})();
</script>
@endsection
