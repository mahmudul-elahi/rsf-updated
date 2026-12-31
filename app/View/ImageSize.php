<?php

namespace App\View;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Width and height attributes for images stored on this site, so browsers can reserve their space
 * before they load.
 */
class ImageSize
{
    /** @var array<string, string> */
    private static array $attributes = [];

    /**
     * Empty for images on other sites, missing files, and formats without a pixel size.
     */
    public static function attributes(?string $source): HtmlString
    {
        $path = self::localPath((string) $source);

        if ($path === null) {
            return new HtmlString('');
        }

        return new HtmlString(self::$attributes[$path] ??= self::read($path));
    }

    /**
     * Add the attributes to editor images that have no size yet.
     */
    public static function addTo(string $html): string
    {
        return preg_replace_callback('/<img\b(?![^>]*\s(?:width|height)\s*=)[^>]*?\ssrc\s*=\s*(["\'])(.*?)\1/isu', function (array $image): string {
            $attributes = self::attributes(html_entity_decode($image[2], ENT_QUOTES | ENT_HTML5))->toHtml();

            return $attributes === '' ? $image[0] : $image[0].' '.$attributes;
        }, $html) ?? $html;
    }

    /**
     * Whether an image stored on this site is much taller than it is wide.
     */
    public static function isTall(?string $source): bool
    {
        return preg_match('/width="(\d+)" height="(\d+)"/', self::attributes($source)->toHtml(), $size) === 1
            && (int) $size[2] > 1.5 * (int) $size[1];
    }

    private static function localPath(string $source): ?string
    {
        $host = parse_url($source, PHP_URL_HOST);
        $path = rawurldecode((string) parse_url($source, PHP_URL_PATH));

        if ($path === '' || Str::contains($path, ['..', "\0"]) || ($host && $host !== parse_url(asset('/'), PHP_URL_HOST))) {
            return null;
        }

        $path = public_path(ltrim($path, '/'));

        return is_file($path) ? $path : null;
    }

    private static function read(string $path): string
    {
        $size = @getimagesize($path);

        return $size && $size[0] > 0 && $size[1] > 0 ? "width=\"{$size[0]}\" height=\"{$size[1]}\"" : '';
    }
}
