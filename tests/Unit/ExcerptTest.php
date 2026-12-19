<?php

use App\View\Excerpt;

it('drops a full stop or comma before the ending when the text is cut there', function (string $html): void {
    expect(Excerpt::fromHtml($html, 6))->toBe('Hello...');
})->with(['<p>Hello. World</p>', '<p>Hello, World</p>']);

it('leaves a text that fits unchanged', function (): void {
    expect(Excerpt::fromHtml('<p>Hello.</p><p>World.</p>', 13))->toBe('Hello. World.');
});

it('ends a long text at a whole word', function (): void {
    expect(Excerpt::fromHtml('<p>Audio guides for museums</p>', 15))->toBe('Audio guides...');
});
