<?php

namespace Tests\Feature;

use App\Models\Calculation;
use App\Models\Expense;
use App\Models\Income;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class TablePaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_tables_paginate_ten_rows_and_keep_the_active_filters(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        User::factory()->admin()->count(10)->create();

        foreach (range(1, 11) as $number) {
            Calculation::create([
                'reference_no' => "PAGE-{$number}",
                'weight' => 10,
                'hours' => 0,
                'minutes' => 5,
                'total_minutes' => 5,
                'ratio' => 0.5,
                'method' => 'Harga per Gram',
                'base_price' => 6000,
                'fee' => 0,
                'fixed_cost' => 0,
                'price_per_item' => 6000,
                'total_price' => 6000,
                'status' => Calculation::STATUS_FIXED,
                'fixed_at' => '2026-05-20 12:00:00',
            ]);

            Income::create([
                'income_date' => '2026-05-20',
                'source' => Income::SOURCE_SHOPEE,
                'notes' => "Pemasukan paginasi {$number}",
                'amount' => 1000,
            ]);

            Expense::create([
                'expense_date' => '2026-05-20',
                'name' => "Pengeluaran paginasi {$number}",
                'category' => 'Material',
                'total_amount' => 500,
            ]);
        }

        Income::create([
            'income_date' => '2026-06-01',
            'source' => Income::SOURCE_SHOPEE,
            'notes' => 'Transaksi di luar periode',
            'amount' => 1000,
        ]);

        $this->actingAs($superAdmin);

        $tables = [
            ['/calculator', 'calculations', [], 11],
            ['/orders', 'orders', ['q' => 'PAGE-'], 11],
            ['/finance/balance', 'transactions', [], 23],
            ['/finance/incomes', 'incomes', ['q' => 'paginasi', 'month' => '2026-05'], 11],
            ['/finance/expenses', 'expenses', ['q' => 'paginasi', 'month' => '2026-05'], 11],
            ['/settings/users', 'users', ['tab' => 'team'], 11],
            ['/', 'recentTransactions', ['start_date' => '2026-05-01', 'end_date' => '2026-05-31'], 22],
        ];

        foreach ($tables as [$path, $viewKey, $filters, $total]) {
            $url = $path.($filters === [] ? '' : '?'.http_build_query($filters));

            $response = $this->get($url)->assertOk()->assertSee('aria-label="Paginasi"', false);
            $paginator = $response->viewData($viewKey);

            $this->assertInstanceOf(LengthAwarePaginator::class, $paginator, $path);
            $this->assertSame(10, $paginator->perPage(), $path);
            $this->assertCount(10, $paginator, $path);
            $this->assertSame($total, $paginator->total(), $path);

            $nextPageUrl = $paginator->nextPageUrl();
            $this->assertNotNull($nextPageUrl, $path);
            parse_str(parse_url($nextPageUrl, PHP_URL_QUERY) ?? '', $nextQuery);
            $this->assertSame([...$filters, 'page' => '2'], $nextQuery, $path);

            $secondPage = $this->get($path.'?'.http_build_query($nextQuery))->assertOk()->viewData($viewKey);
            $this->assertSame(2, $secondPage->currentPage(), $path);
            $this->assertCount(min(10, $total - 10), $secondPage, $path);
        }
    }
}
