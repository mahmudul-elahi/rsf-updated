<?php

namespace App\Enums;

/**
 * Cases are listed in the order the groups appear on an author page.
 */
enum ProfileLinkType: string
{
    case PROJECT = 'project';
    case LECTURE = 'lecture';
    case ARTICLE = 'article';
    case INTERVIEW = 'interview';
    case PODCAST = 'podcast';
    case OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::PROJECT => 'פרויקטים',
            self::LECTURE => 'הרצאות',
            self::ARTICLE => 'מאמרים ופרסומים',
            self::INTERVIEW => 'ראיונות',
            self::PODCAST => 'פודקאסטים',
            self::OTHER => 'קישורים נוספים',
        };
    }
}
