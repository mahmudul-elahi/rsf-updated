<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Mail\AdminEmailReply;
use App\Models\Email;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class EmailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Factory|\Illuminate\Contracts\View\View
    {
        $emails = Email::orderBy('is_fav', 'desc')->latest()
            ->paginate(10);

        return view('backend.emails.index', [
            'emails' => $emails,
            'unreadMessages' => Email::where('is_read', false)->count(),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Email $email): Factory|\Illuminate\Contracts\View\View
    {
        if (! $email->is_read) {
            $email->forceFill([
                'is_read' => true,
                'read_at' => now(),
            ])->save();
        }

        return view('backend.emails.show', ['email' => $email]);
    }

    public function reply(Request $request, Email $email): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        try {
            Mail::to($validated['recipient_email'])->send(new AdminEmailReply(
                recipientName: $email->full_name,
                subjectLine: $validated['subject'],
                messageBody: $validated['message'],
            ));
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->with('error', 'The reply could not be sent. Check the mail settings and try again.');
        }

        return to_route('emails.show', $email)
            ->with('success', 'Reply sent successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function mark_as_read(Email $email): RedirectResponse
    {
        $email->forceFill([
            'is_read' => true,
            'read_at' => now(),
        ])->save();

        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function fav(Email $email): RedirectResponse
    {
        $email->forceFill([
            'is_fav' => ! $email->is_fav,
        ])->save();

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Email $email): RedirectResponse
    {
        $email->delete();

        return back()->with('success', 'Message moved to trash.');
    }

    /**
     * List deleted messages, which are removed for good after a while.
     */
    public function trash(): View
    {
        return view('backend.emails.trash', [
            'emails' => Email::onlyTrashed()->latest('deleted_at')->paginate(10),
            'keepDays' => Email::TRASH_DAYS,
        ]);
    }

    public function restore(Email $email): RedirectResponse
    {
        $email->restore();

        return back()->with('success', 'Message restored to the inbox.');
    }

    public function forceDestroy(Email $email): RedirectResponse
    {
        abort_unless($email->trashed(), 404);

        $email->forceDelete();

        return back()->with('success', 'Message deleted for good.');
    }
}
