<?php

namespace App\View;

/**
 * Homepage texts edited under Admin > Homepage. Anything not saved yet uses the draft below.
 */
class HomepageContent
{
    public const SETTING_KEY = 'homepage';

    public const STATISTICS_COUNT = 5;

    /** The admin adds and removes reasons and questions freely; these only stop a single form from growing without end. */
    public const ADVANTAGES_MAX = 30;

    public const FAQ_MAX = 50;

    /** The setting holding the banner photo uploaded under Admin > Homepage, as a path under public/. */
    public const HERO_IMAGE_SETTING = 'hero_image';

    public const DEFAULT_HERO_IMAGE = 'frontend/img/hero-bg.webp';

    /** The banner fills the screen's width, so its photo is kept larger than other uploads. */
    public const HERO_IMAGE_MAX_SIDE = 1920;

    /** Contact form fields that can be switched off; the name is always asked. */
    public const OPTIONAL_CONTACT_FIELDS = ['phone', 'company_name', 'email', 'details'];

    /** At least one of these stays on, so there is a way to reply. */
    public const REPLY_CONTACT_FIELDS = ['phone', 'email'];

    private const array DRAFT = [
        'hero_title' => 'כל מבקר שומע, מבין ומתחבר לסיפור שלכם',
        'hero_subtitle' => 'הדרכה קולית, אפליקציות והפקת תוכן למוזיאונים, לאתרי תיירות ולמרכזי מבקרים. גם כשהקבוצה גדולה, הסביבה רועשת והמבקרים דוברים שפות שונות.',
        'consultation_label' => 'לתיאום ייעוץ חינם',
        'solutions_label' => 'הפתרונות שלנו',
        'statistics' => [
            ['value' => '2008', 'label' => 'שנת הקמה'],
            ['value' => '30+', 'label' => 'שנות ניסיון של המייסדים'],
            ['value' => '20+', 'label' => 'שפות'],
            ['value' => 'אלפי', 'label' => 'שעות תוכן'],
            ['value' => 'מיליוני', 'label' => 'מבקרים'],
        ],
        'clients_title' => 'בין לקוחותינו',
        'summary' => null,
        'advantages_title' => 'למה לעבוד איתנו?',
        'advantages' => [
            ['title' => 'מתחילים מהמציאות בשטח', 'text' => 'לפני שבוחרים טכנולוגיה, בודקים איך המבקרים נעים במרחב, איך הם צורכים את התוכן ואיפה נוצרים הפערים.'],
            ['title' => 'תוכן וטכנולוגיה יחד', 'text' => 'לא מספיק לשמוע, צריך גם לדעת איך לספר. אנחנו מפיקים את התוכן ומתאימים לו את המערכת הנכונה.'],
            ['title' => 'לקבוצות ולמבקרים בודדים', 'text' => 'מכשירי הדרכה, מערכות שמע לקבוצות ופתרונות לסמארטפון, או שילוב ביניהם לפי אופי הביקור.'],
            ['title' => 'רב-לשוני ונגיש', 'text' => 'תוכן במגוון שפות והתאמות למבקרים עם צרכים שונים בתחומי השמיעה, הראייה והקוגניציה.'],
        ],
        'faq_title' => 'שאלות נפוצות',
        'faq' => [
            ['question' => 'איך יודעים איזה פתרון מתאים לאתר שלי?', 'answer' => 'הפתרון המתאים תלוי באופי הביקור, בסוג הקהל, בגודל הקבוצות, בשפות הנדרשות, ברמת הרעש ובאופן שבו רוצים להעביר את התוכן. יש אתרים שזקוקים לפתרון לקבוצות, יש אתרים שמתאימים יותר למבקרים בודדים, ויש מקרים שבהם נכון לשלב בין השניים.'],
            ['question' => 'האם סיור מולטימדיה באמצעות סמארטפון מחייב הורדת אפליקציה?', 'answer' => 'לא בהכרח. כיום קיימים גם פתרונות מבוססי דפדפן, שמאפשרים גישה לתוכן ללא הורדת אפליקציה.'],
            ['question' => 'האם אפשר להציע תוכן בכמה שפות?', 'answer' => 'כן. ניתן להציע הדרכה ותוכן במספר שפות, בהתאם לסוג המערכת ולצרכי האתר.'],
            ['question' => 'כמה עולה פרויקט הדרכה קולית?', 'answer' => 'העלות משתנה לפי סוג הפתרון, מספר המשתמשים, היקף התוכן, מספר השפות והציוד הנדרש. אחרי אפיון קצר אפשר לתת הערכת תקציב מדויקת יותר.'],
        ],
        'contact_title' => 'ספרו לנו על האתר שלכם',
        'contact_intro' => 'השאירו פרטים ונחזור אליכם לשיחת ייעוץ ללא עלות, כדי להבין את הצרכים שלכם ולהמליץ על הפתרון המתאים.',
        'contact_submit' => 'שלחו ונחזור אליכם',
        'contact_fields' => ['phone', 'company_name'],
    ];

    /**
     * The banner photo: the one uploaded in the admin, or the site's own until one is.
     *
     * @param  array<string, string|null>  $settings
     */
    public static function heroImage(array $settings): string
    {
        return ($settings[self::HERO_IMAGE_SETTING] ?? null) ?: self::DEFAULT_HERO_IMAGE;
    }

    /**
     * @param  array<string, string|null>  $settings
     * @return array<string, mixed>
     */
    public static function from(array $settings): array
    {
        $saved = json_decode($settings[self::SETTING_KEY] ?? '', true);
        $saved = array_filter(is_array($saved) ? $saved : [], fn (mixed $value): bool => $value !== null);

        $content = [...self::DRAFT, ...array_intersect_key($saved, self::DRAFT)];
        $content['summary'] ??= Excerpt::fromHtml($settings['site_description'] ?? '', 600);

        return $content;
    }
}
