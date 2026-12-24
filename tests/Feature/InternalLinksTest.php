<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;

it('shows the items chosen for an article and links the product back to it', function (): void {
    $product = Product::factory()->create(['heading' => 'מוצר קשור', 'summary' => 'תקציר המוצר']);
    $other = Blog::factory()->create(['heading' => 'מאמר אחר']);
    $blog = Blog::factory()->create(['heading' => 'המאמר עצמו']);

    $this->actingAs(admin())->put(route('blogs.update', $blog), [
        'heading' => $blog->heading,
        'description' => $blog->description,
        'related_items' => ["product:{$product->id}", null, "blog:{$other->id}"],
    ])->assertSessionHasNoErrors();

    expect($blog->refresh()->related_items)->toBe(["product:{$product->id}", "blog:{$other->id}"]);
    $this->get(route('blogs.edit', $blog))->assertOk()->assertSee('value="product:'.$product->id.'" selected', false);
    $this->get(route('blogs.show_detail', $blog))->assertOk()->assertSeeInOrder(['עוד בנושא', 'מוצר קשור', 'תקציר המוצר', 'מאמר אחר']);
    $this->get(route('products.show_detail', $product))->assertOk()->assertSeeInOrder(['מאמרים בנושא', 'המאמר עצמו'])->assertDontSee('מאמר אחר');
});

it('rejects an unknown related item', function (): void {
    $blog = Blog::factory()->create();

    $this->actingAs(admin())
        ->put(route('blogs.update', $blog), ['heading' => 'א', 'description' => 'ב', 'related_items' => ['product:999']])
        ->assertSessionHasErrors('related_items.0');
});

it('suggests the next published articles when none were chosen', function (): void {
    Blog::factory()->create(['heading' => 'הישן ביותר', 'published_at' => now()->subDays(3)]);
    $middle = Blog::factory()->create(['heading' => 'האמצעי', 'published_at' => now()->subDays(2)]);
    Blog::factory()->create(['heading' => 'החדש ביותר', 'published_at' => now()->subDay()]);
    Blog::factory()->create(['heading' => 'טיוטה', 'published_at' => null]);

    $this->get(route('blogs.show_detail', $middle))->assertOk()->assertSeeInOrder(['עוד בנושא', 'הישן ביותר', 'החדש ביותר'])->assertDontSee('טיוטה');
});

it('links to every project from other project pages', function (): void {
    $projects = Project::factory()->count(8)->sequence(fn ($sequence): array => ['created_at' => now()->subDays($sequence->index)])->create();

    $linked = $projects->flatMap(function (Project $project) use ($projects) {
        $html = str($this->get(route('projects.show_detail', $project))->getContent())->between('פרויקטים נוספים', '</section>');

        return $projects->filter(fn (Project $other): bool => $html->contains('href="'.route('projects.show_detail', $other).'"'))->modelKeys();
    });

    expect($linked->countBy()->all())->toHaveCount(8)->each->toBe(3);
});

it('links the accessibility articles to each other', function (): void {
    [$first, $second] = collect(['ראשון', 'שני'])->map(fn (string $heading): Accessibility => Accessibility::create([
        'heading' => $heading, 'description' => '<p>תוכן</p>', 'slug' => "article-{$heading}", 'image' => 'storage/a.png',
    ]));

    $this->get(route('accessibility.show_detail', $first))->assertOk()->assertSee('href="'.route('accessibility.show_detail', $second).'"', false);
});

it('describes a category on the products page and links its products to it', function (): void {
    $category = ProductCategory::factory()->create(['name' => 'אוזניות']);
    $product = Product::factory()->for($category, 'category')->create();

    $this->actingAs(admin())
        ->put(route('product-categories.update', $category), ['name' => 'אוזניות', 'description' => 'טקסט על הקטגוריה'])
        ->assertSessionHasNoErrors();

    $this->get(route('products.all'))->assertSeeInOrder(['id="category-'.$category->id.'"', '<h2>אוזניות</h2>', 'טקסט על הקטגוריה'], false);
    $this->get(route('products.show_detail', $product))->assertSee('href="'.route('products.all').'#category-'.$category->id.'"', false);
});

it('numbers the title and description of later list pages', function (): void {
    Blog::factory()->count(10)->create();

    $this->get(route('blogs.all'))->assertDontSee('– עמוד');
    $this->get(route('blogs.all', ['page' => 2]))
        ->assertSee('תרגום סימולטני – עמוד 2</title>', false)
        ->assertSee('ובכנסים. – עמוד 2">', false)
        ->assertSee('href="'.route('blogs.all').'"', false)
        ->assertDontSee('?page=1"', false);
});
