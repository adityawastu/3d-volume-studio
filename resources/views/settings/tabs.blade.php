@php
  $tabClass = 'inline-flex min-h-11 items-center gap-2 rounded-xl border px-3 py-2 text-sm transition sm:min-h-0 sm:px-4';
  $activeClass = 'border-indigo-600 bg-indigo-600 font-semibold text-white shadow-sm';
  $inactiveClass = 'border-slate-200 bg-white font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900';
@endphp

<nav aria-label="Submenu pengaturan" class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
  <a
    href="{{ route('settings.calculator') }}"
    @if (request()->routeIs('settings.calculator')) aria-current="page" @endif
    class="{{ $tabClass }} {{ request()->routeIs('settings.calculator') ? $activeClass : $inactiveClass }}"
  >
    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
    </svg>
    <span>Tarif &amp; Parameter Kalkulator</span>
  </a>

  <a
    href="{{ route('settings.studio') }}"
    @if (request()->routeIs('settings.studio')) aria-current="page" @endif
    class="{{ $tabClass }} {{ request()->routeIs('settings.studio') ? $activeClass : $inactiveClass }}"
  >
    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
    </svg>
    <span>Profil Studio</span>
  </a>

  <a
    href="{{ route('settings.finance') }}"
    @if (request()->routeIs('settings.finance')) aria-current="page" @endif
    class="{{ $tabClass }} {{ request()->routeIs('settings.finance') ? $activeClass : $inactiveClass }}"
  >
    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
    </svg>
    <span>Preferensi Keuangan</span>
  </a>

  <button
    type="button"
    disabled
    class="hidden cursor-not-allowed items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-400 sm:inline-flex"
  >
    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
    </svg>
    <span>Preset Material</span>
    <span class="rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-semibold uppercase text-slate-500">Segera</span>
  </button>

  <a
    href="{{ route('settings.users') }}"
    @if (request()->routeIs('settings.users')) aria-current="page" @endif
    class="{{ $tabClass }} {{ request()->routeIs('settings.users') ? $activeClass : $inactiveClass }}"
  >
    <svg aria-hidden="true" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
    </svg>
    <span>Pengguna &amp; Tim</span>
  </a>
</nav>
