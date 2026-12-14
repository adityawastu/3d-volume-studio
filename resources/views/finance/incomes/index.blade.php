@extends ('layouts.dashboard')

@section ('title', 'Pemasukan')
@section ('page-title', 'Keuangan')

@section ('content')
  @php
    $filterParams = array_filter(
      [
        'q' => $search,
        'source' => $selectedSource,
        'month' => $selectedMonth,
        'page' => $incomes->currentPage() > 1 ? $incomes->currentPage() : null,
      ],
      fn($value) => $value !== null,
    );
    $listUrl = route('finance.incomes.index', $filterParams);
    $formatRupiah = fn($amount) => 'Rp' . preg_replace('/,00$/D', '', number_format($amount, 2, ',', '.'));
    $formValue = fn(string $key, mixed $default = '') => is_scalar($value = old($key, $default)) ? $value : '';
    $formTitle = $editingIncome ? 'Edit Pemasukan' : 'Tambah Pemasukan';
    $fieldClass =
      'min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 sm:min-h-0 sm:px-4 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';
  @endphp

  <div class="space-y-5 sm:space-y-6">
    <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-4">
      <h1 class="text-2xl font-bold text-slate-900">Pemasukan</h1>

      @if ($editingIncome)
        <a href="{{ $listUrl }}" class="text-sm font-medium text-indigo-700 hover:underline">Kembali ke pemasukan</a>
      @else
        <button
          type="button"
          id="open-income-form"
          class="min-h-11 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700"
        >
          + Input Pemasukan
        </button>
      @endif
    </div>

    @if (session('success'))
      <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </p>
    @endif

    <div class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3">
      @foreach (['Pemasukan' => $totalPeriod, 'Shopee' => $shopeePeriod, 'Transfer Bank' => $bankTransferPeriod]
        as $label => $amount)
        <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm max-md:first:col-span-2 sm:p-5">
          <p class="text-sm text-slate-500">{{ $label }} ({{ $periodLabel }})</p>
          <p class="mt-2 text-lg font-bold wrap-anywhere text-slate-900 sm:text-2xl">{{ $formatRupiah($amount) }}</p>
        </div>
      @endforeach
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      <div class="border-b border-slate-200 p-4 sm:p-5">
        <form
          action="{{ route('finance.incomes.index') }}"
          method="GET"
          class="grid grid-cols-2 gap-2 sm:gap-3 md:grid-cols-[minmax(0,1fr)_170px_170px_auto]"
        >
          <input
            type="search"
            name="q"
            value="{{ $search }}"
            placeholder="Cari catatan…"
            aria-label="Cari catatan pemasukan"
            class="{{ $fieldClass }} col-span-2 md:col-span-1"
          />

          <select name="source" aria-label="Filter sumber pesanan" class="{{ $fieldClass }}">
            <option value="">Semua Sumber</option>
            @foreach (\App\Models\Income::SOURCE_LABELS as $source => $label)
              <option value="{{ $source }}" @selected ($selectedSource === $source)>{{ $label }}</option>
            @endforeach
          </select>

          <input
            type="month"
            name="month"
            value="{{ $selectedMonth }}"
            aria-label="Filter bulan"
            class="{{ $fieldClass }}"
          />

          <div class="col-span-2 flex gap-2 max-md:*:flex-1 md:col-span-1">
            <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white">
              Filter
            </button>
            @if ($search || $selectedSource || $selectedMonth)
              <a
                href="{{ route('finance.incomes.index') }}"
                class="rounded-xl border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-600"
                >Reset</a
              >
            @endif
          </div>
        </form>
      </div>

      <div class="overflow-x-auto">
        <table role="table" class="mobile-table w-full text-left text-sm">
          <thead role="rowgroup" class="border-b border-slate-200 bg-slate-50 text-slate-600">
            <tr role="row">
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Tanggal</th>
              <th role="columnheader" scope="col" class="px-5 py-4 text-right font-medium">Nominal (Rp)</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Sumber Pesanan</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Catatan</th>
              <th role="columnheader" scope="col" class="px-5 py-4 text-center font-medium">Aksi</th>
            </tr>
          </thead>
          <tbody role="rowgroup" class="divide-y divide-slate-100">
            @forelse ($incomes as $income)
              <tr role="row" class="align-middle hover:bg-slate-50">
                <td role="cell" data-label="Tanggal" class="px-5 py-4 whitespace-nowrap text-slate-600">
                  {{ $income->income_date->format('d/m/Y') }}
                </td>
                <td
                  role="cell"
                  data-label="Nominal"
                  class="px-5 py-4 text-right font-semibold whitespace-nowrap text-slate-900"
                >
                  {{ $formatRupiah($income->amount) }}
                </td>
                <td role="cell" data-label="Sumber Pesanan" class="px-5 py-4">
                  <span
                    class="inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700 sm:whitespace-nowrap"
                    >{{ $income->sourceLabel() }}</span
                  >
                </td>
                <td
                  role="cell"
                  data-wide
                  data-label="Catatan"
                  class="w-full min-w-48 px-5 py-4 text-left text-slate-600"
                >
                  <span class="leading-6 wrap-anywhere whitespace-pre-line">{{ $income->notes ?? '—' }}</span>
                </td>
                <td role="cell" data-actions class="px-5 py-4">
                  <div class="flex items-center justify-center gap-2">
                    @unless ($importedIncomeIds->has($income->id))
                      <a
                        href="{{ route('finance.incomes.index', [...$filterParams, 'edit' => $income->id]) }}"
                        class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-medium text-indigo-700 hover:bg-indigo-100"
                        >Edit</a
                      >
                    @endunless
                    <button
                      type="button"
                      class="delete-income-button rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-700 hover:bg-red-100"
                      data-delete-url="{{ route('finance.incomes.destroy', $income) }}"
                      data-income-label="{{ $formatRupiah($income->amount) . ' pada ' . $income->income_date->format('d/m/Y') }}"
                    >
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr role="row">
                <td role="cell" colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data pemasukan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($incomes->hasPages())
        <div class="border-t border-slate-200 px-4 py-4 sm:px-5">{{ $incomes->links('pagination.custom') }}</div>
      @endif
    </section>
  </div>

  <dialog
    id="income-dialog"
    aria-labelledby="income-title"
    class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-lg overscroll-contain rounded-2xl bg-white text-slate-900 shadow-xl backdrop:bg-slate-950/50"
  >
    <h2 id="income-title" class="border-b border-slate-200 px-4 py-4 text-lg font-semibold sm:px-6">
      {{ $formTitle }}
    </h2>

    <form
      method="POST"
      action="{{ $editingIncome ? route('finance.incomes.update', $editingIncome) : route('finance.incomes.store') }}"
      class="grid gap-4 p-4 sm:p-6"
    >
      @csrf
      @if ($editingIncome)
        @method ('PATCH')
      @endif

      <div>
        <label for="income-date" class="mb-2 block text-sm font-medium">Tanggal</label>
        <input
          type="date"
          id="income-date"
          name="income_date"
          value="{{ $formValue('income_date', $editingIncome?->income_date->toDateString() ?? now()->toDateString()) }}"
          required
          class="{{ $fieldClass }}"
        />
        @error ('income_date')
          <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="income-amount" class="mb-2 block text-sm font-medium">Nominal (Rp)</label>
        <input
          type="number"
          id="income-amount"
          name="amount"
          value="{{ $formValue('amount', $editingIncome?->amount) }}"
          min="0"
          max="9999999999999.99"
          step="0.01"
          required
          class="{{ $fieldClass }}"
        />
        @error ('amount')
          <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="income-source" class="mb-2 block text-sm font-medium">Sumber Pesanan</label>
        <select id="income-source" name="source" required class="{{ $fieldClass }}">
          <option value="">Pilih sumber pesanan</option>
          @foreach (\App\Models\Income::ENTRY_SOURCES as $source => $label)
            <option value="{{ $source }}" @selected ($formValue('source', $editingIncome?->source) === $source)>
              {{ $label }}
            </option>
          @endforeach
          @if ($editingIncome?->source === \App\Models\Income::SOURCE_LEGACY_MANUAL)
            <option
              value="{{ $editingIncome->source }}"
              @selected ($formValue('source', $editingIncome->source) === $editingIncome->source)
            >
              {{ $editingIncome->sourceLabel() }}
            </option>
          @endif
        </select>
        @error ('source')
          <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="income-notes" class="mb-2 block text-sm font-medium"
          >Catatan <span class="font-normal text-slate-500">(opsional)</span></label
        >
        <textarea
          id="income-notes"
          name="notes"
          rows="3"
          maxlength="1000"
          class="{{ $fieldClass }}"
          >{{ $formValue('notes', $editingIncome?->notes) }}</textarea
        >
        @error ('notes')
          <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex flex-wrap justify-end gap-2 max-sm:*:min-h-11 max-sm:*:flex-auto max-sm:*:text-center">
        @if ($editingIncome)
          <a href="{{ $listUrl }}" class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium">Batal</a>
        @else
          <button
            type="button"
            id="cancel-income-form"
            class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium"
          >
            Batal
          </button>
        @endif
        <button
          type="submit"
          class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
        >
          Simpan Pemasukan
        </button>
      </div>
    </form>
  </dialog>

  <dialog
    id="delete-income-dialog"
    aria-labelledby="delete-income-title"
    class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-4 shadow-xl backdrop:bg-slate-950/50 sm:p-6"
  >
    <h2 id="delete-income-title" class="text-lg font-semibold">Hapus Pemasukan</h2>
    <p class="mt-2 text-sm text-slate-600">Hapus pemasukan <strong id="delete-income-label"></strong>?</p>
    <form id="delete-income-form" method="POST" class="mt-5 flex justify-end gap-2">
      @csrf
      @method ('DELETE')
      <button
        type="button"
        id="cancel-delete-income"
        class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium"
        autofocus
      >
        Batal
      </button>
      <button type="submit" class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
        Hapus
      </button>
    </form>
  </dialog>
@endsection

@push ('scripts')
  <script>
    const incomeDialog = document.getElementById('income-dialog');
    document.getElementById('open-income-form')?.addEventListener('click', () => incomeDialog.showModal());
    document.getElementById('cancel-income-form')?.addEventListener('click', () => incomeDialog.close());
    @if ($editingIncome || $errors->any())
    incomeDialog.showModal();
    @endif
    @if ($editingIncome)
    incomeDialog.addEventListener('close', () => window.location.assign({{ Illuminate\Support\Js::from($listUrl) }}));
    @endif

    const deleteDialog = document.getElementById('delete-income-dialog');
    const deleteForm = document.getElementById('delete-income-form');
    const deleteLabel = document.getElementById('delete-income-label');
    document.querySelectorAll('.delete-income-button').forEach((button) => {
      button.addEventListener('click', () => {
        deleteForm.action = button.dataset.deleteUrl;
        deleteLabel.textContent = button.dataset.incomeLabel;
        deleteDialog.showModal();
      });
    });
    document.getElementById('cancel-delete-income').addEventListener('click', () => deleteDialog.close());
  </script>
@endpush
