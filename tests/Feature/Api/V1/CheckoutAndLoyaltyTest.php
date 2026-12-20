<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ModifierType;
use App\Models\Category;
use App\Models\CoffeeShop;
use App\Models\Modifier;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CheckoutAndLoyaltyTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_customize_drinks_and_checkout_with_promo_and_bonuses(): void
    {
        $user = User::factory()->create(['bonus_balance' => 500, 'phone' => '+375291234567']);
        $shop = CoffeeShop::create([
            'name' => 'Центр',
            'address' => 'ул. Ленина, 1',
            'phone' => '+375290000000',
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee']);
        $latte = Product::create([
            'category_id' => $category->id,
            'name' => 'Latte',
            'slug' => 'latte',
            'base_price' => 10.00,
            'is_customizable' => true,
        ]);
        $shop->products()->attach($latte->id, ['is_available' => true]);

        $oatMilk = Modifier::create([
            'type' => ModifierType::Milk,
            'name' => 'Овсяное молоко',
            'price_adjustment' => 2.00,
        ]);
        $syrup = Modifier::create([
            'type' => ModifierType::Syrup,
            'name' => 'Карамель',
            'price_adjustment' => 1.00,
        ]);
        $latte->modifiers()->attach([$oatMilk->id, $syrup->id]);

        PromoCode::create([
            'code' => 'SALE10',
            'discount_percent' => 10,
            'is_active' => true,
        ]);

        Sanctum::actingAs($user);

        // Добавляем 1-й Латте с овсяным молоком (10 + 2 = 12.00)
        $this->postJson('/api/v1/cart/items', [
            'product_id' => $latte->id,
            'quantity' => 1,
            'modifiers' => [$oatMilk->id],
        ])->assertOk();

        // Добавляем 2-й Латте с карамелью (10 + 1 = 11.00) -> должна создаться отдельная строка в корзине
        $cartResponse = $this->postJson('/api/v1/cart/items', [
            'product_id' => $latte->id,
            'quantity' => 1,
            'modifiers' => [$syrup->id],
        ])->assertOk();

        $cartResponse->assertJsonCount(2, 'data.items');
        $cartResponse->assertJsonPath('data.subtotal', 23);

        // Оформляем заказ: subtotal = 23.00, промокод 10% (-2.30 -> 20.70), списываем 500 бонусов (-5.00 -> 15.70)
        $orderResponse = $this->postJson('/api/v1/orders', [
            'coffee_shop_id' => $shop->id,
            'delivery_type' => 'pickup',
            'promo_code' => 'SALE10',
            'bonus_to_spend' => 500,
        ]);

        $orderResponse->assertCreated()
            ->assertJsonPath('data.subtotal', 23)
            ->assertJsonPath('data.discount_amount', 2.3)
            ->assertJsonPath('data.bonus_spent', 500)
            ->assertJsonPath('data.total_price', 15.7);

        $this->assertEquals(0, $user->fresh()->bonus_balance);
        $this->assertDatabaseHas('bonus_transactions', [
            'user_id' => $user->id,
            'amount' => -500,
        ]);
    }

    public function test_checkout_fails_when_product_is_in_shop_stop_list(): void
    {
        $user = User::factory()->create(['phone' => '+375291234567']);
        $shop = CoffeeShop::create([
            'name' => 'Набережная',
            'address' => 'Набережная, 5',
            'phone' => '+375290000001',
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);
        $category = Category::create(['name' => 'Dessert', 'slug' => 'dessert']);
        $dessert = Product::create([
            'category_id' => $category->id,
            'name' => 'Churros',
            'slug' => 'churros',
            'base_price' => 8.00,
        ]);
        $shop->products()->attach($dessert->id, ['is_available' => false]);

        Sanctum::actingAs($user);

        $this->postJson('/api/v1/cart/items', [
            'product_id' => $dessert->id,
            'quantity' => 1,
        ])->assertOk();

        $this->postJson('/api/v1/orders', [
            'coffee_shop_id' => $shop->id,
            'delivery_type' => 'pickup',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['coffee_shop_id']);
    }
}
