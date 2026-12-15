<?php

use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\View\HomepageContent;

/**
 * @return array<string, mixed>
 */
function homepageInput(array $overrides = []): array
{
    return [
        'hero_title' => 'כותרת חדשה',
        'hero_subtitle' => 'כותרת משנה חדשה',
        'statistics' => [['value' => '40+', 'label' => 'אתרים'], ['value' => null, 'label' => null]],
        'advantages' => [['title' => 'יתרון', 'text' => 'הסבר']],
        'faq' => [['question' => 'שאלה חדשה?', 'answer' => 'תשובה </script> חדשה'], ['question' => null, 'answer' => null]],
        'contact_fields' => ['phone'],
        ...$overrides,
    ];
}

it('shows the homepage sections in the agreed order', function () {
    Setting::create(['key' => 'site_description', 'value' => '<p>משפט הסיכום&nbsp;של החברה</p>']);
    Product::create(['image' => 'storage/p.png', 'heading' => 'נגן TWISTER', 'description' => '<p>נגן</p>', 'slug' => 'twister']);
    $content = HomepageContent::from([]);

    $this->get(route('home'))->assertOk()->assertSeeInOrder([
        $content['hero_title'],
        'stats-strip',
        'class="home-summary">משפט הסיכום של החברה',
        $content['advantages_title'],
        'product-card',
        $content['faq'][0]['question'],
        $content['contact_title'],
        $content['contact_intro'],
        $content['contact_submit'],
    ], false);
});

it('saves the homepage texts and shows them with matching FAQ data', function () {
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput())->assertSessionHasNoErrors();

    $html = $this->get(route('home'))
        ->assertSee('כותרת חדשה')
        ->assertSee('<bdi  dir="ltr" >40+</bdi>', false)
        ->assertSee('תשובה </script> חדשה')
        ->getContent();

    expect(substr_count($html, '<details class="faq-item">'))->toBe(1)
        ->and(substr_count($html, '<div class="stat">'))->toBe(1);

    preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
    $faq = collect($matches[1])->flatMap(fn (string $json): array => json_decode($json, true)['@graph'])->firstWhere('@type', 'FAQPage');

    expect($faq['mainEntity'])->toHaveCount(1)
        ->and($faq['mainEntity'][0])->name->toBe('שאלה חדשה?')->acceptedAnswer->text->toBe('תשובה </script> חדשה');
});

it('hides lists that were emptied and restores the default of an emptied text', function () {
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput([
        'hero_title' => '', 'statistics' => [], 'advantages' => [], 'faq' => [],
    ]));

    $this->get(route('home'))
        ->assertSee(HomepageContent::from([])['hero_title'])
        ->assertDontSee('stats-strip', false)
        ->assertDontSee('faq-section', false)
        ->assertDontSee('FAQPage', false);
});

it('rejects incomplete rows and unknown contact fields', function () {
    $this->actingAs(admin())
        ->put(route('homepage.update'), homepageInput([
            'statistics' => [['value' => '5', 'label' => null]],
            'faq' => [['question' => 'שאלה?', 'answer' => null]],
            'contact_fields' => ['email'],
        ]))
        ->assertSessionHasErrors(['statistics.0.label', 'faq.0.answer', 'contact_fields.0']);

    expect(Setting::where('key', HomepageContent::SETTING_KEY)->exists())->toBeFalse();
});

it('keeps guests out of the homepage editor', function () {
    $this->put(route('homepage.update'), homepageInput());

    expect(Setting::where('key', HomepageContent::SETTING_KEY)->exists())->toBeFalse();
});

it('shows the saved texts in the admin form', function () {
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput());

    $this->get(route('homepage.edit'))->assertOk()->assertSee('value="כותרת חדשה"', false)->assertSee('value="שאלה חדשה?"', false);
});

it('shows three projects with full titles and puts the featured ones first', function () {
    $title = 'סיור קולי בקריית המוזיאונים פתח תקווה';
    Project::factory()->create(['title' => $title, 'is_featured' => true, 'created_at' => now()->subYear()]);
    Project::factory()->count(3)->sequence(fn ($sequence) => ['title' => "פרויקט רגיל {$sequence->index}"])->create(['is_featured' => false]);

    $html = $this->get(route('home'))->assertSeeInOrder(['home-projects', $title, 'פרויקט רגיל'], false)->getContent();

    expect(substr_count($html, 'class="home-project swiper-slide"'))->toBe(3)
        ->and($html)->not->toContain('class="event-item"');
});

it('links to the visitor experience page only when it exists', function () {
    $this->get(route('home'))->assertDontSee('item-visitors', false);

    $page = Page::factory()->create(['slug' => 'חוויית-מבקר']);

    $this->get(route('home'))->assertSeeInOrder(['item-visitors', route('pages.show_detail', $page)], false);
});

it('keeps the projects beside the contact form on other pages', function () {
    Project::factory()->create(['title' => 'סיור קולי בקריית המוזיאונים פתח תקווה']);

    $this->get(route('blogs.all'))->assertSeeInOrder(['class="event-item"', 'סיור קולי בקריית המוזיאונים פתח תקווה', 'eventContactForm'], false);
});
