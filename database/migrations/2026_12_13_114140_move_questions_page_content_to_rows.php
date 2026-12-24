<?php

use App\Enums\PageSchemaType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Topics in display order with the questions that belong to them.
     *
     * @var array<string, array<int, string>>
     */
    private const array GROUPS = [
        'היכרות עם הפתרונות' => [
            'מה זה אודיו גייד?',
            'איך פועל מדריך קולי?',
            'מה ההבדל בין מדריך קולי למדריך מולטימדיה?',
            'מה ההבדל בין מערכת הדרכה לקבוצות למערכת הדרכה לבודדים?',
            'מה ההבדל בין אפליקציית הדרכה לקבוצות לבין אפליקציה למבקרים בודדים?',
        ],
        'התאמה לאתר ולקהל' => [
            'איך יודעים איזה פתרון מתאים לאתר שלי?',
            'למי מתאימים מדריכים קוליים ומדריכי מולטימדיה?',
            'לאילו סוגי אתרים הפתרונות מתאימים?',
            'האם הפתרונות מתאימים גם לאתרים קטנים?',
            'האם המערכות מתאימות גם לסביבות רועשות?',
            'האם הפתרון מתאים גם לביקור עצמאי ללא מדריך?',
        ],
        'שפות, תוכן ונגישות' => [
            'האם אפשר להציע תוכן בכמה שפות?',
            'איך מתמודדים עם קהל שמגיע ממדינות ושפות שונות?',
            'האם אפשר לשלב גם נגישות?',
            'האם אפשר לעדכן את התוכן בהמשך?',
        ],
        'טכנולוגיה וציוד' => [
            'האם סיור מולטימדיה באמצעות סמארטפון מחייב הורדת אפליקציה?',
            'האם צריך חיבור לאינטרנט?',
            'האם אפשר לשלב גם מכשירים וגם סמארטפון?',
            'איך שומרים על היגיינה כשהמכשירים עוברים ממבקר למבקר?',
        ],
        'הקמת פרויקט ועלויות' => [
            'מה צריך לבדוק לפני שמקימים פרויקט של מדריך קולי או מדריך מולטימדיה?',
            'מה נדרש כדי להקים פרויקט הדרכה קולית מוצלח?',
            'כמה זמן לוקח להקים פרויקט?',
            'האם אפשר להתחיל בפתרון אחד ולהתרחב בהמשך?',
            'כמה עולה פרויקט כזה?',
        ],
    ];

    private const string OTHER_GROUP = 'שאלות נוספות';

    /**
     * Spelling and agreement only.
     *
     * @var array<string, string>
     */
    private const array CORRECTIONS = [
        'לקבוצות למערכות הדרכה לבודדים?' => 'לקבוצות למערכת הדרכה לבודדים?',
        'מכשירים למבקרים בודדים מתאימה לביקור עצמאי' => 'מכשירים למבקרים בודדים מתאימים לביקור עצמאי',
        'אפליקיציית למבקרים בודדים' => 'אפליקציה למבקרים בודדים',
        'באמצעות הסמרטפון' => 'באמצעות הסמארטפון',
        'בתחומי שמע, ראייה וקוגניטיבי' => 'בתחומי השמיעה, הראייה והקוגניציה',
    ];

    public function up(): void
    {
        $pages = DB::table('pages')->where('schema_type', PageSchemaType::FAQ->value)->whereNull('faq')->get(['id', 'content']);

        foreach ($pages as $page) {
            $rows = $this->rows($page->content);

            if ($rows !== []) {
                DB::table('pages')->where('id', $page->id)->update([
                    'faq' => json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'content' => '',
                ]);
            }
        }
    }

    /**
     * The questions return to the editor content, keeping the corrected spelling and new order.
     */
    public function down(): void
    {
        foreach (DB::table('pages')->whereNotNull('faq')->get(['id', 'content', 'faq']) as $page) {
            /** @var array<int, array{question: string, answer: string}> $rows */
            $rows = json_decode($page->faq, true);
            $html = collect($rows)->map(fn (array $row): string => '<h3>'.e($row['question']).'</h3>'
                .collect(explode("\n\n", $row['answer']))->map(fn (string $paragraph): string => '<p>'.e($paragraph).'</p>')->implode(''))->implode('');

            DB::table('pages')->where('id', $page->id)->update(['content' => $page->content.$html, 'faq' => null]);
        }
    }

    /**
     * Content that is anything other than question headings followed by plain paragraphs is
     * left untouched, so links, lists, and images are never lost.
     *
     * @return array<int, array{group: string, question: string, answer: string}>
     */
    private function rows(string $html): array
    {
        $text = fn (string $value): string => strtr(Str::squish(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5)), self::CORRECTIONS);
        $html = trim(str_replace('&nbsp;', ' ', $html));

        if (! preg_match('~^(?:<h([2-6])>[^<]+\?\s*</h\1>\s*(?:<p>[^<]+</p>\s*)+)+$~u', $html)) {
            return [];
        }

        preg_match_all('~<h[2-6]>([^<]+)</h[2-6]>\s*((?:<p>[^<]+</p>\s*)+)~u', $html, $matches, PREG_SET_ORDER);
        $order = array_merge(...array_values(self::GROUPS));

        return collect($matches)
            ->map(function (array $match) use ($text): array {
                preg_match_all('~<p>([^<]+)</p>~u', $match[2], $paragraphs);
                $question = $text($match[1]);

                return [
                    'group' => collect(self::GROUPS)->search(fn (array $questions): bool => in_array($question, $questions, true)) ?: self::OTHER_GROUP,
                    'question' => $question,
                    'answer' => implode("\n\n", array_filter(array_map($text, $paragraphs[1]))),
                ];
            })
            ->sortBy(fn (array $row): int => ($position = array_search($row['question'], $order, true)) === false ? PHP_INT_MAX : $position)
            ->values()
            ->all();
    }
};
