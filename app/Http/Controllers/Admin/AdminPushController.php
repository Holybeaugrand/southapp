<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PushSubscription;
use App\Models\User;
use App\Services\Notifications\PushKeyStore;
use App\Services\Notifications\WebPushSender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AdminPushController extends Controller
{
    public function index()
    {
        $stats = [
            'total_subscriptions' => PushSubscription::count(),
            'active_subscriptions' => PushSubscription::active()->count(),
            'expired_subscriptions' => PushSubscription::where('is_active', false)->orWhereNotNull('last_error_at')->count(),
            'unique_users' => PushSubscription::distinct('user_id')->count('user_id'),
            'today_subscriptions' => PushSubscription::whereDate('created_at', today())->count(),
            'today_active' => PushSubscription::active()->whereDate('last_seen_at', today())->count(),
        ];

        $platforms = PushSubscription::selectRaw('platform, COUNT(*) as count')
            ->whereNotNull('platform')
            ->groupBy('platform')
            ->pluck('count', 'platform');

        $browsers = PushSubscription::selectRaw('browser, COUNT(*) as count')
            ->whereNotNull('browser')
            ->groupBy('browser')
            ->pluck('count', 'browser');

        $subscriptions = PushSubscription::with('user')
            ->latest('last_seen_at')
            ->paginate(20);

        $vapidConfigured = $this->isVapidConfigured();

        return view('admin.push.index', compact(
            'stats',
            'platforms',
            'browsers',
            'subscriptions',
            'vapidConfigured'
        ));
    }

    public function broadcast(Request $request, WebPushSender $sender)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:300'],
            'action_url' => ['nullable', 'url', 'max:255'],
            'target' => ['required', 'in:all,active,test'],
        ]);

        // Get target subscriptions
        $query = PushSubscription::query();
        
        if ($data['target'] === 'active') {
            $query->active();
        } elseif ($data['target'] === 'test') {
            // Only send to admin's subscriptions for testing
            $query->whereHas('user', fn($q) => $q->where('email', 'admin@southapp.co.za'));
        }

        $subscriptions = $query->get();
        $sent = 0;
        $failed = 0;

        foreach ($subscriptions as $subscription) {
            $result = $this->sendNotification($subscription, [
                'title' => $data['title'],
                'body' => $data['body'],
                'action_url' => $data['action_url'] ?? url('/'),
                'icon' => '/icons/icon-192.png',
                'badge' => '/icons/icon-192.png',
                'tag' => 'broadcast-' . now()->format('Y-m-d'),
                'requireInteraction' => true,
                'vibrate' => [200, 100, 200],
            ]);

            if ($result) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return back()->with('success', "Broadcast complete: {$sent} sent, {$failed} failed.");
    }

    public function test(Request $request, WebPushSender $sender)
    {
        $request->validate([
            'subscription_id' => ['required', 'exists:push_subscriptions,id'],
        ]);

        $subscription = PushSubscription::findOrFail($request->subscription_id);

        $result = $this->sendNotification($subscription, [
            'title' => 'Test Notification',
            'body' => 'This is a test push notification from SouthApp admin.',
            'action_url' => parse_url(route('account.notifications'), PHP_URL_PATH),
            'icon' => '/icons/icon-192.png',
            'badge' => '/icons/icon-192.png',
            'tag' => 'test-' . time(),
            'requireInteraction' => false,
            'vibrate' => [200, 100, 200],
        ]);

        if ($result) {
            return back()->with('success', 'Test notification sent successfully to ' . $subscription->deviceLabel());
        }

        return back()->with('error', 'Failed to send test notification. Check subscription status.');
    }

    public function deleteSubscription(PushSubscription $subscription)
    {
        $subscription->delete();
        return back()->with('success', 'Push subscription deleted.');
    }

    public function cleanup()
    {
        // Delete inactive/expired subscriptions older than 30 days
        $deleted = PushSubscription::where(function ($query) {
            $query->where('is_active', false)
                ->where('updated_at', '<', now()->subDays(30));
        })->orWhere(function ($query) {
            $query->whereNotNull('last_error_at')
                ->where('last_error_at', '<', now()->subDays(7));
        })->delete();

        return back()->with('success', "Cleaned up {$deleted} expired/invalid subscriptions.");
    }

    public function regenerateVapidKeys(PushKeyStore $keyStore)
    {
        // Clear the cached keys to force regeneration
        $storagePath = 'notification-center/vapid.json';
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists($storagePath)) {
            \Illuminate\Support\Facades\Storage::disk('local')->delete($storagePath);
        }

        // This will auto-generate new keys
        try {
            $keys = $keyStore->keys();

            // Also store in PWA settings for visibility
            \App\Models\PwaSetting::set('push_vapid_public', $keys['public_key']);
            \App\Models\PwaSetting::set('push_vapid_private', base64_encode($keys['private_key_pem']));

            // Deactivate all existing subscriptions (they need to resubscribe with new keys)
            PushSubscription::query()->update(['is_active' => false]);

            return back()->with('success', 'New VAPID keys generated successfully. All existing subscriptions have been deactivated - users will need to re-subscribe on their devices.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to generate VAPID keys: ' . $e->getMessage());
        }
    }

    // ────────────────────────────────────────

    private function sendNotification(PushSubscription $subscription, array $payload): bool
    {
        try {
            $keys = app(PushKeyStore::class);
            $audience = $this->audienceFor($subscription->endpoint);
            $jwt = $this->buildJwt($keys, $audience);
            $publicKey = $keys->publicKey();

            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'vapid t=' . $jwt . ', k=' . $publicKey,
                    'Crypto-Key' => 'p256ecdsa=' . $publicKey,
                    'TTL' => '86400',
                    'Urgency' => 'normal',
                    'Content-Type' => 'application/json',
                ])
                ->withBody(json_encode($payload), 'application/json')
                ->post($subscription->endpoint);

            if ($response->successful()) {
                $subscription->forceFill([
                    'last_sent_at' => now(),
                    'last_error_at' => null,
                    'last_error' => null,
                ])->save();
                return true;
            }

            $error = \Illuminate\Support\Str::limit(trim($response->body()), 500);

            if (in_array($response->status(), [404, 410], true)) {
                $subscription->forceFill([
                    'is_active' => false,
                    'last_error_at' => now(),
                    'last_error' => $error ?: 'Subscription expired.',
                ])->save();
            } else {
                $subscription->forceFill([
                    'last_error_at' => now(),
                    'last_error' => $error ?: ('HTTP ' . $response->status()),
                ])->save();
            }

            return false;
        } catch (\Throwable $e) {
            $subscription->forceFill([
                'last_error_at' => now(),
                'last_error' => \Illuminate\Support\Str::limit($e->getMessage(), 500),
            ])->save();
            return false;
        }
    }

    private function audienceFor(string $endpoint): string
    {
        $parts = parse_url($endpoint);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new \RuntimeException('Invalid push endpoint.');
        }
        $audience = $parts['scheme'] . '://' . $parts['host'];
        if (!empty($parts['port'])) {
            $audience .= ':' . $parts['port'];
        }
        return $audience;
    }

    private function buildJwt(PushKeyStore $keys, string $audience): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'ES256',
        ], JSON_UNESCAPED_SLASHES));

        $claims = $this->base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => now()->addHours(12)->timestamp,
            'sub' => $keys->subject(),
        ], JSON_UNESCAPED_SLASHES));

        $unsigned = $header . '.' . $claims;
        $privateKey = openssl_pkey_get_private($keys->privateKeyPem());
        
        if ($privateKey === false) {
            throw new \RuntimeException('Unable to load VAPID private key.');
        }

        openssl_sign($unsigned, $derSignature, $privateKey, OPENSSL_ALGO_SHA256);
        $signature = $this->derToJose($derSignature);

        return $unsigned . '.' . $this->base64UrlEncode($signature);
    }

    private function derToJose(string $der): string
    {
        $offset = 0;
        if (ord($der[$offset++]) !== 0x30) {
            throw new \RuntimeException('Invalid DER signature.');
        }
        $this->readDerLength($der, $offset);
        if (ord($der[$offset++]) !== 0x02) {
            throw new \RuntimeException('Invalid DER signature.');
        }
        $rLength = $this->readDerLength($der, $offset);
        $r = substr($der, $offset, $rLength);
        $offset += $rLength;
        if (ord($der[$offset++]) !== 0x02) {
            throw new \RuntimeException('Invalid DER signature.');
        }
        $sLength = $this->readDerLength($der, $offset);
        $s = substr($der, $offset, $sLength);
        return str_pad(ltrim($r, "\0"), 32, "\0", STR_PAD_LEFT)
            . str_pad(ltrim($s, "\0"), 32, "\0", STR_PAD_LEFT);
    }

    private function readDerLength(string $der, int &$offset): int
    {
        $length = ord($der[$offset++]);
        if (($length & 0x80) === 0) {
            return $length;
        }
        $byteCount = $length & 0x7f;
        $value = 0;
        for ($i = 0; $i < $byteCount; $i++) {
            $value = ($value << 8) | ord($der[$offset++]);
        }
        return $value;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function isVapidConfigured(): bool
    {
        $public = \App\Models\PwaSetting::get('push_vapid_public');
        $private = \App\Models\PwaSetting::get('push_vapid_private');
        return !empty($public) && !empty($private);
    }
}
