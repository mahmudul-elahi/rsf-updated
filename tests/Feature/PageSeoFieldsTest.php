<?php

use App\Enums\PageSchemaType;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public'));

/**
 * @return array<string, mixed>
 */
function pageInput(array $overrides = []): array
{
    return [
        'title' => 'הדרכה קולית',
        'content' => '<p>תוכן</p>',
        'meta_description' => 'תיאור הדף',
        'meta_keyword' => 'הדרכה קולית, , מדריך קולי',
        'image' => UploadedFile::fake()->image('social.jpg', 1200, 630),
        'schema_type' => PageSchemaType::SERVICE->value,
        ...$overrides,
    ];
}

it('saves the SEO fields of a page and prints them on the public page', function (): void {
    $this->actingAs(admin())->post(route('pages.store'), pageInput())->assertRedirect(route('pages.index'));

    $page = Page::sole();

    expect($page->schema_type)->toBe(PageSchemaType::SERVICE)
        ->and($page->tags->pluck('name')->all())->toBe(['הדרכה קולית', 'מדריך קולי']);
    publicDisk()->assertExists(str_replace('storage/', '', $page->image));

    $this->get(route('pages.show_detail', $page))
        ->assertSee('name="keywords" content="הדרכה קולית, מדריך קולי"', false)
        ->assertSee('name="description" content="תיאור הדף"', false)
        ->assertSee('property="og:image" content="'.asset($page->image).'"', false);
});

it('replaces the social image and clears the keywords when a page is updated', function (): void {
    Storage::disk('public')->put('pages/old.jpg', 'old');
    $page = Page::factory()->create(['image' => 'storage/pages/old.jpg']);
    $page->syncTags(['ישן']);

    $this->actingAs(admin())
        ->put(route('pages.update', $page), pageInput(['title' => $page->title, 'meta_keyword' => '']))
        ->assertRedirect(route('pages.index'));

    $page = $page->fresh();

    expect($page->tags)->toBeEmpty()->and($page->image)->not->toBe('storage/pages/old.jpg');
    publicDisk()->assertMissing('pages/old.jpg')->assertExists(str_replace('storage/', '', $page->image));
});

it('keeps the current social image when no new one is uploaded', function (): void {
    $page = Page::factory()->create(['image' => 'storage/pages/current.jpg']);

    $this->actingAs(admin())
        ->put(route('pages.update', $page), Arr::except(pageInput(['title' => $page->title]), 'image'))
        ->assertRedirect(route('pages.index'));

    expect($page->fresh()->image)->toBe('storage/pages/current.jpg');
});

it('deletes the social image with the page', function (): void {
    Storage::disk('public')->put('pages/social.jpg', 'image');
    $page = Page::factory()->create(['image' => 'storage/pages/social.jpg']);

    $this->actingAs(admin())->delete(route('pages.destroy', $page));

    publicDisk()->assertMissing('pages/social.jpg');
});

it('rejects an invalid social image and page type', function (): void {
    $this->actingAs(admin())
        ->post(route('pages.store'), pageInput([
            'image' => UploadedFile::fake()->create('file.pdf', 10, 'application/pdf'),
            'schema_type' => 'Recipe',
        ]))
        ->assertSessionHasErrors(['image', 'schema_type']);

    expect(Page::count())->toBe(0);
});

it('shows the saved SEO fields in the page forms', function (): void {
    $page = Page::factory()->create(['schema_type' => PageSchemaType::FAQ]);
    $page->syncTags(['אודיו גייד']);

    $this->actingAs(admin())->get(route('pages.create'))->assertOk()->assertSee('multipart/form-data', false);
    $this->get(route('pages.edit', $page))
        ->assertOk()
        ->assertSee('value="אודיו גייד"', false)
        ->assertSee('<option value="FAQPage" selected>', false);
});

it('prints the keywords of an article that were saved in the admin locale', function (): void {
    $blog = Blog::factory()->create();
    $blog->syncTags(['תרגום סימולטני']);

    $this->get(route('blogs.show_detail', $blog))->assertSee('name="keywords" content="תרגום סימולטני"', false);
});

it('uses the SEO settings on the homepage', function (): void {
    Setting::create(['key' => 'site_name', 'value' => 'שם האתר']);
    Setting::create(['key' => 'seo_title', 'value' => 'כותרת לחיפוש']);
    Setting::create(['key' => 'seo_description', 'value' => 'תיאור לחיפוש']);
    Setting::create(['key' => 'seo_keywords', 'value' => 'מדריך קולי']);
    Setting::create(['key' => 'og_image', 'value' => 'storage/settings/social.jpg']);

    $this->get(route('home'))
        ->assertSeeInOrder(['<title>', 'כותרת לחיפוש', '</title>'], false)
        ->assertSee('name="description" content="תיאור לחיפוש"', false)
        ->assertSee('name="keywords" content="מדריך קולי"', false)
        ->assertSee('property="og:image" content="'.asset('storage/settings/social.jpg').'"', false);
});

it('falls back to the default social image', function (): void {
    $this->get(route('contact.index'))
        ->assertSee('property="og:image" content="'.asset('frontend/img/social-default.jpg').'"', false);
});

it('prints the size of the social image only when it is known', function (): void {
    $this->get(route('contact.index'))
        ->assertSee('property="og:image:width" content="1200"', false)
        ->assertSee('property="og:image:height" content="630"', false);

    $page = Page::factory()->create(['image' => 'storage/pages/missing.jpg']);

    $this->get(route('pages.show_detail', $page))->assertOk()->assertDontSee('og:image:width', false);
});
