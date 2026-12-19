<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin profile page is displayed', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->get(route('admin.profile.edit'));

    $response->assertOk();
});

test('admin profile information can be updated', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->put(route('admin.profile.info'), [
            'name' => 'Updated Admin',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $admin->refresh();

    $this->assertSame('Updated Admin', $admin->name);
});

test('admin email can be updated', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->put(route('admin.profile.email'), [
            'email' => 'newadmin@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $admin->refresh();

    $this->assertSame('newadmin@example.com', $admin->email);
    $this->assertNull($admin->email_verified_at);
});

test('admin password can be updated', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->put(route('admin.profile.password'), [
            'current_password' => 'password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $this->assertTrue(Hash::check('new-password123', $admin->refresh()->password));
});

test('correct password must be provided to update password', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->put(route('admin.profile.password'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
        ]);

    $response->assertSessionHasErrors('current_password');
});

test('non admin user cannot access admin profile page', function (): void {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('admin.profile.edit'));

    $response->assertForbidden();
});
