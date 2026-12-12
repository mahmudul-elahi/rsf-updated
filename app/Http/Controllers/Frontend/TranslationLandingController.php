<?php

namespace App\Http\Controllers\Frontend;

use App\Actions\Frontend\StoreTranslationInquiry;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TranslationLandingController extends Controller
{
    public function index(): View
    {
        return view('frontend.landing.translate');
    }

    public function store(Request $request, StoreTranslationInquiry $submission): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'need_type' => ['required', 'string', Rule::in(StoreTranslationInquiry::NEED_TYPES)],
            'message' => ['nullable', 'string', 'max:5000'],
        ]);

        $submission->handle($validated);

        return redirect()
            ->route('translate.index')
            ->with('success', 'הבקשה נשלחה בהצלחה! נחזור אליכם עם פרטים והצעת מחיר בהקדם.');
    }
}
