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

    public static function siteName(string $default = 'RSF'): string
    {
        return self::all()['site_name'] ?? $default;
    }
}
