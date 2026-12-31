<?php

use App\Models\Client;
use App\Models\Setting;
use App\View\HomepageContent;
use App\View\SiteSettings;
use Illuminate\Support\Facades\Storage;

function runApprovedLogosMigration(): void
{
    (require database_path('migrations/2026_12_31_124749_show_only_approved_client_logos.php'))->up();
}

it('removes the logos that are not approved and shows the others', function (): void {
    Storage::fake('public')->put('clients/bank.webp', 'logo');
    Setting::create(['key' => SiteSettings::CLIENT_LOGOS_SETTING, 'value' => '0']);
    Client::factory()->create(['name' => 'מרכז המבקרים של בנק ישראל', 'logo' => 'storage/clients/bank.webp']);

    foreach (['קריית המוזיאונים פתח תקווה', 'גן לאומי מצדה', 'מוזיאון אסירי המחתרות בעכו', 'בית עגנון'] as $name) {
        Client::factory()->create(['name' => $name]);
    }

    runApprovedLogosMigration();
    runApprovedLogosMigration();

    expect(Client::pluck('name')->all())->toBe(['בית עגנון']);
    publicDisk()->assertMissing('clients/bank.webp');
    $this->get(route('home'))->assertSee('alt="בית עגנון"', false);
});

it('leaves the logos section off on a site without clients', function (): void {
    runApprovedLogosMigration();

    expect(SiteSettings::showsClientLogos())->toBeFalse();
});

it('switches a saved homepage to the three contact fields and keeps its texts', function (): void {
    $saved = ['hero_title' => 'כותרת שמורה', 'contact_fields' => ['company_name', 'phone', 'details']];
    $setting = Setting::create(['key' => HomepageContent::SETTING_KEY, 'value' => json_encode($saved)]);

    (require database_path('migrations/2026_12_31_124750_ask_three_fields_in_the_contact_form.php'))->up();

    expect(json_decode((string) $setting->refresh()->value, true))
        ->toBe(['hero_title' => 'כותרת שמורה', 'contact_fields' => ['phone', 'company_name']]);
});

it('adds the Yad Chaim Weizmann logo last and shows it taller than the wide logos', function (): void {
    Setting::create(['key' => SiteSettings::CLIENT_LOGOS_SETTING, 'value' => '1']);
    Client::factory()->create(['name' => 'קיסריה', 'logo' => 'storage/clients/caesarea-development.webp', 'sort_order' => 11]);
    $migration = require database_path('migrations/2026_12_31_125938_add_yad_chaim_weizmann_client.php');

    $migration->up();
    $migration->up();

    expect(Client::ordered()->pluck('name')->all())->toBe(['קיסריה', 'יד חיים ויצמן']);
    $html = $this->get(route('home'))->getContent();
    expect($html)->toMatch('/alt="יד חיים ויצמן"[^>]*is-tall/u')->not->toMatch('/alt="קיסריה"[^>]*is-tall/u');
});
