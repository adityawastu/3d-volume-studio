<?php

namespace Tests\Feature;

use App\Models\Calculation;
use App\Models\Expense;
use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_dashboard_with_financial_metrics(): void
    {
        $user = User::factory()->create();

        // Create income this month
        Income::create([
            'reference_no' => 'INC-001',
            'source' => 'manual',
            'income_date' => now()->toDateString(),
            'customer_name' => 'John Doe',
            'description' => 'Direct Order 3D Print',
            'gross_amount' => 150000,
            'amount' => 150000,
            'payment_method' => 'BCA',
        ]);

        // Create expense this month
        Expense::create([
            'expense_date' => now()->toDateString(),
            'name' => 'PLA Filament Roll',
            'category' => 'Material',
            'quantity' => 1,
            'unit_price' => 120000,
            'total_amount' => 120000,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Keuangan');
        $response->assertSee('Total Pemasukan');
        $response->assertSee('Total Pengeluaran');
        $response->assertSee('Pemasukan Shopee');
        $response->assertSee('Pemasukan Manual');
        $response->assertSee('Direct Order 3D Print');
        $response->assertSee('PLA Filament Roll');
        $response->assertSee('Material');
        $response->assertSee('Grafik Pemasukan Bulanan');
        $response->assertSee('Grafik Pengeluaran Bulanan');
        $response->assertSee('incomeChart');
        $response->assertSee('expenseChart');

        // Ensure "Laba Bersih" is NOT in the dashboard
        $response->assertDontSee('Laba Bersih Kas');
    }

    public function test_user_can_filter_dashboard_by_month(): void
    {
        $user = User::factory()->create();

        // Income in past month (September 2026)
        Income::create([
            'reference_no' => 'INC-SEP',
            'source' => 'manual',
            'income_date' => '2026-09-15',
            'customer_name' => 'Past Customer',
            'description' => 'September Order',
            'gross_amount' => 200000,
            'amount' => 200000,
            'payment_method' => 'BCA',
        ]);

        // Income in current month (October 2026)
        Income::create([
            'reference_no' => 'INC-OCT',
            'source' => 'shopee',
            'income_date' => '2026-10-10',
            'customer_name' => 'October Customer',
            'description' => 'October Shopee Order',
            'gross_amount' => 300000,
            'amount' => 300000,
            'payment_method' => 'ShopeePay',
        ]);

        // Filter by September 2026
        $response = $this->actingAs($user)->get('/?month=2026-09');

        $response->assertStatus(200);
        $response->assertSee('Rp200.000');
        $response->assertSee('September Order');
        $response->assertDontSee('October Shopee Order');
    }

    public function test_user_can_filter_dashboard_by_date_range(): void
    {
        $user = User::factory()->create();

        Income::create([
            'reference_no' => 'INC-01',
            'source' => 'manual',
            'income_date' => '2026-05-10',
            'customer_name' => 'May Customer',
            'description' => 'May Order',
            'gross_amount' => 50000,
            'amount' => 50000,
            'payment_method' => 'BCA',
        ]);

        Income::create([
            'reference_no' => 'INC-02',
            'source' => 'manual',
            'income_date' => '2026-06-15',
            'customer_name' => 'June Customer',
            'description' => 'June Order',
            'gross_amount' => 75000,
            'amount' => 75000,
            'payment_method' => 'BCA',
        ]);

        $response = $this->actingAs($user)->get('/?start_date=2026-05-01&end_date=2026-05-31');

        $response->assertStatus(200);
        $response->assertSee('May Order');
        $response->assertDontSee('June Order');
    }

    public function test_user_can_view_all_time_metrics(): void
    {
        $user = User::factory()->create();

        Income::create([
            'reference_no' => 'INC-OLD',
            'source' => 'manual',
            'income_date' => '2025-01-01',
            'customer_name' => 'Old Customer',
            'description' => 'Old Transaction',
            'gross_amount' => 100000,
            'amount' => 100000,
            'payment_method' => 'BCA',
        ]);

        $response = $this->actingAs($user)->get('/?period=all');

        $response->assertStatus(200);
        $response->assertSee('Semua Waktu');
        $response->assertSee('Old Transaction');
    }

    public function test_user_can_confirm_order(): void
    {
        $user = User::factory()->create();

        $calculation = Calculation::create([
            'reference_no' => 'ORD-20261020-0002',
            'submission_token' => (string) Str::uuid(),
            'weight' => 100,
            'hours' => 4,
            'minutes' => 0,
            'total_minutes' => 240,
            'ratio' => 2.4,
            'method' => 'Harga per Gram',
            'base_price' => 60000,
            'fee' => 4950,
            'fixed_cost' => 3750,
            'price_per_item' => 68700,
            'total_price' => 68700,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->patch("/orders/{$calculation->id}/fix");

        $response->assertSessionHas('success');
        $this->assertEquals('fixed', $calculation->fresh()->status);
        $this->assertNotNull($calculation->fresh()->fixed_at);
    }

    public function test_user_can_cancel_order(): void
    {
        $user = User::factory()->create();

        $calculation = Calculation::create([
            'reference_no' => 'ORD-20261020-0003',
            'submission_token' => (string) Str::uuid(),
            'weight' => 100,
            'hours' => 4,
            'minutes' => 0,
            'total_minutes' => 240,
            'ratio' => 2.4,
            'method' => 'Harga per Gram',
            'base_price' => 60000,
            'fee' => 4950,
            'fixed_cost' => 3750,
            'price_per_item' => 68700,
            'total_price' => 68700,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->patch("/orders/{$calculation->id}/cancel");

        $response->assertSessionHas('success');
        $this->assertEquals('cancelled', $calculation->fresh()->status);
        $this->assertNull($calculation->fresh()->fixed_at);
    }
}
