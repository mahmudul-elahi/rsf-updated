<?php

use App\Models\Email;
use App\Models\Product;

test('the dashboard counts content and leaves deleted messages out', function (): void {
    Product::factory()->count(2)->create();
    Email::factory()->create(['is_read' => false]);
    Email::factory()->create(['is_read' => true]);
    Email::factory()->create(['is_read' => false])->delete();

    $response = $this->actingAs(admin())->get(route('dashboard'));

    $response->assertOk()
        ->assertViewHas('unreadMessages', 1)
        ->assertViewHas('stats', fn (array $stats): bool => collect($stats)->pluck('count', 'label')->map(fn ($count): int => (int) $count)->only(['Products', 'Messages'])->all() === ['Products' => 2, 'Messages' => 2])
        ->assertSee('title="Unread messages">1</span>', escape: false);
});

test('the mobile account menu offers the profile, settings and sign out', function (): void {
    $this->actingAs(admin())
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder([
            'admin-account-menu',
            'href="'.route('admin.profile.edit').'"',
            'href="'.route('settings.index').'"',
            'action="'.route('logout').'"',
            'Sign out',
        ], escape: false);
});
