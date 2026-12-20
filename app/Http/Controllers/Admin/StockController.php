<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoffeeShop;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $shops = CoffeeShop::all();
        $selectedShopId = $request->integer('coffee_shop_id', $shops->first()?->id ?? 1);
        $selectedShop = CoffeeShop::with(['products.category'])->findOrFail($selectedShopId);

        return view('admin.stocks.index', compact('shops', 'selectedShop'));
    }

    public function toggle(CoffeeShop $coffeeShop, Product $product): RedirectResponse
    {
        $pivot = $coffeeShop->products()->where('product_id', $product->id)->first()?->pivot;
        $newAvailability = ! ($pivot?->is_available ?? true);

        $coffeeShop->products()->syncWithoutDetaching([
            $product->id => ['is_available' => $newAvailability],
        ]);

        $statusText = $newAvailability ? 'возвращён в продажу' : 'добавлен в стоп-лист';

        return back()->with('success', "Товар «{$product->name}» {$statusText} на точке «{$coffeeShop->name}».");
    }
}
