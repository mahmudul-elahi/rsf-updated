<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\TranslationInquiryNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class TranslationLandingController extends Controller
{
    /**
     * Need type options presented in the lead form.
     *
     * @var list<string>
     */
    private const NEED_TYPES = [
        'אירוע / כנס',
        'הדרכה פנימית בחברה',
        'עדיין לא בטוח/ה',
    ];

    public function index()
    {
        return view('frontend.landing.translate', [
            'needTypes' => self::NEED_TYPES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'need_type' => ['required', 'string', Rule::in(self::NEED_TYPES)],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $answers = [
            'סוג הצורך' => $validated['need_type'],
            'פרטים נוספים' => filled($validated['message'] ?? null) ? $validated['message'] : 'לא נמסר',
        ];

        $details = collect([
            'מקור הפנייה' => 'דף תרגום סימולטני',
            ...$answers,
        ])
            ->map(fn (string $value, string $label): string => "{$label}: {$value}")
            ->implode("\n");

        $email = Email::create([
            'full_name' => $validated['full_name'],
            'company_name' => $validated['company_name'] ?? null,
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'details' => $details,
        ]);

        $recipientEmail = Setting::where('key', 'contact_email')->value('value')
            ?: config('mail.to_address');

        if ($recipientEmail) {
            Mail::to($recipientEmail)->queue(new TranslationInquiryNotification($email, $answers));
        }

        return redirect()
            ->route('translate.index')
            ->with('success', 'הבקשה נשלחה בהצלחה! נחזור אליכם עם פרטים והצעת מחיר בהקדם.');
    }
}
