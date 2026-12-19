<?php

namespace App\View;

use Illuminate\Support\Str;

class Excerpt
{
    /**
     * Convert editor HTML to a short plain-text excerpt, decoding entities such as
     * &nbsp; and keeping a space between adjacent blocks. A long text ends at a
     * whole word, without a full stop or comma before the ending.
     */
    public static function fromHtml(?string $html, int $limit, string $end = '...'): string
    {
        $text = strip_tags((string) preg_replace('/<(?:\/(?:p|li|h[1-6]|div)|br\s*\/?)>/i', '$0 ', (string) $html));

        $text = Str::squish(html_entity_decode($text, ENT_QUOTES | ENT_HTML5));

        if (mb_strwidth($text, 'UTF-8') <= $limit) {
            return $text;
        }

        return rtrim(Str::limit($text, $limit, '', preserveWords: true), ' .,').$end;
    }
}
