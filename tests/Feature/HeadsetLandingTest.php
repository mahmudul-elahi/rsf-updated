<?php

use App\Mail\HeadsetInquiryNotification;
use App\Models\Email;
use Illuminate\Support\Facades\Mail;

/*
 * Note: this project's `php artisan test` runs with APP_ENV=local (not "testing"),
 * so the CSRF middleware is not auto-skipped. We therefore seed a matching session
 * token and submit it with each POST so the real middleware stack is exercised.
 */
const TEST_CSRF_TOKEN = 'headset-test-token';

function validHeadsetPayload(array $overrides = []): array
{
    return array_merge([
        '_token' => TEST_CSRF_TOKEN,
        'organization_type' => 'בית ספר / חינוך',
        'use_case' => 'מחשבים ועמדות שמע',
        'quantity' => 250,
        'priority' => 'פתרון חסכוני',
        'full_name' => 'ישראל ישראלי',
        'company_name' => 'מכללת נס',
        'email' => 'lead@example.com',
        'phone' => '050-1234567',
        'privacy' => '1',
    ], $overrides);
}

function postHeadset(array $payload)
{
    return test()
        ->withSession(['_token' => TEST_CSRF_TOKEN])
        ->post(route('headsets.store'), $payload);
}

it('renders the landing page', function () {
    $this->get(route('headsets.index'))
        ->assertOk()
        ->assertSee('אוזניות אישיות')
        ->assertSee('טופס התאמת פתרון');
});

it('stores a submission, composes the answers and queues the notification', function () {
    Mail::fake();

    postHeadset(validHeadsetPayload())
        ->assertRedirect(route('headsets.index'))
        ->assertSessionHas('success');

    $email = Email::sole();

    expect($email->full_name)->toBe('ישראל ישראלי')
        ->and($email->company_name)->toBe('מכללת נס')
        ->and($email->email)->toBe('lead@example.com')
        ->and($email->details)->toContain('סוג ארגון: בית ספר / חינוך')
        ->and($email->details)->toContain('כמות אוזניות: 250')
        ->and($email->details)->toContain('מה חשוב לכם: פתרון חסכוני');

    Mail::assertQueued(HeadsetInquiryNotification::class);
});

it('caps the quantity label at 5000+', function () {
    Mail::fake();

    postHeadset(validHeadsetPayload(['quantity' => 6000]));

    expect(Email::sole()->details)->toContain('כמות אוזניות: 5000+');
});

it('uses the free-text value when "other" is selected', function () {
    Mail::fake();

    postHeadset(validHeadsetPayload([
        'organization_type' => 'אחר',
        'organization_type_other' => 'עמותה',
    ]));

    expect(Email::sole()->details)->toContain('סוג ארגון: עמותה');
});

it('requires the free-text value when "other" is selected', function () {
    postHeadset(validHeadsetPayload([
        'organization_type' => 'אחר',
        'organization_type_other' => '',
    ]))->assertSessionHasErrors('organization_type_other');

    expect(Email::count())->toBe(0);
});

it('validates required fields and privacy consent', function () {
    postHeadset(['_token' => TEST_CSRF_TOKEN])
        ->assertSessionHasErrors([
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

it('rejects options outside the allowed list', function () {
    postHeadset(validHeadsetPayload([
        'priority' => 'משהו אחר לגמרי',
    ]))->assertSessionHasErrors('priority');

    expect(Email::count())->toBe(0);
});
