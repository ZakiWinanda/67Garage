<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Servis Resmi 67 Garage</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">

    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" border="0" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    {{-- HEADER BENGKEL --}}
                    <tr>
                        <td style="background-color:#0f172a;padding:28px 32px;text-align:left;border-bottom:3px solid #f59e0b;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div style="font-size:22px;font-weight:900;letter-spacing:1px;color:#ffffff;text-transform:uppercase;">
                                            67 <span style="color:#f59e0b;">GARAGE</span>
                                        </div>
                                        <div style="font-size:11px;color:#94a3b8;letter-spacing:0.05em;text-transform:uppercase;margin-top:2px;">
                                            Workshop &amp; Roadside Service Surabaya
                                        </div>
                                    </td>
                                    <td align="right">
                                        <span style="background:rgba(245,158,11,0.18);color:#fbbf24;border:1px solid #f59e0b;padding:4px 10px;border-radius:4px;font-size:11px;font-weight:800;letter-spacing:0.05em;">
                                            STRUK SERVIS RESMI
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- GREETING --}}
                    <tr>
                        <td style="padding:28px 32px 16px 32px;">
                            <div style="font-size:15px;color:#475569;margin-bottom:6px;">
                                Halo, <strong>{{ $booking->user?->name ?? 'Pelanggan' }}</strong>!
                            </div>
                            <div style="font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;margin-bottom:10px;">
                                ✅ Servis Kendaraan Anda Telah Selesai
                            </div>
                            <div style="font-size:13.5px;color:#64748b;line-height:1.5;">
                                Terima kasih telah mempercayakan perawatan kendaraan Anda di 67 Garage Surabaya. Berikut adalah rincian struk pembayaran dan item pengerjaan servis Anda:
                            </div>
                        </td>
                    </tr>

                    {{-- RECEIPT NUMBER BOX --}}
                    <tr>
                        <td style="padding:0 32px 20px 32px;">
                            <div style="background:#f8fafc;border:2px dashed #cbd5e1;border-radius:8px;padding:16px;text-align:center;">
                                <div style="font-size:11px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:#64748b;margin-bottom:4px;">
                                    NOMOR STRUK / INVOICE
                                </div>
                                <div style="font-family:monospace;font-size:20px;font-weight:900;letter-spacing:0.06em;color:#0f172a;">
                                    {{ $booking->receipt_number ?: $booking->booking_code }}
                                </div>
                                <div style="font-size:12px;color:#64748b;margin-top:4px;">
                                    Kode Booking: <strong>#{{ $booking->booking_code }}</strong> &bull; Tanggal: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- VEHICLE & CUSTOMER INFO --}}
                    <tr>
                        <td style="padding:0 32px 18px 32px;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-size:13px;border-collapse:collapse;">
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:8px 0;color:#64748b;">Kendaraan</td>
                                    <td style="padding:8px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ $booking->vehicle_brand }} {{ $booking->vehicle_model }}
                                        <span style="display:inline-block;background:#0f172a;color:#ffffff;padding:1px 6px;border-radius:3px;font-family:monospace;font-size:11px;margin-left:4px;">
                                            {{ $booking->license_plate }}
                                        </span>
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:8px 0;color:#64748b;">Tanggal Booking</td>
                                    <td style="padding:8px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }} &bull; {{ $booking->booking_time }} WIB
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- RINCIAN ITEM PAKET & BARANG TAMBAHAN --}}
                    <tr>
                        <td style="padding:0 32px 20px 32px;">
                            <div style="font-size:12px;font-weight:800;text-transform:uppercase;letter-spacing:0.05em;color:#475569;margin-bottom:8px;">
                                Rincian Layanan &amp; Sparepart
                            </div>
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-size:13px;border-collapse:collapse;border:1px solid #e2e8f0;">
                                <thead>
                                    <tr style="background:#f8fafc;border-bottom:2px solid #cbd5e1;">
                                        <th align="left" style="padding:10px 12px;font-size:11px;text-transform:uppercase;color:#475569;">Item</th>
                                        <th align="center" style="padding:10px 8px;font-size:11px;text-transform:uppercase;color:#475569;">Qty</th>
                                        <th align="right" style="padding:10px 12px;font-size:11px;text-transform:uppercase;color:#475569;">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Paket Servis Utama --}}
                                    <tr style="border-bottom:1px solid #e2e8f0;">
                                        <td style="padding:10px 12px;">
                                            <strong style="color:#0f172a;">{{ $booking->service ? $booking->service->name : 'Layanan Servis / Darurat' }}</strong>
                                            <div style="font-size:11px;color:#64748b;">Paket Servis Utama</div>
                                        </td>
                                        <td align="center" style="padding:10px 8px;color:#334155;">1</td>
                                        <td align="right" style="padding:10px 12px;font-weight:700;color:#0f172a;">
                                            Rp {{ number_format((float)($booking->subtotal_price ?? 0), 0, ',', '.') }}
                                        </td>
                                    </tr>

                                    {{-- Barang Tambahan --}}
                                    @foreach($booking->items as $item)
                                    <tr style="border-bottom:1px solid #e2e8f0;">
                                        <td style="padding:10px 12px;">
                                            <strong style="color:#0f172a;">{{ $item->product_name }}</strong>
                                            <div style="font-size:11px;color:#64748b;">
                                                Sparepart Tambahan @ Rp {{ number_format((float)$item->unit_price, 0, ',', '.') }}
                                            </div>
                                        </td>
                                        <td align="center" style="padding:10px 8px;color:#334155;">{{ $item->quantity }}</td>
                                        <td align="right" style="padding:10px 12px;font-weight:700;color:#0f172a;">
                                            Rp {{ number_format((float)$item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    {{-- RINGKASAN PEMBAYARAN --}}
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background:#f8fafc;border-radius:8px;padding:16px;font-size:13.5px;">
                                <tr>
                                    <td style="padding:4px 12px;color:#64748b;">Subtotal Paket Servis</td>
                                    <td align="right" style="padding:4px 12px;font-weight:600;color:#0f172a;">
                                        Rp {{ number_format((float)($booking->subtotal_price ?? 0), 0, ',', '.') }}
                                    </td>
                                </tr>
                                @if(($booking->discount_amount ?? 0) > 0)
                                <tr>
                                    <td style="padding:4px 12px;color:#dc2626;">Diskon Voucher ({{ $booking->voucher_code }})</td>
                                    <td align="right" style="padding:4px 12px;font-weight:700;color:#dc2626;">
                                        - Rp {{ number_format((float)$booking->discount_amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endif
                                @if(($booking->additional_items_total ?? 0) > 0)
                                <tr>
                                    <td style="padding:4px 12px;color:#64748b;">Total Barang Tambahan ({{ $booking->items->count() }} item)</td>
                                    <td align="right" style="padding:4px 12px;font-weight:600;color:#0f172a;">
                                        Rp {{ number_format((float)$booking->additional_items_total, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="2" style="padding:8px 12px 0 12px;">
                                        <div style="border-top:2px solid #cbd5e1;padding-top:10px;display:flex;justify-content:space-between;">
                                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                                <tr>
                                                    <td style="font-size:15px;font-weight:900;color:#0f172a;">TOTAL TAGIHAN</td>
                                                    <td align="right" style="font-size:18px;font-weight:900;color:#b45309;">
                                                        Rp {{ number_format((float)$booking->total_price, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    @if($booking->admin_notes)
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <div style="background:#fefce8;border-left:4px solid #facc15;padding:12px 16px;font-size:13px;color:#713f12;">
                                <strong>Catatan Mekanik / Bengkel:</strong><br>
                                {{ $booking->admin_notes }}
                            </div>
                        </td>
                    </tr>
                    @endif

                    {{-- FOOTER --}}
                    <tr>
                        <td style="background:#0f172a;padding:20px 32px;text-align:center;color:#94a3b8;font-size:12px;line-height:1.6;">
                            <div style="color:#ffffff;font-weight:700;margin-bottom:4px;">67 GARAGE SURABAYA</div>
                            Jl. Jemursari XIX E No.16, Kec. Wonocolo, Surabaya<br>
                            Hotline / WhatsApp: 0812-9730-6767<br>
                            <span style="color:#64748b;font-size:11px;">Simpan email struk ini sebagai bukti resmi layanan &amp; garansi servis.</span>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>

