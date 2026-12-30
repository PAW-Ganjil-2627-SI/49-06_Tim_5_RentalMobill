<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananMaintenanceSeeder extends Seeder
{
public function run(): void
{
    $rows = [
        [
            'nama_bengkel' => 'Auto2000 Bandung',
            'jenis_layanan' => 'Servis Berkala',
            'catatan' => 'Ganti oli mesin dan cek rem.',
        ],
        [
            'nama_bengkel' => 'Honda Prima',
            'jenis_layanan' => 'Spooring & Balancing',
            'catatan' => 'Pengecekan tekanan ban.',
        ],
    ];

    foreach ($rows as $row) {
        DB::table('layanan_maintenances')->updateOrInsert(
            ['nama_bengkel' => $row['nama_bengkel'], 'jenis_layanan' => $row['jenis_layanan']],
            $row
        );
    }
}
}