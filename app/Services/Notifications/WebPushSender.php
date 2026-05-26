<?php

namespace App\Services\Notifications;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class WebPushSender
{
    public function __construct(private readonly PushKeyStore $keys)
    {
    }

    public function sendWakeUp(PushSubscription $subscription): bool
    {
        if (! $subscription->is_active) {
            return false;
        }

        if ($subscription->expires_at && $subscription->expires_at->isPast()) {
            $subscription->forceFill([
                'is_active' => false,
                'last_error_at' => now(),
                'last_error' => 'Subscription expired.',
            ])->save();

            return false;
        }

        try {
            $audience = $this->audienceFor($subscription->endpoint);
            $jwt = $this->buildJwt($audience);
            $publicKey = $this->keys->publicKey();

            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'vapid t=' . $jwt . ', k=' . $publicKey,
                    'Crypto-Key' => 'p256ecdsa=' . $publicKey,
                    'TTL' => '60',
                    'Urgency' => 'high',
                ])
                ->withBody('', 'application/octet-stream')
                ->post($subscription->endpoint);

            if ($response->successful()) {
                $subscription->forceFill([
                    'last_sent_at' => now(),
                    'last_error_at' => null,
                    'last_error' => null,
                ])->save();

                return true;
            }

            $error = Str::limit(trim($response->body()), 500);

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
        } catch (Throwable $e) {
            report($e);

            $subscription->forceFill([
                'last_error_at' => now(),
                'last_error' => Str::limit($e->getMessage(), 500),
            ])->save();

            return false;
        }
    }

    private function buildJwt(string $audience): string
    {
        $header = $this->base64UrlEncode(json_encode([
            'typ' => 'JWT',
            'alg' => 'ES256',
        ], JSON_UNESCAPED_SLASHES));

        $claims = $this->base64UrlEncode(json_encode([
            'aud' => $audience,
            'exp' => now()->addHours(12)->timestamp,
            'sub' => $this->keys->subject(),
        ], JSON_UNESCAPED_SLASHES));

        $unsigned = $header . '.' . $claims;

        $privateKey = openssl_pkey_get_private($this->keys->privateKeyPem());

        if ($privateKey === false) {
            throw new RuntimeException('Unable to load VAPID private key.');
        }

        openssl_sign($unsigned, $derSignature, $privateKey, OPENSSL_ALGO_SHA256);
        $signature = $this->derToJose($derSignature);

        return $unsigned . '.' . $this->base64UrlEncode($signature);
    }

    private function audienceFor(string $endpoint): string
    {
        $parts = parse_url($endpoint);

        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new RuntimeException('Invalid push endpoint.');
        }

        $audience = $parts['scheme'] . '://' . $parts['host'];

        if (! empty($parts['port'])) {
            $audience .= ':' . $parts['port'];
        }

        return $audience;
    }

    private function derToJose(string $der): string
    {
        $offset = 0;

        if (ord($der[$offset++]) !== 0x30) {
            throw new RuntimeException('Invalid DER signature.');
        }

        $this->readDerLength($der, $offset);

        if (ord($der[$offset++]) !== 0x02) {
            throw new RuntimeException('Invalid DER signature.');
        }

        $rLength = $this->readDerLength($der, $offset);
        $r = substr($der, $offset, $rLength);
        $offset += $rLength;

        if (ord($der[$offset++]) !== 0x02) {
            throw new RuntimeException('Invalid DER signature.');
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
}
