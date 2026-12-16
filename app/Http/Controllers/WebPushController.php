<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WebPushController extends Controller
{
    public function publicKey(Request $request): JsonResponse
    {
        if (!$this->isRecipient($request)) {
            abort(403);
        }

        $publicKey = config('services.webpush.public_key');
        if (!$publicKey) {
            return response()->json(['message' => 'La clé publique VAPID n’est pas configurée.'], 503);
        }

        return response()->json(['publicKey' => $publicKey]);
    }

    public function subscribe(Request $request): JsonResponse
    {
        if (!$this->isRecipient($request)) {
            abort(403);
        }

        $validated = $request->validate([
            'endpoint' => [
                'required',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    $trustedDomains = [
                        'fcm.googleapis.com',
                        'fcmregistrations.googleapis.com',
                        'push.services.mozilla.com',
                        'push.apple.com',
                        'notify.windows.com',
                    ];
                    $isTrustedHost = collect($trustedDomains)->contains(function (string $domain) use ($host): bool {
                        return $host === $domain || str_ends_with($host, '.' . $domain);
                    });

                    if ($scheme !== 'https' || !$isTrustedHost) {
                        $fail('Le point de terminaison push doit appartenir à un fournisseur de notification reconnu.');
                    }
                },
            ],
            'keys.p256dh' => ['required', 'string', 'max:256'],
            'keys.auth' => ['required', 'string', 'max:256'],
            'contentEncoding' => ['nullable', 'in:aes128gcm,aesgcm'],
        ]);

        $endpoint = $validated['endpoint'];
        DB::table('web_push_subscriptions')->updateOrInsert(
            ['endpoint_hash' => hash('sha256', $endpoint)],
            [
                'user_login' => config('services.webpush.recipient_login', 'ML'),
                'endpoint' => $endpoint,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return response()->json(['success' => true]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        if (!$this->isRecipient($request)) {
            abort(403);
        }

        $validated = $request->validate([
            'endpoint' => [
                'required',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                    $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
                    $trustedDomains = [
                        'fcm.googleapis.com',
                        'fcmregistrations.googleapis.com',
                        'push.services.mozilla.com',
                        'push.apple.com',
                        'notify.windows.com',
                    ];
                    $isTrustedHost = collect($trustedDomains)->contains(function (string $domain) use ($host): bool {
                        return $host === $domain || str_ends_with($host, '.' . $domain);
                    });

                    if ($scheme !== 'https' || !$isTrustedHost) {
                        $fail('Le point de terminaison push doit appartenir à un fournisseur de notification reconnu.');
                    }
                },
            ],
        ]);

        DB::table('web_push_subscriptions')
            ->where('user_login', config('services.webpush.recipient_login', 'ML'))
            ->where('endpoint_hash', hash('sha256', $validated['endpoint']))
            ->delete();

        return response()->json(['success' => true]);
    }

    private function isRecipient(Request $request): bool
    {
        $login = $request->session()->get('userdata.user_name', '');
        $recipient = config('services.webpush.recipient_login', 'ML');

        return strcasecmp(trim((string) $login), trim((string) $recipient)) === 0;
    }
}
