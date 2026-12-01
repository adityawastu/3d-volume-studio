@extends('layouts.dashboard')

@section('title', 'Pengaturan - Preferensi Keuangan')
@section('page-title', 'Pengaturan')

@section('content')
<div class="space-y-6">

  {{-- HEADER & TABS --}}
  <div class="border-b border-slate-200 pb-5">
    <div>
      <h1 class="text-xl font-bold text-slate-900">Pengaturan Sistem</h1>
      <p class="mt-1 text-sm text-slate-500">Kelola preferensi studio, tarif kalkulator harga, dan konfigurasi keuangan aplikasi.</p>
    </div>

    {{-- SUBMENU TABS --}}
    <div class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
      <a
        href="{{ route('settings.calculator') }}"
        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
      >
        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
        <span>Tarif & Parameter Kalkulator</span>
      </a>

      <button
        type="button"
        disabled
        class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-400"
      >
        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
        </svg>
        <span>Profil Studio</span>
        <span class="rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500">Segera</span>
      </button>

      <a
        href="{{ route('settings.finance') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
        </svg>
        <span>Preferensi Keuangan</span>
      </a>

      <button
        type="button"
        disabled
        class="inline-flex cursor-not-allowed items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-400"
      >
        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
        <span>Preset Material</span>
        <span class="rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500">Segera</span>
      </button>

      <a
        href="{{ route('settings.users') }}"
        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
      >
        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <span>Pengguna & Tim</span>
      </a>
    </div>
  </div>

  {{-- ALERT NOTIFIKASI --}}
  @if (session('success'))
    <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-800">
      <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <div class="flex-1 text-sm font-medium">{{ session('success') }}</div>
    </div>
  @endif

  @if ($errors->any())
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800">
      <div class="flex items-center gap-2 font-semibold">
        <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Terjadi kesalahan saat menyimpan pengaturan:</span>
      </div>
      <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-rose-700">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('settings.finance.update') }}" method="POST" id="finance-settings-form" class="space-y-8">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">

      {{-- SEKSI 1: KATEGORI PENGELUARAN --}}
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
          <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
              <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                  </svg>
                </span>
                <h2 class="text-base font-semibold text-slate-900">Kategori Pengeluaran</h2>
              </div>
              <p class="mt-1.5 text-xs text-slate-500">
                Kategori dinamis untuk form pencatatan dan filter laporan pengeluaran operasional.
              </p>
            </div>
            <button
              type="button"
              onclick="resetExpenseCategories()"
              class="shrink-0 text-xs font-medium text-slate-500 transition hover:text-indigo-600"
              title="Kembalikan ke kategori standar"
            >
              Reset Standar
            </button>
          </div>

          {{-- Container List Kategori --}}
          <div id="expense-categories-container" class="mt-4 space-y-2.5">
            @php
              $currentCategories = old('expense_categories', $expenseCategories);
            @endphp
            @foreach ($currentCategories as $index => $category)
              <div class="category-row flex items-center gap-2">
                <span class="row-number flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-600">
                  {{ $loop->iteration }}
                </span>
                <input
                  type="text"
                  name="expense_categories[]"
                  value="{{ $category }}"
                  placeholder="Nama kategori..."
                  required
                  maxlength="100"
                  class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
                <button
                  type="button"
                  onclick="removeCategoryRow(this)"
                  class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600"
                  title="Hapus Kategori"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            @endforeach
          </div>
        </div>

        <div class="mt-5 border-t border-slate-100 pt-4">
          <button
            type="button"
            onclick="addExpenseCategoryRow()"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50/50 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-indigo-400 hover:bg-indigo-50/50 hover:text-indigo-600"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kategori Pengeluaran</span>
          </button>
        </div>
      </div>

      {{-- SEKSI 2: DAFTAR REKENING / METODE PEMBAYARAN --}}
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
          <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
              <div class="flex items-center gap-2">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                  </svg>
                </span>
                <h2 class="text-base font-semibold text-slate-900">Rekening & Metode Pembayaran</h2>
              </div>
              <p class="mt-1.5 text-xs text-slate-500">
                Pilihan metode penerimaan dana untuk pencatatan pemasukan manual (bank, QRIS, tunai).
              </p>
            </div>
            <button
              type="button"
              onclick="resetPaymentMethods()"
              class="shrink-0 text-xs font-medium text-slate-500 transition hover:text-emerald-600"
              title="Kembalikan ke metode standar"
            >
              Reset Standar
            </button>
          </div>

          {{-- Container List Metode Pembayaran --}}
          <div id="payment-methods-container" class="mt-4 space-y-2.5">
            @php
              $currentMethods = old('payment_methods', $paymentMethods);
            @endphp
            @foreach ($currentMethods as $index => $method)
              <div class="method-row flex items-center gap-2">
                <span class="row-number flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-600">
                  {{ $loop->iteration }}
                </span>
                <input
                  type="text"
                  name="payment_methods[]"
                  value="{{ $method }}"
                  placeholder="Nama rekening / metode (misal: BCA, QRIS, Tunai)..."
                  required
                  maxlength="100"
                  class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 transition outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                />
                <button
                  type="button"
                  onclick="removeMethodRow(this)"
                  class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600"
                  title="Hapus Metode"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            @endforeach
          </div>
        </div>

        <div class="mt-5 border-t border-slate-100 pt-4">
          <button
            type="button"
            onclick="addPaymentMethodRow()"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50/50 px-4 py-2.5 text-xs font-semibold text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50/50 hover:text-emerald-600"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Metode Pembayaran</span>
          </button>
        </div>
      </div>

    </div>

    {{-- KOTAK INFORMASI / CATATAN KEBIJAKAN --}}
    <div class="flex items-start gap-3.5 rounded-2xl border border-blue-100 bg-blue-50/70 p-4 text-xs text-blue-900">
      <svg class="mt-0.5 h-4 w-4 shrink-0 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <div class="space-y-1">
        <p class="font-semibold text-blue-950">Catatan Perubahan Data:</p>
        <p class="text-blue-800 leading-relaxed">
          Mengubah atau menghapus kategori atau metode pembayaran di sini tidak akan menghapus data transaksi pengeluaran dan pemasukan yang sudah tersimpan sebelumnya di sistem. Pilihan baru akan langsung tersedia di formulir pencatatan transaksi berikutnya.
        </p>
      </div>
    </div>

    {{-- TOMBOL SIMPAN AKSI --}}
    <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
      <a
        href="{{ route('settings.calculator') }}"
        class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
      >
        Batal
      </a>
      <button
        type="submit"
        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>Simpan Preferensi Keuangan</span>
      </button>
    </div>

  </form>
</div>

<script>
  const defaultExpenseCategories = @json(\App\Models\Setting::DEFAULT_EXPENSE_CATEGORIES);
  const defaultPaymentMethods = @json(\App\Models\Setting::DEFAULT_PAYMENT_METHODS);

  function updateRowNumbers(containerSelector, rowSelector) {
    const container = document.querySelector(containerSelector);
    if (!container) return;
    const rows = container.querySelectorAll(rowSelector);
    rows.forEach((row, idx) => {
      const numberBadge = row.querySelector('.row-number');
      if (numberBadge) {
        numberBadge.textContent = idx + 1;
      }
    });
  }

  // KATEGORI PENGELUARAN
  function addExpenseCategoryRow(value = '') {
    const container = document.getElementById('expense-categories-container');
    const row = document.createElement('div');
    row.className = 'category-row flex items-center gap-2';
    row.innerHTML = `
      <span class="row-number flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-600"></span>
      <input
        type="text"
        name="expense_categories[]"
        value="${value.replace(/"/g, '&quot;')}"
        placeholder="Nama kategori..."
        required
        maxlength="100"
        class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
      />
      <button
        type="button"
        onclick="removeCategoryRow(this)"
        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600"
        title="Hapus Kategori"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </button>
    `;
    container.appendChild(row);
    updateRowNumbers('#expense-categories-container', '.category-row');
    const input = row.querySelector('input');
    if (input && !value) input.focus();
  }

  function removeCategoryRow(button) {
    const container = document.getElementById('expense-categories-container');
    const rows = container.querySelectorAll('.category-row');
    if (rows.length <= 1) {
      alert('Minimal harus ada 1 kategori pengeluaran.');
      return;
    }
    const row = button.closest('.category-row');
    if (row) {
      row.remove();
      updateRowNumbers('#expense-categories-container', '.category-row');
    }
  }

  function resetExpenseCategories() {
    if (!confirm('Kembalikan daftar kategori pengeluaran ke default bawaan sistem?')) {
      return;
    }
    const container = document.getElementById('expense-categories-container');
    container.innerHTML = '';
    defaultExpenseCategories.forEach(cat => addExpenseCategoryRow(cat));
  }

  // METODE PEMBAYARAN
  function addPaymentMethodRow(value = '') {
    const container = document.getElementById('payment-methods-container');
    const row = document.createElement('div');
    row.className = 'method-row flex items-center gap-2';
    row.innerHTML = `
      <span class="row-number flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-600"></span>
      <input
        type="text"
        name="payment_methods[]"
        value="${value.replace(/"/g, '&quot;')}"
        placeholder="Nama rekening / metode (misal: BCA, QRIS, Tunai)..."
        required
        maxlength="100"
        class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 transition outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
      />
      <button
        type="button"
        onclick="removeMethodRow(this)"
        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-slate-400 transition hover:border-rose-300 hover:bg-rose-50 hover:text-rose-600"
        title="Hapus Metode"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
        </svg>
      </button>
    `;
    container.appendChild(row);
    updateRowNumbers('#payment-methods-container', '.method-row');
    const input = row.querySelector('input');
    if (input && !value) input.focus();
  }

  function removeMethodRow(button) {
    const container = document.getElementById('payment-methods-container');
    const rows = container.querySelectorAll('.method-row');
    if (rows.length <= 1) {
      alert('Minimal harus ada 1 metode pembayaran.');
      return;
    }
    const row = button.closest('.method-row');
    if (row) {
      row.remove();
      updateRowNumbers('#payment-methods-container', '.method-row');
    }
  }

  function resetPaymentMethods() {
    if (!confirm('Kembalikan daftar rekening / metode pembayaran ke default bawaan sistem?')) {
      return;
    }
    const container = document.getElementById('payment-methods-container');
    container.innerHTML = '';
    defaultPaymentMethods.forEach(method => addPaymentMethodRow(method));
  }
</script>
@endsection

