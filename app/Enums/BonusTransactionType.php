<?php

namespace App\Enums;

enum BonusTransactionType: string
{
    case Accrual = 'accrual';
    case Redemption = 'redemption';
    case Refund = 'refund';
    case Expiration = 'expiration';

    public function label(): string
    {
        return match ($this) {
            self::Accrual => 'Начисление за заказ',
            self::Redemption => 'Списание при оплате',
            self::Refund => 'Возврат при отмене',
            self::Expiration => 'Сгорание баллов',
        };
    }
}
