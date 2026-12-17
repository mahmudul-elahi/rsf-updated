<?php

use App\Models\Page;
use App\Models\Setting;
use App\View\ContactLinkifier;

test('phone numbers show the plus before 972 and link to a call', function (string $phone, string $href, string $label) {
    expect(ContactLinkifier::phoneHref($phone))->toBe($href)
        ->and(ContactLinkifier::displayPhone($phone))->toBe($label);
})->with([
    'local' => ['054-4697447', 'tel:0544697447', '054-4697447'],
    'international' => ['+972-54-4697447', 'tel:+972544697447', '+972-54-4697447'],
    'plus typed at the end' => ['972-54-4697447+', 'tel:+972544697447', '+972-54-4697447'],
]);

test('contact details in page content become left-to-right links', function () {
    $page = Page::factory()->create([
        'content' => '<p>טלפון: +972-54-4697447, דוא"ל: info@example.com</p>',
    ]);

    $this->get(route('pages.show_detail', $page))
        ->assertOk()
        ->assertSee('<a href="tel:+972544697447" dir="ltr" class="contact-link">+972-54-4697447</a>', escape: false)
        ->assertSee('<a href="mailto:info@example.com" dir="ltr" class="contact-link">info@example.com</a>', escape: false);
});

test('existing links, attributes, and unrelated numbers are left alone', function (string $html) {
    expect(ContactLinkifier::linkify($html))->toBe($html);
})->with([
    'existing email link' => '<a href="mailto:info@example.com"><strong>info@example.com</strong></a>',
    'image attribute' => '<img src="/storage/0544697447.jpg" alt="info@example.com">',
    'long number' => '<p>מספר 12054469744799</p>',
    'year range' => '<p>2008-2026</p>',
]);

test('the WhatsApp button appears only when a number is set', function () {
    $this->get(route('contact.index'))->assertOk()->assertDontSee('whatsapp-float')->assertDontSee('whatsapp-prompt');

    Setting::create(['key' => 'whatsapp_number', 'value' => '+972-54-4697447']);

    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('class="whatsapp-float"', escape: false)
        ->assertSee('https://wa.me/972544697447', escape: false)
        ->assertSee('איך נוכל לעזור לך?')
        ->assertSee('class="whatsapp-prompt" role="status" data-delay="120" hidden', escape: false);
});

test('the WhatsApp prompt shows the chosen photo next to the message', function () {
    Setting::create(['key' => 'whatsapp_number', 'value' => '+972-54-4697447']);
    Setting::create(['key' => 'whatsapp_avatar', 'value' => 'storage/settings/agent.webp']);

    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSee('<img src="'.asset('storage/settings/agent.webp').'"', escape: false);
});
