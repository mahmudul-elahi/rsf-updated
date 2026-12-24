<?php

use App\Enums\PageSchemaType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string OLD_ABOUT = <<<'HTML'
<h2>עלינו -פתרונות הדרכה וחוויית מבקר</h2><p>בבסיס כל ביקור יש סיפור, אבל כדי שהסיפור יעבור צריך שגם ישמעו אותו.</p><p>אנחנו עוזרים למוזיאונים, מרכזי מבקרים ואתרי תיירות להעביר את הסיפור שלהם בצורה ברורה, אחידה ונגישה לכל &nbsp;מבקר, לקבוצות ולמבקרים בודדים.</p><p>אנחנו מתמקדים בדבר אחד פשוט: לוודא שהמסר מגיע, שכל מבקר שומע, מבין ומתחבר- בין אם הוא חלק מקבוצה ובין אם הוא מבקר לבד.&nbsp;</p><p>בפועל רוב האתרים מתמודדים עם אותן סיטואציות<br>מבקרים שלא מבינים את השפה<br>קבוצות גדולות שלא שומעות את המדריך<br>מבקרים בודדים שלא מקבלים חוויה מספקת<br>סביבות רועשות בפנים ובחוץ<br>וצוות מצומצם שמנסה לנהל הכול במקביל</p><p>אלה לא בעיות של תוכן, אלה בעיות של העברת חוויה.</p><p>החברה הוקמה בשנת 2008, ומאז אנחנו עובדים עם מוזיאונים, מרכזי מבקרים ואתרי תיירות, ומתמודדים יום יום עם האתגרים האמיתיים של הדרכה בשטח, מתוך היכרות של למעלה מ־25 שנה עם תחום המוזיאונים.</p><p>אנחנו לא מתחילים מטכנולוגיה, אנחנו מתחילים מהמציאות בשטח: איך מבקרים נעים במרחב, איך הם צורכים את התוכן ואיפה נוצרים הפערים,</p><p>ורק אז מתאימים את הפתרון הנכון:</p><p>&nbsp;מערכות הדרכה אפליקציות ופתרונות מבוססי סמארטפון&nbsp;</p><p>למבקרים בודדים, או קבוצות&nbsp;</p><p>.או שילוב בין השניים</p><p>המטרה היא לא להוסיף עוד כלי, אלא ליצור חוויה שעובדת לכל סוגי המבקרים</p><p>אבל לא &nbsp;הכל הוא הטכנולוגיה. אנחנו מגיעים מעולם התוכן, עם ניסיון של למעלה מ 30 שנה בהפקת תכנים.<br>ואנחנו מבינים שלא מספיק לשמוע, &nbsp;צריך גם לדעת איך לספר</p><p>השילוב בין תוכן נכון לבין מערכת מתאימה הוא מה שהופך ביקור לחוויה</p><p>המטרה שלנו פשוטה: להבטיח שכל מבקר יכול לעקוב, להבין, ולהישאר מעורב לאורך כל החוויה.</p><p>אנחנו פועלים מישראל ועובדים עם לקוחות בארץ ובעולם</p>
HTML;

    /** The same facts and messages in clear sections, with one account of the company's experience. */
    private const string NEW_ABOUT = <<<'HTML'
<p>בבסיס כל ביקור יש סיפור. כדי שהסיפור יעבור, צריך שגם ישמעו אותו. המטרה שלנו פשוטה: להבטיח שכל מבקר יוכל לעקוב, להבין ולהישאר מעורב לאורך כל החוויה.</p><h2>מי אנחנו ומה אנחנו עושים</h2><p>אנחנו עוזרים למוזיאונים, למרכזי מבקרים ולאתרי תיירות להעביר את הסיפור שלהם בצורה ברורה, אחידה ונגישה, לקבוצות ולמבקרים בודדים.</p><ul><li>מערכות הדרכה קולית</li><li>אפליקציות ופתרונות מבוססי סמארטפון</li><li>הפקת תכנים</li></ul><p>אנחנו פועלים מישראל ועובדים עם לקוחות בארץ ובעולם.</p><h2>הניסיון שלנו</h2><p>החברה הוקמה בשנת 2008, והיא נשענת על ניסיון משולב של יותר מ-30 שנה של המייסדים.</p><p>אנחנו מגיעים מעולם התוכן, ולכן מבינים שלא מספיק לשמוע: צריך גם לדעת איך לספר. השילוב בין תוכן נכון לבין מערכת מתאימה הוא מה שהופך ביקור לחוויה.</p><h2>הגישה שלנו</h2><p><strong>אנחנו לא מתחילים מטכנולוגיה, אנחנו מתחילים מהמציאות בשטח.</strong></p><p>קודם בודקים איך המבקרים נעים במרחב, איך הם צורכים את התוכן ואיפה נוצרים הפערים. רק אז מתאימים את הפתרון הנכון: למבקרים בודדים, לקבוצות או בשילוב בין השניים.</p><h2>האתגרים שאנחנו פותרים</h2><ul><li>מבקרים שלא מבינים את השפה</li><li>קבוצות גדולות שלא שומעות את המדריך</li><li>מבקרים בודדים שלא מקבלים חוויה מספקת</li><li>סביבות רועשות, בפנים ובחוץ</li><li>צוות מצומצם שמנסה לנהל הכול במקביל</li></ul><p>אלה לא בעיות של תוכן, אלה בעיות של העברת חוויה.</p>
HTML;

    private const array FEATURED_PROJECTS = [
        'גן-לאומי-מצדה',
        'ראש-הנקרה',
        'פרויקט-נגישות-מרכז-המבקרים-נמל-קיסריה',
        'סיור-קולי-בקריית-המוזיאונים-פתח-תקווה',
        'מרכז-המבקרים-בנק-ישראל',
        'מדריך-קולי-בית-ויצמן',
    ];

    private const string OWNER_NAME = 'אודי לנדאו';

    private const string OWNER_SLUG = 'אודי-לנדאו';

    /**
     * An About page that was edited since is left alone. The owner profile holds contact details
     * only and stays hidden until RSF adds a biography and publishes it.
     */
    public function up(): void
    {
        $this->replaceAbout(self::OLD_ABOUT, self::NEW_ABOUT);
        DB::table('projects')->whereIn('slug', self::FEATURED_PROJECTS)->update(['is_featured' => true]);

        $settings = DB::table('settings')->pluck('value', 'key');

        if (! str_contains((string) $settings->get('linkedin_url'), 'udilandau') || DB::table('team_members')->exists()) {
            return;
        }

        $ownerId = DB::table('team_members')->insertGetId([
            'name' => self::OWNER_NAME,
            'email' => $settings->get('contact_email'),
            'phone' => $settings->get('contact_phone'),
            'linkedin_url' => $settings->get('linkedin_url'),
            'is_published' => false,
            'has_profile' => true,
            'slug' => self::OWNER_SLUG,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('blogs')->whereNull('author_id')->update(['author_id' => $ownerId]);
    }

    public function down(): void
    {
        $this->replaceAbout(self::NEW_ABOUT, self::OLD_ABOUT);
        DB::table('projects')->whereIn('slug', self::FEATURED_PROJECTS)->update(['is_featured' => false]);
        DB::table('team_members')->where('slug', self::OWNER_SLUG)->delete();
    }

    private function replaceAbout(string $from, string $to): void
    {
        DB::table('pages')
            ->where('schema_type', PageSchemaType::ABOUT->value)
            ->where('content', $from)
            ->update(['content' => $to]);
    }
};
