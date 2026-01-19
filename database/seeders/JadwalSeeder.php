<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal')->insert([
            [
                'id_jadwal' => 1,
                'id_bus' => 1,
                'asal' => 'Bandung',
                'tujuan' => 'Jakarta',
                'tanggal' => '2026-01-15',
                'jam_berangkat' => '08:00:00',
                'harga' => 150000.00,
            ],
            [
                'id_jadwal' => 2,
                'id_bus' => 2,
                'asal' => 'Jakarta',
                'tujuan' => 'Yogyakarta',
                'tanggal' => '2026-01-16',
                'jam_berangkat' => '19:00:00',
                'harga' => 250000.00,
            ],
        ]);
    }
}
