<?php

it('asks before analytics cookies are used and loads analytics only after consent', function (string $route): void {
    config(['services.google_analytics_id' => 'G-TEST123']);

    $this->get(route($route))
        ->assertOk()
        ->assertSee('id="cookieConsent"', false)
        ->assertSee('Google Analytics')
        ->assertSee('אישור כל העוגיות')
        ->assertSee('רק הכרחיות')
        ->assertSee('window.rsfLoadAnalytics = function', false)
        ->assertDontSee('<script async src="https://www.googletagmanager.com', false);
})->with(['home', 'translate.index']);

it('lets visitors reopen the cookie settings from the footer', function (): void {
    $this->get(route('home'))->assertSee("\$dispatch('open-cookie-settings')", false)->assertSee('הגדרות עוגיות');
});

it('leaves analytics out entirely when no measurement id is set', function (): void {
    config(['services.google_analytics_id' => null]);

    $this->get(route('home'))->assertDontSee('window.rsfLoadAnalytics = function', false)->assertSee('id="cookieConsent"', false);
});
