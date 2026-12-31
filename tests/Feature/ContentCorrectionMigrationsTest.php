<?php

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;

const HEADPHONES_ARTICLE = 'אוזניות-חד-פעמיות-לעסקים-לארגונים-ולאירועים';

function runHeadphonesArticleMigration(): void
{
    (require database_path('migrations/2026_12_31_155806_add_disposable_headphones_article.php'))->up();
}

function runPageQuestionsMigration(): void
{
    (require database_path('migrations/2026_12_31_155808_add_questions_to_service_pages.php'))->up();
}

function runTextCorrectionsMigration(): void
{
    (require database_path('migrations/2026_12_31_155809_correct_texts_and_use_real_headings.php'))->up();
}

it('adds the headphones article of the live site once', function (): void {
    $author = TeamMember::factory()->author()->create(['slug' => 'אודי-לנדאו']);
    $related = Blog::factory()->create(['slug' => 'אוזניות-חד-פעמיות-לכנסים-מוזיאונים-ובתי-חולים-למה-הן-הפכו-לסטנדרט-באירועים']);
    $product = Product::factory()->create(['slug' => 'אוזניות-twist']);

    runHeadphonesArticleMigration();
    runHeadphonesArticleMigration();

    $article = Blog::where('slug', HEADPHONES_ARTICLE)->sole();
    expect($article)
        ->author_id->toBe($author->id)
        ->related_items->toBe(["blog:{$related->id}", "product:{$product->id}"])
        ->tags->toHaveCount(18)
        ->and(public_path($article->image))->toBeFile();
    $this->get(route('blogs.show_detail', $article))->assertOk()->assertSee('<h2>סוגי אוזניות וחיבורים</h2>', false);
});

it('does not add the headphones article to a site without articles', function (): void {
    runHeadphonesArticleMigration();

    expect(Blog::count())->toBe(0);
});

it('moves questions that were typed into a page to its question rows', function (): void {
    $page = Page::factory()->create([
        'faq' => null,
        'content' => '<p>לפני</p><h2>שאלות נפוצות</h2><p><strong>צריך אפליקציה?</strong> לא, רק &quot;QR&quot;.</p><p><strong>כמה שפות יש?</strong> הרבה.</p><h2>אחרי</h2>',
    ]);

    runPageQuestionsMigration();

    expect($page->refresh())
        ->content->toBe('<p>לפני</p><h2>אחרי</h2>')
        ->faq->toBe([
            ['question' => 'צריך אפליקציה?', 'answer' => 'לא, רק "QR".'],
            ['question' => 'כמה שפות יש?', 'answer' => 'הרבה.'],
        ]);
});

it('gives the rental page questions unless it has its own', function (?array $saved, int $count, string $first): void {
    $page = Page::factory()->create(['slug' => 'השכרת-מערכות', 'faq' => $saved]);

    runPageQuestionsMigration();
    runPageQuestionsMigration();

    expect($page->refresh()->faq)->toHaveCount($count)->{0}->question->toBe($first);
})->with([
    'never had any' => [null, 4, 'לאיזו תקופה אפשר לשכור מערכת הדרכה?'],
    'saved without any' => [[], 4, 'לאיזו תקופה אפשר לשכור מערכת הדרכה?'],
    'has its own' => [[['question' => 'שאלה מהניהול?', 'answer' => 'כן.']], 1, 'שאלה מהניהול?'],
]);

it('adds the new sections of the rental page once', function (): void {
    $page = Page::factory()->create([
        'slug' => 'השכרת-מערכות',
        'title' => 'השכרת מערכות',
        'content' => '<h2><strong>השכרת מערכות</strong></h2><ul><li>התאמה מלאה לצרכי האתר: שפות, נגישות וגודל הקבוצות</li></ul>'
            .'<blockquote><p>&nbsp;מחפשים פתרון לטווח קצר? יש לנו פתרון מבוסס סמארטפון שעשוי להתאים בדיוק לכם.&nbsp;</p><p><a href="https://www.rsf-israel.com/contact">צרו קשר</a></p></blockquote>',
    ]);

    runTextCorrectionsMigration();
    runTextCorrectionsMigration();

    $page->refresh();
    expect($page->title)->toBe('השכרת מערכות הדרכה קולית')
        ->and(substr_count($page->content, '<h2>למה לשכור ולא לרכוש?</h2>'))->toBe(1)
        ->and($page->content)
        ->toStartWith('<h2>השכרת מערכות</h2>')
        ->toContain('<blockquote><p>מחפשים פתרון', '<a href="/contact">צרו קשר</a>')
        ->not->toContain('rsf-israel.com');
});

it('turns the bold and plain titles of a text into headings once', function (): void {
    $article = Blog::factory()->create([
        'slug' => 'איך-לבחור-פתרון-תרגום-סימולטני-לאירוע',
        'description' => '<p>קיימים שלושה סוגי פתרונות</p><p><strong>מתי AI עדיף על מתורגמן?</strong></p><p>משפט <strong>מודגש</strong></p>',
    ]);
    $guide = Accessibility::factory()->create([
        'slug' => 'תכנים-נגישים-לאנשים-עם-מוגבלויות-1',
        'description' => '<p>בחירת הפלטפורמה המתאימה להעברת התוכן.</p><p>הפקת תכנים נגישים דורשת מיומנות.</p>',
    ]);

    runTextCorrectionsMigration();
    runTextCorrectionsMigration();

    expect($article->refresh()->description)
        ->toBe('<h2>קיימים שלושה סוגי פתרונות</h2><h2>מתי AI עדיף על מתורגמן?</h2><p>משפט <strong>מודגש</strong></p>')
        ->and($guide->refresh()->description)
        ->toBe('<p>בחירת הפלטפורמה המתאימה להעברת התוכן.</p><h2>איך מפיקים תכנים נגישים?</h2><p>הפקת תכנים נגישים דורשת מיומנות.</p>');
});

it('leaves titles and texts that were changed in the admin alone', function (): void {
    $this->travelTo('2026-01-01 10:00:00');
    $page = Page::factory()->create(['slug' => 'פרטיות', 'title' => 'פרטיות באתר שלנו', 'content' => '<p>נוסח חדש מהניהול.</p>']);
    $this->travelBack();

    runTextCorrectionsMigration();

    expect($page->refresh())
        ->title->toBe('פרטיות באתר שלנו')
        ->content->toBe('<p>נוסח חדש מהניהול.</p>')
        ->updated_at->toDateString()->toBe('2026-01-01');
});

it('removes hard spaces and empty lines without marking the text as updated', function (): void {
    $this->travelTo('2026-01-01 10:00:00');
    $page = Page::factory()->create(['content' => "<p>&nbsp;בניין\u{A0} \u{A0}נגיש&nbsp;</p><p>&nbsp;</p><p><br>שורה<br></p>"]);
    $this->travelBack();

    runTextCorrectionsMigration();

    expect($page->refresh())
        ->content->toBe('<p>בניין נגיש</p><p>שורה</p>')
        ->updated_at->toDateString()->toBe('2026-01-01');
});

it('shows a corrected title at once where the site keeps projects in its cache', function (): void {
    Project::factory()->create(['title' => 'מוזאון היכל שלמה לאמנות יהודית']);
    $this->get(route('blogs.all'))->assertSee('מוזאון היכל שלמה');

    runTextCorrectionsMigration();

    $this->get(route('blogs.all'))->assertSee('מוזיאון היכל שלמה')->assertDontSee('מוזאון היכל שלמה');
});

it('suggests existing articles instead of the deleted one', function (): void {
    $suggested = Blog::factory()->create(['slug' => 'סיור-קולי-לאוסף-אמנות-במלונות-ובמשרדים']);
    $article = Blog::factory()->create(['slug' => 'קריינות-ai-בעברית-מה-עובד-מה-עדיין-לא-ואיך-בודקים-לפני-שמזמינים', 'related_items' => ['blog:999']]);

    runTextCorrectionsMigration();

    expect($article->refresh()->related_items)->toBe(["blog:{$suggested->id}"]);
});
