@extends('layouts.dashboard')

@section('title', 'Pengaturan - Pengguna & Tim')
@section('page-title', 'Pengaturan')

@section('content')
<div class="space-y-6">

  {{-- HEADER & SUBMENU TABS --}}
  <div class="border-b border-slate-200 pb-5">
    <div>
      <h1 class="text-xl font-bold text-slate-900">Pengaturan Sistem</h1>
      <p class="mt-1 text-sm text-slate-500">Kelola akun anggota tim, hak akses operasional studio, dan profil akun Anda.</p>
    </div>

    {{-- SUBMENU TABS UTAMA --}}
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
        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
      >
        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

  @if (session('error'))
    <div class="flex items-center gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-800">
      <svg class="h-5 w-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <div class="flex-1 text-sm font-medium">{{ session('error') }}</div>
    </div>
  @endif

  @if ($errors->any())
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5 text-rose-800">
      <div class="flex items-center gap-2 font-semibold">
        <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Terjadi kesalahan saat memproses data:</span>
      </div>
      <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-rose-700">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- TAB SWITCHER INTERNAL (ANGGOTA TIM vs PROFIL SAYA) --}}
  @php
    $activeInternalTab = request('tab') === 'profile' ? 'profile' : 'team';
  @endphp
  <div class="flex items-center justify-between border-b border-slate-200">
    <div class="flex gap-4">
      <button
        type="button"
        onclick="switchInternalTab('team')"
        id="tab-btn-team"
        class="inline-flex items-center gap-2 border-b-2 px-3 py-3 text-sm font-semibold transition {{ $activeInternalTab === 'team' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
        </svg>
        <span>Daftar Anggota Tim ({{ $totalUsers }})</span>
      </button>

      <button
        type="button"
        onclick="switchInternalTab('profile')"
        id="tab-btn-profile"
        class="inline-flex items-center gap-2 border-b-2 px-3 py-3 text-sm font-semibold transition {{ $activeInternalTab === 'profile' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-slate-500 hover:text-slate-800' }}"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
        </svg>
        <span>Profil & Keamanan Saya</span>
      </button>
    </div>

    @if ($activeInternalTab === 'team')
      <div id="team-header-action">
        <button
          type="button"
          onclick="openCreateUserModal()"
          class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          <span>Tambah Pengguna</span>
        </button>
      </div>
    @endif
  </div>

  {{-- PANEL 1: DAFTAR ANGGOTA TIM --}}
  <div id="panel-team" class="space-y-6 {{ $activeInternalTab === 'team' ? '' : 'hidden' }}">

    {{-- KARTU STATISTIK TIM --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-slate-500">Total Pengguna</span>
          <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
          </span>
        </div>
        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $totalUsers }}</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-slate-500">Akun Aktif</span>
          <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </span>
        </div>
        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $activeUsers }}</p>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <span class="text-xs font-medium text-slate-500">Super Admin</span>
          <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </span>
        </div>
        <p class="mt-2 text-2xl font-bold text-slate-900">{{ $superAdminUsers }}</p>
      </div>
    </div>

    {{-- TABEL PENGGUNA --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
      {{-- FILTER & PENCARIAN --}}
      <div class="border-b border-slate-200 p-5">
        <form
          action="{{ route('settings.users') }}"
          method="GET"
          class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_180px_160px_auto]"
        >
          <input type="hidden" name="tab" value="team" />

          <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama atau email..."
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          />

          <select
            name="role"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          >
            <option value="">Semua Peran / Role</option>
            @foreach ($roles as $key => $label)
              <option value="{{ $key }}" {{ $selectedRole === $key ? 'selected' : '' }}>
                {{ $label }}
              </option>
            @endforeach
          </select>

          <select
            name="status"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          >
            <option value="">Semua Status</option>
            <option value="1" {{ $selectedStatus === '1' ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ $selectedStatus === '0' ? 'selected' : '' }}>Nonaktif</option>
          </select>

          <div class="flex gap-2">
            <button
              type="submit"
              class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800"
            >
              Filter
            </button>

            @if ($search || $selectedRole || $selectedStatus !== null && $selectedStatus !== '')
              <a
                href="{{ route('settings.users', ['tab' => 'team']) }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50"
              >
                Reset
              </a>
            @endif
          </div>
        </form>
      </div>

      {{-- DAFTAR TABEL PENGGUNA --}}
      <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
          <thead class="border-b border-slate-200 bg-slate-50 text-slate-500">
            <tr>
              <th class="px-5 py-4 font-medium">Pengguna</th>
              <th class="px-5 py-4 font-medium">Peran / Role</th>
              <th class="px-5 py-4 font-medium">Status Akun</th>
              <th class="px-5 py-4 font-medium">Terdaftar</th>
              <th class="px-5 py-4 text-center font-medium">Aksi</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-slate-100">
            @forelse ($users as $user)
              <tr class="transition hover:bg-slate-50">
                <td class="px-5 py-4">
                  <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-sm font-bold text-indigo-700 uppercase">
                      {{ substr($user->name, 0, 2) }}
                    </span>
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-semibold text-slate-900">{{ $user->name }}</span>
                        @if ($user->id === auth()->id())
                          <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[10px] font-semibold text-indigo-700">Anda</span>
                        @endif
                      </div>
                      <p class="text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                  </div>
                </td>

                <td class="px-5 py-4 whitespace-nowrap">
                  @if ($user->role === 'super_admin')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                      <span class="h-1.5 w-1.5 rounded-full bg-purple-600"></span>
                      Super Admin
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                      <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                      Admin
                    </span>
                  @endif
                </td>

                <td class="px-5 py-4 whitespace-nowrap">
                  @if ($user->is_active)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                      Aktif
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                      <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                      Nonaktif
                    </span>
                  @endif
                </td>

                <td class="px-5 py-4 whitespace-nowrap text-xs text-slate-500">
                  {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                </td>

                <td class="px-5 py-4">
                  <div class="flex items-center justify-center gap-2">
                    {{-- TOMBOL EDIT --}}
                    <button
                      type="button"
                      class="edit-user-btn rounded-lg bg-indigo-50 px-3 py-2 text-xs font-medium text-indigo-600 transition hover:bg-indigo-100"
                      data-id="{{ $user->id }}"
                      data-name="{{ $user->name }}"
                      data-email="{{ $user->email }}"
                      data-role="{{ $user->role }}"
                      data-update-url="{{ route('settings.users.update', $user) }}"
                    >
                      Edit
                    </button>

                    {{-- TOGGLE STATUS --}}
                    @if ($user->id !== auth()->id())
                      <form action="{{ route('settings.users.toggle-status', $user) }}" method="POST" class="inline">
                        @csrf
                        @method('PATCH')
                        <button
                          type="submit"
                          class="rounded-lg border px-3 py-2 text-xs font-medium transition {{ $user->is_active ? 'border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}"
                          onclick="return confirm('Apakah Anda yakin ingin {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan' }} akun {{ $user->name }}?')"
                        >
                          {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                      </form>

                      {{-- HAPUS PENGGUNA --}}
                      <form action="{{ route('settings.users.destroy', $user) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button
                          type="submit"
                          class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-medium text-rose-600 transition hover:bg-rose-100"
                          onclick="return confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }} secara permanen?')"
                        >
                          Hapus
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-5 py-12 text-center">
                  <p class="font-medium text-slate-600">Tidak ada pengguna yang sesuai</p>
                  <p class="mt-1 text-sm text-slate-400">Silakan ubah filter atau tambahkan anggota tim baru.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- PAGINASI --}}
      @if ($users->hasPages())
        <div class="border-t border-slate-200 px-5 py-4">{{ $users->links('pagination.custom') }}</div>
      @endif
    </section>

  </div>

  {{-- PANEL 2: PROFIL & KEAMANAN SAYA --}}
  <div id="panel-profile" class="space-y-6 {{ $activeInternalTab === 'profile' ? '' : 'hidden' }}">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

      {{-- KARTU 1: DATA DIRI --}}
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
          <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-900">Informasi Akun Saya</h2>
            <p class="mt-1 text-xs text-slate-500">Perbarui nama lengkap dan alamat email yang Anda gunakan untuk login.</p>
          </div>

          <form action="{{ route('settings.profile.update') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
              <label for="profile-name" class="mb-2 block text-sm font-medium text-slate-700">Nama Lengkap</label>
              <input
                type="text"
                id="profile-name"
                name="name"
                value="{{ old('name', auth()->user()->name) }}"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                required
              />
            </div>

            <div>
              <label for="profile-email" class="mb-2 block text-sm font-medium text-slate-700">Alamat Email</label>
              <input
                type="email"
                id="profile-email"
                name="email"
                value="{{ old('email', auth()->user()->email) }}"
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                required
              />
            </div>

            <div>
              <label class="mb-2 block text-sm font-medium text-slate-700">Peran Akun Saat Ini</label>
              <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-600">
                {{ auth()->user()->role_label }}
              </div>
            </div>

            <div class="border-t border-slate-100 pt-4 text-right">
              <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Simpan Perubahan Akun</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- KARTU 2: GANTI PASSWORD --}}
      <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
          <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-900">Perbarui Kata Sandi</h2>
            <p class="mt-1 text-xs text-slate-500">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
          </div>

          <form action="{{ route('settings.profile.password') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div>
              <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">Password Saat Ini</label>
              <input
                type="password"
                id="current_password"
                name="current_password"
                placeholder="Masukkan password saat ini..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                required
              />
            </div>

            <div>
              <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password Baru</label>
              <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                required
              />
            </div>

            <div>
              <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label>
              <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ketik ulang password baru..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                required
              />
            </div>

            <div class="border-t border-slate-100 pt-4 text-right">
              <button
                type="submit"
                class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800"
              >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Ubah Password</span>
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

</div>

{{-- MODAL TAMBAH PENGGUNA BARU --}}
<div id="create-user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
  <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-xl">
    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
      <div>
        <h2 class="text-lg font-semibold text-slate-900">Tambah Anggota Tim</h2>
        <p class="mt-1 text-sm text-slate-500">Daftarkan akun staf baru untuk mengakses sistem.</p>
      </div>

      <button
        type="button"
        onclick="closeCreateUserModal()"
        class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
      >
        &times;
      </button>
    </div>

    <form action="{{ route('settings.users.store') }}" method="POST" class="space-y-4 p-6">
      @csrf

      <div>
        <label for="create-name" class="mb-2 block text-sm font-medium text-slate-700">Nama Lengkap</label>
        <input
          type="text"
          id="create-name"
          name="name"
          value="{{ old('name') }}"
          placeholder="Contoh: Rian Saputra"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        />
      </div>

      <div>
        <label for="create-email" class="mb-2 block text-sm font-medium text-slate-700">Alamat Email</label>
        <input
          type="email"
          id="create-email"
          name="email"
          value="{{ old('email') }}"
          placeholder="email@volumestudio.com"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        />
      </div>

      <div>
        <label for="create-role" class="mb-2 block text-sm font-medium text-slate-700">Peran / Hak Akses</label>
        <select
          id="create-role"
          name="role"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        >
          <option value="">Pilih peran pengguna...</option>
          <option value="super_admin" {{ old('role') === 'super_admin' ? 'selected' : '' }}>Super Admin (Akses Segalanya)</option>
          <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin (Hanya Order &amp; Kalkulator)</option>
        </select>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
          <label for="create-password" class="mb-2 block text-sm font-medium text-slate-700">Password Awal</label>
          <input
            type="password"
            id="create-password"
            name="password"
            placeholder="Min. 8 karakter"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>

        <div>
          <label for="create-password-confirmation" class="mb-2 block text-sm font-medium text-slate-700">Konfirmasi Password</label>
          <input
            type="password"
            id="create-password-confirmation"
            name="password_confirmation"
            placeholder="Ulangi password"
            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
            required
          />
        </div>
      </div>

      <div class="flex items-center gap-2 pt-2">
        <input
          type="checkbox"
          id="create-is-active"
          name="is_active"
          value="1"
          checked
          class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
        />
        <label for="create-is-active" class="text-sm text-slate-700 font-medium">Aktifkan akun ini sekarang</label>
      </div>

      <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
        <button
          type="button"
          onclick="closeCreateUserModal()"
          class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
        >
          Batal
        </button>

        <button
          type="submit"
          class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
        >
          <span>Simpan Anggota</span>
        </button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT PENGGUNA --}}
<div id="edit-user-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
  <div class="w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl bg-white shadow-xl">
    <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
      <div>
        <h2 class="text-lg font-semibold text-slate-900">Edit Data Pengguna</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui identitas, peran, atau reset kata sandi.</p>
      </div>

      <button
        type="button"
        onclick="closeEditUserModal()"
        class="flex h-9 w-9 items-center justify-center rounded-lg text-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
      >
        &times;
      </button>
    </div>

    <form id="edit-user-form" method="POST" class="space-y-4 p-6">
      @csrf
      @method('PUT')

      <div>
        <label for="edit-name" class="mb-2 block text-sm font-medium text-slate-700">Nama Lengkap</label>
        <input
          type="text"
          id="edit-name"
          name="name"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        />
      </div>

      <div>
        <label for="edit-email" class="mb-2 block text-sm font-medium text-slate-700">Alamat Email</label>
        <input
          type="email"
          id="edit-email"
          name="email"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        />
      </div>

      <div>
        <label for="edit-role" class="mb-2 block text-sm font-medium text-slate-700">Peran / Hak Akses</label>
        <select
          id="edit-role"
          name="role"
          class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
          required
        >
          <option value="super_admin">Super Admin (Akses Segalanya)</option>
          <option value="admin">Admin (Hanya Order &amp; Kalkulator)</option>
        </select>
      </div>

      <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="text-xs font-semibold text-slate-700">Reset Kata Sandi (Opsional)</p>
        <p class="text-xs text-slate-500">Biarkan kedua kolom di bawah kosong jika Anda tidak ingin mengubah password pengguna ini.</p>

        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
          <div>
            <label for="edit-password" class="mb-1 block text-xs font-medium text-slate-600">Password Baru</label>
            <input
              type="password"
              id="edit-password"
              name="password"
              placeholder="Kosongkan jika tetap"
              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 outline-none focus:border-indigo-500"
            />
          </div>
          <div>
            <label for="edit-password-confirmation" class="mb-1 block text-xs font-medium text-slate-600">Konfirmasi Password</label>
            <input
              type="password"
              id="edit-password-confirmation"
              name="password_confirmation"
              placeholder="Ulangi password baru"
              class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 outline-none focus:border-indigo-500"
            />
          </div>
        </div>
      </div>

      <div class="flex justify-end gap-3 border-t border-slate-200 pt-5">
        <button
          type="button"
          onclick="closeEditUserModal()"
          class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
        >
          Batal
        </button>

        <button
          type="submit"
          class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
        >
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  function switchInternalTab(tabName) {
    const panelTeam = document.getElementById('panel-team');
    const panelProfile = document.getElementById('panel-profile');
    const tabBtnTeam = document.getElementById('tab-btn-team');
    const tabBtnProfile = document.getElementById('tab-btn-profile');
    const teamHeaderAction = document.getElementById('team-header-action');

    if (tabName === 'profile') {
      panelTeam.classList.add('hidden');
      panelProfile.classList.remove('hidden');

      tabBtnProfile.classList.add('border-indigo-600', 'text-indigo-600');
      tabBtnProfile.classList.remove('border-transparent', 'text-slate-500');

      tabBtnTeam.classList.remove('border-indigo-600', 'text-indigo-600');
      tabBtnTeam.classList.add('border-transparent', 'text-slate-500');

      if (teamHeaderAction) teamHeaderAction.classList.add('hidden');
    } else {
      panelProfile.classList.add('hidden');
      panelTeam.classList.remove('hidden');

      tabBtnTeam.classList.add('border-indigo-600', 'text-indigo-600');
      tabBtnTeam.classList.remove('border-transparent', 'text-slate-500');

      tabBtnProfile.classList.remove('border-indigo-600', 'text-indigo-600');
      tabBtnProfile.classList.add('border-transparent', 'text-slate-500');

      if (teamHeaderAction) teamHeaderAction.classList.remove('hidden');
    }

    // Update query string tanpa reload halaman
    const url = new URL(window.location);
    url.searchParams.set('tab', tabName);
    window.history.replaceState({}, '', url);
  }

  // CREATE USER MODAL
  const createModal = document.getElementById('create-user-modal');

  function openCreateUserModal() {
    if (!createModal) return;
    createModal.classList.remove('hidden');
    createModal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
  }

  function closeCreateUserModal() {
    if (!createModal) return;
    createModal.classList.add('hidden');
    createModal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }

  // EDIT USER MODAL
  const editModal = document.getElementById('edit-user-modal');
  const editForm = document.getElementById('edit-user-form');
  const editName = document.getElementById('edit-name');
  const editEmail = document.getElementById('edit-email');
  const editRole = document.getElementById('edit-role');

  function openEditUserModal(button) {
    if (!editModal) return;
    editForm.action = button.dataset.updateUrl;
    editName.value = button.dataset.name;
    editEmail.value = button.dataset.email;
    editRole.value = button.dataset.role;

    editModal.classList.remove('hidden');
    editModal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
  }

  function closeEditUserModal() {
    if (!editModal) return;
    editModal.classList.add('hidden');
    editModal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  }

  document.addEventListener('DOMContentLoaded', function () {
    const editButtons = document.querySelectorAll('.edit-user-btn');
    editButtons.forEach(btn => {
      btn.addEventListener('click', () => openEditUserModal(btn));
    });

    // Close on backdrop click
    [createModal, editModal].forEach(modal => {
      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) {
            closeCreateUserModal();
            closeEditUserModal();
          }
        });
      }
    });

    // Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeCreateUserModal();
        closeEditUserModal();
      }
    });
  });
</script>
@endsection

