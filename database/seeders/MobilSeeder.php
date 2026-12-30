<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mobils')->insert([
            [
                'nama_mobil' => 'Honda Civic Turbo',
                'merek' => 'Honda',
                'nomor_polisi' => 'D 1234 ABC',
                'tahun' => 2022,
                'transmisi' => 'Automatic',
                'kapasitas' => 5,
                'harga_per_hari' => 650000,
                'deskripsi' => 'Mobil sedan dengan performa dan kenyamanan premium.',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Toyota Avanza',
                'merek' => 'Toyota',
                'nomor_polisi' => 'D 2345 DEF',
                'tahun' => 2023,
                'transmisi' => 'Manual',
                'kapasitas' => 7,
                'harga_per_hari' => 350000,
                'deskripsi' => 'Mobil keluarga yang nyaman untuk perjalanan.',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mobil' => 'Mitsubishi Xpander',
                'merek' => 'Mitsubishi',
                'nomor_polisi' => 'D 3456 GHI',
                'tahun' => 2023,
                'transmisi' => 'Automatic',
                'kapasitas' => 7,
                'harga_per_hari' => 450000,
                'deskripsi' => 'MPV modern untuk perjalanan keluarga.',
                'foto' => null,
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
