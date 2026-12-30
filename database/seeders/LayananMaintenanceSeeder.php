<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananMaintenanceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanan_maintenances')->insert([
            [
                'nama_bengkel' => 'Bengkel Jaya Motor',
                'jenis_layanan' => 'Ganti Oli & Filter',
                'catatan' => 'Rutin tiap 5.000 km',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bengkel' => 'AutoCare Bandung',
                'jenis_layanan' => 'Spooring & Balancing',
                'catatan' => 'Cek tekanan ban',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}