<?php

namespace App\Actions\Frontend;

use App\Models\Setting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Emails the team about a new website submission straight away.
 *
 * The site runs on shared hosting with no queue worker, so the email is sent during the request.
 * The submission is already saved in Admin > Messages, so a mail failure is logged instead of shown to the visitor.
 */
class NotifyTeam
{
    public function handle(Mailable $mailable): void
    {
        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if (! $recipientEmail) {
            return;
        }

        try {
            Mail::to($recipientEmail)->send($mailable);
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
