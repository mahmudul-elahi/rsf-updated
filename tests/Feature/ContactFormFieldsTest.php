<?php

use App\Models\Email;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function () {
    Mail::fake();
});

function showContactFields(array $fields): void
{
    Setting::create(['key' => HomepageContent::SETTING_KEY, 'value' => json_encode(['contact_fields' => $fields])]);
}

it('leaves out the company name until it is switched on', function () {
    Livewire::test('frontend.contact-form')
        ->assertDontSee('wire:model="company_name"', false)
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'email', 'phone', 'details'])
        ->assertHasNoErrors('company_name');
});

it('asks for all five fields when all are switched on', function () {
    showContactFields(HomepageContent::OPTIONAL_CONTACT_FIELDS);

    Livewire::test('frontend.contact-form')
        ->call('requestPrivacyConfirmation')
        ->assertHasErrors(['full_name', 'company_name', 'email', 'phone', 'details']);
});

it('hides switched off fields and accepts the form without them', function () {
    showContactFields(['phone']);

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

it('uses the same fields when the form is sent without JavaScript', function () {
    showContactFields([]);

    $this->post(route('contact.store'), ['full_name' => 'ישראל', 'email' => 'visitor@example.com'])->assertSessionHasNoErrors();

    expect(Email::count())->toBe(1);
});

it('still requires a name and an email', function () {
    showContactFields([]);

    $this->post(route('contact.store'), [])->assertSessionHasErrors(['full_name', 'email']);
});
