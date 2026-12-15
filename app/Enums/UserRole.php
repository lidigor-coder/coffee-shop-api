<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Barista = 'barista';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Клиент',
            self::Barista => 'Бариста',
            self::Admin => 'Администратор',
        };
    }
}
