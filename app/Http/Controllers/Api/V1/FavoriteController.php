<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FavoriteController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $favorites = $request->user()
            ->favorites()
            ->with('category')
            ->get();

        return ProductResource::collection($favorites);
    }

    public function toggle(Request $request, string $slug): JsonResponse
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $result = $request->user()->favorites()->toggle($product->id);

        $isFavorited = ! empty($result['attached']);

        return response()->json([
            'is_favorited' => $isFavorited,
            'message' => $isFavorited ? 'Добавлено в избранное.' : 'Удалено из избранного.',
        ]);
    }
}
