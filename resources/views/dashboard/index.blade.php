@extends ('layouts.dashboard')

@section ('title', 'Dashboard')
@section ('page-title', 'Dashboard')

@section ('content')
  <div class="space-y-6">
    {{-- HEADER & QUICK ACTIONS --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Dashboard Keuangan</h1>
        <p class="mt-1 text-sm text-slate-500">
          Periode aktif: <span class="font-semibold text-slate-800">{{ $summary['period_label'] }}</span>
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2.5">
        <a
          href="{{ route('calculator.create') }}"
          class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          Hitung Harga Cetak
        </a>

        <a
          href="{{ route('finance.incomes.index') }}"
          class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
        >
          <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
          </svg>
          Pemasukan
        </a>

        <a
          href="{{ route('finance.expenses.index') }}"
          class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50"
        >
          <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
          </svg>
          Pengeluaran
        </a>
      </div>
    </div>

    {{-- FILTER PERIODE & TANGGAL --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
        {{-- PRESET TOMBOL CEPAT --}}
        <div class="flex flex-wrap items-center gap-1.5">
          <a
            href="{{ route('dashboard', ['period' => 'this_month']) }}"
            class="rounded-xl px-3.5 py-2 text-xs font-medium transition {{ $summary['period'] === 'this_month' ? 'bg-slate-900 text-white font-semibold' : 'border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
          >
            Bulan Ini
          </a>

          <a
            href="{{ route('dashboard', ['period' => 'last_month']) }}"
            class="rounded-xl px-3.5 py-2 text-xs font-medium transition {{ $summary['period'] === 'last_month' ? 'bg-slate-900 text-white font-semibold' : 'border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
          >
            Bulan Lalu
          </a>

          <a
            href="{{ route('dashboard', ['period' => 'this_year']) }}"
            class="rounded-xl px-3.5 py-2 text-xs font-medium transition {{ $summary['period'] === 'this_year' ? 'bg-slate-900 text-white font-semibold' : 'border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
          >
            Tahun Ini
          </a>

          <a
            href="{{ route('dashboard', ['period' => 'all']) }}"
            class="rounded-xl px-3.5 py-2 text-xs font-medium transition {{ $summary['period'] === 'all' ? 'bg-slate-900 text-white font-semibold' : 'border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
          >
            Semua Waktu
          </a>
        </div>

        {{-- FORM PILIH BULAN / RENTANG TANGGAL --}}
        <div class="flex flex-wrap items-center gap-3">
          {{-- PILIH BULAN TERTENTU --}}
          <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2">
            <input
              type="month"
              name="month"
              value="{{ $summary['selected_month'] }}"
              class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            />

            <button
              type="submit"
              class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-50"
            >
              Pilih Bulan
            </button>
          </form>

          <span class="hidden text-xs text-slate-300 sm:inline">|</span>

          {{-- RENTANG TANGGAL SPESIFIK --}}
          <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input
              type="date"
              name="start_date"
              value="{{ $summary['start_date'] }}"
              placeholder="Mulai"
              required
              class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            />

            <span class="text-xs text-slate-400">s/d</span>

            <input
              type="date"
              name="end_date"
              value="{{ $summary['end_date'] }}"
              placeholder="Sampai"
              required
              class="rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            />

            <button
              type="submit"
              class="rounded-xl bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-slate-900"
            >
              Filter Tanggal
            </button>
          </form>

          @if (request()->hasAny(['month', 'period', 'start_date', 'end_date']) && request('period') !== 'this_month')
            <a href="{{ route('dashboard') }}" class="text-xs font-medium text-rose-600 transition hover:text-rose-800">
              Reset
            </a>
          @endif
        </div>
      </div>
    </div>

    {{-- SUCCESS ALERT --}}
    @if (session('success'))
      <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
        <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <p class="text-sm font-medium">{{ session('success') }}</p>
      </div>
    @endif

    {{-- 4 KARTU KPI FINANSIAL --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-2">
      {{-- TOTAL PEMASUKAN --}}
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium tracking-wider text-slate-500 uppercase">Total Pemasukan</p>
          <div class="rounded-lg bg-emerald-50 p-2 text-emerald-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <p class="mt-3 text-2xl font-bold text-slate-900">Rp{{ number_format($summary['income'], 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $summary['income_count'] }} Transaksi masuk pada periode ini</p>
      </div>

      {{-- TOTAL PENGELUARAN --}}
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium tracking-wider text-slate-500 uppercase">Total Pengeluaran</p>
          <div class="rounded-lg bg-rose-50 p-2 text-rose-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </div>
        </div>
        <p class="mt-3 text-2xl font-bold text-slate-900">Rp{{ number_format($summary['expense'], 0, ',', '.') }}</p>
        <p class="mt-1 text-xs text-slate-400">{{ $summary['expense_count'] }} Transaksi pengeluaran tercatat</p>
      </div>

      {{-- PEMASUKAN SHOPEE --}}
      {{-- <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium tracking-wider text-slate-500 uppercase">Pemasukan Shopee</p>
          <div class="rounded-lg bg-amber-50 p-2 text-amber-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
          </div>
        </div>
        <p class="mt-3 text-2xl font-bold text-slate-900">
          Rp{{ number_format($summary['income_shopee'], 0, ',', '.') }}
        </p>
        <p class="mt-1 text-xs text-slate-400">
          @if ($summary['income'] > 0)
            {{
              round(
                ($summary['income_shopee'] / $summary['income']) * 100,
                1,
              )
            }}% dari total pemasukan
          @else
            Laporan mutasi Shopee
          @endif
        </p>
      </div> --}}

      {{-- PEMASUKAN MANUAL --}}
      {{-- <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <p class="text-xs font-medium tracking-wider text-slate-500 uppercase">Pemasukan Manual</p>
          <div class="rounded-lg bg-indigo-50 p-2 text-indigo-600">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
        </div>
        <p class="mt-3 text-2xl font-bold text-slate-900">
          Rp{{ number_format($summary['income_manual'], 0, ',', '.') }}
        </p>
        <p class="mt-1 text-xs text-slate-400">
          @if ($summary['income'] > 0)
            {{
              round(
                ($summary['income_manual'] / $summary['income']) * 100,
                1,
              )
            }}% dari total pemasukan
          @else
            Pesanan langsung / transfer bank
          @endif
        </p>
      </div> --}}
    </div>

    {{-- GRAFIK MASING-MASING PEMASUKAN DAN PENGELUARAN TIAP BULAN (PILL CAPSULE DESIGN) --}}
    <div class="grid gap-6 lg:grid-cols-2">
      {{-- KARTU GRAFIK PEMASUKAN --}}
      <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          {{-- ICON & TITLE --}}
          <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900">Grafik Pemasukan Bulanan</h2>
              <p class="text-xs text-slate-400">Tren mutasi uang masuk studio</p>
            </div>
          </div>

          {{-- TOGGLE RANGE & LINK ARROW --}}
          <div class="flex items-center gap-2 self-start sm:self-auto">
            <div class="inline-flex items-center rounded-full bg-slate-100 p-1 text-xs">
              <button
                type="button"
                id="income-btn-6m"
                class="rounded-full bg-emerald-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition"
              >
                6 Bulan
              </button>
              <button
                type="button"
                id="income-btn-12m"
                class="rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900"
              >
                1 Tahun
              </button>
            </div>

            <a
              href="{{ route('finance.incomes.index') }}"
              title="Buka Laporan Pemasukan"
              class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7V17" />
              </svg>
            </a>
          </div>
        </div>

        {{-- CANVAS GRAFIK --}}
        <div class="mt-6 h-60 w-full">
          <canvas id="incomeChart"></canvas>
        </div>
      </div>

      {{-- KARTU GRAFIK PENGELUARAN --}}
      <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          {{-- ICON & TITLE --}}
          <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-700">
              <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
              </svg>
            </div>
            <div>
              <h2 class="text-base font-bold text-slate-900">Grafik Pengeluaran Bulanan</h2>
              <p class="text-xs text-slate-400">Tren biaya modal &amp; operasional</p>
            </div>
          </div>

          {{-- TOGGLE RANGE & LINK ARROW --}}
          <div class="flex items-center gap-2 self-start sm:self-auto">
            <div class="inline-flex items-center rounded-full bg-slate-100 p-1 text-xs">
              <button
                type="button"
                id="expense-btn-6m"
                class="rounded-full bg-rose-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition"
              >
                6 Bulan
              </button>
              <button
                type="button"
                id="expense-btn-12m"
                class="rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900"
              >
                1 Tahun
              </button>
            </div>

            <a
              href="{{ route('finance.expenses.index') }}"
              title="Buka Laporan Pengeluaran"
              class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200"
            >
              <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M17 7H7M17 7V17" />
              </svg>
            </a>
          </div>
        </div>

        {{-- CANVAS GRAFIK --}}
        <div class="mt-6 h-60 w-full">
          <canvas id="expenseChart"></canvas>
        </div>
      </div>
    </div>

    {{-- SEKSI ANALISIS PENGELUARAN & SHORTCUT KALKULATOR --}}
    <div class="grid gap-6 lg:grid-cols-1">
      {{-- BREAKDOWN PENGELUARAN (2 Kolom) --}}
      <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
          <div>
            <h2 class="text-base font-semibold text-slate-900">Komposisi Pengeluaran</h2>
            <p class="mt-0.5 text-xs text-slate-500">Distribusi alokasi biaya pada periode {{ $summary['period_label'] }}.</p>
          </div>
          <a
            href="{{ route('finance.expenses.index') }}"
            class="text-xs font-medium text-indigo-600 transition hover:text-indigo-800"
          >
            Kelola Pengeluaran &rarr;
          </a>
        </div>

        <div class="mt-5">
          @if ($expensesByCategory->count() > 0)
            <div class="space-y-4">
              @foreach ($expensesByCategory as $item)
                @php
                  $percentage = $summary['expense'] > 0 ? round(($item->total / $summary['expense']) * 100, 1) : 0;
                @endphp
                <div>
                  <div class="flex items-center justify-between text-xs">
                    <span class="font-medium text-slate-700">{{ $item->category }}</span>
                    <span class="font-semibold text-slate-900">
                      Rp{{ number_format($item->total, 0, ',', '.') }}
                      <span class="font-normal text-slate-400">({{ $percentage }}%)</span>
                    </span>
                  </div>
                  <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div
                      class="h-full rounded-full bg-indigo-600 transition-all duration-300"
                      style="width: {{ $percentage }}%"
                    ></div>
                  </div>
                </div>
              @endforeach
            </div>
          @else
            <div class="flex min-h-36 flex-col items-center justify-center text-center text-xs text-slate-400">
              <svg class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
              </svg>
              <p class="mt-2 font-medium text-slate-600">Tidak ada pengeluaran pada periode ini.</p>
              <p class="mt-0.5">Catat pengeluaran baru untuk melihat alokasi anggaran.</p>
            </div>
          @endif
        </div>
      </div>
    </div>

    {{-- MUTASI KEUANGAN TERBARU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
        <div>
          <h2 class="text-base font-semibold text-slate-900">Transaksi Keuangan Terbaru</h2>
          <p class="text-xs text-slate-500">Mutasi kas masuk dan keluar yang tercatat pada periode ini.</p>
        </div>

        <div class="flex items-center gap-3 text-xs">
          <a
            href="{{ route('finance.incomes.index') }}"
            class="font-medium text-indigo-600 transition hover:text-indigo-800"
          >
            Pemasukan &rarr;
          </a>
          <span class="text-slate-300">|</span>
          <a
            href="{{ route('finance.expenses.index') }}"
            class="font-medium text-indigo-600 transition hover:text-indigo-800"
          >
            Pengeluaran &rarr;
          </a>
        </div>
      </div>

      @if ($recentTransactions->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-500 uppercase">
              <tr>
                <th class="px-6 py-3.5">Tipe</th>
                <th class="px-6 py-3.5">Deskripsi / Entitas</th>
                <th class="px-6 py-3.5">Kategori / Sumber</th>
                <th class="px-6 py-3.5">Tanggal</th>
                <th class="px-6 py-3.5 text-right">Nominal</th>
              </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
              @foreach ($recentTransactions as $item)
                <tr class="transition hover:bg-slate-50/60">
                  <td class="px-6 py-4 text-xs">
                    @if ($item->type === 'income')
                      <span
                        class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-emerald-600/20 ring-inset"
                      >
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                        Masuk
                      </span>
                    @else
                      <span
                        class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-700 ring-1 ring-rose-600/20 ring-inset"
                      >
                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                        Keluar
                      </span>
                    @endif
                  </td>

                  <td class="px-6 py-4 text-xs">
                    <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                    @if ($item->subtitle)
                      <p class="mt-0.5 text-[11px] text-slate-400">{{ $item->subtitle }}</p>
                    @endif
                  </td>

                  <td class="px-6 py-4 text-xs text-slate-600">
                    <span
                      class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700"
                    >
                      {{ $item->category }}
                    </span>
                  </td>

                  <td class="px-6 py-4 text-xs text-slate-500">
                    {{
                      \Carbon\Carbon::parse($item->date)->translatedFormat(
                        'd M Y',
                      )
                    }}
                  </td>

                  <td
                    class="px-6 py-4 text-right text-xs font-semibold {{ $item->type === 'income' ? 'text-emerald-600' : 'text-slate-900' }}"
                  >
                    {{ $item->type === 'income' ? '+' : '-' }}Rp{{ number_format($item->amount, 0, ',', '.') }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="flex min-h-48 flex-col items-center justify-center p-8 text-center">
          <div class="rounded-full bg-slate-100 p-3 text-slate-400">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <p class="mt-3 text-sm font-semibold text-slate-700">Belum Ada Transaksi Keuangan</p>
          <p class="mt-1 text-xs text-slate-400">Tidak ada mutasi kas yang tercatat pada rentang periode ini.</p>
        </div>
      @endif
    </div>
  </div>
@endsection

@push ('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const chartData = @json ($chartData);

      const formatShort = function (val) {
        if (val >= 1000000) {
          return (val / 1000000).toFixed(1).replace('.0', '') + 'M';
        }
        if (val >= 1000) {
          return (val / 1000).toFixed(0) + 'k';
        }
        return val;
      };

      const formatCurrencyFull = function (val) {
        return 'Rp ' + Number(val).toLocaleString('id-ID');
      };

      // Plugin untuk menggambar titik lingkaran dan floating badge total di atas setiap bar bulan
      const barBadgePlugin = {
        id: 'barBadge',
        afterDatasetsDraw(chart) {
          const { ctx, data } = chart;
          const dataset = data.datasets[0];
          if (!dataset || !dataset.data || dataset.data.length === 0) return;

          const meta = chart.getDatasetMeta(0);
          if (!meta || !meta.data) return;

          const isCompact = chart.data.labels.length > 7;
          const color = dataset.peakColor || '#047857';

          dataset.data.forEach((val, idx) => {
            if (!val || val <= 0) return;

            const bar = meta.data[idx];
            if (!bar) return;

            const x = bar.x;
            const y = bar.y;

            ctx.save();

            // 1. Titik lingkaran konektor di atas bar
            ctx.fillStyle = color;
            ctx.beginPath();
            ctx.arc(x, y - 5, isCompact ? 3 : 3.5, 0, Math.PI * 2);
            ctx.fill();

            // 2. Floating pill badge
            const badgeText = formatShort(val);
            ctx.font = isCompact ? '700 9px sans-serif' : '700 10px sans-serif';
            const textWidth = ctx.measureText(badgeText).width;
            const badgeWidth = Math.max(textWidth + (isCompact ? 10 : 14), isCompact ? 32 : 38);
            const badgeHeight = isCompact ? 16 : 18;
            const badgeX = x - badgeWidth / 2;
            const badgeY = y - (isCompact ? 26 : 29);

            // Badge pill
            ctx.fillStyle = color;
            ctx.beginPath();
            if (ctx.roundRect) {
              ctx.roundRect(badgeX, badgeY, badgeWidth, badgeHeight, isCompact ? 8 : 9);
            } else {
              ctx.rect(badgeX, badgeY, badgeWidth, badgeHeight);
            }
            ctx.fill();

            // Pointer segitiga ke arah titik
            ctx.beginPath();
            ctx.moveTo(x - 3.5, badgeY + badgeHeight);
            ctx.lineTo(x + 3.5, badgeY + badgeHeight);
            ctx.lineTo(x, badgeY + badgeHeight + 3);
            ctx.closePath();
            ctx.fill();

            // Teks badge
            ctx.fillStyle = '#ffffff';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(badgeText, x, badgeY + badgeHeight / 2);

            ctx.restore();
          });
        },
      };

      function buildColors(dataArray, normalColor, peakColor) {
        const maxVal = Math.max(...dataArray, 0);
        return dataArray.map((val) => (val > 0 && val === maxVal ? peakColor : normalColor));
      }

      const commonScales = {
        x: {
          grid: { display: false },
          ticks: {
            font: { size: 10, weight: '600' },
            color: '#94a3b8',
          },
          border: { display: false },
        },
        y: {
          beginAtZero: true,
          grace: '12%',
          grid: {
            color: '#e2e8f0',
            borderDash: [4, 4],
          },
          border: { display: false },
          ticks: {
            font: { size: 10 },
            color: '#94a3b8',
            callback: function (val) {
              return formatShort(val);
            },
          },
        },
      };

      // ==========================================
      // 1. INISIALISASI CHART PEMASUKAN
      // ==========================================
      const normalIncomeColor = '#8dd1b4'; // Mint pastel sesuai gambar
      const peakIncomeColor = '#047857'; // Forest green solid sesuai gambar

      const incomeCtx = document.getElementById('incomeChart');
      let incomeChartInstance = null;

      if (incomeCtx) {
        const initialIncomeColors = buildColors(chartData.income_6m, normalIncomeColor, peakIncomeColor);

        incomeChartInstance = new Chart(incomeCtx, {
          type: 'bar',
          data: {
            labels: chartData.labels_6m,
            datasets: [
              {
                label: 'Pemasukan',
                data: chartData.income_6m,
                backgroundColor: initialIncomeColors,
                hoverBackgroundColor: '#059669',
                borderRadius: 9999,
                borderSkipped: false,
                maxBarThickness: 38,
                barPercentage: 0.55,
                peakColor: peakIncomeColor,
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
              padding: { top: 34 },
            },
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  title: function (items) {
                    const idx = items[0].dataIndex;
                    const is12m = incomeChartInstance.data.labels.length === 12;
                    return is12m ? chartData.full_labels_12m[idx] : chartData.full_labels_6m[idx];
                  },
                  label: function (ctx) {
                    return ' Pemasukan: ' + formatCurrencyFull(ctx.raw);
                  },
                },
              },
            },
            scales: commonScales,
          },
          plugins: [barBadgePlugin],
        });

        // Toggle 6 Bulan vs 1 Tahun
        const btnInc6m = document.getElementById('income-btn-6m');
        const btnInc12m = document.getElementById('income-btn-12m');

        btnInc6m.addEventListener('click', function () {
          incomeChartInstance.data.labels = chartData.labels_6m;
          incomeChartInstance.data.datasets[0].data = chartData.income_6m;
          incomeChartInstance.data.datasets[0].backgroundColor = buildColors(
            chartData.income_6m,
            normalIncomeColor,
            peakIncomeColor,
          );
          incomeChartInstance.update();

          btnInc6m.className = 'rounded-full bg-emerald-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition';
          btnInc12m.className = 'rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900';
        });

        btnInc12m.addEventListener('click', function () {
          incomeChartInstance.data.labels = chartData.labels_12m;
          incomeChartInstance.data.datasets[0].data = chartData.income_12m;
          incomeChartInstance.data.datasets[0].backgroundColor = buildColors(
            chartData.income_12m,
            normalIncomeColor,
            peakIncomeColor,
          );
          incomeChartInstance.update();

          btnInc12m.className = 'rounded-full bg-emerald-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition';
          btnInc6m.className = 'rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900';
        });
      }

      // ==========================================
      // 2. INISIALISASI CHART PENGELUARAN
      // ==========================================
      const normalExpenseColor = '#fca5a5'; // Coral rose pastel
      const peakExpenseColor = '#be123c'; // Crimson deep rose

      const expenseCtx = document.getElementById('expenseChart');
      let expenseChartInstance = null;

      if (expenseCtx) {
        const initialExpenseColors = buildColors(chartData.expense_6m, normalExpenseColor, peakExpenseColor);

        expenseChartInstance = new Chart(expenseCtx, {
          type: 'bar',
          data: {
            labels: chartData.labels_6m,
            datasets: [
              {
                label: 'Pengeluaran',
                data: chartData.expense_6m,
                backgroundColor: initialExpenseColors,
                hoverBackgroundColor: '#e11d48',
                borderRadius: 9999,
                borderSkipped: false,
                maxBarThickness: 38,
                barPercentage: 0.55,
                peakColor: peakExpenseColor,
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
              padding: { top: 34 },
            },
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  title: function (items) {
                    const idx = items[0].dataIndex;
                    const is12m = expenseChartInstance.data.labels.length === 12;
                    return is12m ? chartData.full_labels_12m[idx] : chartData.full_labels_6m[idx];
                  },
                  label: function (ctx) {
                    return ' Pengeluaran: ' + formatCurrencyFull(ctx.raw);
                  },
                },
              },
            },
            scales: commonScales,
          },
          plugins: [barBadgePlugin],
        });

        // Toggle 6 Bulan vs 1 Tahun
        const btnExp6m = document.getElementById('expense-btn-6m');
        const btnExp12m = document.getElementById('expense-btn-12m');

        btnExp6m.addEventListener('click', function () {
          expenseChartInstance.data.labels = chartData.labels_6m;
          expenseChartInstance.data.datasets[0].data = chartData.expense_6m;
          expenseChartInstance.data.datasets[0].backgroundColor = buildColors(
            chartData.expense_6m,
            normalExpenseColor,
            peakExpenseColor,
          );
          expenseChartInstance.update();

          btnExp6m.className = 'rounded-full bg-rose-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition';
          btnExp12m.className = 'rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900';
        });

        btnExp12m.addEventListener('click', function () {
          expenseChartInstance.data.labels = chartData.labels_12m;
          expenseChartInstance.data.datasets[0].data = chartData.expense_12m;
          expenseChartInstance.data.datasets[0].backgroundColor = buildColors(
            chartData.expense_12m,
            normalExpenseColor,
            peakExpenseColor,
          );
          expenseChartInstance.update();

          btnExp12m.className = 'rounded-full bg-rose-700 px-3.5 py-1.5 font-semibold text-white shadow-sm transition';
          btnExp6m.className = 'rounded-full px-3.5 py-1.5 font-medium text-slate-600 transition hover:text-slate-900';
        });
      }
    });
  </script>
@endpush
