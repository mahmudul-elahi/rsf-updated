<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\RoleAndSuperAdminSeeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

test('system only defines the admin role', function (): void {
    $cases = UserRole::cases();

    expect($cases)->toHaveCount(1)
        ->and($cases[0]->value)->toBe('admin');
});

test('seeder creates only one user with role admin and no other users', function (): void {
    $this->seed(RoleAndSuperAdminSeeder::class);

    // Only one role exists in the database
    $roles = Role::all();
    expect($roles)->toHaveCount(1)
        ->and($roles->first()->name)->toBe('admin');

    // Only one user exists in the database
    $users = User::all();
    expect($users)->toHaveCount(1);

    $admin = $users->first();
    expect($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->roles)->toHaveCount(1);
});

test('seeder gives the admin a random password outside a local copy', function (): void {
    $this->seed(RoleAndSuperAdminSeeder::class);

    expect(Hash::check('12345678', User::sole()->password))->toBeFalse();
});

test('admin can access backend dashboard', function (): void {
    $admin = admin();

    $response = $this
        ->actingAs($admin)
        ->get(route('dashboard'));

    $response->assertOk();
});

test('unauthenticated or non admin user cannot access backend dashboard', function (): void {
    // Unauthenticated
    $this->get(route('dashboard'))->assertRedirect(route('login'));

    // Non-admin user
    $regularUser = User::factory()->create();
    $this->actingAs($regularUser)->get(route('dashboard'))->assertForbidden();
});
