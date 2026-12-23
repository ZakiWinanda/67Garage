@extends('layouts.app')

@section('title', 'Tiket Booking #' . $booking->booking_code . ' — 67 Garage')

@section('styles')
@if($booking->booking_type === 'emergency' && $booking->latitude && $booking->longitude)
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    #emergencyTicketMap {
        height: 280px;
        width: 100%;
        border-radius: 10px;
        border: 1px solid var(--gray-300);
        margin-top: 10px;
        z-index: 5;
    }
    .custom-breakdown-icon {
        background: #dc2626;
        color: #ffffff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #ffffff;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        font-size: 14px;
    }
</style>
@endif
@endsection

@section('content')
<div style="background:var(--gray-50);min-height:90vh;padding:clamp(24px, 4vw, 48px) clamp(12px, 3vw, 20px);">
    <div style="max-width:760px;margin:0 auto;">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="background:#dcfce7;border:1px solid #bbf7d0;color:#166534;padding:14px 18px;border-radius:10px;margin-bottom:24px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-check-circle" style="font-size:18px;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        {{-- Navigation Actions --}}
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
            <a href="{{ route('booking.history') }}" style="font-size:13px;color:var(--gray-600);display:inline-flex;align-items:center;gap:6px;text-decoration:none;">
                <i class="fas fa-list"></i> Lihat Semua Riwayat Booking
            </a>
            <button onclick="window.print()" style="font-size:13px;background:var(--white);border:1px solid var(--gray-300);padding:6px 14px;border-radius:6px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                <i class="fas fa-print"></i> Cetak Tiket
            </button>
        </div>

        {{-- TICKET CARD (The Physical Workshop Job Docket) --}}
        <div style="background:#ffffff;border:2px solid var(--ink);box-shadow:8px 8px 0px 0px var(--accent);" id="bookingTicket">

            {{-- Header --}}
            <div style="background:var(--bg-dark);color:#ffffff;padding:24px 28px;border-bottom:2px solid var(--ink);">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:14px;">
                    <div>
                        <div style="font-size:11px;font-weight:800;font-stretch:75%;letter-spacing:0.06em;text-transform:uppercase;color:{{ $booking->booking_type === 'emergency' ? 'var(--accent-red)' : 'var(--accent)' }};margin-bottom:6px;display:flex;align-items:center;gap:6px;">
                            {{ $booking->booking_type === 'emergency' ? 'DOKET PANGGILAN DARURAT' : 'LEMBAR PENERIMAAN KENDARAAN' }}
                        </div>
                        <h1 style="font-family:var(--font-sans);font-stretch:65%;font-size:32px;font-weight:900;margin:0;letter-spacing:-0.01em;color:#ffffff;">
                            #{{ $booking->booking_code }}
                        </h1>
                    </div>
                    <div>
                        @php $st = $booking->status_label; @endphp
                        <span class="status-tag status-{{ $booking->status }}">
                            {{ $st['label'] }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div style="padding:28px;">

                {{-- Status Alert Box --}}
                @if($booking->status === 'pending')
                    <div style="background:#fef3c7;border-left:4px solid #f59e0b;padding:12px 16px;border-radius:6px;margin-bottom:24px;font-size:13px;color:#92400e;">
                        <i class="fas fa-info-circle"></i> Reservasi Anda sedang menunggu konfirmasi staf bengkel. Mohon datang tepat waktu sesuai jadwal yang tertera di bawah.
                    </div>
                @elseif($booking->status === 'confirmed')
                    <div style="background:#dbeafe;border-left:4px solid #2563eb;padding:12px 16px;border-radius:6px;margin-bottom:24px;font-size:13px;color:#1e40af;">
                        <i class="fas fa-check-circle"></i> Jadwal booking Anda telah <strong>dikonfirmasi</strong> oleh tim bengkel. Silakan datang langsung ke 67 Garage.
                    </div>
                @endif

                {{-- Info Grid --}}
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:24px;margin-bottom:28px;">

                    {{-- Waktu & Lokasi --}}
                    <div>
                        <h3 style="font-size:13px;font-weight:800;text-transform:uppercase;color:var(--gray-400);letter-spacing:1px;margin:0 0 12px 0;">
                            {{ $booking->booking_type === 'emergency' ? 'WAKTU & TITIK JEMPUT DARURAT' : 'JADWAL KEDATANGAN' }}
                        </h3>
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                            <div style="width:40px;height:40px;background:{{ $booking->booking_type === 'emergency' ? '#fee2e2' : '#f3f4f6' }};border-radius:8px;display:flex;align-items:center;justify-content:center;color:{{ $booking->booking_type === 'emergency' ? '#dc2626' : '#1e3a8a' }};font-size:18px;">
                                <i class="fas {{ $booking->booking_type === 'emergency' ? 'fa-ambulance' : 'fa-calendar-alt' }}"></i>
                            </div>
                            <div>
                                <div style="font-size:15px;font-weight:700;color:var(--gray-900);">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}
                                </div>
                                <div style="font-size:13px;color:var(--gray-500);">
                                    Waktu: <strong>{{ $booking->booking_time }} WIB</strong>
                                </div>
                            </div>
                        </div>

                        @if($booking->booking_type === 'emergency')
                            <div style="font-size:12px;color:var(--gray-700);line-height:1.5;background:#fef2f2;border:1px solid #fee2e2;padding:12px;border-radius:8px;">
                                <div style="font-weight:700;color:#991b1b;margin-bottom:4px;">
                                    <i class="fas fa-map-marker-alt" style="color:#dc2626;"></i> Lokasi Mogok (Surabaya):
                                </div>
                                <div style="margin-bottom:6px;">{{ $booking->emergency_address }}</div>
                                @if($booking->emergency_phone)
                                    <div style="font-weight:600;color:#1e3a8a;">
                                        <i class="fas fa-phone"></i> Kontak Darurat: {{ $booking->emergency_phone }}
                                    </div>
                                @endif
                                @if($booking->latitude && $booking->longitude)
                                    <div style="margin-top:8px;">
                                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $booking->latitude }},{{ $booking->longitude }}" target="_blank"
                                           style="display:inline-flex;align-items:center;gap:6px;background:#2563eb;color:#ffffff;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;">
                                            <i class="fas fa-directions"></i> Buka Rute Penjemputan di Maps
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div style="font-size:12px;color:var(--gray-600);line-height:1.5;background:var(--gray-50);padding:10px 12px;border-radius:8px;">
                                <i class="fas fa-map-marker-alt" style="color:#dc2626;"></i> <strong>Lokasi Bengkel 67 Garage:</strong><br>
                                Jl. Jemursari XIX E No.16, Jemur Wonosari, Kec. Wonocolo, Surabaya, Jawa Timur 60237 (Telp: 0817-376-767)
                            </div>
                        @endif
                    </div>

                    {{-- Kendaraan --}}
                    <div>
                        <h3 style="font-size:13px;font-weight:800;text-transform:uppercase;color:var(--gray-400);letter-spacing:1px;margin:0 0 12px 0;">
                            DATA KENDARAAN
                        </h3>
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                            <div style="width:40px;height:40px;background:#f3f4f6;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#1e3a8a;font-size:18px;">
                                <i class="fas fa-car"></i>
                            </div>
                            <div>
                                <div style="font-size:15px;font-weight:700;color:var(--gray-900);">
                                    {{ $booking->vehicle_brand }} {{ $booking->vehicle_model }}
                                </div>
                                <div style="display:inline-block;background:#000;color:#fff;font-family:monospace;font-weight:800;font-size:12px;padding:2px 8px;border-radius:4px;margin-top:2px;">
                                    {{ $booking->license_plate }}
                                </div>
                            </div>
                        </div>

                        <div style="font-size:13px;color:var(--gray-600);">
                            <strong>Pemilik:</strong> {{ $booking->user->name }} ({{ $booking->user->email }})
                        </div>
                    </div>
                </div>

                {{-- Layanan Terpilih --}}
                <div style="border-top:1px dashed var(--gray-300);padding-top:20px;margin-bottom:24px;">
                    <h3 style="font-size:13px;font-weight:800;text-transform:uppercase;color:var(--gray-400);letter-spacing:1px;margin:0 0 12px 0;">
                        PAKET LAYANAN
                    </h3>

                    @if($booking->services->isNotEmpty())
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach($booking->services as $svc)
                                <div style="display:flex;justify-content:space-between;align-items:center;background:var(--gray-50);padding:12px 18px;border-radius:10px;">
                                    <div>
                                        <div style="font-weight:700;font-size:15px;color:var(--gray-900);">{{ $svc->name }}</div>
                                        <div style="font-size:12px;color:var(--gray-500);margin-top:2px;">
                                            Kategori: {{ $svc->category }} &bull; Estimasi: ~{{ $svc->pivot->estimated_duration ?? $svc->estimated_duration }} menit
                                        </div>
                                    </div>
                                    <div style="font-family:var(--font-mono);font-size:15px;font-weight:900;color:#b45309;">
                                        Rp {{ number_format((float) ($svc->pivot->price ?? $svc->price), 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div style="margin-top:8px;font-size:12px;font-weight:700;color:#92400e;text-align:right;">
                            <i class="fas fa-clock"></i> Total Estimasi Pengerjaan: ~{{ $booking->total_estimated_duration }} menit
                        </div>
                    @elseif($booking->service)
                        <div style="display:flex;justify-content:space-between;align-items:center;background:var(--gray-50);padding:14px 18px;border-radius:10px;">
                            <div>
                                <div style="font-weight:700;font-size:15px;color:var(--gray-900);">{{ $booking->service->name }}</div>
                                <div style="font-size:12px;color:var(--gray-500);margin-top:2px;">
                                    Kategori: {{ $booking->service->category }} &bull; Estimasi: ~{{ $booking->service->estimated_duration }} menit
                                </div>
                            </div>
                            <div style="font-family:var(--font-mono);font-size:16px;font-weight:900;color:#b45309;">
                                {{ $booking->service->formatted_price }}
                            </div>
                        </div>
                    @else
                        <div style="color:var(--gray-500);font-size:13px;">Layanan Kustom / Road Assist</div>
                    @endif

                    @if($booking->complaint)
                        <div style="margin-top:14px;background:#fefce8;border:1px solid #fef08a;padding:12px 16px;border-radius:8px;font-size:13px;color:#713f12;">
                            <strong style="display:block;margin-bottom:2px;"><i class="fas fa-comment-alt"></i> Catatan / Keluhan Pelanggan:</strong>
                            {{ $booking->complaint }}
                        </div>
                    @endif

                    @if($booking->admin_notes)
                        <div style="margin-top:10px;background:#f0fdf4;border:1px solid #bbf7d0;padding:12px 16px;border-radius:8px;font-size:13px;color:#166534;">
                            <strong style="display:block;margin-bottom:2px;"><i class="fas fa-clipboard-check"></i> Catatan dari Bengkel:</strong>
                            {{ $booking->admin_notes }}
                        </div>
                    @endif

                    {{-- RINCIAN BIAYA & VOUCHER --}}
                    <div style="margin-top:16px;background:var(--gray-50);border:1px solid var(--gray-200);border-radius:10px;padding:16px 20px;">
                        <div style="font-size:12px;font-weight:800;text-transform:uppercase;color:var(--gray-500);letter-spacing:0.05em;margin-bottom:10px;">
                            RINGKASAN BIAYA & PEMBAYARAN
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:14px;color:var(--gray-700);margin-bottom:6px;">
                            <span>Subtotal Layanan:</span>
                            <span style="font-weight:700;">{{ $booking->formatted_subtotal_price }}</span>
                        </div>

                        @if($booking->voucher_code || $booking->discount_amount > 0)
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:14px;color:#16a34a;margin-bottom:6px;">
                                <span style="display:inline-flex;align-items:center;gap:6px;">
                                    <i class="fas fa-ticket-alt"></i> Diskon Voucher (<strong>{{ $booking->voucher_code }}</strong>):
                                </span>
                                <span style="font-weight:800;">- {{ $booking->formatted_discount_amount }}</span>
                            </div>
                        @endif

                        <div style="height:1px;background:var(--gray-300);margin:8px 0;"></div>
                        <div style="display:flex;justify-content:space-between;font-size:16px;font-weight:900;color:var(--gray-900);">
                            <span>Total Pembayaran:</span>
                            <span style="color:#b45309;font-size:18px;">{{ $booking->formatted_total_price }}</span>
                        </div>
                    </div>
                </div>

                @if($booking->booking_type === 'emergency' && $booking->latitude && $booking->longitude)
                    <div style="border-top:1px dashed var(--gray-300);padding-top:20px;margin-bottom:24px;">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                            <h3 style="font-size:13px;font-weight:800;text-transform:uppercase;color:var(--gray-400);letter-spacing:1px;margin:0;">
                                <i class="fas fa-map-marked-alt" style="color:#dc2626;"></i> PETA TITIK LOKASI MOGOK (OPENSTREETMAP SURABAYA)
                            </h3>
                            <span style="font-size:11px;color:var(--gray-500);font-family:monospace;">
                                {{ $booking->latitude }}, {{ $booking->longitude }}
                            </span>
                        </div>
                        <div id="emergencyTicketMap"></div>
                    </div>
                @endif

                {{-- Action Cancel if Pending --}}
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-top:1px solid var(--gray-100);padding-top:20px;">
                    <a href="{{ route('booking.create') }}" style="font-size:13px;color:#0f172a;font-weight:800;text-decoration:none;">
                        <i class="fas fa-plus-circle" style="color:var(--yellow-dark)"></i> Buat Booking Baru Lainnya
                    </a>

                    @if($booking->status === 'pending')
                        <form action="{{ route('booking.cancel', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan jadwal booking ini?');">
                            @csrf
                            <button type="submit" style="background:#fee2e2;color:#dc2626;border:none;padding:8px 16px;border-radius:6px;font-size:13px;font-weight:700;cursor:pointer;">
                                <i class="fas fa-times-circle"></i> Batalkan Booking
                            </button>
                        </form>
                    @endif
                </div>

            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
@if($booking->booking_type === 'emergency' && $booking->latitude && $booking->longitude)
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const lat = {{ $booking->latitude }};
    const lng = {{ $booking->longitude }};

    const map = L.map('emergencyTicketMap').setView([lat, lng], 15);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    const emergencyIcon = L.divIcon({
        className: 'custom-emergency-div',
        html: '<div class="custom-breakdown-icon"><i class="fas fa-wrench"></i></div>',
        iconSize: [32, 32],
        iconAnchor: [16, 16],
        popupAnchor: [0, -18]
    });

    const marker = L.marker([lat, lng], { icon: emergencyIcon }).addTo(map);
    marker.bindPopup("<b>Titik Jemput:</b><br>{{ addslashes($booking->emergency_address) }}").openPopup();
});
</script>
@endif
@endsection
