<?php

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Models\Client;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\Setting;
use App\Models\TeamMember;
use App\View\SiteSettings;

function aboutPage(): Page
{
    return Page::factory()->create([
        'schema_type' => PageSchemaType::ABOUT,
        'content' => '<p>פתיח</p><h2>הגישה שלנו</h2><p>מתחילים מהשטח</p>',
    ]);
}

it('shows the sections of the About page in order and ends with a contact link', function (): void {
    TeamMember::factory()->create(['name' => 'חברת צוות', 'role' => 'מפיקה', 'sort_order' => 2]);
    TeamMember::factory()->author()->create(['name' => 'בעלים', 'sort_order' => 1, 'slug' => 'owner']);
    TeamMember::factory()->hidden()->create(['name' => 'מוסתר']);
    Project::factory()->create(['title' => 'פרויקט נבחר', 'is_featured' => true]);
    Setting::create(['key' => SiteSettings::CLIENT_LOGOS_SETTING, 'value' => '1']);
    Client::factory()->create(['name' => 'לקוח']);
    Client::factory()->create(['name' => 'שותף', 'type' => ClientType::PARTNER]);

    aboutPage();

    $this->get(route('about'))
        ->assertOk()
        ->assertSeeInOrder([
            'פתיח', 'הגישה שלנו', 'הצוות שלנו', 'בעלים', route('authors.show', 'owner'), 'חברת צוות', 'מפיקה',
            'פרויקטים נבחרים', 'פרויקט נבחר', 'alt="לקוח"', 'שותפים ומותגים', 'alt="שותף"', 'about-cta', route('contact.index'),
        ], false)
        ->assertDontSee('מוסתר');

    $this->get(route('home'))->assertSee('alt="לקוח"', false)->assertDontSee('alt="שותף"', false);
});

it('hides the About sections that have no content yet', function (): void {
    Project::factory()->create(['is_featured' => false]);

    aboutPage();

    $this->get(route('about'))
        ->assertOk()
        ->assertDontSee('הצוות שלנו')
        ->assertDontSee('פרויקטים נבחרים')
        ->assertDontSee('client-logos', false);
});

it('saves the selected projects from the admin', function (): void {
    $project = Project::factory()->create();
    $input = ['title' => $project->title, 'description' => 'תיאור'];

    $this->actingAs(admin())->put(route('projects.update', $project), [...$input, 'is_featured' => '1'])->assertSessionHasNoErrors();
    expect($project->fresh()->is_featured)->toBeTrue();

    $this->put(route('projects.update', $project), [...$input, 'is_featured' => '0']);
    expect($project->fresh()->is_featured)->toBeFalse();
});

it('shows the About page at /about and moves its old address there', function (): void {
    $about = aboutPage();

    $this->get('/about')->assertOk()->assertSee('<link rel="canonical" href="'.url('/about').'">', false);
    $this->get(route('pages.show_detail', $about))->assertRedirect(route('about'))->assertStatus(301);
});

it('has nothing at /about until there is an About page', function (): void {
    $this->get('/about')->assertNotFound();
});

it('links the About page at /about from the menus, the sitemap and llms.txt', function (): void {
    $about = aboutPage();
    Menu::create(['name' => 'אודות', 'type' => 'page', 'type_id' => $about->id, 'show_in_footer' => true]);

    $this->get(route('contact.index'))->assertSee('href="'.route('about').'"', false)->assertDontSee(route('pages.show_detail', $about), false);
    $this->get(route('sitemap'))->assertSee(route('about'), false)->assertDontSee(route('pages.show_detail', $about), false);
    $this->get(route('llms'))->assertSee(route('about'), false);
});

it('turns custom menu links to the old About address into links to the page', function (): void {
    $about = Page::factory()->create(['schema_type' => PageSchemaType::ABOUT, 'slug' => 'אודות']);
    $custom = Menu::create(['name' => 'אודות', 'url' => '/pages/'.rawurlencode('אודות'), 'type' => 'custom']);
    $other = Menu::create(['name' => 'פרטיות', 'url' => '/pages/פרטיות', 'type' => 'custom']);

    (require collect(glob(database_path('migrations/*_link_menu_items_to_the_about_page.php')))->sole())->up();

    expect($custom->fresh()->url)->toBe(route('about'))
        ->and($other->fresh()->url)->toBe('/pages/פרטיות');
});
