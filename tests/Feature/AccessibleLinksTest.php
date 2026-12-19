<?php

use App\Models\Setting;

it('gives every icon link on the contact page a Hebrew name', function (): void {
    foreach (['whatsapp_number' => '+972501234567', 'instagram_url' => 'https://instagram.com/a', 'facebook_url' => 'https://facebook.com/a', 'twitter_url' => 'https://x.com/a', 'linkedin_url' => 'https://linkedin.com/in/a'] as $key => $value) {
        Setting::create(['key' => $key, 'value' => $value]);
    }

    $document = new DOMDocument;
    @$document->loadHTML('<?xml encoding="UTF-8">'.$this->get(route('contact.index'))->assertOk()->getContent());
    $unnamed = (new DOMXPath($document))->query('//a[@href][not(@aria-label)][not(normalize-space())][not(.//img[@alt!=""])]');

    expect($unnamed->length)->toBe(0);
});
