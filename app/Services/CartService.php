<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function addItem(User $user, int $productId, int $quantity, array $modifierIds = []): Cart
    {
        $product = Product::with('modifiers')->findOrFail($productId);

        $modifierIds = array_values(array_unique(array_map('intval', $modifierIds)));
        sort($modifierIds);

        if (! $product->is_customizable && ! empty($modifierIds)) {
            throw ValidationException::withMessages([
                'modifiers' => ['Для выбранного товара нельзя добавить модификаторы.'],
            ]);
        }

        if (! empty($modifierIds)) {
            $allowedIds = $product->modifiers->pluck('id')->all();
            if (array_diff($modifierIds, $allowedIds)) {
                throw ValidationException::withMessages([
                    'modifiers' => ['Выбраны недоступные для этого напитка модификаторы.'],
                ]);
            }
        }

        return DB::transaction(function () use ($user, $product, $quantity, $modifierIds) {
            $cart = $this->getOrCreateCart($user);
            $cart->load('items.modifiers');

            // Ищем позицию с таким же товаром и точно таким же набором модификаторов
            $existingItem = $cart->items->first(function (CartItem $item) use ($product, $modifierIds) {
                if ($item->product_id !== $product->id) {
                    return false;
                }
                $itemModIds = $item->modifiers->pluck('id')->sort()->values()->all();

                return $itemModIds === $modifierIds;
            });

            if ($existingItem) {
                $existingItem->increment('quantity', $quantity);
            } else {
                $newItem = $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
                if (! empty($modifierIds)) {
                    $newItem->modifiers()->sync($modifierIds);
                }
            }

            return $cart->fresh(['items.product', 'items.modifiers']);
        });
    }

    public function updateItemQuantity(User $user, int $cartItemId, int $quantity): Cart
    {
        $cart = $this->getOrCreateCart($user);
        $item = $cart->items()->findOrFail($cartItemId);

        if ($quantity <= 0) {
            $item->delete();
        } else {
            $item->update(['quantity' => $quantity]);
        }

        return $cart->fresh(['items.product', 'items.modifiers']);
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
