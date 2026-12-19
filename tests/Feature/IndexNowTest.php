<?php

use App\Actions\Backend\NotifySearchEngines;
use App\Models\Blog;
use App\Models\Product;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

function onLiveSiteWithIndexNowKey(): void
{
    app()->detectEnvironment(fn (): string => 'production');
    config(['services.indexnow.key' => 'a1b2c3d4e5f6a7b8', 'app.url' => 'https://rsf-israel.com']);
}

beforeEach(function (): void {
    Http::fake([NotifySearchEngines::ENDPOINT => Http::response(status: 200)]);
    $this->withoutDefer();
});

it('tells the search engines about a saved article and the article list in one request', function (): void {
    onLiveSiteWithIndexNowKey();

    $blog = Blog::factory()->create();
    $product = Product::factory()->create();

    Http::assertSentCount(2);
    Http::assertSent(fn (Request $request): bool => $request->url() === NotifySearchEngines::ENDPOINT
        && $request['host'] === 'rsf-israel.com'
        && $request['key'] === 'a1b2c3d4e5f6a7b8'
        && $request['keyLocation'] === route('indexnow.key', ['indexNowKey' => 'a1b2c3d4e5f6a7b8'])
        && $request['urlList'] === [route('blogs.show_detail', $blog), route('blogs.all')]);
    Http::assertSent(fn (Request $request): bool => in_array(route('products.show_detail', $product), $request['urlList'], true));
});

it('tells the search engines when an article is deleted so they drop it', function (): void {
    onLiveSiteWithIndexNowKey();
    $blog = Blog::factory()->create();

    $blog->delete();

    Http::assertSentCount(2);
});

it('sends nothing from a copy that is not the live site or has no key', function (): void {
    Blog::factory()->create();

    app()->detectEnvironment(fn (): string => 'production');
    Blog::factory()->create();

    Http::assertNothingSent();
});

it('keeps saving when the search engines cannot be reached', function (): void {
    onLiveSiteWithIndexNowKey();
    Http::fake([NotifySearchEngines::ENDPOINT => Http::response(status: 500)]);

    expect(Blog::factory()->create()->exists)->toBeTrue();
});

it('serves the key file only for the configured key', function (): void {
    onLiveSiteWithIndexNowKey();

    $this->get('/a1b2c3d4e5f6a7b8.txt')->assertOk()->assertContent('a1b2c3d4e5f6a7b8');
    $this->get('/ffffffffffffffff.txt')->assertNotFound();
});
