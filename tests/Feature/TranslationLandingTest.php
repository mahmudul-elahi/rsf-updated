<?php

use App\Mail\TranslationInquiryNotification;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;

/*
 * This project runs feature tests with the real CSRF middleware enabled.
 */
const TRANSLATE_TEST_CSRF_TOKEN = 'translate-test-token';

function validTranslatePayload(array $overrides = []): array
{
    return array_merge([
        '_token' => TRANSLATE_TEST_CSRF_TOKEN,
        'full_name' => 'ישראל ישראלי',
        'company_name' => 'חברת בדיקה',
        'email' => 'lead@example.com',
        'phone' => '050-1234567',
        'need_type' => 'אירוע / כנס',
        'message' => 'כנס של 300 משתתפים בעברית, אנגלית וצרפתית',
    ], $overrides);
}

function postTranslate(array $payload)
{
    return test()
        ->withSession(['_token' => TRANSLATE_TEST_CSRF_TOKEN])
        ->post(route('translate.store'), $payload);
}

it('renders the translation landing page', function () {
    $this->get(route('translate.index'))
        ->assertOk()
        ->assertSee('תרגום סימולטני בזמן אמת')
        ->assertSee('שליחת בקשה')
        ->assertSee(route('translate.store'), escape: false);
});

it('renders configured social links in the footer', function () {
    View::share('settings', [
        'facebook_url' => 'https://facebook.com/rsfisrael',
        'instagram_url' => 'https://instagram.com/rsfisrael',
        'linkedin_url' => 'https://linkedin.com/company/rsfisrael',
        'twitter_url' => 'https://x.com/rsfisrael',
    ]);

    $this->get(route('translate.index'))
        ->assertOk()
        ->assertSee('foot-social')
        ->assertSee('https://facebook.com/rsfisrael', escape: false)
        ->assertSee('https://instagram.com/rsfisrael', escape: false)
        ->assertSee('https://linkedin.com/company/rsfisrael', escape: false)
        ->assertSee('https://x.com/rsfisrael', escape: false);
});

it('omits the social links block when no urls are configured', function () {
    View::share('settings', []);

    $this->get(route('translate.index'))
        ->assertOk()
        ->assertDontSee('foot-social');
});

it('stores a submission, composes the details and queues the notification', function () {
    Mail::fake();

    postTranslate(validTranslatePayload())
        ->assertRedirect(route('translate.index'))
        ->assertSessionHas('success');

    $email = Email::sole();

    expect($email->full_name)->toBe('ישראל ישראלי')
        ->and($email->company_name)->toBe('חברת בדיקה')
        ->and($email->email)->toBe('lead@example.com')
        ->and($email->details)->toContain('מקור הפנייה: דף תרגום סימולטני')
        ->and($email->details)->toContain('סוג הצורך: אירוע / כנס')
        ->and($email->details)->toContain('פרטים נוספים: כנס של 300 משתתפים');

    Mail::assertQueued(TranslationInquiryNotification::class);
});

it('validates required fields', function () {
    postTranslate(['_token' => TRANSLATE_TEST_CSRF_TOKEN])
        ->assertSessionHasErrors([
            'full_name',
            'email',
            'phone',
            'need_type',
        ]);

    expect(Email::count())->toBe(0);
});

it('rejects a need type outside the allowed list', function () {
    postTranslate(validTranslatePayload([
        'need_type' => 'משהו אחר לגמרי',
    ]))->assertSessionHasErrors('need_type');

    expect(Email::count())->toBe(0);
});
