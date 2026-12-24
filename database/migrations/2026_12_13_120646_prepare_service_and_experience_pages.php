<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string EXPERIENCE_SLUG = 'חוויית-מבקר';

    private const string UPGRADE_SLUG = 'שדרוג-חוויה';

    private const string OLD_TITLE = 'חוויית מבקר';

    private const string NEW_TITLE = 'למה כדאי לשדרג את חוויית המבקר?';

    private const string OLD_EXPERIENCE = <<<'HTML'
<h2>חווית מבקר ברורה, נגישה ורב-לשונית</h2><h3>&nbsp;</h3><p>&nbsp;</p><h3><strong>כשמבקרים לא שומעים – הם פשוט מתנתקים</strong></h3><p>אנחנו מספקים פתרונות שמע, תרגום ומולטימדיה למוזיאונים, אתרי תיירות, מרכזי מבקרים וכנסים – שמאפשרים לכל מבקר להבין, להתחבר ולחוות את המקום בצורה אישית ובשפה שלו.</p><h3>&nbsp;</h3><h3><strong>למה זה קורה שוב ושוב</strong></h3><p>במקרים רבים חוויית הביקור נפגעת. מבקרים לא תמיד שומעים, לא תמיד מבינים ולא תמיד מתחברים למה שקורה במקום. קבוצות גדולות, רעש, שפות שונות או תנאי שטח מורכבים יוצרים פער בין התוכן לבין החוויה בפועל.</p><h3>&nbsp;</h3><h3><strong>איך פותרים את זה בפועל</strong></h3><p>המערכות שלנו מביאות את התוכן ישירות למבקר – בזמן, במקום ובשפה שלו. זה כולל מערכות הדרכה קולית, תרגום רב-לשוני בזמן אמת או מוקלט, סיורים מבוססי סמארטפון ושילוב מולטימדיה עם תצוגות ומיצגים.</p><h3>&nbsp;</h3><h3><strong>מה משתנה ברגע שזה עובד נכון</strong></h3><p>יותר מבקרים שמבינים את התוכן, יותר מעורבות וחיבור, התאמה לקהלים בינלאומיים וחוויה אחידה גם בקבוצות גדולות.</p><h3>&nbsp;</h3><h3><strong>זה לא ניסוי – זה ניסיון של שנים</strong></h3><p>עם ניסיון של מעל 25 שנה בפרויקטים ברחבי הארץ – מוזיאונים, אתרי מורשת, מרכזי מבקרים וכנסים – אנחנו יודעים להתאים את הפתרון לאופי המקום ולקהל היעד.</p><h3>&nbsp;</h3><h3><strong>רוצים לראות איך זה נראה אצלכם</strong></h3><p>אם אתם רוצים לשפר את חוויית המבקר ולהנגיש את התוכן לקהלים רחבים יותר, נשמח לבחון יחד איך זה יכול לעבוד אצלכם.</p>
HTML;

    /** The points of both experience pages, without the repetition. */
    private const string NEW_EXPERIENCE = <<<'HTML'
<h2>כשמבקרים לא שומעים, הם פשוט מתנתקים</h2><p>במוזיאונים, באתרי מורשת ובמרכזי מבקרים התצוגה לבדה לא תמיד מספיקה. קבוצות גדולות, רעש, עומס מידע ושפות שונות יוצרים פער בין מה שרוצים להעביר לבין מה שהמבקר חווה בפועל.</p><h2>איך פותרים את זה</h2><p>המערכות שלנו מביאות את התוכן ישירות למבקר: בזמן, במקום ובשפה שלו, בסיור עצמאי ובקבוצות.</p><ul><li>מערכות הדרכה קולית</li><li>סיורים מבוססי סמארטפון, ללא צורך בהתקנת אפליקציה</li><li>תרגום רב-לשוני, בזמן אמת או מוקלט</li><li>שילוב תוכן, קריינות ומולטימדיה, בסנכרון עם תצוגות ומיצגים</li></ul><h2>מה משתנה כשזה עובד נכון</h2><ul><li>יותר מבקרים מבינים את התוכן ומתחברים לסיפור</li><li>יותר זמן שהייה ומעורבות</li><li>התאמה לקהלים מגוונים ובינלאומיים</li><li>חוויה אחידה גם בקבוצות גדולות ובתנאים מורכבים</li></ul><h2>זה לא ניסוי, זה ניסיון של שנים</h2><p>עבדנו בפרויקטים ברחבי הארץ, במוזיאונים, באתרי מורשת, במרכזי מבקרים ובכנסים. אנחנו יודעים להתאים את הפתרון לאופי המקום ולקהל היעד.</p><h2>רוצים לראות איך זה נראה אצלכם?</h2><p>אם אתם רוצים לשפר את חוויית המבקר ולהנגיש את התוכן לקהלים רחבים יותר, נשמח לבחון יחד איך זה יכול לעבוד באתר שלכם.</p>
HTML;

    private const array MENU_NAMES = ['חוויה', 'חוויית מבקר', 'שדרוג חוויה'];

    /**
     * Draft choice of products and articles beside each page, by page slug.
     *
     * @var array<string, array<int, array{0: string, 1: string}>>
     */
    private const array RELATED = [
        'השכרת-מערכות' => [['product', 'מדריך-קולי-style'], ['product', 'מדריך-קולי-trend'], ['product', 'נגן-twister']],
        'הדרכה-קולית' => [['product', 'מדריך-קולי-trend'], ['product', 'מיני-טבלט-look'], ['product', 'נגן-twister'], ['product', 'אפליקציית-סמארטפון']],
        'פתרונות-הדרכה-קולית-לאתרי-מורשת' => [['product', 'נגן-twister'], ['product', 'מדריך-קולי-trend'], ['product', 'אפליקציית-סמארטפון']],
        'תרגום-סימולטני-באמצעות-ai-לכנסים-ואירועים' => [['blog', 'תרגום-סימולטני-באמצעות-ai-לכנסים-ואירועים-שאלות-ותשובות'], ['blog', 'כמה-עולה-תרגום-סימולטני-לכנס-או-אירוע'], ['blog', 'אוזניות-חד-פעמיות-לכנסים-מוזיאונים-ובתי-חולים-למה-הן-הפכו-לסטנדרט-באירועים']],
        'עלות-הדרכה-קולית' => [['blog', 'רק-רציתי-לדעת-כמה-עולה-מדריך-קולי'], ['blog', 'לקנות-או-לשכור-מערכת-הדרכה-קולית-למוזיאון'], ['product', 'מדריך-קולי-trend']],
        self::EXPERIENCE_SLUG => [['product', 'נגן-twister'], ['product', 'אפליקציית-סמארטפון'], ['product', 'מיני-טבלט-look']],
    ];

    /**
     * Headings, lists, and punctuation only. Each pair is [old, new].
     *
     * @var array<string, array<int, array{0: string, 1: string}>>
     */
    private const array CORRECTIONS = [
        'השכרת-מערכות' => [
            ['<p><strong>מה כולל השירות?</strong></p><p>השכרת ציוד הדרכה קולית ומולטימדיה- למבקרים בודדים ולקבוצות.&nbsp;</p><p>מדריכים קוליים לבודדים וקבוצות</p><p>שילוב הדרכה מוקלטת והדרכת קבוצות חיה באותה מערכת.&nbsp;</p><p>הפקת תכנים למדריכים קוליים ודיגיטליים- לפי הצורך.</p><p>&nbsp;התאמה מלאה לצרכי האתר -שפות, נגישות, גודל קבוצות.</p>', '<h2>מה כולל השירות?</h2><ul><li>השכרת ציוד הדרכה קולית ומולטימדיה, למבקרים בודדים ולקבוצות</li><li>מדריכים קוליים לבודדים ולקבוצות</li><li>שילוב הדרכה מוקלטת והדרכת קבוצות חיה באותה מערכת</li><li>הפקת תכנים למדריכים קוליים ודיגיטליים, לפי הצורך</li><li>התאמה מלאה לצרכי האתר: שפות, נגישות וגודל הקבוצות</li></ul>'],
        ],
        'הדרכה-קולית' => [
            ['<p>איך מבטיחים שכל מבקר באמת שומע, מבין ומתחבר לסיפור&nbsp;</p><p>איך מבטיחים שכל מבקר באמת שומע, מבין ומתחבר לסיפור?</p>', '<p>איך מבטיחים שכל מבקר באמת שומע, מבין ומתחבר לסיפור?</p>'],
            ['שיתאים בדיוק לצרכים שלכם..</p>', 'שיתאים בדיוק לצרכים שלכם.</p>'],
        ],
        'עלות-הדרכה-קולית' => [
            ['<h4><strong>מה משפיע על המחיר?</strong></h4>', '<h2>מה משפיע על המחיר?</h2>'],
            ['<h4><strong>סדרי גודל (להמחשה בלבד)</strong></h4>', '<h2>סדרי גודל (להמחשה בלבד)</h2>'],
            ['<h4><strong>איך לבחור את הפתרון הנכון?</strong></h4>', '<h2>איך לבחור את הפתרון הנכון?</h2>'],
            ['<h4><strong>חשוב לדעת</strong></h4>', '<h2>חשוב לדעת</h2>'],
            ['<h4><strong>רוצים להבין מה מתאים לכם?</strong></h4>', '<h2>רוצים להבין מה מתאים לכם?</h2>'],
            ['<h4><strong>סוג הפתרון</strong></h4>', '<h3>סוג הפתרון</h3>'],
            ['<h4><strong>היקף הפרויקט</strong></h4>', '<h3>היקף הפרויקט</h3>'],
            ['<h4><strong>תוכן והפקה</strong></h4>', '<h3>תוכן והפקה</h3>'],
            ['<h4><strong>שפות ונגישות</strong></h4>', '<h3>שפות ונגישות</h3>'],
            ['<h4><strong>תשתיות וציוד נלווה</strong></h4>', '<h3>תשתיות וציוד נלווה</h3>'],
            ['<h4><strong>פרויקט קטן</strong></h4>', '<h3>פרויקט קטן</h3>'],
            ['<h4><strong>פרויקט בינוני</strong></h4>', '<h3>פרויקט בינוני</h3>'],
            ['<h4><strong>פרויקט רחב</strong></h4>', '<h3>פרויקט רחב</h3>'],
        ],
    ];

    public function up(): void
    {
        $this->correctContent(0, 1);

        foreach (self::RELATED as $slug => $items) {
            $keys = collect($items)->map(function (array $item): ?string {
                [$type, $slug] = $item;
                $id = DB::table($type.'s')->where('slug', $slug)->value('id');

                return $id ? "{$type}:{$id}" : null;
            })->filter()->values();

            DB::table('pages')->where('slug', $slug)->update([
                'related_items' => $keys->toJson(),
                'show_contact' => true,
            ]);
        }

        $combined = DB::table('pages')
            ->where('slug', self::EXPERIENCE_SLUG)
            ->where('content', self::OLD_EXPERIENCE)
            ->update(['title' => self::NEW_TITLE, 'content' => self::NEW_EXPERIENCE]);

        if ($combined) {
            $id = DB::table('pages')->where('slug', self::EXPERIENCE_SLUG)->value('id');
            DB::table('pages')->where('slug', self::UPGRADE_SLUG)->update(['redirect_to' => "page:{$id}"]);
        }

        DB::table('menus')->whereIn('name', self::MENU_NAMES)->update(['show_in_header' => false]);
        DB::table('menus')->where('name', self::OLD_TITLE)->update(['show_in_footer' => true]);
        $this->forgetCache();
    }

    public function down(): void
    {
        $this->correctContent(1, 0);

        DB::table('pages')
            ->where('slug', self::EXPERIENCE_SLUG)
            ->where('content', self::NEW_EXPERIENCE)
            ->update(['title' => self::OLD_TITLE, 'content' => self::OLD_EXPERIENCE]);
        DB::table('pages')->where('slug', self::UPGRADE_SLUG)->update(['redirect_to' => null]);
        DB::table('pages')->whereIn('slug', array_keys(self::RELATED))->update(['related_items' => null, 'show_contact' => false]);
        DB::table('menus')->whereIn('name', self::MENU_NAMES)->update(['show_in_header' => true]);
        DB::table('menus')->where('name', self::OLD_TITLE)->update(['show_in_footer' => false]);
        $this->forgetCache();
    }

    private function correctContent(int $from, int $to): void
    {
        foreach (self::CORRECTIONS as $slug => $pairs) {
            $content = DB::table('pages')->where('slug', $slug)->value('content');

            if ($content === null) {
                continue;
            }

            foreach ($pairs as $pair) {
                $content = str_replace($pair[$from], $pair[$to], $content);
            }

            DB::table('pages')->where('slug', $slug)->update(['content' => $content]);
        }
    }

    private function forgetCache(): void
    {
        foreach (['frontend_menus', 'frontend_footer_menus', 'frontend_pages'] as $key) {
            Cache::forget($key);
        }
    }
};
