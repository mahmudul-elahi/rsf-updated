<?php

namespace App\Mail;

use App\Models\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TranslationInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $answers  Lead form answers keyed by Hebrew label.
     */
    public function __construct(
        public Email $email,
        public array $answers,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address((string) $this->email->email, $this->email->full_name),
            ],
            subject: 'פנייה חדשה – תרגום סימולטני',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.translation-inquiry-notification',
        );
    }
}
