<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isAvailable = true;
        if ($this->relationLoaded('coffeeShops') && $this->coffeeShops->isNotEmpty()) {
            $isAvailable = (bool) $this->coffeeShops->first()->pivot->is_available;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'image' => $this->image,
            'base_price' => (float) $this->base_price,
            'is_customizable' => $this->is_customizable,
            'is_special' => $this->is_special,
            'is_available' => $isAvailable,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'modifiers' => $this->whenLoaded('modifiers', function () {
                return $this->modifiers
                    ->groupBy(fn ($mod) => $mod->type->value)
                    ->map(fn ($group) => ModifierResource::collection($group));
            }),
        ];
    }
}
