<?php

use App\Models\Menu;

function runSplitMenusMigration(): void
{
    (require collect(glob(database_path('migrations/*_split_top_menu_and_footer_links.php')))->sole())->up();
}

/**
 * The names of a menu's links in order, with sub-items after "parent/" and hidden ones marked.
 *
 * @return array<int, string>
 */
function menuNames(string $column): array
{
    return Menu::where($column, true)->orderBy('parent_id')->orderBy('order')->with('parent')->get()
        ->map(fn (Menu $menu): string => ($menu->parent ? $menu->parent->name.'/' : '').$menu->name.($menu->is_active ? '' : ' (hidden)'))
        ->all();
}

it('splits the links into a top menu and a footer that keep the order visitors saw', function (): void {
    $flags = fn (bool $header, bool $footer): array => ['show_in_header' => $header, 'show_in_footer' => $footer];
    Menu::create(['name' => 'home', 'type' => 'home', 'order' => 1, ...$flags(true, true)]);
    $services = Menu::create(['name' => 'services', 'type' => 'custom', 'url' => '#', 'order' => 5, ...$flags(true, false)]);
    $unused = Menu::create(['name' => 'unused', 'type' => 'custom', 'url' => '#', 'order' => 6, ...$flags(false, false)]);
    $footerOnly = Menu::create(['name' => 'legal', 'type' => 'custom', 'url' => '/legal', 'order' => 7, ...$flags(false, true)]);
    Menu::create(['name' => 'audio', 'type' => 'custom', 'url' => '/audio', 'parent_id' => $services->id, 'order' => 3, ...$flags(true, false)]);
    Menu::create(['name' => 'faq', 'type' => 'custom', 'url' => '/faq', 'parent_id' => $services->id, 'order' => 4, ...$flags(true, true)]);
    Menu::create(['name' => 'visit', 'type' => 'custom', 'url' => '/visit', 'parent_id' => $unused->id, 'order' => 1, ...$flags(false, true)]);
    Menu::create(['name' => 'orphan', 'type' => 'custom', 'url' => '/orphan', 'parent_id' => $footerOnly->id, 'order' => 1, ...$flags(true, false)]);

    runSplitMenusMigration();
    runSplitMenusMigration();

    expect(menuNames('show_in_header'))->toBe(['home', 'orphan (hidden)', 'services', 'unused (hidden)', 'services/audio', 'services/faq'])
        ->and(menuNames('show_in_footer'))->toBe(['home', 'visit', 'faq', 'legal'])
        ->and(Menu::where('show_in_header', true)->where('show_in_footer', true)->exists())->toBeFalse()
        ->and(Menu::where('parent_id', $services->id)->orderBy('order')->pluck('order')->all())->toBe([1, 2]);
});

it('keeps links that were turned off hidden', function (): void {
    Menu::create(['name' => 'old', 'type' => 'home', 'is_active' => false, 'show_in_header' => true, 'show_in_footer' => true]);

    runSplitMenusMigration();

    expect(menuNames('show_in_header'))->toBe(['old (hidden)'])->and(menuNames('show_in_footer'))->toBe(['old (hidden)']);
});
