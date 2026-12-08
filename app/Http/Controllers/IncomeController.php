<?php

namespace App\Http\Controllers;

use App\Models\Income;
use App\TablePagination;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IncomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $search = is_string($search) ? $search : null;
        $selectedSource = $request->query('source');
        $selectedSource = is_string($selectedSource) && isset(Income::SOURCE_LABELS[$selectedSource])
            ? $selectedSource : null;
        $selectedMonth = $request->query('month');
        $selectedMonth = is_string($selectedMonth) && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $selectedMonth)
            ? $selectedMonth : null;

        $month = now()->startOfMonth();
        if ($selectedMonth !== null) {
            $month = Carbon::createFromFormat('!Y-m', $selectedMonth);
        }

        $periodLabel = $selectedMonth === null ? 'Bulan Ini' : $month->locale('id')->translatedFormat('F Y');
        $periodStart = $month->toDateString();
        $nextPeriodStart = $month->copy()->addMonth()->toDateString();

        $incomes = Income::query()
            ->when($search !== null && $search !== '', fn (Builder $query) => $query->where('notes', 'like', '%'.$search.'%'))
            ->when($selectedSource, fn (Builder $query, string $source) => $query->where('source', $source))
            ->when($selectedMonth, fn (Builder $query) => $query
                ->where('income_date', '>=', $periodStart)
                ->where('income_date', '<', $nextPeriodStart))
            ->latest('income_date')
            ->latest('id')
            ->paginate(TablePagination::PER_PAGE)
            ->appends($request->only('q', 'source', 'month'));

        $importedIncomeIds = $this->legacyImports()
            ->whereIn('income_id', $incomes->getCollection()->modelKeys())
            ->pluck('income_id')
            ->flip();

        $summary = Income::where('income_date', '>=', $periodStart)->where('income_date', '<', $nextPeriodStart);
        $totalPeriod = (clone $summary)->sum('amount');
        $shopeePeriod = (clone $summary)->where('source', Income::SOURCE_SHOPEE)->sum('amount');
        $bankTransferPeriod = (clone $summary)->where('source', Income::SOURCE_BANK_TRANSFER)->sum('amount');

        $editingIncome = null;
        if ($request->filled('edit')) {
            $editId = $request->query('edit');
            abort_unless(is_string($editId) && ctype_digit($editId), 404);

            $editingIncome = Income::findOrFail($editId);
            $this->ensureIncomeIsEditable($editingIncome);
        }

        return view('finance.incomes.index', compact(
            'incomes', 'search', 'selectedSource', 'selectedMonth', 'periodLabel',
            'totalPeriod', 'shopeePeriod', 'bankTransferPeriod', 'editingIncome', 'importedIncomeIds'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Income::create($this->validatedIncome($request));

        return redirect()->route('finance.incomes.index')
            ->with('success', 'Pemasukan berhasil disimpan.');
    }

    public function update(Request $request, Income $income): RedirectResponse
    {
        $this->ensureIncomeIsEditable($income);

        $income->update($this->validatedIncome($request, $income));

        return redirect()->route('finance.incomes.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    public function destroy(Income $income): RedirectResponse
    {
        $income->delete();

        return redirect()->route('finance.incomes.index')
            ->with('success', 'Pemasukan berhasil dihapus.');
    }

    private function ensureIncomeIsEditable(Income $income): void
    {
        abort_if($this->legacyImports()->where('income_id', $income->id)->exists(), 403);
    }

    private function legacyImports(): QueryBuilder
    {
        return DB::table('income_legacy_details')->whereNotNull('external_order_no');
    }

    /**
     * @return array{income_date: string, amount: numeric-string|int|float, source: string, notes: ?string}
     */
    private function validatedIncome(Request $request, ?Income $income = null): array
    {
        $sources = array_keys(Income::ENTRY_SOURCES);
        if ($income?->source === Income::SOURCE_LEGACY_MANUAL) {
            $sources[] = Income::SOURCE_LEGACY_MANUAL;
        }

        $validated = $request->validate([
            'income_date' => ['required', 'date_format:Y-m-d'],
            'amount' => ['bail', 'required', 'decimal:0,2', 'min:0', 'max:9999999999999.99'],
            'source' => ['required', Rule::in($sources)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'income_date.required' => 'Tanggal wajib diisi.',
            'income_date.date_format' => 'Masukkan tanggal yang valid.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.decimal' => 'Nominal harus berupa angka dengan maksimal dua angka desimal.',
            'amount.min' => 'Nominal minimal Rp0.',
            'amount.max' => 'Nominal maksimal Rp9.999.999.999.999,99.',
            'source.required' => 'Pilih sumber pesanan.',
            'source.in' => 'Sumber pesanan yang dipilih tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal 1.000 karakter.',
        ]);

        return [
            ...$validated,
            'notes' => $validated['notes'] ?? null,
        ];
    }
}
