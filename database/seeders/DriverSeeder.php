<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DriverSeeder extends Seeder
{
public function run(): void
{
    $rows = [
        [
            'nama' => 'Budi Santoso',
            'nomor_sim' => 'SIM-A-1001',
            'status' => 'Tersedia',
            'no_telepon' => '081234567801',
        ],
        [
            'nama' => 'Rizky Pratama',
            'nomor_sim' => 'SIM-A-1002',
            'status' => 'Tersedia',
            'no_telepon' => '081234567802',
        ],
    ];

    foreach ($rows as $row) {
        DB::table('driver')->updateOrInsert(
            ['nomor_sim' => $row['nomor_sim']],
            $row
        );
    }
}
}