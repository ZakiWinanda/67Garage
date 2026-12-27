<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\Voucher;
use App\Mail\BookingTicketMail;
use App\Services\FonnteService;
use App\Services\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Show booking form (requires login)
     */
    public function create()
    {
        $services = Service::where('is_active', true)->orderBy('category')->get();
        $defaultDate = now()->isSunday() ? now()->addDay()->toDateString() : date('Y-m-d');
        $initialDate = old('booking_date', $defaultDate);
        $slots = Booking::getSlotAvailability($initialDate);
        return view('booking.create', compact('services', 'initialDate', 'slots'));
    }

    /**
     * Check slot availability for given date (max 3 per slot)
     */
    public function checkSlotQuota(Request $request)
    {
        $request->validate([
            'date'     => 'required|date',
            'duration' => 'nullable|integer|min:1',
        ]);

        $duration = max(1, (int) ($request->input('duration', 60)));
        $slots = Booking::getSlotAvailability($request->date, $duration);
        $carbonDate = \Carbon\Carbon::parse($request->date);

        return response()->json([
            'date'             => $request->date,
            'duration_minutes' => $duration,
            'slots_needed'     => (int) ceil($duration / 60),
            'is_closed'        => $carbonDate->isSunday(),
            'is_saturday'      => $carbonDate->isSaturday(),
            'slots'            => $slots,
        ]);
    }

    /**
     * Check voucher code validity and return discount
     */
    public function validateVoucher(Request $request)
    {
        $code = strtoupper(trim($request->code ?? ''));
        $serviceId = $request->service_id;
        $serviceIds = $request->input('service_ids', []);
        $bookingType = $request->booking_type ?? 'regular';

        if (!$code) {
            return response()->json([
                'valid' => false,
                'message' => 'Silakan masukkan kode voucher.',
            ], 422);
        }

        $voucher = Voucher::where('code', $code)->first();

        if (!$voucher) {
            return response()->json([
                'valid' => false,
                'message' => 'Kode voucher tidak ditemukan atau salah ketik.',
            ], 404);
        }

        // Subtotal biaya servis
        $subtotal = 0;
        if ($bookingType === 'emergency') {
            $emergencyService = Service::where('category', 'Layanan Darurat')->first();
            $subtotal = (float)($emergencyService?->price ?? 100000);
        } else {
            if (is_array($serviceIds) && count($serviceIds) > 0) {
                $subtotal = (float) Service::whereIn('id', $serviceIds)->sum('price');
            } elseif ($serviceId) {
                $service = Service::find($serviceId);
                $subtotal = (float)($service?->price ?? 0);
            }
        }

        $result = $voucher->calculateDiscount($subtotal);

        return response()->json($result);
    }

    /**
     * Show emergency mechanic call form with OpenStreetMap Surabaya
     */
    public function createEmergency()
    {
        $emergencyService = Service::where('category', 'Layanan Darurat')->first();
        return view('booking.emergency', compact('emergencyService'));
    }

    /**
     * Process emergency mechanic call submission
     */
    public function createEmergencyCall(Request $request)
    {
        $request->validate([
            'vehicle_brand'     => 'required|string|max:50',
            'vehicle_model'     => 'required|string|max:50',
            'license_plate'     => 'required|string|max:15',
            'emergency_phone'   => 'required|string|max:20',
            'emergency_address' => 'required|string|max:1000',
            'latitude'          => 'required|numeric',
            'longitude'         => 'required|numeric',
            'complaint'         => 'required|string|max:1000',
            'voucher_code'      => 'nullable|string|max:50',
        ], [
            'vehicle_brand.required'     => 'Merek kendaraan wajib diisi (contoh: Toyota, Honda).',
            'vehicle_model.required'     => 'Model/tipe kendaraan wajib diisi (contoh: Avanza, Brio).',
            'license_plate.required'     => 'Nomor plat kendaraan wajib diisi.',
            'emergency_phone.required'   => 'Nomor telepon / WhatsApp darurat wajib diisi agar mekanik bisa menghubungi Anda.',
            'emergency_address.required' => 'Lokasi penjemputan atau alamat darurat wajib terisi.',
            'latitude.required'          => 'Titik koordinat lokasi GPS wajib ditentukan pada peta.',
            'longitude.required'         => 'Titik koordinat lokasi GPS wajib ditentukan pada peta.',
            'complaint.required'         => 'Mohon deskripsikan masalah/kerusakan kendaraan di lokasi jalan.',
        ]);

        $emergencyService = Service::where('category', 'Layanan Darurat')->first();
        $subtotal = (float)($emergencyService?->price ?? 100000);
        $voucher = null;
        $discountAmount = 0;

        if ($request->filled('voucher_code')) {
            $code = strtoupper(trim($request->voucher_code));
            $voucher = Voucher::where('code', $code)->first();
            if ($voucher && $voucher->isUsable()) {
                $calc = $voucher->calculateDiscount($subtotal);
                if ($calc['valid']) {
                    $discountAmount = $calc['discount'];
                    $voucher->increment('used_count');
                }
            }
        }
        $totalPrice = max(0, $subtotal - $discountAmount);

        // Generate unique booking code with EMG prefix
        do {
            $code = 'EMG-' . date('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Booking::where('booking_code', $code)->exists());

        $booking = Booking::create([
            'booking_code'      => $code,
            'user_id'           => auth()->id(),
            'service_id'        => $emergencyService?->id,
            'booking_type'      => 'emergency',
            'voucher_id'        => $voucher?->id,
            'voucher_code'      => $voucher?->code,
            'vehicle_brand'     => trim($request->vehicle_brand),
            'vehicle_model'     => trim($request->vehicle_model),
            'license_plate'     => strtoupper(trim($request->license_plate)),
            'booking_date'      => now()->toDateString(),
            'booking_time'      => now()->format('H:i'),
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'emergency_address' => $request->emergency_address,
            'emergency_phone'   => $request->emergency_phone,
            'subtotal_price'    => $subtotal,
            'discount_amount'   => $discountAmount,
            'total_price'       => $totalPrice,
            'complaint'         => $request->complaint,
            'status'            => 'pending',
        ]);

        // Kirim Push Notification PWA ke semua Admin
        $custName = auth()->user()?->name ?? 'Pelanggan';
        WebPushService::sendToAdmins(
            '🚨 Panggilan Mekanik Darurat!',
            "{$custName} ({$booking->license_plate}) — {$booking->emergency_address}",
            '/admin/bookings?status=pending',
            'emergency-' . $booking->id
        );

        // Kirim notifikasi WhatsApp via Fonnte
        FonnteService::sendEmergencyCreated($booking);

        // Kirim tiket booking via email ke pelanggan
        try {
            $user = auth()->user();
            if ($user && $user->email) {
                Mail::to($user->email)->send(new BookingTicketMail($booking));
                $booking->update(['ticket_sent_at' => now()]);
            }
        } catch (\Exception $e) {
            Log::error("Gagal mengirim email tiket darurat #{$booking->booking_code}: " . $e->getMessage());
        }

        $emailNote = auth()->user()?->email ? ' dan rincian tiket dikirim ke email ' . auth()->user()->email : '';

        return redirect()->route('booking.show', $booking)
            ->with('success', '🚨 Permintaan mekanik darurat berhasil dikirim' . $emailNote . '! Tim mekanik 67 Garage akan segera menuju ke koordinat Anda.');
    }

    /**
     * Process booking submission
     */
    public function createBooking(Request $request)
    {
        $request->validate([
            'service_ids'   => 'required_without:service_id|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'service_id'    => 'nullable|exists:services,id',
            'vehicle_brand' => 'required|string|max:50',
            'vehicle_model' => 'required|string|max:50',
            'license_plate' => 'required|string|max:15',
            'booking_date'  => 'required|date|after_or_equal:today',
            'booking_time'  => 'required|string|in:08:00,09:00,10:00,11:00,13:00,14:00,15:00,16:00,17:00',
            'complaint'     => 'nullable|string|max:1000',
            'voucher_code'  => 'nullable|string|max:50',
        ], [
            'service_ids.required_without' => 'Silakan pilih minimal 1 jenis layanan servis.',
            'service_ids.min'              => 'Silakan pilih minimal 1 jenis layanan servis.',
            'vehicle_brand.required'       => 'Merek kendaraan wajib diisi (contoh: Toyota, Honda).',
            'vehicle_model.required'       => 'Tipe/Model mobil wajib diisi (contoh: Avanza, Brio).',
            'license_plate.required'       => 'Nomor plat polisi wajib diisi (contoh: D 1234 ABC).',
            'booking_date.required'        => 'Tanggal booking wajib dipilih.',
            'booking_date.after_or_equal'  => 'Tanggal booking tidak boleh di masa lalu.',
            'booking_time.required'        => 'Pilih jam kedatangan yang tersedia.',
        ]);

        // Validasi hari operasional (Minggu tutup untuk servis reguler, Sabtu hanya s/d 15:00)
        $bookingCarbon = \Carbon\Carbon::parse($request->booking_date);
        if ($bookingCarbon->isSunday()) {
            return back()->withInput()->withErrors([
                'booking_date' => 'Mohon maaf, bengkel tutup di hari Minggu untuk servis reguler. Untuk kondisi darurat, silakan gunakan layanan Panggilan Mekanik Darurat 24 Jam.'
            ]);
        }

        $allowedHours = Booking::getAvailableHoursForDate($request->booking_date);
        if (!in_array($request->booking_time, $allowedHours, true)) {
            return back()->withInput()->withErrors([
                'booking_time' => 'Jam kedatangan yang dipilih berada di luar jam operasional hari tersebut (Sabtu buka pukul 08.00 – 15.00 WIB).'
            ]);
        }

        // Validasi jam yang sudah lewat pada hari ini
        if (Booking::isPastSlot($request->booking_date, $request->booking_time)) {
            return back()->withInput()->withErrors([
                'booking_time' => 'Jam kedatangan yang dipilih sudah terlewat. Silakan pilih jam yang belum lewat.'
            ]);
        }

        $serviceIds = $request->input('service_ids', []);
        if (empty($serviceIds) && $request->filled('service_id')) {
            $serviceIds = [$request->service_id];
        }
        $services = Service::whereIn('id', $serviceIds)->get();
        if ($services->isEmpty()) {
            return back()->withInput()->withErrors([
                'service_ids' => 'Silakan pilih minimal 1 jenis layanan servis yang valid.'
            ]);
        }

        $subtotal = (float) $services->sum('price');
        $totalDuration = max(1, (int) $services->sum('estimated_duration'));

        // Validasi kuota maksimal 3 kendaraan per slot untuk seluruh rentang durasi servis
        if (!Booking::isSlotAvailable($request->booking_date, $request->booking_time, $totalDuration)) {
            $dateFormatted = \Carbon\Carbon::parse($request->booking_date)->translatedFormat('d F Y');
            return back()->withInput()->withErrors([
                'booking_time' => "Mohon maaf, slot pada tanggal {$dateFormatted} pukul {$request->booking_time} WIB (estimasi {$totalDuration} menit) penuh atau melewati jam tutup bengkel. Silakan pilih jam atau tanggal lain."
            ]);
        }

        $voucher = null;
        $discountAmount = 0;

        if ($request->filled('voucher_code')) {
            $code = strtoupper(trim($request->voucher_code));
            $voucher = Voucher::where('code', $code)->first();
            if ($voucher && $voucher->isUsable()) {
                $calc = $voucher->calculateDiscount($subtotal);
                if ($calc['valid']) {
                    $discountAmount = $calc['discount'];
                }
            }
        }
        $totalPrice = max(0, $subtotal - $discountAmount);

        try {
            $booking = DB::transaction(function() use ($request, $services, $totalDuration, $subtotal, $discountAmount, $totalPrice, $voucher) {
                // Lock baris booking pada tanggal tersebut untuk mencegah race condition (overbooking)
                Booking::whereDate('booking_date', $request->booking_date)
                    ->where('booking_type', 'regular')
                    ->where('status', '!=', 'cancelled')
                    ->lockForUpdate()
                    ->get();

                if (!Booking::isSlotAvailable($request->booking_date, $request->booking_time, $totalDuration)) {
                    throw new \RuntimeException('SLOT_FULL');
                }

                if ($voucher && $discountAmount > 0) {
                    $voucher->increment('used_count');
                }

                // Generate unique booking code
                do {
                    $code = '67G-' . date('Ymd') . '-' . strtoupper(Str::random(4));
                } while (Booking::where('booking_code', $code)->exists());

                $booking = Booking::create([
                    'booking_code'       => $code,
                    'user_id'            => auth()->id(),
                    'service_id'         => $services->first()->id,
                    'booking_type'       => 'regular',
                    'voucher_id'         => $voucher?->id,
                    'voucher_code'       => $voucher?->code,
                    'vehicle_brand'      => trim($request->vehicle_brand),
                    'vehicle_model'      => trim($request->vehicle_model),
                    'license_plate'      => strtoupper(trim($request->license_plate)),
                    'booking_date'       => $request->booking_date,
                    'booking_time'       => $request->booking_time,
                    'estimated_duration' => $totalDuration,
                    'subtotal_price'     => $subtotal,
                    'discount_amount'    => $discountAmount,
                    'total_price'        => $totalPrice,
                    'complaint'          => $request->complaint,
                    'status'             => 'pending',
                ]);

                $pivotData = [];
                foreach ($services as $svc) {
                    $pivotData[$svc->id] = [
                        'price'              => $svc->price,
                        'estimated_duration' => $svc->estimated_duration ?? 60,
                    ];
                }
                $booking->services()->attach($pivotData);

                return $booking;
            });
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'SLOT_FULL') {
                $dateFormatted = \Carbon\Carbon::parse($request->booking_date)->translatedFormat('d F Y');
                return back()->withInput()->withErrors([
                    'booking_time' => "Mohon maaf, slot kedatangan pada tanggal {$dateFormatted} pukul {$request->booking_time} WIB baru saja penuh. Silakan pilih jam atau tanggal lain."
                ]);
            }
            throw $e;
        }

        // Kirim Push Notification PWA ke semua Admin
        $custName = auth()->user()?->name ?? 'Pelanggan';
        $svcName  = $booking->service_names;
        WebPushService::sendToAdmins(
            '📅 Booking Servis Baru!',
            "{$custName} ({$booking->license_plate}) — {$svcName}",
            '/admin/bookings?status=pending',
            'booking-' . $booking->id
        );

        // Kirim notifikasi WhatsApp via Fonnte
        FonnteService::sendBookingCreated($booking);

        // Kirim tiket booking via email ke pelanggan
        try {
            $user = auth()->user();
            if ($user && $user->email) {
                Mail::to($user->email)->send(new BookingTicketMail($booking));
                $booking->update(['ticket_sent_at' => now()]);
            }
        } catch (\Exception $e) {
            Log::error("Gagal mengirim email tiket booking #{$booking->booking_code}: " . $e->getMessage());
        }

        $emailNote = auth()->user()?->email ? ' dan tiket telah dikirim ke email Anda (' . auth()->user()->email . ')' : '';

        return redirect()->route('booking.show', $booking)
            ->with('success', 'Reservasi servis Anda berhasil dibuat dengan Kode Booking: ' . $booking->booking_code . $emailNote);
    }

    /**
     * Show booking history for authenticated user
     */
    public function history()
    {
        $bookings = auth()->user()->bookings()
            ->with('service')
            ->latest()
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }

    /**
     * Show booking ticket detail
     */
    public function getTicketDetail(Booking $booking)
    {
        // Pastikan hanya pemilik booking atau admin yang bisa melihat
        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $booking->load(['service', 'services', 'user']);
        return view('booking.show', compact('booking'));
    }

    /**
     * Cancel booking by user (only if pending)
     */
    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan karena sudah diproses oleh bengkel.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
