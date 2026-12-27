<?php

use App\Actions\Backend\StoreUploadedImage;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Client;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Puts a current image on the disk and makes saving any new one fail, as a full disk does.
 */
function refuseNewImages(): void
{
    Storage::fake('public')->put('current.webp', 'current image');
    Exceptions::fake();
    test()->mock(StoreUploadedImage::class)->shouldReceive('handle')->once()->andThrow(new RuntimeException('The disk is full.'));
}

dataset('records with an image', [
    'article' => [fn () => Blog::factory()->create(['image' => 'storage/current.webp']), 'image', 'blogs.update', ['heading' => 'Title', 'description' => 'Text']],
    'page' => [fn () => Page::factory()->create(['image' => 'storage/current.webp']), 'image', 'pages.update', ['title' => 'Title', 'content' => 'Text', 'schema_type' => 'WebPage']],
    'product' => [fn () => Product::factory()->create(['image' => 'storage/current.webp']), 'image', 'products.update', ['heading' => 'Title', 'description' => 'Text']],
    'project' => [fn () => Project::factory()->create(['image' => 'storage/current.webp']), 'image', 'projects.update', ['title' => 'Title', 'description' => 'Text']],
    'accessibility item' => [fn () => Accessibility::factory()->create(['image' => 'storage/current.webp']), 'image', 'accessibilities.update', ['heading' => 'Title', 'description' => 'Text']],
    'client logo' => [fn () => Client::factory()->create(['logo' => 'storage/current.webp']), 'logo', 'clients.update', ['name' => 'Name', 'type' => 'client']],
    'team photo' => [fn () => TeamMember::factory()->create(['photo' => 'storage/current.webp']), 'photo', 'team-members.update', ['name' => 'Name', 'role' => 'Role']],
]);

it('keeps the current image when its replacement cannot be saved', function (Model $record, string $field, string $route, array $input): void {
    refuseNewImages();

    $this->actingAs(admin())
        ->put(route($route, $record), [...$input, $field => UploadedFile::fake()->image('new.jpg', 50, 50)])
        ->assertServerError();

    publicDisk()->assertExists('current.webp');
    expect($record->refresh()->getAttribute($field))->toBe('storage/current.webp');
    Exceptions::assertReported(RuntimeException::class);
})->with('records with an image');

it('saves a new image and deletes the one it replaces', function (Model $record, string $field, string $route, array $input): void {
    Storage::fake('public')->put('current.webp', 'current image');

    $this->actingAs(admin())
        ->put(route($route, $record), [...$input, $field => UploadedFile::fake()->image('new.jpg', 50, 50)])
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    $newImage = $record->refresh()->getAttribute($field);

    expect($newImage)->toStartWith('storage/')->not->toBe('storage/current.webp');
    publicDisk()->assertExists(Str::after($newImage, 'storage/'));
    publicDisk()->assertMissing('current.webp');
})->with('records with an image');

it('keeps the current site logo when its replacement cannot be saved', function (): void {
    refuseNewImages();
    $logo = Setting::create(['key' => 'site_logo', 'value' => 'storage/current.webp']);

    $this->actingAs(admin())
        ->put(route('settings.update'), ['site_logo' => UploadedFile::fake()->image('new.jpg', 50, 50)])
        ->assertServerError();

    publicDisk()->assertExists('current.webp');
    expect($logo->refresh()->value)->toBe('storage/current.webp');
});

it('keeps the current profile photo when its replacement cannot be saved', function (): void {
    refuseNewImages();
    $admin = admin();
    $admin->update(['avatar' => 'current.webp']);

    $this->actingAs($admin)
        ->put(route('admin.profile.info'), ['name' => 'Admin', 'avatar' => UploadedFile::fake()->image('new.jpg', 50, 50)])
        ->assertServerError();

    publicDisk()->assertExists('current.webp');
    expect($admin->refresh()->avatar)->toBe('current.webp');
});
