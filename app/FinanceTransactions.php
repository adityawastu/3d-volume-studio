<?php

namespace App;

use App\Models\Expense;
use App\Models\Income;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use stdClass;

class FinanceTransactions
{
    public static function allTimeBalance(): float
    {
        return round((float) Income::sum('amount') - (float) Expense::sum('total_amount'), 2);
    }

    /**
     * @return LengthAwarePaginator<int, stdClass>
     */
    public static function paginate(?string $startDate = null, ?string $endDate = null): LengthAwarePaginator
    {
        $incomes = Income::query()
            ->select('id', 'income_date as date', 'created_at', 'amount', 'notes as title', 'source as category')
            ->selectRaw("'income' as type, NULL as subtitle")
            ->toBase();

        $expenses = Expense::query()
            ->select('id', 'expense_date as date', 'created_at', 'total_amount as amount', 'name as title', 'category')
            ->selectRaw("'expense' as type, notes as subtitle")
            ->toBase();

        if ($startDate !== null && $endDate !== null) {
            $incomes->whereBetween('income_date', [$startDate, $endDate]);
            $expenses->whereBetween('expense_date', [$startDate, $endDate]);
        }

        return DB::query()
            ->fromSub($incomes->unionAll($expenses), 'transactions')
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->orderBy('type')
            ->paginate(TablePagination::PER_PAGE)
            ->through(function (stdClass $transaction): stdClass {
                if ($transaction->type === 'income') {
                    $transaction->title = $transaction->title ?: 'Pemasukan';
                    $transaction->category = Income::SOURCE_LABELS[$transaction->category] ?? $transaction->category;
                }

                $transaction->subtitle = $transaction->subtitle ?: $transaction->category;

                return $transaction;
            });
    }
}
