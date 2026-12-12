<?php

it('renders default meta tags on every page that extends the layout', function () {
    $response = $this->get(route('headsets.index'));

    $response->assertOk();
    $response->assertSee('property="og:site_name"', escape: false);
    $response->assertSee('name="keywords"', escape: false);
    $response->assertSee('name="author"', escape: false);
    $response->assertSee('name="theme-color"', escape: false);
    $response->assertSee('name="robots" content="index, follow"', escape: false);
});

it('renders the robots tag only once on a page with custom meta', function () {
    $response = $this->get(route('headsets.index'));

    $response->assertOk();
    expect(substr_count($response->getContent(), 'name="robots"'))->toBe(1);
});
