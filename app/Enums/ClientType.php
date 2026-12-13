<?php

namespace App\Enums;

enum ClientType: string
{
    case CLIENT = 'client';
    case PARTNER = 'partner';

    public function label(): string
    {
        return match ($this) {
            self::CLIENT => 'Client',
            self::PARTNER => 'Partner or brand',
        };
    }
}
