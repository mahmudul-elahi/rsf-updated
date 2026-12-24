<?php

use App\Models\User;
use Spatie\LaravelPasskeys\Models\Passkey;

test('the login page offers passkey sign-in', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('action="'.route('passkeys.login').'"', escape: false)
        ->assertSee('Sign in with a passkey');
});

test('a guest gets a passkey challenge for this site', function (): void {
    $options = $this->getJson(route('passkeys.authentication_options'))->assertOk()->json();

    expect($options['challenge'])->not->toBeEmpty()
        ->and($options['rpId'])->toBe(parse_url(config('app.url'), PHP_URL_HOST));
});

test('an unknown passkey does not sign anyone in', function (): void {
    $this->getJson(route('passkeys.authentication_options'));

    $this->from(route('login'))
        ->post(route('passkeys.login'), ['start_authentication_response' => json_encode(['id' => 'unknown', 'rawId' => 'unknown', 'type' => 'public-key'])])
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get(route('login'))->assertSee('That passkey didn’t work.');
});

test('an admin gets the options to create a passkey for their account', function (): void {
    $user = admin();

    $options = $this->actingAs($user)->postJson(route('admin.passkeys.options'))->assertOk()->json();

    expect($options['user']['name'])->toBe($user->email)
        ->and($options['rp']['id'])->toBe(parse_url(config('app.url'), PHP_URL_HOST));
    $this->assertNotNull(session('passkey-registration-options'));
});

test('a passkey is not saved without a valid answer from the device', function (bool $withOptions): void {
    $user = admin();
    $this->actingAs($user);

    if ($withOptions) {
        $this->postJson(route('admin.passkeys.options'));
    }

    $this->from(route('admin.profile.edit'))
        ->post(route('admin.passkeys.store'), ['name' => 'Laptop', 'passkey' => json_encode(['id' => 'made-up'])])
        ->assertRedirect(route('admin.profile.edit'))
        ->assertSessionHasErrorsIn('passkeys', 'passkey');

    expect($user->passkeys()->count())->toBe(0);
})->with(['without a challenge' => false, 'with a made-up answer' => true]);

test('the profile lists the admin’s passkeys', function (): void {
    $user = admin();
    Passkey::factory()->create(['authenticatable_id' => $user->id, 'name' => 'Work laptop']);

    $this->actingAs($user)->get(route('admin.profile.edit'))->assertOk()->assertSee('Work laptop')->assertSee('Not used yet.');
});

test('an admin can remove their own passkey but not someone else’s', function (): void {
    $user = admin();
    $own = Passkey::factory()->create(['authenticatable_id' => $user->id]);
    $other = Passkey::factory()->create(['authenticatable_id' => User::factory()->create()->id]);

    $this->actingAs($user)->delete(route('admin.passkeys.destroy', $other->id))->assertNotFound();
    $this->actingAs($user)->delete(route('admin.passkeys.destroy', $own->id))->assertRedirect();

    $this->assertModelMissing($own);
    $this->assertModelExists($other);
});

test('deleting a user removes their passkeys', function (): void {
    $user = User::factory()->create();
    $passkey = Passkey::factory()->create(['authenticatable_id' => $user->id]);

    $user->delete();

    $this->assertModelMissing($passkey);
});

test('passkeys belong to the domain without www, so they work on both addresses', function (): void {
    config(['app.url' => 'https://www.rsf-israel.com']);

    expect((require config_path('passkeys.php'))['relying_party']['id'])->toBe('rsf-israel.com');
});
