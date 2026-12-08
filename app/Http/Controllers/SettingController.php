<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan tarif & parameter kalkulator.
     */
    public function calculator(): View
    {
        $settings = [
            'price_per_gram' => Setting::get('calculator_price_per_gram', 600),
            'price_per_hour' => Setting::get('calculator_price_per_hour', 25000),
            'ratio_limit' => Setting::get('calculator_ratio_limit', 2.5),
            'fixed_cost' => Setting::get('calculator_fixed_cost', 3750),
            'fee_percentage' => Setting::get('calculator_fee_percentage', 8.25),
            'shopee_unit_price' => Setting::get('calculator_shopee_unit_price', 600),
        ];

        return view('settings.calculator', compact('settings'));
    }

    /**
     * Perbarui pengaturan tarif & parameter kalkulator.
     */
    public function updateCalculator(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'price_per_gram' => ['required', 'numeric', 'min:0'],
            'price_per_hour' => ['required', 'numeric', 'min:0'],
            'ratio_limit' => ['required', 'numeric', 'min:0.01'],
            'fixed_cost' => ['required', 'numeric', 'min:0'],
            'fee_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'shopee_unit_price' => ['required', 'numeric', 'min:1'],
        ], [
            'price_per_gram.required' => 'Harga per gram wajib diisi.',
            'price_per_hour.required' => 'Harga per jam wajib diisi.',
            'ratio_limit.required' => 'Batas rasio wajib diisi.',
            'fixed_cost.required' => 'Biaya tetap wajib diisi.',
            'fee_percentage.required' => 'Persentase biaya layanan wajib diisi.',
            'shopee_unit_price.required' => 'Harga satuan checkout Shopee wajib diisi.',
        ]);

        Setting::set('calculator_price_per_gram', (float) $validated['price_per_gram'], 'calculator', 'float', 'Harga cetak per gram filamen (Rp)');
        Setting::set('calculator_price_per_hour', (float) $validated['price_per_hour'], 'calculator', 'float', 'Harga cetak per jam durasi mesin (Rp)');
        Setting::set('calculator_ratio_limit', (float) $validated['ratio_limit'], 'calculator', 'float', 'Batas rasio durasi menit per gram');
        Setting::set('calculator_fixed_cost', (float) $validated['fixed_cost'], 'calculator', 'float', 'Biaya tetap operasional/kemasan per item (Rp)');
        Setting::set('calculator_fee_percentage', (float) $validated['fee_percentage'], 'calculator', 'float', 'Persentase biaya layanan marketplace (%)');
        Setting::set('calculator_shopee_unit_price', (float) $validated['shopee_unit_price'], 'calculator', 'float', 'Harga satuan checkout Shopee per unit CO (Rp)');

        return redirect()
            ->route('settings.calculator')
            ->with('success', 'Pengaturan tarif & parameter kalkulator berhasil diperbarui.');
    }

    public function studio(): View
    {
        $studioProfile = Setting::get('studio_profile', ['name' => 'Volume Studio']);

        return view('settings.studio', compact('studioProfile'));
    }

    public function updateStudio(Request $request): RedirectResponse
    {
        $studioProfile = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'string', 'email', 'max:254'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama studio wajib diisi.',
            'name.string' => 'Nama studio harus berupa teks.',
            'name.max' => 'Nama studio maksimal 120 karakter.',
            'email.string' => 'Alamat email harus berupa teks.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.max' => 'Alamat email maksimal 254 karakter.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 40 karakter.',
            'address.string' => 'Alamat studio harus berupa teks.',
            'address.max' => 'Alamat studio maksimal 500 karakter.',
        ]);

        Setting::set('studio_profile', $studioProfile, 'studio', 'json', 'Identitas dan kontak studio');

        return redirect()
            ->route('settings.studio')
            ->with('success', 'Profil studio berhasil diperbarui.');
    }

    /**
     * Tampilkan halaman pengaturan preferensi keuangan (kategori pengeluaran & metode pembayaran).
     */
    public function finance(): View
    {
        $expenseCategories = Setting::getExpenseCategories();
        $paymentMethods = Setting::getPaymentMethods();

        return view('settings.finance', compact('expenseCategories', 'paymentMethods'));
    }

    /**
     * Perbarui preferensi keuangan.
     */
    public function updateFinance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'expense_categories' => ['required', 'array', 'min:1'],
            'expense_categories.*' => ['required', 'string', 'max:100', 'distinct'],
            'payment_methods' => ['required', 'array', 'min:1'],
            'payment_methods.*' => ['required', 'string', 'max:100', 'distinct'],
        ], [
            'expense_categories.required' => 'Minimal harus ada 1 kategori pengeluaran.',
            'expense_categories.min' => 'Minimal harus ada 1 kategori pengeluaran.',
            'expense_categories.*.required' => 'Nama kategori pengeluaran tidak boleh kosong.',
            'expense_categories.*.distinct' => 'Terdapat nama kategori pengeluaran yang duplikat.',
            'payment_methods.required' => 'Minimal harus ada 1 metode pembayaran.',
            'payment_methods.min' => 'Minimal harus ada 1 metode pembayaran.',
            'payment_methods.*.required' => 'Nama metode pembayaran tidak boleh kosong.',
            'payment_methods.*.distinct' => 'Terdapat nama metode pembayaran yang duplikat.',
        ]);

        $cleanCategories = array_values(array_filter(array_map('trim', $validated['expense_categories'])));
        $cleanMethods = array_values(array_filter(array_map('trim', $validated['payment_methods'])));

        Setting::set(
            'finance_expense_categories',
            $cleanCategories,
            'finance',
            'json',
            'Daftar kategori pengeluaran operasional'
        );

        Setting::set(
            'finance_payment_methods',
            $cleanMethods,
            'finance',
            'json',
            'Daftar metode pembayaran & rekening pemasukan'
        );

        return redirect()
            ->route('settings.finance')
            ->with('success', 'Preferensi kategori & metode pembayaran berhasil diperbarui.');
    }
}
