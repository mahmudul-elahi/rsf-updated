<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileEmailRequest;
use App\Http\Requests\UpdateProfilePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use App\Services\Auth\PasswordService;
use App\Services\Backend\ProfileService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService,
        private readonly PasswordService $passwordService,
    ) {}

    public function edit(#[CurrentUser] User $user): View
    {
        return view('backend.profile.edit', [
            'user' => $user,
            'passkeys' => $this->profileService->passkeys($user),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $this->profileService->updateInfo($user, $request->validated('name'), $request->validated('avatar'));

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updateEmail(UpdateProfileEmailRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $this->profileService->updateEmail($user, $request->validated('email'));

        return back()->with('success', 'Admin email updated successfully.');
    }

    public function updatePassword(UpdateProfilePasswordRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $this->passwordService->update($user, $request->validated('password'));

        return back()->with('success', 'Admin password updated successfully.');
    }
}
