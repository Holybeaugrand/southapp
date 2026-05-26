<?php

namespace App\Mail;

use App\Models\OtpChallenge;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OtpCodeMail extends Mailable
{
    public readonly int $expiresMinutes;
    public readonly string $destination;
    public readonly string $purposeLabel;
    public readonly string $expiresAt;

    public function __construct(
        public readonly OtpChallenge $challenge,
        public readonly string $code,
        public readonly string $appName,
    ) {
        $this->expiresMinutes = max(1, (int) ceil(max(1, $challenge->expiresInSeconds()) / 60));
        $this->destination    = $challenge->destinationMasked();
        $this->purposeLabel   = $challenge->purposeLabel();
        $this->expiresAt      = now()->addSeconds(max(1, $challenge->expiresInSeconds()))->format('H:i \o\n M d');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->appName . ' — Verification Code',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
            with: [
                'code'          => $this->code,
                'appName'       => $this->appName,
                'expiresMinutes'=> $this->expiresMinutes,
                'destination'   => $this->destination,
                'purposeLabel'  => $this->purposeLabel,
                'expiresAt'     => $this->expiresAt,
            ],
        );
    }
}
