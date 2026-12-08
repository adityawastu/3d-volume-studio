@extends ('layouts.dashboard')

@section ('title', 'Hitung Harga')
@section ('page-title', 'Hitung Harga')

@section ('content')
  <div class="space-y-5 sm:space-y-6">
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Hitung Harga Model 3D</h1>
        <p class="mt-1 text-sm text-slate-500">Riwayat perhitungan</p>
      </div>

      <a
        href="{{ route('calculator.create') }}"
        class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 sm:w-auto"
      >
        Hitung Harga
      </a>
    </div>

    @if (session('success'))
      <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ session('success') }}
      </p>
    @endif

    @if (session('error'))
      <p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</p>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table role="table" class="mobile-table w-full text-left text-sm">
          <thead role="rowgroup" class="border-b border-slate-200 bg-slate-50">
            <tr role="row" class="text-slate-500">
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Referensi</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Berat</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Waktu</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Rasio</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Jumlah CO Shopee</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Harga</th>
              <th role="columnheader" scope="col" class="px-3 py-4 font-medium xl:px-5">Konfirmasi Print</th>
            </tr>
          </thead>

          <tbody role="rowgroup" class="divide-y divide-slate-100">
            @forelse ($calculations as $calculation)
              <tr role="row">
                <td role="cell" data-wide data-label="Referensi" class="px-3 py-4 text-slate-600 xl:px-5">
                  {{ $calculation->reference_no }}
                </td>
                <td role="cell" data-label="Berat" class="px-3 py-4 text-slate-600 xl:px-5">
                  {{ number_format($calculation->weight, 2, ',', '.') }} gram
                </td>
                <td role="cell" data-label="Waktu" class="px-3 py-4 text-slate-600 xl:px-5">
                  {{ $calculation->hours }}j {{ $calculation->minutes }}m
                </td>
                <td role="cell" data-label="Rasio" class="px-3 py-4 text-slate-600 xl:px-5">
                  {{ number_format($calculation->ratio, 2, ',', '.') }}
                </td>
                <td role="cell" data-label="Jumlah CO Shopee" class="px-3 py-4 text-slate-600 xl:px-5">
                  {{
                    number_format(
                      $calculation->total_price / max(1, $shopeeUnitPrice),
                    )
                  }}
                </td>
                <td role="cell" data-label="Harga" class="px-3 py-4 text-slate-600 xl:px-5">
                  Rp{{ number_format($calculation->total_price, 0, ',', '.') }}
                </td>
                <td role="cell" data-actions data-label="Konfirmasi Print" class="px-3 py-4 xl:px-5">
                  <div class="flex flex-wrap items-center gap-2">
                    @if ($calculation->status === \App\Models\Calculation::STATUS_PENDING)
                      <form method="POST" action="{{ route('orders.fix', $calculation) }}">
                        @csrf
                        @method ('PATCH')
                        <button
                          type="submit"
                          class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 hover:bg-emerald-100"
                          aria-label="Ya, cetak {{ $calculation->reference_no }}"
                        >
                          Ya
                        </button>
                      </form>
                      <form method="POST" action="{{ route('orders.cancel', $calculation) }}">
                        @csrf
                        @method ('PATCH')
                        <button
                          type="submit"
                          class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                          aria-label="Tidak, jangan cetak {{ $calculation->reference_no }}"
                        >
                          Tidak
                        </button>
                      </form>
                    @elseif ($calculation->status === \App\Models\Calculation::STATUS_FIXED)
                      <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"
                        >Dikonfirmasi</span
                      >
                    @else
                      <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600"
                        >Tidak Dicetak</span
                      >
                    @endif

                    <a
                      href="{{ route('calculator.show', $calculation) }}"
                      class="rounded-lg px-2 py-2 text-xs font-medium text-indigo-700 hover:bg-indigo-50"
                    >
                      Lihat Hasil
                    </a>
                  </div>
                </td>
              </tr>
            @empty
              <tr role="row">
                <td role="cell" colspan="7" class="px-5 py-8 text-center text-slate-500">
                  Belum ada riwayat perhitungan.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($calculations->hasPages())
        <div class="border-t border-slate-200 px-4 py-4 sm:px-5">{{ $calculations->links('pagination.custom') }}</div>
      @endif
    </div>
  </div>

@endsection
