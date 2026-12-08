@if ($transactions->count() > 0)
  <div class="overflow-x-auto">
    <table role="table" class="mobile-table w-full text-left text-sm">
      <thead
        role="rowgroup"
        class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-500 uppercase"
      >
        <tr role="row">
          <th role="columnheader" scope="col" class="px-6 py-3.5">Tipe</th>
          <th role="columnheader" scope="col" class="px-6 py-3.5">Deskripsi / Entitas</th>
          <th role="columnheader" scope="col" class="px-6 py-3.5">Kategori / Sumber</th>
          <th role="columnheader" scope="col" class="px-6 py-3.5">Tanggal</th>
          <th role="columnheader" scope="col" class="px-6 py-3.5 text-right">Nominal</th>
        </tr>
      </thead>

      <tbody role="rowgroup" class="divide-y divide-slate-100">
        @foreach ($transactions as $item)
          <tr role="row" class="transition hover:bg-slate-50/60">
            <td role="cell" data-label="Tipe" class="px-6 py-4 text-xs">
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

            <td role="cell" data-wide class="px-6 py-4 text-xs max-sm:order-first">
              <p class="font-semibold text-slate-900">{{ $item->title }}</p>
              @if ($item->subtitle)
                <p class="mt-0.5 text-[11px] text-slate-400">{{ $item->subtitle }}</p>
              @endif
            </td>

            <td role="cell" data-label="Kategori / Sumber" class="px-6 py-4 text-xs text-slate-600">
              <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-700">
                {{ $item->category }}
              </span>
            </td>

            <td role="cell" data-label="Tanggal" class="px-6 py-4 text-xs text-slate-500">
              {{
                \Carbon\Carbon::parse($item->date)->translatedFormat(
                  'd M Y',
                )
              }}
            </td>

            <td
              role="cell"
              data-label="Nominal"
              class="px-6 py-4 text-right text-xs font-semibold {{ $item->type === 'income' ? 'text-emerald-600' : 'text-slate-900' }}"
            >
              @php
                $amount = (float) $item->amount;
                $decimals = ($showCents ?? false) && round($amount) !== $amount ? 2 : 0;
              @endphp
              {{
                ($item->type === 'income' ? '+Rp' : '-Rp') .
                  number_format($amount, $decimals, ',', '.')
              }}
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
    <p class="mt-1 text-xs text-slate-400">{{
      $emptyMessage ??
        'Pemasukan dan pengeluaran yang dicatat akan muncul di sini.'
    }}</p>
  </div>
@endif
