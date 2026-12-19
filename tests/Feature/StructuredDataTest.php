<?php

use App\Enums\PageSchemaType;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Support\Collection;

/**
 * @return Collection<string, array<string, mixed>>
 */
function schemaNodes(string $html): Collection
{
    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

    return collect($matches[1])
        ->flatMap(fn (string $json): array => json_decode($json, true, flags: JSON_THROW_ON_ERROR)['@graph'])
        ->keyBy('@type');
}

it('describes the organization and website on every public page', function (string $route): void {
    Setting::create(['key' => 'contact_phone', 'value' => '054-4697447']);
    Setting::create(['key' => 'facebook_url', 'value' => 'https://www.facebook.com/rsf']);
    Setting::create(['key' => 'linkedin_url', 'value' => 'https://www.linkedin.com/in/someone/']);

    $nodes = schemaNodes($this->get(route($route))->assertOk()->getContent());

    expect($nodes['Organization'])
        ->name->toBe('RSF Israel AV')
        ->telephone->toBe('+972544697447')
        ->sameAs->toBe(['https://www.facebook.com/rsf'])
        ->and($nodes['WebSite']['publisher']['@id'])->toBe($nodes['Organization']['@id']);
})->with(['home', 'contact.index', 'translate.index']);

it('gives the organization the city from the settings and the country it serves', function (): void {
    Setting::create(['key' => 'contact_address', 'value' => 'Tel Aviv']);

    $organization = schemaNodes($this->get(route('home'))->assertOk()->getContent())['Organization'];

    expect($organization['address'])->toBe(['@type' => 'PostalAddress', 'addressLocality' => 'Tel Aviv', 'addressCountry' => 'IL'])
        ->and($organization['areaServed']['name'])->toBe('Israel');
});

it('names the company the same way in the title, link preview, and structured data', function (string $route): void {
    Setting::create(['key' => 'site_name', 'value' => 'RSF Test']);
    Setting::create(['key' => 'seo_title', 'value' => 'כותרת לחיפוש']);

    $response = $this->get(route($route))->assertOk()
        ->assertSee('property="og:site_name" content="RSF Test"', false)
        ->assertSee('name="author" content="RSF Test"', false)
        ->assertSee(' | RSF Test</title>', false);

    $nodes = schemaNodes($response->getContent());

    expect($nodes['Organization']['name'])->toBe('RSF Test')
        ->and($nodes['WebSite'])->name->toBe('RSF Test')->not->toHaveKey('alternateName');
})->with(['home', 'contact.index', 'translate.index']);

it('uses the matching type on listing, contact, and landing pages', function (string $route, string $type): void {
    expect(schemaNodes($this->get(route($route))->getContent()))->toHaveKey($type);
})->with([
    ['home', 'WebPage'],
    ['products.all', 'CollectionPage'],
    ['projects.all', 'CollectionPage'],
    ['blogs.all', 'CollectionPage'],
    ['accessibility.index', 'CollectionPage'],
    ['contact.index', 'ContactPage'],
    ['headsets.index', 'WebPage'],
    ['translate.index', 'WebPage'],
]);

it('describes a product without inventing a price and lists its breadcrumbs', function (): void {
    $product = Product::create([
        'image' => 'storage/products/look.png',
        'heading' => 'מיני טבלט </script> "LOOK"',
        'description' => '<p>טאבלט להדרכה.</p>',
        'slug' => 'look',
    ]);

    $nodes = schemaNodes($this->get(route('products.show_detail', $product))->getContent());

    expect($nodes['Product'])
        ->name->toBe($product->heading)
        ->description->toBe('טאבלט להדרכה.')
        ->not->toHaveKey('offers')
        ->and(array_column($nodes['BreadcrumbList']['itemListElement'], 'name'))->toBe(['דף הבית', 'מוצרים', $product->heading]);
});

it('describes articles and projects and credits the company', function (): void {
    $blog = Blog::factory()->create(['meta_description' => 'תיאור המאמר']);
    $project = Project::factory()->create();

    $article = schemaNodes($this->get(route('blogs.show_detail', $blog))->getContent());
    $work = schemaNodes($this->get(route('projects.show_detail', $project))->getContent());

    expect($article['BlogPosting'])
        ->headline->toBe($blog->heading)
        ->description->toBe('תיאור המאמר')
        ->datePublished->toBe($blog->published_at->toIso8601String())
        ->and($article['BlogPosting']['author']['@id'])->toBe($article['Organization']['@id'])
        ->and($work['CreativeWork']['name'])->toBe($project->title);
});

it('builds FAQ data from question headings and their answers', function (): void {
    $page = Page::factory()->create([
        'schema_type' => PageSchemaType::FAQ,
        'content' => '<h2>מבוא</h2><p>פתיחה</p><h3>מה זה אודיו גייד?</h3><p>מדריך קולי&nbsp;למבקרים.</p><ul><li>ידני</li><li>אוטומטי</li></ul><h3>שאלה ללא תשובה?</h3>',
    ]);

    $nodes = schemaNodes($this->get(route('pages.show_detail', $page))->getContent());

    expect($nodes['FAQPage']['mainEntity'])->toBe([[
        '@type' => 'Question',
        'name' => 'מה זה אודיו גייד?',
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'מדריך קולי למבקרים. ידני אוטומטי'],
    ]]);
});

it('uses the type selected for an editable page', function (PageSchemaType $type, string $content, string $node, ?string $mainEntity): void {
    $page = Page::factory()->create(['schema_type' => $type, 'content' => $content]);

    $nodes = schemaNodes($this->get($page->url())->getContent());

    expect($nodes)->toHaveKey($node)
        ->and($nodes[$node]['mainEntity']['@type'] ?? $nodes[$node]['mainEntity']['@id'] ?? null)->toBe($mainEntity === 'organization' ? $nodes['Organization']['@id'] : $mainEntity);
})->with([
    'general' => [PageSchemaType::WEB_PAGE, '<p>טקסט</p>', 'WebPage', null],
    'about' => [PageSchemaType::ABOUT, '<p>טקסט</p>', 'AboutPage', 'organization'],
    'service' => [PageSchemaType::SERVICE, '<p>טקסט</p>', 'WebPage', 'Service'],
    'FAQ without questions' => [PageSchemaType::FAQ, '<p>טקסט</p>', 'WebPage', null],
]);
