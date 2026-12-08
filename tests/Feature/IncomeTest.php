<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

        $income = Income::create([
            'source' => 'manual',
            'income_date' => now()->toDateString(),
            'amount' => 150000,
            'notes' => 'Catatan order',
        ]);
        DB::table('income_legacy_details')->insert([
            'income_id' => $income->id,
            'reference_no' => 'INC-20261021-0001',
            'description' => 'Cetak Custom Bracket',
        ]);

        $response = $this->actingAs($user)->get('/finance/incomes');

        $response->assertStatus(200);
        $response->assertSee('Tambah Pemasukan');
        $response->assertDontSee('Keterangan');
        $response->assertSee('Sumber Pesanan');
        $response->assertSee('Transfer Bank');
        $response->assertDontSee('Input Manual');
        $response->assertDontSee('Import Excel Shopee');
        $response->assertDontSee('Cetak Custom Bracket');
        $response->assertDontSee('INC-20261021-0001');
        $response->assertSee('Catatan order');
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
            'source' => 'transfer_bank',
            'income_date' => '2026-08-31',
            'notes' => 'Proyek Agustus',
            'amount' => 250000,
        ]);

        Income::create([
            'source' => 'shopee',
            'income_date' => '2026-08-20',
            'notes' => 'Pesanan Shopee',
            'amount' => 100000,
        ]);

        // Income in current month (October 2026)
        Income::create([
            'source' => 'manual',
            'income_date' => '2026-10-01',
            'notes' => 'Proyek Oktober',
            'amount' => 500000,
        ]);

        // Filter by August 2026
        $response = $this->actingAs($user)->get('/finance/incomes?month=2026-08');

        $response->assertStatus(200);
        $response->assertSee('Agustus 2026');
        // Total August is 250,000 + 100,000 = 350,000
        $response->assertSee('Rp350.000');
        // Shopee August is 100,000
        $response->assertSee('Rp100.000');
        $response->assertViewHas('bankTransferPeriod', fn ($total) => (float) $total === 250000.0);

        $response->assertSee('Proyek Agustus');
        $response->assertDontSee('Proyek Oktober');
    }

    public function test_user_can_record_shopee_income_without_an_import_file(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/finance/incomes', [
            'income_date' => '2026-10-21',
            'amount' => '450000.25',
            'source' => 'shopee',
            'notes' => 'Selesai 2 hari',
        ]);

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil disimpan.');

        $this->assertDatabaseHas('incomes', [
            'source' => 'shopee',
            'amount' => 450000.25,
            'notes' => 'Selesai 2 hari',
        ]);
    }

    public function test_user_can_reclassify_legacy_income_as_bank_transfer_without_losing_its_details(): void
    {
        $user = User::factory()->create();

        $income = Income::create([
            'source' => 'manual',
            'income_date' => '2026-10-21',
            'amount' => 100000,
            'notes' => 'Initial notes',
        ]);
        $legacyDetails = [
            'income_id' => $income->id,
            'reference_no' => 'INC-20261021-0002',
            'customer_name' => 'Initial Name',
            'description' => 'Initial Desc',
            'gross_amount' => 100000,
            'payment_method' => 'Cash',
        ];
        DB::table('income_legacy_details')->insert($legacyDetails);

        $response = $this->actingAs($user)->patch("/finance/incomes/{$income->id}", [
            'income_date' => '2026-10-22',
            'amount' => 175000,
            'source' => 'transfer_bank',
            'notes' => 'Updated notes',
        ]);

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil diperbarui.');

        $this->assertDatabaseHas('incomes', [
            'id' => $income->id,
            'source' => 'transfer_bank',
            'amount' => 175000,
            'notes' => 'Updated notes',
        ]);
        $this->assertDatabaseHas('income_legacy_details', $legacyDetails);
    }

    public function test_user_can_record_and_filter_bank_transfer_income_without_notes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/finance/incomes', [
            'income_date' => '2026-10-31',
            'amount' => 250000,
            'source' => 'transfer_bank',
        ])->assertRedirect('/finance/incomes');

        $this->assertDatabaseHas('incomes', [
            'amount' => 250000,
            'source' => 'transfer_bank',
            'notes' => null,
        ]);

        $this->get('/finance/incomes?source=transfer_bank&month=2026-10')
            ->assertOk()
            ->assertSee('data-income-label="Rp250.000 pada 31/10/2026"', false);

        $this->get('/finance/incomes?source=shopee&month=2026-10')
            ->assertOk()
            ->assertDontSee('31/10/2026');
    }

    public function test_multiple_incomes_can_be_saved_without_reference_numbers(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach ([100000, 200000] as $amount) {
            $this->post('/finance/incomes', [
                'income_date' => '2026-10-21',
                'amount' => $amount,
                'source' => 'shopee',
            ])->assertRedirect('/finance/incomes')->assertSessionHas('success');
        }

        $this->assertDatabaseCount('incomes', 2);
        $this->assertDatabaseCount('income_legacy_details', 0);
    }

    public function test_store_rejects_invalid_date_amount_and_source(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from('/finance/incomes')->post('/finance/incomes', [
            'income_date' => '2026-02-30',
            'amount' => '10000000000000.00',
            'source' => 'manual',
        ])->assertRedirect('/finance/incomes')
            ->assertSessionHasErrors(['income_date', 'amount', 'source']);

        $this->assertDatabaseCount('incomes', 0);
    }

    public function test_invalid_edit_returns_to_the_selected_income_form(): void
    {
        $user = User::factory()->create();
        $income = Income::create([
            'source' => 'shopee',
            'income_date' => '2026-10-21',
            'amount' => 100000,
        ]);
        $editUrl = route('finance.incomes.index', ['edit' => $income->id]);

        $this->actingAs($user)->from($editUrl)->patch(route('finance.incomes.update', $income), [
            'income_date' => '2026-10-21',
            'notes' => 'Perubahan belum tersimpan',
            'amount' => '-12',
            'source' => 'shopee',
        ])->assertRedirect($editUrl)->assertSessionHasErrors(['amount' => 'Nominal minimal Rp0.']);

        $this->withCookie(config('session.cookie'), session()->getId())->get($editUrl)->assertOk()
            ->assertSee('Edit Pemasukan')
            ->assertDontSee('id="income-description"', false)
            ->assertSee('Nominal minimal Rp0.')
            ->assertSee('Perubahan belum tersimpan');
        $this->assertDatabaseHas('incomes', ['id' => $income->id, 'amount' => 100000, 'notes' => null]);
    }

    public function test_migration_reclassifies_only_legacy_entries_explicitly_marked_as_bank_transfers(): void
    {
        $archive = require database_path('migrations/2026_12_07_165004_archive_legacy_income_details.php');
        $archive->down();

        foreach ([
            ['reference_no' => 'INC-TRANSFER', 'source' => 'manual', 'payment_method' => 'Transfer'],
            ['reference_no' => 'INC-CASH', 'source' => 'manual', 'payment_method' => 'Tunai'],
            ['reference_no' => 'INC-SHOPEE', 'source' => 'shopee', 'payment_method' => 'Transfer', 'external_order_no' => 'SHP-01'],
        ] as $income) {
            DB::table('incomes')->insert([...$income, 'income_date' => '2026-10-21', 'amount' => 75000]);
        }

        $migration = require database_path('migrations/2026_12_07_162633_classify_existing_bank_transfer_incomes.php');
        $migration->up();

        $this->assertDatabaseHas('incomes', ['reference_no' => 'INC-TRANSFER', 'source' => 'transfer_bank', 'amount' => 75000]);
        $this->assertDatabaseHas('incomes', ['reference_no' => 'INC-CASH', 'source' => 'manual']);
        $this->assertDatabaseHas('incomes', ['reference_no' => 'INC-SHOPEE', 'source' => 'shopee', 'external_order_no' => 'SHP-01']);
    }

    public function test_migration_preserves_historical_details_outside_the_income_table(): void
    {
        $archive = require database_path('migrations/2026_12_07_165004_archive_legacy_income_details.php');
        $archive->down();
        $legacyDetails = [
            'reference_no' => 'INC-LEGACY',
            'external_order_no' => 'SHOPEE-LEGACY',
            'order_date' => '2026-10-19',
            'released_at' => '2026-10-21',
            'customer_name' => 'Pelanggan lama',
            'description' => 'Keterangan lama',
            'gross_amount' => 85000,
            'payment_method' => 'ShopeePay',
            'shipping_service' => 'Reguler',
            'courier' => 'Kurir lama',
        ];
        $income = ['source' => 'shopee', 'income_date' => '2026-10-21', 'amount' => 75000, 'notes' => 'Catatan lama'];
        $incomeId = DB::table('incomes')->insertGetId([...$income, ...$legacyDetails]);

        $archive->up();

        $this->assertEqualsCanonicalizing(
            ['id', 'income_date', 'amount', 'source', 'notes', 'created_at', 'updated_at'],
            Schema::getColumnListing('incomes')
        );
        $this->assertDatabaseHas('incomes', ['id' => $incomeId, ...$income]);
        $this->assertDatabaseHas('income_legacy_details', ['income_id' => $incomeId, ...$legacyDetails]);

        $archive->down();

        $this->assertDatabaseHas('incomes', ['id' => $incomeId, ...$income, ...$legacyDetails]);
    }

    public function test_imported_shopee_income_keeps_its_original_import_details(): void
    {
        $user = User::factory()->create();
        $income = Income::create([
            'source' => 'shopee',
            'income_date' => '2026-10-21',
            'amount' => 75000,
        ]);
        $legacyDetails = [
            'income_id' => $income->id,
            'external_order_no' => 'SHP-IMPORTED-01',
            'gross_amount' => 85000,
        ];
        DB::table('income_legacy_details')->insert($legacyDetails);

        $this->actingAs($user)->patch(route('finance.incomes.update', $income), [
            'income_date' => '2026-10-22',
            'amount' => 100000,
            'source' => 'transfer_bank',
        ])->assertForbidden();

        $this->assertDatabaseHas('incomes', [
            'id' => $income->id,
            'source' => 'shopee',
            'amount' => 75000,
        ]);
        $this->assertDatabaseHas('income_legacy_details', $legacyDetails);
    }

    public function test_user_can_delete_income(): void
    {
        $user = User::factory()->create();

        $income = Income::create([
            'source' => 'manual',
            'income_date' => '2026-10-21',
            'amount' => 50000,
        ]);

        $response = $this->actingAs($user)->delete("/finance/incomes/{$income->id}");

        $response->assertRedirect('/finance/incomes');
        $response->assertSessionHas('success', 'Pemasukan berhasil dihapus.');

        $this->assertDatabaseMissing('incomes', [
            'id' => $income->id,
        ]);
    }
}
