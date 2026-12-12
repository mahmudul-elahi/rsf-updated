<?php

it('lists the standalone landing pages in the sitemap', function () {
    $response = $this->get(route('sitemap'));

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/xml');
    $response->assertSee(url('/headsets'), escape: false);
    $response->assertSee(url('/translate'), escape: false);
});
