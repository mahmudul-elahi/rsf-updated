<?php

use App\Models\Blog;
use App\Models\Project;
use App\Models\Setting;
use Livewire\Livewire;

it('links to the other pages of a long list so search engines can reach them', function (): void {
    Blog::factory()->count(10)->create();

    $this->get(route('blogs.all'))->assertOk()->assertSee('href="'.route('blogs.all').'?page=2"', false);
});

it('gives each page of a list its own canonical address', function (): void {
    Blog::factory()->count(10)->create();

    $this->get(route('blogs.all', ['page' => 2]))->assertSee('<link rel="canonical" href="'.route('blogs.all').'?page=2">', false);
    $this->get(route('blogs.all', ['q' => 'test']))->assertSee('<link rel="canonical" href="'.route('blogs.all').'">', false);
});

it('returns to the first page and filters when a visitor searches', function (): void {
    Blog::factory()->count(10)->create();
    Blog::factory()->create(['heading' => 'סיור קולי במוזיאון']);

    Livewire::test('pages::blogs.index')
        ->call('gotoPage', 2)
        ->set('search', 'סיור קולי')
        ->assertSet('paginators.page', 1)
        ->assertSee('סיור קולי במוזיאון')
        ->assertDontSee('?page=2');
});

it('titles the projects and products pages like their main heading', function (string $route, string $heading): void {
    $this->get(route($route))->assertOk()->assertSee('<title>'.$heading.' |', false)->assertSee('<h1>'.$heading.'</h1>', false);
})->with([
    'projects' => ['projects.all', 'הפרויקטים שלנו'],
    'products' => ['products.all', 'המוצרים שלנו'],
]);

it('introduces the projects and gives each project its own section heading', function (): void {
    Setting::create(['key' => 'projects_intro', 'value' => 'פתיח מההגדרות']);
    Project::factory()->create(['title' => 'אשקלון', 'created_at' => now()->subDay()]);
    Project::factory()->create(['title' => 'ראשון לציון']);

    $this->get(route('projects.all'))
        ->assertOk()
        ->assertSeeInOrder(['הפרויקטים שלנו', 'פתיח מההגדרות', '<h2>ראשון לציון</h2>', '<h2>אשקלון</h2>'], false);
});

it('suggests other projects on a project page instead of beside the contact form', function (): void {
    $project = Project::factory()->create(['title' => 'הפרויקט עצמו', 'created_at' => now()]);
    Project::factory()->create(['title' => 'פרויקט אחר', 'created_at' => now()->subDay()]);

    $html = str($this->get(route('projects.show_detail', $project))->assertOk()->getContent());

    expect($html->between('פרויקטים נוספים', '</section>')->toString())->toContain('פרויקט אחר')->not->toContain('הפרויקט עצמו')
        ->and($html->after('class="event-contact"')->toString())->not->toContain('class="event-item"');
});
