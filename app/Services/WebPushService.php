<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use RuntimeException;

class WebPushService
{
    public function sendToLogin(string $login, array $payload): array
    {
        $publicKey = config('services.webpush.public_key');
        $privateKey = config('services.webpush.private_key');
        $subject = config('services.webpush.subject');

        if (!$publicKey || !$privateKey || !$subject) {
            throw new RuntimeException('La configuration VAPID des notifications push est incomplète.');
        }

        $subscriptions = DB::table('web_push_subscriptions')
            ->where('user_login', $login)
            ->get();

        if ($subscriptions->isEmpty()) {
            return ['attempted' => 0, 'sent' => 0, 'failed' => 0];
        }

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => $subject,
                'publicKey' => $publicKey,
                'privateKey' => $privateKey,
            ],
        ]);

        $sent = 0;
        foreach ($subscriptions as $storedSubscription) {
            $subscription = Subscription::create([
                'endpoint' => $storedSubscription->endpoint,
                'publicKey' => $storedSubscription->public_key,
                'authToken' => $storedSubscription->auth_token,
                'contentEncoding' => $storedSubscription->content_encoding,
            ]);

            $report = $webPush->sendOneNotification(
                $subscription,
                json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                ['TTL' => 3600, 'urgency' => 'high']
            );

            if ($report->isSuccess()) {
                $sent++;
            } elseif ($report->isSubscriptionExpired()) {
                DB::table('web_push_subscriptions')
                    ->where('endpoint_hash', hash('sha256', $storedSubscription->endpoint))
                    ->delete();
            }
        }

        return [
            'attempted' => $subscriptions->count(),
            'sent' => $sent,
            'failed' => $subscriptions->count() - $sent,
        ];
    }
}
