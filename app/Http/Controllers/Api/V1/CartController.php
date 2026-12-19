<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Cart\AddToCartRequest;
use App\Http\Resources\Api\V1\CartResource;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    public function show(Request $request): CartResource
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load(['items.product', 'items.modifiers']);

        return new CartResource($cart);
    }

    public function addItem(AddToCartRequest $request): CartResource
    {
        $cart = $this->cartService->addItem(
            $request->user(),
            $request->integer('product_id'),
            $request->integer('quantity'),
            $request->input('modifiers', [])
        );

        return new CartResource($cart);
    }

    public function updateItem(Request $request, int $itemId): CartResource
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:20']]);

        $cart = $this->cartService->updateItemQuantity(
            $request->user(),
            $itemId,
            $request->integer('quantity')
        );

        return new CartResource($cart);
    }
}
