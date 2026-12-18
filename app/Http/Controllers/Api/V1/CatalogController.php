<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CatalogController extends Controller
{
    public function categories(): AnonymousResourceCollection
    {
        $categories = Category::withCount('products')
            ->orderBy('sort_order')
            ->get();

        return CategoryResource::collection($categories);
    }

    public function products(Request $request): AnonymousResourceCollection
    {
        $shopId = $request->integer('coffee_shop_id');

        $query = Product::query()
            ->with(['category'])
            ->when($shopId, function ($q) use ($shopId) {
                $q->with(['coffeeShops' => fn ($sq) => $sq->where('coffee_shops.id', $shopId)]);
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('category')));
            })
            ->when($request->boolean('is_special'), function ($q) {
                $q->where('is_special', true);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = '%' . $request->string('search') . '%';
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', $search)
                        ->orWhere('description', 'like', $search);
                });
            });

        return ProductResource::collection($query->paginate(12));
    }

    public function show(Request $request, string $slug): ProductResource
    {
        $shopId = $request->integer('coffee_shop_id');

        $product = Product::where('slug', $slug)
            ->with(['category', 'modifiers'])
            ->when($shopId, function ($q) use ($shopId) {
                $q->with(['coffeeShops' => fn ($sq) => $sq->where('coffee_shops.id', $shopId)]);
            })
            ->firstOrFail();

        return new ProductResource($product);
    }
}
