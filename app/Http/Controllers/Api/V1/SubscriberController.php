<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Mail\WelcomePromoMail;
use App\Models\PromoCode;
use App\Models\Subscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SubscriberController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:subscribers,email'],
        ]);

        $promoCode = PromoCode::create([
            'code' => 'COFFEE15-' . strtoupper(Str::random(6)),
            'discount_percent' => 15,
            'max_uses' => 1,
            'used_count' => 0,
            'expires_at' => now()->addDays(30),
            'is_active' => true,
        ]);

        Subscriber::create([
            'email' => $validated['email'],
            'promo_code_id' => $promoCode->id,
            'subscribed_at' => now(),
        ]);

        Mail::to($validated['email'])->send(new WelcomePromoMail($promoCode));

        return response()->json([
            'message' => 'Вы успешно подписались! Промокод на скидку 15% отправлен на вашу почту.',
        ], 201);
    }
}
