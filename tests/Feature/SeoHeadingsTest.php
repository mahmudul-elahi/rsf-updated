<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\View\HeadingOutline;

function headings(string $html, int $level): array
{
    preg_match_all("/<h{$level}\\b[^>]*>(.*?)<\\/h{$level}>/su", $html, $matches);

    return array_map(fn (string $heading): string => trim(html_entity_decode(strip_tags($heading), ENT_QUOTES)), $matches[1]);
}

function createProduct(array $attributes = []): Product
{
    return Product::create([
        'image' => 'storage/products/style.png',
        'heading' => 'מדריך קולי Style',
        'description' => '<p>מערכת הדרכה משולבת.</p>',
        'slug' => 'style',
        ...$attributes,
    ]);
}

it('shows one H1 on every static page', function (string $route): void {
    $html = $this->get(route($route))->assertOk()->getContent();

    expect(headings($html, 1))->toHaveCount(1)
        ->and(headings($html, 1)[0])->not->toBeEmpty();
})->with(['home', 'products.all', 'projects.all', 'blogs.all', 'accessibility.index', 'contact.index', 'headsets.index', 'translate.index']);

it('uses the item name as the only H1 on detail pages', function (string $route, Closure $makeItem, string $name): void {
    $item = $makeItem();

    $html = $this->get(route($route, $item))->assertOk()->getContent();

    expect(headings($html, 1))->toBe([$item->{$name}]);
})->with([
    'product' => ['products.show_detail', fn (): Product => createProduct(), 'heading'],
    'project' => ['projects.show_detail', fn () => Project::factory()->create(), 'title'],
    'article' => ['blogs.show_detail', fn () => Blog::factory()->create(), 'heading'],
    'accessibility item' => ['accessibility.show_detail', fn () => Accessibility::factory()->create(), 'heading'],
    'page' => ['pages.show_detail', fn () => Page::factory()->create(), 'title'],
]);

it('uses H3 for product and project names in lists', function (): void {
    createProduct(['heading' => 'נגן TWISTER']);
    Project::factory()->create(['title' => 'ראש הנקרה']);

    expect(headings($this->get(route('home'))->getContent(), 3))->toContain('נגן TWISTER', 'ראש הנקרה')
        ->and(headings($this->get(route('products.all'))->getContent(), 3))->toContain('נגן TWISTER')
        ->and(headings($this->get(route('projects.all'))->getContent(), 3))->toContain('ראש הנקרה');
});

it('fits editor headings under the page H1', function (string $html, string $expected): void {
    expect(HeadingOutline::normalize($html))->toBe($expected);
})->with([
    'a correct outline is unchanged' => ['<h2>א</h2><h3>ב</h3>', '<h2>א</h2><h3>ב</h3>'],
    'headings that start at H3 move up' => ['<h3>א</h3><h4>ב</h4>', '<h2 class="rich-heading-3">א</h2><h3 class="rich-heading-4">ב</h3>'],
    'a lower heading before the first section moves up' => ['<h3>א</h3><h2>ב</h2><h3>ג</h3>', '<h2 class="rich-heading-3">א</h2><h2>ב</h2><h3>ג</h3>'],
    'an editor H1 moves down' => ['<h1>א</h1><h2>ב</h2>', '<h2 class="rich-heading-1">א</h2><h3 class="rich-heading-2">ב</h3>'],
    'empty headings are removed' => ['<h2>&nbsp;</h2><p>טקסט</p><h3><strong> </strong></h3>', '<p>טקסט</p>'],
    'an empty heading does not set the level' => ['<h2>&nbsp;</h2><h3>א</h3>', '<h2 class="rich-heading-3">א</h2>'],
    'an existing class is kept' => ['<h3 class="big">א</h3>', '<h2 class="rich-heading-3 big">א</h2>'],
    'text without headings is unchanged' => ['<p>טקסט</p>', '<p>טקסט</p>'],
]);
