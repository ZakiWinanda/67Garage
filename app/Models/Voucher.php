<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_purchase',
        'quota',
        'used_count',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'max_discount'    => 'decimal:2',
        'min_purchase'    => 'decimal:2',
        'quota'           => 'integer',
        'used_count'      => 'integer',
        'valid_from'      => 'date',
        'valid_until'     => 'date',
        'is_active'       => 'boolean',
    ];

    protected $appends = [
        'formatted_discount',
        'status_text',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Label diskon terformat (Contoh: "Rp 50.000" atau "20%")
     */
    public function getFormattedDiscountAttribute(): string
    {
        if ($this->discount_type === 'percentage') {
            $text = (int)$this->discount_value . '%';
            if ($this->max_discount > 0) {
                $text .= ' (Maks Rp ' . number_format($this->max_discount, 0, ',', '.') . ')';
            }
            return $text;
        }

        return 'Rp ' . number_format($this->discount_value, 0, ',', '.');
    }

    /**
     * Status teks voucher
     */
    public function getStatusTextAttribute(): string
    {
        if (!$this->is_active) {
            return 'Nonaktif';
        }

        if ($this->valid_until && $this->valid_until->isPast() && !$this->valid_until->isToday()) {
            return 'Kedaluwarsa';
        }

        if ($this->quota !== null && $this->used_count >= $this->quota) {
            return 'Habis';
        }

        return 'Aktif';
    }

    /**
     * Cek apakah voucher saat ini masih bisa digunakan
     */
    public function isUsable(): bool
    {
        if (!$this->is_active) return false;

        $today = now()->startOfDay();
        if ($this->valid_from && $today->lt($this->valid_from->startOfDay())) {
            return false;
        }

        if ($this->valid_until && $today->gt($this->valid_until->endOfDay())) {
            return false;
        }

        if ($this->quota !== null && $this->used_count >= $this->quota) {
            return false;
        }

        return true;
    }

    /**
     * Hitung nominal potongan diskon berdasarkan subtotal
     */
    public function calculateDiscount(float $subtotal): array
    {
        if (!$this->is_active) {
            return [
                'valid' => false,
                'message' => 'Voucher sedang tidak aktif atau dinonaktifkan.',
                'discount' => 0,
            ];
        }

        $today = now()->startOfDay();
        if ($this->valid_from && $today->lt($this->valid_from->startOfDay())) {
            return [
                'valid' => false,
                'message' => 'Voucher baru dapat digunakan mulai tanggal ' . $this->valid_from->format('d/m/Y'),
                'discount' => 0,
            ];
        }

        if ($this->valid_until && $today->gt($this->valid_until->endOfDay())) {
            return [
                'valid' => false,
                'message' => 'Masa berlaku voucher telah berakhir pada tanggal ' . $this->valid_until->format('d/m/Y'),
                'discount' => 0,
            ];
        }

        if ($this->quota !== null && $this->used_count >= $this->quota) {
            return [
                'valid' => false,
                'message' => 'Mohon maaf, kuota penggunaan voucher ini telah habis.',
                'discount' => 0,
            ];
        }

        if ($this->min_purchase > 0 && $subtotal < $this->min_purchase) {
            return [
                'valid' => false,
                'message' => 'Minimal total biaya servis untuk menggunakan voucher ini adalah Rp ' . number_format($this->min_purchase, 0, ',', '.'),
                'discount' => 0,
            ];
        }

        // Kalkulasi diskon
        $discount = 0;
        if ($this->discount_type === 'percentage') {
            $discount = ($subtotal * $this->discount_value) / 100;
            if ($this->max_discount > 0 && $discount > $this->max_discount) {
                $discount = $this->max_discount;
            }
        } else {
            $discount = $this->discount_value;
        }

        // Diskon tidak boleh melebihi subtotal
        if ($discount > $subtotal) {
            $discount = $subtotal;
        }

        return [
            'valid' => true,
            'message' => 'Voucher berhasil diterapkan!',
            'voucher_id' => $this->id,
            'voucher_code' => $this->code,
            'voucher_title' => $this->title,
            'discount' => (float)$discount,
            'formatted_discount' => 'Rp ' . number_format($discount, 0, ',', '.'),
            'final_total' => (float)max(0, $subtotal - $discount),
            'formatted_final_total' => 'Rp ' . number_format(max(0, $subtotal - $discount), 0, ',', '.'),
        ];
    }
}
