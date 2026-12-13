<?php

namespace App\View;

use Illuminate\Support\Str;

/**
 * Texts of the accessibility landing page: saved settings, or drafts written from the
 * accessibility articles until RSF provides its own.
 */
class AccessibilityContent
{
    private const DRAFT = [
        'accessibility_title' => 'פתרונות נגישות למוזיאונים ולאתרי מבקרים',
        'accessibility_intro' => "אנחנו עוזרים למוזיאונים, לאתרי מורשת ולמרכזי מבקרים להנגיש את התכנים שלהם לקהל רחב ומגוון.\nהנגשה אינה רק טכנולוגיה: אנחנו מתאימים את התוכן לסוגי המוגבלויות השונים, ובוחרים יחד איתכם את המערכת שמתאימה לקהל, לתוכן ולתנאי השטח.",
        'accessibility_solutions' => "תיאור קולי: תכנים מותאמים למבקרים עיוורים ולקויי ראייה.\nמערכות שמע נגישות: שמיעה ברורה, כולל התאמות למבקרים עם לקויות שמיעה.\nהתאמות קוגניטיביות: פישוט והנגשה של התוכן, כך שיהיה ברור לקהלים מגוונים.\nפתרונות לסמארטפון: כל מבקר צורך את התוכן בטלפון שלו, בהתאם לצרכיו.",
    ];

    /**
     * @param  array<string, string|null>  $settings
     * @return array{title: string, intro: array<int, string>, solutions: array<int, array{title: string, text: string}>}
     */
    public static function from(array $settings): array
    {
        $text = fn (string $key): string => filled($settings[$key] ?? null) ? $settings[$key] : self::DRAFT[$key];

        return [
            'title' => $text('accessibility_title'),
            'intro' => self::lines($text('accessibility_intro')),
            'solutions' => array_map(fn (string $line): array => [
                'title' => trim(Str::before($line, ':')),
                'text' => str_contains($line, ':') ? trim(Str::after($line, ':')) : '',
            ], self::lines($text('accessibility_solutions'))),
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function lines(string $text): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/u', $text))));
    }
}
