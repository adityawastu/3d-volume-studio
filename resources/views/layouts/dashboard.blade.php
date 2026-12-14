<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />

  <title>@yield ('title', '3D Printing Dashboard')</title>

  @include ('layouts.favicon')

  <script>
    (function () {
      try {
        if (localStorage.getItem('sidebar_collapsed') === 'true') {
          document.documentElement.classList.add('sidebar-collapsed');
        }
      } catch (e) {}
    })();
  </script>

  @vite (['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="responsive-dashboard bg-slate-100 text-slate-900">
  <div class="app-layout min-h-dvh motion-safe:transition-[grid-template-columns] motion-safe:duration-250 lg:grid">
    <aside
      id="app-sidebar"
      class="hidden h-dvh min-w-0 flex-col self-start overflow-x-hidden border-r border-slate-300 bg-slate-200 text-slate-800 lg:sticky lg:top-0 lg:flex"
    >
      <!-- Sidebar Header with Single Toggle Button -->
      <div
        class="sidebar-header flex shrink-0 items-center justify-between border-b border-slate-300 px-4 py-3.5 transition-all"
      >
        <a
          href="{{ auth()->user()->isSuperAdmin() ? route('dashboard') : route('orders.index') }}"
          class="group/brand flex min-w-0 items-center gap-2.5 overflow-hidden"
        >
          @if ($studioLogoUrl)
            <img
              src="{{ $studioLogoUrl }}"
              alt=""
              width="36"
              height="36"
              class="size-9 shrink-0 rounded-xl bg-white object-contain"
            />
          @else
            <div
              class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-600/30 transition group-hover/brand:bg-indigo-500"
            >
              <svg aria-hidden="true" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
              </svg>
            </div>
          @endif
          <div class="sidebar-text min-w-0">
            <h1 class="truncate text-base font-semibold tracking-tight text-slate-900">3D Printing</h1>
            <p class="truncate text-xs text-slate-500">Management Studio</p>
          </div>
        </a>

        <!-- The ONLY Toggle Button -->
        <button
          type="button"
          id="sidebar-toggle"
          class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-300 hover:text-slate-900 focus-visible:outline-2 focus-visible:outline-indigo-600"
          title="Ciutkan Sidebar"
          aria-label="Ciutkan Sidebar"
          aria-controls="app-sidebar"
          aria-expanded="true"
        >
          <!-- Collapse Icon (<<) -->
          <svg class="sidebar-icon-expanded h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
          </svg>
          <!-- Expand Icon (>>) -->
          <svg class="sidebar-icon-collapsed hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
          </svg>
        </button>
      </div>

      <nav
        id="app-navigation"
        aria-label="Navigasi utama"
        class="min-h-0 flex-1 space-y-1 overflow-x-hidden overflow-y-auto overscroll-contain p-2.5"
      >
        @if (auth()->user()->isSuperAdmin())
          <!-- Dashboard -->
          <a
            href="{{ route('dashboard') }}"
            class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
          >
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="sidebar-text truncate">Dashboard</span>
          </a>
        @endif

        <!-- Hitung Harga -->
        <a
          href="{{ route('calculator.index') }}"
          class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('calculator.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
        >
          <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
          </svg>
          <span class="sidebar-text truncate">Hitung Harga</span>
        </a>

        <!-- Orders -->
        <a
          href="{{ route('orders.index') }}"
          class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
        >
          <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
          <span class="sidebar-text truncate">Orders</span>
        </a>

        @if (auth()->user()->isSuperAdmin())
          <!-- Keuangan (Dropdown / Accordion) -->
          <details class="group sidebar-details" {{ request()->routeIs('finance.*') ? 'open' : '' }}>
            <summary
              class="sidebar-nav-item flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('finance.*') ? 'bg-slate-300/70 text-slate-900 font-semibold' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
            >
              <div class="flex min-w-0 items-center gap-3 overflow-hidden">
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('finance.*') ? 'text-indigo-600' : 'text-slate-600' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="sidebar-text truncate">Keuangan</span>
              </div>

              <svg class="sidebar-chevron h-4 w-4 shrink-0 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
              </svg>
            </summary>

            <div class="sidebar-sub-items mt-1 space-y-1 pl-4">
              <a
                href="{{ route('finance.balance.index') }}"
                @if (request()->routeIs('finance.balance.index')) aria-current="page" @endif
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('finance.balance.index') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  aria-hidden="true"
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('finance.balance.index') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                <span class="sidebar-text truncate">Saldo</span>
              </a>

              <a
                href="{{ route('finance.incomes.index') }}"
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('finance.incomes.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('finance.incomes.*') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
                <span class="sidebar-text truncate">Pemasukan</span>
              </a>

              <a
                href="{{ route('finance.expenses.index') }}"
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('finance.expenses.*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('finance.expenses.*') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                </svg>
                <span class="sidebar-text truncate">Pengeluaran</span>
              </a>
            </div>
          </details>

          {{-- <div class="sidebar-text my-2 hidden border-t border-slate-300 lg:block"></div> --}}

          <!-- Customers (Soon) -->
          {{-- <div class="sidebar-nav-item hidden cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-400 opacity-60 lg:flex">
          <div class="flex min-w-0 items-center gap-3 overflow-hidden">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="sidebar-text truncate">Customers</span>
          </div>
          <span class="sidebar-badge rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium tracking-wider text-slate-500 uppercase">Soon</span>
        </div> --}}

          <!-- Printer (Soon) -->
          {{-- <div class="sidebar-nav-item hidden cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-400 opacity-60 lg:flex">
          <div class="flex min-w-0 items-center gap-3 overflow-hidden">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span class="sidebar-text truncate">Printer</span>
          </div>
          <span class="sidebar-badge rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium tracking-wider text-slate-500 uppercase">Soon</span>
        </div> --}}

          <!-- File STL (Soon) -->
          {{-- <div class="sidebar-nav-item hidden cursor-not-allowed items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-slate-400 opacity-60 lg:flex">
          <div class="flex min-w-0 items-center gap-3 overflow-hidden">
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span class="sidebar-text truncate">File STL</span>
          </div>
          <span class="sidebar-badge rounded border border-slate-300 bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium tracking-wider text-slate-500 uppercase">Soon</span>
        </div>

        <div class="sidebar-text my-2 border-t border-slate-300"></div> --}}

          <!-- Settings (Dropdown / Accordion) -->
          <details class="group sidebar-details" {{ request()->routeIs('settings.*') ? 'open' : '' }}>
            <summary
              class="sidebar-nav-item flex cursor-pointer list-none items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('settings.*') ? 'bg-slate-300/70 text-slate-900 font-semibold' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
            >
              <div class="flex min-w-0 items-center gap-3 overflow-hidden">
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('settings.*') ? 'text-indigo-600' : 'text-slate-600' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="sidebar-text truncate">Settings</span>
              </div>

              <svg class="sidebar-chevron h-4 w-4 shrink-0 text-slate-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
              </svg>
            </summary>

            <div class="sidebar-sub-items mt-1 space-y-1 pl-4">
              <a
                href="{{ route('settings.calculator') }}"
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('settings.calculator') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('settings.calculator') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                <span class="sidebar-text truncate">Tarif Kalkulator</span>
              </a>

              <a
                href="{{ route('settings.finance') }}"
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('settings.finance') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('settings.finance') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="sidebar-text truncate">Preferensi Keuangan</span>
              </a>

              <a
                href="{{ route('settings.studio') }}"
                @if (request()->routeIs('settings.studio')) aria-current="page" @endif
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('settings.studio') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  aria-hidden="true"
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('settings.studio') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span class="sidebar-text truncate">Profil Studio</span>
              </a>

              <a
                href="{{ route('settings.users') }}"
                class="sidebar-nav-item flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('settings.users*') ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-300/80 hover:text-slate-900' }}"
              >
                <svg
                  class="h-5 w-5 shrink-0 {{ request()->routeIs('settings.users*') ? 'text-white' : 'text-slate-500' }}"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="sidebar-text truncate">Pengguna & Tim</span>
              </a>
            </div>
          </details>
        @endif
      </nav>
    </aside>

    <dialog
      id="mobile-navigation"
      aria-labelledby="mobile-navigation-title"
      class="fixed inset-y-0 right-auto left-0 m-0 h-dvh max-h-none w-80 max-w-[calc(100%-2rem)] flex-col overflow-hidden bg-slate-50 text-slate-800 shadow-xl backdrop:bg-slate-950/45 open:flex lg:open:hidden"
    >
      <div
        class="mobile-navigation-header flex shrink-0 items-center justify-between gap-3 border-b border-slate-200 px-4 pb-3"
      >
        <div class="flex min-w-0 items-center gap-2">
          @if ($studioLogoUrl)
            <img
              src="{{ $studioLogoUrl }}"
              alt=""
              width="36"
              height="36"
              class="size-9 shrink-0 rounded-lg bg-white object-contain"
            />
          @endif
          <h2 id="mobile-navigation-title" class="text-base font-semibold">Volume Studio</h2>
        </div>
        <button
          id="mobile-navigation-close"
          type="button"
          aria-label="Tutup menu navigasi"
          class="grid size-11 shrink-0 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 focus-visible:outline-2 focus-visible:outline-indigo-600"
        >
          <svg aria-hidden="true" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />
          </svg>
        </button>
      </div>
      <div id="mobile-navigation-content" class="flex min-h-0 flex-1 flex-col"></div>
      <div class="mobile-navigation-account shrink-0 border-t border-slate-200 bg-white px-4 pt-3">
        <p class="text-sm font-semibold wrap-anywhere">{{ Auth::user()->name }}</p>
        <p class="text-xs text-slate-500">{{ Auth::user()->role_label }}</p>
      </div>
    </dialog>

    <div id="main-content-wrapper" class="min-w-0">
      <header class="app-toolbar sticky top-0 z-20 border-b border-slate-200 bg-white lg:static">
        <div class="flex min-w-0 items-center justify-between gap-2">
          <div class="flex min-w-0 items-center gap-2 lg:gap-3">
            <button
              id="mobile-navigation-toggle"
              type="button"
              class="grid size-11 shrink-0 place-items-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-indigo-600 lg:hidden"
              aria-label="Buka menu navigasi"
              aria-controls="mobile-navigation"
              aria-expanded="false"
              aria-haspopup="dialog"
            >
              <svg aria-hidden="true" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
            <h2 class="min-w-0 truncate text-base font-semibold lg:text-lg">@yield ('page-title', 'Dashboard')</h2>
          </div>

          <div class="flex min-w-0 items-center gap-3">
            <div class="hidden min-w-0 items-center gap-2 sm:flex">
              <span class="truncate text-sm font-medium text-slate-800">{{ Auth::user()->name }}</span>
              <span
                class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-semibold {{ Auth::user()->isSuperAdmin() ? 'bg-purple-100 text-purple-700' : 'bg-indigo-100 text-indigo-700' }}"
              >
                {{ Auth::user()->role_label }}
              </span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
              @csrf

              <button
                type="submit"
                class="inline-flex min-h-11 min-w-11 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white p-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 sm:min-h-0 sm:px-4"
              >
                <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                  <path
                    fill-rule="evenodd"
                    d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z"
                    clip-rule="evenodd"
                  />
                  <path
                    fill-rule="evenodd"
                    d="M19 10a.75.75 0 0 0-.75-.75H8.704l1.048-.943a.75.75 0 1 0-1.004-1.114l-2.5 2.25a.75.75 0 0 0 0 1.114l2.5 2.25a.75.75 0 1 0 1.004-1.114l-1.048-.943h9.546A.75.75 0 0 0 19 10Z"
                    clip-rule="evenodd"
                  />
                </svg>
                <span class="sr-only sm:not-sr-only">Logout</span>
              </button>
            </form>
          </div>
        </div>
      </header>

      <main class="app-main min-w-0">
        @yield ('content')
      </main>
    </div>
  </div>

  @stack ('scripts')
</body>
</html>
