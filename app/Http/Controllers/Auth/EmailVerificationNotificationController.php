<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;

class EmailVerificationNotificationController extends Controller
{
    public function __construct(private readonly EmailVerificationService $emailVerificationService) {}

    /**
     * Send a new email verification notification.
     */
    public function store(#[CurrentUser] User $user): RedirectResponse
    {
        if (! $this->emailVerificationService->sendNotification($user)) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return back()->with('status', 'verification-link-sent');
    }
}
