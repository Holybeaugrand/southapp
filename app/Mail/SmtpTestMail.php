<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SmtpTestMail extends Mailable
{
    public function __construct(
        public readonly array $snapshot,
        public readonly string $recipientEmail,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: config('app.name', 'SouthApp') . ' — Mail Delivery Test',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.test',
            with: [
                'rows'      => $this->snapshot,
                'recipient' => $this->recipientEmail,
                'sentAt'    => now()->format('M d, Y \a\t H:i T'),
            ],
        );
    }
}
