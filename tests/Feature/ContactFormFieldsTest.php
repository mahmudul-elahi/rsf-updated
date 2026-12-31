<?php

use App\Mail\ContactSubmissionNotification;
use App\Models\Email;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function (): void {
    Mail::fake();
});

function showContactFields(array $fields): void
{
    Setting::create(['key' => HomepageContent::SETTING_KEY, 'value' => json_encode(['contact_fields' => $fields])]);
}

it('leaves out the company name when it is switched off', function (): void {
    showContactFields(['phone', 'email', 'details']);

    Livewire::test('frontend.contact-form')
        ->assertDontSee('wire:model="company_name"', false)
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'email', 'phone', 'details'])
        ->assertHasNoErrors('company_name');
});

it('asks only for the name, phone and site name by default', function (): void {
    Livewire::test('frontend.contact-form')
        ->assertSeeInOrder(['שם מלא', 'טלפון', 'שם האתר'])
        ->assertDontSee('wire:model="email"', false)
        ->assertDontSee('wire:model="details"', false)
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'phone', 'company_name'])
        ->assertHasNoErrors(['email', 'details']);
});

it('saves a message without an email address and emails the team the phone number to call', function (): void {
    config(['mail.to_address' => 'team@example.com']);

    Livewire::test('frontend.contact-form')
        ->set(['full_name' => 'ישראל', 'phone' => '050-1234567', 'company_name' => 'מוזיאון העיר'])
        ->call('requestPrivacyConfirmation')
        ->assertHasNoErrors()
        ->call('send')
        ->assertSee('הודעתך נשלחה בהצלחה!');

    expect(Email::sole())->email->toBeNull()->phone->toBe('050-1234567')->company_name->toBe('מוזיאון העיר');
    Mail::assertSent(ContactSubmissionNotification::class, function (ContactSubmissionNotification $mail): bool {
        $mail->assertSeeInHtml('מוזיאון העיר')->assertSeeInHtml('please call');

        return $mail->hasTo('team@example.com') && $mail->envelope()->replyTo === [];
    });
});

it('hides switched off fields and accepts the form without them', function (): void {
    showContactFields(['phone', 'email']);

    Livewire::test('frontend.contact-form')
        ->assertSee('wire:model="phone"', false)
        ->assertDontSee('wire:model="company_name"', false)
        ->assertDontSee('wire:model="details"', false)
        ->set(['full_name' => 'ישראל', 'email' => 'visitor@example.com', 'phone' => '050-0000000'])
        ->call('requestPrivacyConfirmation')
        ->assertHasNoErrors()
        ->call('send');

    expect(Email::sole())->company_name->toBeNull()->details->toBe('')->phone->toBe('050-0000000');
});

it('accepts only a name and an email when the other fields are off', function (): void {
    showContactFields(['email']);

    Livewire::test('frontend.contact-form')
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'email'])
        ->set(['full_name' => 'ישראל', 'email' => 'visitor@example.com'])
        ->call('requestPrivacyConfirmation')
        ->assertHasNoErrors()
        ->call('send');

    expect(Email::count())->toBe(1);
});

it('does not send before the privacy terms are confirmed', function (): void {
    Livewire::test('frontend.contact-form')->call('send')->assertForbidden();

    expect(Email::count())->toBe(0);
});

it('refuses a message that is too long', function (int $length, bool $isAccepted): void {
    showContactFields(['phone', 'company_name', 'email', 'details']);

    $form = Livewire::test('frontend.contact-form')
        ->set(['full_name' => 'ישראל', 'company_name' => 'חברה', 'email' => 'visitor@example.com', 'phone' => '050-0000000', 'details' => str_repeat('א', $length)])
        ->call('requestPrivacyConfirmation');

    $isAccepted ? $form->assertHasNoErrors() : $form->assertHasErrors(['details' => 'max']);
})->with([
    'at the limit' => [5000, true],
    'over the limit' => [5001, false],
]);
