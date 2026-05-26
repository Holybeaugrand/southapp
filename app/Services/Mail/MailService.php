<?php

namespace App\Services\Mail;

use App\Models\MailLog;
use App\Models\SmtpSetting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Centralised mail dispatch service.
 *
 * Responsibilities:
 *  - Route every outgoing email through the admin-configured transport.
 *  - Enforce per-recipient rate limiting to prevent abuse.
 *  - Provide synchronous and queued dispatch modes.
 *  - Record delivery failures back to mail_logs.
 *  - Gracefully degrade: a mail failure never throws to the caller unless
 *    $throw = true is explicitly passed.
 */
class MailService
{
    public const QUEUE_MAIL = 'mail';

    // ── Dispatch modes ────────────────────────────────────────────────────────

    /**
     * Send immediately (synchronous). Suitable for OTP / auth flows where
     * the caller needs the result before continuing.
     *
     * @return array{sent: bool, error: string|null}
     */
    public function sendNow(string $to, Mailable $mailable, bool $throw = false): array
    {
        return $this->dispatch($to, $mailable, queued: false, throw: $throw);
    }

    /**
     * Push to the mail queue and return immediately. Suitable for non-critical
     * notifications where the caller does not need to wait.
     *
     * On shared hosting with sync queue, this still sends immediately but
     * via the proper transport.
     *
     * @return array{sent: bool, error: string|null}
     */
    public function sendQueued(string $to, Mailable $mailable): array
    {
        return $this->dispatch($to, $mailable, queued: true, throw: false);
    }

    // ── Core dispatch ─────────────────────────────────────────────────────────

    private function dispatch(string $to, Mailable $mailable, bool $queued, bool $throw): array
    {
        // Per-recipient rate limit: max 20 emails/hour per address.
        $limitKey = 'mail:to:' . sha1(strtolower(trim($to)));
        if (RateLimiter::tooManyAttempts($limitKey, maxAttempts: 20)) {
            $error = "Rate limit exceeded for {$to} — max 20 emails/hour.";
            Log::warning('[MailService] ' . $error);

            if ($throw) {
                throw new \RuntimeException($error);
            }

            return ['sent' => false, 'error' => $error];
        }
        RateLimiter::hit($limitKey, decaySeconds: 3600);

        // Ensure the runtime config reflects the latest DB settings.
        SmtpSetting::applyToConfig();

        $transport = SmtpSetting::get('transport', 'smtp');

        try {
            $mailer = Mail::mailer($transport);

            if ($queued && config('queue.default') !== 'sync') {
                $mailer->to($to)->queue($mailable->onQueue(self::QUEUE_MAIL));
            } else {
                $mailer->to($to)->send($mailable);
            }

            return ['sent' => true, 'error' => null];
        } catch (Throwable $e) {
            report($e);
            $this->markLastLogFailed($to, $e->getMessage());

            if ($throw) {
                throw $e;
            }

            return ['sent' => false, 'error' => str($e->getMessage())->limit(500)->toString()];
        }
    }

    // ── Retry ─────────────────────────────────────────────────────────────────

    /**
     * Retry a specific failed/stale MailLog entry by resending the original
     * message with a new Mailable of the same class (if resendable).
     * Currently used from the admin UI for generic "nudge" re-send.
     *
     * @return array{sent: bool, error: string|null}
     */
    public function retryLog(MailLog $log, Mailable $mailable): array
    {
        $log->increment('attempts');
        $log->update(['status' => MailLog::STATUS_QUEUED, 'error' => null]);

        $result = $this->dispatch($log->to_address, $mailable, queued: false, throw: false);

        if (! $result['sent']) {
            $log->update([
                'status' => MailLog::STATUS_FAILED,
                'error'  => $result['error'],
            ]);
        } else {
            $log->update([
                'status'  => MailLog::STATUS_SENT,
                'sent_at' => now(),
            ]);
        }

        return $result;
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function markLastLogFailed(string $to, string $errorMessage): void
    {
        try {
            MailLog::where('to_address', $to)
                ->where('status', MailLog::STATUS_QUEUED)
                ->latest('id')
                ->first()
                ?->update([
                    'status' => MailLog::STATUS_FAILED,
                    'error'  => str($errorMessage)->limit(1000)->toString(),
                ]);
        } catch (Throwable) {
            // Logging must never break mail flow.
        }
    }

    /**
     * Mark all log entries that have been stuck in "queued" for longer than
     * $minutes as "failed". Called by the mail:maintenance command and the
     * queue failure listener.
     */
    public function cleanStaleQueued(int $minutes = 60): int
    {
        return MailLog::where('status', MailLog::STATUS_QUEUED)
            ->where('created_at', '<', now()->subMinutes($minutes))
            ->update([
                'status' => MailLog::STATUS_FAILED,
                'error'  => 'Marked stale by maintenance — never acknowledged as sent.',
            ]);
    }
}
