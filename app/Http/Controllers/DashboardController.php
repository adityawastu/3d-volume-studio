<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Income;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        // dd(get_debug_type($request->user()));


        if (! $request->user()->isSuperAdmin()) {
            return redirect()->route('orders.index');
        }

        $period = $request->input('period', 'this_month');
        $selectedMonth = $request->input('month');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $queryStartDate = null;
        $queryEndDate = null;
        $periodLabel = '';

        if ($period === 'all') {
            $periodLabel = 'Semua Waktu';
            $selectedMonth = null;
            $startDate = null;
            $endDate = null;
        } elseif ($startDate && $endDate) {
            $period = 'custom';
            $queryStartDate = $startDate;
            $queryEndDate = $endDate;
            $periodLabel = Carbon::parse($startDate)->translatedFormat('d M Y').' - '.Carbon::parse($endDate)->translatedFormat('d M Y');
            $selectedMonth = null;
        } elseif ($selectedMonth && preg_match('/^(\d{4})-(\d{2})$/', $selectedMonth, $matches)) {
            $period = 'month';
            $carbonMonth = Carbon::createFromDate((int) $matches[1], (int) $matches[2], 1);
            $queryStartDate = $carbonMonth->copy()->startOfMonth()->toDateString();
            $queryEndDate = $carbonMonth->copy()->endOfMonth()->toDateString();
            $periodLabel = $carbonMonth->translatedFormat('F Y');
            $startDate = null;
            $endDate = null;
        } elseif ($period === 'last_month') {
            $lastMonth = now()->subMonth();
            $queryStartDate = $lastMonth->copy()->startOfMonth()->toDateString();
            $queryEndDate = $lastMonth->copy()->endOfMonth()->toDateString();
            $periodLabel = $lastMonth->translatedFormat('F Y');
            $selectedMonth = $lastMonth->format('Y-m');
            $startDate = null;
            $endDate = null;
        } elseif ($period === 'this_year') {
            $queryStartDate = now()->startOfYear()->toDateString();
            $queryEndDate = now()->endOfYear()->toDateString();
            $periodLabel = 'Tahun '.now()->year;
            $selectedMonth = null;
            $startDate = null;
            $endDate = null;
        } else {
            // Default: Bulan Ini
            $period = 'this_month';
            $queryStartDate = now()->startOfMonth()->toDateString();
            $queryEndDate = now()->endOfMonth()->toDateString();
            $periodLabel = now()->translatedFormat('F Y');
            $selectedMonth = now()->format('Y-m');
            $startDate = null;
            $endDate = null;
        }

        // Kueri Pemasukan
        $incomeBase = Income::query();
        if ($queryStartDate && $queryEndDate) {
            $incomeBase->whereBetween('income_date', [$queryStartDate, $queryEndDate]);
        }

        $incomeTotal = (float) (clone $incomeBase)->sum('amount');
        $shopeeIncome = (float) (clone $incomeBase)->where('source', 'shopee')->sum('amount');
        $manualIncome = (float) (clone $incomeBase)->where('source', 'manual')->sum('amount');
        $incomeCount = (int) (clone $incomeBase)->count();

        // Kueri Pengeluaran
        $expenseBase = Expense::query();
        if ($queryStartDate && $queryEndDate) {
            $expenseBase->whereBetween('expense_date', [$queryStartDate, $queryEndDate]);
        }

        $expenseTotal = (float) (clone $expenseBase)->sum('total_amount');
        $expenseCount = (int) (clone $expenseBase)->count();

        // Breakdown Pengeluaran per Kategori
        $expensesByCategory = (clone $expenseBase)
            ->selectRaw('category, sum(total_amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // Transaksi Keuangan Terbaru dalam Periode
        $latestIncomes = (clone $incomeBase)
            ->latest('income_date')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'type' => 'income',
                    'title' => $item->description ?: 'Pemasukan',
                    'subtitle' => $item->customer_name ?: ($item->source === 'shopee' ? 'Shopee Order' : 'Manual'),
                    'category' => $item->source === 'shopee' ? 'Shopee' : 'Manual',
                    'amount' => (float) $item->amount,
                    'date' => $item->income_date,
                ];
            });

        $latestExpenses = (clone $expenseBase)
            ->latest('expense_date')
            ->latest('id')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'type' => 'expense',
                    'title' => $item->name,
                    'subtitle' => $item->notes ?: $item->category,
                    'category' => $item->category,
                    'amount' => (float) $item->total_amount,
                    'date' => $item->expense_date,
                ];
            });

        $recentTransactions = $latestIncomes->concat($latestExpenses)
            ->sortByDesc('date')
            ->take(7);

        // Data Grafik Tren Masing-Masing Pemasukan & Pengeluaran
        $chart6Months = [];
        $short6Months = [];
        $income6m = [];
        $expense6m = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $y = $monthDate->year;
            $m = $monthDate->month;

            $inc = (float) Income::whereYear('income_date', $y)
                ->whereMonth('income_date', $m)
                ->sum('amount');

            $exp = (float) Expense::whereYear('expense_date', $y)
                ->whereMonth('expense_date', $m)
                ->sum('total_amount');

            $chart6Months[] = $monthDate->translatedFormat('M Y');
            $short6Months[] = strtoupper($monthDate->translatedFormat('M'));
            $income6m[] = $inc;
            $expense6m[] = $exp;
        }

        $chart12Months = [];
        $short12Months = [];
        $income12m = [];
        $expense12m = [];

        for ($i = 11; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $y = $monthDate->year;
            $m = $monthDate->month;

            $inc = (float) Income::whereYear('income_date', $y)
                ->whereMonth('income_date', $m)
                ->sum('amount');

            $exp = (float) Expense::whereYear('expense_date', $y)
                ->whereMonth('expense_date', $m)
                ->sum('total_amount');

            $chart12Months[] = $monthDate->translatedFormat('M Y');
            $short12Months[] = strtoupper($monthDate->translatedFormat('M'));
            $income12m[] = $inc;
            $expense12m[] = $exp;
        }

        $chartData = [
            'labels' => $short6Months,
            'full_labels' => $chart6Months,
            'income' => $income6m,
            'expense' => $expense6m,
            'labels_6m' => $short6Months,
            'full_labels_6m' => $chart6Months,
            'income_6m' => $income6m,
            'expense_6m' => $expense6m,
            'labels_12m' => $short12Months,
            'full_labels_12m' => $chart12Months,
            'income_12m' => $income12m,
            'expense_12m' => $expense12m,
            'total_income_6m' => array_sum($income6m),
            'total_expense_6m' => array_sum($expense6m),
            'total_income_12m' => array_sum($income12m),
            'total_expense_12m' => array_sum($expense12m),
        ];

        $summary = [
            'income' => $incomeTotal,
            'income_shopee' => $shopeeIncome,
            'income_manual' => $manualIncome,
            'income_count' => $incomeCount,
            'expense' => $expenseTotal,
            'expense_count' => $expenseCount,
            'period' => $period,
            'period_label' => $periodLabel,
            'selected_month' => $selectedMonth,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];

        return view('dashboard.index', compact('summary', 'expensesByCategory', 'recentTransactions', 'chartData'));
    }
}
