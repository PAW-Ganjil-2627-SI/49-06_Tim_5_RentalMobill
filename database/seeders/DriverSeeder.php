<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriverSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('driver')->insert([
            [
                'nama' => 'Rudi Hartono',
                'nomor_sim' => 'SIM-A-1001',
                'status' => 'tersedia',
                'no_telepon' => '081234567890',
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'nomor_sim' => 'SIM-A-1002',
                'status' => 'bertugas',
                'no_telepon' => '081298765432',
            ],
        ]);
    }
}