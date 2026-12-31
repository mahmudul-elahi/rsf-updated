<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    private const string RENTAL_PAGE = 'השכרת-מערכות';

    /** From what RSF already tells about renting in its articles. */
    private const array RENTAL_QUESTIONS = [
        [
            'question' => 'לאיזו תקופה אפשר לשכור מערכת הדרכה?',
            'answer' => 'ההשכרה מיועדת לפרויקטים לטווח ארוך, של חודשים ומעלה. לאירוע של יום או מספר ימים מתאים יותר פתרון מבוסס סמארטפון, בלי חלוקת ציוד ובלי טעינה.',
        ],
        [
            'question' => 'מה קורה כשהצרכים של האתר משתנים?',
            'answer' => 'אפשר להגדיל או להקטין את מספר המכשירים לפי הצורך, ולעבור לפתרון חדש כשהוא הופך רלוונטי, בלי להיות תקועים עם ציוד שנרכש לפני שנים.',
        ],
        [
            'question' => 'מי מטפל בתחזוקה של ציוד מושכר?',
            'answer' => 'בשכירות האתר לא צריך לנהל את התחזוקה לבד. ברכישה, לעומת זאת, התחזוקה השוטפת, התיקונים וההחלפה של מכשירים תקולים נופלים על האתר.',
        ],
        [
            'question' => 'האם אפשר לקבל גם את התוכן?',
            'answer' => 'כן. לפי הצורך אנחנו מפיקים תכנים למדריכים קוליים ודיגיטליים, ומתאימים את הפתרון לשפות, לנגישות ולגודל הקבוצות באתר.',
        ],
    ];

    /** Questions typed into the text itself: a title, and below it each question in bold with its answer after it. */
    private const string TYPED_QUESTIONS = '~<h2>שאלות נפוצות</h2>((?:<p><strong>[^<]+\?</strong>[^<]+</p>)+)~u';

    /**
     * Every page can show questions below its text now, where visitors can open them one by one and search engines recognise them.
     * A page that already has questions keeps its own.
     */
    public function up(): void
    {
        foreach (DB::table('pages')->get(['id', 'slug', 'content', 'faq']) as $page) {
            if (! empty(json_decode($page->faq ?? '[]', true))) {
                continue;
            }

            if ($page->slug === self::RENTAL_PAGE) {
                $this->update($page->id, self::RENTAL_QUESTIONS, $page->content);
            } elseif (preg_match(self::TYPED_QUESTIONS, $page->content, $section)) {
                $this->update($page->id, $this->questions($section[1]), str_replace($section[0], '', $page->content));
            }
        }
    }

    /**
     * @param  array<int, array{question: string, answer: string}>  $questions
     */
    private function update(int $id, array $questions, string $content): void
    {
        DB::table('pages')->where('id', $id)->update([
            'faq' => json_encode($questions, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'content' => $content,
            'updated_at' => now(),
        ]);
    }

    /**
     * @return array<int, array{question: string, answer: string}>
     */
    private function questions(string $html): array
    {
        preg_match_all('~<strong>([^<]+)</strong>([^<]+)~u', $html, $matches, PREG_SET_ORDER);

        $text = fn (string $html): string => Str::squish(html_entity_decode($html, ENT_QUOTES | ENT_HTML5));

        return array_map(fn (array $match): array => ['question' => $text($match[1]), 'answer' => $text($match[2])], $matches);
    }
};
