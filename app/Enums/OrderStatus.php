<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Preparing = 'preparing';
    case Ready = 'ready';
    case Delivering = 'delivering';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Ожидает оплаты',
            self::Paid => 'Оплачен',
            self::Preparing => 'Готовится',
            self::Ready => 'Готов к выдаче',
            self::Delivering => 'В доставке',
            self::Completed => 'Выполнен',
            self::Cancelled => 'Отменён',
        };
    }
}
