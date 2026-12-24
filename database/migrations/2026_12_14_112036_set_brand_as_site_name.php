<?php

use App\View\SiteSettings;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string DESCRIPTION = 'מדריכים קוליים ופתרונות מולטימדיה למוזיאונים ואתרי תיירות';

    private const string BRAND = 'RSF Israel AV';

    /**
     * The site name held a description, so page titles and link previews named the company differently from the structured data.
     */
    public function up(): void
    {
        $this->replace(self::DESCRIPTION, self::BRAND);
    }

    public function down(): void
    {
        $this->replace(self::BRAND, self::DESCRIPTION);
    }

    private function replace(string $from, string $to): void
    {
        DB::table('settings')->where('key', 'site_name')->where('value', $from)->update(['value' => $to]);

        Cache::forget(SiteSettings::CACHE_KEY);
    }
};
