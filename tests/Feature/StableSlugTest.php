<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;

dataset('content with an address', [
    'article' => [Blog::class, 'blogs.update', ['heading' => 'כותרת חדשה', 'description' => '<p>תוכן</p>']],
    'product' => [Product::class, 'products.update', ['heading' => 'כותרת חדשה', 'description' => '<p>תוכן</p>']],
    'project' => [Project::class, 'projects.update', ['title' => 'כותרת חדשה', 'description' => '<p>תוכן</p>']],
    'page' => [Page::class, 'pages.update', ['title' => 'כותרת חדשה', 'content' => '<p>תוכן</p>']],
    'accessibility item' => [Accessibility::class, 'accessibilities.update', ['heading' => 'כותרת חדשה', 'description' => '<p>תוכן</p>']],
    'team member' => [TeamMember::class, 'team-members.update', ['name' => 'שם חדש']],
]);

it('keeps the web address when the title changes', function (string $modelClass, string $updateRoute, array $input): void {
    $record = $modelClass::factory()->create(['slug' => 'original-address']);

    $this->actingAs(admin())
        ->put(route($updateRoute, $record), $input)
        ->assertSessionHasNoErrors();

    expect($record->refresh()->slug)->toBe('original-address');
})->with('content with an address');

it('gives a new page an address from its Hebrew title and numbers repeated titles', function (): void {
    Page::factory()->create(['slug' => 'השכרת-מערכות']);

    $this->actingAs(admin())
        ->post(route('pages.store'), ['title' => 'השכרת מערכות', 'content' => '<p>תוכן</p>'])
        ->assertSessionHasNoErrors();

    expect(Page::latest('id')->first()->slug)->toBe('השכרת-מערכות-1');
});
