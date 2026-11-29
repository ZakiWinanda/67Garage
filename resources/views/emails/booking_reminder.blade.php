<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Jadwal Servis Besok</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">

    <table width="100%" border="0" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9;padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" border="0" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,0.06);border:1px solid #e2e8f0;">

                    {{-- HEADER BENGKEL --}}
                    <tr>
                        <td style="background-color:#0f172a;padding:26px 32px;text-align:left;border-bottom:3px solid #f59e0b;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div style="font-size:22px;font-weight:900;letter-spacing:1px;color:#ffffff;text-transform:uppercase;">
                                            67 <span style="color:#eb4e2b;">GARAGE</span>
                                        </div>
                                        <div style="font-size:11px;color:#94a3b8;letter-spacing:0.05em;text-transform:uppercase;margin-top:2px;">
                                            Automotive Care & Workshop
                                        </div>
                                    </td>
                                    <td align="right">
                                        <span style="background:rgba(245,158,11,0.15);color:#f59e0b;border:1px solid #f59e0b;padding:4px 10px;border-radius:4px;font-size:11px;font-weight:800;letter-spacing:0.05em;">
                                            PENGINGAT H-1
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- REMINDER BANNER --}}
                    <tr>
                        <td style="padding:28px 32px 16px 32px;">
                            <div style="font-size:15px;color:#475569;margin-bottom:6px;">
                                Halo, <strong>{{ $booking->user->name }}</strong>!
                            </div>
                            <div style="font-size:20px;font-weight:800;color:#0f172a;line-height:1.3;margin-bottom:12px;">
                                🔔 Pengingat: Jadwal Servis Kendaraan Anda Besok
                            </div>
                            <div style="font-size:13.5px;color:#64748b;line-height:1.5;">
                                Ini adalah pengingat otomatis bahwa Anda memiliki reservasi servis kendaraan di <strong>67 Garage Surabaya</strong> yang dijadwalkan untuk <strong>besok hari</strong>. Tim mekanik kami telah menyiapkan pit stall untuk kedatangan Anda.
                            </div>
                        </td>
                    </tr>

                    {{-- SCHEDULE HIGHLIGHT BOX --}}
                    <tr>
                        <td style="padding:0 32px 20px 32px;">
                            <div style="background:#fffbeb;border:2px solid #fcd34d;border-radius:10px;padding:20px;">
                                <table width="100%" border="0" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td>
                                            <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:#b45309;letter-spacing:0.06em;margin-bottom:4px;">
                                                JADWAL KEDATANGAN BESOK
                                            </div>
                                            <div style="font-size:20px;font-weight:900;color:#78350f;">
                                                {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}
                                            </div>
                                            <div style="font-size:15px;font-weight:800;color:#92400e;margin-top:2px;">
                                                Pukul: {{ $booking->booking_time }} WIB
                                            </div>
                                        </td>
                                        <td align="right" style="vertical-align:middle;">
                                            <div style="font-family:monospace;font-size:16px;font-weight:900;background:#0f172a;color:#ffffff;padding:6px 12px;border-radius:6px;">
                                                #{{ $booking->booking_code }}
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                    </tr>

                    {{-- SUMMARY DATA --}}
                    <tr>
                        <td style="padding:0 32px 20px 32px;">
                            <table width="100%" border="0" cellpadding="0" cellspacing="0" style="font-size:13.5px;border-collapse:collapse;">
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;width:35%;">Kendaraan</td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ $booking->vehicle_brand }} {{ $booking->vehicle_model }} ({{ $booking->license_plate }})
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;">Paket Servis</td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        {{ $booking->service ? $booking->service->name : 'Servis Umum' }}
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid #e2e8f0;">
                                    <td style="padding:10px 0;color:#64748b;">Estimasi Biaya</td>
                                    <td style="padding:10px 0;font-weight:800;color:#b45309;text-align:right;">
                                        {{ $booking->formatted_total_price }}
                                        @if($booking->voucher_code)
                                            <span style="font-size:11px;color:#16a34a;margin-left:4px;">(Voucher: {{ $booking->voucher_code }})</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 0;color:#64748b;">Lokasi Bengkel</td>
                                    <td style="padding:10px 0;font-weight:700;color:#0f172a;text-align:right;">
                                        Jl. Jemursari XIX E No.16, Surabaya
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- CHECKLIST PERSIAPAN --}}
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <div style="background:#f8fafc;border-radius:8px;padding:16px;border:1px solid #e2e8f0;">
                                <div style="font-size:12px;font-weight:800;text-transform:uppercase;color:#0f172a;letter-spacing:0.04em;margin-bottom:8px;">
                                    Tips Sebelum Datang ke Bengkel:
                                </div>
                                <ul style="margin:0;padding-left:18px;font-size:12.5px;color:#475569;line-height:1.6;">
                                    <li>Harap tiba <strong>10-15 menit</strong> sebelum jam reservasi ({{ $booking->booking_time }} WIB).</li>
                                    <li>Bawa kelengkapan kunci cadangan dan buku riwayat servis jika ada.</li>
                                    <li>Tunjukkan kode booking <strong>#{{ $booking->booking_code }}</strong> kepada resepsionis bengkel.</li>
                                </ul>
                            </div>
                        </td>
                    </tr>

                    {{-- ACTIONS --}}
                    <tr>
                        <td align="center" style="padding:0 32px 30px 32px;">
                            <table border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding-right:8px;">
                                        <a href="{{ route('booking.show', $booking) }}"
                                           style="background-color:#0f172a;color:#ffffff;display:inline-block;padding:12px 22px;border-radius:6px;font-size:13px;font-weight:800;text-decoration:none;text-transform:uppercase;">
                                            Buka Lembar Tiket
                                        </a>
                                    </td>
                                    <td style="padding-left:8px;">
                                        <a href="https://maps.google.com/?q=Jl.+Jemursari+XIX+E+No.16,+Jemur+Wonosari,+Kec.+Wonocolo,+Surabaya,+Jawa+Timur+60237" target="_blank"
                                           style="background-color:#2563eb;color:#ffffff;display:inline-block;padding:12px 22px;border-radius:6px;font-size:13px;font-weight:800;text-decoration:none;text-transform:uppercase;">
                                            Petunjuk Arah
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- FOOTER --}}
                    <tr>
                        <td style="background-color:#f8fafc;padding:24px 32px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;line-height:1.5;text-align:center;">
                            <div style="font-weight:700;color:#0f172a;margin-bottom:4px;">
                                Bengkel 67 Garage Surabaya
                            </div>
                            <div>Ada kendala jadwal atau ingin ubah jam? Hubungi kami via WhatsApp: <a href="https://wa.me/6281297306767" style="color:#2563eb;text-decoration:none;font-weight:700;">0812-9730-6767</a></div>
                            <div style="margin-top:10px;font-size:11px;color:#94a3b8;">
                                Email pengingat ini dikirim otomatis H-1 sebelum jadwal kunjungan Anda.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
