<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $this->call([
            PaketRentalSeeder::class,
            DriverSeeder::class,
            MobilSeeder::class,
            PemesananRentalSeeder::class,
            LayananMaintenanceSeeder::class,
        ]);
    }
}
