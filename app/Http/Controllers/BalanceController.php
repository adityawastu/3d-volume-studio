<?php

namespace App\Http\Controllers;

use App\FinanceTransactions;
use Illuminate\View\View;

class BalanceController extends Controller
{
    public function index(): View
    {
        $balance = FinanceTransactions::allTimeBalance();
        $transactions = FinanceTransactions::paginate();

        return view('finance.balance', compact('balance', 'transactions'));
    }
}
