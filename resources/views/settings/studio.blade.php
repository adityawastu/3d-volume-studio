@extends('layouts.dashboard')

@section('title', 'Pengaturan - Profil Studio')
@section('page-title', 'Pengaturan')

@section('content')
  @php
    $fieldClass = 'min-h-11 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100';
    $fieldValue = fn (string $key): string => is_string($value = old($key, $studioProfile[$key] ?? '')) ? $value : '';
  @endphp

  <div class="space-y-5 sm:space-y-6">
    <div class="border-b border-slate-200 pb-5">
      <h1 class="text-xl font-bold text-slate-900">Pengaturan Sistem</h1>

      @include('settings.tabs')
    </div>

    @if (session('success'))
      <p role="status" class="max-w-3xl rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        {{ session('success') }}
      </p>
    @endif

    @include('settings.studio-logo')

    <section aria-labelledby="studio-profile-heading" class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6">
      <div class="border-b border-slate-100 pb-4">
        <h2 id="studio-profile-heading" class="text-base font-semibold text-slate-900">Profil Studio</h2>
        <p class="mt-1 text-sm text-slate-500">Kelola identitas dan kontak studio.</p>
      </div>

      <form action="{{ route('settings.studio.update') }}" method="POST" class="mt-5 space-y-5">
        @csrf
        @method('PUT')

        <div>
          <label for="studio-name" class="mb-1.5 block text-sm font-medium text-slate-700">Nama Studio</label>
          <input
            id="studio-name"
            name="name"
            value="{{ $fieldValue('name') }}"
            autocomplete="organization"
            maxlength="120"
            required
            class="{{ $fieldClass }}"
            @error('name') aria-invalid="true" aria-describedby="studio-name-error" @enderror
          />
          @error('name')
            <p id="studio-name-error" class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label for="studio-email" class="mb-1.5 block text-sm font-medium text-slate-700">
              Email <span class="font-normal text-slate-500">(opsional)</span>
            </label>
            <input
              id="studio-email"
              type="email"
              name="email"
              value="{{ $fieldValue('email') }}"
              autocomplete="email"
              maxlength="254"
              class="{{ $fieldClass }}"
              @error('email') aria-invalid="true" aria-describedby="studio-email-error" @enderror
            />
            @error('email')
              <p id="studio-email-error" class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="studio-phone" class="mb-1.5 block text-sm font-medium text-slate-700">
              Nomor Telepon <span class="font-normal text-slate-500">(opsional)</span>
            </label>
            <input
              id="studio-phone"
              type="tel"
              name="phone"
              value="{{ $fieldValue('phone') }}"
              autocomplete="tel"
              maxlength="40"
              class="{{ $fieldClass }}"
              @error('phone') aria-invalid="true" aria-describedby="studio-phone-error" @enderror
            />
            @error('phone')
              <p id="studio-phone-error" class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div>
          <label for="studio-address" class="mb-1.5 block text-sm font-medium text-slate-700">
            Alamat <span class="font-normal text-slate-500">(opsional)</span>
          </label>
          <textarea
            id="studio-address"
            name="address"
            rows="3"
            autocomplete="street-address"
            maxlength="500"
            class="{{ $fieldClass }} resize-y"
            @error('address') aria-invalid="true" aria-describedby="studio-address-error" @enderror
          >{{ $fieldValue('address') }}</textarea>
          @error('address')
            <p id="studio-address-error" class="mt-1.5 text-sm text-rose-700">{{ $message }}</p>
          @enderror
        </div>

        <div class="flex justify-end border-t border-slate-100 pt-4">
          <button
            type="submit"
            class="min-h-11 w-full rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 sm:w-auto"
          >
            Simpan Profil
          </button>
        </div>
      </form>
    </section>
  </div>
@endsection
