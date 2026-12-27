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

    /** The setting behind the on/off switch under Admin > Client logos. */
    public const CLIENT_LOGOS_SETTING = 'show_client_logos';

    private const string DEFAULT_SITE_NAME = 'RSF Israel AV';

    /**
     * Remembered for the rest of the request, because one page asks for the settings many times.
     *
     * @return array<string, string|null>
     */
    public static function all(): array
    {
        $shared = View::shared('settings');

        if (is_array($shared)) {
            return $shared;
        }

        return Cache::memo()->rememberForever(self::CACHE_KEY, function (): array {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Setting::select('key', 'value')->pluck('value', 'key')->toArray();
        });
    }

    public static function forget(): void
    {
        Cache::memo()->forget(self::CACHE_KEY);
    }

    /**
     * Off until someone turns it on, so logos are never shown before the clients gave permission.
     */
    public static function showsClientLogos(): bool
    {
        return (self::all()[self::CLIENT_LOGOS_SETTING] ?? null) === '1';
    }

    /**
     * The one company name used in page titles, link previews, and structured data.
     */
    public static function siteName(): string
    {
        return (self::all()['site_name'] ?? null) ?: self::DEFAULT_SITE_NAME;
    }
}
