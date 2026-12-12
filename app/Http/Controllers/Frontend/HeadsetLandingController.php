<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\HeadsetInquiryNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class HeadsetLandingController extends Controller
{
    /**
     * Organization type options presented in question 1.
     *
     * @var list<string>
     */
    private const ORGANIZATION_TYPES = [
        'בית ספר / חינוך',
        'בית חולים',
        'קורסים והדרכות',
        'חברה / ארגון',
        'מוזיאון / מרכז מבקרים',
        'אירועים וכנסים',
        'אחר',
    ];

    /**
     * Use-case options presented in question 2.
     *
     * @var list<string>
     */
    private const USE_CASES = [
        'מחשבים ועמדות שמע',
        'האזנה אישית',
        'הדרכות וקבוצות',
        'תרגום והרצאות',
        'סיורי מבקרים',
        'אחר',
    ];

    /**
     * Priority options presented in question 4.
     *
     * @var list<string>
     */
    private const PRIORITIES = [
        'פתרון חסכוני',
        'איכות שמע גבוהה',
        'שימוש חוזר',
        'צריכים המלצה',
    ];

    public function index()
    {
        return view('frontend.landing.headsets', [
            'organizationTypes' => self::ORGANIZATION_TYPES,
            'useCases' => self::USE_CASES,
            'priorities' => self::PRIORITIES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_type' => ['required', 'string', Rule::in(self::ORGANIZATION_TYPES)],
            'organization_type_other' => ['nullable', 'required_if:organization_type,אחר', 'string', 'max:255'],
            'use_case' => ['required', 'string', Rule::in(self::USE_CASES)],
            'use_case_other' => ['nullable', 'required_if:use_case,אחר', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'priority' => ['required', 'string', Rule::in(self::PRIORITIES)],
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'privacy' => ['accepted'],
        ]);

        $answers = [
            'סוג ארגון' => $this->resolveOther($validated['organization_type'], $validated['organization_type_other'] ?? null),
            'שימוש' => $this->resolveOther($validated['use_case'], $validated['use_case_other'] ?? null),
            'כמות אוזניות' => $this->quantityLabel((int) $validated['quantity']),
            'מה חשוב לכם' => $validated['priority'],
        ];

        $details = collect($answers)
            ->map(fn (string $value, string $label): string => "{$label}: {$value}")
            ->implode("\n");

        $email = Email::create([
            'full_name' => $validated['full_name'],
            'company_name' => $validated['company_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'details' => $details,
        ]);

        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new HeadsetInquiryNotification($email, $answers));
        }

        return redirect()
            ->route('headsets.index')
            ->with('success', 'הבקשה נשלחה בהצלחה! נחזור אליכם עם התאמה והצעת מחיר בהקדם.');
    }

    /**
     * Use the free-text value when the visitor picked the "other" option.
     */
    private function resolveOther(string $value, ?string $other): string
    {
        return $value === 'אחר' && filled($other) ? $other : $value;
    }

    private function quantityLabel(int $quantity): string
    {
        return $quantity >= 5000 ? '5000+' : (string) $quantity;
    }
}
