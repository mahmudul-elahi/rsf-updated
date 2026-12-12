<?php

namespace App\Http\Controllers\Frontend;

use App\Actions\Frontend\StoreContactSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request, StoreContactSubmission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255', Rule::regex('/^[0-9+ -]+$/')],
            'details' => ['required', 'string'],
        ]);

        $submission->handle($validated);

        return redirect()->back()->with('success', 'הודעתך נשלחה בהצלחה!');
    }
}
