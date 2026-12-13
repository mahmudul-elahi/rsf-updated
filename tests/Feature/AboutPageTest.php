<?php

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Models\Client;
use App\Models\Page;
use App\Models\Project;
use App\Models\TeamMember;

function aboutPage(): Page
{
    return Page::factory()->create([
        'schema_type' => PageSchemaType::ABOUT,
        'content' => '<p>פתיח</p><h2>הגישה שלנו</h2><p>מתחילים מהשטח</p>',
    ]);
}

it('shows the sections of the About page in order and ends with a contact link', function () {
    TeamMember::factory()->create(['name' => 'חברת צוות', 'role' => 'מפיקה', 'sort_order' => 2]);
    TeamMember::factory()->author()->create(['name' => 'בעלים', 'sort_order' => 1, 'slug' => 'owner']);
    TeamMember::factory()->hidden()->create(['name' => 'מוסתר']);
    Project::factory()->create(['title' => 'פרויקט נבחר', 'is_featured' => true]);
    Client::factory()->create(['name' => 'לקוח']);
    Client::factory()->create(['name' => 'שותף', 'type' => ClientType::PARTNER]);

    $this->get(route('pages.show_detail', aboutPage()))
        ->assertOk()
        ->assertSeeInOrder([
            'פתיח', 'הגישה שלנו', 'הצוות שלנו', 'בעלים', route('authors.show', 'owner'), 'חברת צוות', 'מפיקה',
            'פרויקטים נבחרים', 'פרויקט נבחר', 'alt="לקוח"', 'שותפים ומותגים', 'alt="שותף"', 'about-cta', route('contact.index'),
        ], false)
        ->assertDontSee('מוסתר');

    $this->get(route('home'))->assertSee('alt="לקוח"', false)->assertDontSee('alt="שותף"', false);
});

it('hides the About sections that have no content yet', function () {
    Project::factory()->create(['is_featured' => false]);

    $this->get(route('pages.show_detail', aboutPage()))
        ->assertOk()
        ->assertDontSee('הצוות שלנו')
        ->assertDontSee('פרויקטים נבחרים')
        ->assertDontSee('client-logos', false);
});

it('saves the selected projects from the admin', function () {
    $project = Project::factory()->create();
    $input = ['title' => $project->title, 'description' => 'תיאור'];

    $this->actingAs(admin())->put(route('projects.update', $project), [...$input, 'is_featured' => '1'])->assertSessionHasNoErrors();
    expect($project->fresh()->is_featured)->toBeTrue();

    $this->put(route('projects.update', $project), [...$input, 'is_featured' => '0']);
    expect($project->fresh()->is_featured)->toBeFalse();
});
