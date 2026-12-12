<?php

namespace App\Actions\Frontend;

use App\Mail\ContactSubmissionNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class StoreContactSubmission
{
    /**
     * @param  array{full_name: string, company_name: string, email: string, phone: string, details: string}  $data
     */
    public function handle(array $data): Email
    {
        $email = Email::create($data);
        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new ContactSubmissionNotification($email));
        }

        return $email;
    }
}
