<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\View\ContactLinkifier;

it('shows the accessibility introduction and solutions before the articles', function (): void {
    Accessibility::create(['heading' => 'מאמר נגישות', 'description' => '<p>תוכן</p>', 'slug' => 'article', 'image' => 'storage/a.png']);

    $this->get(route('accessibility.index'))
        ->assertOk()
        ->assertSeeInOrder(['<h1>פתרונות נגישות', route('contact.index'), 'תיאור קולי', 'התאמות קוגניטיביות', 'מאמר נגישות'], false);
});

it('uses the accessibility texts saved in the settings', function (): void {
    $this->actingAs(admin())->put(route('settings.update'), [
        'accessibility_title' => 'כותרת שמורה',
        'accessibility_intro' => "פסקה ראשונה\r\nפסקה שנייה",
        'accessibility_solutions' => "שם הפתרון: הסבר: עם נקודתיים\r\n\r\nללא הסבר",
    ])->assertSessionHasNoErrors();

    $this->get(route('accessibility.index'))
        ->assertSee('<h1>כותרת שמורה</h1>', false)
        ->assertSeeInOrder(['<p>פסקה ראשונה</p>', '<p>פסקה שנייה</p>', '<h3>שם הפתרון</h3>', '<p>הסבר: עם נקודתיים</p>', '<h3>ללא הסבר</h3>'], false)
        ->assertDontSee('התאמות קוגניטיביות');
});

it('lists articles without their publication date', function (): void {
    $blog = Blog::factory()->create(['created_at' => now()->subMonths(2)]);

    $this->get(route('blogs.all'))
        ->assertOk()
        ->assertSee('לקריאת המאמר')
        ->assertDontSee($blog->created_at->locale('he')->diffForHumans());
});

it('links invitations to the contact page', function (string $html, string $linked): void {
    expect(ContactLinkifier::linkify($html))->toBe(str_replace(
        "[{$linked}]",
        '<a href="'.route('contact.index').'" wire:navigate>'.$linked.'</a>',
        str_replace($linked, "[{$linked}]", $html),
    ));
})->with([
    ['<p>צרו איתנו קשר לפרטים נוספים.</p>', 'צרו איתנו קשר'],
    ['<p>מוזמנים ליצור איתנו קשר לפרטים נוספים.</p>', 'ליצור איתנו קשר'],
    ['<p>פנו אלינו לפרטים</p>', 'פנו אלינו'],
    ['<p>ספרו לנו על הכנס</p>', 'ספרו לנו'],
]);

it('leaves existing links and similar words alone', function (string $html): void {
    expect(ContactLinkifier::linkify($html))->toBe($html);
})->with([
    '<a href="/x"><strong>בואו נדבר</strong></a>',
    '<p>הנקרות נוצרו קשר אחר</p>',
    '<p>כדי ליצור חוויה, ספרו לנו המבקרים</p>',
]);
