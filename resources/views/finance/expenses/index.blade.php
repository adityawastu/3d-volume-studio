@extends ('layouts.dashboard')

@section ('title', 'Pengeluaran')
@section ('page-title', 'Keuangan')

@section ('content')
  <div class="space-y-5 sm:space-y-6">
    {{-- HEADER DENGAN TOMBOL INPUT DI KANAN ATAS --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Pengeluaran</h1>
        <p class="mt-1 text-sm text-slate-500">Catat dan kelola seluruh pengeluaran bisnis 3D printing.</p>
      </div>

      <div class="flex items-center gap-3">
        <button
          type="button"
          id="open-create-expense"
          class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 sm:min-h-0 sm:w-auto text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Input Pengeluaran</span>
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

    {{-- RINGKASAN STATISTIK --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4">
      <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
        <p class="text-sm text-slate-500">Pengeluaran Bulan Ini</p>
        <p class="mt-2 text-lg font-bold wrap-anywhere text-slate-900 sm:text-2xl">Rp{{ number_format($totalThisMonth, 0, ',', '.') }}</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:p-5">
        <p class="text-sm text-slate-500">Transaksi Bulan Ini</p>
        <p class="mt-2 text-lg font-bold wrap-anywhere text-slate-900 sm:text-2xl">{{ $transactionsThisMonth }}</p>
      </div>
    </div>

    {{-- TABEL PENGELUARAN (FULL WIDTH) --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      {{-- FILTER & PENCARIAN --}}
      <div class="border-b border-slate-200 p-4 sm:p-5">
        <form
          action="{{ route('finance.expenses.index') }}"
          method="GET"
          class="grid grid-cols-2 gap-2 sm:gap-3 md:grid-cols-[minmax(0,1fr)_170px_170px_auto]"
        >
          <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari pengeluaran..."
            aria-label="Cari pengeluaran"
            class="col-span-2 min-h-11 md:col-span-1 md:min-h-0 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          />

          <select
            name="category"
            aria-label="Kategori pengeluaran"
            class="min-h-11 w-full md:min-h-0 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          >
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
                {{ $category }}
              </option>
            @endforeach
          </select>

          <input
            type="month"
            name="month"
            value="{{ $selectedMonth }}"
            aria-label="Filter bulan"
            class="min-h-11 w-full md:min-h-0 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          />

          <div class="col-span-2 flex gap-2 max-md:*:flex-1 md:col-span-1">
            <button
              type="submit"
              class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800"
            >
              Filter
            </button>

            @if ($search || $selectedCategory || $selectedMonth)
              <a
                href="{{ route('finance.expenses.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
              >
                Reset
              </a>
            @endif
          </div>
        </form>
      </div>

      {{-- DAFTAR DATA PENGELUARAN --}}
      <div class="overflow-x-auto">
        <table role="table" class="mobile-table w-full text-left text-sm">
          <thead role="rowgroup" class="border-b border-slate-200 bg-slate-50 text-slate-500">
            <tr role="row">
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Tanggal</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Pengeluaran</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Kategori</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Qty</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Harga</th>
              <th role="columnheader" scope="col" class="px-5 py-4 font-medium">Total</th>
              <th role="columnheader" scope="col" class="px-5 py-4 text-center font-medium">Aksi</th>
            </tr>
          </thead>

          <tbody role="rowgroup" class="divide-y divide-slate-100">
            @forelse ($expenses as $expense)
              <tr role="row" class="transition hover:bg-slate-50">
                <td role="cell" data-label="Tanggal" class="px-5 py-4 whitespace-nowrap text-slate-600">
                  {{ $expense->expense_date->format('d/m/Y') }}
                </td>

                <td role="cell" data-wide class="max-sm:order-first px-5 py-4">
                  <p class="font-medium text-slate-900">{{ $expense->name }}</p>
                  @if ($expense->notes)
                    <p class="mt-1 max-w-xs text-xs text-slate-500 sm:truncate">{{ $expense->notes }}</p>
                  @endif
                </td>

                <td role="cell" data-label="Kategori" class="px-5 py-4">
                  <span class="inline-block rounded-full bg-slate-100 px-3 py-1 text-xs font-medium sm:whitespace-nowrap text-slate-600">
                    {{ $expense->category }}
                  </span>
                </td>

                <td role="cell" data-label="Jumlah" class="px-5 py-4 text-slate-600">{{ number_format($expense->quantity, 0, ',', '.') }}</td>

                <td role="cell" data-label="Harga Satuan" class="px-5 py-4 whitespace-nowrap text-slate-600">
                  Rp{{ number_format($expense->unit_price, 0, ',', '.') }}
                </td>

                <td role="cell" data-label="Total" class="px-5 py-4 font-semibold whitespace-nowrap text-slate-900">
                  Rp{{ number_format($expense->total_amount, 0, ',', '.') }}
                </td>

                <td role="cell" data-actions class="px-5 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <button
                      type="button"
                      class="edit-expense-button rounded-lg bg-indigo-50 px-3 py-2 text-xs font-medium text-indigo-600 transition hover:bg-indigo-100"
                      data-update-url="{{ route('finance.expenses.update', $expense) }}"
                      data-date="{{ $expense->expense_date->format('Y-m-d') }}"
                      data-name="{{ $expense->name }}"
                      data-category="{{ $expense->category }}"
                      data-quantity="{{ $expense->quantity }}"
                      data-price="{{ $expense->unit_price }}"
                      data-notes="{{ $expense->notes }}"
                    >
                      Edit
                    </button>

                    <button
                      type="button"
                      class="delete-expense-button rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100"
                      data-delete-url="{{ route('finance.expenses.destroy', $expense) }}"
                      data-name="{{ $expense->name }}"
                    >
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr role="row">
                <td role="cell" colspan="7" class="px-5 py-12 text-center">
                  <p class="font-medium text-slate-600">Belum ada data pengeluaran</p>
                  <p class="mt-1 text-sm text-slate-400">Tambahkan pengeluaran baru melalui tombol di sebelah kanan atas.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- PAGINATION --}}
      @if ($expenses->hasPages())
        <div class="border-t border-slate-200 px-4 py-4 sm:px-5">{{ $expenses->links('pagination.custom') }}</div>
      @endif
    </section>
  </div>

  {{-- MODAL INPUT PENGELUARAN BARU --}}
  <div id="create-expense-modal" class="mobile-sheet fixed inset-0 z-50 hidden items-end justify-center bg-slate-950/50 sm:items-center sm:p-4">
    <div class="w-full max-w-lg overflow-y-auto overscroll-contain rounded-t-2xl bg-white shadow-xl sm:max-h-[90vh] sm:rounded-2xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-4 py-4 sm:px-6">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Tambah Pengeluaran</h2>
          <p class="mt-1 text-sm text-slate-500">Masukkan transaksi pengeluaran bisnis yang baru.</p>
        </div>

        <button
          type="button"
          id="close-create-expense"
          aria-label="Tutup formulir"
          class="flex size-11 shrink-0 items-center justify-center rounded-lg text-xl sm:size-9 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
        >
          &times;
        </button>
      </div>

      <form id="create-expense-form" action="{{ route('finance.expenses.store') }}" method="POST" class="space-y-5 p-4 sm:p-6">
        @csrf

        <div>
          <label for="create-expense-date" class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
          <input
            type="date"
            id="create-expense-date"
            name="expense_date"
            value="{{ old('expense_date', now()->format('Y-m-d')) }}"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="create-expense-name" class="mb-2 block text-sm font-medium text-slate-700">Nama Pengeluaran</label>
          <input
            type="text"
            id="create-expense-name"
            name="name"
            value="{{ old('name') }}"
            list="expense-name-list"
            placeholder="Contoh: Filament PLA"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />

          <datalist id="expense-name-list">
            <option value="Plastik Kemasan Ukuran 15">
            <option value="Iklan Shopee">
            <option value="Kotak">
            <option value="Filament PLA">
            <option value="Bubble Wrap">
            <option value="Bubble Emailer">
            <option value="Refund Customer">
            <option value="Lakban Merah">
            <option value="Fillament Hitam dan Abu">
            <option value="Cutting Mate">
            <option value="Stiker">
            <option value="Kotak Packaging">
            <option value="Plastik Klip">
            <option value="Tank Potong">
            <option value="Pylox Hitam">
          </datalist>
        </div>

        <div>
          <label for="create-expense-category" class="mb-2 block text-sm font-medium text-slate-700">Kategori</label>
          <select
            id="create-expense-category"
            name="category"
            aria-label="Kategori pengeluaran"
            class="min-h-11 w-full md:min-h-0 rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          >
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
              <option value="{{ $category }}" {{ old('category') === $category ? 'selected' : '' }}>
                {{ $category }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4">
          <div>
            <label for="create-expense-quantity" class="mb-2 block text-sm font-medium text-slate-700">Jumlah</label>
            <input
              type="number"
              id="create-expense-quantity"
              name="quantity"
              min="0.01"
              step="0.01"
              value="{{ old('quantity', 1) }}"
              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              required
            />
          </div>

          <div>
            <label for="create-expense-unit-price" class="mb-2 block text-sm font-medium text-slate-700">Harga Satuan</label>
            <input
              type="number"
              id="create-expense-unit-price"
              name="unit_price"
              min="0"
              step="1"
              value="{{ old('unit_price') }}"
              placeholder="0"
              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              required
            />
          </div>
        </div>

        <div class="rounded-xl bg-slate-50 p-4">
          <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
            <span class="text-sm text-slate-500">Total Pengeluaran</span>
            <span id="create-expense-total" class="text-lg font-bold text-slate-900">Rp0</span>
          </div>
        </div>

        <div>
          <label for="create-expense-notes" class="mb-2 block text-sm font-medium text-slate-700">Catatan</label>
          <textarea
            id="create-expense-notes"
            name="notes"
            rows="3"
            placeholder="Opsional..."
            class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          >{{ old('notes') }}</textarea>
        </div>

        @if ($errors->any())
          <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <ul class="list-inside list-disc space-y-1 text-sm text-red-600">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 pt-5 max-sm:*:min-h-11 max-sm:*:flex-auto max-sm:*:justify-center sm:gap-3">
          <button
            type="button"
            id="cancel-create-expense"
            class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
          >
            Batal
          </button>

          <button
            type="submit"
            id="create-expense-submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Simpan Pengeluaran
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL EDIT PENGELUARAN --}}
  <div id="edit-expense-modal" class="mobile-sheet fixed inset-0 z-50 hidden items-end justify-center bg-slate-950/50 sm:items-center sm:p-4">
    <div class="w-full max-w-lg overflow-y-auto overscroll-contain rounded-t-2xl bg-white shadow-xl sm:max-h-[90vh] sm:rounded-2xl">
      <div class="flex items-center justify-between border-b border-slate-200 px-4 py-4 sm:px-6">
        <div>
          <h2 class="text-lg font-semibold text-slate-900">Edit Pengeluaran</h2>
          <p class="mt-1 text-sm text-slate-500">Perbarui data transaksi pengeluaran.</p>
        </div>

        <button
          type="button"
          id="close-edit-expense"
          aria-label="Tutup formulir"
          class="flex size-11 shrink-0 items-center justify-center rounded-lg text-xl sm:size-9 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
        >
          &times;
        </button>
      </div>

      <form id="edit-expense-form" method="POST" class="space-y-5 p-4 sm:p-6">
        @csrf
        @method ('PATCH')

        <div>
          <label for="edit-expense-date" class="mb-2 block text-sm font-medium text-slate-700">Tanggal</label>
          <input
            type="date"
            id="edit-expense-date"
            name="expense_date"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-expense-name" class="mb-2 block text-sm font-medium text-slate-700">Nama Pengeluaran</label>
          <input
            type="text"
            id="edit-expense-name"
            name="name"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="edit-expense-category" class="mb-2 block text-sm font-medium text-slate-700">Kategori</label>
          <select
            id="edit-expense-category"
            name="category"
            aria-label="Kategori pengeluaran"
            class="min-h-11 w-full md:min-h-0 rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          >
            @foreach ($categories as $category)
              <option value="{{ $category }}">{{ $category }}</option>
            @endforeach
          </select>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:gap-4">
          <div>
            <label for="edit-expense-quantity" class="mb-2 block text-sm font-medium text-slate-700">Jumlah</label>
            <input
              type="number"
              id="edit-expense-quantity"
              name="quantity"
              min="0.01"
              step="0.01"
              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              required
            />
          </div>

          <div>
            <label for="edit-expense-price" class="mb-2 block text-sm font-medium text-slate-700">Harga</label>
            <input
              type="number"
              id="edit-expense-price"
              name="unit_price"
              min="0"
              step="1"
              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
              required
            />
          </div>
        </div>

        <div class="rounded-xl bg-slate-50 p-4">
          <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
            <span class="text-sm text-slate-500">Total Pengeluaran</span>
            <span id="edit-expense-total" class="text-lg font-bold text-slate-900">Rp0</span>
          </div>
        </div>

        <div>
          <label for="edit-expense-notes" class="mb-2 block text-sm font-medium text-slate-700">Catatan</label>
          <textarea
            id="edit-expense-notes"
            name="notes"
            rows="3"
            class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          ></textarea>
        </div>

        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 pt-5 max-sm:*:min-h-11 max-sm:*:flex-auto max-sm:*:justify-center sm:gap-3">
          <button
            type="button"
            id="cancel-edit-expense"
            class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
          >
            Batal
          </button>

          <button
            type="submit"
            id="edit-expense-submit"
            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>

  {{-- MODAL HAPUS PENGELUARAN --}}
  <div id="delete-expense-modal" class="mobile-sheet fixed inset-0 z-50 hidden items-end justify-center bg-slate-950/50 sm:items-center sm:p-4">
    <div class="w-full max-w-md overflow-y-auto overscroll-contain rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
      <div class="p-6">
        <div class="flex items-start gap-4">
          <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-50 text-red-600">
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M8.75 1.75a1.75 1.75 0 0 0-1.75 1.75V4H4.5a.75.75 0 0 0 0 1.5h.55l.72 10.04A2.75 2.75 0 0 0 8.51 18h2.98a2.75 2.75 0 0 0 2.74-2.46l.72-10.04h.55a.75.75 0 0 0 0-1.5H13v-.5a1.75 1.75 0 0 0-1.75-1.75h-2.5ZM8.5 4v-.5a.25.25 0 0 1 .25-.25h2.5a.25.25 0 0 1 .25.25V4h-3ZM7.5 7.25a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V8a.75.75 0 0 1 .75-.75Zm5 0a.75.75 0 0 1 .75.75v6a.75.75 0 0 1-1.5 0V8a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
            </svg>
          </div>

          <div>
            <h2 class="text-lg font-semibold text-slate-900">Hapus Pengeluaran?</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Data <span id="delete-expense-name" class="font-semibold text-slate-700"></span> akan dihapus secara permanen.</p>
          </div>
        </div>

        <form id="delete-expense-form" method="POST" class="mt-6">
          @csrf
          @method ('DELETE')

          <div class="flex justify-end gap-3">
            <button
              type="button"
              id="cancel-delete-expense"
              class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
            >
              Batal
            </button>

            <button
              type="submit"
              id="confirm-delete-expense"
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
      const rupiah = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
      });

      // ==========================================
      // MODAL INPUT PENGELUARAN BARU (CREATE)
      // ==========================================
      const createModal = document.getElementById('create-expense-modal');
      const openCreateButton = document.getElementById('open-create-expense');
      const closeCreateButton = document.getElementById('close-create-expense');
      const cancelCreateButton = document.getElementById('cancel-create-expense');
      const createForm = document.getElementById('create-expense-form');
      const createSubmit = document.getElementById('create-expense-submit');
      const createQuantity = document.getElementById('create-expense-quantity');
      const createUnitPrice = document.getElementById('create-expense-unit-price');
      const createTotal = document.getElementById('create-expense-total');

      function updateCreateTotal() {
        if (!createQuantity || !createUnitPrice || !createTotal) return;
        const quantity = parseFloat(createQuantity.value) || 0;
        const unitPrice = parseFloat(createUnitPrice.value) || 0;
        createTotal.textContent = rupiah.format(quantity * unitPrice);
      }

      function openCreateModal() {
        if (!createModal) return;
        createModal.classList.remove('hidden');
        createModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        updateCreateTotal();
      }

      function closeCreateModal() {
        if (!createModal) return;
        createModal.classList.add('hidden');
        createModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
      }

      if (openCreateButton) openCreateButton.addEventListener('click', openCreateModal);
      if (closeCreateButton) closeCreateButton.addEventListener('click', closeCreateModal);
      if (cancelCreateButton) cancelCreateButton.addEventListener('click', closeCreateModal);

      if (createQuantity && createUnitPrice) {
        createQuantity.addEventListener('input', updateCreateTotal);
        createUnitPrice.addEventListener('input', updateCreateTotal);
        updateCreateTotal();
      }

      if (createModal) {
        createModal.addEventListener('click', function (event) {
          if (event.target === createModal) {
            closeCreateModal();
          }
        });
      }

      if (createForm && createSubmit) {
        createForm.addEventListener('submit', function () {
          createSubmit.disabled = true;
          createSubmit.textContent = 'Menyimpan...';
        });
      }

      // Auto-buka modal jika ada validasi error dari store
      @if ($errors->any())
        openCreateModal();
      @endif

      // ==========================================
      // MODAL EDIT PENGELUARAN
      // ==========================================
      const editModal = document.getElementById('edit-expense-modal');
      const editForm = document.getElementById('edit-expense-form');
      const closeEditButton = document.getElementById('close-edit-expense');
      const cancelEditButton = document.getElementById('cancel-edit-expense');
      const editButtons = document.querySelectorAll('.edit-expense-button');

      const editDate = document.getElementById('edit-expense-date');
      const editName = document.getElementById('edit-expense-name');
      const editCategory = document.getElementById('edit-expense-category');
      const editQuantity = document.getElementById('edit-expense-quantity');
      const editPrice = document.getElementById('edit-expense-price');
      const editNotes = document.getElementById('edit-expense-notes');
      const editTotal = document.getElementById('edit-expense-total');
      const editSubmit = document.getElementById('edit-expense-submit');

      function updateEditTotal() {
        if (!editQuantity || !editPrice || !editTotal) return;
        const quantity = parseFloat(editQuantity.value) || 0;
        const price = parseFloat(editPrice.value) || 0;
        editTotal.textContent = rupiah.format(quantity * price);
      }

      function openEditModal(button) {
        if (!editModal) return;
        editForm.action = button.dataset.updateUrl;
        editDate.value = button.dataset.date;
        editName.value = button.dataset.name;

        const categoryValue = button.dataset.category || '';
        let catExists = false;
        for (let i = 0; i < editCategory.options.length; i++) {
          if (editCategory.options[i].value === categoryValue) {
            catExists = true;
            break;
          }
        }
        if (!catExists && categoryValue) {
          const opt = document.createElement('option');
          opt.value = categoryValue;
          opt.textContent = categoryValue + ' (Arsip)';
          editCategory.appendChild(opt);
        }
        editCategory.value = categoryValue;
        editQuantity.value = button.dataset.quantity;
        editPrice.value = button.dataset.price;
        editNotes.value = button.dataset.notes || '';

        updateEditTotal();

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

      if (editQuantity && editPrice) {
        editQuantity.addEventListener('input', updateEditTotal);
        editPrice.addEventListener('input', updateEditTotal);
      }

      if (editForm && editSubmit) {
        editForm.addEventListener('submit', function () {
          editSubmit.disabled = true;
          editSubmit.textContent = 'Menyimpan...';
        });
      }

      // ==========================================
      // MODAL HAPUS PENGELUARAN
      // ==========================================
      const deleteModal = document.getElementById('delete-expense-modal');
      const deleteForm = document.getElementById('delete-expense-form');
      const deleteName = document.getElementById('delete-expense-name');
      const deleteButtons = document.querySelectorAll('.delete-expense-button');
      const cancelDeleteButton = document.getElementById('cancel-delete-expense');
      const confirmDeleteButton = document.getElementById('confirm-delete-expense');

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
          if (createModal && !createModal.classList.contains('hidden')) {
            closeCreateModal();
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
