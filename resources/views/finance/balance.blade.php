@extends ('layouts.dashboard')

@section ('title', 'Saldo')
@section ('page-title', 'Keuangan')

@section ('content')
  <div class="space-y-5 sm:space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">Saldo</h1>

    @include ('finance.balance-card', ['balance' => $balance, 'layoutClass' => 'sm:max-w-sm'])

    <section
      aria-labelledby="transaction-history-heading"
      class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >
      <div class="border-b border-slate-200 px-4 py-4 sm:px-6">
        <h2 id="transaction-history-heading" class="text-base font-semibold text-slate-900">
          Riwayat Transaksi Keuangan
        </h2>
        <p class="mt-1 text-xs text-slate-500">Pemasukan dan pengeluaran dari seluruh periode, diurutkan dari yang terbaru.</p>
      </div>

      @include ('finance.transaction-table', ['transactions' => $transactions, 'showCents' => true])

      @if ($transactions->hasPages())
        <div class="border-t border-slate-200 px-4 py-4 sm:px-6">{{ $transactions->links('pagination.custom') }}</div>
      @endif
    </section>
  </div>
@endsection
