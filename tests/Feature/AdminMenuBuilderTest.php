<?php

use App\Models\Menu;
use App\Models\Page;
use App\Models\User;

function menuItem(string $name, ?Menu $parent = null, int $order = 1): Menu
{
    return Menu::create(['name' => $name, 'url' => '/'.$name, 'type' => 'custom', 'parent_id' => $parent?->id, 'order' => $order]);
}

function footerItem(string $name, int $order = 1): Menu
{
    return Menu::create(['name' => $name, 'url' => '/'.$name, 'type' => 'custom', 'order' => $order, 'show_in_header' => false, 'show_in_footer' => true]);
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
        ->assertSessionHasErrors(['url' => 'Enter the address this link should open.']);

    $this->assertDatabaseMissing('menus', ['name' => 'Partners']);
});

test('a custom link only opens web, email and phone addresses', function (string $address, bool $isAllowed): void {
    $response = $this->actingAs(admin())
        ->post(route('menus.store'), ['name' => 'Partners', 'type' => 'custom', 'url' => $address]);

    $isAllowed
        ? $response->assertSessionHasNoErrors()
        : $response->assertSessionHasErrors(['url' => 'Start the address with https:// or, for a page of this website, with /.']);

    expect(Menu::query()->where('name', 'Partners')->exists())->toBe($isAllowed);
})->with([
    'another website' => ['https://example.com/partners', true],
    'a page of this website' => ['/pages/פרטיות', true],
    'no link' => ['#', true],
    'an email address' => ['mailto:info@example.com', true],
    'a phone number' => ['tel:+97231234567', true],
    'a script' => ['javascript:alert(1)', false],
    'an address without https' => ['www.example.com', false],
]);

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
        ])
        ->assertRedirect(route('menus.index'));

    $this->assertDatabaseHas('menus', ['name' => 'Contact', 'parent_id' => $about->id, 'order' => 5, 'url' => null, 'is_active' => true, 'show_in_header' => true, 'show_in_footer' => false]);
});

test('an item with sub-items stays at the top level', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);
    $services = menuItem('services', order: 2);

    $this->actingAs(admin())
        ->put(route('menus.update', $about), ['name' => 'about', 'type' => 'custom', 'url' => '/about', 'parent_id' => $services->id])
        ->assertSessionHasErrors(['parent_id' => 'This link has sub-items, so it has to stay in the bar itself.']);

    $this->assertDatabaseHas('menus', ['id' => $about->id, 'parent_id' => null]);
});

test('the menu builder lists sub-items under their item', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);

    $this->actingAs(admin())
        ->get(route('menus.index'))
        ->assertOk()
        ->assertSeeInOrder(['data-id="'.$about->id.'" data-depth="0"', 'data-depth="1"', '>faq</bdi>'], escape: false);
});

test('the menu builder lists several sub-items without loading each one separately', function (): void {
    $about = menuItem('about');
    menuItem('faq', $about);
    menuItem('team', $about, 2);
    menuItem('contact', order: 2);

    $this->actingAs(admin())
        ->get(route('menus.index'))
        ->assertOk()
        ->assertSeeInOrder(['>faq</bdi>', '>team</bdi>', '>contact</bdi>'], escape: false);
});

test('the footer is listed in the order visitors see', function (): void {
    menuItem('home');
    footerItem('privacy', order: 2);
    footerItem('faq', order: 1);

    $this->actingAs(admin())
        ->get(route('menus.index'))
        ->assertOk()
        ->assertSeeInOrder(['data-menu-list="header"', '>home</bdi>', 'data-menu-list="footer"', '>faq</bdi>', '>privacy</bdi>'], escape: false);

    $footer = str($this->get(route('contact.index'))->getContent())->after('<section class="details')->toString();
    expect(strpos($footer, '/faq'))->toBeLessThan(strpos($footer, '/privacy'));
});

test('a link added to the footer goes last there and stays out of the top menu', function (): void {
    menuItem('home', order: 9);
    footerItem('faq', order: 3);

    $this->actingAs(admin())
        ->post(route('menus.store'), ['location' => 'footer', 'name' => 'Privacy', 'type' => 'custom', 'url' => '/privacy'])
        ->assertRedirect(route('menus.index'))
        ->assertSessionHas('success', 'Link added to the footer.');

    $this->assertDatabaseHas('menus', ['name' => 'Privacy', 'order' => 4, 'is_active' => true, 'show_in_header' => false, 'show_in_footer' => true]);
});

test('the footer cannot have sub-items', function (): void {
    $about = menuItem('about');
    $faq = footerItem('faq');
    $this->actingAs(admin());

    $this->post(route('menus.store'), ['location' => 'footer', 'name' => 'Privacy', 'type' => 'custom', 'url' => '/privacy', 'parent_id' => $about->id])
        ->assertSessionHasErrors(['parent_id' => 'The footer has no sub-items.']);
    $this->postJson(route('menus.reorder'), ['items' => [['id' => $faq->id, 'parent_id' => $about->id, 'order' => 1]]])
        ->assertJsonValidationErrors(['items' => 'The footer has no sub-items.']);

    $this->assertDatabaseHas('menus', ['id' => $faq->id, 'parent_id' => null]);
});

test('editing a link keeps it in its menu and keeps it hidden', function (): void {
    $privacy = footerItem('privacy');
    $privacy->update(['is_active' => false]);

    $this->actingAs(admin())
        ->put(route('menus.update', $privacy), ['location' => 'header', 'name' => 'פרטיות', 'type' => 'custom', 'url' => '/privacy'])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('menus', ['id' => $privacy->id, 'name' => 'פרטיות', 'is_active' => false, 'show_in_header' => false, 'show_in_footer' => true]);
});

test('copying a link adds it to the other menu and leaves the original alone', function (): void {
    $about = menuItem('about');
    $faq = menuItem('faq', $about);
    footerItem('privacy', order: 6);

    $this->actingAs(admin())->post(route('menus.copy', $faq))->assertSessionHas('success', 'Link copied to the footer.');

    $this->assertDatabaseHas('menus', ['id' => $faq->id, 'parent_id' => $about->id, 'show_in_header' => true, 'show_in_footer' => false]);
    $this->assertDatabaseHas('menus', ['name' => 'faq', 'url' => '/faq', 'parent_id' => null, 'order' => 7, 'show_in_header' => false, 'show_in_footer' => true]);
});

test('a link to a deleted page is marked as broken', function (): void {
    $page = Page::factory()->create();
    Menu::create(['name' => 'gone', 'type' => 'page', 'type_id' => $page->id]);
    $this->actingAs(admin())->get(route('menus.index'))->assertDontSee('Broken:');

    $page->delete();
    Menu::clearSlugCache();

    $this->get(route('menus.index'))->assertOk()->assertSee('Broken: what it linked to was deleted');
});

test('a rejected link opens the form again with what was typed', function (): void {
    $this->actingAs(admin())
        ->followingRedirects()
        ->from(route('menus.index'))
        ->post(route('menus.store'), ['location' => 'footer', 'name' => 'Partners', 'type' => 'custom', 'url' => ''])
        ->assertOk()
        ->assertSee('data-reopen="{&quot;menu&quot;:null,&quot;location&quot;:&quot;footer&quot;,&quot;name&quot;:&quot;Partners&quot;', escape: false)
        ->assertSee('Enter the address this link should open.');
});

test('only admins can change the menus', function (): void {
    $about = menuItem('about');
    $this->actingAs(User::factory()->create());

    $this->putJson(route('menus.visibility', $about), ['is_active' => false])->assertForbidden();
    $this->post(route('menus.copy', $about))->assertForbidden();

    expect(Menu::count())->toBe(1)->and($about->fresh()->is_active)->toBeTrue();
});
