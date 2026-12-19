<?php

use App\Models\Blog;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('admin can create a blog with a client website', function (): void {
    Storage::fake('public');

    $response = $this
        ->actingAs(superAdmin())
        ->post(route('blogs.store'), [
            'image' => UploadedFile::fake()->image('blog.jpg'),
            'heading' => 'Blog With Website',
            'description' => 'Some blog description.',
            'client_website' => 'https://example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    $this->assertDatabaseHas('blogs', [
        'heading' => 'Blog With Website',
        'client_website' => 'https://example.com',
    ]);
});

test('admin can update a blog client website', function (): void {
    $blog = Blog::factory()->create(['client_website' => null]);

    $response = $this
        ->actingAs(superAdmin())
        ->put(route('blogs.update', $blog), [
            'heading' => $blog->heading,
            'description' => $blog->description,
            'client_website' => 'https://updated-site.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    expect($blog->refresh()->client_website)->toBe('https://updated-site.com');
});

test('client website must be a valid url', function (): void {
    $response = $this
        ->actingAs(superAdmin())
        ->post(route('blogs.store'), [
            'image' => UploadedFile::fake()->image('blog.jpg'),
            'heading' => 'Blog With Bad Website',
            'description' => 'Some blog description.',
            'client_website' => 'not-a-url',
        ]);

    $response->assertSessionHasErrors('client_website');
});

test('client website button is shown on the frontend blog page', function (): void {
    $blog = Blog::factory()->create(['client_website' => 'https://example.com']);

    $this->get(route('blogs.show_detail', $blog))
        ->assertSuccessful()
        ->assertSee('https://example.com')
        ->assertSee('מעבר לאתר');
});

test('client website button is hidden when the blog has no website', function (): void {
    $blog = Blog::factory()->create(['client_website' => null]);

    $this->get(route('blogs.show_detail', $blog))
        ->assertSuccessful()
        ->assertDontSee('מעבר לאתר');
});
