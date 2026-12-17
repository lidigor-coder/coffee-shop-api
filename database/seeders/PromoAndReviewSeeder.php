<?php

namespace Database\Seeders;

use App\Models\PromoCode;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class PromoAndReviewSeeder extends Seeder
{
    public function run(): void
    {
        PromoCode::updateOrCreate(
            ['code' => 'WELCOME15'],
            [
                'discount_percent' => 15,
                'max_uses' => 100,
                'used_count' => 0,
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ]
        );

        $customer = User::where('email', 'customer@coffee.local')->first();

        if ($customer && Review::count() === 0) {
            Review::create([
                'user_id' => $customer->id,
                'rating' => 5,
                'comment' => 'Лучший Dalgona Coffee в городе! Очень удобно заказывать через приложение и списывать бонусы.',
                'is_approved' => true,
            ]);

            Review::create([
                'user_id' => $customer->id,
                'rating' => 5,
                'comment' => 'Шоколадный тирамису просто тает во рту, а персонал на Советской всегда приветливый.',
                'is_approved' => true,
            ]);
        }
    }
}
