<?php

use App\Models\Blog;
use App\Models\Page;
use App\Models\TeamMember;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function articleInput(array $overrides = []): array
{
    return [
        'image' => UploadedFile::fake()->image('article.jpg'),
        'heading' => 'מאמר חדש',
        'description' => '<p>תוכן המאמר</p>',
        ...$overrides,
    ];
}

it('keeps drafts and scheduled articles off the article list and the sitemap', function (): void {
    Blog::factory()->create(['heading' => 'מאמר שפורסם']);
    $draft = Blog::factory()->draft()->create(['heading' => 'טיוטה']);
    $scheduled = Blog::factory()->scheduled()->create(['heading' => 'מאמר מתוזמן']);

    $this->get(route('blogs.all'))->assertOk()->assertSee('מאמר שפורסם')->assertDontSee('טיוטה')->assertDontSee('מאמר מתוזמן');
    $this->get(route('sitemap'))->assertOk()->assertDontSee(rawurlencode($draft->slug))->assertDontSee(rawurlencode($scheduled->slug));
});

it('hides a draft from visitors but lets the admin preview it', function (): void {
    $draft = Blog::factory()->draft()->create();

    $this->get(route('blogs.show_detail', $draft))->assertNotFound();
    $this->actingAs(admin())->get(route('blogs.show_detail', $draft))->assertOk()->assertSee($draft->heading);
});

it('shows a scheduled article from its publish day', function (): void {
    $article = Blog::factory()->create(['published_at' => now()->addDays(3)->startOfDay()]);

    $this->get(route('blogs.show_detail', $article))->assertNotFound();

    $this->travel(3)->days();

    $this->get(route('blogs.show_detail', $article))->assertOk();
    $this->get(route('blogs.all'))->assertSee($article->heading);
});

it('leaves unpublished articles off author pages and related links', function (): void {
    $author = TeamMember::factory()->author()->create();
    Blog::factory()->draft()->create(['author_id' => $author->id, 'heading' => 'טיוטה של המחבר']);
    $draft = Blog::factory()->draft()->create(['heading' => 'טיוטה קשורה']);
    $page = Page::factory()->create(['related_items' => ["blog:{$draft->id}"]]);

    $this->get(route('authors.show', $author))->assertOk()->assertDontSee('טיוטה של המחבר');
    $this->get(route('pages.show_detail', $page))->assertOk()->assertDontSee('טיוטה קשורה');
});

it('publishes a new article now when no date is chosen', function (): void {
    Storage::fake('public');
    $this->freezeSecond();

    $this->actingAs(admin())->post(route('blogs.store'), articleInput())->assertSessionHasNoErrors();

    expect(Blog::sole()->published_at->equalTo(now()))->toBeTrue();
});

it('saves a new article as a draft or for a later day', function (array $input, ?string $expected): void {
    Storage::fake('public');

    $this->actingAs(admin())->post(route('blogs.store'), articleInput($input))->assertSessionHasNoErrors();

    expect(Blog::sole()->published_at?->toDateTimeString())->toBe($expected);
})->with([
    'draft' => [['is_draft' => '1', 'published_at' => '2030-01-01'], null],
    'scheduled' => [['published_at' => '2030-01-01'], '2030-01-01 00:00:00'],
]);

it('keeps the original publish time when an article is saved on the same day', function (): void {
    $article = Blog::factory()->create(['published_at' => '2026-03-05 14:22:00']);

    $this->actingAs(admin())->put(route('blogs.update', $article), [
        'heading' => $article->heading,
        'description' => $article->description,
        'published_at' => '2026-03-05',
        'is_draft' => '0',
    ])->assertSessionHasNoErrors();

    expect($article->refresh()->published_at->toDateTimeString())->toBe('2026-03-05 14:22:00');
});

it('turns a published article back into a draft', function (): void {
    $article = Blog::factory()->create();

    $this->actingAs(admin())->put(route('blogs.update', $article), [
        'heading' => $article->heading,
        'description' => $article->description,
        'is_draft' => '1',
    ])->assertSessionHasNoErrors();

    expect($article->refresh()->published_at)->toBeNull();
    $this->actingAs(admin())->get(route('blogs.index'))->assertSee('Draft');
});

it('rejects a publish date that is not a date', function (): void {
    Storage::fake('public');

    $this->actingAs(admin())->post(route('blogs.store'), articleInput(['published_at' => 'soon']))->assertSessionHasErrors('published_at');

    expect(Blog::count())->toBe(0);
});
