<?php

namespace App\Listeners;

use App\Models\MailLog;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mime\Email;
use Throwable;

/**
 * Persists every outgoing email to the `mail_logs` table.
 * Listens to MessageSending (creates log row) and MessageSent (marks delivered).
 * Failures are caught silently — logging must never break mail flow.
 */
class LogMailMessage
{
    /** In-request cache mapping message-id → MailLog id */
    protected static array $idMap = [];

    /** Tracks already-processed email objects within this request to prevent duplicate rows */
    protected static array $seenObjects = [];

    public function handleSending(MessageSending $event): void
    {
        try {
            $email = $event->message;

            // Idempotency guard: if this exact email object has already been recorded
            // (the event can fire multiple times via fallback/roundrobin transports), skip.
            $oid = spl_object_id($email);
            if (isset(static::$seenObjects[$oid])) {
                return;
            }
            static::$seenObjects[$oid] = true;

            $to     = $this->firstAddress($email->getTo());
            $from   = $this->firstAddress($email->getFrom());
            $body   = $email->getHtmlBody() ?? $email->getTextBody() ?? '';
            $msgId  = $this->messageId($email);

            $log = MailLog::create([
                'to_address'   => $to['address'],
                'to_name'      => $to['name'],
                'from_address' => $from['address'],
                'from_name'    => $from['name'],
                'subject'      => $email->getSubject(),
                'mailer'       => config('mail.default'),
                'status'       => MailLog::STATUS_QUEUED,
                'attempts'     => 1,
                'size_bytes'   => strlen($body),
                'meta'         => ['message_id' => $msgId],
            ]);

            if ($msgId) {
                static::$idMap[$msgId] = $log->id;
            }
        } catch (Throwable $e) {
            Log::warning('MailLog: failed to record sending event', ['error' => $e->getMessage()]);
        }
    }

    public function handleSent(MessageSent $event): void
    {
        try {
            $email = $event->message;
            $msgId = $this->messageId($email);

            $log = $this->findLog($msgId, $email);
            if (!$log) return;

            $log->update([
                'status'  => MailLog::STATUS_SENT,
                'sent_at' => now(),
            ]);
        } catch (Throwable $e) {
            Log::warning('MailLog: failed to record sent event', ['error' => $e->getMessage()]);
        }
    }

    // ── Helpers ─────────────────────────────────────────────────────────────
    protected function firstAddress(array $addresses): array
    {
        $first = $addresses[0] ?? null;
        return [
            'address' => $first?->getAddress() ?: 'unknown',
            'name'    => $first?->getName() ?: null,
        ];
    }

    protected function messageId(Email $email): ?string
    {
        $id = $email->getHeaders()->get('Message-ID');
        return $id ? $id->getBodyAsString() : null;
    }

    protected function findLog(?string $msgId, Email $email): ?MailLog
    {
        if ($msgId && isset(static::$idMap[$msgId])) {
            return MailLog::find(static::$idMap[$msgId]);
        }

        // Fallback: best-effort match on the most recent queued row for this recipient
        $to = $this->firstAddress($email->getTo())['address'];
        return MailLog::where('to_address', $to)
            ->where('status', MailLog::STATUS_QUEUED)
            ->latest('id')
            ->first();
    }
}
