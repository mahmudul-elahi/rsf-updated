<?php

use App\Models\Blog;

it('renders default meta tags on every page that extends the layout', function (): void {
    $response = $this->get(route('headsets.index'));

    $response->assertOk();
    $response->assertSee('property="og:site_name"', escape: false);
    $response->assertSee('name="keywords"', escape: false);
    $response->assertSee('name="author"', escape: false);
    $response->assertSee('name="theme-color"', escape: false);
    $response->assertSee('name="robots" content="index, follow"', escape: false);
});

it('renders the robots tag only once on a page with custom meta', function (): void {
    $response = $this->get(route('headsets.index'));

    $response->assertOk();
    expect(substr_count($response->getContent(), 'name="robots"'))->toBe(1);
});

it('adds the company name to a title only while the whole fits in a search result', function (): void {
    $short = Blog::factory()->create(['heading' => 'מאמר קצר', 'meta_title' => null]);
    $long = Blog::factory()->create(['heading' => str_repeat('כותרת ארוכה ', 5), 'meta_title' => null]);

    $this->get(route('blogs.show_detail', $short))->assertSee('<title>מאמר קצר | RSF Israel AV</title>', false);
    $this->get(route('blogs.show_detail', $long))->assertSee('<title>'.trim(str_repeat('כותרת ארוכה ', 5)).'</title>', false);
});
