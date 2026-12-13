<?php

namespace App\Enums;

/**
 * Cases are listed in the order the groups appear on the products page.
 */
enum ProductCategory: string
{
    case AUDIO_GUIDE = 'audio_guide';
    case SMARTPHONE = 'smartphone';
    case SOUND = 'sound';

    public function label(): string
    {
        return match ($this) {
            self::AUDIO_GUIDE => 'מדריכים קוליים ומכשירי מולטימדיה',
            self::SMARTPHONE => 'הדרכה בסמארטפון של המבקר',
            self::SOUND => 'אוזניות ורמקולים',
        };
    }
}
