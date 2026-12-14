@extends ('layouts.auth')

@section ('title', 'Login')

@section ('content')
  <div class="flex min-h-dvh items-center justify-center bg-slate-100 px-4 py-6">
    <div class="w-full max-w-md">
      <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
        <div class="mb-6 text-center sm:mb-8">
          @if ($studioLogoUrl)
            <img
              src="{{ $studioLogoUrl }}"
              alt=""
              width="56"
              height="56"
              class="mx-auto mb-4 size-14 rounded-2xl object-contain"
            />
          @else
            <div
              class="mx-auto mb-4 flex size-14 items-center justify-center rounded-2xl bg-slate-900 text-lg font-bold text-white"
            >
              VS
            </div>
          @endif

          <h1 class="text-xl font-bold text-slate-900">Volume Studio</h1>

          <p class="mt-1 text-sm text-slate-500">Masuk ke dashboard manajemen</p>
        </div>

        @if ($errors->any())
          <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="text-sm font-medium text-red-800">{{ $errors->first() }}</p>
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
          @csrf

          <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>

            <input
              type="email"
              id="email"
              name="email"
              value="{{ old('email') }}"
              required
              autofocus
              autocomplete="email"
              placeholder="admin@volumestudio.com"
              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
            />
          </div>

          <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>

            <input
              type="password"
              id="password"
              name="password"
              required
              autocomplete="current-password"
              placeholder="••••••••"
              class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
            />
          </div>

          <div class="flex min-h-11 items-center sm:min-h-0">
            <input
              type="checkbox"
              id="remember"
              name="remember"
              class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
            />

            <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
          </div>
          Remote-SSH: Open SSH Configuration File

          <button
            type="submit"
            class="w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none"
          >
            Masuk
          </button>
        </form>
      </div>

      <p class="mt-6 text-center text-xs text-slate-400">&copy; {{ date('Y') }} Volume Studio</p>
    </div>
  </div>
@endsection
