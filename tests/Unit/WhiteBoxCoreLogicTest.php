<?php

use App\Models\Booking;
use App\Models\Voucher;
use App\Services\FonnteService;
use Carbon\Carbon;

describe('White-Box Unit: Voucher::calculateDiscount()', function () {
    it('returns invalid when voucher is inactive', function () {
        $voucher = new Voucher(['is_active' => false, 'discount_type' => 'fixed', 'discount_value' => 10000]);
        $res = $voucher->calculateDiscount(100000);

        expect($res['valid'])->toBeFalse()
            ->and($res['discount'])->toBe(0);
    });

    it('returns invalid when voucher is not yet valid_from', function () {
        $voucher = new Voucher([
            'is_active'      => true,
            'valid_from'     => now()->addDays(2),
            'discount_type'  => 'fixed',
            'discount_value' => 10000,
        ]);
        $res = $voucher->calculateDiscount(100000);

        expect($res['valid'])->toBeFalse()
            ->and($res['discount'])->toBe(0);
    });

    it('returns invalid when voucher is expired', function () {
        $voucher = new Voucher([
            'is_active'      => true,
            'valid_until'    => now()->subDay(),
            'discount_type'  => 'fixed',
            'discount_value' => 10000,
        ]);
        $res = $voucher->calculateDiscount(100000);

        expect($res['valid'])->toBeFalse()
            ->and($res['discount'])->toBe(0);
    });

    it('returns invalid when quota is exhausted', function () {
        $voucher = new Voucher([
            'is_active'      => true,
            'quota'          => 5,
            'used_count'     => 5,
            'discount_type'  => 'fixed',
            'discount_value' => 10000,
        ]);
        $res = $voucher->calculateDiscount(100000);

        expect($res['valid'])->toBeFalse()
            ->and($res['discount'])->toBe(0);
    });

    it('returns invalid when subtotal is below min_purchase', function () {
        $voucher = new Voucher([
            'is_active'      => true,
            'min_purchase'   => 150000,
            'discount_type'  => 'fixed',
            'discount_value' => 20000,
        ]);
        $res = $voucher->calculateDiscount(100000);

        expect($res['valid'])->toBeFalse()
            ->and($res['discount'])->toBe(0);
    });

    it('caps percentage discount by max_discount', function () {
        $voucher = new Voucher([
            'code'           => 'HEMAT50',
            'title'          => 'Diskon 50%',
            'is_active'      => true,
            'discount_type'  => 'percentage',
            'discount_value' => 50,
            'max_discount'   => 30000,
            'min_purchase'   => 0,
        ]);
        $res = $voucher->calculateDiscount(200000);

        expect($res['valid'])->toBeTrue()
            ->and($res['discount'])->toBe(30000.0)
            ->and($res['final_total'])->toBe(170000.0);
    });

    it('caps fixed discount so it never exceeds subtotal', function () {
        $voucher = new Voucher([
            'code'           => 'POTONG100',
            'title'          => 'Potongan 100rb',
            'is_active'      => true,
            'discount_type'  => 'fixed',
            'discount_value' => 100000,
            'min_purchase'   => 0,
        ]);
        $res = $voucher->calculateDiscount(65000);

        expect($res['valid'])->toBeTrue()
            ->and($res['discount'])->toBe(65000.0)
            ->and($res['final_total'])->toBe(0.0);
    });
});

describe('White-Box Unit: Booking Slot & Duration Logic', function () {
    it('returns correct operational hours for weekday, saturday, and sunday', function () {
        expect(Booking::getAvailableHoursForDate('2026-12-28'))->toBe(Booking::AVAILABLE_HOURS) // Senin
            ->and(Booking::getAvailableHoursForDate('2026-12-26'))->toBe(Booking::SATURDAY_HOURS) // Sabtu
            ->and(Booking::getAvailableHoursForDate('2026-12-27'))->toBe([]); // Minggu
    });

    it('calculates occupied slots based on multi-service duration', function () {
        $hours = Booking::AVAILABLE_HOURS;

        expect(Booking::getOccupiedHoursForBooking('08:00', 45, $hours))->toBe(['08:00'])
            ->and(Booking::getOccupiedHoursForBooking('08:00', 90, $hours))->toBe(['08:00', '09:00'])
            ->and(Booking::getOccupiedHoursForBooking('08:00', 120, $hours))->toBe(['08:00', '09:00'])
            ->and(Booking::getOccupiedHoursForBooking('17:00', 120, $hours))->toBe([]) // Melewati jam tutup
            ->and(Booking::getOccupiedHoursForBooking('12:00', 60, $hours))->toBe([]); // Jam istirahat
    });

    it('detects past slots accurately in Asia/Jakarta timezone', function () {
        Carbon::setTestNow(Carbon::create(2026, 12, 22, 9, 15, 0, 'Asia/Jakarta'));

        expect(Booking::isPastSlot('2026-12-22', '08:00'))->toBeTrue()
            ->and(Booking::isPastSlot('2026-12-22', '09:00'))->toBeTrue()
            ->and(Booking::isPastSlot('2026-12-22', '10:00'))->toBeFalse()
            ->and(Booking::isPastSlot('2026-12-23', '08:00'))->toBeFalse();

        Carbon::setTestNow();
    });
});

describe('White-Box Unit: FonnteService::normalizePhone()', function () {
    it('normalizes Indonesian phone formats to 628xxx', function () {
        expect(FonnteService::normalizePhone('0859-7530-4733'))->toBe('6285975304733')
            ->and(FonnteService::normalizePhone('85975304733'))->toBe('6285975304733')
            ->and(FonnteService::normalizePhone('+62 859 7530 4733'))->toBe('6285975304733')
            ->and(FonnteService::normalizePhone(''))->toBeNull()
            ->and(FonnteService::normalizePhone(null))->toBeNull();
    });
});
