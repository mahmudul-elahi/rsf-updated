<?php

use App\Models\Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

it('hides the logo strip until a client is added', function () {
    $this->get(route('home'))->assertOk()->assertDontSee('client-logos', false);
});

it('adds a client and shows the logo on the homepage in order', function () {
    Client::factory()->create(['name' => 'מוזיאון שני', 'sort_order' => 5]);

    $this->actingAs(admin())->post(route('clients.store'), [
        'name' => 'מוזיאון ראשון',
        'logo' => UploadedFile::fake()->image('logo.png'),
        'sort_order' => 1,
    ])->assertSessionHasNoErrors();

    $client = Client::where('name', 'מוזיאון ראשון')->sole();
    Storage::disk('public')->assertExists(str_replace('storage/', '', $client->logo));

    $this->get(route('home'))->assertSeeInOrder(['client-logos', 'alt="מוזיאון ראשון"', 'alt="מוזיאון שני"', 'home-overview'], false);
});

it('keeps the logo when only the name changes and removes the old file when it is replaced', function () {
    Storage::disk('public')->put('clients/old.png', 'old');
    $client = Client::factory()->create(['logo' => 'storage/clients/old.png']);
    $this->actingAs(admin());

    $this->put(route('clients.update', $client), ['name' => 'שם חדש']);
    expect($client->fresh())->name->toBe('שם חדש')->logo->toBe('storage/clients/old.png');

    $this->put(route('clients.update', $client), ['name' => 'שם חדש', 'logo' => UploadedFile::fake()->image('new.png')]);
    Storage::disk('public')->assertMissing('clients/old.png')->assertExists(str_replace('storage/', '', $client->fresh()->logo));
});

it('deletes the logo file with the client', function () {
    Storage::disk('public')->put('clients/logo.png', 'logo');
    $client = Client::factory()->create(['logo' => 'storage/clients/logo.png']);

    $this->actingAs(admin())->delete(route('clients.destroy', $client));

    expect(Client::count())->toBe(0);
    Storage::disk('public')->assertMissing('clients/logo.png');
});

it('rejects an invalid logo and website', function () {
    $this->actingAs(admin())->post(route('clients.store'), [
        'name' => 'מוזיאון',
        'logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf'),
        'website' => 'javascript:alert(1)',
    ])->assertSessionHasErrors(['logo', 'website']);
});

it('lists the clients in the admin', function () {
    Client::factory()->create(['name' => 'מוזיאון בדיקה']);

    $this->actingAs(admin())->get(route('clients.index'))->assertOk()->assertSee('מוזיאון בדיקה');
});
