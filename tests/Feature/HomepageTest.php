<?php

use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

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

it('shows the homepage sections in the agreed order', function (): void {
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

it('saves the homepage texts and shows them with matching FAQ data', function (): void {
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

it('hides lists that were emptied and restores the default of an emptied text', function (): void {
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput([
        'hero_title' => '', 'statistics' => [], 'advantages' => [], 'faq' => [],
    ]));

    $this->get(route('home'))
        ->assertSee(HomepageContent::from([])['hero_title'])
        ->assertDontSee('stats-strip', false)
        ->assertDontSee('faq-section', false)
        ->assertDontSee('FAQPage', false);
});

it('rejects incomplete rows and unknown contact fields', function (): void {
    $this->actingAs(admin())
        ->put(route('homepage.update'), homepageInput([
            'statistics' => [['value' => '5', 'label' => null]],
            'faq' => [['question' => 'שאלה?', 'answer' => null]],
            'contact_fields' => ['phone', 'address'],
        ]))
        ->assertSessionHasErrors(['statistics.0.label', 'faq.0.answer', 'contact_fields.1']);

    expect(Setting::where('key', HomepageContent::SETTING_KEY)->exists())->toBeFalse();
});

it('saves as many reasons and questions as the admin adds, in their order', function (): void {
    $advantages = collect(range(1, 6))->mapWithKeys(fn (int $n): array => [$n * 3 => ['title' => "יתרון $n", 'text' => "הסבר $n"]])->all();
    $faq = collect(range(1, 7))->mapWithKeys(fn (int $n): array => [$n * 2 => ['question' => "שאלה $n?", 'answer' => "תשובה $n"]])->all();

    $this->actingAs(admin())->put(route('homepage.update'), homepageInput(['advantages' => $advantages, 'faq' => $faq]))->assertSessionHasNoErrors();

    $html = $this->get(route('home'))
        ->assertSeeInOrder(['יתרון 1', 'יתרון 6', 'שאלה 1?', 'שאלה 7?'])
        ->assertSee('style="--faq-rows: 7;"', false)
        ->getContent();

    expect(substr_count($html, '<details class="faq-item">'))->toBe(7);

    $this->get(route('homepage.edit'))
        ->assertSee('name="advantages[5][title]"', false)
        ->assertSee('name="faq[6][question]"', false)
        ->assertSee('value="יתרון 6"', false)
        ->assertSee('Add a question');
});

it('refuses more reasons or questions than one form can hold', function (): void {
    $row = ['question' => 'שאלה?', 'answer' => 'תשובה'];

    $this->actingAs(admin())
        ->put(route('homepage.update'), homepageInput(['faq' => array_fill(0, HomepageContent::FAQ_MAX + 1, $row)]))
        ->assertSessionHasErrors('faq');
});

it('keeps guests out of the homepage editor', function (): void {
    $this->put(route('homepage.update'), homepageInput());

    expect(Setting::where('key', HomepageContent::SETTING_KEY)->exists())->toBeFalse();
});

it('shows the saved texts in the admin form', function (): void {
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput());

    $this->get(route('homepage.edit'))->assertOk()->assertSee('value="כותרת חדשה"', false)->assertSee('value="שאלה חדשה?"', false);
});

it('shows an uploaded banner photo and deletes the one it replaces', function (): void {
    Storage::fake('public');
    $this->actingAs(admin());

    $this->get(route('home'))->assertSee("url('".asset(HomepageContent::DEFAULT_HERO_IMAGE)."')", false);

    $this->put(route('homepage.update'), homepageInput(['hero_image' => UploadedFile::fake()->image('first.jpg', 2400, 1200)]))->assertSessionHasNoErrors();
    $first = Setting::where('key', HomepageContent::HERO_IMAGE_SETTING)->value('value');

    $this->put(route('homepage.update'), homepageInput(['hero_image' => UploadedFile::fake()->image('second.jpg', 2400, 1200)]))->assertSessionHasNoErrors();
    $second = Setting::where('key', HomepageContent::HERO_IMAGE_SETTING)->value('value');

    publicDisk()->assertMissing(str_replace('storage/', '', $first));
    publicDisk()->assertExists(str_replace('storage/', '', $second));
    expect(getimagesize(publicDisk()->path(str_replace('storage/', '', $second)))[0])->toBe(HomepageContent::HERO_IMAGE_MAX_SIDE);

    $this->get(route('home'))
        ->assertSee("url('".asset($second)."')", false)
        ->assertSee('<link rel="preload" href="'.asset($second).'" as="image"', false)
        ->assertDontSee(HomepageContent::DEFAULT_HERO_IMAGE);
    $this->get(route('homepage.edit'))->assertSee('data-default-file="'.asset($second).'"', false)->assertSee('remove_hero_image');
});

it('goes back to the original banner photo when asked', function (): void {
    Storage::fake('public');
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput(['hero_image' => UploadedFile::fake()->image('photo.jpg', 1920, 1080)]));
    $uploaded = Setting::where('key', HomepageContent::HERO_IMAGE_SETTING)->value('value');

    $this->put(route('homepage.update'), homepageInput(['remove_hero_image' => '1']))->assertSessionHasNoErrors();

    publicDisk()->assertMissing(str_replace('storage/', '', $uploaded));
    $this->get(route('home'))->assertSee("url('".asset(HomepageContent::DEFAULT_HERO_IMAGE)."')", false);
    $this->get(route('homepage.edit'))->assertDontSee('remove_hero_image');
});

it('keeps the banner photo when only the texts are saved, and refuses files that are not photos', function (): void {
    Storage::fake('public');
    $this->actingAs(admin())->put(route('homepage.update'), homepageInput(['hero_image' => UploadedFile::fake()->image('photo.jpg', 1920, 1080)]));
    $uploaded = Setting::where('key', HomepageContent::HERO_IMAGE_SETTING)->value('value');

    $this->put(route('homepage.update'), homepageInput(['hero_title' => 'כותרת אחרת']))->assertSessionHasNoErrors();
    $this->put(route('homepage.update'), homepageInput(['hero_image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')]))
        ->assertSessionHasErrors('hero_image');

    expect(Setting::where('key', HomepageContent::HERO_IMAGE_SETTING)->value('value'))->toBe($uploaded);
    publicDisk()->assertExists(str_replace('storage/', '', $uploaded));
});

it('shows three projects with full titles and puts the featured ones first', function (): void {
    $title = 'סיור קולי בקריית המוזיאונים פתח תקווה';
    Project::factory()->create(['title' => $title, 'is_featured' => true, 'created_at' => now()->subYear()]);
    Project::factory()->count(3)->sequence(fn ($sequence): array => ['title' => "פרויקט רגיל {$sequence->index}"])->create(['is_featured' => false]);

    $html = $this->get(route('home'))->assertSeeInOrder(['home-projects', $title, 'פרויקט רגיל'], false)->getContent();

    expect(substr_count($html, 'class="home-project swiper-slide"'))->toBe(3)
        ->and($html)->not->toContain('class="event-item"');
});

it('puts the projects given a place on the homepage before all others', function (): void {
    Project::factory()->create(['title' => 'פתח תקווה', 'home_position' => 2]);
    Project::factory()->create(['title' => 'קיסריה', 'home_position' => 1, 'created_at' => now()->subYear()]);
    Project::factory()->create(['title' => 'פרויקט נבחר', 'is_featured' => true]);
    Project::factory()->create(['title' => 'פרויקט רגיל']);

    $this->get(route('home'))->assertSeeInOrder(['home-projects', 'קיסריה', 'פתח תקווה', 'פרויקט נבחר'], false)->assertDontSee('פרויקט רגיל');
});

it('gives a place on the homepage to one project at a time from the admin', function (): void {
    $first = Project::factory()->create(['home_position' => 1]);
    $second = Project::factory()->create(['home_position' => 2]);
    $input = ['title' => $second->title, 'description' => 'תיאור'];
    $this->actingAs(admin());

    $this->put(route('projects.update', $second), [...$input, 'home_position' => '4'])->assertSessionHasErrors('home_position');
    $this->put(route('projects.update', $second), [...$input, 'home_position' => '1'])->assertSessionHasNoErrors();
    expect($first->refresh()->home_position)->toBeNull()->and($second->refresh()->home_position)->toBe(1);

    $this->get(route('projects.edit', $second))->assertOk()->assertSee('<option value="1" selected', false);
    $this->put(route('projects.update', $second), [...$input, 'home_position' => ''])->assertSessionHasNoErrors();
    expect($second->refresh()->home_position)->toBeNull();
});

it('keeps a way to reply in the contact form', function (?array $fields): void {
    $this->actingAs(admin())
        ->put(route('homepage.update'), homepageInput(['contact_fields' => $fields]))
        ->assertSessionHasErrors(['contact_fields' => 'Keep the phone or the email in the contact form, so you can reply.']);
})->with([
    'no fields' => [null],
    'only the site name' => [['company_name']],
]);

it('links to the visitor experience page only when it exists', function (): void {
    $this->get(route('home'))->assertDontSee('item-visitors', false);

    $page = Page::factory()->create(['slug' => 'חוויית-מבקר']);

    $this->get(route('home'))->assertSeeInOrder(['item-visitors', route('pages.show_detail', $page)], false);
});

it('keeps the projects beside the contact form on other pages', function (): void {
    Project::factory()->create(['title' => 'סיור קולי בקריית המוזיאונים פתח תקווה']);

    $this->get(route('blogs.all'))->assertSeeInOrder(['class="event-item"', 'סיור קולי בקריית המוזיאונים פתח תקווה', 'eventContactForm'], false);
});

it('gives the styles and the script a version, so returning visitors never see the site with the old copies in their browser', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('/build/app.css?v=', escape: false)
        ->assertSee('/build/app.js?v=', escape: false);
});

/**
 * Some shared hosts block the PHP function Livewire needs to send its script itself, and the contact form would then stop working.
 */
it('carries livewire inside the built script instead of sending it through PHP', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('window.livewireScriptConfig = ', escape: false)
        ->assertDontSee('data-update-uri', escape: false);
});

it('has a build of the current styles, scripts and livewire version', function (): void {
    foreach (File::json(public_path('build/sources.json')) as $file => $fingerprint) {
        expect(sha1_file(base_path($file)))->toBe($fingerprint, "{$file} changed after the last build. Run: vendor/bin/sail npm run build");
    }
});
