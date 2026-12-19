<?php

use App\Models\Blog;

it('keeps the editor formatting but drops scripts and unsafe links', function (): void {
    $html = <<<'HTML'
        <h2>כותרת משנה</h2>
        <p onclick="steal()">פסקה עם <strong>הדגשה</strong> ו<a href="https://example.com/guide">קישור</a>.</p>
        <ul><li>פריט ראשון</li></ul>
        <figure class="table"><table><tr><td>תא</td></tr></table></figure>
        <script>alert('x')</script>
        <p><a href="javascript:alert(1)">קישור מסוכן</a> <a href="mailto:info@example.com">מייל</a></p>
        <iframe src="https://evil.example"></iframe>
        HTML;

    $rendered = html_entity_decode((string) $this->blade('<x-frontend.rich-content :html="$html" />', ['html' => $html]));

    expect($rendered)
        ->toContain('כותרת משנה')
        ->toContain('<strong>הדגשה</strong>')
        ->toContain('href="https://example.com/guide"')
        ->toContain('<li>פריט ראשון</li>')
        ->toContain('<figure class="table">')
        ->toContain('href="mailto:info@example.com"')
        ->not->toContain('onclick')
        ->not->toContain('<script')
        ->not->toContain('javascript:')
        ->not->toContain('<iframe');
});

it('shows a sanitized article on its page', function (): void {
    $blog = Blog::factory()->create(['description' => '<p>תוכן <strong>מודגש</strong></p><img src="x" onerror="steal()">']);

    $this->get(route('blogs.show_detail', $blog))->assertOk()->assertSee('<strong>מודגש</strong>', false)->assertDontSee('onerror', false);
});
