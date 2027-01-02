<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

dataset('content with keywords', [
    'article' => [Blog::class, 'blogs', ['heading' => 'Title', 'description' => 'Text']],
    'page' => [Page::class, 'pages', ['title' => 'Title', 'content' => 'Text', 'schema_type' => 'WebPage']],
    'product' => [Product::class, 'products', ['heading' => 'Title', 'description' => 'Text']],
    'project' => [Project::class, 'projects', ['title' => 'Title', 'description' => 'Text']],
    'accessibility item' => [Accessibility::class, 'accessibilities', ['heading' => 'Title', 'description' => 'Text']],
]);

it('saves the keywords of new content without spaces and empty ones', function (string $model, string $routes, array $input): void {
    Storage::fake('public');

    $this->actingAs(admin())
        ->post(route("{$routes}.store"), [...$input, 'image' => UploadedFile::fake()->image('new.jpg', 50, 50), 'meta_keyword' => ' audio , ,headsets'])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route("{$routes}.index"));

    expect($model::sole()->tags->pluck('name')->sort()->values()->all())->toBe(['audio', 'headsets']);
})->with('content with keywords');

it('replaces the keywords of existing content and clears them when the field is empty', function (string $model, string $routes, array $input): void {
    $record = $model::factory()->create();
    $record->syncTags(['old']);

    $this->actingAs(admin())->put(route("{$routes}.update", $record), [...$input, 'meta_keyword' => 'new'])->assertSessionHasNoErrors();
    expect($record->tags()->get()->pluck('name')->all())->toBe(['new']);

    $this->put(route("{$routes}.update", $record), [...$input, 'meta_keyword' => ''])->assertSessionHasNoErrors();
    expect($record->tags()->count())->toBe(0);
})->with('content with keywords');

it('offers the keyword tags on every content form, filled with the saved keywords', function (string $model, string $routes): void {
    $record = $model::factory()->create();
    $record->syncTags(['audio', 'headsets']);

    $this->actingAs(admin())->get(route("{$routes}.create"))->assertOk()->assertSee('data-keyword-field', escape: false);
    $this->get(route("{$routes}.edit", $record))->assertOk()->assertSee('data-keyword-field', escape: false)->assertSee('value="audio, headsets"', escape: false);
})->with('content with keywords');

it('offers the keyword tags in the settings with the saved keywords', function (): void {
    Setting::create(['key' => 'seo_keywords', 'value' => 'audio guide, museum']);

    $this->actingAs(admin())->get(route('settings.index'))
        ->assertOk()
        ->assertSee('name="seo_keywords"', escape: false)
        ->assertSee('data-keyword-field', escape: false)
        ->assertSee('value="audio guide, museum"', escape: false);
});
