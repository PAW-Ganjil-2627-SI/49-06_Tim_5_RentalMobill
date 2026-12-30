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
                'nama_pemesan' => 'Muhammad Dzulkarnain',
                'nama_paket' => 'Paket Hemat',
                'jumlah_hari' => 3,
                'opsi_driver' => 'Dengan Driver',
                'total_harga' => 1350000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pemesan' => 'Ahmad Rizky',
                'nama_paket' => 'Paket Reguler',
                'jumlah_hari' => 2,
                'opsi_driver' => 'Tanpa Driver',
                'total_harga' => 800000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
