<?php

namespace App\Actions\Backend;

use Spatie\LaravelPasskeys\Actions\FindPasskeyToAuthenticateAction;
use Spatie\LaravelPasskeys\Models\Passkey;
use Throwable;

/**
 * Treats a malformed sign-in answer as "no passkey found" instead of a server error.
 */
class FindPasskeyToAuthenticate extends FindPasskeyToAuthenticateAction
{
    public function execute(string $publicKeyCredentialJson, string $passkeyOptionsJson): ?Passkey
    {
        try {
            return parent::execute($publicKeyCredentialJson, $passkeyOptionsJson);
        } catch (Throwable) {
            return null;
        }
    }
}
