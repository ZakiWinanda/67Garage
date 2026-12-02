<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    /**
     * Kirim Web Push Notification ke semua perangkat Admin yang terdaftar.
     */
    public static function sendToAdmins(string $title, string $body, string $url = '/admin/bookings', string $tag = 'booking-notif'): void
    {
        $publicKey  = config('webpush.public_key');
        $privateKey = config('webpush.private_key');
        $subject    = config('webpush.subject', 'mailto:admin@67garage.id');

        if (!$publicKey || !$privateKey) {
            return;
        }

        $subscriptions = PushSubscription::whereHas('user', fn ($q) => $q->where('role', 'admin'))->get();
        if ($subscriptions->isEmpty()) {
            return;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject'    => $subject,
                    'publicKey'  => $publicKey,
                    'privateKey' => $privateKey,
                ],
            ]);

            $payload = json_encode([
                'title' => $title,
                'body'  => $body,
                'url'   => $url,
                'tag'   => $tag,
                'icon'  => '/images/icons/icon-192x192.png',
                'badge' => '/images/icons/icon-192x192.png',
            ]);

            foreach ($subscriptions as $sub) {
                $webPush->queueNotification(
                    Subscription::create([
                        'endpoint'        => $sub->endpoint,
                        'publicKey'       => $sub->public_key,
                        'authToken'       => $sub->auth_token,
                        'contentEncoding' => $sub->content_encoding ?: 'aes128gcm',
                    ]),
                    $payload
                );
            }

            foreach ($webPush->flush() as $report) {
                if ($report->isSubscriptionExpired()) {
                    $expiredEndpoint = $report->getRequest()->getUri()->__toString();
                    PushSubscription::where('endpoint_hash', hash('sha256', $expiredEndpoint))->delete();
                } elseif (!$report->isSuccess()) {
                    Log::warning('WebPush delivery failed: ' . $report->getReason());
                }
            }
        } catch (\Throwable $e) {
            Log::warning('WebPushService error: ' . $e->getMessage());
        }
    }
}
