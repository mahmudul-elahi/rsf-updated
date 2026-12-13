<?php

namespace App\View;

use Illuminate\Support\Str;

class Excerpt
{
    /**
     * Convert editor HTML to a short plain-text excerpt, decoding entities such as
     * &nbsp; and keeping a space between adjacent blocks.
     */
    public static function fromHtml(?string $html, int $limit, string $end = '...'): string
    {
        $text = strip_tags(preg_replace('/<(?:\/(?:p|li|h[1-6]|div)|br\s*\/?)>/i', '$0 ', (string) $html));

        return Str::limit(Str::squish(html_entity_decode($text, ENT_QUOTES | ENT_HTML5)), $limit, $end);
    }
}
