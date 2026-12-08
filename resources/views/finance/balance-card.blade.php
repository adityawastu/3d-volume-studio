<div class="h-full rounded-2xl border border-indigo-100 bg-indigo-50/40 p-3 shadow-sm sm:p-5 {{ $layoutClass ?? '' }}">
  <div class="flex items-start justify-between gap-1.5 sm:items-center">
    <p class="text-xs font-medium tracking-wider text-slate-500 uppercase">Saldo Uang</p>
    <div class="shrink-0 rounded-lg bg-indigo-100 p-1.5 text-indigo-700 sm:p-2">
      <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
      </svg>
    </div>
  </div>
  <p class="mt-3 text-xl font-bold wrap-anywhere sm:text-2xl {{ $balance < 0 ? 'text-rose-700' : 'text-slate-900' }}">
    {{
      ($balance < 0 ? '-Rp' : 'Rp') .
        number_format(abs($balance), round($balance) === $balance ? 0 : 2, ',', '.')
    }}
  </p>
  <p class="mt-1 text-xs text-slate-500">Akumulasi seluruh periode</p>
</div>
