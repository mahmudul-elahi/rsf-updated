<?php

namespace App\View;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

/**
 * Texts, links, and logos edited under Admin > Settings. Saving a setting clears the cached copy.
 */
class SiteSettings
{
    public const CACHE_KEY = 'frontend_settings';

    private const DEFAULT_SITE_NAME = 'RSF Israel AV';

    /**
     * @return array<string, string|null>
     */
    public static function all(): array
    {
        $shared = View::shared('settings');

        if (is_array($shared)) {
            return $shared;
        }

        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Setting::select('key', 'value')->pluck('value', 'key')->toArray();
        });
    }

    /**
     * The one company name used in page titles, link previews, and structured data.
     */
    public static function siteName(): string
    {
        return (self::all()['site_name'] ?? null) ?: self::DEFAULT_SITE_NAME;
    }
}
