<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PemesananRentalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pemesanan_rental')->insert([
            [
                'nama_pemesan' => 'Budi Santoso',
                'nama_paket' => 'Paket Hemat',
                'jumlah_hari' => 2,
                'opsi_driver' => 'dengan_driver',
                'total_harga' => 900000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pemesan' => 'Siti Aminah',
                'nama_paket' => 'Paket Keluarga',
                'jumlah_hari' => 3,
                'opsi_driver' => 'lepas_kunci',
                'total_harga' => 1350000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}