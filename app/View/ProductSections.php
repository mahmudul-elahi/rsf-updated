<?php

namespace App\View;

class ProductSections
{
    /**
     * Split a description at its main headings, so each topic can be shown separately.
     *
     * @return array{intro: string, topics: array<int, string>}
     */
    public static function from(?string $html): array
    {
        $parts = preg_split('/(?=<h2\b)/i', HeadingOutline::normalize($html)) ?: [];
        $intro = str_starts_with(strtolower($parts[0] ?? ''), '<h2') ? '' : (string) array_shift($parts);

        return ['intro' => $intro, 'topics' => array_values($parts)];
    }
}
