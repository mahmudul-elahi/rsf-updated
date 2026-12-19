<?php

use App\Actions\Frontend\GuardPublicForm;
use App\Mail\HeadsetInquiryNotification;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

function validHeadsetPayload(array $overrides = []): array
{
    return array_merge([
        'organization_type' => 'בית ספר / חינוך',
        'use_case' => 'מחשבים ועמדות שמע',
        'quantity' => 250,
        'priority' => 'פתרון חסכוני',
        'full_name' => 'ישראל ישראלי',
        'company_name' => 'מכללת נס',
        'email' => 'lead@example.com',
        'phone' => '050-1234567',
        'privacy' => true,
    ], $overrides);
}

function submitHeadsetForm(array $answers): Testable
{
    return Livewire::test('frontend.headset-inquiry-form')->set($answers)->call('submit');
}

it('renders the landing page', function (): void {
    $this->get(route('headsets.index'))
        ->assertOk()
        ->assertSee('אוזניות אישיות')
        ->assertSee('טופס התאמת פתרון')
        ->assertSee(route('pages.show_detail', 'פרטיות'));
});

it('stores a submission, composes the answers and emails the team', function (): void {
    Mail::fake();

    submitHeadsetForm(validHeadsetPayload())
        ->assertHasNoErrors()
        ->assertSee('הבקשה נשלחה בהצלחה!');

    $email = Email::sole();

    expect($email->full_name)->toBe('ישראל ישראלי')
        ->and($email->company_name)->toBe('מכללת נס')
        ->and($email->email)->toBe('lead@example.com')
        ->and($email->details)->toContain('סוג ארגון: בית ספר / חינוך')
        ->and($email->details)->toContain('כמות אוזניות: 250')
        ->and($email->details)->toContain('מה חשוב לכם: פתרון חסכוני');

    Mail::assertSent(HeadsetInquiryNotification::class);
});

it('caps the quantity label at 5000+', function (): void {
    Mail::fake();

    submitHeadsetForm(validHeadsetPayload(['quantity' => 6000]));

    expect(Email::sole()->details)->toContain('כמות אוזניות: 5000+');
});

it('uses the free-text value when "other" is selected', function (): void {
    Mail::fake();

    submitHeadsetForm(validHeadsetPayload([
        'organization_type' => 'אחר',
        'organization_type_other' => 'עמותה',
    ]));

    expect(Email::sole()->details)->toContain('סוג ארגון: עמותה');
});

it('requires the free-text value when "other" is selected', function (): void {
    submitHeadsetForm(validHeadsetPayload([
        'organization_type' => 'אחר',
        'organization_type_other' => '',
    ]))->assertHasErrors('organization_type_other');

    expect(Email::count())->toBe(0);
});

it('validates required fields and privacy consent', function (): void {
    submitHeadsetForm(['quantity' => 0])
        ->assertHasErrors([
            'organization_type',
            'use_case',
            'quantity',
            'priority',
            'full_name',
            'company_name',
            'email',
            'phone',
            'privacy',
        ]);

    expect(Email::count())->toBe(0);
});

it('rejects options outside the allowed list', function (): void {
    submitHeadsetForm(validHeadsetPayload([
        'priority' => 'משהו אחר לגמרי',
    ]))->assertHasErrors('priority');

    expect(Email::count())->toBe(0);
});

it('stops a visitor after too many headset requests', function (): void {
    Mail::fake();
    $answers = validHeadsetPayload();

    foreach (range(1, GuardPublicForm::MAX_SUBMISSIONS) as $attempt) {
        submitHeadsetForm($answers)->assertHasNoErrors();
    }

    submitHeadsetForm($answers)->assertHasErrors('form');

    expect(Email::count())->toBe(GuardPublicForm::MAX_SUBMISSIONS);
});
