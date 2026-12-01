@extends ('layouts.dashboard')

@section ('title', 'Pemasukan')
@section ('page-title', 'Keuangan')

@section ('content')
  <div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Pemasukan</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola pemasukan manual dan transaksi dari Shopee.</p>
      </div>

      <div class="flex items-center gap-3">
        <button
          type="button"
          id="open-manual-income"
          class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700"
        >
          Input Manual
        </button>

        <button
          type="button"
          id="open-import-income"
          class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
        >
          Import Excel Shopee
        </button>
      </div>
    </div>

    @if (session('success'))
      <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ session('error') }}
      </div>
    @endif

    <div class="grid gap-4 md:grid-cols-3">
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Pemasukan ({{ $periodLabel }})</p>
        <p class="mt-2 text-2xl font-bold text-slate-900">Rp{{ number_format($totalPeriod, 0, ',', '.') }}</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Shopee ({{ $periodLabel }})</p>
        <p class="mt-2 text-2xl font-bold text-slate-900">Rp{{ number_format($shopeePeriod, 0, ',', '.') }}</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <p class="text-sm text-slate-500">Manual ({{ $periodLabel }})</p>
        <p class="mt-2 text-2xl font-bold text-slate-900">Rp{{ number_format($manualPeriod, 0, ',', '.') }}</p>
      </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div class="border-b border-slate-200 p-5">
            <form
              action="{{ route('finance.incomes.index') }}"
              method="GET"
              class="grid gap-3 md:grid-cols-[minmax(0,1fr)_150px_170px_auto]"
            >
              <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari pemasukan..."
                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              />

              <select
                name="source"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              >
                <option value="">Semua Sumber</option>
                <option value="shopee" {{ $selectedSource === 'shopee' ? 'selected' : '' }}>Shopee</option>
                <option value="manual" {{ $selectedSource === 'manual' ? 'selected' : '' }}>Manual</option>
              </select>

              <input
                type="month"
                name="month"
                value="{{ $selectedMonth }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              />

              <div class="flex gap-2">
                <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white">
                  Filter
                </button>

                @if ($search || $selectedSource || $selectedMonth)
                  <a
                    href="{{ route('finance.incomes.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600"
                  >
                    Reset
                  </a>
                @endif
              </div>
            </form>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
              <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
                <tr>
                  <th class="px-5 py-4 font-medium">Tanggal</th>
                  <th class="px-5 py-4 font-medium">Referensi</th>
                  <th class="px-5 py-4 font-medium">Sumber</th>
                  <th class="px-5 py-4 font-medium">Customer</th>
                  <th class="px-5 py-4 font-medium">Pembayaran</th>
                  <th class="px-5 py-4 font-medium">Pemasukan</th>
                  <th class="px-5 py-4 text-center font-medium">Aksi</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-100">
                @forelse ($incomes as $income)
                  <tr class="transition hover:bg-slate-50">
                    <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                      {{ $income->income_date->format('d/m/Y') }}
                    </td>

                    <td class="px-5 py-4">
                      <p class="font-medium text-slate-900">
                        {{ $income->external_order_no ?? $income->reference_no }}
                      </p>

                      @if ($income->description)
                        <p class="mt-1 text-xs text-slate-400">{{ $income->description }}</p>
                      @endif
                    </td>

                    <td class="px-5 py-4">
                      @if ($income->source === 'shopee')
                        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-medium text-orange-700"
                          >Shopee</span
                        >
                      @else
                        <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700"
                          >Manual</span
                        >
                      @endif
                    </td>

                    <td class="px-5 py-4 text-slate-600">{{ $income->customer_name ?? '-' }}</td>

                    <td class="px-5 py-4 text-slate-600">{{ $income->payment_method ?? '-' }}</td>

                    <td class="px-5 py-4 font-semibold whitespace-nowrap text-slate-900">
                      Rp{{ number_format($income->amount, 0, ',', '.') }}
                    </td>

                    <td class="px-5 py-4">
                      <div class="flex items-center justify-center gap-2">
                        @if ($income->source === 'manual')
                          <button
                            type="button"
                            class="edit-income-button rounded-lg bg-indigo-50 px-3 py-2 text-xs font-medium text-indigo-600 transition hover:bg-indigo-100"
                            data-update-url="{{ route('finance.incomes.update', $income) }}"
                            data-date="{{ $income->income_date->format('Y-m-d') }}"
                            data-customer="{{ $income->customer_name }}"
                            data-description="{{ $income->description }}"
                            data-amount="{{ (int) $income->amount }}"
                            data-payment-method="{{ $income->payment_method }}"
                            data-notes="{{ $income->notes }}"
                          >
                            Edit
                          </button>
                        @endif

                        <button
                          type="button"
                          class="delete-income-button rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100"
                          data-delete-url="{{ route('finance.incomes.destroy', $income) }}"
                          data-name="{{ $income->external_order_no ?? $income->reference_no }}"
                        >
                          Hapus
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500">Belum ada data pemasukan.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($incomes->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">{{ $incomes->links('pagination.custom') }}</div>
          @endif
        </section>
  </div>

  {{-- MODAL INPUT MANUAL --}}
  <div id="manual-income-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Input Manual</h2>
          <p class="mt-1 text-sm text-slate-500">Untuk pesanan di luar Shopee.</p>
        </div>

        <button
          type="button"
          id="close-manual-income"
          class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
        >
          ×
        </button>
      </div>

      <form id="income-form" action="{{ route('finance.incomes.store') }}" method="POST" class="space-y-5 p-6">
        @csrf

        <div>
          <label for="income_date" class="mb-2 block text-sm font-medium text-slate-700">Tanggal Pemasukan</label>
          <input
            type="date"
            id="income_date"
            name="income_date"
            value="{{ old('income_date', now()->format('Y-m-d')) }}"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="customer_name" class="mb-2 block text-sm font-medium text-slate-700">Customer</label>
          <input
            type="text"
            id="customer_name"
            name="customer_name"
            value="{{ old('customer_name') }}"
            placeholder="Nama customer"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Keterangan</label>
          <input
            type="text"
            id="description"
            name="description"
            value="{{ old('description') }}"
            placeholder="Contoh: Cetak bracket 3D"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="amount" class="mb-2 block text-sm font-medium text-slate-700">Nominal</label>
          <input
            type="number"
            id="amount"
            name="amount"
            min="0"
            step="1"
            value="{{ old('amount') }}"
            placeholder="0"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="payment_method" class="mb-2 block text-sm font-medium text-slate-700">Metode Pembayaran</label>

          <select
            id="payment_method"
            name="payment_method"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          >
            <option value="">Pilih metode</option>
            @foreach ($paymentMethods as $method)
              <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="notes" class="mb-2 block text-sm font-medium text-slate-700">Catatan</label>
          <textarea
            id="notes"
            name="notes"
            rows="3"
            placeholder="Opsional..."
            class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            >{{ old('notes') }}</textarea
          >
        </div>

        @if ($errors->any() && !$errors->import->any())
          <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
          <button
            type="button"
            id="cancel-manual-income"
            class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
          >
            Batal
          </button>

          <button
            type="submit"
            id="income-submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Simpan Pemasukan
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL IMPORT SHOPEE --}}
  <div id="import-income-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl bg-white shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Import Pemasukan Shopee</h2>
          <p class="mt-1 text-sm text-slate-500">Upload laporan Income Shopee dalam format Excel.</p>
        </div>

        <button
          type="button"
          id="close-import-income"
          class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-400 hover:bg-slate-100"
        >
          ×
        </button>
      </div>

      <div class="p-6">
        @isset ($importPreview)
          <div class="mb-6 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl bg-slate-50 p-4">
              <p class="text-xs text-slate-500">Ditemukan</p>
              <p class="mt-1 text-xl font-bold">{{ $importSummary['total'] }}</p>
            </div>

            <div class="rounded-xl bg-emerald-50 p-4">
              <p class="text-xs text-emerald-600">Data Baru</p>
              <p class="mt-1 text-xl font-bold text-emerald-700">{{ $importSummary['new'] }}</p>
            </div>

            <div class="rounded-xl bg-amber-50 p-4">
              <p class="text-xs text-amber-600">Duplikat</p>
              <p class="mt-1 text-xl font-bold text-amber-700">{{ $importSummary['duplicate'] }}</p>
            </div>

            <div class="rounded-xl bg-indigo-50 p-4">
              <p class="text-xs text-indigo-600">Pemasukan Baru</p>
              <p class="mt-1 text-lg font-bold text-indigo-700">Rp{{ number_format($importSummary['amount'], 0, ',', '.') }}</p>
            </div>
          </div>

          <div class="mb-6 overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-sm">
              <thead class="bg-slate-50 text-slate-500">
                <tr>
                  <th class="px-4 py-3">Pesanan</th>
                  <th class="px-4 py-3">Dana Dilepas</th>
                  <th class="px-4 py-3">Customer</th>
                  <th class="px-4 py-3">Pemasukan</th>
                  <th class="px-4 py-3">Status</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-slate-100">
                @foreach ($importPreview as $row)
                  <tr>
                    <td class="px-4 py-3 font-medium">{{ $row['external_order_no'] }}</td>
                    <td class="px-4 py-3">{{ $row['released_at'] ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $row['customer_name'] }}</td>
                    <td class="px-4 py-3 font-semibold">Rp{{ number_format($row['amount'], 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                      @if ($row['duplicate'])
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700"
                          >Sudah Ada</span
                        >
                      @else
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"
                          >Baru</span
                        >
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <form action="{{ route('finance.incomes.import.confirm') }}" method="POST">
            @csrf

            <input type="hidden" name="import_token" value="{{ $importToken }}" />

            <div class="flex justify-end gap-3">
              <button
                type="button"
                class="cancel-import-income rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700"
              >
                Batal
              </button>

              <button
                type="submit"
                class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white disabled:opacity-50"
                {{ $importSummary['new'] === 0 ? 'disabled' : '' }}
              >
                Import {{ $importSummary['new'] }} Pemasukan
              </button>
            </div>
          </form>

        @else
          <form
            action="{{ route('finance.incomes.import.preview') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-5"
          >
            @csrf

            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">
              <label for="income-file" class="mb-2 block text-sm font-medium text-slate-700"> File Excel Shopee </label>

              <input
                type="file"
                id="income-file"
                name="file"
                accept=".xlsx,.xls"
                class="block w-full text-sm text-slate-500"
                required
              />

              <p class="mt-2 text-xs text-slate-400">Gunakan laporan Income Shopee berformat XLSX atau XLS.</p>
            </div>

            @if ($errors->import->any())
              <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                @foreach ($errors->import->all() as $error)
                  <p class="text-sm text-red-600">{{ $error }}</p>
                @endforeach
              </div>
            @endif

            <div class="flex justify-end gap-3">
              <button
                type="button"
                class="cancel-import-income rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700"
              >
                Batal
              </button>

              <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white">
                Preview Data
              </button>
            </div>
          </form>

        @endisset
      </div>
    </div>
  </div>

  {{-- MODAL EDIT PEMASUKAN --}}
  <div id="edit-income-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Edit Pemasukan</h2>
          <p class="mt-1 text-sm text-slate-500">Perbarui data transaksi pemasukan manual.</p>
        </div>

        <button
          type="button"
          id="close-edit-income"
          class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
        >
          ×
        </button>
      </div>

      <form id="edit-income-form" method="POST" class="space-y-5 p-6">
        @csrf
        @method ('PATCH')

        <div>
          <label for="edit-income-date" class="mb-2 block text-sm font-medium text-slate-700">Tanggal Pemasukan</label>
          <input
            type="date"
            id="edit-income-date"
            name="income_date"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-income-customer" class="mb-2 block text-sm font-medium text-slate-700">Customer</label>
          <input
            type="text"
            id="edit-income-customer"
            name="customer_name"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-income-description" class="mb-2 block text-sm font-medium text-slate-700">Keterangan</label>
          <input
            type="text"
            id="edit-income-description"
            name="description"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-income-amount" class="mb-2 block text-sm font-medium text-slate-700">Nominal</label>
          <input
            type="number"
            id="edit-income-amount"
            name="amount"
            min="0"
            step="1"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-income-payment-method" class="mb-2 block text-sm font-medium text-slate-700">Metode Pembayaran</label>
          <select
            id="edit-income-payment-method"
            name="payment_method"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          >
            <option value="">Pilih metode</option>
            @foreach ($paymentMethods as $method)
              <option value="{{ $method }}">{{ $method }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="edit-income-notes" class="mb-2 block text-sm font-medium text-slate-700">Catatan</label>
          <textarea
            id="edit-income-notes"
            name="notes"
            rows="3"
            placeholder="Opsional..."
            class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          ></textarea>
        </div>

        <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
          <button
            type="button"
            id="cancel-edit-income"
            class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
          >
            Batal
          </button>

          <button
            type="submit"
            id="edit-income-submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL HAPUS PEMASUKAN --}}
  <div id="delete-income-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-xl">
      <div class="p-6">
        <div class="flex items-start gap-4">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M8.75 1.75a1.75 1.75 0 0 0-1.75 1.75V4H4.5a.75.75 0 0 0 0 1.5h.55l.72 10.04A2.75 2.75 0 0 0 8.51 18h2.98a2.75 2.75 0 0 0 2.74-2.46l.72-10.04h.55a.75.75 0 0 0 0-1.5H13v-.5a1.75 1.75 0 0 0-1.75-1.75h-2.5ZM8.5 4v-.5a.25.25 0 0 1 .25-.25h2.5a.25.25 0 0 1 .25.25V4h-3ZM7.5 7.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V8a.75.75 0 0 1 .75-.75Zm5 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V8a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
            </svg>
          </div>

          <div>
            <h2 class="text-lg font-semibold text-slate-900">Hapus Pemasukan?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">
              Data transaksi <span id="delete-income-name" class="font-semibold text-slate-700"></span> akan dihapus secara permanen.
            </p>
          </div>
        </div>

        <form id="delete-income-form" method="POST" class="mt-6">
          @csrf
          @method ('DELETE')

          <div class="flex justify-end gap-3">
            <button
              type="button"
              id="cancel-delete-income"
              class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
              Batal
            </button>

            <button
              type="submit"
              id="confirm-delete-income"
              class="rounded-xl bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-60"
            >
              Hapus
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection

@push ('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // MANUAL INPUT MODAL
      const manualModal = document.getElementById('manual-income-modal');
      const openManualButton = document.getElementById('open-manual-income');
      const closeManualButton = document.getElementById('close-manual-income');
      const cancelManualButton = document.getElementById('cancel-manual-income');
      const incomeForm = document.getElementById('income-form');
      const incomeSubmit = document.getElementById('income-submit');

      function openManualModal() {
        if (!manualModal) return;
        manualModal.classList.remove('hidden');
        manualModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
      }

      function closeManualModal() {
        if (!manualModal) return;
        manualModal.classList.add('hidden');
        manualModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
      }

      if (openManualButton) openManualButton.addEventListener('click', openManualModal);
      if (closeManualButton) closeManualButton.addEventListener('click', closeManualModal);
      if (cancelManualButton) cancelManualButton.addEventListener('click', closeManualModal);

      if (manualModal) {
        manualModal.addEventListener('click', function (event) {
          if (event.target === manualModal) {
            closeManualModal();
          }
        });
      }

      if (incomeForm && incomeSubmit) {
        incomeForm.addEventListener('submit', function () {
          incomeSubmit.disabled = true;
          incomeSubmit.textContent = 'Menyimpan...';
        });
      }

      @if ($errors->any() && !$errors->import->any())
      openManualModal();
      @endif

      // IMPORT MODAL
      const importModal = document.getElementById('import-income-modal');
      const openImportButton = document.getElementById('open-import-income');
      const closeImportButton = document.getElementById('close-import-income');
      const cancelImportButtons = document.querySelectorAll('.cancel-import-income');

      function openImportModal() {
        if (!importModal) return;
        importModal.classList.remove('hidden');
        importModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
      }

      function closeImportModal() {
        if (!importModal) return;
        importModal.classList.add('hidden');
        importModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
      }

      if (openImportButton) openImportButton.addEventListener('click', openImportModal);
      if (closeImportButton) closeImportButton.addEventListener('click', closeImportModal);

      cancelImportButtons.forEach(function (button) {
        button.addEventListener('click', closeImportModal);
      });

      if (importModal) {
        importModal.addEventListener('click', function (event) {
          if (event.target === importModal) {
            closeImportModal();
          }
        });
      }

      @if (isset($importPreview) || $errors->import->any())
      openImportModal();
      @endif

      // EDIT MODAL
      const editModal = document.getElementById('edit-income-modal');
      const editForm = document.getElementById('edit-income-form');
      const closeEditButton = document.getElementById('close-edit-income');
      const cancelEditButton = document.getElementById('cancel-edit-income');
      const editButtons = document.querySelectorAll('.edit-income-button');
      const editSubmit = document.getElementById('edit-income-submit');

      const editDate = document.getElementById('edit-income-date');
      const editCustomer = document.getElementById('edit-income-customer');
      const editDescription = document.getElementById('edit-income-description');
      const editAmount = document.getElementById('edit-income-amount');
      const editPaymentMethod = document.getElementById('edit-income-payment-method');
      const editNotes = document.getElementById('edit-income-notes');

      function openEditModal(button) {
        if (!editModal) return;
        editForm.action = button.dataset.updateUrl;
        editDate.value = button.dataset.date;
        editCustomer.value = button.dataset.customer;
        editDescription.value = button.dataset.description;
        editAmount.value = button.dataset.amount;
        const methodValue = button.dataset.paymentMethod || '';
        let optionExists = false;
        for (let i = 0; i < editPaymentMethod.options.length; i++) {
          if (editPaymentMethod.options[i].value === methodValue) {
            optionExists = true;
            break;
          }
        }
        if (!optionExists && methodValue) {
          const opt = document.createElement('option');
          opt.value = methodValue;
          opt.textContent = methodValue + ' (Arsip)';
          editPaymentMethod.appendChild(opt);
        }
        editPaymentMethod.value = methodValue;
        editNotes.value = button.dataset.notes || '';

        editModal.classList.remove('hidden');
        editModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
      }

      function closeEditModal() {
        if (!editModal) return;
        editModal.classList.add('hidden');
        editModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
      }

      editButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          openEditModal(button);
        });
      });

      if (closeEditButton) closeEditButton.addEventListener('click', closeEditModal);
      if (cancelEditButton) cancelEditButton.addEventListener('click', closeEditModal);

      if (editModal) {
        editModal.addEventListener('click', function (event) {
          if (event.target === editModal) {
            closeEditModal();
          }
        });
      }

      if (editForm && editSubmit) {
        editForm.addEventListener('submit', function () {
          editSubmit.disabled = true;
          editSubmit.textContent = 'Menyimpan...';
        });
      }

      // DELETE MODAL
      const deleteModal = document.getElementById('delete-income-modal');
      const deleteForm = document.getElementById('delete-income-form');
      const deleteName = document.getElementById('delete-income-name');
      const deleteButtons = document.querySelectorAll('.delete-income-button');
      const cancelDeleteButton = document.getElementById('cancel-delete-income');
      const confirmDeleteButton = document.getElementById('confirm-delete-income');

      function openDeleteModal(button) {
        if (!deleteModal) return;
        deleteForm.action = button.dataset.deleteUrl;
        deleteName.textContent = button.dataset.name;

        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
      }

      function closeDeleteModal() {
        if (!deleteModal) return;
        deleteModal.classList.add('hidden');
        deleteModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
      }

      deleteButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          openDeleteModal(button);
        });
      });

      if (cancelDeleteButton) cancelDeleteButton.addEventListener('click', closeDeleteModal);

      if (deleteModal) {
        deleteModal.addEventListener('click', function (event) {
          if (event.target === deleteModal) {
            closeDeleteModal();
          }
        });
      }

      if (deleteForm && confirmDeleteButton) {
        deleteForm.addEventListener('submit', function () {
          confirmDeleteButton.disabled = true;
          confirmDeleteButton.textContent = 'Menghapus...';
        });
      }

      // GLOBAL ESC KEY HANDLER
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
          if (manualModal && !manualModal.classList.contains('hidden')) {
            closeManualModal();
          }
          if (importModal && !importModal.classList.contains('hidden')) {
            closeImportModal();
          }
          if (editModal && !editModal.classList.contains('hidden')) {
            closeEditModal();
          }
          if (deleteModal && !deleteModal.classList.contains('hidden')) {
            closeDeleteModal();
          }
        }
      });
    });
  </script>
@endpush
