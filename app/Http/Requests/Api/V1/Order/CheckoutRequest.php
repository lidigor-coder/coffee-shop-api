<?php

namespace App\Http\Requests\Api\V1\Order;

use App\Enums\DeliveryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'coffee_shop_id' => ['required', 'integer', 'exists:coffee_shops,id'],
            'delivery_type' => ['required', Rule::enum(DeliveryType::class)],
            'delivery_address' => [
                Rule::requiredIf(fn () => $this->input('delivery_type') === DeliveryType::Delivery->value),
                'nullable',
                'string',
                'max:255',
            ],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'promo_code' => ['nullable', 'string', 'max:50'],
            'bonus_to_spend' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
