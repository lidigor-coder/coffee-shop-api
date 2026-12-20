<?php

namespace App\Listeners;

use App\Enums\BonusTransactionType;
use App\Enums\OrderStatus;
use App\Events\OrderStatusChanged;
use App\Models\BonusTransaction;
use App\Models\User;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

class ProcessOrderLoyaltyListener implements ShouldQueue, ShouldHandleEventsAfterCommit
{
    public function handle(OrderStatusChanged $event): void
    {
        $order = $event->order;

        if (! $order->user_id || $event->oldStatus === $event->newStatus) {
            return;
        }

        // 1. Заказ выполнен -> начисляем кэшбэк
        if ($event->newStatus === OrderStatus::Completed && $order->bonus_earned > 0) {
            DB::transaction(function () use ($order) {
                $alreadyAccrued = BonusTransaction::where('order_id', $order->id)
                    ->where('type', BonusTransactionType::Accrual)
                    ->exists();

                if ($alreadyAccrued) {
                    return;
                }

                $user = User::where('id', $order->user_id)->lockForUpdate()->first();
                if (! $user) {
                    return;
                }

                $user->increment('bonus_balance', $order->bonus_earned);

                BonusTransaction::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'type' => BonusTransactionType::Accrual,
                    'amount' => $order->bonus_earned,
                    'description' => "Кэшбэк за выполненный заказ #{$order->id}",
                    'expires_at' => now()->addMonths(6),
                    'created_at' => now(),
                ]);
            });
        }

        // 2. Заказ отменён -> возвращаем списанные при оформлении баллы
        if ($event->newStatus === OrderStatus::Cancelled && $order->bonus_spent > 0) {
            DB::transaction(function () use ($order) {
                $alreadyRefunded = BonusTransaction::where('order_id', $order->id)
                    ->where('type', BonusTransactionType::Refund)
                    ->exists();

                if ($alreadyRefunded) {
                    return;
                }

                $user = User::where('id', $order->user_id)->lockForUpdate()->first();
                if (! $user) {
                    return;
                }

                $user->increment('bonus_balance', $order->bonus_spent);

                BonusTransaction::create([
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'type' => BonusTransactionType::Refund,
                    'amount' => $order->bonus_spent,
                    'description' => "Возврат баллов за отменённый заказ #{$order->id}",
                    'created_at' => now(),
                ]);
            });
        }
    }
}
