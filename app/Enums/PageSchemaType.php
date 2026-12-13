<?php

namespace App\Enums;

enum PageSchemaType: string
{
    case WEB_PAGE = 'WebPage';
    case ABOUT = 'AboutPage';
    case FAQ = 'FAQPage';
    case SERVICE = 'Service';

    public function label(): string
    {
        return match ($this) {
            self::WEB_PAGE => 'General page',
            self::ABOUT => 'About page',
            self::FAQ => 'Questions and answers',
            self::SERVICE => 'Service page',
        };
    }
}
