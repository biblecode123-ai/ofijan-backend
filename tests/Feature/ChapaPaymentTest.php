<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class ChapaPaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_chapa_payment_initialization()
    {
        $user = User::factory()->create(['department_id' => 1]);
        $plan = Plan::factory()->create(['price' => 100, 'is_active' => true]);

        // Mock Chapa API
        Http::fake([
            'api.chapa.co/*' => Http::response([
                'status' => 'success',
                'data' => ['checkout_url' => 'https://checkout.chapa.co/123']
            ], 200),
        ]);

        $response = $this->actingAs($user)->postJson('/api/v1/payments/chapa/initiate', [
            'plan_id' => $plan->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['checkout_url' => 'https://checkout.chapa.co/123']);
    }
}
