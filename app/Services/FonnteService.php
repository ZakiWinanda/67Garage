<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    private const API_URL = 'https://api.fonnte.com/send';

    /**
     * Kirim pesan WhatsApp melalui Fonnte API.
     */
    public static function send(?string $target, string $message): bool
    {
        $token = config('services.fonnte.token');
        if (empty($token)) {
            Log::info('FonnteService: FONNTE_TOKEN belum dikonfigurasi, pesan WhatsApp dilewati.');
            return false;
        }

        $phone = self::normalizePhone($target);
        if (empty($phone)) {
            Log::info('FonnteService: Nomor tujuan kosong atau tidak valid.');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
                ->timeout(8)
                ->asForm()
                ->post(self::API_URL, [
                    'target'      => $phone,
                    'message'     => $message,
                    'countryCode' => '62',
                ]);

            if ($response->successful() && ($response->json('status') !== false)) {
                return true;
            }

            Log::warning('FonnteService gagal mengirim pesan', [
                'target' => $phone,
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);
            return false;
        } catch (\Throwable $e) {
            Log::error('FonnteService exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Normalisasi nomor HP Indonesia menjadi format 628xxx.
     */
    public static function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (empty($digits)) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    /**
     * Notifikasi WhatsApp saat booking servis reguler berhasil dibuat.
     */
    public static function sendBookingCreated(Booking $booking): void
    {
        $booking->loadMissing(['user', 'service', 'services']);
        $customerName = $booking->user?->name ?? 'Pelanggan';
        $customerPhone = $booking->user?->phone;
        $servicesText = $booking->service_names;
        $dateFormatted = $booking->booking_date?->translatedFormat('d F Y') ?? $booking->booking_date;
        $totalFormatted = 'Rp ' . number_format((float) $booking->total_price, 0, ',', '.');

        if ($customerPhone) {
            $msg = "*67 GARAGE — KONFIRMASI BOOKING SERVIS*\n\n"
                . "Halo *{$customerName}*,\n"
                . "Reservasi servis kendaraan Anda telah kami terima:\n\n"
                . "• Kode Booking: *#{$booking->booking_code}*\n"
                . "• Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
                . "• Layanan: {$servicesText}\n"
                . "• Estimasi Durasi: ~{$booking->total_estimated_duration} menit\n"
                . "• Jadwal: {$dateFormatted} pukul {$booking->booking_time} WIB\n"
                . "• Total Biaya: *{$totalFormatted}*\n\n"
                . "Lokasi Bengkel: Jl. Jemursari XIX E No.16, Wonocolo, Surabaya.\n"
                . "Terima kasih telah mempercayakan kendaraan Anda kepada 67 Garage!";

            self::send($customerPhone, $msg);
        }

        $adminPhone = config('services.fonnte.admin_phone');
        if ($adminPhone) {
            $adminMsg = "*[ADMIN] BOOKING SERVIS BARU*\n"
                . "Kode: *#{$booking->booking_code}*\n"
                . "Pelanggan: {$customerName} ({$customerPhone})\n"
                . "Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
                . "Layanan: {$servicesText}\n"
                . "Jadwal: {$dateFormatted} pukul {$booking->booking_time} WIB";

            self::send($adminPhone, $adminMsg);
        }
    }

    /**
     * Notifikasi WhatsApp saat panggilan mekanik darurat dibuat.
     */
    public static function sendEmergencyCreated(Booking $booking): void
    {
        $booking->loadMissing(['user']);
        $customerName = $booking->user?->name ?? 'Pelanggan';
        $targetPhone = $booking->emergency_phone ?: $booking->user?->phone;
        $mapsLink = "https://www.google.com/maps?q={$booking->latitude},{$booking->longitude}";

        if ($targetPhone) {
            $msg = "*🚨 67 GARAGE — PANGGILAN MONTIR DARURAT*\n\n"
                . "Halo *{$customerName}*,\n"
                . "Permintaan montir darurat Anda telah masuk dengan kode *#{$booking->booking_code}*.\n\n"
                . "• Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
                . "• Lokasi: {$booking->emergency_address}\n"
                . "• Keluhan: {$booking->complaint}\n\n"
                . "Tim mekanik kami akan segera menghubungi Anda dan meluncur ke lokasi.";

            self::send($targetPhone, $msg);
        }

        $adminPhone = config('services.fonnte.admin_phone');
        if ($adminPhone) {
            $adminMsg = "*🚨 [ADMIN] PANGGILAN DARURAT BARU*\n"
                . "Kode: *#{$booking->booking_code}*\n"
                . "Pelanggan: {$customerName}\n"
                . "Kontak Darurat: {$targetPhone}\n"
                . "Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
                . "Alamat: {$booking->emergency_address}\n"
                . "Maps: {$mapsLink}";

            self::send($adminPhone, $adminMsg);
        }
    }

    /**
     * Notifikasi WhatsApp saat admin memperbarui status booking.
     */
    public static function sendStatusUpdated(Booking $booking): void
    {
        $booking->loadMissing(['user', 'service', 'services']);
        $customerPhone = $booking->booking_type === 'emergency'
            ? ($booking->emergency_phone ?: $booking->user?->phone)
            : $booking->user?->phone;

        if (!$customerPhone) {
            return;
        }

        $customerName = $booking->user?->name ?? 'Pelanggan';
        $statusLabel = $booking->status_label['label'] ?? ucfirst($booking->status);

        $msg = "*67 GARAGE — UPDATE STATUS SERVIS*\n\n"
            . "Halo *{$customerName}*,\n"
            . "Status booking *#{$booking->booking_code}* ({$booking->vehicle_brand} {$booking->vehicle_model} - {$booking->license_plate}) kini menjadi:\n\n"
            . "Status: *{$statusLabel}*\n";

        if (!empty($booking->admin_notes)) {
            $msg .= "Catatan Bengkel: {$booking->admin_notes}\n";
        }

        if ($booking->status === 'completed') {
            $totalFormatted = 'Rp ' . number_format((float) $booking->total_price, 0, ',', '.');
            $msg .= "Total Tagihan: *{$totalFormatted}*\nKendaraan Anda sudah selesai ditangani. Terima kasih!";
        }

        self::send($customerPhone, $msg);
    }

    /**
     * Kirim pengingat jadwal H-1 via WhatsApp.
     */
    public static function sendReminder(Booking $booking): bool
    {
        $booking->loadMissing(['user', 'service', 'services']);
        $customerPhone = $booking->user?->phone;
        if (!$customerPhone) {
            return false;
        }

        $customerName = $booking->user?->name ?? 'Pelanggan';
        $dateFormatted = $booking->booking_date?->translatedFormat('d F Y') ?? $booking->booking_date;

        $msg = "*🔔 67 GARAGE — PENGINGAT JADWAL SERVIS*\n\n"
            . "Halo *{$customerName}*,\n"
            . "Mengingatkan jadwal servis kendaraan Anda:\n\n"
            . "• Kode Booking: *#{$booking->booking_code}*\n"
            . "• Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
            . "• Layanan: {$booking->service_names}\n"
            . "• Tanggal & Jam: *{$dateFormatted} pukul {$booking->booking_time} WIB*\n\n"
            . "Mohon datang 10 menit sebelum jadwal. Sampai jumpa di 67 Garage!";

        return self::send($customerPhone, $msg);
    }

    /**
     * Kirim ringkasan struk servis via WhatsApp.
     */
    public static function sendReceipt(Booking $booking): bool
    {
        $booking->loadMissing(['user', 'service', 'services', 'items']);
        $customerPhone = $booking->booking_type === 'emergency'
            ? ($booking->emergency_phone ?: $booking->user?->phone)
            : $booking->user?->phone;

        if (!$customerPhone) {
            return false;
        }

        $customerName = $booking->user?->name ?? 'Pelanggan';
        $totalFormatted = 'Rp ' . number_format((float) $booking->total_price, 0, ',', '.');
        $receiptNo = $booking->receipt_number ?: $booking->booking_code;

        $msg = "*🧾 67 GARAGE — STRUK SERVIS RESMI*\n\n"
            . "No. Struk: *{$receiptNo}*\n"
            . "Kode Booking: *#{$booking->booking_code}*\n"
            . "Pelanggan: {$customerName}\n"
            . "Kendaraan: {$booking->vehicle_brand} {$booking->vehicle_model} ({$booking->license_plate})\n"
            . "Layanan: {$booking->service_names}\n"
            . "Total Pembayaran: *{$totalFormatted}*\n\n"
            . "Terima kasih telah melakukan servis di 67 Garage Surabaya!";

        return self::send($customerPhone, $msg);
    }
}
