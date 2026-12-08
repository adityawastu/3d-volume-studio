<?php

namespace Tests\Feature;

use App\Models\Calculation;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SettingCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_settings_page(): void
    {
        $response = $this->get('/settings/calculator');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/settings/calculator');

        $response->assertStatus(200);
        $response->assertSee('Tarif Dasar');
        $response->assertSee('Simulasi Interaktif');
    }

    public function test_user_can_update_calculator_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/settings/calculator', [
            'price_per_gram' => 800,
            'price_per_hour' => 30000,
            'ratio_limit' => 3.0,
            'fixed_cost' => 5000,
            'fee_percentage' => 10,
            'shopee_unit_price' => 800,
        ]);

        $response->assertRedirect('/settings/calculator');
        $response->assertSessionHas('success');

        $this->assertEquals(800, Setting::get('calculator_price_per_gram'));
        $this->assertEquals(30000, Setting::get('calculator_price_per_hour'));
        $this->assertEquals(3.0, Setting::get('calculator_ratio_limit'));
        $this->assertEquals(5000, Setting::get('calculator_fixed_cost'));
        $this->assertEquals(10, Setting::get('calculator_fee_percentage'));
        $this->assertEquals(800, Setting::get('calculator_shopee_unit_price'));
    }

    public function test_calculator_applies_custom_rates_from_settings(): void
    {
        $user = User::factory()->create();

        // Set custom rates
        Setting::set('calculator_price_per_gram', 1000, 'calculator', 'float');
        Setting::set('calculator_price_per_hour', 40000, 'calculator', 'float');
        Setting::set('calculator_ratio_limit', 3.0, 'calculator', 'float');
        Setting::set('calculator_fixed_cost', 5000, 'calculator', 'float');
        Setting::set('calculator_fee_percentage', 10.0, 'calculator', 'float');
        Setting::set('calculator_shopee_unit_price', 1000, 'calculator', 'float');

        // Test calculation where ratio < 3.0 (e.g. 50g, 50 minutes => ratio = 1.0)
        // Base price = 50 * 1000 = 50,000
        // Fee (10%) = 5,000
        // Fixed cost = 5,000
        // Total price = 60,000
        $token = (string) Str::uuid();

        $response = $this->actingAs($user)->post('/calculator', [
            'submission_token' => $token,
            'weight' => 50,
            'hours' => 0,
            'minutes' => 50,
        ]);

        $calculation = Calculation::where('submission_token', $token)->firstOrFail();
        $response->assertRedirect("/calculator/{$calculation->id}");

        $response = $this->get("/calculator/{$calculation->id}")->assertOk();
        $response->assertViewHas('basePrice', 50000.0);
        $response->assertViewHas('fee', 5000.0);
        $response->assertViewHas('fixedCost', 5000.0);
        $response->assertViewHas('totalPrice', 60000.0);
        $response->assertViewHas('method', 'Harga per Gram');
    }
}
