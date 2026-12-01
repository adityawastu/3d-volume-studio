@extends('layouts.dashboard')

@section('title', 'Pengaturan - Tarif & Parameter Kalkulator')
@section('page-title', 'Pengaturan')

@section('content')
<div class="space-y-6">

  {{-- HEADER & TABS --}}
  <div class="border-b border-slate-200 pb-5">
    <div>
      <h1 class="text-xl font-bold text-slate-900">Pengaturan Sistem</h1>
      <p class="mt-1 text-sm text-slate-500">Kelola preferensi studio, tarif kalkulator harga, dan konfigurasi aplikasi.</p>
    </div>

    {{-- SUBMENU TABS --}}
    <div class="mt-6 flex flex-wrap gap-2 border-b border-slate-200 pb-3">
      <a
        href="{{ route('settings.calculator') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm"
      >
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:text-slate-900"
      >
        <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <span>Pengguna & Tim</span>
      </a>
    </div>
  </div>

  {{-- SUCCESS ALERT --}}
  @if (session('success'))
    <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
      <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
      </svg>
      <p class="text-sm font-medium">{{ session('success') }}</p>
    </div>
  @endif

  {{-- VALIDATION ERROR ALERT --}}
  @if ($errors->any())
    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
      <div class="flex items-center gap-2">
        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <p class="text-sm font-semibold">Terdapat kesalahan pengisian formulir:</p>
      </div>
      <ul class="mt-2 list-inside list-disc space-y-1 text-xs text-red-700">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('settings.calculator.update') }}" method="POST" id="settings-form">
    @csrf
    @method('PUT')

    <div class="grid gap-6 xl:grid-cols-3">

      {{-- FORM KOLOM KIRI (2 Kolom) --}}
      <div class="space-y-6 xl:col-span-2">

        {{-- SEKSI 1: TARIF DASAR --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-900">Tarif Dasar & Ambang Rasio</h2>
            <p class="mt-1 text-xs text-slate-500">Tentukan besaran tarif biaya bahan dan durasi operasional mesin.</p>
          </div>

          <div class="mt-6 grid gap-5 sm:grid-cols-2">
            {{-- HARGA PER GRAM --}}
            <div>
              <label for="price_per_gram" class="block text-sm font-medium text-slate-700">
                Harga per Gram Filamen
              </label>
              <div class="relative mt-2 rounded-xl shadow-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">
                  Rp
                </span>
                <input
                  type="number"
                  step="any"
                  min="0"
                  name="price_per_gram"
                  id="price_per_gram"
                  value="{{ old('price_per_gram', $settings['price_per_gram']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
              </div>
              <p class="mt-1.5 text-xs text-slate-400">Digunakan jika rasio waktu/berat di bawah batas.</p>
            </div>

            {{-- HARGA PER JAM --}}
            <div>
              <label for="price_per_hour" class="block text-sm font-medium text-slate-700">
                Harga per Jam Mesin
              </label>
              <div class="relative mt-2 rounded-xl shadow-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">
                  Rp
                </span>
                <input
                  type="number"
                  step="any"
                  min="0"
                  name="price_per_hour"
                  id="price_per_hour"
                  value="{{ old('price_per_hour', $settings['price_per_hour']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
              </div>
              <p class="mt-1.5 text-xs text-slate-400">Digunakan untuk model rumit (rasio waktu tinggi).</p>
            </div>

            {{-- BATAS RASIO --}}
            <div class="sm:col-span-2">
              <div class="flex items-center justify-between">
                <label for="ratio_limit" class="block text-sm font-medium text-slate-700">
                  Batas Rasio Waktu terhadap Berat (Menit/Gram)
                </label>
                <span class="rounded bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700">Formula Pemutus</span>
              </div>
              <div class="mt-2">
                <input
                  type="number"
                  step="0.01"
                  min="0.1"
                  name="ratio_limit"
                  id="ratio_limit"
                  value="{{ old('ratio_limit', $settings['ratio_limit']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
              </div>
              <div class="mt-2 rounded-xl bg-slate-50 p-3 text-xs leading-relaxed text-slate-600">
                <span class="font-semibold text-slate-800">Logika Pemilihan Metode:</span>
                <ul class="mt-1 list-disc pl-4 space-y-0.5">
                  <li>Rasio &lt; <strong><span class="ratio-preview-val">{{ $settings['ratio_limit'] }}</span></strong>: Menggunakan <strong>Harga per Gram</strong> (model standar/cepat).</li>
                  <li>Rasio &ge; <strong><span class="ratio-preview-val">{{ $settings['ratio_limit'] }}</span></strong>: Menggunakan <strong>Harga per Jam</strong> (banyak support/detail kecil).</li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        {{-- SEKSI 2: BIAYA TAMBAHAN & PLATFORM --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="border-b border-slate-100 pb-4">
            <h2 class="text-base font-semibold text-slate-900">Biaya Tambahan & Checkout Marketplace</h2>
            <p class="mt-1 text-xs text-slate-500">Konfigurasi biaya operasional tetap, persentase fee, dan satuan order Shopee.</p>
          </div>

          <div class="mt-6 grid gap-5 sm:grid-cols-2">
            {{-- FIXED COST --}}
            <div>
              <label for="fixed_cost" class="block text-sm font-medium text-slate-700">
                Biaya Tetap / Operasional (Fixed Cost)
              </label>
              <div class="relative mt-2 rounded-xl shadow-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">
                  Rp
                </span>
                <input
                  type="number"
                  step="any"
                  min="0"
                  name="fixed_cost"
                  id="fixed_cost"
                  value="{{ old('fixed_cost', $settings['fixed_cost']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
              </div>
              <p class="mt-1.5 text-xs text-slate-400">Biaya penanganan, packaging dasar, dan startup per item.</p>
            </div>

            {{-- FEE PLATFORM --}}
            <div>
              <label for="fee_percentage" class="block text-sm font-medium text-slate-700">
                Biaya Layanan Platform / Admin (%)
              </label>
              <div class="relative mt-2 rounded-xl shadow-sm">
                <input
                  type="number"
                  step="0.01"
                  min="0"
                  max="100"
                  name="fee_percentage"
                  id="fee_percentage"
                  value="{{ old('fee_percentage', $settings['fee_percentage']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-10 pl-4 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
                <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-sm font-semibold text-slate-400">
                  %
                </span>
              </div>
              <p class="mt-1.5 text-xs text-slate-400">Markup persentase untuk potongan admin marketplace.</p>
            </div>

            {{-- HARGA SATUAN CO SHOPEE --}}
            <div class="sm:col-span-2">
              <label for="shopee_unit_price" class="block text-sm font-medium text-slate-700">
                Harga Satuan Checkout Shopee per Unit CO
              </label>
              <div class="relative mt-2 rounded-xl shadow-sm">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-sm font-semibold text-slate-400">
                  Rp
                </span>
                <input
                  type="number"
                  step="any"
                  min="1"
                  name="shopee_unit_price"
                  id="shopee_unit_price"
                  value="{{ old('shopee_unit_price', $settings['shopee_unit_price']) }}"
                  required
                  class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pr-4 pl-11 text-slate-900 transition outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                />
              </div>
              <p class="mt-1.5 text-xs text-slate-400">
                Digunakan untuk menghitung kuantitas checkout pembeli di etalase Shopee: <code class="rounded bg-slate-100 px-1 text-slate-700">Jumlah CO = Total Harga / Nilai Ini</code>.
              </p>
            </div>
          </div>
        </div>

        {{-- TOMBOL SUBMIT --}}
        <div class="flex items-center justify-end gap-3 pt-2">
          <button
            type="submit"
            class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
          >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            Simpan Pengaturan Tarif
          </button>
        </div>

      </div>

      {{-- KOLOM KANAN: LIVE SIMULATION PREVIEW (1 Kolom) --}}
      <div>
        <div class="sticky top-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
          <div class="border-b border-slate-100 pb-3">
            <div class="flex items-center justify-between">
              <h3 class="text-sm font-bold text-slate-900">Simulasi Interaktif</h3>
              <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">
                Live Preview
              </span>
            </div>
            <p class="mt-1 text-xs text-slate-400">Lihat hasil kalkulasi secara instan sebelum menyimpan perubahan.</p>
          </div>

          {{-- INPUT CONTOH SIMULASI --}}
          <div class="mt-4 space-y-3">
            <div>
              <label class="block text-xs font-medium text-slate-600">Contoh Berat (gram)</label>
              <input
                type="number"
                id="sim_weight"
                value="50"
                min="1"
                class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-800 outline-none focus:border-indigo-500"
              />
            </div>

            <div class="grid grid-cols-2 gap-2">
              <div>
                <label class="block text-xs font-medium text-slate-600">Durasi (Jam)</label>
                <input
                  type="number"
                  id="sim_hours"
                  value="1"
                  min="0"
                  class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-800 outline-none focus:border-indigo-500"
                />
              </div>
              <div>
                <label class="block text-xs font-medium text-slate-600">Durasi (Menit)</label>
                <input
                  type="number"
                  id="sim_minutes"
                  value="40"
                  min="0"
                  max="59"
                  class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-slate-800 outline-none focus:border-indigo-500"
                />
              </div>
            </div>
          </div>

          {{-- OUTPUT SIMULASI --}}
          <div class="mt-5 space-y-2.5 rounded-xl border border-slate-100 bg-slate-50 p-4 text-xs">
            <div class="flex items-center justify-between">
              <span class="text-slate-500">Rasio Waktu/Berat:</span>
              <span id="sim_ratio" class="font-bold text-slate-800">2.00</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">Metode Dipilih:</span>
              <span id="sim_method" class="font-semibold text-indigo-600">Harga per Gram</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">Harga Dasar:</span>
              <span id="sim_base_price" class="font-semibold text-slate-700">Rp 30.000</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">Biaya Platform:</span>
              <span id="sim_fee" class="font-semibold text-slate-700">Rp 2.475</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">Biaya Tetap:</span>
              <span id="sim_fixed" class="font-semibold text-slate-700">Rp 3.750</span>
            </div>

            <div class="border-t border-slate-200 pt-3">
              <div class="flex items-baseline justify-between">
                <span class="text-xs font-semibold text-slate-700">Estimasi Total Harga:</span>
                <span id="sim_total" class="text-base font-bold text-slate-900">Rp 36.225</span>
              </div>
            </div>

            <div class="rounded-lg bg-indigo-50 p-2.5 text-center">
              <span class="block text-[11px] text-indigo-700">Estimasi Jumlah CO Shopee:</span>
              <span id="sim_shopee_co" class="text-sm font-bold text-indigo-900">60 pcs</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </form>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const inputGram = document.getElementById('price_per_gram');
    const inputHour = document.getElementById('price_per_hour');
    const inputRatio = document.getElementById('ratio_limit');
    const inputFixed = document.getElementById('fixed_cost');
    const inputFee = document.getElementById('fee_percentage');
    const inputShopee = document.getElementById('shopee_unit_price');

    const simWeight = document.getElementById('sim_weight');
    const simHours = document.getElementById('sim_hours');
    const simMinutes = document.getElementById('sim_minutes');

    const simRatioEl = document.getElementById('sim_ratio');
    const simMethodEl = document.getElementById('sim_method');
    const simBasePriceEl = document.getElementById('sim_base_price');
    const simFeeEl = document.getElementById('sim_fee');
    const simFixedEl = document.getElementById('sim_fixed');
    const simTotalEl = document.getElementById('sim_total');
    const simShopeeCoEl = document.getElementById('sim_shopee_co');

    const ratioPreviewVals = document.querySelectorAll('.ratio-preview-val');

    function formatRupiah(num) {
      return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function calculatePreview() {
      const pricePerGram = parseFloat(inputGram.value) || 0;
      const pricePerHour = parseFloat(inputHour.value) || 0;
      const ratioLimit = parseFloat(inputRatio.value) || 2.5;
      const fixedCost = parseFloat(inputFixed.value) || 0;
      const feePercentage = parseFloat(inputFee.value) || 0;
      const shopeeUnitPrice = parseFloat(inputShopee.value) || 600;

      // Update text preview limit
      ratioPreviewVals.forEach(el => el.textContent = ratioLimit.toFixed(2));

      const weight = parseFloat(simWeight.value) || 0;
      const hours = parseInt(simHours.value) || 0;
      const minutes = parseInt(simMinutes.value) || 0;

      if (weight <= 0) {
        simTotalEl.textContent = 'Rp 0';
        return;
      }

      const totalMinutes = (hours * 60) + minutes;
      const ratio = totalMinutes / weight;

      let method = '';
      let basePrice = 0;

      if (ratio < ratioLimit) {
        method = 'Harga per Gram';
        basePrice = weight * pricePerGram;
      } else {
        method = 'Harga Berdasarkan Waktu';
        basePrice = (totalMinutes / 60) * pricePerHour;
      }

      const fee = basePrice * (feePercentage / 100);
      const totalPrice = Math.round(basePrice + fee + fixedCost);
      const shopeeCo = Math.round(totalPrice / shopeeUnitPrice);

      simRatioEl.textContent = ratio.toFixed(2);
      simMethodEl.textContent = method;
      simBasePriceEl.textContent = formatRupiah(basePrice);
      simFeeEl.textContent = formatRupiah(fee);
      simFixedEl.textContent = formatRupiah(fixedCost);
      simTotalEl.textContent = formatRupiah(totalPrice);
      simShopeeCoEl.textContent = shopeeCo.toLocaleString('id-ID') + ' pcs';
    }

    [
      inputGram, inputHour, inputRatio, inputFixed, inputFee, inputShopee,
      simWeight, simHours, simMinutes
    ].forEach(input => {
      input.addEventListener('input', calculatePreview);
    });

    calculatePreview();
  });
</script>
@endpush

