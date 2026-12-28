<?php

namespace Database\Seeders;

use App\Models\CompanySetting;
use Illuminate\Database\Seeder;

class CompanySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'company_name' => 'Nusantara Digital Solution',
            'about_us' => 'Mitra solusi rekayasa perangkat lunak dan keamanan sistem informasi.',
            'address' => 'Palembang, Sumatera Selatan',
            'contact_email' => 'info@nusantaradigital.co.id',
            'contact_phone' => '+62 711 445566',
        ];

        foreach ($settings as $key => $value) {
            CompanySetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
