<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const string OLD = '25 שנות ניסיון';

    private const string NEW = 'יותר מ-30 שנות ניסיון';

    /**
     * The homepage statistics use the founders' 30+ years, so the texts beside them must agree.
     */
    public function up(): void
    {
        $this->replace(self::OLD, self::NEW);
    }

    public function down(): void
    {
        $this->replace(self::NEW, self::OLD);
    }

    private function replace(string $from, string $to): void
    {
        foreach (DB::table('settings')->whereIn('key', ['site_description', 'seo_description'])->get() as $setting) {
            DB::table('settings')->where('id', $setting->id)->update([
                'value' => str_replace($from, $to, (string) $setting->value),
            ]);
        }

        Cache::forget('frontend_settings');
    }
};
