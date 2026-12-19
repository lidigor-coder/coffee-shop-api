<?php

namespace App\Services;

use App\Enums\BonusTransactionType;
use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Models\BonusTransaction;
use App\Models\CoffeeShop;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public const BONUS_TO_CURRENCY_RATE = 0.01; // 100 баллов = 1.00 BYN
    public const MAX_BONUS_COVERAGE_PERCENT = 50; // Баллами можно оплатить до 50% чека
    public const CASHBACK_PERCENT = 5; // 5% кэшбэк баллами от оплаченной деньгами суммы

    public function __construct(
        private readonly CartService $cartService
    ) {}

    public function checkout(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            // 1. Пессимистическая блокировка пользователя от двойного списания баллов
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            $cart = $this->cartService->getOrCreateCart($lockedUser);
            $cart->load(['items.product.coffeeShops', 'items.modifiers']);

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Корзина пуста. Добавьте напитки или десерты перед оформлением.'],
                ]);
            }

            $shop = CoffeeShop::where('id', $data['coffee_shop_id'])
                ->where('is_active', true)
                ->firstOrFail();

            // 2. Проверка стоп-листа выбранной кофейни и расчёт позиций
            $subtotal = 0;
            $preparedItems = [];

            foreach ($cart->items as $cartItem) {
                $product = $cartItem->product;
                $shopPivot = $product->coffeeShops->firstWhere('id', $shop->id);

                if (! $shopPivot || ! $shopPivot->pivot->is_available) {
                    throw ValidationException::withMessages([
                        'coffee_shop_id' => ["Позиция «{$product->name}» временно недоступна в кофейне «{$shop->name}»."],
                    ]);
                }

                $modifiersSum = $cartItem->modifiers->sum('price_adjustment');
                $unitFullPrice = (float) $product->base_price + (float) $modifiersSum;
                $totalItemPrice = round($unitFullPrice * $cartItem->quantity, 2);

                $subtotal += $totalItemPrice;

                $preparedItems[] = [
                    'product' => $product,
                    'quantity' => $cartItem->quantity,
                    'total_item_price' => $totalItemPrice,
                    'modifiers' => $cartItem->modifiers,
                ];
            }

            $subtotal = round($subtotal, 2);

            // 3. Обработка промокода (если передан)
            $promoCode = null;
            $discountAmount = 0.00;

            if (! empty($data['promo_code'])) {
                $promoCode = $this->validateAndLockPromoCode($data['promo_code'], $lockedUser);
                $discountAmount = round($subtotal * ($promoCode->discount_percent / 100), 2);
            }

            $afterPromoAmount = max(0, round($subtotal - $discountAmount, 2));

            // 4. Расчёт и списание бонусных баллов
            $bonusSpent = 0;
            $bonusDiscountCurrency = 0.00;
            $requestedBonuses = (int) ($data['bonus_to_spend'] ?? 0);

            if ($requestedBonuses > 0) {
                if ($requestedBonuses > $lockedUser->bonus_balance) {
                    throw ValidationException::withMessages([
                        'bonus_to_spend' => ['Недостаточно бонусных баллов на счёте.'],
                    ]);
                }

                $maxAllowedCurrency = round($afterPromoAmount * (self::MAX_BONUS_COVERAGE_PERCENT / 100), 2);
                $maxAllowedBonuses = (int) floor($maxAllowedCurrency / self::BONUS_TO_CURRENCY_RATE);

                $bonusSpent = min($requestedBonuses, $maxAllowedBonuses);
                $bonusDiscountCurrency = round($bonusSpent * self::BONUS_TO_CURRENCY_RATE, 2);
            }

            $totalPrice = max(0, round($afterPromoAmount - $bonusDiscountCurrency, 2));

            // 5. Расчёт будущего кэшбэка (начислится при переходе заказа в Completed)
            $bonusEarned = (int) floor(($totalPrice * (self::CASHBACK_PERCENT / 100)) / self::BONUS_TO_CURRENCY_RATE);

            // 6. Создание заказа и Snapshot позиций
            $order = Order::create([
                'user_id' => $lockedUser->id,
                'coffee_shop_id' => $shop->id,
                'promo_code_id' => $promoCode?->id,
                'status' => OrderStatus::Pending,
                'delivery_type' => DeliveryType::from($data['delivery_type']),
                'delivery_address' => $data['delivery_address'] ?? null,
                'customer_name' => $data['customer_name'] ?? $lockedUser->name,
                'customer_phone' => $data['customer_phone'] ?? $lockedUser->phone,
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'bonus_spent' => $bonusSpent,
                'bonus_earned' => $bonusEarned,
                'total_price' => $totalPrice,
            ]);

            foreach ($preparedItems as $itemData) {
                $orderItem = $order->items()->create([
                    'product_id' => $itemData['product']->id,
                    'product_name' => $itemData['product']->name,
                    'unit_base_price' => $itemData['product']->base_price,
                    'quantity' => $itemData['quantity'],
                    'total_item_price' => $itemData['total_item_price'],
                ]);

                foreach ($itemData['modifiers'] as $modifier) {
                    $orderItem->modifiers()->create([
                        'modifier_id' => $modifier->id,
                        'modifier_name' => $modifier->name,
                        'price_adjustment' => $modifier->price_adjustment,
                    ]);
                }
            }

            // 7. Фиксация списания бонусов и использования промокода
            if ($bonusSpent > 0) {
                $lockedUser->decrement('bonus_balance', $bonusSpent);

                BonusTransaction::create([
                    'user_id' => $lockedUser->id,
                    'order_id' => $order->id,
                    'type' => BonusTransactionType::Redemption,
                    'amount' => -$bonusSpent,
                    'description' => "Списание баллов при оформлении заказа #{$order->id}",
                    'created_at' => now(),
                ]);
            }

            if ($promoCode) {
                $promoCode->increment('used_count');
                $promoCode->users()->attach($lockedUser->id, ['used_at' => now()]);
            }

            // 8. Очистка корзины
            $this->cartService->clear($cart);

            return $order->load(['coffeeShop', 'items.modifiers']);
        });
    }

    private function validateAndLockPromoCode(string $code, User $user): PromoCode
    {
        $promo = PromoCode::where('code', strtoupper(trim($code)))
            ->lockForUpdate()
            ->first();

        if (! $promo || ! $promo->is_active) {
            throw ValidationException::withMessages([
                'promo_code' => ['Промокод не найден или неактивен.'],
            ]);
        }

        if ($promo->expires_at && $promo->expires_at->isPast()) {
            throw ValidationException::withMessages([
                'promo_code' => ['Срок действия промокода истёк.'],
            ]);
        }

        if ($promo->max_uses !== null && $promo->used_count >= $promo->max_uses) {
            throw ValidationException::withMessages([
                'promo_code' => ['Лимит использований промокода исчерпан.'],
            ]);
        }

        if ($promo->users()->where('user_id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'promo_code' => ['Вы уже использовали этот промокод ранее.'],
            ]);
        }

        return $promo;
    }
}
