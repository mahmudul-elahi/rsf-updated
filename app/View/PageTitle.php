<?php

namespace App\View;

/**
 * The text of a page's <title>: the page's own title, followed by the company name while the whole fits in a search result.
 */
class PageTitle
{
    /**
     * About the number of characters Google shows before it cuts a title short.
     */
    public const MAX_LENGTH = 60;

    private const string SEPARATOR = ' | ';

    /**
     * Pages 2 and up of a list name their number, so search engines do not see the same title and description twice.
     */
    public static function numbered(string $text, int $page): string
    {
        return $page > 1 ? "{$text} – עמוד {$page}" : $text;
    }

    public static function for(?string $title, string $siteName): string
    {
        $title = trim((string) $title);

        if ($title === '') {
            return $siteName;
        }

        if (str_contains($title, $siteName)) {
            return $title;
        }

        $withSiteName = $title.self::SEPARATOR.$siteName;

        return mb_strlen($withSiteName) <= self::MAX_LENGTH ? $withSiteName : $title;
    }
}
