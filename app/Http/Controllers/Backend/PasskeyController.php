<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePasskeyRequest;
use App\Models\User;
use App\Services\Backend\PasskeyService;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PasskeyController extends Controller
{
    private const string OPTIONS_SESSION_KEY = 'passkey-registration-options';

    public function __construct(private readonly PasskeyService $passkeyService) {}

    /**
     * The challenge the browser signs to create a new passkey for the signed-in admin.
     */
    public function options(Request $request, #[CurrentUser] User $user): Response
    {
        $options = $this->passkeyService->registrationOptions($user);

        $request->session()->put(self::OPTIONS_SESSION_KEY, $options);

        return response($options)->header('Content-Type', 'application/json');
    }

    public function store(StorePasskeyRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $options = $request->session()->pull(self::OPTIONS_SESSION_KEY);

        if (blank($options)) {
            return back()->withErrors(['passkey' => 'The passkey request expired. Try again.'], 'passkeys');
        }

        $isAdded = $this->passkeyService->register(
            $user,
            $request->validated('name'),
            $request->validated('passkey'),
            $options,
            $request->getHost(),
        );

        if (! $isAdded) {
            return back()->withErrors(['passkey' => 'The passkey could not be added. Try again.'], 'passkeys');
        }

        return back()->with('success', 'Passkey added. You can now sign in with it.');
    }

    public function destroy(int $passkey, #[CurrentUser] User $user): RedirectResponse
    {
        $this->passkeyService->delete($user, $passkey);

        return back()->with('success', 'Passkey removed.');
    }
}
