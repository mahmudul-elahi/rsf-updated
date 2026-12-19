<?php

use App\Models\Blog;
use App\Models\Product;

it('lists the standalone landing pages in the sitemap', function (): void {
    $response = $this->get(route('sitemap'));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml');
    $response->assertSee(url('/headsets'), escape: false);
    $response->assertSee(url('/translate'), escape: false);
});

it('dates each page by when its content changed, never by the time of the request', function (): void {
    $this->travelTo('2026-05-01 10:00:00');
    $product = Product::factory()->create(['image' => 'storage/products/main.webp']);
    $this->travelTo('2026-06-01 10:00:00');

    $xml = $this->get(route('sitemap'))->assertOk()->getContent();

    expect($xml)
        ->toContain('<loc>'.route('products.show_detail', $product).'</loc>')
        ->toContain('<lastmod>2026-05-01T10:00:00+00:00</lastmod>')
        ->not->toContain('2026-06-01T10:00:00')
        ->toContain('<image:loc>'.asset('storage/products/main.webp').'</image:loc>');
});

it('writes Hebrew addresses percent-encoded, as the sitemap format requires', function (): void {
    $blog = Blog::factory()->create(['slug' => 'מאמר-בעברית']);

    $this->get(route('sitemap'))
        ->assertSee('<loc>'.url('/blogs/'.rawurlencode('מאמר-בעברית')).'</loc>', escape: false)
        ->assertDontSee('/blogs/מאמר-בעברית', escape: false);
});
