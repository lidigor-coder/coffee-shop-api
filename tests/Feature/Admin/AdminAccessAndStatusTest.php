<?php

namespace Tests\Feature\Admin;

use App\Enums\DeliveryType;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\CoffeeShop;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessAndStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => UserRole::Customer]);

        $this->actingAs($customer)
            ->get('/admin/orders')
            ->assertForbidden();
    }

    public function test_completing_order_in_admin_accrues_cashback_bonuses_to_user(): void
    {
        $barista = User::factory()->create(['role' => UserRole::Barista]);
        $customer = User::factory()->create(['role' => UserRole::Customer, 'bonus_balance' => 0]);
        $shop = CoffeeShop::create([
            'name' => 'Центр',
            'address' => 'ул. Ленина, 1',
            'phone' => '+375290000000',
            'opening_time' => '08:00',
            'closing_time' => '22:00',
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'coffee_shop_id' => $shop->id,
            'status' => OrderStatus::Preparing,
            'delivery_type' => DeliveryType::Pickup,
            'customer_name' => $customer->name,
            'customer_phone' => '+375291112233',
            'subtotal' => 20.00,
            'discount_amount' => 0,
            'bonus_spent' => 0,
            'bonus_earned' => 100,
            'total_price' => 20.00,
        ]);

        $this->actingAs($barista)
            ->patch("/admin/orders/{$order->id}/status", [
                'status' => OrderStatus::Completed->value,
            ])
            ->assertRedirect();

        $this->assertEquals(OrderStatus::Completed, $order->fresh()->status);
        $this->assertEquals(100, $customer->fresh()->bonus_balance);
        $this->assertDatabaseHas('bonus_transactions', [
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'amount' => 100,
        ]);
    }
}
