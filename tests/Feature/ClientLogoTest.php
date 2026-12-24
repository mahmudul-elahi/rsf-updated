<?php

use App\Models\Client;
use Database\Seeders\ClientSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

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
