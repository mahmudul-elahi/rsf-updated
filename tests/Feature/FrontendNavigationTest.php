<?php

use App\Models\Menu;

test('items hidden from the top menu still appear in the footer', function (): void {
    $information = Menu::create(['name' => 'מידע כללי', 'url' => '#', 'type' => 'custom', 'show_in_header' => true]);
    Menu::create(['name' => 'שאלות', 'url' => '/pages/faq', 'type' => 'custom', 'parent_id' => $information->id, 'show_in_header' => true]);
    Menu::create(['name' => 'פרטיות', 'url' => '/pages/privacy', 'type' => 'custom', 'parent_id' => $information->id, 'show_in_header' => false, 'show_in_footer' => true]);

    $content = $this->get(route('contact.index'))->assertOk()->getContent();

    expect(str($content)->between('<nav class="navbar', '</nav>')->toString())
        ->toContain('/pages/faq')
        ->not->toContain('/pages/privacy')
        ->and(str($content)->after('<section class="details')->toString())
        ->toContain('/pages/privacy');
});

test('a parent item opens its submenu, which starts with its own page', function (): void {
    $about = Menu::create(['name' => 'אודות', 'url' => '/pages/about', 'type' => 'custom']);
    Menu::create(['name' => 'שאלות', 'url' => '/pages/faq', 'type' => 'custom', 'parent_id' => $about->id]);

    $this->get(route('contact.index'))
        ->assertOk()
        ->assertSeeInOrder(['data-bs-toggle="menu"', 'אודות', 'class="menu"', 'href="/pages/about"', 'href="/pages/faq"'], escape: false);
});

test('admin can hide a menu item from the top menu and show it again', function (): void {
    $menu = Menu::create(['name' => 'פרטיות', 'url' => '/pages/privacy', 'type' => 'custom']);
    Menu::create(['name' => 'שאלות', 'url' => '/pages/faq', 'type' => 'custom']);
    $this->actingAs(admin());

    $this->putJson(route('menus.visibility', $menu), ['is_active' => false])->assertOk();
    $this->get(route('contact.index'))->assertDontSee('/pages/privacy')->assertSee('/pages/faq');

    $this->putJson(route('menus.visibility', $menu), ['is_active' => true])->assertOk();
    $this->get(route('contact.index'))->assertSee('/pages/privacy');
});

test('navigation migration renames items and moves legal pages to the footer', function (): void {
    $information = Menu::create(['name' => 'מידע', 'url' => '#', 'type' => 'custom']);
    $about = Menu::create(['name' => 'אודות', 'url' => '/pages/about', 'type' => 'custom', 'parent_id' => $information->id]);
    $privacy = Menu::create(['name' => 'פרטיות', 'url' => '/pages/privacy', 'type' => 'custom', 'parent_id' => $information->id]);
    $blog = Menu::create(['name' => 'בלוג', 'type' => 'blogs']);
    $migration = require collect(glob(database_path('migrations/*_update_frontend_navigation_menus.php')))->sole();

    $migration->up();

    $this->assertDatabaseHas('menus', ['id' => $information->id, 'name' => 'אודות', 'url' => '/pages/about']);
    $this->assertDatabaseHas('menus', ['id' => $about->id, 'show_in_header' => false]);
    $this->assertDatabaseHas('menus', ['id' => $privacy->id, 'show_in_header' => false, 'show_in_footer' => true]);
    $this->assertDatabaseHas('menus', ['id' => $blog->id, 'name' => 'מאמרים']);

    $migration->down();

    $this->assertDatabaseHas('menus', ['id' => $information->id, 'name' => 'מידע', 'url' => '#']);
    $this->assertDatabaseHas('menus', ['id' => $blog->id, 'name' => 'בלוג']);
});
