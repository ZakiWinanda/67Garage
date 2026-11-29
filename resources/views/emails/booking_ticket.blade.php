<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Booking 67 Garage</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">

    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" border="0" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    {{-- HEADER BENGKEL --}}
                    <tr>
                        <td style="background-color:#0f172a;padding:28px 32px;text-align:left;border-bottom:3px solid #eb4e2b;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div style="font-size:22px;font-weight:900;letter-spacing:1px;color:#ffffff;text-transform:uppercase;">
                                            67 <span style="color:#eb4e2b;">GARAGE</span>
                                        </div>
                                        <div style="font-size:11px;color:#94a3b8;letter-spacing:0.05em;text-transform:uppercase;margin-top:2px;">
                                            Workshop & Roadside Service Surabaya
                                        </div>
                                    </td>
                                    <td align="right">
                                        <span style="background:rgba(235,78,43,0.15);color:#ff6b4a;border:1px solid #eb4e2b;padding:4px 10px;border-radius:4px;font-size:11px;font-weight:800;letter-spacing:0.05em;">
                                            {{ $booking->booking_type === 'emergency' ? 'ROAD ASSIST' : 'TIKET RESMI' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- GREETING & CODE BANNER --}}
                    <tr>
                        <td style="padding:28px 32px 16px 32px;">
                            <div style="font-size:15px;color:#475569;margin-bottom:6px;">
                                Halo, <strong>{{ $booking->user->name }}</strong>!
                            </div>
                            <div style="font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;margin-bottom:12px;">
                                {{ $booking->booking_type === 'emergency' ? '🚨 Panggilan Mekanik Darurat Diterima' : '✅ Reservasi Servis Anda Berhasil Dibuat' }}
                            </div>
                            <div style="font-size:13.5px;color:#64748b;line-height:1.5;">
                                {{ $booking->booking_type === 'emergency'
                                    ? 'Permintaan mekanik darurat Anda telah masuk ke sistem dispatch kami. Tim teknisi akan segera menuju ke koordinat lokasi Anda di Surabaya.'
                                    : 'Terima kasih telah mempercayakan perawatan kendaraan Anda kepada 67 Garage. Berikut adalah rincian tiket reservasi servis Anda:' }}
                            </div>
                        </td>
                    </tr>

                    {{-- TICKET CODE BOX --}}
                    <tr>
                        <td style="padding:0 32px 20px 32px;">
                            <div style="background:#f8fafc;border:2px dashed #cbd5e1;border-radius:8px;padding:16px;text-align:center;">
                                <div style="font-size:11px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;color:#64748b;margin-bottom:4px;">
                                    KODE BOOKING
                                </div>
                                <div style="font-family:monospace;font-size:24px;font-weight:900;letter-spacing:0.08em;color:{{ $booking->booking_type === 'emergency' ? '#dc2626' : '#0f172a' }};">
                                    {{ $booking->booking_code }}
                                </div>
                                <div style="font-size:12px;color:#94a3b8;margin-top:4px;">
                                    Tunjukkan kode booking ini kepada resepsionis / mekanik saat tiba di lokasi.
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- DETAIL TABLE --}}
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-size:13.5px;border-collapse:collapse;">
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;width:40%;">Kendaraan</td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ $booking->vehicle_brand }} {{ $booking->vehicle_model }}
                                        <span style="display:inline-block;background:#0f172a;color:#ffffff;padding:1px 6px;border-radius:3px;font-family:monospace;font-size:11px;margin-left:4px;">
                                            {{ $booking->license_plate }}
                                        </span>
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;">Paket Layanan</td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ $booking->service ? $booking->service->name : 'Panggilan Darurat Roadside' }}
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;">
                                        {{ $booking->booking_type === 'emergency' ? 'Waktu Panggilan' : 'Jadwal Kedatangan' }}
                                    </td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }} &bull; {{ $booking->booking_time }} WIB
                                    </td>
                                </tr>
                                @if($booking->booking_type === 'emergency')
                                    <tr style="border-bottom:1px solid #e2e8f0;">
                                        <td style="padding:10px 0;color:#64748b;">Titik Jemput</td>
                                        <td style="padding:10px 0;font-weight:700;color:#dc2626;text-align:right;">
                                            {{ $booking->emergency_address }}
                                        </td>
                                    </tr>
                                @else
                                    <tr style="border-bottom:1px solid #e2e8f0;">
                                        <td style="padding:10px 0;color:#64748b;">Lokasi Bengkel</td>
                                        <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                            Jl. Jemursari XIX E No.16, Surabaya
                                        </td>
                                    </tr>
                                @endif
                                @if($booking->complaint)
                                    <tr style="border-bottom:1px solid #e2e8f0;">
                                        <td style="padding:10px 0;color:#64748b;">Keluhan / Catatan</td>
                                        <td style="padding:10px 0;color:#334155;text-align:right;font-style:italic;">
                                            "{{ $booking->complaint }}"
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </td>
                    </tr>

                    {{-- RINGKASAN BIAYA & VOUCHER --}}
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <div style="background:#f1f5f9;border-radius:8px;padding:16px;">
                                <div style="font-size:11px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:#475569;margin-bottom:10px;">
                                    RINCIAN BIAYA & VOUCHER
                                </div>
                                <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-size:13px;">
                                    <tr>
                                        <td style="padding:4px 0;color:#64748b;">Biaya Layanan Servis:</td>
                                        <td style="padding:4px 0;text-align:right;font-weight:700;color:#0f172a;">
                                            {{ $booking->formatted_subtotal_price }}
                                        </td>
                                    </tr>
                                    @if($booking->voucher_code || $booking->discount_amount > 0)
                                        <tr>
                                            <td style="padding:4px 0;color:#16a34a;font-weight:700;">
                                                Potongan Voucher ({{ $booking->voucher_code }}):
                                            </td>
                                            <td style="padding:4px 0;text-align:right;font-weight:800;color:#16a34a;">
                                                - {{ $booking->formatted_discount_amount }}
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td colspan="2" style="padding:8px 0;">
                                            <div style="height:1px;background:#cbd5e1;"></div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding:4px 0;font-size:14px;font-weight:800;color:#0f172a;">Total Biaya Servis:</td>
                                        <td style="padding:4px 0;text-align:right;font-size:16px;font-weight:900;color:#eb4e2b;">
                                            {{ $booking->formatted_total_price }}
                                        </td>
                                    </tr>
                                </table>
                                <div style="font-size:11px;color:#64748b;margin-top:8px;">
                                    * Pembayaran dilakukan di kasir bengkel setelah pengerjaan selesai.
                                </div>
                            </div>
                        </td>
                    </tr>

                    {{-- TOMBOL TINJAU TIKET DIGITAL --}}
                    <tr>
                        <td align="center" style="padding:0 32px 30px 32px;">
                            <a href="{{ route('booking.show', $booking) }}"
                               style="background-color:#0f172a;color:#ffffff;display:inline-block;padding:13px 28px;border-radius:6px;font-size:13.5px;font-weight:800;text-decoration:none;letter-spacing:0.04em;text-transform:uppercase;">
                                Buka Lembar Tiket Digital &rarr;
                            </a>
                        </td>
                    </tr>

                    {{-- FOOTER INFO --}}
                    <tr>
                        <td style="background-color:#f8fafc;padding:24px 32px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;line-height:1.5;text-align:center;">
                            <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">
                                Bengkel 67 Garage Surabaya
                            </div>
                            <div>Jl. Jemursari XIX E No.16, Jemur Wonosari, Kec. Wonocolo, Surabaya, Jawa Timur 60237</div>
                            <div style="margin-top:6px;">
                                WhatsApp: <a href="https://wa.me/6281297306767" style="color:#2563eb;text-decoration:none;">0812-9730-6767</a> &bull;
                                Email: <a href="mailto:info@67garage.com" style="color:#2563eb;text-decoration:none;">info@67garage.com</a>
                            </div>
                            <div style="margin-top:12px;font-size:11px;color:#94a3b8;">
                                Email ini dikirim secara otomatis oleh sistem reservasi 67 Garage. Mohon tidak membalas email ini.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
