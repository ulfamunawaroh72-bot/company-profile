<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'admin@sriwijayadigital.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Membuat akun Editor
        User::updateOrCreate(
            ['email' => 'editor@sriwijayadigital.com'],
            [
                'name' => 'Editor',
                'password' => Hash::make('password123'),
                'role' => 'editor',
            ]
        );

        // Menjalankan CompanySettingSeeder
        $this->call(CompanySettingSeeder::class);
    }
}
