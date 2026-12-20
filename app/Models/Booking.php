<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const MAX_PER_SLOT = 3;
    public const AVAILABLE_HOURS = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00'];
    public const SATURDAY_HOURS  = ['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];

    protected $fillable = [
        'booking_code',
        'user_id',
        'service_id',
        'booking_type',
        'voucher_id',
        'voucher_code',
        'vehicle_brand',
        'vehicle_model',
        'license_plate',
        'booking_date',
        'booking_time',
        'latitude',
        'longitude',
        'emergency_address',
        'emergency_phone',
        'subtotal_price',
        'discount_amount',
        'additional_items_total',
        'total_price',
        'receipt_number',
        'receipt_printed_at',
        'complaint',
        'status',
        'admin_notes',
        'ticket_sent_at',
        'reminder_sent_at',
    ];

    protected $casts = [
        'booking_date'           => 'date',
        'latitude'               => 'float',
        'longitude'              => 'float',
        'subtotal_price'         => 'decimal:2',
        'discount_amount'        => 'decimal:2',
        'additional_items_total' => 'decimal:2',
        'total_price'            => 'decimal:2',
        'receipt_printed_at'     => 'datetime',
        'ticket_sent_at'         => 'datetime',
        'reminder_sent_at'       => 'datetime',
    ];

    protected $appends = [
        'status_label',
        'formatted_total_price',
        'formatted_additional_items_total',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function getFormattedAdditionalItemsTotalAttribute(): string
    {
        return 'Rp ' . number_format((float) ($this->additional_items_total ?? 0), 0, ',', '.');
    }

    /**
     * Hitung ulang total harga barang tambahan dan grand total booking
     */
    public function recalculateTotals(): void
    {
        $itemsTotal = (float) $this->items()->sum('subtotal');
        $serviceSubtotal = (float) ($this->subtotal_price ?? ($this->service?->price ?? 0));
        $discount = (float) ($this->discount_amount ?? 0);
        $serviceNet = max(0, $serviceSubtotal - $discount);

        $this->update([
            'subtotal_price'         => $serviceSubtotal,
            'additional_items_total' => $itemsTotal,
            'total_price'            => $serviceNet + $itemsTotal,
        ]);
    }

    /**
     * Pastikan booking memiliki nomor struk resmi
     */
    public function ensureReceiptNumber(): string
    {
        if (!$this->receipt_number) {
            $number = 'INV-67G-' . now()->format('Ymd') . '-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
            $this->update([
                'receipt_number' => $number,
            ]);
            return $number;
        }

        return $this->receipt_number;
    }

    public function getFormattedSubtotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->subtotal_price ?? 0, 0, ',', '.');
    }

    public function getFormattedDiscountAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->discount_amount ?? 0, 0, ',', '.');
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->total_price ?? 0, 0, ',', '.');
    }

    /**
     * Label and badge color for status
     */
    public function getStatusLabelAttribute(): array
    {
        return match($this->status) {
            'pending'     => ['label' => 'Menunggu Konfirmasi', 'color' => '#f59e0b', 'bg' => '#fef3c7', 'icon' => 'fa-clock'],
            'confirmed'   => ['label' => 'Dikonfirmasi',       'color' => '#2563eb', 'bg' => '#dbeafe', 'icon' => 'fa-check-circle'],
            'in_progress' => ['label' => 'Sedang Dikerjakan',   'color' => '#7c3aed', 'bg' => '#ede9fe', 'icon' => 'fa-wrench'],
            'completed'   => ['label' => 'Selesai',             'color' => '#16a34a', 'bg' => '#dcfce7', 'icon' => 'fa-flag-checkered'],
            'cancelled'   => ['label' => 'Dibatalkan',          'color' => '#dc2626', 'bg' => '#fee2e2', 'icon' => 'fa-times-circle'],
            default       => ['label' => 'Status Tidak Diketahui', 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'fa-question-circle'],
        };
    }

    /**
     * Ambil daftar jam operasional berdasarkan hari dari tanggal booking:
     * - Senin–Jumat: 08:00 - 17:00 WIB
     * - Sabtu:       08:00 - 15:00 WIB
     * - Minggu:      Tutup untuk booking reguler (khusus panggilan darurat)
     */
    public static function getAvailableHoursForDate(string $date): array
    {
        $dayOfWeek = \Carbon\Carbon::parse($date)->dayOfWeek;

        if ($dayOfWeek === \Carbon\Carbon::SUNDAY) {
            return [];
        }

        if ($dayOfWeek === \Carbon\Carbon::SATURDAY) {
            return self::SATURDAY_HOURS;
        }

        return self::AVAILABLE_HOURS;
    }

    /**
     * Cek ketersediaan slot waktu pada tanggal tertentu (maksimal 3 per slot)
     */
    public static function getSlotAvailability(string $date): array
    {
        $allowedHours = self::getAvailableHoursForDate($date);
        if (empty($allowedHours)) {
            return [];
        }

        $counts = self::where('booking_date', $date)
            ->where('booking_type', 'regular')
            ->where('status', '!=', 'cancelled')
            ->selectRaw('booking_time, count(*) as total')
            ->groupBy('booking_time')
            ->pluck('total', 'booking_time')
            ->all();

        $slots = [];
        foreach ($allowedHours as $hour) {
            $booked = (int)($counts[$hour] ?? 0);
            $remaining = max(0, self::MAX_PER_SLOT - $booked);
            $slots[$hour] = [
                'time'      => $hour,
                'booked'    => $booked,
                'remaining' => $remaining,
                'max'       => self::MAX_PER_SLOT,
                'is_full'   => $booked >= self::MAX_PER_SLOT,
            ];
        }

        return $slots;
    }

    /**
     * Cek apakah slot tanggal dan jam tertentu masih bisa dibooking
     */
    public static function isSlotAvailable(string $date, string $time): bool
    {
        if (!in_array($time, self::getAvailableHoursForDate($date), true)) {
            return false;
        }

        $count = self::where('booking_date', $date)
            ->where('booking_time', $time)
            ->where('booking_type', 'regular')
            ->where('status', '!=', 'cancelled')
            ->count();

        return $count < self::MAX_PER_SLOT;
    }
}
