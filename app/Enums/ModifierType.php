<?php

namespace App\Enums;

enum ModifierType: string
{
    case Size = 'size';
    case Milk = 'milk';
    case Syrup = 'syrup';

    public function label(): string
    {
        return match ($this) {
            self::Size => 'Объём',
            self::Milk => 'Молоко',
            self::Syrup => 'Сироп',
        };
    }
}
