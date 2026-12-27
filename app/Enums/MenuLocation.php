<?php

namespace App\Enums;

enum MenuLocation: string
{
    case HEADER = 'header';
    case FOOTER = 'footer';

    public function label(): string
    {
        return match ($this) {
            self::HEADER => 'Top menu',
            self::FOOTER => 'Footer',
        };
    }

    public function other(): self
    {
        return $this === self::HEADER ? self::FOOTER : self::HEADER;
    }

    /**
     * The columns that place a link in this menu and no other.
     *
     * @return array{show_in_header: bool, show_in_footer: bool}
     */
    public function columns(): array
    {
        return [
            'show_in_header' => $this === self::HEADER,
            'show_in_footer' => $this === self::FOOTER,
        ];
    }
}
