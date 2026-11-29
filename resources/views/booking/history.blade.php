@extends('layouts.app')

@section('title', 'Riwayat Reservasi Servis — 67 Garage')

@section('content')
<div style="background:var(--bg);min-height:90vh;padding:clamp(20px, 4vw, 40px) clamp(12px, 3vw, 20px);">
    <div style="max-width:980px;margin:0 auto;">

        {{-- Header --}}
        <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:28px;flex-wrap:wrap;gap:16px;border-bottom:2px solid var(--ink);padding-bottom:16px;">
            <div>
                <div style="font-size:11px;font-weight:800;font-stretch:75%;text-transform:uppercase;letter-spacing:0.06em;color:var(--accent);margin-bottom:4px;">
                    PORTAL PELANGGAN 67G
                </div>
                <h1 style="font-family:var(--font-sans);font-stretch:68%;font-size:clamp(1.8rem, 3vw, 2.5rem);font-weight:800;color:var(--ink);letter-spacing:-0.02em;margin:0 0 6px 0;line-height:0.95;">
                    RIWAYAT RESERVASI & TIKET SERVIS
                </h1>
                <p style="font-size:14px;color:var(--ink-secondary);margin:0;">
                    Pantau status verifikasi dan pengerjaan mekanik langsung pada kartu manifest berikut.
                </p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm">
                + Reservasi Servis Baru
            </a>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
            <div style="background:#dcfce7;border:2px solid #16a34a;color:#166534;padding:12px 18px;margin-bottom:20px;font-size:14px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-check-circle" style="font-size:16px;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if($bookings->isEmpty())
            <div style="background:#ffffff;border:2px solid var(--ink);padding:48px 24px;text-align:center;box-shadow:4px 4px 0px 0px rgba(0,0,0,0.06);">
                <h3 style="font-size:1.5rem;font-weight:800;margin-bottom:8px;">BELUM ADA RIWAYAT RESERVASI</h3>
                <p style="font-size:14px;color:var(--ink-secondary);margin-bottom:24px;max-width:440px;margin-left:auto;margin-right:auto;">
                    Anda belum pernah membuat reservasi servis kendaraan atau panggilan darurat di 67 Garage.
                </p>
                <a href="{{ route('booking.create') }}" class="btn btn-primary">
                    Buat Reservasi Sekarang
                </a>
            </div>
        @else
            <div style="display:flex;flex-direction:column;gap:16px;">
                @foreach($bookings as $b)
                    @php $st = $b->status_label; @endphp
                    <div style="background:#ffffff;border:2px solid var(--ink);padding:20px 24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;box-shadow:5px 5px 0px 0px var(--accent);">
                        <div style="display:flex;align-items:center;gap:18px;flex:1;min-width:280px;">
                            <div>
                                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
                                    <span style="font-family:var(--font-sans);font-weight:800;font-stretch:70%;font-size:16px;color:{{ $b->booking_type === 'emergency' ? 'var(--accent-red)' : 'var(--ink)' }};">
                                        #{{ $b->booking_code }}
                                    </span>
                                    <span class="status-tag status-{{ $b->status }}">
                                        {{ $st['label'] }}
                                    </span>
                                    @if($b->booking_type === 'emergency')
                                        <span class="status-tag status-cancelled">
                                            DARURAT
                                        </span>
                                    @endif
                                </div>
                                <div style="font-size:16px;font-weight:800;color:var(--ink);">
                                    {{ $b->vehicle_brand }} {{ $b->vehicle_model }}
                                    <span class="tabular" style="font-size:13px;background:var(--surface-tint);border:1px solid var(--line);color:var(--ink);padding:2px 8px;font-weight:700;margin-left:4px;">
                                        {{ $b->license_plate }}
                                    </span>
                                </div>
                                <div style="font-size:13px;color:var(--ink-secondary);margin-top:4px;">
                                    Layanan: <strong style="color:var(--ink);">{{ $b->service ? $b->service->name : 'Servis Umum / Roadside' }}</strong>
                                </div>
                                @if($b->voucher_code)
                                    <div style="font-size:12px;color:#16a34a;margin-top:3px;font-weight:700;">
                                        <i class="fas fa-ticket-alt"></i> Voucher: {{ $b->voucher_code }} (Hemat {{ $b->formatted_discount_amount }})
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div style="text-align:right;min-width:180px;">
                            <div style="font-size:13px;font-weight:700;color:var(--ink);" class="tabular">
                                {{ \Carbon\Carbon::parse($b->booking_date)->translatedFormat('d M Y') }}
                            </div>
                            <div style="font-size:12px;color:var(--ink-secondary);margin-top:2px;" class="tabular">
                                Jam Kedatangan: <strong>{{ $b->booking_time }} WIB</strong>
                            </div>
                            <div style="margin-top:10px;">
                                <a href="{{ route('booking.show', $b) }}" class="btn btn-outline btn-sm">
                                    Buka Lembar Tiket &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div style="margin-top:28px;">
                {{ $bookings->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
