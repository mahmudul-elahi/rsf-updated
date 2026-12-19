<?php

use App\Actions\Frontend\GuardPublicForm;
use App\Mail\TranslationInquiryNotification;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

function validTranslatePayload(array $overrides = []): array
{
    return array_merge([
        'full_name' => 'ישראל ישראלי',
        'company_name' => 'חברת בדיקה',
        'email' => 'lead@example.com',
        'phone' => '050-1234567',
        'need_type' => 'אירוע / כנס',
        'message' => 'כנס של 300 משתתפים בעברית, אנגלית וצרפתית',
    ], $overrides);
}

function submitTranslationForm(array $answers): Testable
{
    return Livewire::test('frontend.translation-inquiry-form')->set($answers)->call('submit');
}

it('renders the translation landing page', function (): void {
    $this->get(route('translate.index'))
        ->assertOk()
        ->assertSee('תרגום סימולטני בזמן אמת')
        ->assertSee('שליחת בקשה')
        ->assertSeeLivewire('frontend.translation-inquiry-form');
});

it('renders configured social links in the footer', function (): void {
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

it('omits the social links block when no urls are configured', function (): void {
    View::share('settings', []);

    $this->get(route('translate.index'))
        ->assertOk()
        ->assertDontSee('foot-social');
});

it('stores a submission, composes the details and emails the team', function (): void {
    Mail::fake();

    submitTranslationForm(validTranslatePayload())
        ->assertHasNoErrors()
        ->assertSee('הבקשה נשלחה!');

    $email = Email::sole();

    expect($email->full_name)->toBe('ישראל ישראלי')
        ->and($email->company_name)->toBe('חברת בדיקה')
        ->and($email->email)->toBe('lead@example.com')
        ->and($email->details)->toContain('מקור הפנייה: דף תרגום סימולטני')
        ->and($email->details)->toContain('סוג הצורך: אירוע / כנס')
        ->and($email->details)->toContain('פרטים נוספים: כנס של 300 משתתפים');

    Mail::assertSent(TranslationInquiryNotification::class);
});

it('validates required fields', function (): void {
    submitTranslationForm(['need_type' => ''])
        ->assertHasErrors([
            'full_name',
            'email',
            'phone',
            'need_type',
        ]);

    expect(Email::count())->toBe(0);
});

it('rejects a need type outside the allowed list', function (): void {
    submitTranslationForm(validTranslatePayload([
        'need_type' => 'משהו אחר לגמרי',
    ]))->assertHasErrors('need_type');

    expect(Email::count())->toBe(0);
});

it('stops a visitor after too many translation requests', function (): void {
    Mail::fake();
    $answers = validTranslatePayload();

    foreach (range(1, GuardPublicForm::MAX_SUBMISSIONS) as $attempt) {
        submitTranslationForm($answers)->assertHasNoErrors();
    }

    submitTranslationForm($answers)->assertHasErrors('form');

    expect(Email::count())->toBe(GuardPublicForm::MAX_SUBMISSIONS);
});
