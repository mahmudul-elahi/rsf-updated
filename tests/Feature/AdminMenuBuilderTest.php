<?php

use App\Models\Menu;

function menuItem(string $name, ?Menu $parent = null, int $order = 1): Menu
{
    return Menu::create(['name' => $name, 'url' => '/'.$name, 'type' => 'custom', 'parent_id' => $parent?->id, 'order' => $order]);
}

test('reordering the menu updates the website menu straight away', function (): void {
    $first = menuItem('first', order: 1);
    $second = menuItem('second', order: 2);
    $this->get(route('contact.index'))->assertSeeInOrder(['href="/first"', 'href="/second"'], escape: false);

    $this->actingAs(admin())
        ->postJson(route('menus.reorder'), ['items' => [
            ['id' => $second->id, 'parent_id' => null, 'order' => 1],
            ['id' => $first->id, 'parent_id' => null, 'order' => 2],
        ]])
        ->assertOk()
        ->assertJson(['message' => 'Menu order saved.']);

    $this->get(route('contact.index'))->assertSeeInOrder(['href="/second"', 'href="/first"'], escape: false);
});

test('dropping an item under another makes it a sub-item', function (): void {
    $about = menuItem('about', order: 1);
    $faq = menuItem('faq', order: 2);

    $this->actingAs(admin())
        ->postJson(route('menus.reorder'), ['items' => [
            ['id' => $about->id, 'parent_id' => null, 'order' => 1],
            ['id' => $faq->id, 'parent_id' => $about->id, 'order' => 1],
        ]])
        ->assertOk();

    $this->assertDatabaseHas('menus', ['id' => $faq->id, 'parent_id' => $about->id, 'order' => 1]);
});

test('reordering cannot nest items more than one level deep', function (Closure $items): void {
    $about = menuItem('about', order: 1);
    $faq = menuItem('faq', $about);
    $privacy = menuItem('privacy', order: 2);

    $this->actingAs(admin())
        ->postJson(route('menus.reorder'), ['items' => $items($about, $faq, $privacy)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('items');

    $this->assertDatabaseHas('menus', ['id' => $privacy->id, 'parent_id' => null]);
    $this->assertDatabaseHas('menus', ['id' => $about->id, 'parent_id' => null]);
})->with([
    'under a sub-item' => [fn ($about, $faq, $privacy): array => [['id' => $privacy->id, 'parent_id' => $faq->id, 'order' => 1]]],
    'an item with sub-items under another' => [fn ($about, $faq, $privacy): array => [['id' => $about->id, 'parent_id' => $privacy->id, 'order' => 1]]],
    'under itself' => [fn ($about, $faq, $privacy): array => [['id' => $privacy->id, 'parent_id' => $privacy->id, 'order' => 1]]],
]);

test('a custom link needs an address', function (): void {
    $this->actingAs(admin())
        ->post(route('menus.store'), ['name' => 'Partners', 'type' => 'custom', 'url' => ''])
        ->assertSessionHasErrors(['url' => 'Enter the address this custom link should open.']);

    $this->assertDatabaseMissing('menus', ['name' => 'Partners']);
});

test('an item linking to a page needs a page that exists', function (): void {
    $this->actingAs(admin())
        ->post(route('menus.store'), ['name' => 'About', 'type' => 'page', 'type_id' => 999])
        ->assertSessionHasErrors('type_id');

    $this->assertDatabaseMissing('menus', ['name' => 'About']);
});

test('a new item goes at the end of its level and only keeps the fields for its link type', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about, order: 4);

    $this->actingAs(admin())
        ->post(route('menus.store'), [
            'name' => 'Contact',
            'type' => 'contact',
            'url' => '/left-over',
            'parent_id' => $about->id,
            'is_active' => '1',
            'show_in_header' => '1',
        ])
        ->assertRedirect(route('menus.index'));

    $this->assertDatabaseHas('menus', ['name' => 'Contact', 'parent_id' => $about->id, 'order' => 5, 'url' => null, 'show_in_footer' => false]);
});

test('an item with sub-items stays at the top level', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);
    $services = menuItem('services', order: 2);

    $this->actingAs(admin())
        ->put(route('menus.update', $about), ['name' => 'about', 'type' => 'custom', 'url' => '/about', 'parent_id' => $services->id])
        ->assertSessionHasErrors(['parent_id' => 'This item has sub-items, so it has to stay at the top level.']);

    $this->assertDatabaseHas('menus', ['id' => $about->id, 'parent_id' => null]);
});

test('the menu builder lists sub-items under their item', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);

    $this->actingAs(admin())
        ->get(route('menus.index'))
        ->assertOk()
        ->assertSeeInOrder(['data-id="'.$about->id.'"', 'class="menu-children"', '>faq</a>'], escape: false);
});

test('the menu builder lists several sub-items without loading each one separately', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);
    menuItem('team', $about, 2);
    menuItem('contact', order: 2);

    $this->actingAs(admin())
        ->get(route('menus.index'))
        ->assertOk()
        ->assertSeeInOrder(['>faq</a>', '>team</a>', '>contact</a>'], escape: false);
});
