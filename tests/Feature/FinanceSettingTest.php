<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_finance_settings_page(): void
    {
        $response = $this->get('/settings/finance');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_finance_settings_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/settings/finance');

        $response->assertStatus(200);
        $response->assertSee('Preferensi Keuangan');
        $response->assertSee('Kategori Pengeluaran');
        $response->assertSee('Rekening', false);
        $response->assertSee('Material');
        $response->assertSee('BCA');
    }

    public function test_user_can_update_finance_settings(): void
    {
        $user = User::factory()->create();

        $newCategories = ['Filamen 3D', 'Maintenance', 'Listrik', 'Lainnya'];
        $newPaymentMethods = ['BCA Bisnis', 'QRIS Mandiri', 'Tunai Cash'];

        $response = $this->actingAs($user)->put('/settings/finance', [
            'expense_categories' => $newCategories,
            'payment_methods' => $newPaymentMethods,
        ]);

        $response->assertRedirect('/settings/finance');
        $response->assertSessionHas('success');

        $this->assertEquals($newCategories, Setting::getExpenseCategories());
        $this->assertEquals($newPaymentMethods, Setting::getPaymentMethods());
    }

    public function test_update_fails_when_categories_or_methods_are_empty_or_duplicate(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->put('/settings/finance', [
            'expense_categories' => ['Material', 'Material'], // duplikat
            'payment_methods' => ['BCA', 'BCA'], // duplikat
        ]);

        $response->assertSessionHasErrors(['expense_categories.0', 'payment_methods.0']);
    }

    public function test_expense_store_accepts_custom_categories_and_rejects_unlisted(): void
    {
        $user = User::factory()->create();

        Setting::set('finance_expense_categories', ['Sparepart', 'Operasional'], 'finance', 'json');

        // Valid category
        $validResponse = $this->actingAs($user)->post('/finance/expenses', [
            'expense_date' => now()->toDateString(),
            'name' => 'Nozzle 0.4mm',
            'category' => 'Sparepart',
            'quantity' => 2,
            'unit_price' => 25000,
        ]);

        $validResponse->assertRedirect('/finance/expenses');
        $validResponse->assertSessionHas('success');
        $this->assertDatabaseHas('expenses', [
            'name' => 'Nozzle 0.4mm',
            'category' => 'Sparepart',
            'total_amount' => 50000,
        ]);

        // Unlisted category
        $invalidResponse = $this->actingAs($user)->post('/finance/expenses', [
            'expense_date' => now()->toDateString(),
            'name' => 'Nozzle 0.4mm',
            'category' => 'KategoriTidakTerdaftar',
            'quantity' => 2,
            'unit_price' => 25000,
        ]);

        $invalidResponse->assertSessionHasErrors(['category']);
    }

    public function test_manual_income_store_accepts_custom_payment_methods_and_rejects_unlisted(): void
    {
        $user = User::factory()->create();

        Setting::set('finance_payment_methods', ['BCA Bisnis', 'QRIS Studio'], 'finance', 'json');

        // Valid payment method
        $validResponse = $this->actingAs($user)->post('/finance/incomes', [
            'income_date' => now()->toDateString(),
            'customer_name' => 'Budi',
            'description' => 'Cetak Prototipe',
            'amount' => 150000,
            'payment_method' => 'BCA Bisnis',
        ]);

        $validResponse->assertRedirect('/finance/incomes');
        $validResponse->assertSessionHas('success');
        $this->assertDatabaseHas('incomes', [
            'customer_name' => 'Budi',
            'payment_method' => 'BCA Bisnis',
            'amount' => 150000,
        ]);

        // Unlisted payment method
        $invalidResponse = $this->actingAs($user)->post('/finance/incomes', [
            'income_date' => now()->toDateString(),
            'customer_name' => 'Budi',
            'description' => 'Cetak Prototipe',
            'amount' => 150000,
            'payment_method' => 'Kripto',
        ]);

        $invalidResponse->assertSessionHasErrors(['payment_method']);
    }
}
