<?php

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Models\Client;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\View\SiteSettings;
use Database\Seeders\ClientSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
    Setting::create(['key' => SiteSettings::CLIENT_LOGOS_SETTING, 'value' => '1']);
});

it('keeps the logos hidden until they are turned on', function (): void {
    Setting::where('key', SiteSettings::CLIENT_LOGOS_SETTING)->sole()->delete();
    Client::factory()->create(['name' => 'מוזיאון בדיקה']);

    $this->get(route('home'))->assertOk()->assertDontSee('client-logos', false)->assertDontSee('מוזיאון בדיקה');
    $this->actingAs(admin())->get(route('clients.index'))->assertOk()->assertSee('Off: the logos are hidden');
});

it('hides and shows the logos on the homepage and the About page from the admin', function (): void {
    Client::factory()->create(['name' => 'מוזיאון בדיקה']);
    Client::factory()->create(['name' => 'שותף בדיקה', 'type' => ClientType::PARTNER]);
    Page::factory()->create(['schema_type' => PageSchemaType::ABOUT]);
    $this->actingAs(admin());

    $this->put(route('clients.visibility'), ['is_visible' => '0'])->assertSessionHasNoErrors()->assertSessionHas('success');
    $this->get(route('home'))->assertOk()->assertDontSee('מוזיאון בדיקה');
    $this->get(route('about'))->assertOk()->assertDontSee('מוזיאון בדיקה')->assertDontSee('שותף בדיקה');

    $this->put(route('clients.visibility'), ['is_visible' => '1'])->assertSessionHasNoErrors();
    $this->get(route('home'))->assertSee('alt="מוזיאון בדיקה"', false);
    $this->get(route('about'))->assertSee('alt="מוזיאון בדיקה"', false)->assertSee('alt="שותף בדיקה"', false);
    expect(Client::count())->toBe(2);
});

it('lets only admins turn the logos on or off', function (): void {
    $this->put(route('clients.visibility'), ['is_visible' => '0']);
    $this->actingAs(User::factory()->create())->put(route('clients.visibility'), ['is_visible' => '0'])->assertForbidden();

    expect(SiteSettings::showsClientLogos())->toBeTrue();
});

it('hides the logo strip until a client is added', function (): void {
    $this->get(route('home'))->assertOk()->assertDontSee('client-logos', false);
});

it('adds a client and shows the logo on the homepage in order', function (): void {
    Client::factory()->create(['name' => 'מוזיאון שני', 'sort_order' => 5]);

    $this->actingAs(admin())->post(route('clients.store'), [
        'name' => 'מוזיאון ראשון',
        'logo' => UploadedFile::fake()->image('logo.png'),
        'sort_order' => 1,
    ])->assertSessionHasNoErrors();

    $client = Client::where('name', 'מוזיאון ראשון')->sole();
    publicDisk()->assertExists(str_replace('storage/', '', $client->logo));

    $this->get(route('home'))->assertSeeInOrder(['client-logos', 'alt="מוזיאון ראשון"', 'alt="מוזיאון שני"', 'home-overview'], false);
});

it('keeps the logo when only the name changes and removes the old file when it is replaced', function (): void {
    Storage::disk('public')->put('clients/old.png', 'old');
    $client = Client::factory()->create(['logo' => 'storage/clients/old.png']);
    $this->actingAs(admin());

    $this->put(route('clients.update', $client), ['name' => 'שם חדש']);
    expect($client->fresh())->name->toBe('שם חדש')->logo->toBe('storage/clients/old.png');

    $this->put(route('clients.update', $client), ['name' => 'שם חדש', 'logo' => UploadedFile::fake()->image('new.png')]);
    publicDisk()->assertMissing('clients/old.png')->assertExists(str_replace('storage/', '', $client->fresh()->logo));
});

it('deletes the logo file with the client', function (): void {
    Storage::disk('public')->put('clients/logo.png', 'logo');
    $client = Client::factory()->create(['logo' => 'storage/clients/logo.png']);

    $this->actingAs(admin())->delete(route('clients.destroy', $client));

    expect(Client::count())->toBe(0);
    publicDisk()->assertMissing('clients/logo.png');
});

it('rejects an invalid logo and website', function (): void {
    $this->actingAs(admin())->post(route('clients.store'), [
        'name' => 'מוזיאון',
        'logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf'),
        'website' => 'javascript:alert(1)',
    ])->assertSessionHasErrors(['logo', 'website']);
});

it('lists the clients in the admin', function (): void {
    Client::factory()->create(['name' => 'מוזיאון בדיקה']);

    $this->actingAs(admin())->get(route('clients.index'))->assertOk()->assertSee('מוזיאון בדיקה');
});

it('shows a client without a logo by name until a logo is uploaded', function (): void {
    $this->actingAs(admin())->post(route('clients.store'), ['name' => 'בית בדיקה'])->assertSessionHasNoErrors();

    $client = Client::sole();
    expect($client->logo)->toBeNull();

    $this->get(route('home'))->assertOk()->assertSeeInOrder(['client-logos', 'client-name', 'בית בדיקה'], false);
    $this->get(route('clients.index'))->assertOk()->assertSee('No logo yet');

    $this->put(route('clients.update', $client), ['name' => 'בית בדיקה', 'logo' => UploadedFile::fake()->image('logo.png')]);

    $this->get(route('home'))->assertSee('alt="בית בדיקה"', false)->assertDontSee('client-name', false);
});

it('deletes a client without a logo', function (): void {
    $client = Client::factory()->create(['logo' => null]);

    $this->actingAs(admin())->delete(route('clients.destroy', $client))->assertSessionHasNoErrors();

    expect(Client::count())->toBe(0);
});

it('adds the default clients once and keeps their edited details', function (): void {
    $this->seed(ClientSeeder::class);
    $count = Client::count();
    Client::where('name', 'ראש הנקרה')->update(['sort_order' => 99]);

    $this->seed(ClientSeeder::class);

    expect(Client::count())->toBe($count)
        ->and(Client::where('name', 'ראש הנקרה')->value('sort_order'))->toBe(99);
});

it('lays the logos out in two rows, or one when there are only a few', function (int $clients, int $columns): void {
    Client::factory()->count($clients)->create();

    $this->get(route('home'))->assertOk()->assertSee("--logo-columns: {$columns}\"", false);
})->with([
    'an even number' => [10, 5],
    'an odd number' => [11, 6],
    'a few' => [4, 4],
]);
