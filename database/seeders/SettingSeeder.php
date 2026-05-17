<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'app_name' => 'SIM Keuangan Berkah',
            'app_slogan' => 'Solusi Cerdas Keuangan UMKM',
            'app_email' => 'admin@berkah.com',
            'app_phone' => '08123456789',
            'app_address' => 'Jl. Keuangan No. 123, Jakarta Selatan',
            'app_currency' => 'Rp',
            'app_tax' => '11',
        ];

        foreach ($defaults as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
