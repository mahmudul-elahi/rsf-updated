<?php

use App\Actions\Frontend\GuardPublicForm;
use App\Mail\ContactSubmissionNotification;
use App\Models\Email;
use App\Models\Setting;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Symfony\Component\Mailer\Exception\TransportException;

function sendContactForm(array $overrides = []): Testable
{
    return Livewire::test('frontend.contact-form')
        ->set([
            'full_name' => 'ישראל ישראלי',
            'company_name' => 'חברת בדיקה',
            'email' => 'visitor@example.com',
            'phone' => '050-1234567',
            'details' => 'אשמח להצעת מחיר',
            ...$overrides,
        ])
        ->call('requestPrivacyConfirmation')
        ->call('send');
}

beforeEach(function (): void {
    config(['mail.to_address' => 'team@example.com']);
});

it('emails the team straight away when the contact form is sent', function (): void {
    Mail::fake();

    sendContactForm()->assertHasNoErrors()->assertSee('הודעתך נשלחה בהצלחה!');

    Mail::assertSent(ContactSubmissionNotification::class, fn ($mail) => $mail->hasTo('team@example.com'));
});

it('keeps the message and thanks the visitor when the email cannot be sent', function (): void {
    Exceptions::fake();
    Mail::shouldReceive('to')->andThrow(new TransportException('SMTP is down'));

    sendContactForm()->assertHasNoErrors()->assertSee('הודעתך נשלחה בהצלחה!');

    expect(Email::count())->toBe(1);
    Exceptions::assertReported(TransportException::class);
});

it('pretends to accept a bot that fills in the hidden field but saves nothing and logs the drop', function (): void {
    Mail::fake();
    Log::spy();

    sendContactForm(['leave_empty' => 'https://spam.example'])->assertSee('הודעתך נשלחה בהצלחה!');

    expect(Email::count())->toBe(0);
    Mail::assertNothingSent();
    Log::shouldHaveReceived('notice')->once()->withArgs(fn (string $message, array $context): bool => $context['hidden_field_length'] === 20);
});

it('stops a visitor after too many contact messages', function (): void {
    Mail::fake();

    foreach (range(1, GuardPublicForm::MAX_SUBMISSIONS) as $attempt) {
        sendContactForm()->assertHasNoErrors();
    }

    Livewire::test('frontend.contact-form')
        ->set(['full_name' => 'ישראל', 'company_name' => 'חברה', 'email' => 'visitor@example.com', 'phone' => '050-1234567', 'details' => 'שוב'])
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors('form')
        ->assertSee('שלחתם כבר כמה פניות')
        ->assertSet('showPrivacyConfirmation', false);

    expect(Email::count())->toBe(GuardPublicForm::MAX_SUBMISSIONS);
});

it('gives the contact email from the settings for privacy requests', function (): void {
    Setting::create(['key' => 'contact_email', 'value' => 'privacy@example.com']);

    Livewire::test('frontend.contact-form')
        ->set(['full_name' => 'ישראל', 'company_name' => 'חברה', 'email' => 'visitor@example.com', 'phone' => '050-1234567', 'details' => 'שאלה'])
        ->call('requestPrivacyConfirmation')
        ->assertSee('mailto:privacy@example.com', false)
        ->assertDontSee('udi@rsf-israel.com');
});
