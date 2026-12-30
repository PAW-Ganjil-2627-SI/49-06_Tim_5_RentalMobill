<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder akun
        User::create([
            'username' => 'admin',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'petugas',
            'password' => 'password',
            'role' => 'petugas',
        ]);

        // Seeder setiap modul
        $this->call([
            MobilSeeder::class,
            PaketRentalSeeder::class,
            PemesananRentalSeeder::class,
            DriverSeeder::class,
            LayananMaintenanceSeeder::class,
        ]);
    }
}
