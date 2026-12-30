<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MobilSeeder extends Seeder
{
public function run(): void
{
    $rows = [
        [
            'nama_mobil' => 'Avanza G 1.5',
            'merek' => 'Toyota',
            'nomor_polisi' => 'D 1234 ABC',
            'tahun' => 2023,
            'transmisi' => 'AT',
            'kapasitas' => 7,
            'harga_per_hari' => 350000,
            'deskripsi' => 'MPV keluarga nyaman untuk perjalanan dalam kota.',
            'foto' => null,
            'status' => 'Tersedia',
        ],
        [
            'nama_mobil' => 'Brio Satya E',
            'merek' => 'Honda',
            'nomor_polisi' => 'D 5678 XYZ',
            'tahun' => 2024,
            'transmisi' => 'CVT',
            'kapasitas' => 5,
            'harga_per_hari' => 275000,
            'deskripsi' => 'City car irit bahan bakar.',
            'foto' => null,
            'status' => 'Tersedia',
        ],
    ];

    foreach ($rows as $row) {
        DB::table('mobils')->updateOrInsert(
            ['nomor_polisi' => $row['nomor_polisi']],
            $row
        );
    }
}
}