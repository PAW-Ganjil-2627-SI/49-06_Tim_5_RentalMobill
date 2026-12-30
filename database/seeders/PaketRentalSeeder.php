<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaketRentalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('paket_rental')->insert([
            [
                'nama_paket' => 'Paket Hemat',
                'deskripsi' => 'Rental harian dalam kota',
                'harga_per_hari' => 300000,
                'biaya_driver' => 150000,
                'ketentuan' => 'Maksimal 12 jam per hari',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_paket' => 'Paket Keluarga',
                'deskripsi' => 'MPV untuk perjalanan luar kota',
                'harga_per_hari' => 450000,
                'biaya_driver' => 150000,
                'ketentuan' => 'Wajib identitas asli',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_paket' => 'Paket Premium',
                'deskripsi' => 'Armada eksekutif dan bisnis',
                'harga_per_hari' => 950000,
                'biaya_driver' => 200000,
                'ketentuan' => 'Termasuk asuransi dasar',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}