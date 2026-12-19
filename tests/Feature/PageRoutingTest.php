<?php

use App\Models\Page;

test('admin pages route redirects by slug or id to edit page', function (): void {
    $admin = admin();
    $page = Page::factory()->create([
        'title' => 'הצהרת נגישות',
        'slug' => 'הצהרת-נגישות',
    ]);

    // Accessing by slug in admin redirects to edit page
    $this->actingAs($admin)
        ->get("/admin/pages/{$page->slug}")
        ->assertRedirect(route('pages.edit', $page));

    // Accessing by ID in admin redirects to edit page
    $this->actingAs($admin)
        ->get("/admin/pages/{$page->id}")
        ->assertRedirect(route('pages.edit', $page));
});

test('public page is accessible via frontend route', function (): void {
    $page = Page::factory()->create([
        'title' => 'הצהרת נגישות',
        'slug' => 'הצהרת-נגישות',
        'content' => 'תוכן הצהרת הנגישות',
    ]);

    $this->get(route('pages.show_detail', $page->slug))
        ->assertOk()
        ->assertSee('הצהרת נגישות');
});
