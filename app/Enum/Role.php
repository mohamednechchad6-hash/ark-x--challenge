<?php

namespace App\Enum;

enum Role: string
{
    case admin = 'admin';
    case user = 'user';
    case guest = 'guest';
    case editor = 'editor';

    public static function values(): array
    {
        return array_column(self::cases(), value);
    }
}
