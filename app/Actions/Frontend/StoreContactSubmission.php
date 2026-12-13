<?php

namespace App\Actions\Frontend;

use App\Mail\ContactSubmissionNotification;
use App\Models\Email;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class StoreContactSubmission
{
    /**
     * Rules for the fields that are switched on under Admin > Homepage.
     *
     * @return array<string, array<int, string|ValidationRule>>
     */
    public static function rules(): array
    {
        $settings = Setting::where('key', HomepageContent::SETTING_KEY)->pluck('value', 'key')->all();
        $optionalFields = HomepageContent::from($settings)['contact_fields'];

        return collect([
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255', Rule::regex('/^[0-9+ -]+$/')],
            'details' => ['required', 'string'],
        ])
            ->reject(fn (array $rules, string $field): bool => in_array($field, HomepageContent::OPTIONAL_CONTACT_FIELDS, true)
                && ! in_array($field, $optionalFields, true))
            ->all();
    }

    /**
     * @param  array{full_name: string, email: string, company_name?: string, phone?: string, details?: string}  $data
     */
    public function handle(array $data): Email
    {
        $email = Email::create(['details' => '', ...$data]);
        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new ContactSubmissionNotification($email));
        }

        return $email;
    }
}
