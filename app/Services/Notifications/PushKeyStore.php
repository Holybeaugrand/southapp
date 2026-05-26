<?php

namespace App\Services\Notifications;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PushKeyStore
{
    private const STORAGE_PATH = 'notification-center/vapid.json';

    private ?array $cached = null;

    public function publicKey(): string
    {
        return $this->keys()['public_key'];
    }

    public function privateKeyPem(): string
    {
        return $this->keys()['private_key_pem'];
    }

    public function subject(): string
    {
        return $this->keys()['subject'];
    }

    public function keys(): array
    {
        if ($this->cached !== null) {
            return $this->cached;
        }

        $envPublic = config('services.push.vapid_public_key');
        $envPrivate = config('services.push.vapid_private_key');
        $envSubject = config('services.push.subject');

        if ($envPublic && $envPrivate) {
            return $this->cached = [
                'public_key' => $envPublic,
                'private_key_pem' => $envPrivate,
                'subject' => $envSubject ?: $this->defaultSubject(),
            ];
        }

        if (Storage::disk('local')->exists(self::STORAGE_PATH)) {
            $payload = json_decode(Storage::disk('local')->get(self::STORAGE_PATH), true);

            if (is_array($payload) && ! empty($payload['public_key']) && ! empty($payload['private_key_pem'])) {
                return $this->cached = [
                    'public_key' => $payload['public_key'],
                    'private_key_pem' => $payload['private_key_pem'],
                    'subject' => $payload['subject'] ?? $this->defaultSubject(),
                ];
            }
        }

        return $this->cached = $this->generateAndStore();
    }

    private function generateAndStore(): array
    {
        if (! function_exists('openssl_pkey_new')) {
            throw new RuntimeException('OpenSSL is required to generate VAPID keys.');
        }

        $keyPair = openssl_pkey_new([
            'private_key_type' => OPENSSL_KEYTYPE_EC,
            'curve_name' => 'prime256v1',
        ]);

        if ($keyPair === false) {
            throw new RuntimeException('Unable to generate VAPID keys.');
        }

        openssl_pkey_export($keyPair, $privateKeyPem);
        $details = openssl_pkey_get_details($keyPair);
        $ec = $details['ec'] ?? null;

        if (! is_array($ec) || ! isset($ec['x'], $ec['y'])) {
            throw new RuntimeException('Unable to extract VAPID public key.');
        }

        $publicKeyRaw = "\x04"
            . str_pad($ec['x'], 32, "\0", STR_PAD_LEFT)
            . str_pad($ec['y'], 32, "\0", STR_PAD_LEFT);

        $payload = [
            'public_key' => $this->base64UrlEncode($publicKeyRaw),
            'private_key_pem' => $privateKeyPem,
            'subject' => $this->defaultSubject(),
        ];

        Storage::disk('local')->put(self::STORAGE_PATH, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $payload;
    }

    private function defaultSubject(): string
    {
        $email = config('mail.from.address') ?: 'notifications@' . parse_url(config('app.url') ?: 'https://localhost', PHP_URL_HOST);

        return 'mailto:' . $email;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
