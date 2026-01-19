<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReservasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reservasi')->insert([
            [
                'id_reservasi' => 1,
                'id_pelanggan' => 1,
                'id_jadwal' => 1,
                'tanggal_reservasi' => '2026-01-10 14:51:55',
                'total_harga' => 150000.00,
                'status' => 'lunas',
            ],
            [
                'id_reservasi' => 2,
                'id_pelanggan' => 2,
                'id_jadwal' => 2,
                'tanggal_reservasi' => '2026-01-10 14:51:55',
                'total_harga' => 250000.00,
                'status' => 'pending',
            ],
        ]);
    }
}
