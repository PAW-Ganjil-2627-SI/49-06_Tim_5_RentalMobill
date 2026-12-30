<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketRentalSeeder extends Seeder
{
public function run(): void
{
    $rows = [
        [
            'nama_paket' => 'Paket Harian Dalam Kota',
            'deskripsi' => 'Sewa mobil 24 jam area Bandung dan sekitarnya.',
            'harga_per_hari' => 350000,
            'biaya_driver' => 150000,
            'ketentuan' => 'BBM dan tol ditanggung penyewa.',
        ],
        [
            'nama_paket' => 'Paket Mingguan Hemat',
            'deskripsi' => 'Sewa mobil 7 hari dengan tarif diskon.',
            'harga_per_hari' => 300000,
            'biaya_driver' => 140000,
            'ketentuan' => 'Wajib deposit dan verifikasi KTP/SIM.',
        ],
    ];

    foreach ($rows as $row) {
        DB::table('paket_rental')->updateOrInsert(
            ['nama_paket' => $row['nama_paket']],
            $row
        );
    }
}
}