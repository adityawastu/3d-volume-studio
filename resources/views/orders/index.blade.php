@extends ('layouts.dashboard')

@section ('title', 'Orders')
@section ('page-title', 'Orders')

@section ('content')
  <div class="space-y-5 sm:space-y-6">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">Orders</h1>
        <p class="mt-1 text-sm text-slate-500">Perhitungan yang sudah dikonfirmasi untuk dicetak.</p>
      </div>
      <a
        href="{{ route('calculator.index') }}"
        class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
      >
        Riwayat Perhitungan
      </a>
    </div>

    @if (session('success'))
      <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('success') }}</p>
    @endif

    @error ('print_status')
      <p role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ $message }}</p>
    @enderror

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      <form
        action="{{ route('orders.index') }}"
        method="GET"
        class="flex flex-wrap items-center gap-2 border-b border-slate-200 p-4 sm:px-5"
      >
        <label for="order-search" class="sr-only">Cari nomor referensi</label>
        <input
          id="order-search"
          type="search"
          name="q"
          value="{{ $search }}"
          placeholder="Cari nomor referensi"
          class="min-h-11 min-w-0 flex-1 rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-indigo-500 sm:max-w-sm"
        />
        <button
          type="submit"
          class="min-h-11 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800"
        >
          Cari
        </button>
        @if ($search !== '')
          <a
            href="{{ route('orders.index') }}"
            class="inline-flex min-h-11 items-center px-2 text-sm font-medium text-slate-600 hover:text-slate-900"
            >Reset</a
          >
        @endif
      </form>

      <div class="overflow-x-auto">
        <table role="table" class="mobile-table w-full text-left text-sm">
          <thead role="rowgroup" class="border-b border-slate-200 bg-slate-50 text-slate-500">
            <tr role="row">
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Referensi</th>
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Berat</th>
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Waktu Cetak</th>
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Harga</th>
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Dikonfirmasi</th>
              <th role="columnheader" scope="col" class="px-5 py-3 font-medium">Print Status</th>
            </tr>
          </thead>
          <tbody role="rowgroup" class="divide-y divide-slate-100">
            @forelse ($orders as $order)
              <tr role="row" class="hover:bg-slate-50">
                <td role="cell" data-wide data-label="Referensi" class="px-5 py-4">
                  <a
                    href="{{ route('calculator.show', $order) }}"
                    class="font-semibold text-indigo-700 hover:underline"
                    >{{ $order->reference_no }}</a
                  >
                </td>
                <td role="cell" data-label="Berat" class="px-5 py-4 text-slate-600">
                  {{ number_format($order->weight, 2, ',', '.') }} g
                </td>
                <td role="cell" data-label="Waktu Cetak" class="px-5 py-4 text-slate-600">
                  {{ $order->hours }}j {{ $order->minutes }}m
                </td>
                <td role="cell" data-label="Harga" class="px-5 py-4 font-medium text-slate-900">
                  Rp{{ number_format($order->total_price, 0, ',', '.') }}
                </td>
                <td role="cell" data-label="Dikonfirmasi" class="px-5 py-4 text-slate-600">
                  {{
                    $order->fixed_at?->translatedFormat('d M Y, H:i') ??
                      '—'
                  }}
                </td>
                <td role="cell" data-actions data-label="Print Status" class="px-5 py-4">
                  <form
                    action="{{ route('orders.print-status.update', $order) }}"
                    method="POST"
                    class="flex flex-wrap items-center gap-1.5"
                    aria-label="Print Status {{ $order->reference_no }}"
                  >
                    @csrf
                    @method ('PATCH')

                    @foreach (\App\Models\Calculation::PRINT_STATUS_LABELS as $status => $label)
                      @php ($isCurrent = $order->print_status === $status)
                      <button
                        type="submit"
                        name="print_status"
                        value="{{ $status }}"
                        aria-pressed="{{ $isCurrent ? 'true' : 'false' }}"
                        @disabled ($isCurrent)
                        class="min-h-11 rounded-lg border px-2.5 py-1.5 text-xs font-semibold whitespace-nowrap focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 sm:min-h-9 {{ $isCurrent ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50' }}"
                      >
                        {{ $label }}
                      </button>
                    @endforeach
                  </form>
                </td>
              </tr>
            @empty
              <tr role="row">
                <td role="cell" colspan="6" class="px-5 py-8 text-center text-slate-500">
                  {{
                    $search === ''
                      ? 'Belum ada order yang dikonfirmasi.'
                      : 'Tidak ada order dengan referensi tersebut.'
                  }}
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($orders->hasPages())
        <div class="border-t border-slate-200 px-4 py-4 sm:px-5">{{ $orders->links('pagination.custom') }}</div>
      @endif
    </section>
  </div>
@endsection
