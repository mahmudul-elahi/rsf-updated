<?php

use App\View\SiteSettings;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The homepage title did not name the company, and no search setting held an English word.
     * Each entry is setting => [old, new]. Values changed in the admin are kept.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const array CHANGES = [
        'seo_title' => [
            'מדריך קולי ומולטימדיה למוזיאונים, אתרי תיירות ומרכזי מבקרים',
            'RSF Israel AV | מדריך קולי למוזיאונים ולמרכזי מבקרים',
        ],
        'seo_keywords' => [
            'פתרונות הדרכה למוזיאונים, מערכות הדרכה קוליות, חוויית מבקר',
            'פתרונות הדרכה למוזיאונים, מערכות הדרכה קוליות, חוויית מבקר, RSF Israel, RSF Israel AV, audio guide Israel, museum audio guide, multimedia guide, tour guide system, visitor center',
        ],
    ];

    public function up(): void
    {
        foreach (self::CHANGES as $key => [$old, $new]) {
            $this->replace($key, $old, $new);
        }
    }

    public function down(): void
    {
        foreach (self::CHANGES as $key => [$old, $new]) {
            $this->replace($key, $new, $old);
        }
    }

    private function replace(string $key, string $from, string $to): void
    {
        DB::table('settings')->where('key', $key)->where('value', $from)->update(['value' => $to, 'updated_at' => now()]);

        Cache::forget(SiteSettings::CACHE_KEY);
    }
};
