<?php

it('offers the accessibility menu on regular and landing pages', function (string $route, string $stylesheet): void {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('aria-label="תפריט נגישות"', escape: false)
        ->assertSee('/build/app.js?v=', escape: false)
        ->assertSee("/build/{$stylesheet}?v=", escape: false)
        ->assertSee(route('pages.show_detail', 'הצהרת-נגישות'));
})->with([
    ['home', 'app.css'],
    ['contact.index', 'app.css'],
    ['headsets.index', 'app.css'],
    ['translate.index', 'landing.css'],
]);

it('gives every profile and option in the menu a matching setting in the script', function (): void {
    $script = file_get_contents(resource_path('js/accessibility.js'));
    $menu = $this->get(route('home'))->getContent();

    preg_match_all("/choose\('(\w+)'\)/", $menu, $profiles);
    preg_match_all("/toggle\('(\w+)'\)/", $menu, $options);

    expect($profiles[1])->toHaveCount(9)->and($options[1])->toHaveCount(9);

    foreach ($profiles[1] as $profile) {
        expect($script)->toContain($profile.': {');
    }

    foreach ($options[1] as $option) {
        expect($script)->toContain("'{$option}'");
    }
});
