<?php

it('offers the accessibility menu on regular and landing pages', function (string $route): void {
    $this->get(route($route))
        ->assertOk()
        ->assertSee('aria-label="תפריט נגישות"', escape: false)
        ->assertSee('frontend/js/accessibility.js')
        ->assertSee('frontend/css/accessibility.css')
        ->assertSee(route('pages.show_detail', 'הצהרת-נגישות'));
})->with(['home', 'contact.index', 'headsets.index', 'translate.index']);

it('gives every profile and option in the menu a matching setting in the script', function (): void {
    $script = file_get_contents(public_path('frontend/js/accessibility.js'));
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
