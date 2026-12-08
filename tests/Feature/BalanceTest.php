<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/finance/balance')->assertRedirect('/login');
    }

    public function test_admin_cannot_access_balance(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/finance/balance')
            ->assertForbidden();
    }

    public function test_super_admin_can_view_all_time_balance_and_transactions_in_date_order(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        Income::create([
            'income_date' => '2026-12-02',
            'source' => Income::SOURCE_BANK_TRANSFER,
            'notes' => 'Pembayaran Prototipe',
            'amount' => 40000.25,
        ]);
        Income::create([
            'income_date' => '2026-12-05',
            'source' => Income::SOURCE_SHOPEE,
            'notes' => 'Pesanan Model Miniatur',
            'amount' => 120000.50,
        ]);
        Expense::create([
            'expense_date' => '2026-12-01',
            'name' => 'Biaya Kemasan',
            'category' => 'Packaging',
            'total_amount' => 9750.50,
        ]);
        Expense::create([
            'expense_date' => '2026-12-04',
            'name' => 'Filamen <b>PLA</b>',
            'category' => 'Material',
            'total_amount' => 25000,
        ]);

        $response = $this->actingAs($superAdmin)->get('/finance/balance');

        $response->assertOk()
            ->assertSeeInOrder([
                'href="'.url('/finance/balance').'"',
                'href="'.url('/finance/incomes').'"',
                'href="'.url('/finance/expenses').'"',
            ], false)
            ->assertSeeTextInOrder(['Saldo Uang', 'Rp125.250,25', 'Riwayat Transaksi Keuangan'])
            ->assertSeeInOrder([
                'Pesanan Model Miniatur',
                '+Rp120.000,50',
                'Filamen &lt;b&gt;PLA&lt;/b&gt;',
                '-Rp25.000',
                'Pembayaran Prototipe',
                'Transfer Bank',
                'Biaya Kemasan',
            ], false)
            ->assertDontSee('Filamen <b>PLA</b>', false);
    }

    public function test_combined_history_is_paginated_without_changing_the_balance(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        foreach (range(1, 10) as $number) {
            Income::create([
                'income_date' => '2026-12-05',
                'source' => Income::SOURCE_SHOPEE,
                'notes' => "Pesanan paginasi #{$number}",
                'amount' => 1500,
            ]);
        }

        Expense::create([
            'expense_date' => '2026-12-01',
            'name' => 'Pengeluaran di halaman kedua',
            'category' => 'Material',
            'total_amount' => 5000,
        ]);

        $this->actingAs($superAdmin)->get('/finance/balance')
            ->assertOk()
            ->assertSee('Rp10.000')
            ->assertSee('href="'.url('/finance/balance?page=2').'"', false)
            ->assertDontSee('Pengeluaran di halaman kedua');

        $this->get('/finance/balance?page=2')
            ->assertOk()
            ->assertSee('Rp10.000')
            ->assertSee('Pengeluaran di halaman kedua')
            ->assertDontSee('Pesanan paginasi');
    }

    public function test_balance_is_zero_without_transactions(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get('/finance/balance')
            ->assertOk()
            ->assertSeeTextInOrder(['Saldo Uang', 'Rp0', 'Belum Ada Transaksi Keuangan']);
    }
}
