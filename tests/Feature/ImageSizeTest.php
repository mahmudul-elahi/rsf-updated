<?php

use App\View\ImageSize;

it('reads the size of images on this site', function (string $source): void {
    expect(ImageSize::attributes($source)->toHtml())->toBe('width="157" height="140"');
})->with([
    'path' => 'frontend/img/logo.png',
    'absolute path' => '/frontend/img/logo.png',
    'full address' => fn (): string => asset('frontend/img/logo.png').'?v=1',
]);

it('gives no size for missing, external, and unsafe sources', function (?string $source): void {
    expect(ImageSize::attributes($source)->toHtml())->toBe('');
})->with([
    'empty' => null,
    'missing file' => 'frontend/img/missing.png',
    'other site' => 'https://example.com/frontend/img/logo.png',
    'outside the public folder' => '../public/frontend/img/logo.png',
    'not an image' => 'robots.txt',
]);

it('adds sizes to editor images that have none', function (): void {
    $html = '<p><img alt="א" src="/frontend/img/logo.png"><img src="/frontend/img/logo.png" width="50"><img src="https://example.com/a.png"></p>';

    expect(ImageSize::addTo($html))
        ->toBe('<p><img alt="א" src="/frontend/img/logo.png" width="157" height="140"><img src="/frontend/img/logo.png" width="50"><img src="https://example.com/a.png"></p>');
});
