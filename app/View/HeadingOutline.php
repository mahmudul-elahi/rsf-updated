<?php

namespace App\View;

use Illuminate\Support\Str;

class HeadingOutline
{
    private const string HEADING_PATTERN = '/<h([1-6])\b([^>]*)>(.*?)<\/h\1\s*>/isu';

    /**
     * Fit editor headings under the page's H1: drop empty headings, paragraphs, and list items, and make the highest
     * heading an H2, along with any heading that comes before it. Moved headings keep the look of the level chosen in the editor
     * through a "rich-heading-N" class.
     */
    public static function normalize(?string $html): string
    {
        $html = (string) $html;
        $html = preg_replace_callback(
            self::HEADING_PATTERN,
            fn (array $heading): string => self::isEmpty($heading[3]) ? '' : $heading[0],
            $html,
        ) ?? $html;
        $html = preg_replace('/<(p|li)\b[^>]*>(?:\s|&nbsp;|\x{00A0}|<br\s*\/?>)*<\/\1\s*>/iu', '', $html) ?? $html;

        if (! preg_match_all(self::HEADING_PATTERN, $html, $headings)) {
            return $html;
        }

        $highestLevel = (int) min($headings[1]);
        $isBeforeFirstSection = true;

        return preg_replace_callback(self::HEADING_PATTERN, function (array $heading) use ($highestLevel, &$isBeforeFirstSection): string {
            $originalLevel = (int) $heading[1];
            $isBeforeFirstSection = $isBeforeFirstSection && $originalLevel !== $highestLevel;
            $level = $isBeforeFirstSection ? 2 : min(6, $originalLevel + 2 - $highestLevel);

            if ($level === $originalLevel) {
                return $heading[0];
            }

            $attributes = self::withClass($heading[2], 'rich-heading-'.$originalLevel);

            return "<h{$level}{$attributes}>{$heading[3]}</h{$level}>";
        }, $html) ?? $html;
    }

    private static function isEmpty(string $content): bool
    {
        $text = html_entity_decode(strip_tags($content, '<img>'), ENT_QUOTES | ENT_HTML5);

        return Str::squish($text) === '';
    }

    private static function withClass(string $attributes, string $class): string
    {
        if (preg_match('/\bclass\s*=\s*(["\'])/i', $attributes)) {
            return (string) preg_replace('/\bclass\s*=\s*(["\'])/i', '$0'.$class.' ', $attributes, 1);
        }

        return $attributes.' class="'.$class.'"';
    }
}
