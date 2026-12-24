<?php

use App\Models\Setting;
use App\View\SiteSettings;
use Illuminate\Support\Facades\DB;

test('saving settings stores the address and confirms it in a toast', function (): void {
    $admin = admin();

    $response = $this->actingAs($admin)
        ->followingRedirects()
        ->from(route('settings.index'))
        ->put(route('settings.update'), ['contact_address' => 'רחוב הרצל 1, תל אביב']);

    $response->assertOk()->assertSee('Settings updated successfully.');
    expect(Setting::where('key', 'contact_address')->value('value'))->toBe('רחוב הרצל 1, תל אביב');
});

test('a rejected settings form shows the validation error in a toast', function (): void {
    $response = $this->actingAs(admin())
        ->followingRedirects()
        ->from(route('settings.index'))
        ->put(route('settings.update'), ['contact_email' => 'not-an-email']);

    $response->assertOk()->assertSee('The contact email field must be a valid email address.');
    expect(Setting::where('key', 'contact_email')->exists())->toBeFalse();
});

it('reads the saved settings only once while building a page', function (): void {
    config(['cache.default' => 'database']);
    $this->get(route('contact.index'))->assertOk();
    app()->forgetScopedInstances();

    DB::enableQueryLog();
    $this->get(route('contact.index'))->assertOk();

    $settingsReads = collect(DB::getQueryLog())->filter(fn (array $query): bool => str_contains((string) json_encode($query['bindings']), SiteSettings::CACHE_KEY));
    expect($settingsReads)->toHaveCount(1);
});
