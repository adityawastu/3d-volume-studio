<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/finance/incomes');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_incomes_page(): void
    {
        $user = User::factory()->create();

        Income::create([
            'reference_no' => 'INC-20261021-0001',
            'source' => 'manual',
            'income_date' => now()->toDateString(),
            'customer_name' => 'Budi Santoso',
            'description' => 'Cetak Custom Bracket',
            'gross_amount' => 150000,
            'amount' => 150000,
            'payment_method' => 'Transfer',
            'notes' => 'Catatan order',
        ]);

        $response = $this->actingAs($user)->get('/finance/incomes');

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Cetak Custom Bracket');
        $response->assertSee('Rp150.000');
        $response->assertSee('Pemasukan (Bulan Ini)');
        $response->assertSee('Edit');
        $response->assertSee('Hapus');
    }

    public function test_cards_reflect_selected_month_filter(): void
    {
        $user = User::factory()->create();

        // Income in August 2026
        Income::create([
            'reference_no' => 'INC-20260801-0001',
            'source' => 'manual',
            'income_date' => '2026-08-15',
            'customer_name' => 'Agus',
            'description' => 'Proyek Agustus',
            'gross_amount' => 250000,
            'amount' => 250000,
            'payment_method' => 'Transfer',
        ]);

        Income::create([
            'reference_no' => 'INC-20260801-0002',
            'source' => 'shopee',
            'external_order_no' => 'SHP-AUG-01',
            'income_date' => '2026-08-20',
            'customer_name' => 'Shopee Buyer Aug',
            'description' => 'Pesanan Shopee',
            'gross_amount' => 120000,
            'amount' => 100000,
            'payment_method' => 'ShopeePay',
        ]);

        // Income in current month (October 2026)
        Income::create([
            'reference_no' => 'INC-20261001-0001',
            'source' => 'manual',
            'income_date' => '2026-10-01',
            'customer_name' => 'Okto',
            'description' => 'Proyek Oktober',
            'gross_amount' => 500000,
            'amount' => 500000,
            'payment_method' => 'Cash',
        ]);

        // Filter by August 2026
        $response = $this->actingAs($user)->get('/finance/incomes?month=2026-08');

        $response->assertStatus(200);
        $response->assertSee('Agustus 2026');
        // Total August is 250,000 + 100,000 = 350,000
        $response->assertSee('Rp350.000');
        // Shopee August is 100,000
        $response->assertSee('Rp100.000');
        // Manual August is 250,000
        $response->assertSee('Rp250.000');

        $response->assertSee('Proyek Agustus');
        $response->assertDontSee('Proyek Oktober');
    }

    public function test_user_can_create_manual_income(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/finance/incomes', [
            'income_date' => '2026-10-21',
            'customer_name' => 'Dewi Lestari',
            'description' => 'Miniatur Gedung 3D',
            'amount' => 450000,
            'payment_method' => 'QRIS',
            'notes' => 'Selesai 2 hari',
        ]);

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil disimpan.');

        $this->assertDatabaseHas('incomes', [
            'source' => 'manual',
            'customer_name' => 'Dewi Lestari',
            'description' => 'Miniatur Gedung 3D',
            'amount' => 450000,
            'payment_method' => 'QRIS',
            'notes' => 'Selesai 2 hari',
        ]);
    }

    public function test_user_can_update_manual_income(): void
    {
        $user = User::factory()->create();

        $income = Income::create([
            'reference_no' => 'INC-20261021-0002',
            'source' => 'manual',
            'income_date' => '2026-10-21',
            'customer_name' => 'Initial Name',
            'description' => 'Initial Desc',
            'gross_amount' => 100000,
            'amount' => 100000,
            'payment_method' => 'Cash',
            'notes' => 'Initial notes',
        ]);

        $response = $this->actingAs($user)->patch("/finance/incomes/{$income->id}", [
            'income_date' => '2026-10-22',
            'customer_name' => 'Updated Name',
            'description' => 'Updated Desc',
            'amount' => 175000,
            'payment_method' => 'Transfer',
            'notes' => 'Updated notes',
        ]);

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil diperbarui.');

        $this->assertDatabaseHas('incomes', [
            'id' => $income->id,
            'customer_name' => 'Updated Name',
            'description' => 'Updated Desc',
            'gross_amount' => 175000,
            'amount' => 175000,
            'payment_method' => 'Transfer',
            'notes' => 'Updated notes',
        ]);
    }

    public function test_user_can_delete_income(): void
    {
        $user = User::factory()->create();

        $income = Income::create([
            'reference_no' => 'INC-20261021-0003',
            'source' => 'manual',
            'income_date' => '2026-10-21',
            'customer_name' => 'To Delete',
            'description' => 'To Delete Desc',
            'gross_amount' => 50000,
            'amount' => 50000,
            'payment_method' => 'Cash',
        ]);

        $response = $this->actingAs($user)->delete("/finance/incomes/{$income->id}");

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil dihapus.');

        $this->assertDatabaseMissing('incomes', [
            'id' => $income->id,
        ]);
    }
}
