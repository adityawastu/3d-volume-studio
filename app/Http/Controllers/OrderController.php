<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\TablePagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? trim($search) : '';

        $orders = Calculation::query()
            ->where('status', Calculation::STATUS_FIXED)
            ->when($search !== '', fn ($query) => $query->where('reference_no', 'like', '%'.$search.'%'))
            ->latest('fixed_at')
            ->latest('id')
            ->paginate(TablePagination::PER_PAGE)
            ->appends($search !== '' ? ['q' => $search] : []);

        return view('orders.index', compact('orders', 'search'));
    }

    public function fix(Calculation $calculation): RedirectResponse
    {
        if (! $this->recordPrintDecision($calculation, Calculation::STATUS_FIXED)) {
            return redirect()->route('calculator.index')->with('error', 'Keputusan cetak untuk perhitungan ini sudah disimpan.');
        }

        return redirect()->route('orders.index')->with('success', 'Order '.$calculation->reference_no.' berhasil dikonfirmasi.');
    }

    public function cancel(Calculation $calculation): RedirectResponse
    {
        if (! $this->recordPrintDecision($calculation, Calculation::STATUS_CANCELLED)) {
            return redirect()->route('calculator.index')->with('error', 'Keputusan cetak untuk perhitungan ini sudah disimpan.');
        }

        return redirect()->route('calculator.index')->with('success', 'Perhitungan '.$calculation->reference_no.' ditandai Tidak Dicetak.');
    }

    public function updatePrintStatus(Request $request, Calculation $calculation): RedirectResponse
    {
        abort_unless($calculation->status === Calculation::STATUS_FIXED, 404);

        $validated = $request->validate([
            'print_status' => ['required', 'string', Rule::in(array_keys(Calculation::PRINT_STATUS_LABELS))],
        ], [
            'print_status.*' => 'Pilih status cetak yang tersedia.',
        ]);

        $calculation->update($validated);

        $label = Calculation::PRINT_STATUS_LABELS[$validated['print_status']];

        return back(fallback: route('orders.index'))
            ->with('success', 'Status '.$calculation->reference_no.' diperbarui menjadi '.$label.'.');
    }

    private function recordPrintDecision(Calculation $calculation, string $status): bool
    {
        if ($calculation->status !== Calculation::STATUS_PENDING) {
            return $calculation->status === $status;
        }

        $changed = Calculation::query()->whereKey($calculation->id)
            ->where('status', Calculation::STATUS_PENDING)
            ->update(['status' => $status, 'fixed_at' => $status === Calculation::STATUS_FIXED ? now() : null]);

        return $changed > 0 || $calculation->refresh()->status === $status;
    }
}
