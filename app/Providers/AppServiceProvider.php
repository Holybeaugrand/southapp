<?php

namespace App\Providers;

use App\Listeners\LogMailMessage;
use App\Models\MailLog;
use App\Models\SmtpSetting;
use App\Services\Mail\MailService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(MailService::class);
    }

    public function boot(): void
    {
        SmtpSetting::applyToConfig();

        // ── Rate limiters ──────────────────────────────────────────────────
        RateLimiter::for('otp-initiation', function (Request $request) {
            $identifier = strtolower(trim((string) ($request->input('email') ?: $request->input('phone') ?: $request->ip())));
            return Limit::perMinute(5)->by($request->ip() . '|' . $request->session()->getId() . '|' . $identifier);
        });

        RateLimiter::for('otp-verify', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip() . '|' . $request->session()->getId());
        });

        RateLimiter::for('otp-resend', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip() . '|' . $request->session()->getId());
        });

        // ── Queue hooks ───────────────────────────────────────────────────
        Queue::before(function (): void {
            SmtpSetting::resetRuntimeState();
            SmtpSetting::applyToConfig();
        });

        // Mark mail_logs rows as failed when the queue job that sent them fails.
        Queue::failing(function (JobFailed $event): void {
            try {
                $payload     = $event->job->payload();
                $commandData = unserialize(data_get($payload, 'data.command', ''));

                if (! $commandData) {
                    return;
                }

                // Laravel wraps Mailables in SendQueuedMailable jobs.
                // The mailable is stored on $commandData->mailable.
                $mailable = $commandData->mailable ?? null;

                if (! $mailable) {
                    return;
                }

                $to = null;
                if (property_exists($mailable, 'to') && ! empty($mailable->to)) {
                    $to = data_get($mailable->to, '0.address');
                }

                if (! $to) {
                    return;
                }

                MailLog::where('to_address', $to)
                    ->where('status', MailLog::STATUS_QUEUED)
                    ->latest('id')
                    ->first()
                    ?->update([
                        'status' => MailLog::STATUS_FAILED,
                        'error'  => str($event->exception->getMessage())->limit(1000)->toString(),
                    ]);
            } catch (Throwable) {
                // Queue failure handler must never throw.
            }
        });

        // ── Mail event listeners ──────────────────────────────────────────
        Event::listen(MessageSending::class, [LogMailMessage::class, 'handleSending']);
        Event::listen(MessageSent::class,    [LogMailMessage::class, 'handleSent']);
    }
}
