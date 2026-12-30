<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PemesananRentalSeeder extends Seeder
{
public function run(): void
{
    $rows = [
        [
            'nama_pemesan' => 'Andi Wijaya',
            'nama_paket' => 'Paket Harian Dalam Kota',
            'jumlah_hari' => 2,
            'opsi_driver' => 'Dengan Driver',
            'total_harga' => 1000000,
        ],
    ];

    foreach ($rows as $row) {
        DB::table('pemesanan_rental')->updateOrInsert(
            ['nama_pemesan' => $row['nama_pemesan'], 'nama_paket' => $row['nama_paket']],
            $row
        );
    }
}
}