<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePasskeyRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\LaravelPasskeys\Actions\GeneratePasskeyRegisterOptionsAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;
use Spatie\LaravelPasskeys\Support\Config;
use Throwable;

class PasskeyController extends Controller
{
    private const OPTIONS_SESSION_KEY = 'passkey-registration-options';

    /**
     * The challenge the browser signs to create a new passkey for the signed-in admin.
     */
    public function options(Request $request): Response
    {
        $options = Config::getAction('generate_passkey_register_options', GeneratePasskeyRegisterOptionsAction::class)
            ->execute($request->user());

        $request->session()->put(self::OPTIONS_SESSION_KEY, $options);

        return response($options)->header('Content-Type', 'application/json');
    }

    public function store(StorePasskeyRequest $request): RedirectResponse
    {
        $options = $request->session()->pull(self::OPTIONS_SESSION_KEY);

        if (blank($options)) {
            return back()->withErrors(['passkey' => 'The passkey request expired. Try again.'], 'passkeys');
        }

        try {
            Config::getAction('store_passkey', StorePasskeyAction::class)->execute(
                $request->user(),
                $request->validated('passkey'),
                $options,
                $request->getHost(),
                ['name' => $request->validated('name')],
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors(['passkey' => 'The passkey could not be added. Try again.'], 'passkeys');
        }

        return back()->with('success', 'Passkey added. You can now sign in with it.');
    }

    public function destroy(Request $request, int $passkey): RedirectResponse
    {
        $request->user()->passkeys()->findOrFail($passkey)->delete();

        return back()->with('success', 'Passkey removed.');
    }
}
