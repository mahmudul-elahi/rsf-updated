<?php

namespace App\View;

use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * The size of images stored on this site, so browsers can reserve their space before they load.
 */
class ImageSize
{
    /** @var array<string, array{int, int}|null> */
    private static array $sizes = [];

    /**
     * Width and height in pixels, or null for images on other sites, missing files, and formats without a pixel size.
     *
     * @return array{int, int}|null
     */
    public static function of(?string $source): ?array
    {
        $path = self::localPath((string) $source);

        return $path === null ? null : self::$sizes[$path] ??= self::read($path);
    }

    /**
     * The size as HTML attributes, empty when it is not known.
     */
    public static function attributes(?string $source): HtmlString
    {
        $size = self::of($source);

        return new HtmlString($size === null ? '' : "width=\"{$size[0]}\" height=\"{$size[1]}\"");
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
        $size = self::of($source);

        return $size !== null && $size[1] > 1.5 * $size[0];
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

    /**
     * @return array{int, int}|null
     */
    private static function read(string $path): ?array
    {
        $size = @getimagesize($path);

        return $size && $size[0] > 0 && $size[1] > 0 ? [$size[0], $size[1]] : null;
    }
}
