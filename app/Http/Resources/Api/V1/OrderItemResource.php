<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_name' => $this->product_name,
            'unit_base_price' => (float) $this->unit_base_price,
            'quantity' => $this->quantity,
            'total_item_price' => (float) $this->total_item_price,
            'modifiers' => $this->modifiers->map(fn ($mod) => [
                'name' => $mod->modifier_name,
                'price_adjustment' => (float) $mod->price_adjustment,
            ]),
        ];
    }
}
