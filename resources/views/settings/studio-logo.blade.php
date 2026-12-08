<section
  aria-labelledby="studio-logo-heading"
  class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-6"
>
  <div class="border-b border-slate-100 pb-4">
    <h2 id="studio-logo-heading" class="text-base font-semibold text-slate-900">Logo Studio</h2>
    <p class="mt-1 text-sm text-slate-500">Logo ini tampil di navigasi, halaman masuk, dan ikon tab browser.</p>
  </div>

  <div class="mt-4 flex items-start gap-3 sm:items-center sm:gap-4">
    <div
      class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 sm:size-20"
    >
      @if ($studioLogoUrl)
        <img
          src="{{ $studioLogoUrl }}"
          alt="Logo studio saat ini"
          width="80"
          height="80"
          class="size-full object-contain"
        />
      @else
        <svg aria-hidden="true" class="size-7 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
        </svg>
      @endif
    </div>

    <div class="min-w-0">
      <input
        id="studio-logo-file"
        type="file"
        accept="image/png,image/jpeg,image/webp,.png,.jpg,.jpeg,.webp"
        aria-describedby="studio-logo-file-help"
        class="peer sr-only"
      />
      <label
        for="studio-logo-file"
        class="inline-flex min-h-11 cursor-pointer items-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-indigo-600 hover:bg-slate-50"
      >
        {{ $studioLogoUrl ? 'Ganti Logo' : 'Pilih Logo' }}
      </label>
      <p id="studio-logo-file-help" class="mt-2 text-xs text-slate-500">PNG, JPG, atau WebP. Maksimal 8 MB.</p>
    </div>
  </div>

  <p id="studio-logo-file-error" role="alert" hidden class="mt-3 text-sm text-rose-700"></p>
  @error ('logo')
    <p role="alert" class="mt-3 text-sm text-rose-700">{{ $message }}</p>
  @enderror
</section>

<dialog
  id="studio-logo-dialog"
  aria-labelledby="studio-logo-crop-heading"
  class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-md overscroll-contain rounded-2xl bg-white text-slate-900 shadow-xl backdrop:bg-slate-950/50"
>
  <form
    id="studio-logo-form"
    method="POST"
    action="{{ route('settings.studio.logo.update') }}"
    enctype="multipart/form-data"
  >
    @csrf
    @method ('PUT')

    <div class="border-b border-slate-200 px-4 py-4 sm:px-6">
      <h2 id="studio-logo-crop-heading" class="text-lg font-semibold">Potong Logo</h2>
      <p id="studio-logo-crop-help" class="mt-1 text-sm text-slate-500">Geser gambar atau gunakan tombol panah untuk mengatur posisinya di dalam bingkai persegi.</p>
    </div>

    <div class="space-y-4 p-4 sm:px-6">
      <canvas
        id="studio-logo-canvas"
        width="{{ \App\StudioLogo::SIZE }}"
        height="{{ \App\StudioLogo::SIZE }}"
        tabindex="0"
        aria-label="Pratinjau potongan logo"
        aria-describedby="studio-logo-crop-help"
        class="studio-logo-canvas mx-auto block aspect-square w-full max-w-64 cursor-grab touch-none rounded-xl bg-slate-100 ring-1 ring-slate-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 active:cursor-grabbing"
      ></canvas>

      <div>
        <div class="flex items-center justify-between gap-2">
          <label for="studio-logo-zoom" class="text-sm font-medium">Perbesaran</label>
          <button
            id="studio-logo-reset"
            type="button"
            class="min-h-11 px-2 text-sm font-medium text-indigo-700 hover:underline"
          >
            Atur Ulang
          </button>
        </div>
        <input
          id="studio-logo-zoom"
          type="range"
          min="0.1"
          max="4"
          value="1"
          step="0.01"
          class="h-8 w-full accent-indigo-600"
        />
      </div>

      <p id="studio-logo-crop-error" role="alert" hidden class="text-sm text-rose-700"></p>
    </div>

    <div class="flex flex-wrap justify-end gap-2 border-t border-slate-200 px-4 py-4 sm:px-6">
      <button
        id="studio-logo-cancel"
        type="button"
        class="min-h-11 rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium hover:bg-slate-50"
      >
        Batal
      </button>
      <button
        id="studio-logo-save"
        type="submit"
        class="min-h-11 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-60"
      >
        Simpan Logo
      </button>
    </div>
  </form>
</dialog>
