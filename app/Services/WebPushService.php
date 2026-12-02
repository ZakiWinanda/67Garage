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
    public static function sendToAdmins(string $title, string $body, string $url = '/admin/bookings', string $tag = 'booking-notif'): array
    {
        $publicKey  = config('webpush.public_key');
        $privateKey = config('webpush.private_key');
        $subject    = config('webpush.subject', 'mailto:admin@67garage.id');

        if (!$publicKey || !$privateKey) {
            return ['ok' => false, 'reason' => 'VAPID keys belum diset di server (.env / Railway Variables).', 'total' => 0, 'sent' => 0, 'failed' => 0];
        }

        $subscriptions = PushSubscription::whereHas('user', fn ($q) => $q->where('role', 'admin'))->get();
        if ($subscriptions->isEmpty()) {
            return ['ok' => false, 'reason' => 'Belum ada perangkat Admin yang subscribe notif PWA.', 'total' => 0, 'sent' => 0, 'failed' => 0];
        }

        $sent = 0;
        $failed = 0;
        $errors = [];

        try {
            $webPush = new WebPush(
                [
                    'VAPID' => [
                        'subject'    => $subject,
                        'publicKey'  => $publicKey,
                        'privateKey' => $privateKey,
                    ],
                ],
                [
                    'TTL'     => 86400,
                    'urgency' => 'high',
                ],
                null,
                null,
                null,
                null,
                Log::getLogger()
            );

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
                if ($report->isSuccess()) {
                    $sent++;
                } else {
                    $failed++;
                    $errors[] = $report->getReason();
                    if ($report->isSubscriptionExpired()) {
                        $expiredEndpoint = $report->getRequest()->getUri()->__toString();
                        PushSubscription::where('endpoint_hash', hash('sha256', $expiredEndpoint))->delete();
                    } else {
                        Log::warning('WebPush delivery failed: ' . $report->getReason());
                    }
                }
            }

            return [
                'ok'     => $sent > 0,
                'total'  => $subscriptions->count(),
                'sent'   => $sent,
                'failed' => $failed,
                'errors' => $errors,
            ];
        } catch (\Throwable $e) {
            Log::warning('WebPushService error: ' . $e->getMessage());
            return [
                'ok'     => false,
                'reason' => $e->getMessage(),
                'total'  => $subscriptions->count(),
                'sent'   => $sent,
                'failed' => $failed,
            ];
        }
    }
}
