<?php

namespace App\Actions\Frontend;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * Keeps bots and floods out of the public forms: a hidden field that only bots fill in, and a limit per visitor.
 */
class GuardPublicForm
{
    public const MAX_SUBMISSIONS = 5;

    public const DECAY_SECONDS = 3600;

    /**
     * The forms' hidden "leave_empty" field is invisible to people, so only a bot fills it in.
     * A dropped submission is logged, so one lost to a browser or password manager filling the field can be traced.
     */
    public function isBot(string $honeypotValue): bool
    {
        if ($honeypotValue === '') {
            return false;
        }

        Log::notice('A public form submission was dropped because its hidden field was filled in.', [
            'page' => request()->header('Referer'),
            'user_agent' => request()->userAgent(),
            'hidden_field_length' => mb_strlen($honeypotValue),
        ]);

        return true;
    }

    /**
     * Stop a visitor who has already sent the most submissions allowed for this form.
     *
     * @throws ValidationException
     */
    public function ensureNotTooMany(string $form): void
    {
        $key = $this->key($form);

        if (RateLimiter::tooManyAttempts($key, self::MAX_SUBMISSIONS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            throw ValidationException::withMessages([
                'form' => "שלחתם כבר כמה פניות. אפשר לשלוח שוב בעוד {$minutes} דקות, או להתקשר אלינו.",
            ]);
        }
    }

    /**
     * Check the limit and count this submission.
     *
     * @throws ValidationException
     */
    public function attempt(string $form): void
    {
        $this->ensureNotTooMany($form);

        RateLimiter::hit($this->key($form), self::DECAY_SECONDS);
    }

    private function key(string $form): string
    {
        return 'public-form:'.$form.':'.request()->ip();
    }
}
