<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\View\ContentSections;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(fn () => Storage::fake('public'));

/**
 * @return array<string, mixed>
 */
function productInput(array $overrides = []): array
{
    return [
        'heading' => 'נגן TWISTER',
        'summary' => 'נגן ואוזניות ביחידה אחת.',
        'description' => '<p>פתיח</p>',
        'image' => UploadedFile::fake()->image('main.png'),
        'gallery' => [UploadedFile::fake()->image('one.png'), UploadedFile::fake()->image('two.png')],
        'faq' => [['question' => 'כמה זמן מחזיקה הסוללה?', 'answer' => 'עד 30 שעות.'], ['question' => null, 'answer' => null]],
        ...$overrides,
    ];
}

it('groups the products in the order of the categories with ungrouped products last', function (): void {
    Product::factory()->create(['heading' => 'ללא קבוצה']);
    Product::factory()->for(ProductCategory::factory()->state(['name' => 'קבוצת שמע', 'sort_order' => 20]), 'category')->create(['heading' => 'אוזניות']);
    Product::factory()->for(ProductCategory::factory()->state(['name' => 'קבוצת מדריכים', 'sort_order' => 10]), 'category')->create(['heading' => 'מדריך']);
    ProductCategory::factory()->create(['name' => 'קבוצה ריקה']);

    Livewire::test('pages::products.index')->assertSeeInOrder([
        'קבוצת מדריכים', 'מדריך',
        'קבוצת שמע', 'אוזניות',
        'פתרונות נוספים', 'ללא קבוצה',
    ])->assertDontSee('קבוצה ריקה');
});

it('shows the introduction and the start of the description on each card', function (): void {
    Setting::create(['key' => 'products_intro', 'value' => 'פתיח מההגדרות']);
    Product::factory()->create(['summary' => 'משפט קצר', 'description' => '<p>תחילת התיאור</p>']);

    $this->get(route('products.all'))
        ->assertOk()
        ->assertSeeInOrder(['המוצרים שלנו', 'פתיח מההגדרות'])
        ->assertSee('תחילת התיאור')
        ->assertDontSee('משפט קצר')
        ->assertSee('למידע נוסף');
});

it('answers questions about choosing a product and lists the products for search engines', function (): void {
    $product = Product::factory()->create(['heading' => 'נגן TWISTER']);

    $html = $this->get(route('products.all'))
        ->assertOk()
        ->assertSeeInOrder(['נגן TWISTER', 'שאלות על בחירת המוצר', 'מתי כדאי לבחור מערכת שמע לקבוצות?'])
        ->getContent();

    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
    $nodes = collect($matches[1])->flatMap(fn (string $json): array => json_decode($json, true)['@graph'])->keyBy('@type');

    expect($nodes['FAQPage']['mainEntity'])->toHaveCount(5)
        ->and($nodes['CollectionPage']['mainEntity']['itemListElement'][0]['item'])->toMatchArray([
            '@type' => 'Product',
            'name' => 'נגן TWISTER',
            'url' => route('products.show_detail', $product),
        ]);
});

it('suggests other products from the same category first', function (): void {
    $category = ProductCategory::factory()->create();
    $product = Product::factory()->for($category, 'category')->create(['heading' => 'המוצר עצמו']);
    Product::factory()->for($category, 'category')->create(['heading' => 'מאותה קבוצה', 'created_at' => now()->subYear()]);
    Product::factory()->count(3)->sequence(fn ($sequence): array => ['heading' => 'אחר '.$sequence->index])->create();

    $html = str($this->get(route('products.show_detail', $product))->assertOk()->getContent())->between('מוצרים נוספים', '</section>');

    expect((string) $html)->toContain('מאותה קבוצה')->not->toContain('המוצר עצמו')
        ->and(substr_count((string) $html, 'class="product-card"'))->toBe(3)
        ->and($html->before('אחר ')->toString())->toContain('מאותה קבוצה');
});

it('splits a description into an introduction and topics', function (string $html, string $intro, array $topics): void {
    expect(ContentSections::from($html))->toBe(['intro' => $intro, 'topics' => $topics]);
})->with([
    'introduction and topics' => ['<p>א</p><h2>ב</h2><p>ג</p><h3>ד</h3><h2>ה</h2>', '<p>א</p>', ['<h2>ב</h2><p>ג</p><h3>ד</h3>', '<h2>ה</h2>']],
    'no introduction' => ['<h2>ב</h2><p>ג</p>', '', ['<h2>ב</h2><p>ג</p>']],
    'no headings' => ['<p>א</p>', '<p>א</p>', []],
    'empty' => ['', '', []],
]);

it('shows topics, gallery images, and questions on the product page', function (): void {
    $product = Product::factory()->create([
        'description' => '<p>פתיח</p><h2>נושא ראשון</h2><p>טקסט</p>',
        'gallery' => ['storage/products/one.png', 'storage/products/two.png'],
        'faq' => [['question' => 'שאלה?', 'answer' => 'תשובה.']],
    ]);

    $html = $this->get(route('products.show_detail', $product))
        ->assertOk()
        ->assertSeeInOrder(['פתיח', 'נושא ראשון', 'products/one.png', 'products/two.png', 'שאלה?', 'תשובה.', '"@type":"FAQPage"'], false)
        ->getContent();

    expect(substr_count($html, 'class="product-topic"'))->toBe(1)
        ->and(substr_count($html, 'class="product-topic-image"'))->toBe(2);
});

it('saves the group, sentence, images, and questions from the admin', function (): void {
    $category = ProductCategory::factory()->create(['name' => 'קבוצת מדריכים']);

    $this->actingAs(admin())->post(route('products.store'), productInput(['product_category_id' => $category->id]))->assertSessionHasNoErrors();

    $product = Product::sole();

    expect($product)
        ->product_category_id->toBe($category->id)
        ->summary->toBe('נגן ואוזניות ביחידה אחת.')
        ->faq->toBe([['question' => 'כמה זמן מחזיקה הסוללה?', 'answer' => 'עד 30 שעות.']])
        ->gallery->toHaveCount(2);

    $this->get(route('products.edit', $product))->assertOk()->assertSee('value="כמה זמן מחזיקה הסוללה?"', false);
    $this->get(route('products.create'))->assertOk()->assertSee('קבוצת מדריכים');
});

it('removes chosen gallery images, keeps the rest, and adds new ones', function (): void {
    Storage::disk('public')->put('products/a.png', 'a');
    Storage::disk('public')->put('products/b.png', 'b');
    Storage::disk('public')->put('products/other.png', 'other');
    $product = Product::factory()->create(['gallery' => ['storage/products/a.png', 'storage/products/b.png']]);

    $this->actingAs(admin())->put(route('products.update', $product), Arr::except(productInput([
        'gallery' => [UploadedFile::fake()->image('new.png')],
        'remove_gallery' => ['storage/products/a.png', 'storage/products/other.png'],
    ]), 'image'))->assertSessionHasNoErrors();

    $gallery = $product->fresh()->gallery;

    expect($gallery)->toHaveCount(2)->and($gallery[0])->toBe('storage/products/b.png');
    publicDisk()
        ->assertMissing('products/a.png')
        ->assertExists(['products/b.png', 'products/other.png', str_replace('storage/', '', $gallery[1])]);
});

it('deletes the gallery files with the product', function (): void {
    Storage::disk('public')->put('products/a.png', 'a');
    $product = Product::factory()->create(['gallery' => ['storage/products/a.png']]);

    $this->actingAs(admin())->delete(route('products.destroy', $product));

    publicDisk()->assertMissing('products/a.png');
});

it('rejects an unknown group, an invalid image, and an incomplete question', function (): void {
    $this->actingAs(admin())->post(route('products.store'), productInput([
        'product_category_id' => 0,
        'gallery' => [UploadedFile::fake()->create('file.pdf', 10, 'application/pdf')],
        'faq' => [['question' => 'שאלה?', 'answer' => null]],
    ]))->assertSessionHasErrors(['product_category_id', 'gallery.0', 'faq.0.answer']);

    expect(Product::count())->toBe(0);
});
