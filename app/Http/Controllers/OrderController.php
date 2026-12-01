<?php

namespace App\Http\Controllers;

use App\Models\Calculation;

class OrderController extends Controller
{
    public function index()
    {
        $search = request('q');

        $orders = Calculation::query()
            ->when($search, function ($query, $search) {
                $query->where('reference_no', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('orders.index', compact('orders', 'search'));
    }

    public function fix(Calculation $calculation)
    {
        $calculation->update([
            'status' => 'fixed',
            'fixed_at' => now(),
        ]);

        return back()->with('success', 'Order '.$calculation->reference_no.' berhasil dikonfirmasi.');
    }

    public function cancel(Calculation $calculation)
    {
        $calculation->update([
            'status' => 'cancelled',
            'fixed_at' => null,
        ]);

        return back()->with('success', 'Order '.$calculation->reference_no.' ditandai batal.');
    }
}
