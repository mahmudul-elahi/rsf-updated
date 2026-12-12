<?php

namespace App\Actions\Frontend;

use App\Mail\TranslationInquiryNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class StoreTranslationInquiry
{
    public const NEED_TYPES = ['אירוע / כנס', 'הדרכה פנימית בחברה', 'עדיין לא בטוח/ה'];

    /**
     * @param  array{full_name: string, company_name?: ?string, email: string, phone: string, need_type: string, message?: ?string}  $data
     */
    public function handle(array $data): Email
    {
        $answers = [
            'סוג הצורך' => $data['need_type'],
            'פרטים נוספים' => filled($data['message'] ?? null) ? $data['message'] : 'לא נמסר',
        ];

        $details = collect([
            'מקור הפנייה' => 'דף תרגום סימולטני',
            ...$answers,
        ])
            ->map(fn (string $value, string $label): string => "{$label}: {$value}")
            ->implode("\n");

        $email = Email::create([
            'full_name' => $data['full_name'],
            'company_name' => $data['company_name'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'],
            'details' => $details,
        ]);

        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new TranslationInquiryNotification($email, $answers));
        }

        return $email;
    }
}
