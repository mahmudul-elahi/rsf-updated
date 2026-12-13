<?php

namespace App\Http\Controllers\Frontend;

use App\Actions\Frontend\StoreContactSubmission;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request, StoreContactSubmission $submission): RedirectResponse
    {
        $validated = $request->validate(StoreContactSubmission::rules());

        $submission->handle($validated);

        return redirect()->back()->with('success', 'הודעתך נשלחה בהצלחה!');
    }
}
