<?php

namespace App\Http\Controllers\Frontend;

use App\Actions\Frontend\StoreHeadsetInquiry;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HeadsetLandingController extends Controller
{
    public function index(): View
    {
        return view('frontend.landing.headsets');
    }

    public function store(Request $request, StoreHeadsetInquiry $submission): RedirectResponse
    {
        $validated = $request->validate([
            'organization_type' => ['required', 'string', Rule::in(StoreHeadsetInquiry::ORGANIZATION_TYPES)],
            'organization_type_other' => ['nullable', 'required_if:organization_type,אחר', 'string', 'max:255'],
            'use_case' => ['required', 'string', Rule::in(StoreHeadsetInquiry::USE_CASES)],
            'use_case_other' => ['nullable', 'required_if:use_case,אחר', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'priority' => ['required', 'string', Rule::in(StoreHeadsetInquiry::PRIORITIES)],
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'privacy' => ['accepted'],
        ]);

        $submission->handle($validated);

        return redirect()
            ->route('headsets.index')
            ->with('success', 'הבקשה נשלחה בהצלחה! נחזור אליכם עם התאמה והצעת מחיר בהקדם.');
    }
}
