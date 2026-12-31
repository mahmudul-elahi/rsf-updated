<?php

use App\Enums\PageSchemaType;
use App\Models\Blog;
use App\Models\Page;
use Illuminate\Support\Facades\DB;

/**
 * @return array<string, mixed>
 */
function questionsPageInput(array $overrides = []): array
{
    return [
        'title' => 'שאלות ותשובות',
        'content' => null,
        'schema_type' => PageSchemaType::FAQ->value,
        'faq' => [
            ['group' => 'עלויות', 'question' => 'כמה זה עולה?', 'answer' => 'תלוי בהיקף.'],
            ['group' => 'ציוד', 'question' => 'צריך אינטרנט?', 'answer' => 'לא תמיד.'],
            ['group' => 'עלויות', 'question' => 'כמה זמן זה לוקח?', 'answer' => 'תלוי בפרויקט.'],
            ['group' => 'ציוד', 'question' => null, 'answer' => null],
        ],
        ...$overrides,
    ];
}

it('saves question rows and shows them by topic with one FAQ description', function (): void {
    $this->actingAs(admin())->post(route('pages.store'), questionsPageInput())->assertSessionHasNoErrors();

    $page = Page::sole();
    expect($page->faq)->toHaveCount(3)->and($page->content)->toBe('');

    $html = $this->get(route('pages.show_detail', $page))
        ->assertOk()
        ->assertSeeInOrder(['href="#topic-1">עלויות', 'id="topic-1"', 'כמה זה עולה?', 'כמה זמן זה לוקח?', 'id="topic-2"', 'צריך אינטרנט?'], false)
        ->getContent();

    expect(substr_count($html, '"FAQPage"'))->toBe(1)
        ->and(substr_count($html, '"@type":"Question"'))->toBe(3);

    $this->get(route('pages.edit', $page))->assertOk()->assertSee('value="צריך אינטרנט?"', false);
});

it('keeps the order of rows that were moved in the form', function (): void {
    $page = Page::factory()->create();

    $this->actingAs(admin())->put(route('pages.update', $page), questionsPageInput(['faq' => [
        7 => ['group' => 'א', 'question' => 'ראשונה?', 'answer' => 'כן.'],
        0 => ['group' => 'א', 'question' => 'שנייה?', 'answer' => 'כן.'],
        3 => ['group' => null, 'question' => 'שלישית?', 'answer' => 'כן.'],
    ]]))->assertSessionHasNoErrors();

    expect(array_column($page->fresh()->faq, 'question'))->toBe(['ראשונה?', 'שנייה?', 'שלישית?']);
});

it('removes all rows when the form is saved without any', function (): void {
    $page = Page::factory()->create(['faq' => [['question' => 'שאלה?', 'answer' => 'תשובה.']]]);

    $this->actingAs(admin())->put(route('pages.update', $page), questionsPageInput(['title' => $page->title, 'faq' => '']))->assertSessionHasNoErrors();

    expect($page->fresh()->faq)->toBe([]);
});

it('requires content on other pages and complete question rows', function (): void {
    $this->actingAs(admin())
        ->post(route('pages.store'), questionsPageInput([
            'schema_type' => PageSchemaType::WEB_PAGE->value,
            'faq' => [['question' => 'שאלה?', 'answer' => null]],
        ]))
        ->assertSessionHasErrors(['content', 'faq.0.answer']);

    expect(Page::count())->toBe(0);
});

it('shows questions at the end of an article only when it has them', function (): void {
    $blog = Blog::factory()->create();

    $this->get(route('blogs.show_detail', $blog))->assertOk()->assertDontSee('faq-section', false)->assertDontSee('FAQPage', false);

    $this->actingAs(admin())->put(route('blogs.update', $blog), [
        'heading' => $blog->heading,
        'description' => '<p>גוף המאמר</p>',
        'faq' => [['question' => 'שאלה על המאמר?', 'answer' => 'תשובה.'], ['question' => null, 'answer' => null]],
    ])->assertSessionHasNoErrors();

    $this->get(route('blogs.show_detail', $blog->fresh()))
        ->assertSeeInOrder(['גוף המאמר', 'שאלה על המאמר?', '"@type":"FAQPage"'], false);
    $this->get(route('blogs.edit', $blog))->assertOk()->assertSee('value="שאלה על המאמר?"', false);
});

it('shows questions at the end of a service page only when it has them', function (): void {
    $page = Page::factory()->create(['schema_type' => PageSchemaType::SERVICE]);

    $this->get(route('pages.show_detail', $page))->assertOk()->assertDontSee('faq-section', false)->assertDontSee('FAQPage', false);

    $this->actingAs(admin())->put(route('pages.update', $page), questionsPageInput([
        'title' => $page->title,
        'content' => '<p>גוף הדף</p>',
        'schema_type' => PageSchemaType::SERVICE->value,
        'faq' => [['group' => null, 'question' => 'שאלה על השירות?', 'answer' => 'תשובה.']],
    ]))->assertSessionHasNoErrors();

    $html = $this->get(route('pages.show_detail', $page))
        ->assertOk()
        ->assertSeeInOrder(['גוף הדף', '<h2>שאלות נפוצות</h2>', 'שאלה על השירות?'], false)
        ->getContent();
    expect(substr_count($html, '"@type":"FAQPage"'))->toBe(1);
});

it('moves simple question content to rows and leaves other content alone', function (): void {
    $html = '<h3>כמה עולה פרויקט כזה?</h3><p>תלוי.</p><h3>שאלה חדשה?</h3><p>א&nbsp;</p><p>ב</p><h3>מה זה אודיו גייד?</h3><p>מדריך &quot;קולי&quot;.</p>';
    $linked = '<h3>שאלה?</h3><p>ראו <a href="/contact">כאן</a></p>';
    $simple = Page::factory()->create(['schema_type' => PageSchemaType::FAQ, 'content' => $html]);
    $withLink = Page::factory()->create(['schema_type' => PageSchemaType::FAQ, 'content' => $linked]);
    $migration = require glob(database_path('migrations/*_move_questions_page_content_to_rows.php'))[0];

    $migration->up();

    expect($simple->fresh())
        ->content->toBe('')
        ->faq->toBe([
            ['group' => 'היכרות עם הפתרונות', 'question' => 'מה זה אודיו גייד?', 'answer' => 'מדריך "קולי".'],
            ['group' => 'הקמת פרויקט ועלויות', 'question' => 'כמה עולה פרויקט כזה?', 'answer' => 'תלוי.'],
            ['group' => 'שאלות נוספות', 'question' => 'שאלה חדשה?', 'answer' => "א\n\nב"],
        ])
        ->and($withLink->fresh())->content->toBe($linked)->faq->toBeNull();

    $migration->down();

    expect(DB::table('pages')->where('id', $simple->id)->value('content'))->toContain('<h3>שאלה חדשה?</h3><p>א</p><p>ב</p>');
});
