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
                'nama' => 'Andi Saputra',
                'nomor_sim' => '123456789012',
                'status' => 'Tersedia',
                'no_telepon' => '081234567890',
            ],
            [
                'nama' => 'Budi Santoso',
                'nomor_sim' => '234567890123',
                'status' => 'Tersedia',
                'no_telepon' => '082345678901',
            ],
            [
                'nama' => 'Rizky Pratama',
                'nomor_sim' => '345678901234',
                'status' => 'Tidak Tersedia',
                'no_telepon' => '083456789012',
            ],
        ]);
    }
}
