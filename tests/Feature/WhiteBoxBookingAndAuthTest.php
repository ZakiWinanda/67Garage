<?php

use App\Models\Booking;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
    Http::fake([
        'api.fonnte.com/*' => Http::response(['status' => true], 200),
    ]);
});

afterEach(function () {
    Carbon::setTestNow();
});

describe('White-Box Feature: Auth & Role Middleware', function () {
    it('redirects guest to login when accessing protected booking or admin routes', function () {
        $this->get('/booking')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    });

    it('forbids regular user from accessing admin routes', function () {
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)
            ->get('/admin')
            ->assertStatus(403);
    });

    it('registers a new user and redirects to home', function () {
        $res = $this->post('/register', [
            'name'                  => 'Budi Santoso',
            'email'                 => 'budi@example.com',
            'phone'                 => '081234567890',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertRedirect('/');
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role'  => 'user',
        ]);
    });
});

describe('White-Box Feature: Multi-Service Booking, Slot Occupancy & Past-Time Guard', function () {
    it('rejects booking on past hours of today', function () {
        Carbon::setTestNow(Carbon::create(2026, 12, 22, 9, 10, 0, 'Asia/Jakarta'));

        $customer = User::factory()->create(['role' => 'user']);
        $svc = Service::create([
            'name'               => 'Ganti Oli',
            'category'           => 'Perawatan Berkala',
            'price'              => 150000,
            'estimated_duration' => 60,
            'is_active'          => true,
        ]);

        $res = $this->actingAs($customer)->post('/booking', [
            'service_ids'   => [$svc->id],
            'vehicle_brand' => 'Honda',
            'vehicle_model' => 'Brio',
            'license_plate' => 'L 1234 AB',
            'booking_date'  => '2026-12-22',
            'booking_time'  => '08:00',
        ]);

        $res->assertSessionHasErrors('booking_time');
        expect(Booking::count())->toBe(0);
    });

    it('rejects booking on Sunday', function () {
        Carbon::setTestNow(Carbon::create(2026, 12, 26, 8, 0, 0, 'Asia/Jakarta'));

        $customer = User::factory()->create(['role' => 'user']);
        $svc = Service::create([
            'name'               => 'Tune Up',
            'category'           => 'Perawatan Berkala',
            'price'              => 250000,
            'estimated_duration' => 60,
            'is_active'          => true,
        ]);

        $res = $this->actingAs($customer)->post('/booking', [
            'service_ids'   => [$svc->id],
            'vehicle_brand' => 'Toyota',
            'vehicle_model' => 'Avanza',
            'license_plate' => 'L 9999 XX',
            'booking_date'  => '2026-12-27', // Minggu
            'booking_time'  => '09:00',
        ]);

        $res->assertSessionHasErrors('booking_date');
    });

    it('creates multi-service booking, sums duration & price, applies voucher, and blocks next hour when quota fills', function () {
        Carbon::setTestNow(Carbon::create(2026, 12, 28, 7, 30, 0, 'Asia/Jakarta')); // Senin pagi

        $customer = User::factory()->create(['role' => 'user', 'phone' => '08123456789']);
        $svc1 = Service::create([
            'name'               => 'Ganti Oli',
            'category'           => 'Perawatan',
            'price'              => 150000,
            'estimated_duration' => 60,
            'is_active'          => true,
        ]);
        $svc2 = Service::create([
            'name'               => 'Tune Up',
            'category'           => 'Perawatan',
            'price'              => 250000,
            'estimated_duration' => 60,
            'is_active'          => true,
        ]);
        $voucher = Voucher::create([
            'code'           => 'PROMO50',
            'title'          => 'Potongan 50rb',
            'discount_type'  => 'fixed',
            'discount_value' => 50000,
            'min_purchase'   => 100000,
            'quota'          => 10,
            'used_count'     => 0,
            'is_active'      => true,
        ]);

        // Booking 1..3 memilih 2 servis (total 120 menit -> menempati slot 10:00 dan 11:00)
        for ($i = 1; $i <= 3; $i++) {
            $res = $this->actingAs($customer)->post('/booking', [
                'service_ids'   => [$svc1->id, $svc2->id],
                'vehicle_brand' => 'Honda',
                'vehicle_model' => 'Accord',
                'license_plate' => "L 100{$i} AA",
                'booking_date'  => '2026-12-28',
                'booking_time'  => '10:00',
                'voucher_code'  => $i === 1 ? 'PROMO50' : null,
            ]);
            $res->assertRedirect();
        }

        $firstBooking = Booking::first();
        expect($firstBooking->estimated_duration)->toBe(120)
            ->and((float) $firstBooking->subtotal_price)->toBe(400000.0)
            ->and((float) $firstBooking->discount_amount)->toBe(50000.0)
            ->and((float) $firstBooking->total_price)->toBe(350000.0)
            ->and($firstBooking->services)->toHaveCount(2);

        expect($voucher->fresh()->used_count)->toBe(1);

        // Slot 11:00 harus ikut penuh karena 3 kendaraan sebelumnya berdurasi 120 menit dari jam 10:00
        $res4 = $this->actingAs($customer)->post('/booking', [
            'service_ids'   => [$svc1->id],
            'vehicle_brand' => 'Toyota',
            'vehicle_model' => 'Yaris',
            'license_plate' => 'L 4000 BB',
            'booking_date'  => '2026-12-28',
            'booking_time'  => '11:00',
        ]);

        $res4->assertSessionHasErrors('booking_time');
        expect(Booking::count())->toBe(3);
    });
});

describe('White-Box Feature: Admin Status, Inventory & Live AJAX Polling', function () {
    it('updates booking status, generates receipt number on completed, and adjusts product stock', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'user']);
        $svc = Service::create([
            'name'               => 'Servis Rem',
            'category'           => 'Kaki-kaki',
            'price'              => 200000,
            'estimated_duration' => 60,
            'is_active'          => true,
        ]);
        $product = Product::create([
            'name'      => 'Kampas Rem Depan',
            'sku'       => 'KRD-01',
            'category'  => 'Sparepart',
            'price'     => 120000,
            'stock'     => 10,
            'unit'      => 'set',
            'is_active' => true,
        ]);
        $booking = Booking::create([
            'booking_code'       => '67G-TEST-001',
            'user_id'            => $customer->id,
            'service_id'         => $svc->id,
            'booking_type'       => 'regular',
            'vehicle_brand'      => 'Honda',
            'vehicle_model'      => 'Civic',
            'license_plate'      => 'L 7777 CC',
            'booking_date'       => '2026-12-28',
            'booking_time'       => '09:00',
            'estimated_duration' => 60,
            'subtotal_price'     => 200000,
            'discount_amount'    => 0,
            'total_price'        => 200000,
            'status'             => 'pending',
        ]);

        // Tambah sparepart -> stok berkurang 2, total naik 240.000
        $this->actingAs($admin)
            ->post("/admin/bookings/{$booking->id}/items", [
                'product_id' => $product->id,
                'quantity'   => 2,
            ])
            ->assertRedirect();

        expect($product->fresh()->stock)->toBe(8)
            ->and((float) $booking->fresh()->total_price)->toBe(440000.0);

        // Update status ke completed -> nomor struk otomatis dibuat
        $this->actingAs($admin)
            ->put("/admin/bookings/{$booking->id}/status", [
                'status'      => 'completed',
                'admin_notes' => 'Selesai dikerjakan',
            ])
            ->assertRedirect();

        expect($booking->fresh()->status)->toBe('completed')
            ->and($booking->fresh()->receipt_number)->not->toBeNull();

        // Cek endpoint AJAX polling Admin & Customer Profile
        $this->actingAs($admin)
            ->getJson('/admin/bookings/poll')
            ->assertOk()
            ->assertJsonStructure(['latest_id', 'total', 'signature']);

        $this->actingAs($customer)
            ->getJson('/profil/bookings-status')
            ->assertOk()
            ->assertJsonPath('bookings.0.status', 'completed')
            ->assertJsonPath('stats.completed', 1);
    });
});

describe('White-Box Feature: AI Estimator Controller', function () {
    it('validates empty message and returns Gemini response on valid message', function () {
        config(['services.gemini.api_key' => 'test-key']);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Estimasi ganti oli mulai Rp 150.000.']]]],
                ],
            ], 200),
        ]);

        $this->postJson('/ai-estimator/chat', ['message' => ''])
            ->assertStatus(422);

        $this->postJson('/ai-estimator/chat', ['message' => 'Ganti oli berapa?'])
            ->assertOk()
            ->assertJsonPath('reply', 'Estimasi ganti oli mulai Rp 150.000.');
    });
});
