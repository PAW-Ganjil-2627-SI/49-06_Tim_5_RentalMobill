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
                'deskripsi' => 'Paket rental ekonomis untuk perjalanan harian.',
                'harga_per_hari' => 300000,
                'biaya_driver' => 150000,
                'ketentuan' => 'BBM, parkir, dan tol ditanggung penyewa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_paket' => 'Paket Reguler',
                'deskripsi' => 'Paket rental untuk perjalanan keluarga dan pekerjaan.',
                'harga_per_hari' => 400000,
                'biaya_driver' => 150000,
                'ketentuan' => 'BBM, parkir, dan tol ditanggung penyewa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_paket' => 'Paket Premium',
                'deskripsi' => 'Paket rental untuk perjalanan dengan kenyamanan ekstra.',
                'harga_per_hari' => 550000,
                'biaya_driver' => 200000,
                'ketentuan' => 'BBM, parkir, dan tol ditanggung penyewa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
