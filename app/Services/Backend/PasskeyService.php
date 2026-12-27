<?php

namespace App\Services\Backend;

use App\Models\User;
use Spatie\LaravelPasskeys\Actions\GeneratePasskeyRegisterOptionsAction;
use Spatie\LaravelPasskeys\Actions\StorePasskeyAction;
use Spatie\LaravelPasskeys\Support\Config;
use Throwable;

class PasskeyService
{
    /**
     * The challenge the browser signs to create a new passkey, as JSON.
     */
    public function registrationOptions(User $user): string
    {
        /** @var string $options JSON, as the action returns by default */
        $options = Config::getAction('generate_passkey_register_options', GeneratePasskeyRegisterOptionsAction::class)
            ->execute($user);

        return $options;
    }

    /**
     * @param  string  $passkey  The browser's answer to the challenge, as JSON
     * @param  string  $options  The challenge it was given, as JSON
     * @return bool Whether the passkey was added
     */
    public function register(User $user, string $name, string $passkey, string $options, string $host): bool
    {
        try {
            Config::getAction('store_passkey', StorePasskeyAction::class)
                ->execute($user, $passkey, $options, $host, ['name' => $name]);
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }

        return true;
    }

    public function delete(User $user, int $passkeyId): void
    {
        $user->passkeys()->findOrFail($passkeyId)->delete();
    }
}
