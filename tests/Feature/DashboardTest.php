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
            'source' => 'transfer_bank',
            'income_date' => now()->toDateString(),
            'notes' => 'Direct Order 3D Print',
            'amount' => 150000,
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
        $response->assertSeeTextInOrder(['Total Pemasukan', 'Total Pengeluaran', 'Saldo Uang', 'Rp30.000']);
        $response->assertViewHas('summary', fn (array $summary) => $summary['income'] === 150000.0);
        $response->assertSee('Transfer Bank');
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
            'source' => 'manual',
            'income_date' => '2026-09-15',
            'notes' => 'September Order',
            'amount' => 200000,
        ]);

        // Income in current month (October 2026)
        Income::create([
            'source' => 'shopee',
            'income_date' => '2026-10-10',
            'notes' => 'October Shopee Order',
            'amount' => 300000,
        ]);

        Expense::create([
            'expense_date' => '2026-09-21',
            'name' => 'September Filament',
            'category' => 'Material',
            'quantity' => 1,
            'unit_price' => 250000.75,
            'total_amount' => 250000.75,
        ]);

        Expense::create([
            'expense_date' => '2026-10-14',
            'name' => 'October Filament',
            'category' => 'Material',
            'quantity' => 1,
            'unit_price' => 400000,
            'total_amount' => 400000,
        ]);

        // Filter by September 2026
        $response = $this->actingAs($user)->get('/?month=2026-09');

        $response->assertStatus(200);
        $response->assertSeeTextInOrder(['Total Pemasukan', 'Rp200.000', 'Total Pengeluaran', 'Rp250.001', 'Saldo Uang', '-Rp150.000,75']);
        $response->assertSee('September Order');
        $response->assertDontSee('October Shopee Order');
    }

    public function test_user_can_filter_dashboard_by_date_range(): void
    {
        $user = User::factory()->create();

        Income::create([
            'source' => 'manual',
            'income_date' => '2026-05-10',
            'notes' => 'May Order',
            'amount' => 50000,
        ]);

        Income::create([
            'source' => 'manual',
            'income_date' => '2026-06-15',
            'notes' => 'June Order',
            'amount' => 75000,
        ]);

        $response = $this->actingAs($user)->get('/?start_date=2026-05-01&end_date=2026-05-31');

        $response->assertStatus(200);
        $response->assertSeeTextInOrder(['Total Pemasukan', 'Rp50.000', 'Saldo Uang', 'Rp125.000']);
        $response->assertSee('May Order');
        $response->assertDontSee('June Order');
    }

    public function test_user_can_view_all_time_metrics(): void
    {
        $user = User::factory()->create();

        Income::create([
            'source' => 'manual',
            'income_date' => '2025-01-01',
            'notes' => 'Old Transaction',
            'amount' => 100000,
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
