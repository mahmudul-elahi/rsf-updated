<?php

use App\Models\Blog;
use Livewire\Livewire;

it('links to the other pages of a long list so search engines can reach them', function () {
    Blog::factory()->count(10)->create();

    $this->get(route('blogs.all'))->assertOk()->assertSee('href="'.route('blogs.all').'?page=2"', false);
});

it('gives each page of a list its own canonical address', function () {
    Blog::factory()->count(10)->create();

    $this->get(route('blogs.all', ['page' => 2]))->assertSee('<link rel="canonical" href="'.route('blogs.all').'?page=2">', false);
    $this->get(route('blogs.all', ['q' => 'test']))->assertSee('<link rel="canonical" href="'.route('blogs.all').'">', false);
});

it('returns to the first page and filters when a visitor searches', function () {
    Blog::factory()->count(10)->create();
    Blog::factory()->create(['heading' => 'סיור קולי במוזיאון']);

    Livewire::test('pages::blogs.index')
        ->call('gotoPage', 2)
        ->set('search', 'סיור קולי')
        ->assertSet('paginators.page', 1)
        ->assertSee('סיור קולי במוזיאון')
        ->assertDontSee('?page=2');
});
