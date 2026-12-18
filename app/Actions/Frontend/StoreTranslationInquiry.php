<?php

namespace App\Actions\Frontend;

use App\Mail\TranslationInquiryNotification;
use App\Models\Email;

class StoreTranslationInquiry
{
    public const NEED_TYPES = ['אירוע / כנס', 'הדרכה פנימית בחברה', 'עדיין לא בטוח/ה'];

    public function __construct(private readonly NotifyTeam $notifyTeam) {}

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

        $this->notifyTeam->handle(new TranslationInquiryNotification($email, $answers));

        return $email;
    }
}
