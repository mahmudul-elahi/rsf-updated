<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReplyEmailRequest;
use App\Models\Email;
use App\Services\Backend\EmailService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EmailController extends Controller
{
    public function __construct(private readonly EmailService $emailService) {}

    public function index(): View
    {
        return view('backend.emails.index', [
            'emails' => $this->emailService->paginate(),
            'unreadMessages' => $this->emailService->unreadCount(),
        ]);
    }

    public function show(Email $email): View
    {
        $this->emailService->open($email);

        return view('backend.emails.show', ['email' => $email]);
    }

    public function reply(ReplyEmailRequest $request, Email $email): RedirectResponse
    {
        $isSent = $this->emailService->reply(
            $email,
            $request->validated('recipient_email'),
            $request->validated('subject'),
            $request->validated('message'),
        );

        if (! $isSent) {
            return back()->withInput()->with('error', 'The reply could not be sent. Check the mail settings and try again.');
        }

        return to_route('emails.show', $email)->with('success', 'Reply sent successfully.');
    }

    public function mark_as_read(Email $email): RedirectResponse
    {
        $this->emailService->markAsRead($email);

        return back();
    }

    public function fav(Email $email): RedirectResponse
    {
        $this->emailService->toggleFavourite($email);

        return back();
    }

    public function destroy(Email $email): RedirectResponse
    {
        $this->emailService->moveToTrash($email);

        return back()->with('success', 'Message moved to trash.');
    }

    /**
     * List deleted messages, which are removed for good after a while.
     */
    public function trash(): View
    {
        return view('backend.emails.trash', [
            'emails' => $this->emailService->paginateTrash(),
            'keepDays' => Email::TRASH_DAYS,
        ]);
    }

    public function restore(Email $email): RedirectResponse
    {
        $this->emailService->restore($email);

        return back()->with('success', 'Message restored to the inbox.');
    }

    public function forceDestroy(Email $email): RedirectResponse
    {
        abort_unless($email->trashed(), 404);

        $this->emailService->deleteForGood($email);

        return back()->with('success', 'Message deleted for good.');
    }
}
