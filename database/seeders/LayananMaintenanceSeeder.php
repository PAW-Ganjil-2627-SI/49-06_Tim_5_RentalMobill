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
                'nama_bengkel' => 'Bengkel Auto Jaya',
                'jenis_layanan' => 'Servis Berkala',
                'catatan' => 'Pemeriksaan dan penggantian oli mesin.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bengkel' => 'Bengkel Prima Motor',
                'jenis_layanan' => 'Perbaikan Mesin',
                'catatan' => 'Pemeriksaan dan perbaikan komponen mesin.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_bengkel' => 'Bengkel Mitra Mobil',
                'jenis_layanan' => 'Perawatan AC',
                'catatan' => 'Pembersihan dan pemeriksaan sistem AC.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
