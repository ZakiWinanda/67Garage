<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminPushController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminVoucherController;
use App\Http\Controllers\AiEstimatorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ─── PUBLIC ROUTES ────────────────────────────────────────────
Route::get('/', function() {
    $banners = \App\Models\Banner::where('is_active', true)->orderBy('order')->get();
    if ($banners->isEmpty()) {
        $banners = collect([(object)[
            'id' => 0,
            'title' => 'Workshop 67 Garage',
            'image_path' => 'images/galleries/facility_main.jpg'
        ]]);
    }
    $promo = \App\Models\Promo::find(1);
    $galleries = \App\Models\Gallery::latest()->get();
    $capabilities = [
        1 => \App\Models\Setting::get('capability_img_1', 'images/galleries/diagnostics_ac.jpg'),
        2 => \App\Models\Setting::get('capability_img_2', 'images/galleries/engine_overhaul.jpg'),
        3 => \App\Models\Setting::get('capability_img_3', 'images/galleries/understeel_lift.jpg'),
    ];

    return view('pages.home', compact('banners', 'promo', 'galleries', 'capabilities'));
})->name('home');
Route::get('/layanan', fn() => redirect(url('/#layanan')))->name('layanan');
Route::get('/tentang', fn() => redirect(url('/#tentang')))->name('tentang');
Route::get('/galeri', fn() => redirect(url('/#galeri')))->name('galeri');
Route::get('/promo', fn() => redirect(url('/#promo')))->name('promo.public');
Route::get('/blog', fn() => redirect(url('/#kontak')))->name('blog');
Route::get('/kontak', fn() => redirect(url('/#kontak')))->name('kontak');
Route::view('/offline', 'pages.offline')->name('offline');
Route::post('/ai-estimator/chat', [AiEstimatorController::class, 'chat'])->name('ai-estimator.chat');

// ─── AUTH ROUTES ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── CUSTOMER BOOKING & PROFILE ROUTES (REQUIRE LOGIN) ──────────
Route::middleware('auth')->group(function () {
    // User Profile & Riwayat
    Route::get('/profil',                   [ProfileController::class, 'show'])->name('profile');
    Route::get('/profil/bookings-status',   [ProfileController::class, 'bookingsStatus'])->name('profile.bookings-status');
    Route::put('/profil',                   [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password',          [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Booking Routes
    Route::get('/booking',                  [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking',                 [BookingController::class, 'createBooking'])->name('booking.store');
    Route::post('/booking/check-voucher',   [BookingController::class, 'validateVoucher'])->name('booking.check-voucher');
    Route::get('/booking/check-slots',      [BookingController::class, 'checkSlotQuota'])->name('booking.check-slots');
    Route::get('/booking/emergency',        [BookingController::class, 'createEmergency'])->name('booking.emergency');
    Route::post('/booking/emergency',       [BookingController::class, 'createEmergencyCall'])->name('booking.emergency.store');
    Route::get('/booking/riwayat',          fn() => redirect()->route('profile'))->name('booking.history');
    Route::get('/booking/{booking}',        [BookingController::class, 'getTicketDetail'])->name('booking.show');
    Route::post('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
});

// ─── ADMIN ROUTES ─────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/',                          [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users',                     [AdminController::class, 'manageUser'])->name('users');
    Route::get('/users/create',              [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users',                    [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',         [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',              [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',           [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::get('/profile',                   [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile',                   [AdminController::class, 'updateProfile'])->name('profile.update');

    // Admin Bookings Management
    Route::get('/bookings',                  [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/poll',             [AdminBookingController::class, 'poll'])->name('bookings.poll');
    Route::put('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::delete('/bookings/{booking}',     [AdminBookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/bookings/{booking}/resend-ticket', [AdminBookingController::class, 'resendTicket'])->name('bookings.resend-ticket');
    Route::post('/bookings/{booking}/send-reminder', [AdminBookingController::class, 'sendReminder'])->name('bookings.send-reminder');
    Route::post('/bookings/{booking}/items',         [AdminBookingController::class, 'addItem'])->name('bookings.items.add');
    Route::delete('/bookings/{booking}/items/{item}',[AdminBookingController::class, 'removeItem'])->name('bookings.items.remove');
    Route::get('/bookings/{booking}/receipt',        [AdminBookingController::class, 'receipt'])->name('bookings.receipt');
    Route::post('/bookings/{booking}/send-receipt',  [AdminBookingController::class, 'sendReceipt'])->name('bookings.send-receipt');

    // Admin Services / Paket Servis Management
    Route::get('/services',                    [AdminServiceController::class, 'getAllServices'])->name('services.index');
    Route::post('/services',                   [AdminServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}',          [AdminServiceController::class, 'update'])->name('services.update');
    Route::post('/services/{service}/toggle',  [AdminServiceController::class, 'toggle'])->name('services.toggle');
    Route::delete('/services/{service}',       [AdminServiceController::class, 'destroy'])->name('services.destroy');

    // Admin Products / Inventaris Tambahan Management
    Route::get('/products',                    [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products',                   [AdminProductController::class, 'addProduct'])->name('products.store');
    Route::put('/products/{product}',          [AdminProductController::class, 'updateProduct'])->name('products.update');
    Route::post('/products/{product}/toggle',  [AdminProductController::class, 'toggle'])->name('products.toggle');
    Route::delete('/products/{product}',       [AdminProductController::class, 'deleteProduct'])->name('products.destroy');

    // Admin Voucher Management
    Route::get('/vouchers',                  [AdminVoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers',                 [AdminVoucherController::class, 'createVoucher'])->name('vouchers.store');
    Route::delete('/vouchers/{voucher}',     [AdminVoucherController::class, 'deleteVoucher'])->name('vouchers.destroy');
    Route::post('/vouchers/{voucher}/toggle', [AdminVoucherController::class, 'toggleStatus'])->name('vouchers.toggle');

    // Admin Promo Management
    Route::get('/promo',                     [AdminController::class, 'getActivePromo'])->name('promo');
    Route::put('/promo',                     [AdminController::class, 'updatePromo'])->name('promo.update');

    // Admin Gallery Management
    Route::get('/gallery',                   [AdminController::class, 'gallery'])->name('gallery');
    Route::post('/gallery',                  [AdminController::class, 'uploadPhoto'])->name('gallery.store');
    Route::delete('/gallery/{gallery}',      [AdminController::class, 'deletePhoto'])->name('gallery.destroy');

    // Admin Multi-Banner Management
    Route::get('/banners',                   [AdminController::class, 'banners'])->name('banners');
    Route::post('/banners',                  [AdminController::class, 'uploadBanner'])->name('banners.store');
    Route::delete('/banners/{banner}',       [AdminController::class, 'deleteBanner'])->name('banners.destroy');
    Route::post('/banners/{banner}/toggle',  [AdminController::class, 'toggleVisibility'])->name('banners.toggle');
    Route::get('/hero',                      fn() => redirect()->route('admin.banners'))->name('hero');

    // Admin Capabilities Management
    Route::get('/capabilities',                  [AdminController::class, 'getCapabilityPhotos'])->name('capabilities');
    Route::post('/capabilities/{sheet}',         [AdminController::class, 'updateCapabilityPhoto'])->name('capabilities.update');
    Route::post('/capabilities/{sheet}/reset',   [AdminController::class, 'resetCapability'])->name('capabilities.reset');

    // Admin PWA Push Notifications
    Route::post('/push/subscribe',               [AdminPushController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/push/unsubscribe',             [AdminPushController::class, 'unsubscribe'])->name('push.unsubscribe');
    Route::post('/push/test',                    [AdminPushController::class, 'testPush'])->name('push.test');
    Route::get('/notifications/check',           [AdminPushController::class, 'check'])->name('notifications.check');
});
