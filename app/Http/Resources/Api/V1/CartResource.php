<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = CartItemResource::collection($this->items);
        $subtotal = $this->items->sum(function ($item) {
            $modSum = (float) $item->modifiers->sum('price_adjustment');
            return ((float) $item->product->base_price + $modSum) * $item->quantity;
        });

        return [
            'id' => $this->id,
            'items' => $items,
            'items_count' => $this->items->sum('quantity'),
            'subtotal' => round($subtotal, 2),
        ];
    }
}
