<?php

namespace App\Services\Otp;

use App\Mail\OtpCodeMail;
use App\Models\OtpChallenge;
use App\Models\OtpSetting;
use App\Services\Mail\MailService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class OtpDeliveryManager
{
    public function send(OtpChallenge $challenge, string $code): array
    {
        return match ($challenge->channel) {
            'sms' => $this->sendSms($challenge, $code),
            default => $this->sendEmail($challenge, $code),
        };
    }

    private function sendEmail(OtpChallenge $challenge, string $code): array
    {
        $mailable = new OtpCodeMail($challenge, $code, config('app.name', 'SouthApp'));

        // OTP delivery is always synchronous — the caller needs the result immediately.
        $result = app(MailService::class)->sendNow((string) $challenge->destination, $mailable);

        return [
            'sent'     => $result['sent'],
            'provider' => 'mail',
            'message'  => $result['error'],
        ];
    }

    private function sendSms(OtpChallenge $challenge, string $code): array
    {
        $settings = OtpSetting::effective();
        $message = str_replace(
            ['{app}', '{code}', '{minutes}'],
            [config('app.name', 'SouthApp'), $code, (string) max(1, (int) ceil($challenge->expiresInSeconds() / 60))],
            $settings['sms_body_template'] ?? '{app} code: {code}.'
        );

        $driver = $settings['sms_driver'] ?? 'log';

        if ($driver === 'http' && filled($settings['sms_endpoint'] ?? null)) {
            try {
                $method = strtolower((string) ($settings['sms_method'] ?? 'post'));
                $request = Http::timeout(15);

                if (filled($settings['sms_api_key'] ?? null)) {
                    $request = $request->withToken((string) $settings['sms_api_key']);
                }

                $response = $request->{$method}((string) $settings['sms_endpoint'], [
                    'to' => (string) $challenge->destination,
                    'from' => $settings['sms_sender'] ?? config('app.name', 'SouthApp'),
                    'message' => $message,
                    'code' => $code,
                    'purpose' => $challenge->purpose,
                    'destination' => $challenge->destinationMasked(),
                ]);

                if ($response->successful()) {
                    return ['sent' => true, 'provider' => 'http', 'message' => null];
                }

                return [
                    'sent' => false,
                    'provider' => 'http',
                    'message' => trim((string) $response->body()) ?: 'HTTP ' . $response->status(),
                ];
            } catch (Throwable $e) {
                report($e);

                return [
                    'sent' => false,
                    'provider' => 'http',
                    'message' => str($e->getMessage())->limit(500)->toString(),
                ];
            }
        }

        Log::info('OTP SMS delivery', [
            'to' => (string) $challenge->destination,
            'purpose' => $challenge->purpose,
            'code' => $code,
            'message' => $message,
            'provider' => $driver,
        ]);

        return ['sent' => true, 'provider' => 'log', 'message' => null];
    }
}
