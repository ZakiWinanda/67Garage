<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Mail\BookingReminderMail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendBookingReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'booking:send-reminders
                            {--date= : Tanggal servis target pengingat (format YYYY-MM-DD, default besok)}
                            {--force : Tetap kirim meskipun reminder_sent_at sudah terisi}';

    /**
     * The console command description.
     */
    protected $description = 'Kirim email pengingat (reminder H-1) kepada pelanggan yang memiliki jadwal servis besok hari';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $targetDate = $this->option('date') ?: Carbon::tomorrow()->toDateString();
        $force = $this->option('force');

        $this->info("🔍 Memeriksa jadwal reservasi untuk tanggal H-1: {$targetDate}...");

        $query = Booking::with(['user', 'service', 'voucher'])
            ->whereDate('booking_date', $targetDate)
            ->whereIn('status', ['pending', 'confirmed']);

        if (!$force) {
            $query->whereNull('reminder_sent_at');
        }

        $bookings = $query->get();

        if ($bookings->isEmpty()) {
            $this->comment("ℹ️ Tidak ada reservasi servis aktif pada tanggal {$targetDate} yang membutuhkan pengingat.");
            return Command::SUCCESS;
        }

        $this->info("📬 Ditemukan {$bookings->count()} reservasi. Memulai pengiriman email reminder...");

        $sentCount = 0;
        $failedCount = 0;

        foreach ($bookings as $booking) {
            $email = $booking->user?->email;

            if (!$email) {
                $this->warn("⚠️ Booking #{$booking->booking_code} dilewati: User tidak memiliki alamat email valid.");
                continue;
            }

            try {
                Mail::to($email)->send(new BookingReminderMail($booking));

                $booking->update([
                    'reminder_sent_at' => now(),
                ]);

                $sentCount++;
                $this->line("  <info>✓</info> Email reminder terkirim ke <comment>{$email}</comment> (Booking <comment>#{$booking->booking_code}</comment>)");
                Log::info("Email reminder H-1 terkirim ke {$email} untuk booking #{$booking->booking_code}");
            } catch (\Exception $e) {
                $failedCount++;
                $this->error("  ✗ Gagal kirim ke {$email} (#{$booking->booking_code}): " . $e->getMessage());
                Log::error("Gagal kirim email reminder ke {$email}: " . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("🎉 Selesai! Berhasil mengirim {$sentCount} email reminder" . ($failedCount > 0 ? " ({$failedCount} gagal)." : "."));

        return Command::SUCCESS;
    }
}
