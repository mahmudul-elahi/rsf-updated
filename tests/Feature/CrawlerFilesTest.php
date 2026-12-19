<?php

use App\Enums\PageSchemaType;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;

it('welcomes search engines and AI crawlers on the live site and keeps them out of private pages', function (): void {
    $this->app->detectEnvironment(fn (): string => 'production');

    $robots = $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->getContent();

    expect($robots)
        ->toContain("User-agent: *\nAllow: /\nDisallow: /admin/")
        ->toContain('User-agent: GPTBot')
        ->toContain('User-agent: ClaudeBot')
        ->toContain('User-agent: PerplexityBot')
        ->toContain('Sitemap: '.route('sitemap'))
        ->and(substr_count($robots, 'Disallow: /admin/'))->toBe(2)
        ->and($robots)->not->toContain('Disallow: /livewire');
});

it('asks every crawler to stay away from a copy that is not the live site', function (): void {
    $this->get('/robots.txt')->assertOk()->assertSeeText("User-agent: *\nDisallow: /", escape: false);
});

it('summarises the company and links its public pages in llms.txt', function (): void {
    Setting::create(['key' => 'site_description', 'value' => '<p>פתרונות הדרכה קולית למוזיאונים</p>']);
    Setting::create(['key' => 'contact_email', 'value' => 'info@example.com']);
    $product = Product::factory()->create(['heading' => 'מדריך קולי [Pro]', 'meta_description' => 'מכשיר הדרכה']);
    $service = Page::factory()->create(['title' => 'השכרת מערכות', 'schema_type' => PageSchemaType::SERVICE]);
    $article = Blog::factory()->create(['heading' => 'מאמר שפורסם']);
    Blog::factory()->draft()->create(['heading' => 'טיוטה']);
    Page::factory()->create(['title' => 'עמוד ישן', 'redirect_to' => 'page:'.$service->id]);

    $text = $this->get('/llms.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')->getContent();

    expect($text)
        ->toStartWith("# RSF Israel AV\n\n> פתרונות הדרכה קולית למוזיאונים")
        ->toContain('- Email: info@example.com')
        ->toContain('- [מדריך קולי (Pro)]('.route('products.show_detail', $product).'): מכשיר הדרכה')
        ->toContain("## שירותים (Services)\n\n- [השכרת מערכות](".route('pages.show_detail', $service).')')
        ->toContain('- [מאמר שפורסם]('.route('blogs.show_detail', $article).')')
        ->not->toContain('טיוטה')
        ->not->toContain('עמוד ישן');
});
