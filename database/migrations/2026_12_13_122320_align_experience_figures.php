<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The company was founded in 2008 and its founders have more than 30 years of combined
     * experience. Each entry is [table, slug, column, old, new].
     *
     * @var array<int, array{0: string, 1: string, 2: string, 3: string, 4: string}>
     */
    private const array CORRECTIONS = [
        ['pages', 'תרגום-סימולטני-באמצעות-ai-לכנסים-ואירועים', 'content', 'כבר מעל 25 שנה, במוזיאונים', 'מאז 2008, במוזיאונים'],
        ['blogs', 'סיור-שמע-דיגיטלי-מבוסס-qr-בלי-אפליקציה-בלי-ציוד-בכל-שפה', 'description', 'לאורך יותר מ־25 שנות עבודה עם', 'לאורך שנות עבודה רבות עם'],
        ['blogs', 'איך-לשדרג-את-חוויית-הביקור-באתר-תיירות-או-מרכז-מבקרים', 'description', 'כבר מעל 25 שנה — משלב', 'מאז 2008 — משלב'],
        ['blogs', 'קריינות-ai-למדריכים-קוליים', 'meta_description', ' 25 שנות ניסיון.', ' יותר מ-30 שנות ניסיון.'],
        ['blogs', 'קריינות-ai-בעברית-מה-עובד-מה-עדיין-לא-ואיך-בודקים-לפני-שמזמינים', 'description', 'מתוך 25 שנה של הפקת מדריכים קוליים', 'מתוך הניסיון שלנו בהפקת מדריכים קוליים'],
        ['blogs', 'קריינות-ai-בעברית-מה-עובד-מה-עדיין-לא-ואיך-בודקים-לפני-שמזמינים', 'meta_description', ' 25 שנות ניסיון.', ' יותר מ-30 שנות ניסיון.'],
    ];

    public function up(): void
    {
        foreach (self::CORRECTIONS as [$table, $slug, $column, $old, $new]) {
            $this->replace($table, $slug, $column, $old, $new);
        }
    }

    public function down(): void
    {
        foreach (self::CORRECTIONS as [$table, $slug, $column, $old, $new]) {
            $this->replace($table, $slug, $column, $new, $old);
        }
    }

    private function replace(string $table, string $slug, string $column, string $from, string $to): void
    {
        $text = DB::table($table)->where('slug', $slug)->value($column);

        if ($text !== null) {
            DB::table($table)->where('slug', $slug)->update([$column => str_replace($from, $to, $text)]);
        }
    }
};
