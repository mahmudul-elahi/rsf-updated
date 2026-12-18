<?php

namespace App\View;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Cleans text written in the admin's editor before it is shown on the site: formatting, links and images stay,
 * while scripts, event attributes and javascript: links are removed, in case an admin account is ever misused.
 */
class RichText
{
    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $sanitizer = once(fn (): HtmlSanitizer => new HtmlSanitizer(
            (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowRelativeLinks()
                ->allowMediaSchemes(['http', 'https'])
                ->allowRelativeMedias()
                ->allowAttribute('class', '*')
                ->withMaxInputLength(-1)
        ));

        /** The sanitizer writes "@" as "&#64;", which would hide e-mail addresses from the contact linkifier. */
        return str_replace('&#64;', '@', $sanitizer->sanitize($html));
    }
}
