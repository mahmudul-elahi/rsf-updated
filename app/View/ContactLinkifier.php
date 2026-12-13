<?php

namespace App\View;

class ContactLinkifier
{
    /** Israeli phone numbers (local or +972), or email addresses. */
    private const CONTACT_PATTERN = '/(?<phone>(?<![\d\w+-])(?:\+?972[-\s]?|0)(?:5\d|7\d|[23489])[-\s]?\d{3}[-\s]?\d{4}(?![\d-]))|(?<email>[\w.+-]+@[\w-]+(?:\.[\w-]+)+)/u';

    /**
     * Turn phone numbers and email addresses in editor HTML into left-to-right links,
     * leaving tags, attributes, and existing links untouched.
     */
    public static function linkify(?string $html): string
    {
        $segments = preg_split('/(<[^>]*>)/u', (string) $html, flags: PREG_SPLIT_DELIM_CAPTURE);

        if ($segments === false) {
            return (string) $html;
        }

        $insideLink = false;

        foreach ($segments as $index => $segment) {
            if (preg_match('/^<a[\s>]/i', $segment)) {
                $insideLink = true;
            } elseif (preg_match('/^<\/a\s*>/i', $segment)) {
                $insideLink = false;
            } elseif (! $insideLink && ! str_starts_with($segment, '<')) {
                $segments[$index] = self::linkifyText($segment);
            }
        }

        return implode('', $segments);
    }

    public static function phoneHref(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return 'tel:'.(str_starts_with($digits, '972') ? '+' : '').$digits;
    }

    /**
     * Put the plus sign before the 972 country code, wherever it was typed.
     */
    public static function displayPhone(string $phone): string
    {
        $phone = trim($phone, " \t\n\r\0\x0B+");

        return str_starts_with($phone, '972') ? '+'.$phone : $phone;
    }

    private static function linkifyText(string $text): string
    {
        return preg_replace_callback(self::CONTACT_PATTERN, function (array $match): string {
            $isPhone = $match['phone'] !== '';
            $href = $isPhone ? self::phoneHref($match['phone']) : 'mailto:'.$match['email'];
            $label = $isPhone ? self::displayPhone($match['phone']) : $match['email'];

            return '<a href="'.$href.'" dir="ltr" class="contact-link">'.$label.'</a>';
        }, $text) ?? $text;
    }
}
