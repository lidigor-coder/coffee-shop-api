<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CoffeeShopResource;
use App\Models\CoffeeShop;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CoffeeShopController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $shops = CoffeeShop::where('is_active', true)->get();

        return CoffeeShopResource::collection($shops);
    }
}
