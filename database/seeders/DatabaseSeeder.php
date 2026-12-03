<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@volumestudio.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'super_admin',
            ]
        );

        // Default Calculator Settings
        Setting::set('calculator_price_per_gram', 600, 'calculator', 'float', 'Harga cetak per gram filamen (Rp)');
        Setting::set('calculator_price_per_hour', 25000, 'calculator', 'float', 'Harga cetak per jam durasi mesin (Rp)');
        Setting::set('calculator_ratio_limit', 2.5, 'calculator', 'float', 'Batas rasio durasi menit per gram');
        Setting::set('calculator_fixed_cost', 3750, 'calculator', 'float', 'Biaya tetap operasional/kemasan per item (Rp)');
        Setting::set('calculator_fee_percentage', 8.25, 'calculator', 'float', 'Persentase biaya layanan marketplace (%)');
        Setting::set('calculator_shopee_unit_price', 600, 'calculator', 'float', 'Harga satuan checkout Shopee per unit CO (Rp)');
    }
}
