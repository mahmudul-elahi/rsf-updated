<?php

use App\Models\Setting;

function runEnglishSearchTermsMigration(): void
{
    (require glob(database_path('migrations/*_add_english_search_terms_to_settings.php'))[0])->up();
}

it('shows an English page that names the company and can be indexed', function (): void {
    Setting::create(['key' => 'contact_email', 'value' => 'info@example.com']);

    $this->get(route('english.index'))
        ->assertOk()
        ->assertSee('<html lang="en" dir="ltr">', escape: false)
        ->assertSee('<title>RSF Israel AV | Museum Audio Guides &amp; Multimedia in Israel</title>', escape: false)
        ->assertSee('name="robots" content="index, follow"', escape: false)
        ->assertSee('property="og:locale" content="en_US"', escape: false)
        ->assertSee('mailto:info@example.com', escape: false);
});

it('points the Hebrew homepage and the English page at each other', function (string $route): void {
    $this->get(route($route))
        ->assertSee('hreflang="he" href="'.route('home').'"', escape: false)
        ->assertSee('hreflang="en" href="'.route('english.index').'"', escape: false);
})->with(['home', 'english.index']);

it('gives other pages no language alternatives', function (): void {
    $this->get(route('translate.index'))
        ->assertSee('<html lang="he" dir="rtl">', escape: false)
        ->assertDontSee('rel="alternate"', escape: false);
});

it('leads search engines and AI assistants to the English page', function (): void {
    $this->get(route('home'))->assertSee('href="'.route('english.index').'" lang="en"', escape: false);
    $this->get(route('sitemap'))->assertSee('<loc>'.route('english.index').'</loc>', escape: false);
    $this->get(route('llms'))->assertSee('- English page: '.route('english.index'), escape: false);
});

it('adds the company name and English terms to the search settings but keeps texts changed in the admin', function (): void {
    $title = Setting::create(['key' => 'seo_title', 'value' => 'מדריך קולי ומולטימדיה למוזיאונים, אתרי תיירות ומרכזי מבקרים']);
    $keywords = Setting::create(['key' => 'seo_keywords', 'value' => 'מילים מהניהול']);

    runEnglishSearchTermsMigration();

    expect($title->refresh()->value)->toBe('RSF Israel AV | מדריך קולי למוזיאונים ולמרכזי מבקרים')
        ->and($keywords->refresh()->value)->toBe('מילים מהניהול');
});
