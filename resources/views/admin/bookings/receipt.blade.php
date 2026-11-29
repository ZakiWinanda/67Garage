@extends('admin.layout')

@section('title', 'Struk Servis #' . $booking->booking_code)
@section('page-title', 'Struk Pembayaran & Servis')

@section('styles')
<style>
    .receipt-wrapper {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 960px) {
        .receipt-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* Struk Paper Styling */
    .receipt-paper {
        background: #ffffff;
        border: 2px solid var(--ink);
        padding: 32px;
        max-width: 680px;
        width: 100%;
        margin: 0 auto;
        box-shadow: 6px 6px 0px 0px rgba(0,0,0,0.08);
        font-family: 'Courier New', Courier, monospace;
        color: #111827;
    }
    .receipt-header {
        text-align: center;
        border-bottom: 2px dashed #111827;
        padding-bottom: 16px;
        margin-bottom: 16px;
    }
    .receipt-brand {
        font-family: 'Archivo', sans-serif;
        font-size: 24px;
        font-weight: 900;
        letter-spacing: 1px;
        margin: 0;
    }
    .receipt-meta {
        font-size: 13px;
        line-height: 1.6;
        border-bottom: 1px dashed #9ca3af;
        padding-bottom: 12px;
        margin-bottom: 14px;
    }
    .receipt-meta-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
    }
    .receipt-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 14px;
    }
    .receipt-table th {
        text-align: left;
        border-bottom: 1.5px solid #111827;
        padding: 6px 4px;
        font-size: 12px;
        text-transform: uppercase;
    }
    .receipt-table td {
        padding: 8px 4px;
        border-bottom: 1px dotted #d1d5db;
        vertical-align: top;
    }
    .receipt-summary {
        border-top: 2px dashed #111827;
        padding-top: 12px;
        font-size: 13px;
    }
    .receipt-summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }
    .receipt-grand-total {
        display: flex;
        justify-content: space-between;
        font-size: 18px;
        font-weight: 900;
        border-top: 2px solid #111827;
        border-bottom: 2px solid #111827;
        padding: 10px 0;
        margin-top: 8px;
    }
    .receipt-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 12px;
        color: #4b5563;
        line-height: 1.5;
    }

    /* Print Mode CSS */
    @media print {
        body * {
            visibility: hidden;
        }
        .admin-sidebar, .admin-topbar, .no-print {
            display: none !important;
        }
        .admin-main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        #printableReceipt, #printableReceipt * {
            visibility: visible;
        }
        #printableReceipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 100%;
            border: none;
            box-shadow: none;
            padding: 12px;
        }
    }
</style>
@endsection

@section('content')

{{-- Top Bar Action --}}
<div class="no-print" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Booking
    </a>

    <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
        @if($booking->receipt_printed_at)
            <span style="background:#dcfce7;color:#166534;border:1px solid #86efac;padding:7px 12px;font-size:12px;font-weight:700;">
                <i class="fas fa-envelope-circle-check"></i> Terkirim ke Email ({{ $booking->receipt_printed_at->format('d/m H:i') }})
            </span>
        @else
            <span style="background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;padding:7px 12px;font-size:12px;font-weight:700;">
                <i class="fas fa-clock"></i> Struk Belum Dikirim ke Email
            </span>
        @endif

        @if($booking->status !== 'completed')
            <span style="background:#fef3c7;color:#92400e;border:1px solid #f59e0b;padding:7px 12px;font-size:12px;font-weight:700;">
                <i class="fas fa-info-circle"></i> Status: {{ $booking->status_label['label'] }}
            </span>
        @endif

        <form action="{{ route('admin.bookings.send-receipt', $booking) }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" style="background:#0f172a;color:#ffffff;border:2px solid #0f172a;padding:10px 20px;font-size:13px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:8px;">
                <i class="fas fa-paper-plane"></i> {{ $booking->receipt_printed_at ? 'Kirim Ulang Struk ke Email' : 'Kirim Struk ke Email Pelanggan' }}
            </button>
        </form>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="no-print" style="background:#dcfce7;border:1px solid #86efac;color:#166534;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:13.5px;font-weight:600;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="no-print" style="background:#fee2e2;border:1px solid #fecaca;color:#991b1b;padding:12px 18px;border-radius:8px;margin-bottom:16px;font-size:13.5px;font-weight:600;">
        <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
    </div>
@endif

<div class="receipt-wrapper">

    {{-- LEFT: PRINTABLE RECEIPT PAPER --}}
    <div id="printableReceipt" class="receipt-paper">
        <div class="receipt-header">
            <h2 class="receipt-brand">67 GARAGE</h2>
            <div style="font-size:12px;font-weight:700;letter-spacing:0.5px;">WORKSHOP & ROADSIDE SERVICE</div>
            <div style="font-size:11.5px;color:#374151;margin-top:4px;">
                Jl. Jemursari XIX E No.16, Wonocolo, Surabaya<br>
                Hotline / WhatsApp: 0812-9730-6767
            </div>
        </div>

        <div class="receipt-meta">
            <div class="receipt-meta-row">
                <span><strong>No. Struk:</strong> {{ $booking->receipt_number }}</span>
                <span><strong>Tgl Cetak:</strong> {{ now()->format('d/m/Y H:i') }}</span>
            </div>
            <div class="receipt-meta-row">
                <span><strong>Kode Booking:</strong> {{ $booking->booking_code }}</span>
                <span><strong>Status:</strong> {{ strtoupper($booking->status_label['label']) }}</span>
            </div>
            <div class="receipt-meta-row">
                <span><strong>Pelanggan:</strong> {{ $booking->user?->name ?? 'Pelanggan' }}</span>
                <span><strong>Telp:</strong> {{ $booking->user?->phone ?? ($booking->emergency_phone ?? '-') }}</span>
            </div>
            <div class="receipt-meta-row">
                <span><strong>Kendaraan:</strong> {{ $booking->vehicle_brand }} {{ $booking->vehicle_model }}</span>
                <span><strong>No. Polisi:</strong> {{ $booking->license_plate }}</span>
            </div>
        </div>

        {{-- Detail Item Paket & Tambahan --}}
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>Deskripsi Item / Jasa</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Harga</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                {{-- 1. Paket Servis Utama --}}
                <tr>
                    <td>
                        <strong>{{ $booking->service ? $booking->service->name : 'Layanan Servis / Darurat' }}</strong>
                        <div style="font-size:11px;color:#4b5563;">Paket Servis Utama</div>
                    </td>
                    <td style="text-align:center;">1</td>
                    <td style="text-align:right;">{{ number_format((float)($booking->subtotal_price ?? 0), 0, ',', '.') }}</td>
                    <td style="text-align:right;"><strong>{{ number_format((float)($booking->subtotal_price ?? 0), 0, ',', '.') }}</strong></td>
                </tr>

                {{-- 2. Barang / Sparepart Tambahan --}}
                @foreach($booking->items as $item)
                <tr>
                    <td>
                        <strong>{{ $item->product_name }}</strong>
                        <div style="font-size:11px;color:#4b5563;">Sparepart / Produk Tambahan</div>
                    </td>
                    <td style="text-align:center;">{{ $item->quantity }}</td>
                    <td style="text-align:right;">{{ number_format((float)$item->unit_price, 0, ',', '.') }}</td>
                    <td style="text-align:right;"><strong>{{ number_format((float)$item->subtotal, 0, ',', '.') }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Ringkasan Total --}}
        <div class="receipt-summary">
            <div class="receipt-summary-row">
                <span>Subtotal Paket Servis</span>
                <span>Rp {{ number_format((float)($booking->subtotal_price ?? 0), 0, ',', '.') }}</span>
            </div>

            @if(($booking->discount_amount ?? 0) > 0)
            <div class="receipt-summary-row" style="color:#b91c1c;">
                <span>Diskon Voucher ({{ $booking->voucher_code }})</span>
                <span>- Rp {{ number_format((float)$booking->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            @if(($booking->additional_items_total ?? 0) > 0)
            <div class="receipt-summary-row">
                <span>Total Barang Tambahan ({{ $booking->items->count() }} item)</span>
                <span>Rp {{ number_format((float)$booking->additional_items_total, 0, ',', '.') }}</span>
            </div>
            @endif

            <div class="receipt-grand-total">
                <span>TOTAL TAGIHAN</span>
                <span>Rp {{ number_format((float)$booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($booking->admin_notes)
        <div style="margin-top:12px;padding:8px 10px;border:1px dashed #6b7280;font-size:12px;">
            <strong>Catatan Mekanik / Bengkel:</strong><br>
            {{ $booking->admin_notes }}
        </div>
        @endif

        <div class="receipt-footer">
            <div>*** TERIMA KASIH ATAS KEPERCAYAAN ANDA ***</div>
            <div>Simpan struk ini sebagai bukti resmi layanan &amp; garansi servis 67 Garage Surabaya.</div>
        </div>
    </div>

    {{-- RIGHT: TAMBAH BARANG TAMBAHAN KE STRUK (NON-PRINT) --}}
    <div class="no-print" style="background:#ffffff;border:2px solid var(--ink);padding:20px;box-shadow:4px 4px 0px 0px rgba(0,0,0,0.06);">
        <h3 style="margin:0 0 6px 0;font-size:15px;font-weight:900;text-transform:uppercase;">
            <i class="fas fa-plus-circle" style="color:#f59e0b;"></i> Tambah Barang / Sparepart
        </h3>
        <p style="font-size:12px;color:var(--gray-500);margin:0 0 16px 0;">
            Tambahkan suku cadang di luar paket (misal: busi, kampas rem, oli) agar otomatis masuk ke dalam rincian struk.
        </p>

        {{-- Form Tambah Barang --}}
        <form action="{{ route('admin.bookings.items.add', $booking) }}" method="POST" style="margin-bottom:20px;padding-bottom:16px;border-bottom:1px dashed var(--gray-300);">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px;">Pilih Produk Tambahan</label>
                <select name="product_id" class="form-input" required style="width:100%;font-size:13px;">
                    <option value="">-- Pilih Produk dari Inventaris --</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" {{ $prod->stock <= 0 ? 'disabled' : '' }}>
                            {{ $prod->name }} — {{ $prod->formatted_price }} (Stok: {{ $prod->stock }} {{ $prod->unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="margin-bottom:12px;">
                <label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px;">Jumlah (Qty)</label>
                <input type="number" name="quantity" class="form-input" value="1" min="1" max="100" required style="width:100%;font-size:13px;">
            </div>

            <button type="submit" style="width:100%;background:#1e3a8a;color:#ffffff;border:none;padding:10px 14px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
                <i class="fas fa-cart-plus"></i> Tambahkan ke Struk
            </button>
        </form>

        {{-- Daftar Barang Tambahan Saat Ini --}}
        <div style="font-size:12px;font-weight:800;text-transform:uppercase;color:var(--gray-600);margin-bottom:10px;">
            Barang Tambahan Terdaftar ({{ $booking->items->count() }})
        </div>

        @forelse($booking->items as $item)
            <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;background:#f8fafc;border:1px solid #e2e8f0;margin-bottom:8px;gap:8px;">
                <div>
                    <div style="font-size:12.5px;font-weight:700;color:#0f172a;">{{ $item->product_name }}</div>
                    <div style="font-size:11px;color:#64748b;">
                        {{ $item->quantity }} x {{ $item->formatted_unit_price }} = <strong style="color:#b45309;">{{ $item->formatted_subtotal }}</strong>
                    </div>
                </div>
                <form action="{{ route('admin.bookings.items.remove', [$booking, $item]) }}" method="POST" onsubmit="return confirm('Hapus {{ $item->product_name }} dari struk?');" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Hapus item & kembalikan stok" style="background:#fee2e2;color:#dc2626;border:1px solid #fecaca;padding:5px 8px;border-radius:4px;cursor:pointer;font-size:11px;">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </form>
            </div>
        @empty
            <div style="font-size:12px;color:#94a3b8;text-align:center;padding:14px;border:1px dashed #cbd5e1;">
                Belum ada barang tambahan pada servis ini.
            </div>
        @endforelse
    </div>

</div>
@endsection

