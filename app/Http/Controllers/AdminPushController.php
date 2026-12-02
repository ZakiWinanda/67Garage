<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\PushSubscription;
use App\Services\WebPushService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminPushController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'endpoint'         => 'required|url|max:2000',
            'keys.p256dh'      => 'required|string',
            'keys.auth'        => 'required|string',
            'contentEncoding'  => 'nullable|string|max:30',
        ]);

        $hash = hash('sha256', $validated['endpoint']);

        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'user_id'          => Auth::id(),
                'endpoint'         => $validated['endpoint'],
                'public_key'       => $validated['keys']['p256dh'],
                'auth_token'       => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'user_agent'       => substr((string) $request->userAgent(), 0, 255),
            ]
        );

        return response()->json(['status' => 'subscribed']);
    }

    public function unsubscribe(Request $request)
    {
        $request->validate(['endpoint' => 'required|string']);
        PushSubscription::where('endpoint_hash', hash('sha256', $request->endpoint))->delete();

        return response()->json(['status' => 'unsubscribed']);
    }

    public function testPush()
    {
        $result = WebPushService::sendToAdmins(
            '🔔 Tes Notif PWA 67 Garage',
            'Notifikasi push server ke perangkat Admin berfungsi normal!',
            '/admin/bookings?status=pending',
            'test-' . time()
        );

        return response()->json($result);
    }

    /**
     * Endpoint ringan untuk polling in-app bell & toast notifikasi admin.
     */
    public function check(Request $request)
    {
        $afterId = (int) $request->query('after_id', 0);

        $pendingCount = Booking::where('status', 'pending')->count();
        $latestBookings = Booking::with(['user:id,name', 'service:id,name'])
            ->where('status', 'pending')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(fn ($b) => [
                'id'           => $b->id,
                'booking_code' => $b->booking_code,
                'booking_type' => $b->booking_type,
                'customer'     => $b->user?->name ?? 'Pelanggan',
                'service'      => $b->service?->name ?? 'Layanan Bengkel',
                'plate'        => $b->license_plate,
                'created_at'   => $b->created_at?->diffForHumans(),
            ]);

        $newItems = [];
        if ($afterId > 0) {
            $newItems = Booking::with(['user:id,name', 'service:id,name'])
                ->where('id', '>', $afterId)
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn ($b) => [
                    'id'           => $b->id,
                    'booking_code' => $b->booking_code,
                    'booking_type' => $b->booking_type,
                    'customer'     => $b->user?->name ?? 'Pelanggan',
                    'service'      => $b->service?->name ?? 'Layanan Bengkel',
                    'plate'        => $b->license_plate,
                ]);
        }

        $maxId = (int) (Booking::max('id') ?? 0);

        return response()->json([
            'pending_count'   => $pendingCount,
            'max_id'          => $maxId,
            'new_bookings'    => $newItems,
            'latest_pending'  => $latestBookings,
        ]);
    }
}
