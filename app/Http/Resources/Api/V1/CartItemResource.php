<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $modifiersPrice = (float) $this->modifiers->sum('price_adjustment');
        $unitPrice = (float) $this->product->base_price + $modifiersPrice;

        return [
            'id' => $this->id,
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'base_price' => (float) $this->product->base_price,
            'unit_price' => round($unitPrice, 2),
            'quantity' => $this->quantity,
            'total_price' => round($unitPrice * $this->quantity, 2),
            'modifiers' => ModifierResource::collection($this->modifiers),
        ];
    }
}
