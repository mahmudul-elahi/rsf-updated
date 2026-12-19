<?php

use App\Models\Menu;
use Illuminate\Http\Request;

function unsavedMenuItem(array $attributes): Menu
{
    return new Menu(['type' => 'custom', ...$attributes]);
}

it('marks the item for the page being shown', function (array $item, string $path, bool $isCurrent): void {
    expect(unsavedMenuItem($item)->isCurrent(Request::create($path)))->toBe($isCurrent);
})->with([
    'home on the home page' => [['type' => 'home'], '/', true],
    'home on another page' => [['type' => 'home'], '/products', false],
    'list on its own page' => [['type' => 'projects'], '/projects', true],
    'list on one of its pages' => [['type' => 'projects'], '/projects/one-project', true],
    'list on a page with a longer name' => [['type' => 'projects'], '/projects-archive', false],
    'relative Hebrew link' => [['url' => '/pages/אודות'], '/pages/'.rawurlencode('אודות'), true],
    'link to another site' => [['url' => 'https://example.org/pages/about'], '/pages/about', false],
    'no link' => [['url' => '#'], '/', false],
]);

it('marks an item with a submenu when one of its children is the page being shown', function (): void {
    $parent = unsavedMenuItem(['url' => '#']);
    $parent->setRelation('children', collect([unsavedMenuItem(['url' => '/pages/a']), unsavedMenuItem(['url' => '/pages/b'])]));

    expect($parent->isCurrent(Request::create('/pages/b')))->toBeTrue()
        ->and($parent->isCurrent(Request::create('/pages/c')))->toBeFalse();
});
