<?php

namespace App\Actions\Frontend;

use App\Mail\HeadsetInquiryNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class StoreHeadsetInquiry
{
    public const ORGANIZATION_TYPES = ['בית ספר / חינוך', 'בית חולים', 'קורסים והדרכות', 'חברה / ארגון', 'מוזיאון / מרכז מבקרים', 'אירועים וכנסים', 'אחר'];

    public const USE_CASES = ['מחשבים ועמדות שמע', 'האזנה אישית', 'הדרכות וקבוצות', 'תרגום והרצאות', 'סיורי מבקרים', 'אחר'];

    public const PRIORITIES = ['פתרון חסכוני', 'איכות שמע גבוהה', 'שימוש חוזר', 'צריכים המלצה'];

    /**
     * @param  array{organization_type: string, organization_type_other?: ?string, use_case: string, use_case_other?: ?string, quantity: int, priority: string, full_name: string, company_name: string, email: string, phone: string}  $data
     */
    public function handle(array $data): Email
    {
        $answers = [
            'סוג ארגון' => $this->resolveOther($data['organization_type'], $data['organization_type_other'] ?? null),
            'שימוש' => $this->resolveOther($data['use_case'], $data['use_case_other'] ?? null),
            'כמות אוזניות' => $data['quantity'] >= 5000 ? '5000+' : (string) $data['quantity'],
            'מה חשוב לכם' => $data['priority'],
        ];

        $details = collect($answers)
            ->map(fn (string $value, string $label): string => "{$label}: {$value}")
            ->implode("\n");

        $email = Email::create([
            'full_name' => $data['full_name'],
            'company_name' => $data['company_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'details' => $details,
        ]);

        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new HeadsetInquiryNotification($email, $answers));
        }

        return $email;
    }

    private function resolveOther(string $value, ?string $other): string
    {
        return $value === 'אחר' && filled($other) ? $other : $value;
    }
}
