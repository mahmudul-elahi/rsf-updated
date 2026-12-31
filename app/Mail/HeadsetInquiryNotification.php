<?php

namespace App\Mail;

use App\Models\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HeadsetInquiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $answers  Questionnaire answers keyed by Hebrew label.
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
            subject: 'פנייה חדשה – אוזניות אישיות',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.headset-inquiry-notification',
        );
    }
}
