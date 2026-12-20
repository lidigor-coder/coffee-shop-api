<?php

namespace Tests\Feature\Api\V1;

use App\Mail\WelcomePromoMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CatalogAndSubscribeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_subscribe_and_receive_queued_15_percent_promo_email(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/v1/subscribe', [
            'email' => 'lover@coffee.local',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('subscribers', ['email' => 'lover@coffee.local']);
        $this->assertDatabaseHas('promo_codes', ['discount_percent' => 15, 'max_uses' => 1]);

        Mail::assertQueued(WelcomePromoMail::class, function (WelcomePromoMail $mail) {
            return $mail->hasTo('lover@coffee.local') && $mail->promoCode->discount_percent === 15;
        });
    }
}
